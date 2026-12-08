<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Sirkulasi Peminjaman — Puslah Perpustakaan Bismillah</title>
    <style>
        :root {
            --brand: #294638;
            --brand-soft: #eef4ef;
            --ink: #17201b;
            --muted: #5a6860;
            --line: #d4dfd7;
            --danger: #b42318;
            --danger-bg: #fef3f2;
            --success: #067647;
            --success-bg: #ecfdf3;
            --info: #1d4ed8;
            --info-bg: #eff6ff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 24px;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Plus Jakarta Sans", Arial, sans-serif;
            color: var(--ink);
            background: #f5f7f5;
            font-size: 12px;
            line-height: 1.5;
        }

        .toolbar {
            max-width: 1120px;
            margin: 0 auto 16px auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: #ffffff;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 12px 16px;
        }

        .toolbar-info {
            font-size: 12px;
            color: var(--muted);
        }

        .toolbar-actions {
            display: flex;
            gap: 8px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            border: 1px solid var(--line);
            background: #ffffff;
            color: var(--ink);
        }

        .btn-primary {
            background: var(--brand);
            border-color: var(--brand);
            color: #ffffff;
        }

        .sheet {
            max-width: 1120px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 28px 32px;
        }

        .letterhead {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            padding-bottom: 16px;
            border-bottom: 2px solid var(--brand);
            margin-bottom: 20px;
        }

        .brand-title {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            color: var(--brand);
            letter-spacing: -0.01em;
        }

        .brand-sub {
            margin: 2px 0 0 0;
            font-size: 12px;
            color: var(--muted);
        }

        .meta-right {
            text-align: right;
            font-size: 11px;
            color: var(--muted);
        }

        .meta-right strong {
            color: var(--ink);
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }

        .summary-card {
            border: 1px solid var(--line);
            background: var(--brand-soft);
            border-radius: 10px;
            padding: 10px 14px;
        }

        .summary-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--muted);
            font-weight: 600;
        }

        .summary-value {
            margin-top: 4px;
            font-size: 20px;
            font-weight: 700;
            color: var(--ink);
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border-radius: 8px;
        }

        table {
            width: 100%;
            min-width: 780px;
            border-collapse: collapse;
            font-size: 11px;
        }

        th, td {
            border: 1px solid var(--line);
            padding: 7px 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: var(--brand-soft);
            color: var(--brand);
            font-weight: 700;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            white-space: nowrap;
        }

        tr:nth-child(even) td {
            background: #fafcfa;
        }

        .mono {
            font-family: Consolas, Monaco, monospace;
            font-weight: 600;
        }

        .badge {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge-success { background: var(--success-bg); color: var(--success); }
        .badge-danger { background: var(--danger-bg); color: var(--danger); }
        .badge-info { background: var(--info-bg); color: var(--info); }
        .badge-neutral { background: #f2f4f7; color: #344054; }

        .small-note {
            display: block;
            margin-top: 2px;
            font-size: 10px;
            color: var(--muted);
        }

        .footer-sign {
            margin-top: 28px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            font-size: 11px;
            color: var(--muted);
        }

        .sign-box {
            text-align: center;
            min-width: 200px;
        }

        .sign-line {
            margin-top: 48px;
            border-top: 1px solid var(--ink);
            padding-top: 4px;
            font-weight: 600;
            color: var(--ink);
        }

        @media (max-width: 768px) {
            body {
                padding: 12px;
            }
            .toolbar {
                flex-direction: column;
                align-items: stretch;
                padding: 12px;
                gap: 10px;
            }
            .toolbar-actions {
                width: 100%;
            }
            .toolbar-actions .btn {
                flex: 1;
                justify-content: center;
            }
            .sheet {
                padding: 18px 16px;
                border-radius: 12px;
            }
            .letterhead {
                flex-direction: column;
                gap: 10px;
                padding-bottom: 12px;
            }
            .brand-title {
                font-size: 17px;
            }
            .meta-right {
                text-align: left;
            }
            .summary-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }
            .summary-value {
                font-size: 18px;
            }
            .footer-sign {
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
            }
            .sign-box {
                align-self: flex-end;
                min-width: 170px;
            }
        }

        @media (max-width: 420px) {
            .summary-grid {
                grid-template-columns: 1fr;
            }
        }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .toolbar {
                display: none !important;
            }
            .sheet {
                border: none;
                border-radius: 0;
                padding: 0;
                max-width: 100%;
            }
            .summary-grid {
                grid-template-columns: repeat(4, 1fr) !important;
            }
            .table-wrap {
                overflow: visible !important;
            }
            table {
                min-width: 0 !important;
                width: 100% !important;
            }
            @page {
                size: A4 landscape;
                margin: 12mm;
            }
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

    <div class="toolbar">
        <div class="toolbar-info">
            Pratinjau Cetak / Export PDF · <strong>{{ $totalCount }}</strong> transaksi sirkulasi
            @if ($statusFilter !== '')
                · Status: <strong>{{ strtoupper($statusFilter) }}</strong>
            @endif
            @if ($search !== '')
                · Pencarian: <strong>"{{ $search }}"</strong>
            @endif
        </div>
        <div class="toolbar-actions">
            <a href="{{ route('borrowings.index', request()->query()) }}" class="btn">Kembali</a>
            <button type="button" onclick="window.print()" class="btn btn-primary">Cetak / Simpan PDF</button>
        </div>
    </div>

    <div class="sheet">
        <div class="letterhead">
            <div>
                <h1 class="brand-title">Puslah · Perpustakaan Bismillah</h1>
                <p class="brand-sub">Laporan Resmi Sirkulasi Peminjaman &amp; Pengembalian Koleksi</p>
            </div>
            <div class="meta-right">
                <div>Dicetak pada: <strong>{{ $generatedAt->format('d M Y, H:i') }} WIB</strong></div>
                <div>Petugas: <strong>{{ $generatedBy }}</strong></div>
                @if ($statusFilter !== '')
                    <div>Filter Status: <strong>{{ ucfirst($statusFilter) }}</strong></div>
                @endif
            </div>
        </div>

        <div class="summary-grid">
            <div class="summary-card">
                <div class="summary-label">Total Transaksi</div>
                <div class="summary-value">{{ $totalCount }}</div>
            </div>
            <div class="summary-card">
                <div class="summary-label">Sedang Dipinjam</div>
                <div class="summary-value">{{ $borrowedCount }}</div>
            </div>
            <div class="summary-card">
                <div class="summary-label">Dikembalikan</div>
                <div class="summary-value">{{ $returnedCount }}</div>
            </div>
            <div class="summary-card">
                <div class="summary-label">Terlambat (Overdue)</div>
                <div class="summary-value">{{ $overdueCount }}</div>
            </div>
        </div>

        <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Transaksi</th>
                    <th>Jenis</th>
                    <th>Anggota</th>
                    <th>Judul Buku</th>
                    <th>Durasi</th>
                    <th>Tgl Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    <th>Petugas</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($borrowings as $index => $loan)
                    @php
                        $bookTitle = $loan->items?->first()?->book_title_snapshot ?? $loan->book?->title ?? 'Buku Perpustakaan';
                        $memberName = $loan->member_name_snapshot ?? $loan->member?->name ?? 'Anggota';
                        $catLabel = match ($loan->borrow_category) {
                            \App\Models\Borrowing::CATEGORY_SPECIAL => 'Khusus',
                            \App\Models\Borrowing::CATEGORY_DIRECT => 'Langsung',
                            default => $loan->is_direct_borrow ? 'Langsung' : 'Standar',
                        };
                        $isOverdue = $loan->isOverdue();
                        $statusBadgeClass = match (true) {
                            $isOverdue => 'badge-danger',
                            $loan->status === 'returned' => 'badge-success',
                            $loan->status === 'borrowed' || $loan->status === 'approved' => 'badge-info',
                            $loan->status === 'rejected' => 'badge-danger',
                            default => 'badge-neutral',
                        };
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
                    @endphp
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="mono">{{ $loan->transaction_code }}</td>
                        <td>
                            {{ $catLabel }}
                            @if ($loan->extension_status === \App\Models\Borrowing::EXTENSION_APPROVED)
                                <span class="small-note">Perpanjang +{{ $loan->extension_days }}h</span>
                            @elseif ($loan->extension_status === \App\Models\Borrowing::EXTENSION_PENDING)
                                <span class="small-note">Ajuan +{{ $loan->extension_days }}h</span>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $memberName }}</strong>
                            @if ($loan->member?->member_code)
                                <span class="small-note mono">{{ $loan->member->member_code }}</span>
                            @endif
                        </td>
                        <td>
                            {{ $bookTitle }}
                            @if ($loan->special_reason)
                                <span class="small-note">Alasan: {{ $loan->special_reason }}</span>
                            @endif
                        </td>
                        <td>{{ $loan->requested_duration_days ?? 7 }} hari</td>
                        <td>{{ $loan->borrowed_at ? $loan->borrowed_at->timezone('Asia/Jakarta')->format('d M Y') : ($loan->created_at?->timezone('Asia/Jakarta')->format('d M Y') ?? '-') }}</td>
                        <td>{{ $loan->due_date ? $loan->due_date->format('d M Y') : '-' }}</td>
                        <td>{{ $loan->returned_at ? $loan->returned_at->timezone('Asia/Jakarta')->format('d M Y') : '-' }}</td>
                        <td><span class="badge {{ $statusBadgeClass }}">{{ $statusLabel }}</span></td>
                        <td>{{ $loan->staff?->name ?? $loan->approver?->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" style="text-align:center; padding: 24px; color: var(--muted);">
                            Tidak ada data peminjaman untuk filter yang dipilih.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>

        <div class="footer-sign">
            <div>
                Dokumen ini dihasilkan secara otomatis oleh Sistem Informasi Perpustakaan <strong>Puslah</strong>.
            </div>
            <div class="sign-box">
                <div>Petugas Sirkulasi,</div>
                <div class="sign-line">{{ $generatedBy }}</div>
            </div>
        </div>
    </div>
</body>
</html>
