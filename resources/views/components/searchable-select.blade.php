@props([
    'name',
    'id' => null,
    'options' => [],
    'selected' => null,
    'placeholder' => 'Pilih opsi...',
    'searchPlaceholder' => 'Cari atau ketik...',
    'creatable' => false,
    'createUrl' => null,
    'createField' => 'name',
    'createLabel' => 'opsi',
    'required' => false,
    'disabled' => false,
])

@php
    $id = $id ?? 'select_' . $name . '_' . Str::random(6);
    $selectedVal = (string) old($name, $selected ?? '');
    
    // Normalize options into list of [id => ..., label => ...]
    $normalizedOptions = [];
    foreach ($options as $opt) {
        if (is_object($opt)) {
            $optId = (string) ($opt->id ?? '');
            $optLabel = (string) ($opt->name ?? $opt->title ?? $opt->label ?? $optId);
        } elseif (is_array($opt)) {
            $optId = (string) ($opt['id'] ?? $opt['value'] ?? '');
            $optLabel = (string) ($opt['label'] ?? $opt['name'] ?? $opt['title'] ?? $optId);
        } else {
            $optId = (string) $opt;
            $optLabel = (string) $opt;
        }
        $normalizedOptions[] = ['id' => $optId, 'label' => $optLabel];
    }

    $currentLabel = '';
    foreach ($normalizedOptions as $no) {
        if ($no['id'] === $selectedVal) {
            $currentLabel = $no['label'];
            break;
        }
    }
@endphp

<div
    id="{{ $id }}-container"
    class="relative w-full searchable-select-container"
    data-select-id="{{ $id }}"
    data-creatable="{{ $creatable ? 'true' : 'false' }}"
    data-create-url="{{ $createUrl }}"
    data-create-field="{{ $createField }}"
    data-create-label="{{ $createLabel }}"
>
    <!-- Actual hidden input submitted with form -->
    <input
        type="hidden"
        id="{{ $id }}-input"
        name="{{ $name }}"
        value="{{ $selectedVal }}"
        @if($required) required @endif
    >

    <!-- Trigger Button -->
    <button
        type="button"
        id="{{ $id }}-trigger"
        aria-haspopup="listbox"
        aria-expanded="false"
        @if($disabled) disabled @endif
        class="w-full min-h-11 px-3.5 py-2 rounded-control border {{ $errors->has($name) ? 'border-danger-fg ring-1 ring-danger-fg' : 'border-line' }} bg-surface text-ink text-sm flex items-center justify-between text-left focus:outline-2 focus:outline-focus cursor-pointer transition-all shadow-xs hover:border-brand-500/40 disabled:opacity-60 disabled:cursor-not-allowed"
    >
        <span id="{{ $id }}-display-text" class="truncate {{ empty($currentLabel) ? 'text-text-muted/70' : 'text-ink font-medium' }}">
            {{ !empty($currentLabel) ? $currentLabel : $placeholder }}
        </span>
        <svg class="w-4 h-4 text-text-muted shrink-0 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <!-- Dropdown Menu Panel -->
    <div
        id="{{ $id }}-dropdown"
        class="hidden absolute left-0 right-0 top-full mt-1.5 z-50 rounded-xl border border-line bg-surface shadow-xl p-2 animate-fade-in-up"
        role="listbox"
    >
        <!-- Search Input Header -->
        <div class="relative mb-2">
            <input
                type="text"
                id="{{ $id }}-search"
                placeholder="{{ $searchPlaceholder }}"
                autocomplete="off"
                class="w-full px-3 py-1.5 pl-8 rounded-lg border border-line bg-surface-soft/60 text-ink text-xs focus:outline-2 focus:outline-focus placeholder:text-text-muted/60"
            >
            <svg class="w-3.5 h-3.5 text-text-muted absolute left-2.5 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>

        <!-- Options List with Max Height Scroll -->
        <ul
            id="{{ $id }}-list"
            class="max-h-48 overflow-y-auto space-y-0.5 text-xs focus:outline-none"
            tabindex="-1"
        >
            <li
                class="select-option px-3 py-2 rounded-lg text-text-muted hover:bg-surface-soft hover:text-ink cursor-pointer transition-colors {{ empty($selectedVal) ? 'bg-surface-soft text-brand-600 font-bold' : '' }}"
                data-value=""
                data-label="{{ $placeholder }}"
                role="option"
            >
                -- {{ $placeholder }} --
            </li>
            @foreach ($normalizedOptions as $opt)
                <li
                    class="select-option px-3 py-2 rounded-lg text-ink hover:bg-brand-500/10 hover:text-brand-700 dark:hover:text-brand-300 cursor-pointer transition-colors flex items-center justify-between {{ (string)$opt['id'] === $selectedVal ? 'bg-brand-500/15 text-brand-700 dark:text-brand-300 font-bold' : '' }}"
                    data-value="{{ $opt['id'] }}"
                    data-label="{{ $opt['label'] }}"
                    role="option"
                >
                    <span class="truncate">{{ $opt['label'] }}</span>
                    @if ((string)$opt['id'] === $selectedVal)
                        <svg class="w-4 h-4 text-brand-600 dark:text-brand-400 shrink-0 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    @endif
                </li>
            @endforeach
        </ul>

        <!-- Empty & Creatable Action Panel -->
        <div id="{{ $id }}-empty-state" class="hidden p-2 text-center text-xs text-text-muted">
            <span id="{{ $id }}-empty-text">Tidak ada pilihan yang cocok.</span>
            @if ($creatable && $createUrl)
                <button
                    type="button"
                    id="{{ $id }}-create-btn"
                    class="mt-2 w-full px-3 py-1.5 rounded-lg bg-brand-600 hover:bg-brand-700 text-white font-semibold text-xs flex items-center justify-center gap-1.5 transition-colors cursor-pointer"
                >
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span id="{{ $id }}-create-btn-text">+ Buat {{ $createLabel }} baru</span>
                </button>
            @endif
        </div>
    </div>
