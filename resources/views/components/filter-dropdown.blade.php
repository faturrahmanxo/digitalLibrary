@props([
    'name',
    'id' => null,
    'options' => [],
    'selected' => null,
    'placeholder' => 'Pilih...',
    'emptyValue' => '',
    'required' => false,
])

@php
    $id = $id ?? 'filter_dropdown_' . $name . '_' . Str::random(6);
    $selectedVal = (string) old($name, $selected ?? '');

    $normalizedOptions = [];
    foreach ($options as $key => $opt) {
        if (is_object($opt)) {
            $optId = (string) ($opt->id ?? $opt->value ?? '');
            $optLabel = (string) ($opt->name ?? $opt->label ?? $opt->title ?? $optId);
        } elseif (is_array($opt)) {
            $optId = (string) ($opt['id'] ?? $opt['value'] ?? $key);
            $optLabel = (string) ($opt['label'] ?? $opt['name'] ?? $opt['title'] ?? $optId);
        } else {
            if (is_string($key) && !is_numeric($key)) {
                $optId = (string) $key;
                $optLabel = (string) $opt;
            } else {
                $optId = (string) $opt;
                $optLabel = (string) $opt;
            }
        }
        $normalizedOptions[] = ['id' => $optId, 'label' => $optLabel];
    }

    $currentLabel = '';
    if ($selectedVal !== '' && $selectedVal !== null) {
        foreach ($normalizedOptions as $no) {
            if ($no['id'] === $selectedVal) {
                $currentLabel = $no['label'];
                break;
            }
        }
    }
    if (empty($currentLabel) && $selectedVal === (string) $emptyValue) {
        $currentLabel = $placeholder;
    }
@endphp

<div
    id="{{ $id }}-container"
    class="relative w-full filter-dropdown-container font-sans"
    data-filter-id="{{ $id }}"
>
    <!-- Hidden input that submits with form -->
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
        class="w-full min-h-11 px-3.5 py-2.5 rounded-control border border-line bg-surface text-ink text-xs sm:text-sm flex items-center justify-between text-left focus:outline-none focus:ring-2 focus:ring-brand-600 dark:focus:ring-brand-400 cursor-pointer transition-all shadow-2xs hover:border-brand-500/50"
    >
        <span id="{{ $id }}-display-text" class="truncate {{ empty($currentLabel) || $currentLabel === $placeholder ? 'text-text-muted font-normal' : 'text-ink font-semibold' }}">
            {{ !empty($currentLabel) ? $currentLabel : $placeholder }}
        </span>
        <svg id="{{ $id }}-chevron" class="w-4 h-4 text-text-muted shrink-0 transition-transform duration-200 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <!-- Dropdown Panel: Batas 5 item (max-h-[190px]), selebihnya scrollbar -->
    <div
        id="{{ $id }}-dropdown"
        class="hidden filter-dropdown-menu absolute left-0 right-0 top-full mt-1.5 z-50 rounded-xl border border-line bg-surface shadow-xl p-1.5 animate-fade-in-up"
        role="listbox"
    >
        <ul
            id="{{ $id }}-list"
            class="max-h-[190px] overflow-y-auto space-y-0.5 text-xs sm:text-sm focus:outline-none pr-1"
            tabindex="-1"
            style="scrollbar-width: thin;"
        >
            @if ($placeholder)
                @php
                    $isPlaceholderSelected = $selectedVal === (string) $emptyValue;
                @endphp
                <li>
                    <button
                        type="button"
                        class="w-full text-left px-3 py-2 rounded-lg text-xs sm:text-sm cursor-pointer transition-colors flex items-center justify-between {{ $isPlaceholderSelected ? 'bg-brand-500/15 text-brand-700 dark:text-brand-300 font-bold' : 'text-text-muted hover:bg-surface-soft hover:text-ink' }}"
                        data-value="{{ $emptyValue }}"
                        data-label="{{ $placeholder }}"
                        role="option"
                    >
                        <span class="truncate">{{ $placeholder }}</span>
                        @if ($isPlaceholderSelected)
                            <svg class="w-4 h-4 text-brand-600 dark:text-brand-400 shrink-0 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        @endif
                    </button>
                </li>
            @endif

            @foreach ($normalizedOptions as $opt)
                @php
                    $isOptSelected = (string)$opt['id'] === $selectedVal && ($selectedVal !== '' || (string)$emptyValue !== '');
                @endphp
                <li>
                    <button
                        type="button"
                        class="w-full text-left px-3 py-2 rounded-lg text-xs sm:text-sm cursor-pointer transition-colors flex items-center justify-between {{ $isOptSelected ? 'bg-brand-500/15 text-brand-700 dark:text-brand-300 font-bold' : 'text-ink hover:bg-brand-500/10 hover:text-brand-700 dark:hover:text-brand-300' }}"
                        data-value="{{ $opt['id'] }}"
                        data-label="{{ $opt['label'] }}"
                        role="option"
                    >
                        <span class="truncate">{{ $opt['label'] }}</span>
                        @if ($isOptSelected)
                            <svg class="w-4 h-4 text-brand-600 dark:text-brand-400 shrink-0 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        @endif
                    </button>
                </li>
            @endforeach
        </ul>
    </div>
