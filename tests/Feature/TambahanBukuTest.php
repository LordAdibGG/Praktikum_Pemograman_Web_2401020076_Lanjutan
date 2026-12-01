<?php
namespace Tests\Feature;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

// Tes tambahan (opsional, di luar modul): filter, POST terlarang, validasi.
class TambahanBukuTest extends TestCase
{
    use RefreshDatabase;

    private function akun(string $role): User
    {
        $user = User::create([
            'name' => 'Penguji',
            'email' => $role.'@example.test',
            'password' => Hash::make('LatihanWeb123!'),
        ]);
        $user->role = $role; $user->save();
        return $user;
    }

    private function dataAwal(): Kategori
    {
        $k = Kategori::create(['nama' => 'Pemrograman']);
        Buku::create(['kode' => 'BK001', 'judul' => 'Dasar PHP', 'kategori_id' => $k->id]);
        Buku::create(['kode' => 'BK002', 'judul' => 'Belajar Laravel', 'kategori_id' => $k->id]);
        return $k;
    }

    public function test_pembaca_cari_laravel_hanya_bk002(): void
    {
        $this->dataAwal();
        $this->actingAs($this->akun('pembaca'))
            ->get('/buku?cari=Laravel')
            ->assertOk()
            ->assertSee('BK002')
            ->assertDontSee('BK001')
            ->assertDontSee('Aksi');
    }

    public function test_cari_tidak_ada(): void
    {
        $this->dataAwal();
        $this->actingAs($this->akun('admin'))
            ->get('/buku?cari=TidakAda')
            ->assertOk()->assertSee('Buku tidak ditemukan.');
    }

    public function test_pembaca_post_buku_dilarang_dan_data_tetap(): void
    {
        $k = $this->dataAwal();
        $this->actingAs($this->akun('pembaca'))
            ->post('/buku', ['kode' => 'BK009', 'judul' => 'X', 'kategori_id' => $k->id])
            ->assertForbidden();
        $this->assertDatabaseCount('bukus', 2);
    }

    public function test_admin_kode_duplikat_ditolak(): void
    {
        $k = $this->dataAwal();
        $this->actingAs($this->akun('admin'))
            ->post('/buku', ['kode' => 'BK001', 'judul' => 'X', 'kategori_id' => $k->id])
            ->assertSessionHasErrors('kode');
        $this->assertDatabaseCount('bukus', 2);
    }
}