</div>

@once
@push('scripts')
<script>
    (function () {
        function initSearchableSelect(container) {
            if (container._initialized) return;
            container._initialized = true;

            const selectId = container.getAttribute('data-select-id');
            const isCreatable = container.getAttribute('data-creatable') === 'true';
            const createUrl = container.getAttribute('data-create-url');
            const createField = container.getAttribute('data-create-field') || 'name';
            const createLabel = container.getAttribute('data-create-label') || 'opsi';

            const trigger = document.getElementById(selectId + '-trigger');
            const dropdown = document.getElementById(selectId + '-dropdown');
            const searchInput = document.getElementById(selectId + '-search');
            const list = document.getElementById(selectId + '-list');
            const input = document.getElementById(selectId + '-input');
            const displayText = document.getElementById(selectId + '-display-text');
            const emptyState = document.getElementById(selectId + '-empty-state');
            const emptyText = document.getElementById(selectId + '-empty-text');
            const createBtn = document.getElementById(selectId + '-create-btn');
            const createBtnText = document.getElementById(selectId + '-create-btn-text');

            if (!trigger || !dropdown || !searchInput || !list || !input || !displayText) return;

            let isOpen = false;

            function openDropdown() {
                isOpen = true;
                const rect = trigger.getBoundingClientRect();
                const spaceBelow = window.innerHeight - rect.bottom;
                if (spaceBelow < 240 && rect.top > 240) {
                    dropdown.classList.remove('top-full', 'mt-1.5');
                    dropdown.classList.add('bottom-full', 'mb-1.5');
                } else {
                    dropdown.classList.remove('bottom-full', 'mb-1.5');
                    dropdown.classList.add('top-full', 'mt-1.5');
                }
                dropdown.classList.remove('hidden');
                trigger.setAttribute('aria-expanded', 'true');
                searchInput.value = '';
                filterOptions('');
                setTimeout(() => searchInput.focus(), 50);
            }

            function closeDropdown() {
                isOpen = false;
                dropdown.classList.add('hidden');
                trigger.setAttribute('aria-expanded', 'false');
            }

            function selectOption(value, label) {
                input.value = value;
                displayText.textContent = label || trigger.getAttribute('placeholder') || 'Pilih opsi...';
                if (value) {
                    displayText.classList.remove('text-text-muted/70');
                    displayText.classList.add('text-ink', 'font-medium');
                } else {
                    displayText.classList.remove('text-ink', 'font-medium');
                    displayText.classList.add('text-text-muted/70');
                }

                // Update active state in list
                const options = list.querySelectorAll('.select-option');
                options.forEach(opt => {
                    const optVal = opt.getAttribute('data-value');
                    if (optVal === value) {
                        opt.classList.add('bg-brand-500/15', 'text-brand-700', 'dark:text-brand-300', 'font-bold');
                    } else {
                        opt.classList.remove('bg-brand-500/15', 'text-brand-700', 'dark:text-brand-300', 'font-bold');
                    }
                });

                // Dispatch change event on hidden input
                input.dispatchEvent(new Event('change', { bubbles: true }));
                closeDropdown();
                trigger.focus();
            }

            function filterOptions(query) {
                const q = query.trim().toLowerCase().replace(/\s+/g, ' ');
                const items = list.querySelectorAll('.select-option');
                let matchCount = 0;
                let exactMatch = false;

                items.forEach(item => {
                    const label = (item.getAttribute('data-label') || '').toLowerCase().replace(/\s+/g, ' ');
                    const val = item.getAttribute('data-value') || '';
                    if (!q) {
                        item.classList.remove('hidden');
                        matchCount++;
                    } else if (val === '') {
                        // Empty choice hide on search
                        item.classList.add('hidden');
                    } else if (label.includes(q)) {
                        item.classList.remove('hidden');
                        matchCount++;
                        if (label === q) exactMatch = true;
                    } else {
                        item.classList.add('hidden');
                    }
                });

                if (matchCount === 0) {
                    emptyState.classList.remove('hidden');
                    if (isCreatable && createUrl && q) {
                        emptyText.textContent = `"${query.trim()}" belum tersedia.`;
                        if (createBtn) {
                            createBtn.classList.remove('hidden');
                            if (createBtnText) createBtnText.textContent = `+ Buat ${createLabel} "${query.trim()}"`;
                        }
                    } else {
                        emptyText.textContent = 'Tidak ada pilihan yang cocok.';
                        if (createBtn) createBtn.classList.add('hidden');
                    }
                } else {
                    emptyState.classList.add('hidden');
                }
            }

            trigger.addEventListener('click', function (e) {
                e.stopPropagation();
                if (isOpen) {
                    closeDropdown();
                } else {
                    // Close other dropdowns first
                    document.querySelectorAll('.searchable-select-container').forEach(c => {
                        if (c !== container && c._close) c._close();
                    });
                    openDropdown();
                }
            });

            searchInput.addEventListener('input', function () {
                filterOptions(this.value);
            });

            searchInput.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    closeDropdown();
                    trigger.focus();
                } else if (e.key === 'Enter') {
                    e.preventDefault();
                    // Select first visible item or trigger create
                    const firstVisible = list.querySelector('.select-option:not(.hidden)');
                    if (firstVisible) {
                        selectOption(firstVisible.getAttribute('data-value'), firstVisible.getAttribute('data-label'));
                    } else if (isCreatable && createBtn && !createBtn.classList.contains('hidden')) {
                        createBtn.click();
                    }
                }
            });

            list.addEventListener('click', function (e) {
                const option = e.target.closest('.select-option');
                if (option) {
                    selectOption(option.getAttribute('data-value'), option.getAttribute('data-label'));
                }
            });

            if (createBtn) {
                createBtn.addEventListener('click', async function (e) {
                    e.preventDefault();
                    const newName = searchInput.value.trim();
                    if (!newName) return;

                    createBtn.disabled = true;
                    const prevText = createBtn.innerHTML;
                    createBtn.innerHTML = '<span class="inline-block animate-spin mr-1">⌛</span> Menyimpan...';

                    try {
                        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                        const bodyData = {};
                        bodyData[createField] = newName;

                        const response = await fetch(createUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': token || ''
                            },
                            body: JSON.stringify(bodyData)
                        });

                        const res = await response.json();
                        if (response.ok && res.data) {
                            const newId = String(res.data.id);
                            const newLabel = res.data[createField] || res.data.name || res.data.title || newName;

                            // Append new option to list
                            const newLi = document.createElement('li');
                            newLi.className = 'select-option px-3 py-2 rounded-lg text-ink hover:bg-brand-500/10 hover:text-brand-700 cursor-pointer transition-colors flex items-center justify-between font-bold bg-brand-500/15 text-brand-700';
                            newLi.setAttribute('data-value', newId);
                            newLi.setAttribute('data-label', newLabel);
                            newLi.setAttribute('role', 'option');
                            newLi.innerHTML = `<span class="truncate">${newLabel}</span><svg class="w-4 h-4 text-brand-600 shrink-0 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>`;

                            list.appendChild(newLi);
                            selectOption(newId, newLabel);
                        } else {
                            alert(res.message || (res.errors ? Object.values(res.errors)[0][0] : 'Gagal membuat opsi baru.'));
                        }
                    } catch (err) {
                        console.error('Error creating new item:', err);
                        alert('Terjadi kesalahan saat menyimpan data baru.');
                    } finally {
                        createBtn.disabled = false;
                        createBtn.innerHTML = prevText;
                    }
                });
            }

            container._close = closeDropdown;
        }

        document.addEventListener('click', function (e) {
            document.querySelectorAll('.searchable-select-container').forEach(c => {
                if (!c.contains(e.target) && c._close) {
                    c._close();
                }
            });
        });

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.searchable-select-container').forEach(initSearchableSelect);
        });

        // Expose globally for dynamic DOM
        window.initSearchableSelect = initSearchableSelect;
    })();
</script>
@endpush
@endonce
