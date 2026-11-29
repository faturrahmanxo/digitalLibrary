<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnggotaPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_anggota_portal_renders_personalized_ui(): void
    {
        $this->seed(DatabaseSeeder::class);

        $anggota = User::where('role', User::ROLE_ANGGOTA)->firstOrFail();

        // 1. Dashboard Beranda redirects anggota to home
        $dashboardRes = $this->actingAs($anggota)->get(route('dashboard'));
        $dashboardRes->assertRedirect(route('home'));

        // 2. Books / Katalog
        $booksRes = $this->actingAs($anggota)->get(route('books.index'));
        $booksRes->assertOk();
        $booksRes->assertSee('Katalog Koleksi Buku');
        $booksRes->assertDontSee('Tambah Buku'); // Action restricted for members

        // 3. Peminjaman Saya redirects to clean collection index
        $borrowingsRes = $this->actingAs($anggota)->get(route('borrowings.index'));
        $borrowingsRes->assertRedirect(route('collection.index'));
    }
}
