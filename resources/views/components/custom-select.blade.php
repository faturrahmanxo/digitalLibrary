@props([
    'name',
    'id' => null,
    'options' => [],
    'selected' => null,
    'placeholder' => 'Pilih opsi...',
    'required' => false,
    'disabled' => false,
    'size' => 'md',
])

@php
    $id = $id ?? 'cselect_' . $name . '_' . \Illuminate\Support\Str::random(6);
    $selectedVal = (string) old($name, $selected ?? '');

    $normalizedOptions = [];
    foreach ($options as $key => $opt) {
        if (is_object($opt)) {
            $optId = (string) ($opt->id ?? $opt->value ?? '');
            $optLabel = (string) ($opt->name ?? $opt->title ?? $opt->label ?? $optId);
        } elseif (is_array($opt)) {
            $optId = (string) ($opt['value'] ?? $opt['id'] ?? '');
            $optLabel = (string) ($opt['label'] ?? $opt['name'] ?? $opt['title'] ?? $optId);
        } else {
            $optId = is_int($key) ? (string) $opt : (string) $key;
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

    $heightClass = $size === 'sm' ? 'min-h-10 py-2' : 'min-h-11 py-2';
@endphp

<div
    id="{{ $id }}-container"
    class="relative w-full custom-select-container"
    data-custom-select-id="{{ $id }}"
>
    <input
        type="hidden"
        id="{{ $id }}"
        name="{{ $name }}"
        value="{{ $selectedVal }}"
        @if($required) required @endif
        class="custom-select-hidden-input"
    >

    <button
        type="button"
        id="{{ $id }}-trigger"
        aria-haspopup="listbox"
        aria-expanded="false"
        @if($disabled) disabled @endif
        class="w-full {{ $heightClass }} px-3.5 rounded-control border {{ $errors->has($name) ? 'border-danger-fg ring-1 ring-danger-fg' : 'border-line' }} bg-surface text-ink text-sm flex items-center justify-between text-left focus:outline-2 focus:outline-focus cursor-pointer transition-all shadow-xs hover:border-brand-500/40 disabled:opacity-60 disabled:cursor-not-allowed"
    >
        <span id="{{ $id }}-display-text" class="truncate {{ $currentLabel === '' ? 'text-text-muted/70' : 'text-ink font-medium' }}">
            {{ $currentLabel !== '' ? $currentLabel : $placeholder }}
        </span>
        <svg class="w-4 h-4 text-text-muted shrink-0 ml-2 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <div
        id="{{ $id }}-dropdown"
        class="hidden absolute left-0 right-0 top-full mt-1.5 z-50 rounded-xl border border-line bg-surface shadow-xl p-1.5 animate-fade-in-up"
        role="listbox"
    >
        <ul
            id="{{ $id }}-list"
            class="max-h-56 overflow-y-auto space-y-0.5 text-xs focus:outline-none"
            tabindex="-1"
        >
            @foreach ($normalizedOptions as $opt)
                <li
                    class="custom-select-option px-3 py-2 rounded-lg text-ink hover:bg-brand-500/12 cursor-pointer transition-colors flex items-center justify-between {{ (string)$opt['id'] === $selectedVal ? 'bg-brand-500/18 font-semibold' : '' }}"
                    data-value="{{ $opt['id'] }}"
                    data-label="{{ $opt['label'] }}"
                    role="option"
                    aria-selected="{{ (string)$opt['id'] === $selectedVal ? 'true' : 'false' }}"
                >
                    <span class="truncate">{{ $opt['label'] }}</span>
                    <svg class="custom-select-check w-3.5 h-3.5 text-ink shrink-0 ml-2 {{ (string)$opt['id'] === $selectedVal ? '' : 'hidden' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </li>
            @endforeach
        </ul>
    </div>
</div>

@once
@push('scripts')
<script>
    (function () {
        function initCustomSelect(container) {
            if (container._customSelectInit) return;
            container._customSelectInit = true;

            const selectId = container.getAttribute('data-custom-select-id');
            const trigger = document.getElementById(selectId + '-trigger');
            const dropdown = document.getElementById(selectId + '-dropdown');
            const list = document.getElementById(selectId + '-list');
            const input = document.getElementById(selectId);
            const displayText = document.getElementById(selectId + '-display-text');

            if (!trigger || !dropdown || !list || !input || !displayText) return;

            let isOpen = false;

            function openDropdown() {
                isOpen = true;
                dropdown.classList.remove('hidden');
                trigger.setAttribute('aria-expanded', 'true');
                const chevron = trigger.querySelector('svg');
                if (chevron) chevron.classList.add('rotate-180');
            }

            function closeDropdown() {
                isOpen = false;
                dropdown.classList.add('hidden');
                trigger.setAttribute('aria-expanded', 'false');
                const chevron = trigger.querySelector('svg');
                if (chevron) chevron.classList.remove('rotate-180');
            }

            function selectOption(value, label, silent) {
                input.value = value;
                if (label !== undefined && label !== null) {
                    displayText.textContent = label;
                    if (value !== '') {
                        displayText.classList.remove('text-text-muted/70');
                        displayText.classList.add('text-ink', 'font-medium');
                    } else {
                        displayText.classList.remove('text-ink', 'font-medium');
                        displayText.classList.add('text-text-muted/70');
                    }
                }

                const options = list.querySelectorAll('.custom-select-option');
                options.forEach(opt => {
                    const optVal = opt.getAttribute('data-value');
                    const check = opt.querySelector('.custom-select-check');
                    if (optVal === String(value)) {
                        opt.classList.add('bg-brand-500/18', 'font-semibold');
                        opt.setAttribute('aria-selected', 'true');
                        if (check) check.classList.remove('hidden');
                    } else {
                        opt.classList.remove('bg-brand-500/18', 'font-semibold');
                        opt.setAttribute('aria-selected', 'false');
                        if (check) check.classList.add('hidden');
                    }
                });

                if (!silent) {
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                    closeDropdown();
                    trigger.focus();
                }
            }

            container._close = closeDropdown;
            container._setValue = function (value, silent = true) {
                const targetOpt = Array.from(list.querySelectorAll('.custom-select-option')).find(
                    opt => opt.getAttribute('data-value') === String(value)
                );
                if (targetOpt) {
                    selectOption(targetOpt.getAttribute('data-value'), targetOpt.getAttribute('data-label'), silent);
                }
            };

            trigger.addEventListener('click', function (e) {
                e.stopPropagation();
                if (isOpen) {
                    closeDropdown();
                } else {
                    document.querySelectorAll('.custom-select-container, .searchable-select-container').forEach(c => {
                        if (c !== container && c._close) c._close();
                    });
                    openDropdown();
                }
            });

            list.addEventListener('click', function (e) {
                const option = e.target.closest('.custom-select-option');
                if (!option) return;
                e.stopPropagation();
                selectOption(option.getAttribute('data-value'), option.getAttribute('data-label'), false);
            });

            document.addEventListener('click', function (e) {
                if (isOpen && !container.contains(e.target)) {
                    closeDropdown();
                }
            });

            document.addEventListener('keydown', function (e) {
                if (isOpen && e.key === 'Escape') {
                    closeDropdown();
                    trigger.focus();
                }
            });
        }

        window.setCustomSelectValue = function (id, value, silent = true) {
            const container = document.getElementById(id + '-container');
            if (container && container._setValue) {
                container._setValue(value, silent);
            } else {
                const input = document.getElementById(id);
                if (input) input.value = value;
            }
        };

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.custom-select-container').forEach(initCustomSelect);
        });
    })();
</script>
@endpush
@endonce
