@props([
    'name' => 'member_id',
    'id' => null,
    'members' => [],
    'selected' => null,
    'placeholder' => 'Pilih Anggota',
    'required' => false,
    'disabled' => false,
])

@php
    $id = $id ?? 'member_select_' . $name . '_' . Str::random(6);
    $selectedVal = (string) old($name, $selected ?? '');
    
    $selectedMember = null;
    foreach ($members as $m) {
        if ((string) $m->id === $selectedVal) {
            $selectedMember = $m;
            break;
        }
    }
@endphp

<div
    id="{{ $id }}-container"
    class="relative w-full member-select-container font-sans"
    data-select-id="{{ $id }}"
>
    <!-- Hidden Form Input -->
    <input
        type="hidden"
        id="{{ $id }}"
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
        <div id="{{ $id }}-trigger-content" class="flex items-center gap-2.5 min-w-0">
            @if ($selectedMember)
                @if ($selectedMember->profile_photo_url)
                    <img src="{{ $selectedMember->profile_photo_url }}" alt="{{ $selectedMember->name }}" class="w-7 h-7 rounded-full object-cover shrink-0 border border-black/10 dark:border-white/10">
                @else
                    <div class="w-7 h-7 rounded-full bg-emerald-600/15 dark:bg-emerald-400/20 text-emerald-700 dark:text-emerald-300 font-bold text-xs flex items-center justify-center shrink-0">
                        {{ $selectedMember->initials }}
                    </div>
                @endif
                <span class="truncate font-medium text-ink">{{ $selectedMember->name }}</span>
            @else
                <div class="w-7 h-7 rounded-full bg-surface-soft border border-line flex items-center justify-center text-text-muted shrink-0">
                    <svg class="w-4 h-4 text-text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <span class="truncate text-text-muted/70">{{ $placeholder }}</span>
            @endif
        </div>
        <svg class="w-4 h-4 text-text-muted shrink-0 transition-transform duration-200 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <!-- Dropdown Panel -->
    <div
        id="{{ $id }}-dropdown"
        class="hidden absolute left-0 right-0 top-full mt-1.5 z-50 rounded-xl border border-line bg-surface shadow-xl p-2 animate-fade-in-up"
        role="listbox"
    >
        <!-- Search Input: Bisa diketik langsung -->
        <div class="relative mb-2">
            <input
                type="text"
                id="{{ $id }}-search"
                placeholder="Ketik nama anggota..."
                autocomplete="off"
                class="w-full px-3 py-2 pl-8 rounded-lg border border-line bg-surface-soft/60 text-ink text-xs focus:outline-2 focus:outline-focus placeholder:text-text-muted/60"
            >
            <svg class="w-3.5 h-3.5 text-text-muted absolute left-2.5 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>

        <!-- Options List: Scrollbar jika anggota lebih dari 5 (max-h-60) -->
        <ul
            id="{{ $id }}-list"
            class="max-h-60 overflow-y-auto space-y-1 text-xs focus:outline-none pr-1"
            tabindex="-1"
            style="scrollbar-width: thin;"
        >
            @forelse ($members as $m)
                @php
                    $isSelected = (string) $m->id === $selectedVal;
                    $photoUrl = $m->profile_photo_url;
                    $initials = $m->initials;
                @endphp
                <li
                    class="member-option px-2.5 py-2 rounded-lg cursor-pointer transition-colors flex items-center justify-between gap-2.5 {{ $isSelected ? 'bg-brand-500/15 text-brand-700 dark:text-brand-300 font-semibold' : 'text-ink hover:bg-surface-soft' }}"
                    data-value="{{ $m->id }}"
                    data-name="{{ $m->name }}"
                    data-photo="{{ $photoUrl }}"
                    data-initials="{{ $initials }}"
                    role="option"
                    aria-selected="{{ $isSelected ? 'true' : 'false' }}"
                >
                    <div class="flex items-center gap-2.5 min-w-0">
                        @if ($photoUrl)
                            <img src="{{ $photoUrl }}" alt="{{ $m->name }}" class="w-7 h-7 rounded-full object-cover shrink-0 border border-black/10 dark:border-white/10">
                        @else
                            <div class="w-7 h-7 rounded-full bg-emerald-600/15 dark:bg-emerald-400/20 text-emerald-700 dark:text-emerald-300 font-bold text-xs flex items-center justify-center shrink-0">
                                {{ $initials }}
                            </div>
                        @endif
                        <span class="truncate font-medium text-ink">{{ $m->name }}</span>
                    </div>

                    @if ($isSelected)
                        <svg class="w-4 h-4 text-brand-600 dark:text-brand-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    @endif
                </li>
            @empty
                <li class="px-3 py-3 text-center text-xs text-text-muted">
                    Tidak ada anggota terdaftar.
                </li>
            @endforelse
        </ul>

        <!-- Empty Filter State -->
        <div id="{{ $id }}-empty-state" class="hidden p-3 text-center text-xs text-text-muted">
            <span>Tidak ada anggota yang cocok dengan pencarian.</span>
        </div>
    </div>
</div>

