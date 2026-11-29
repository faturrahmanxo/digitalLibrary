<x-layouts.app title="Pengajuan Buku">
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-ink">Pengajuan Buku</h1>
            <p class="text-xs text-text-muted mt-1">Kelola usulan pengadaan buku baru dan naskah karya mandiri dari para anggota.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-500/10 text-amber-700 dark:text-amber-400 border border-amber-500/20">
                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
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
            <a href="{{ route('book-submissions.admin-index', ['status' => 'pending']) }}" class="px-3 py-1.5 rounded-xl font-semibold transition-colors {{ $currentStatus === 'pending' ? 'bg-amber-600 text-white' : 'text-text-muted hover:text-ink hover:bg-surface-soft' }}">
                Menunggu ({{ $pendingCount }})
            </a>
            <a href="{{ route('book-submissions.admin-index', ['status' => 'approved']) }}" class="px-3 py-1.5 rounded-xl font-semibold transition-colors {{ $currentStatus === 'approved' ? 'bg-emerald-600 text-white' : 'text-text-muted hover:text-ink hover:bg-surface-soft' }}">
                Disetujui ({{ $approvedCount }})
            </a>
            <a href="{{ route('book-submissions.admin-index', ['status' => 'rejected']) }}" class="px-3 py-1.5 rounded-xl font-semibold transition-colors {{ $currentStatus === 'rejected' ? 'bg-rose-600 text-white' : 'text-text-muted hover:text-ink hover:bg-surface-soft' }}">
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
                        <tr class="border-b border-line bg-surface-soft/60 text-text-muted uppercase text-[10px] font-bold tracking-wider">
                            <th class="py-3 px-4">Pemohon</th>
                            <th class="py-3 px-4">Judul &amp; Penulis</th>
                            <th class="py-3 px-4">Tipe</th>
                            <th class="py-3 px-4">Lampiran</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4">Tanggal</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($submissions as $item)
                            <tr class="hover:bg-surface-soft/40 transition-colors">
                                <!-- Pemohon -->
                                <td class="py-3.5 px-4 font-medium text-ink">
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 rounded-full bg-brand-500/10 text-brand-600 font-bold flex items-center justify-center text-[10px] shrink-0">
                                            {{ strtoupper(substr($item->user?->name ?? 'A', 0, 2)) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-ink">{{ $item->user?->name ?? 'Anggota' }}</p>
                                            <p class="text-[10px] text-text-muted">{{ $item->user?->email }}</p>
                                        </div>
                                    </div>
                                </td>

                                <!-- Judul & Penulis -->
                                <td class="py-3.5 px-4">
                                    <p class="font-bold text-ink">{{ $item->title }}</p>
                                    <p class="text-[11px] text-text-muted">Penulis: {{ $item->author }}</p>
                                    @if ($item->category)
                                        <span class="inline-block mt-0.5 px-1.5 py-0.5 rounded bg-surface-soft text-[10px] text-text-muted border border-line">
                                            {{ $item->category }}
                                        </span>
                                    @endif
                                    @if ($item->isbn)
                                        <span class="text-[10px] text-text-muted ml-1">ISBN: {{ $item->isbn }}</span>
                                    @endif
                                </td>

                                <!-- Tipe -->
                                <td class="py-3.5 px-4">
                                    @if ($item->type === 'self_written')
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-purple-500/10 text-purple-700 dark:text-purple-300 border border-purple-500/20">
                                            Karya Sendiri
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-blue-500/10 text-blue-700 dark:text-blue-300 border border-blue-500/20">
                                            Usulan Pengadaan
                                        </span>
                                    @endif
                                </td>

                                <!-- Lampiran -->
                                <td class="py-3.5 px-4">
                                    @if ($item->file_path)
                                        <a href="{{ asset('storage/' . $item->file_path) }}" target="_blank" download class="inline-flex items-center gap-1 text-brand-600 hover:underline font-semibold">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                            <span>Unduh File</span>
                                        </a>
                                    @else
                                        <span class="text-text-muted">-</span>
                                    @endif
                                </td>

                                <!-- Status -->
                                <td class="py-3.5 px-4">
                                    @if ($item->status === 'approved')
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 border border-emerald-500/20">
                                            Disetujui
                                        </span>
                                    @elseif ($item->status === 'rejected')
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-rose-500/10 text-rose-700 dark:text-rose-300 border border-rose-500/20">
                                            Ditolak
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-500/10 text-amber-700 dark:text-amber-300 border border-amber-500/20">
                                            Menunggu
                                        </span>
                                    @endif
                                </td>

                                <!-- Tanggal -->
                                <td class="py-3.5 px-4 text-text-muted text-[11px]">
                                    {{ $item->created_at->format('d M Y') }}
                                </td>

                                <!-- Aksi -->
                                <td class="py-3.5 px-4 text-right">
                                    @if ($item->status === 'pending')
                                        <div class="flex items-center justify-end gap-1.5">
                                            <!-- Approve Button Form -->
                                            <form method="POST" action="{{ route('book-submissions.admin-update', $item) }}" class="inline">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="approved">
                                                <button type="submit" onclick="return confirm('Setujui pengajuan buku ini?')" class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-[10px] transition-colors cursor-pointer" title="Setujui Pengajuan">
                                                    Setujui
                                                </button>
                                            </form>

                                            <!-- Reject Button Form -->
                                            <form method="POST" action="{{ route('book-submissions.admin-update', $item) }}" class="inline">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="rejected">
                                                <button type="submit" onclick="return confirm('Tolak pengajuan buku ini?')" class="px-2.5 py-1 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-semibold text-[10px] transition-colors cursor-pointer" title="Tolak Pengajuan">
                                                    Tolak
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-[10px] text-text-muted">Selesai</span>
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
</div>
</x-layouts.app>
