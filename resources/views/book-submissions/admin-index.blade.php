<x-layouts.app title="Pengajuan Buku">
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-ink">Pengajuan Buku</h1>
            <p class="text-xs text-text-muted mt-1">Kelola usulan pengadaan buku baru dan naskah karya mandiri dari para anggota.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-brand-500/10 text-brand-700 dark:text-brand-400 border border-brand-500/20">
                <span class="w-2 h-2 rounded-full bg-brand-500 animate-pulse"></span>
                {{ $pendingCount }} Menunggu Review
            </span>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="bg-surface rounded-2xl border border-line p-4 flex flex-col md:flex-row md:items-center justify-between gap-4 shadow-xs">
        <!-- Status Tabs -->
        <div class="flex items-center gap-1 overflow-x-auto text-xs">
            <a href="{{ route('book-submissions.admin-index') }}" class="px-3 py-1.5 rounded-xl font-semibold transition-colors {{ empty($currentStatus) ? 'bg-brand-600 text-white' : 'text-text-muted hover:text-ink hover:bg-surface-soft' }}">
                Semua
            </a>
            <a href="{{ route('book-submissions.admin-index', ['status' => 'pending']) }}" class="px-3 py-1.5 rounded-xl font-semibold transition-colors {{ $currentStatus === 'pending' ? 'bg-brand-600 text-white' : 'text-text-muted hover:text-ink hover:bg-surface-soft' }}">
                Menunggu ({{ $pendingCount }})
            </a>
            <a href="{{ route('book-submissions.admin-index', ['status' => 'approved']) }}" class="px-3 py-1.5 rounded-xl font-semibold transition-colors {{ $currentStatus === 'approved' ? 'bg-brand-600 text-white' : 'text-text-muted hover:text-ink hover:bg-surface-soft' }}">
                Disetujui ({{ $approvedCount }})
            </a>
            <a href="{{ route('book-submissions.admin-index', ['status' => 'rejected']) }}" class="px-3 py-1.5 rounded-xl font-semibold transition-colors {{ $currentStatus === 'rejected' ? 'bg-brand-600 text-white' : 'text-text-muted hover:text-ink hover:bg-surface-soft' }}">
                Ditolak ({{ $rejectedCount }})
            </a>
        </div>

        <!-- Search Bar -->
        <form method="GET" action="{{ route('book-submissions.admin-index') }}" class="flex items-center gap-2">
            @if ($currentStatus)
                <input type="hidden" name="status" value="{{ $currentStatus }}">
            @endif
            <div class="relative w-full sm:w-64">
                <input
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari judul, penulis, pemohon..."
                    class="w-full pl-9 pr-3 py-1.5 text-xs rounded-xl border border-line bg-surface-soft text-ink focus:outline-none focus:ring-1 focus:ring-brand-500"
                >
                <svg class="w-4 h-4 text-text-muted absolute left-2.5 top-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <button type="submit" class="px-3 py-1.5 text-xs rounded-xl bg-surface-soft border border-line hover:bg-surface text-ink font-semibold">
                Cari
            </button>
        </form>
    </div>

    <!-- Submissions Table -->
    <div class="bg-surface rounded-2xl border border-line shadow-xs overflow-hidden">
        @if ($submissions->isEmpty())
            <div class="p-12 text-center text-text-muted">
                <svg class="w-12 h-12 mx-auto mb-3 opacity-40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <p class="text-sm font-semibold text-ink">Belum ada pengajuan buku.</p>
                <p class="text-xs mt-1">Pengajuan usulan dan karya mandiri dari anggota akan muncul di sini.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-line bg-surface-soft/60 text-text-muted uppercase text-[10px] font-bold tracking-wider font-mono">
                            <th class="py-3.5 px-4">Pemohon</th>
                            <th class="py-3.5 px-4">Judul Buku</th>
                            <th class="py-3.5 px-4">Penulis</th>
                            <th class="py-3.5 px-4">Kategori</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-4">Tanggal</th>
                            <th class="py-3.5 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($submissions as $item)
                            <tr class="hover:bg-surface-soft/40 transition-colors">
                                <!-- Pemohon (Avatar + Nama Saja, Tanpa Email Sesuai Permintaan) -->
                                <td class="py-3.5 px-4 font-medium text-ink">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-full bg-brand-500/10 text-brand-600 dark:text-brand-400 font-bold flex items-center justify-center text-xs shrink-0 border border-brand-500/20">
                                            {{ strtoupper(substr($item->user?->name ?? 'A', 0, 2)) }}
                                        </div>
                                        <p class="font-bold text-ink text-xs sm:text-sm">{{ $item->user?->name ?? 'Anggota' }}</p>
                                    </div>
                                </td>

                                <!-- Judul Buku (Terpisah) -->
                                <td class="py-3.5 px-4">
                                    <p class="font-bold text-ink text-xs sm:text-sm">{{ $item->title }}</p>
                                    @if ($item->isbn)
                                        <p class="text-[10px] text-text-muted font-mono mt-0.5">ISBN: {{ $item->isbn }}</p>
                                    @endif
                                </td>

                                <!-- Penulis (Terpisah) -->
                                <td class="py-3.5 px-4 text-text-muted text-xs">
                                    {{ $item->author }}
                                </td>

                                <!-- Kategori (Terpisah) -->
                                <td class="py-3.5 px-4">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-surface-soft text-[10px] font-medium text-text-muted border border-line">
                                        {{ $item->category ?: 'Umum' }}
                                    </span>
                                </td>

                                <!-- Status -->
                                <td class="py-3.5 px-4">
                                    @if ($item->status === 'approved')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 border border-emerald-500/20">
                                            Disetujui
                                        </span>
                                    @elseif ($item->status === 'rejected')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-rose-500/10 text-rose-700 dark:text-rose-300 border border-rose-500/20">
                                            Ditolak
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-brand-500/10 text-brand-700 dark:text-brand-300 border border-brand-500/20">
                                            Menunggu
                                        </span>
                                    @endif
                                </td>

                                <!-- Tanggal -->
                                <td class="py-3.5 px-4 text-text-muted text-[11px] font-mono">
                                    {{ $item->created_at->format('d M Y') }}
                                </td>

                                <!-- Aksi (Custom Modal Trigger) -->
                                <td class="py-3.5 px-4 text-right">
                                    @if ($item->status === 'pending')
                                        <div class="flex items-center justify-end gap-1.5">
                                            <button
                                                type="button"
                                                class="btn-open-approve px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-[11px] transition-colors cursor-pointer shadow-2xs"
                                                data-id="{{ $item->id }}"
                                                data-title="{{ $item->title }}"
                                                data-action="{{ route('book-submissions.admin-update', $item) }}"
                                                title="Setujui Pengajuan"
                                            >
                                                Setujui
                                            </button>

                                            <button
                                                type="button"
                                                class="btn-open-reject px-2.5 py-1 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-semibold text-[11px] transition-colors cursor-pointer shadow-2xs"
                                                data-id="{{ $item->id }}"
                                                data-title="{{ $item->title }}"
                                                data-action="{{ route('book-submissions.admin-update', $item) }}"
                                                title="Tolak Pengajuan"
                                            >
                                                Tolak
                                            </button>
                                        </div>
                                    @else
                                        <span class="text-[11px] text-text-muted font-medium">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($submissions->hasPages())
                <div class="p-4 border-t border-line">
                    {{ $submissions->links() }}
                </div>
            @endif
        @endif
    </div>

    <!-- Custom Modal: Setujui Pengajuan Buku (dengan Notes) -->
    <div id="modal-submission-approve" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-xs p-4 hidden opacity-0 transition-opacity duration-200">
        <div class="w-full max-w-md rounded-2xl border border-line bg-surface p-6 shadow-xl transform transition-transform scale-95 duration-200" id="modal-submission-approve-card">
            <div class="flex items-center gap-3 border-b border-line pb-4 mb-4">
                <div class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-bold text-ink">Setujui Pengajuan Buku</h3>
                    <p class="text-xs text-text-muted mt-0.5">Konfirmasi pengadaan fisik ke dalam katalog perpustakaan</p>
                </div>
            </div>

            <form id="form-submission-approve" method="POST" action="">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="approved">

                <div class="space-y-3.5 py-1 text-xs">
                    <div class="p-3 rounded-xl bg-surface-soft/60 border border-line/60">
                        <p class="text-[10px] text-text-muted uppercase tracking-wider font-mono">Buku yang Diajukan</p>
                        <p id="approve-modal-book-title" class="font-serif text-sm font-semibold text-ink line-clamp-2 mt-0.5"></p>
                    </div>

                    <div>
                        <label for="approve_admin_notes" class="block text-xs font-semibold text-ink mb-1.5">
                            Catatan Petugas <span class="text-text-muted font-normal text-[11px]">(Opsional)</span>
                        </label>
                        <textarea
                            id="approve_admin_notes"
                            name="admin_notes"
                            rows="3"
                            placeholder="Tuliskan catatan verifikasi atau estimasi pengadaan buku..."
                            class="w-full px-3.5 py-2.5 rounded-xl border border-line bg-surface text-ink text-xs focus:outline-2 focus:outline-focus leading-relaxed"
                        ></textarea>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-4 mt-4 border-t border-line">
                    <button
                        type="button"
                        id="btn-close-approve-modal"
                        class="px-4 py-2 rounded-xl border border-line bg-surface text-xs font-semibold text-ink hover:bg-surface-soft transition-colors cursor-pointer"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-xs font-semibold text-white shadow-xs transition-colors cursor-pointer"
                    >
                        Ya, Setujui Pengajuan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Custom Modal: Tolak Pengajuan Buku (dengan Alasan / Notes) -->
    <div id="modal-submission-reject" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-xs p-4 hidden opacity-0 transition-opacity duration-200">
        <div class="w-full max-w-md rounded-2xl border border-line bg-surface p-6 shadow-xl transform transition-transform scale-95 duration-200" id="modal-submission-reject-card">
            <div class="flex items-center gap-3 border-b border-line pb-4 mb-4">
                <div class="w-10 h-10 rounded-xl bg-rose-500/10 text-rose-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-bold text-ink">Tolak Pengajuan Buku</h3>
                    <p class="text-xs text-text-muted mt-0.5">Sampaikan alasan penolakan secara jelas kepada pemohon</p>
                </div>
            </div>

            <form id="form-submission-reject" method="POST" action="">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="rejected">

                <div class="space-y-3.5 py-1 text-xs">
                    <div class="p-3 rounded-xl bg-surface-soft/60 border border-line/60">
                        <p class="text-[10px] text-text-muted uppercase tracking-wider font-mono">Buku yang Diajukan</p>
                        <p id="reject-modal-book-title" class="font-serif text-sm font-semibold text-ink line-clamp-2 mt-0.5"></p>
                    </div>

                    <div>
                        <label for="reject_admin_notes" class="block text-xs font-semibold text-ink mb-1.5">
                            Alasan Penolakan <span class="text-danger-fg">*</span>
                        </label>
                        <textarea
                            id="reject_admin_notes"
                            name="admin_notes"
                            rows="3"
                            required
                            placeholder="Tuliskan alasan penolakan (misal: stok fisik sudah tersedia, buku di luar cakupan literasi, dll)..."
                            class="w-full px-3.5 py-2.5 rounded-xl border border-line bg-surface text-ink text-xs focus:outline-2 focus:outline-focus leading-relaxed"
                        ></textarea>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-4 mt-4 border-t border-line">
                    <button
                        type="button"
                        id="btn-close-reject-modal"
                        class="px-4 py-2 rounded-xl border border-line bg-surface text-xs font-semibold text-ink hover:bg-surface-soft transition-colors cursor-pointer"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-xs font-semibold text-white shadow-xs transition-colors cursor-pointer"
                    >
                        Tolak Pengajuan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Modal Approve Logic
        const modalApprove = document.getElementById('modal-submission-approve');
        const cardApprove = document.getElementById('modal-submission-approve-card');
        const formApprove = document.getElementById('form-submission-approve');
        const titleApprove = document.getElementById('approve-modal-book-title');
        const btnCloseApprove = document.getElementById('btn-close-approve-modal');

        document.querySelectorAll('.btn-open-approve').forEach(btn => {
            btn.addEventListener('click', function() {
                formApprove.action = this.dataset.action;
                titleApprove.textContent = this.dataset.title;
                modalApprove.classList.remove('hidden');
                requestAnimationFrame(() => {
                    modalApprove.classList.remove('opacity-0');
                    cardApprove.classList.remove('scale-95');
                    cardApprove.classList.add('scale-100');
                });
            });
        });

        const closeApproveModal = () => {
            modalApprove.classList.add('opacity-0');
            cardApprove.classList.remove('scale-100');
            cardApprove.classList.add('scale-95');
            setTimeout(() => modalApprove.classList.add('hidden'), 200);
        };

        if (btnCloseApprove) btnCloseApprove.addEventListener('click', closeApproveModal);
        if (modalApprove) {
            modalApprove.addEventListener('click', (e) => {
                if (e.target === modalApprove) closeApproveModal();
            });
        }

        // Modal Reject Logic
        const modalReject = document.getElementById('modal-submission-reject');
        const cardReject = document.getElementById('modal-submission-reject-card');
        const formReject = document.getElementById('form-submission-reject');
        const titleReject = document.getElementById('reject-modal-book-title');
        const btnCloseReject = document.getElementById('btn-close-reject-modal');

        document.querySelectorAll('.btn-open-reject').forEach(btn => {
            btn.addEventListener('click', function() {
                formReject.action = this.dataset.action;
                titleReject.textContent = this.dataset.title;
                modalReject.classList.remove('hidden');
                requestAnimationFrame(() => {
                    modalReject.classList.remove('opacity-0');
                    cardReject.classList.remove('scale-95');
                    cardReject.classList.add('scale-100');
                });
            });
        });

        const closeRejectModal = () => {
            modalReject.classList.add('opacity-0');
            cardReject.classList.remove('scale-100');
            cardReject.classList.add('scale-95');
            setTimeout(() => modalReject.classList.add('hidden'), 200);
        };

        if (btnCloseReject) btnCloseReject.addEventListener('click', closeRejectModal);
        if (modalReject) {
            modalReject.addEventListener('click', (e) => {
                if (e.target === modalReject) closeRejectModal();
            });
        }
    });
</script>
@endpush
</x-layouts.app>