</div>

@once
    @push('scripts')
    <script>
        (function() {
            function initFilterDropdowns() {
                document.querySelectorAll('.filter-dropdown-container').forEach(function(container) {
                    if (container.dataset.initialized) return;
                    container.dataset.initialized = 'true';

                    const id = container.getAttribute('data-filter-id');
                    const trigger = document.getElementById(id + '-trigger');
                    const dropdown = document.getElementById(id + '-dropdown');
                    const input = document.getElementById(id + '-input');
                    const displayText = document.getElementById(id + '-display-text');
                    const chevron = document.getElementById(id + '-chevron');

                    if (!trigger || !dropdown || !input) return;

                    function openDropdown() {
                        document.querySelectorAll('.filter-dropdown-menu').forEach(function(menu) {
                            if (menu !== dropdown) {
                                menu.classList.add('hidden');
                                const otherContainer = menu.closest('.filter-dropdown-container');
                                if (otherContainer) {
                                    const otherId = otherContainer.getAttribute('data-filter-id');
                                    const otherChevron = document.getElementById(otherId + '-chevron');
                                    const otherTrigger = document.getElementById(otherId + '-trigger');
                                    if (otherChevron) otherChevron.classList.remove('rotate-180');
                                    if (otherTrigger) otherTrigger.setAttribute('aria-expanded', 'false');
                                }
                            }
                        });

                        dropdown.classList.remove('hidden');
                        if (chevron) chevron.classList.add('rotate-180');
                        trigger.setAttribute('aria-expanded', 'true');
                    }

                    function closeDropdown() {
                        dropdown.classList.add('hidden');
                        if (chevron) chevron.classList.remove('rotate-180');
                        trigger.setAttribute('aria-expanded', 'false');
                    }

                    trigger.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        if (dropdown.classList.contains('hidden')) {
                            openDropdown();
                        } else {
                            closeDropdown();
                        }
                    });

                    dropdown.querySelectorAll('button[data-value]').forEach(function(optionBtn) {
                        optionBtn.addEventListener('click', function(e) {
                            e.preventDefault();
                            e.stopPropagation();
                            const val = this.getAttribute('data-value');
                            const label = this.getAttribute('data-label');

                            input.value = val;
                            if (displayText) {
                                displayText.textContent = label;
                                if (val === '') {
                                    displayText.classList.remove('text-ink', 'font-semibold');
                                    displayText.classList.add('text-text-muted', 'font-normal');
                                } else {
                                    displayText.classList.remove('text-text-muted', 'font-normal');
                                    displayText.classList.add('text-ink', 'font-semibold');
                                }
                            }

                            dropdown.querySelectorAll('button[data-value]').forEach(function(btn) {
                                const check = btn.querySelector('svg');
                                if (btn.getAttribute('data-value') === val) {
                                    btn.className = "w-full text-left px-3 py-2 rounded-lg text-xs sm:text-sm cursor-pointer transition-colors flex items-center justify-between bg-brand-500/15 text-brand-700 dark:text-brand-300 font-bold";
                                    if (!check) {
                                        btn.insertAdjacentHTML('beforeend', '<svg class="w-4 h-4 text-brand-600 dark:text-brand-400 shrink-0 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>');
                                    }
                                } else {
                                    btn.className = "w-full text-left px-3 py-2 rounded-lg text-xs sm:text-sm cursor-pointer transition-colors flex items-center justify-between text-ink hover:bg-brand-500/10 hover:text-brand-700 dark:hover:text-brand-300";
                                    if (check) check.remove();
                                }
                            });

                            closeDropdown();
                        });
                    });
                });

                document.addEventListener('click', function(e) {
                    if (!e.target.closest('.filter-dropdown-container')) {
                        document.querySelectorAll('.filter-dropdown-menu').forEach(function(menu) {
                            menu.classList.add('hidden');
                        });
                        document.querySelectorAll('.filter-dropdown-container').forEach(function(container) {
                            const id = container.getAttribute('data-filter-id');
                            const chevron = document.getElementById(id + '-chevron');
                            const trigger = document.getElementById(id + '-trigger');
                            if (chevron) chevron.classList.remove('rotate-180');
                            if (trigger) trigger.setAttribute('aria-expanded', 'false');
                        });
                    }
                });

                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        document.querySelectorAll('.filter-dropdown-menu').forEach(function(menu) {
                            menu.classList.add('hidden');
                        });
                        document.querySelectorAll('.filter-dropdown-container').forEach(function(container) {
                            const id = container.getAttribute('data-filter-id');
                            const chevron = document.getElementById(id + '-chevron');
                            const trigger = document.getElementById(id + '-trigger');
                            if (chevron) chevron.classList.remove('rotate-180');
                            if (trigger) trigger.setAttribute('aria-expanded', 'false');
                        });
                    }
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initFilterDropdowns);
            } else {
                initFilterDropdowns();
            }
        })();
    </script>
    @endpush
@endonce