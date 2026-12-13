<?php

namespace Tests\Feature;

use App\Models\JadwalKereta;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class JadwalKeretaTest extends TestCase
{
    use RefreshDatabase;

    private function buatAdmin(): User
    {
        return User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@kereta-eropa.local',
            'password' => Hash::make('admin123'),
        ]);
    }

    private function buatJadwal(string $id = 'KA-001', ?string $gambar = 'jadwal/ka-001.jpg'): JadwalKereta
    {
        return JadwalKereta::create([
            'id_jadwal' => $id,
            'gambar' => $gambar,
            'nama_kereta' => 'TGV inOui',
            'stasiun_awal' => 'Paris Gare de Lyon',
            'stasiun_tujuan' => 'Lyon Part-Dieu',
            'waktu_keberangkatan' => '07:00',
            'waktu_kedatangan' => '09:02',
            'harga_tiket' => 79.00,
        ]);
    }

    public function test_beranda_dan_detail_dapat_diakses_publik_tanpa_tombol_edit(): void
    {
        $jadwal = $this->buatJadwal();
        $admin = $this->buatAdmin();

        $this->get('/')->assertOk()->assertSee('TGV inOui');

        $this->get(route('jadwal.show', $jadwal->id_jadwal))
            ->assertOk()
            ->assertSee('TGV inOui')
            ->assertDontSee('Edit Jadwal');

        $this->actingAs($admin)
            ->get(route('jadwal.show', $jadwal->id_jadwal))
            ->assertOk()
            ->assertDontSee('Edit Jadwal');
    }

    public function test_halaman_admin_wajib_login(): void
    {
        $jadwal = $this->buatJadwal();

        $this->get('/admin/jadwal')->assertRedirect('/login');
        $this->get('/admin/jadwal/create')->assertRedirect('/login');
        $this->get("/admin/jadwal/{$jadwal->id_jadwal}/edit")->assertRedirect('/login');
        $this->get('/admin/jadwal/export-pdf')->assertRedirect('/login');
    }

    public function test_login_memakai_username_dan_password(): void
    {
        $this->buatAdmin();

        $this->post('/login', [
            'username' => 'admin',
            'password' => 'salah',
        ])->assertSessionHasErrors('username');

        $this->assertGuest();

        $this->post('/login', [
            'username' => 'admin',
            'password' => 'admin123',
        ])->assertRedirect(route('admin.jadwal.index'));

        $this->assertAuthenticated();
    }

    public function test_admin_crud_jadwal_dan_validasi_berjalan(): void
    {
        Storage::fake('public');
        $admin = $this->buatAdmin();

        $this->actingAs($admin)
            ->get(route('admin.jadwal.index'))
            ->assertOk()
            ->assertSee('tabel-jadwal')
            ->assertSee('DataTable');

        // Validasi field kosong
        $this->actingAs($admin)
            ->post(route('admin.jadwal.store'), [])
            ->assertSessionHasErrors([
                'nama_kereta',
                'stasiun_awal',
                'stasiun_tujuan',
                'waktu_keberangkatan',
                'waktu_kedatangan',
                'harga_tiket',
            ]);

        // Validasi stasiun tujuan sama dengan stasiun awal
        $this->actingAs($admin)
            ->post(route('admin.jadwal.store'), [
                'nama_kereta' => 'ICE 4',
                'stasiun_awal' => 'Berlin Hbf',
                'stasiun_tujuan' => 'Berlin Hbf',
                'waktu_keberangkatan' => '08:00',
                'waktu_kedatangan' => '12:00',
                'harga_tiket' => 99,
            ])
            ->assertSessionHasErrors(['stasiun_tujuan']);

        // Create
        $gambarAwal = UploadedFile::fake()->image('ice4.jpg', 400, 225);
        $this->actingAs($admin)
            ->post(route('admin.jadwal.store'), [
                'nama_kereta' => 'ICE 4',
                'stasiun_awal' => 'München Hbf',
                'stasiun_tujuan' => 'Berlin Hbf',
                'waktu_keberangkatan' => '08:30',
                'waktu_kedatangan' => '12:45',
                'harga_tiket' => 99.50,
                'gambar' => $gambarAwal,
            ])
            ->assertRedirect(route('admin.jadwal.index'));

        $jadwal = JadwalKereta::firstOrFail();
        $this->assertSame('KA-001', $jadwal->id_jadwal);
        $gambarPertama = $jadwal->gambar;
        Storage::disk('public')->assertExists($gambarPertama);

        // Update dengan gambar baru -> gambar upload lama harus terhapus
        $gambarBaru = UploadedFile::fake()->image('ice4-baru.jpg', 400, 225);
        $this->actingAs($admin)
            ->put(route('admin.jadwal.update', $jadwal->id_jadwal), [
                'nama_kereta' => 'ICE 4 Sprinter',
                'stasiun_awal' => 'München Hbf',
                'stasiun_tujuan' => 'Berlin Hbf',
                'waktu_keberangkatan' => '08:00',
                'waktu_kedatangan' => '12:00',
                'harga_tiket' => 105.00,
                'gambar' => $gambarBaru,
            ])
            ->assertRedirect(route('admin.jadwal.index'));

        $jadwal->refresh();
        $this->assertSame('ICE 4 Sprinter', $jadwal->nama_kereta);
        Storage::disk('public')->assertMissing($gambarPertama);
        Storage::disk('public')->assertExists($jadwal->gambar);

        // Delete -> record & gambar upload harus terhapus
        $gambarKedua = $jadwal->gambar;
        $this->actingAs($admin)
            ->delete(route('admin.jadwal.destroy', $jadwal->id_jadwal))
            ->assertRedirect(route('admin.jadwal.index'));

        $this->assertDatabaseMissing('jadwal_kereta', ['id_jadwal' => 'KA-001']);
        Storage::disk('public')->assertMissing($gambarKedua);
    }

    public function test_admin_dapat_export_pdf(): void
    {
        $admin = $this->buatAdmin();
        $this->buatJadwal();

        $response = $this->actingAs($admin)->get(route('admin.jadwal.export-pdf'));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('content-type'));
    }

    public function test_halaman_about_dan_contact_dapat_diakses_dan_form_contact_berjalan(): void
    {
        $this->buatJadwal();

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Tentang Kereta Eropa')
            ->assertSee('Saiful Adam Anshori');

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('Hubungi Kami');

        $this->post(route('contact.send'), [])
            ->assertSessionHasErrors(['nama', 'email', 'subjek', 'pesan']);

        $this->post(route('contact.send'), [
            'nama' => 'Budi',
            'email' => 'budi@example.com',
            'subjek' => 'Tanya Rute Eurostar',
            'pesan' => 'Apakah jadwal Eurostar berangkat setiap hari?',
        ])
            ->assertRedirect(route('contact'))
            ->assertSessionHas('success');
    }
}
