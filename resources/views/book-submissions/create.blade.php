<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Form Pengajuan Buku</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png?v=4') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico?v=4') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/favicon.png?v=4') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-canvas text-ink antialiased flex flex-col font-sans">
    <x-navbar-public />

    <main class="w-full flex-1 py-10 sm:py-14">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            
            <!-- Page Header -->
            <div class="mb-8">
                <div class="inline-flex items-center gap-2 mb-2">
                    <span class="w-6 h-0.5 bg-brand-600 dark:bg-brand-400 rounded-full"></span>
                    <span class="text-xs font-bold uppercase tracking-widest text-brand-600 dark:text-brand-400">PENGUSULAN BUKU</span>
                </div>
                <h1 class="font-serif text-3xl sm:text-4xl font-bold tracking-tight text-ink">
                    Form Pengajuan Buku
                </h1>
                <p class="mt-2 text-sm text-text-muted leading-relaxed">
                    Sampaikan usulan pengadaan buku baru yang Anda butuhkan, atau ajukan karya tulis naskah Anda sendiri untuk diterbitkan dan dibaca di perpustakaan kami.
                </p>
            </div>

            @if (session('success'))
                <div class="mb-6 p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-800 dark:text-emerald-200 text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 p-4 rounded-2xl bg-danger-fg/10 border border-danger-fg/30 text-danger-fg text-sm">
                    <p class="font-bold mb-1">Mohon periksa kembali form pengajuan:</p>
                    <ul class="list-disc list-inside space-y-0.5 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form Card -->
            <div class="rounded-3xl border border-line bg-surface p-6 sm:p-10 shadow-sm">
                <form action="{{ route('book-submissions.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <!-- 1. Pilihan Jenis Pengajuan -->
                    <div>
                        <label class="block text-sm font-bold text-ink mb-2.5">
                            Jenis Pengajuan <span class="text-danger-fg">*</span>
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3" id="submission-type-selector">
                            <label class="relative flex flex-col p-4 rounded-2xl border-2 cursor-pointer transition-all border-brand-600 bg-brand-500/5 dark:bg-brand-400/10 text-ink" id="label-type-request">
                                <div class="flex items-center justify-between mb-1.5">
                                    <span class="text-sm font-bold">Usulan Pengadaan Buku</span>
                                    <input type="radio" name="type" value="request" class="w-4 h-4 text-brand-600 focus:ring-brand-500" {{ old('type', 'request') === 'request' ? 'checked' : '' }} onchange="updateTypeView('request')">
                                </div>
                                <p class="text-xs text-text-muted">Rekomendasi buku untuk diadakan di perpustakaan.</p>
                            </label>

                            <label class="relative flex flex-col p-4 rounded-2xl border-2 cursor-pointer transition-all border-line hover:border-brand-600/50 text-ink" id="label-type-self">
                                <div class="flex items-center justify-between mb-1.5">
                                    <span class="text-sm font-bold">Karya Tulis Sendiri</span>
                                    <input type="radio" name="type" value="self_written" class="w-4 h-4 text-brand-600 focus:ring-brand-500" {{ old('type') === 'self_written' ? 'checked' : '' }} onchange="updateTypeView('self_written')">
                                </div>
                                <p class="text-xs text-text-muted">Ajukan naskah atau karya tulis Anda sendiri.</p>
                            </label>
                        </div>
                    </div>

                    <!-- 2. Judul Buku -->
                    <div>
                        <label for="title" class="block text-sm font-semibold text-ink mb-1.5">
                            Judul Buku / Naskah <span class="text-danger-fg">*</span>
                        </label>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title') }}"
                            required
                            placeholder="Contoh: Filosofi Teras atau Naskah Cerita Fantasi"
                            class="w-full px-4 py-2.5 rounded-xl border border-line bg-surface-soft text-ink text-sm focus:border-brand-600 focus:bg-surface focus:outline-none transition-all shadow-xs"
                        >
                    </div>

                    <!-- 3. Penulis & Kategori Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="author" class="block text-sm font-semibold text-ink mb-1.5">
                                Nama Penulis / Pengarang <span class="text-danger-fg">*</span>
                            </label>
                            <input
                                type="text"
                                id="author"
                                name="author"
                                value="{{ old('author', auth()->user()?->name) }}"
                                required
                                placeholder="Nama penulis"
                                class="w-full px-4 py-2.5 rounded-xl border border-line bg-surface-soft text-ink text-sm focus:border-brand-600 focus:bg-surface focus:outline-none transition-all shadow-xs"
                            >
                        </div>

                        <div>
                            <label for="category" class="block text-sm font-semibold text-ink mb-1.5">
                                Kategori / Genre
                            </label>
                            <input
                                type="text"
                                id="category"
                                name="category"
                                value="{{ old('category') }}"
                                placeholder="Contoh: Fiksi, Sains, Sejarah, Bisnis"
                                class="w-full px-4 py-2.5 rounded-xl border border-line bg-surface-soft text-ink text-sm focus:border-brand-600 focus:bg-surface focus:outline-none transition-all shadow-xs"
                            >
                        </div>
                    </div>

                    <!-- 4. ISBN (Opsional) -->
                    <div id="isbn-field-container">
                        <label for="isbn" class="block text-sm font-semibold text-ink mb-1.5">
                            Nomor ISBN <span class="text-xs text-text-muted font-normal">(Opsional jika ada)</span>
                        </label>
                        <input
                            type="text"
                            id="isbn"
                            name="isbn"
                            value="{{ old('isbn') }}"
                            placeholder="Contoh: 978-602-000-000-0"
                            class="w-full px-4 py-2.5 rounded-xl border border-line bg-surface-soft text-ink text-sm focus:border-brand-600 focus:bg-surface focus:outline-none transition-all shadow-xs"
                        >
                    </div>

                    <!-- 5. Sinopsis / Alasan Pengajuan -->
                    <div>
                        <label for="notes" class="block text-sm font-semibold text-ink mb-1.5" id="notes-label">
                            Alasan Pengusulan / Sinopsis Singkat
                        </label>
                        <textarea
                            id="notes"
                            name="notes"
                            rows="4"
                            placeholder="Ceritakan alasan mengapa buku ini menarik untuk ada di perpustakaan, atau ringkasan sinopsis naskah Anda..."
                            class="w-full px-4 py-2.5 rounded-xl border border-line bg-surface-soft text-ink text-sm focus:border-brand-600 focus:bg-surface focus:outline-none transition-all shadow-xs resize-none"
                        >{{ old('notes') }}</textarea>
                    </div>

                    <!-- 6. Lampiran File Naskah / Dokumen / Sampul -->
                    <div class="rounded-2xl border border-dashed border-line bg-surface-soft/60 p-5">
                        <label for="attachment" class="block text-sm font-semibold text-ink mb-1">
                            Lampiran Berkas / Sampul
                        </label>
                        <p class="text-xs text-text-muted mb-3">
                            Format: PDF, DOCX, EPUB, ZIP, JPG, PNG (Maks. 15 MB).
                        </p>
                        <input
                            type="file"
                            id="attachment"
                            name="attachment"
                            accept=".pdf,.doc,.docx,.epub,.zip,.png,.jpg,.jpeg"
                            class="block w-full text-xs text-text-muted file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-brand-600 file:text-white hover:file:bg-brand-700 cursor-pointer"
                        >
                    </div>

                    <!-- Submit & Cancel Buttons -->
                    <div class="pt-4 flex items-center justify-end gap-3 border-t border-line">
                        <a
                            href="{{ route('collection.index') }}"
                            class="px-5 py-2.5 rounded-xl border border-line bg-surface hover:bg-surface-soft text-xs font-semibold text-ink transition-colors"
                        >
                            Batal
                        </a>
                        <button
                            type="submit"
                            class="px-6 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold transition-all shadow-sm hover:shadow cursor-pointer"
                        >
                            Kirim Pengajuan
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </main>

    <x-footer-public />

    <script>
        function updateTypeView(type) {
            const labelReq = document.getElementById('label-type-request');
            const labelSelf = document.getElementById('label-type-self');
            const notesLabel = document.getElementById('notes-label');

            if (type === 'self_written') {
                labelSelf.classList.add('border-brand-600', 'bg-brand-500/5', 'dark:bg-brand-400/10');
                labelSelf.classList.remove('border-line');
                labelReq.classList.remove('border-brand-600', 'bg-brand-500/5', 'dark:bg-brand-400/10');
                labelReq.classList.add('border-line');
                if (notesLabel) notesLabel.textContent = 'Sinopsis & Deskripsi Naskah';
            } else {
                labelReq.classList.add('border-brand-600', 'bg-brand-500/5', 'dark:bg-brand-400/10');
                labelReq.classList.remove('border-line');
                labelSelf.classList.remove('border-brand-600', 'bg-brand-500/5', 'dark:bg-brand-400/10');
                labelSelf.classList.add('border-line');
                if (notesLabel) notesLabel.textContent = 'Alasan Pengusulan Buku';
            }
        }
    </script>
</body>
</html>
