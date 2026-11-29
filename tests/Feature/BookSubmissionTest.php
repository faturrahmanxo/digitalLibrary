<?php

namespace Tests\Feature;

use App\Models\BookSubmission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_submission_form(): void
    {
        $response = $this->get(route('book-submissions.create'));
        $response->assertRedirect(route('login'));
    }

    public function test_member_can_view_book_submission_form(): void
    {
        $member = User::factory()->anggota()->create();

        $response = $this->actingAs($member)->get(route('book-submissions.create'));
        $response->assertOk()
            ->assertSee('Form Pengajuan Buku')
            ->assertSee('Usulan Pengadaan Buku')
            ->assertSee('Karya Tulis Sendiri');
    }

    public function test_member_can_submit_book_request_proposal(): void
    {
        $member = User::factory()->anggota()->create();

        $response = $this->actingAs($member)->post(route('book-submissions.store'), [
            'type' => BookSubmission::TYPE_REQUEST,
            'title' => 'Sains Data Modern',
            'author' => 'Dr. Budi Utomo',
            'category' => 'Teknologi',
            'isbn' => '978-602-1234-56-7',
            'notes' => 'Sangat dibutuhkan untuk materi riset komputasi.',
        ]);

        $response->assertRedirect(route('collection.index', ['tab' => 'pengajuan-buku']));
        $this->assertDatabaseHas('book_submissions', [
            'user_id' => $member->id,
            'type' => 'request',
            'title' => 'Sains Data Modern',
            'author' => 'Dr. Budi Utomo',
            'status' => 'pending',
        ]);
    }

    public function test_member_can_submit_self_written_book_with_attachment(): void
    {
        Storage::fake('public');
        $member = User::factory()->anggota()->create();

        $fakeFile = UploadedFile::fake()->create('naskah_cerita.pdf', 500, 'application/pdf');

        $response = $this->actingAs($member)->post(route('book-submissions.store'), [
            'type' => BookSubmission::TYPE_SELF_WRITTEN,
            'title' => 'Kisah Sang Penjelajah Bintang',
            'author' => $member->name,
            'category' => 'Fiksi Ilmiah',
            'notes' => 'Naskah novel mandiri bertema ruang angkasa.',
            'attachment' => $fakeFile,
        ]);

        $response->assertRedirect(route('collection.index', ['tab' => 'pengajuan-buku']));
        
        $submission = BookSubmission::where('user_id', $member->id)->first();
        $this->assertNotNull($submission);
        $this->assertSame('self_written', $submission->type);
        $this->assertNotNull($submission->file_path);
        Storage::disk('public')->assertExists($submission->file_path);
    }

    public function test_member_can_view_their_submissions_in_collection_tab(): void
    {
        $member = User::factory()->anggota()->create();

        BookSubmission::factory()->create([
            'user_id' => $member->id,
            'title' => 'Buku Belajar Cerdas',
            'author' => 'Penulis Cerdas',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($member)->get(route('collection.index', ['tab' => 'pengajuan-buku']));
        $response->assertOk()
            ->assertSee('Buku Belajar Cerdas')
            ->assertSee('Menunggu Review');
    }

    public function test_admin_can_view_and_approve_submission(): void
    {
        $admin = User::factory()->admin()->create();
        $member = User::factory()->anggota()->create();

        $submission = BookSubmission::create([
            'user_id' => $member->id,
            'type' => BookSubmission::TYPE_REQUEST,
            'title' => 'Algoritma & Struktur Data',
            'author' => 'Prof. Robert',
            'status' => BookSubmission::STATUS_PENDING,
        ]);

        $listResponse = $this->actingAs($admin)->get(route('book-submissions.admin-index'));
        $listResponse->assertOk()->assertSee('Algoritma &amp; Struktur Data', false);

        $approveResponse = $this->actingAs($admin)->put(route('book-submissions.admin-update', $submission), [
            'status' => 'approved',
            'admin_notes' => 'Disetujui untuk pengadaan anggaran bulan depan.',
        ]);

        $approveResponse->assertRedirect();
        $this->assertDatabaseHas('book_submissions', [
            'id' => $submission->id,
            'status' => 'approved',
            'admin_notes' => 'Disetujui untuk pengadaan anggaran bulan depan.',
            'reviewed_by' => $admin->id,
        ]);
    }
}
