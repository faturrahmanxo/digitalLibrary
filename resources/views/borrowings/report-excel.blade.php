<html xmlns:o="urn:schemas-microsoft-com:office:office"
      xmlns:x="urn:schemas-microsoft-com:office:excel"
      xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <style>
        body {
            font-family: Calibri, Arial, sans-serif;
            font-size: 11pt;
            color: #17201b;
        }
        .title {
            font-size: 15pt;
            font-weight: bold;
            color: #294638;
        }
        .subtitle {
            font-size: 10pt;
            color: #5a6860;
        }
        .meta {
            font-size: 9.5pt;
            color: #3a463f;
        }
        .summary-label {
            background-color: #eef4ef;
            color: #294638;
            font-weight: bold;
            font-size: 9.5pt;
            border: 1px solid #c5d4c9;
            padding: 5px 8px;
        }
        .summary-val {
            background-color: #ffffff;
            color: #17201b;
            font-weight: bold;
            font-size: 11pt;
            border: 1px solid #c5d4c9;
            text-align: center;
            padding: 5px 8px;
        }
        th {
            background-color: #294638;
            color: #ffffff;
            font-weight: bold;
            font-size: 10pt;
            text-align: center;
            vertical-align: middle;
            border: 1px solid #1e352a;
            padding: 7px 8px;
        }
        td {
            border: 1px solid #d4dfd7;
            padding: 6px 8px;
            vertical-align: top;
            font-size: 10pt;
        }
        .row-even td {
            background-color: #f7faf8;
        }
        .text-center {
            text-align: center;
        }
        .text-mono {
            mso-number-format: "\@";
            font-family: Consolas, Calibri, monospace;
        }
        .status-returned {
            background-color: #ecfdf3;
            color: #067647;
            font-weight: bold;
            text-align: center;
        }
        .status-borrowed {
            background-color: #eff6ff;
            color: #1d4ed8;
            font-weight: bold;
            text-align: center;
        }
        .status-overdue {
            background-color: #fef3f2;
            color: #b42318;
            font-weight: bold;
            text-align: center;
        }
        .status-neutral {
            background-color: #f2f4f7;
            color: #344054;
            font-weight: bold;
            text-align: center;
        }
    </style>