@once
@push('scripts')
<script>
    (function () {
        function initMemberSelect(container) {
            if (container.dataset.initialized === 'true') return;
            container.dataset.initialized = 'true';

            const selectId = container.dataset.selectId;
            const input = document.getElementById(selectId) || document.getElementById(selectId + '-input');
            const trigger = document.getElementById(selectId + '-trigger');
            const triggerContent = document.getElementById(selectId + '-trigger-content');
            const dropdown = document.getElementById(selectId + '-dropdown');
            const searchInput = document.getElementById(selectId + '-search');
            const list = document.getElementById(selectId + '-list');
            const emptyState = document.getElementById(selectId + '-empty-state');
            const options = list ? list.querySelectorAll('.member-option') : [];

            if (!trigger || !dropdown) return;

            function openDropdown() {
                // Close any other open member selects or searchable selects
                document.querySelectorAll('.member-select-container').forEach(c => {
                    if (c !== container) {
                        const sid = c.dataset.selectId;
                        const d = document.getElementById(sid + '-dropdown');
                        const t = document.getElementById(sid + '-trigger');
                        if (d) d.classList.add('hidden');
                        if (t) t.setAttribute('aria-expanded', 'false');
                    }
                });

                dropdown.classList.remove('hidden');
                trigger.setAttribute('aria-expanded', 'true');
                if (searchInput) {
                    searchInput.value = '';
                    filterOptions('');
                    setTimeout(() => searchInput.focus(), 50);
                }
            }

            function closeDropdown() {
                dropdown.classList.add('hidden');
                trigger.setAttribute('aria-expanded', 'false');
            }

            function selectOption(opt) {
                const val = opt.getAttribute('data-value') || '';
                const name = opt.getAttribute('data-name') || '';
                const photo = opt.getAttribute('data-photo') || '';
                const initials = opt.getAttribute('data-initials') || '';

                if (input) {
                    input.value = val;
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                }

                // Update trigger visual
                if (triggerContent) {
                    if (val) {
                        let avatarHtml = photo
                            ? `<img src="${photo}" alt="${name}" class="w-7 h-7 rounded-full object-cover shrink-0 border border-black/10 dark:border-white/10">`
                            : `<div class="w-7 h-7 rounded-full bg-emerald-600/15 dark:bg-emerald-400/20 text-emerald-700 dark:text-emerald-300 font-bold text-xs flex items-center justify-center shrink-0">${initials}</div>`;
                        
                        triggerContent.innerHTML = `
                            ${avatarHtml}
                            <span class="truncate font-medium text-ink">${name}</span>
                        `;
                    } else {
                        triggerContent.innerHTML = `
                            <div class="w-7 h-7 rounded-full bg-surface-soft border border-line flex items-center justify-center text-text-muted shrink-0">
                                <svg class="w-4 h-4 text-text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <span class="truncate text-text-muted/70">Pilih Anggota</span>
                        `;
                    }
                }

                // Update selected styles on list items
                options.forEach(o => {
                    const isCur = o.getAttribute('data-value') === val;
                    o.setAttribute('aria-selected', isCur ? 'true' : 'false');
                    if (isCur) {
                        o.classList.add('bg-brand-500/15', 'text-brand-700', 'dark:text-brand-300', 'font-semibold');
                        o.classList.remove('hover:bg-surface-soft');
                    } else {
                        o.classList.remove('bg-brand-500/15', 'text-brand-700', 'dark:text-brand-300', 'font-semibold');
                        o.classList.add('hover:bg-surface-soft');
                    }
                });

                closeDropdown();
                trigger.focus();
            }

            function filterOptions(query) {
                const q = query.toLowerCase().trim();
                let matchCount = 0;

                options.forEach(opt => {
                    const name = (opt.getAttribute('data-name') || '').toLowerCase();
                    if (!q || name.includes(q)) {
                        opt.classList.remove('hidden');
                        matchCount++;
                    } else {
                        opt.classList.add('hidden');
                    }
                });

                if (emptyState) {
                    if (matchCount === 0 && q) {
                        emptyState.classList.remove('hidden');
                    } else {
                        emptyState.classList.add('hidden');
                    }
                }
            }

            // Trigger click
            trigger.addEventListener('click', function (e) {
                e.stopPropagation();
                if (dropdown.classList.contains('hidden')) {
                    openDropdown();
                } else {
                    closeDropdown();
                }
            });

            // Search input typing: real-time filter
            if (searchInput) {
                searchInput.addEventListener('input', function () {
                    filterOptions(this.value);
                });
                searchInput.addEventListener('click', function (e) {
                    e.stopPropagation();
                });
            }

            // Option click
            options.forEach(opt => {
                opt.addEventListener('click', function (e) {
                    e.stopPropagation();
                    selectOption(this);
                });
            });

            // Close when click outside
            document.addEventListener('click', function (e) {
                if (!container.contains(e.target)) {
                    closeDropdown();
                }
            });

            // ESC to close
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !dropdown.classList.contains('hidden')) {
                    closeDropdown();
                    trigger.focus();
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.member-select-container').forEach(initMemberSelect);
        });

        // Also handle dynamically inserted components if any
        window.initMemberSelect = initMemberSelect;
    })();
</script>
@endpush
@endonce
