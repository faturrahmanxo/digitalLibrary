<?php

namespace App\Http\Controllers;

use App\Models\BookSubmission;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BookSubmissionController extends Controller
{
    /**
     * Show form for member to submit a book proposal.
     */
    public function create(): View
    {
        return view('book-submissions.create');
    }

    /**
     * Store new book submission from member.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'string', 'in:request,self_written'],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'isbn' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,epub,doc,docx,zip,png,jpg,jpeg', 'max:15360'],
        ], [
            'type.required' => 'Pilih jenis pengajuan buku.',
            'type.in' => 'Jenis pengajuan tidak valid.',
            'title.required' => 'Judul buku wajib diisi.',
            'title.max' => 'Judul buku maksimal 255 karakter.',
            'author.required' => 'Nama penulis/pengarang wajib diisi.',
            'author.max' => 'Nama penulis maksimal 255 karakter.',
            'attachment.max' => 'Ukuran file lampiran maksimal 15 MB.',
            'attachment.mimes' => 'Format file yang didukung: PDF, EPUB, DOC, DOCX, ZIP, PNG, JPG.',
        ]);

        $filePath = null;
        $fileName = null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $fileName = $file->getClientOriginalName();
            $filePath = $file->store('submissions', 'public');
        }

        BookSubmission::create([
            'user_id' => $request->user()->id,
            'type' => $validated['type'],
            'title' => $validated['title'],
            'author' => $validated['author'],
            'category' => $validated['category'] ?? null,
            'isbn' => $validated['isbn'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'file_path' => $filePath,
            'file_name' => $fileName,
            'status' => BookSubmission::STATUS_PENDING,
        ]);

        $typeText = $validated['type'] === BookSubmission::TYPE_SELF_WRITTEN
            ? 'Naskah karya sendiri'
            : 'Usulan pengadaan buku';

        return redirect()
            ->route('collection.index', ['tab' => 'pengajuan-buku'])
            ->with('success', "{$typeText} \"{$validated['title']}\" berhasil diajukan dan akan ditinjau oleh petugas perpustakaan.");
    }

    /**
     * Admin / Petugas: List all submissions.
     */
    public function adminIndex(Request $request): View
    {
        $status = $request->query('status');
        $type = $request->query('type');
        $search = trim((string) $request->query('q', ''));

        $submissions = BookSubmission::query()
            ->with(['user', 'reviewer'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($type, fn ($q) => $q->where('type', $type))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $pendingCount = BookSubmission::where('status', BookSubmission::STATUS_PENDING)->count();
        $approvedCount = BookSubmission::where('status', BookSubmission::STATUS_APPROVED)->count();
        $rejectedCount = BookSubmission::where('status', BookSubmission::STATUS_REJECTED)->count();

        return view('book-submissions.admin-index', [
            'submissions' => $submissions,
            'pendingCount' => $pendingCount,
            'approvedCount' => $approvedCount,
            'rejectedCount' => $rejectedCount,
            'currentStatus' => $status,
            'currentType' => $type,
            'search' => $search,
        ]);
    }

    /**
     * Admin / Petugas: Review submission (Approve / Reject).
     */
    public function adminUpdate(Request $request, BookSubmission $submission): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:approved,rejected'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $submission->update([
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'] ?? null,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => Carbon::now('Asia/Jakarta'),
        ]);

        $statusText = $validated['status'] === BookSubmission::STATUS_APPROVED ? 'disetujui' : 'ditolak';

        return back()->with('success', "Pengajuan buku \"{$submission->title}\" berhasil {$statusText}.");
    }
}