</head>
<body>
    @php
        $totalCount = $borrowings->count();
        $borrowedCount = $borrowings->where('status', \App\Models\Borrowing::STATUS_BORROWED)->count();
        $returnedCount = $borrowings->where('status', \App\Models\Borrowing::STATUS_RETURNED)->count();
        $overdueCount = $borrowings->filter(fn ($b) => $b->isOverdue())->count();
    @endphp

    <table>
        <tr>
            <td colspan="14" class="title" style="border:none; padding:4px 0;">PUSLAH · PERPUSTAKAAN BISMILLAH</td>
        </tr>
        <tr>
            <td colspan="14" class="subtitle" style="border:none; padding:2px 0;">Laporan Resmi Sirkulasi Peminjaman &amp; Pengembalian Koleksi</td>
        </tr>
        <tr>
            <td colspan="14" class="meta" style="border:none; padding:2px 0 10px 0;">
                Dicetak pada: {{ $generatedAt->format('d M Y, H:i') }} WIB | Petugas: {{ $generatedBy }}
                @if ($statusFilter !== '') | Filter Status: {{ strtoupper($statusFilter) }} @endif
                @if ($search !== '') | Pencarian: "{{ $search }}" @endif
            </td>
        </tr>
        <tr>
            <td colspan="2" class="summary-label">Total Transaksi</td>
            <td class="summary-val">{{ $totalCount }}</td>
            <td colspan="2" class="summary-label">Sedang Dipinjam</td>
            <td class="summary-val">{{ $borrowedCount }}</td>
            <td colspan="2" class="summary-label">Dikembalikan</td>
            <td class="summary-val">{{ $returnedCount }}</td>
            <td colspan="2" class="summary-label">Terlambat</td>
            <td class="summary-val">{{ $overdueCount }}</td>
            <td colspan="2" style="border:none;"></td>
        </tr>
        <tr>
            <td colspan="14" style="border:none; height:10px;"></td>
        </tr>
    </table>

    <table border="1" cellspacing="0" cellpadding="6">
        <colgroup>
            <col width="40">
            <col width="165">
            <col width="125">
            <col width="150">
            <col width="105">
            <col width="220">
            <col width="80">
            <col width="105">
            <col width="105">
            <col width="105">
            <col width="110">
            <col width="135">
            <col width="120">
            <col width="220">
        </colgroup>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Transaksi</th>
                <th>Jenis Peminjaman</th>
                <th>Nama Anggota</th>
                <th>Kode Anggota</th>
                <th>Judul Buku</th>
                <th>Durasi</th>
                <th>Tgl Pinjam</th>
                <th>Jatuh Tempo</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Perpanjangan</th>
                <th>Petugas</th>
                <th>Catatan / Alasan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($borrowings as $index => $loan)
                @php
                    $bookTitle = $loan->items?->first()?->book_title_snapshot ?? $loan->book?->title ?? 'Buku Perpustakaan';
                    $catLabel = match ($loan->borrow_category) {
                        \App\Models\Borrowing::CATEGORY_SPECIAL => 'Khusus',
                        \App\Models\Borrowing::CATEGORY_DIRECT => 'Langsung (Walk-in)',
                        default => $loan->is_direct_borrow ? 'Langsung (Walk-in)' : 'Standar',
                    };
                    $isOverdue = $loan->isOverdue();
                    $statusLabel = match (true) {
                        $isOverdue => 'Terlambat',
                        $loan->status === 'pending' => 'Pending',
                        $loan->status === 'approved' => 'Disetujui',
                        $loan->status === 'borrowed' => 'Dipinjam',
                        $loan->status === 'returned' => 'Dikembalikan',
                        $loan->status === 'rejected' => 'Ditolak',
                        $loan->status === 'cancelled' => 'Dibatalkan',
                        default => ucfirst((string) $loan->status),
                    };
                    $statusClass = match (true) {
                        $isOverdue || $loan->status === 'rejected' => 'status-overdue',
                        $loan->status === 'returned' => 'status-returned',
                        $loan->status === 'borrowed' || $loan->status === 'approved' => 'status-borrowed',
                        default => 'status-neutral',
                    };
                    $extLabel = match ($loan->extension_status) {
                        \App\Models\Borrowing::EXTENSION_PENDING => 'Menunggu (+' . ($loan->extension_days ?? 0) . ' hari)',
                        \App\Models\Borrowing::EXTENSION_APPROVED => 'Disetujui (+' . ($loan->extension_days ?? 0) . ' hari)',
                        \App\Models\Borrowing::EXTENSION_REJECTED => 'Ditolak',
                        default => '-',
                    };
                @endphp
                <tr class="{{ $index % 2 === 1 ? 'row-even' : '' }}">
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-mono">{{ $loan->transaction_code }}</td>
                    <td class="text-center">{{ $catLabel }}</td>
                    <td>{{ $loan->member_name_snapshot ?? $loan->member?->name ?? '-' }}</td>
                    <td class="text-mono text-center">{{ $loan->member?->member_code ?? '-' }}</td>
                    <td>{{ $bookTitle }}</td>
                    <td class="text-center">{{ $loan->requested_duration_days ?? 7 }} hari</td>
                    <td class="text-mono text-center">{{ $loan->borrowed_at ? $loan->borrowed_at->timezone('Asia/Jakarta')->format('d M Y') : ($loan->created_at?->timezone('Asia/Jakarta')->format('d M Y') ?? '-') }}</td>
                    <td class="text-mono text-center">{{ $loan->due_date ? $loan->due_date->format('d M Y') : '-' }}</td>
                    <td class="text-mono text-center">{{ $loan->returned_at ? $loan->returned_at->timezone('Asia/Jakarta')->format('d M Y') : '-' }}</td>
                    <td class="{{ $statusClass }}">{{ $statusLabel }}</td>
                    <td class="text-center">{{ $extLabel }}</td>
                    <td>{{ $loan->staff?->name ?? $loan->approver?->name ?? '-' }}</td>
                    <td>{{ $loan->special_reason ?: ($loan->extension_reason ?: ($loan->notes ?: '-')) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="14" class="text-center">Tidak ada data peminjaman untuk filter yang dipilih.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
