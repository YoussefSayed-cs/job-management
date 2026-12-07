@props([
    'name' => null,
    'title',
    'message' => null,
    'confirmLabel' => __('Confirm'),
    'cancelLabel' => __('Cancel'),
    'danger' => false,
    'requireTextarea' => false,
    'textareaName' => 'reason',
    'textareaLabel' => __('Reason'),
    'textareaPlaceholder' => __('Enter a reason...'),
    'requireText' => null,
    'formAction' => null,
    'formMethod' => 'POST',
])

<div
    x-data="{
        open: false,
        reason: '',
        confirmText: '',
        canSubmit() {
            const hasReason = !@js((bool) $requireTextarea) || this.reason.trim().length > 0;
            const hasText = !@js($requireText) || this.confirmText.trim() === @js($requireText);
            return hasReason && hasText;
        }
    }"
    @if ($name)
        x-on:open-confirm-modal.window="if ($event.detail === @js($name)) { open = true; }"
        x-on:close-confirm-modal.window="if ($event.detail === @js($name)) { open = false; }"
    @endif
    x-on:keydown.escape.window="open = false"
    {{ $attributes }}
>
    @if (isset($trigger))
        <div x-on:click="open = true" class="inline-flex">
            {{ $trigger }}
        </div>
    @endif

    <template x-teleport="body">
        <div
            x-show="open"
            x-cloak
            role="dialog"
            aria-modal="true"
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
        >
            {{-- Backdrop --}}
            <div
                x-show="open"
                x-transition.opacity.duration.150ms
                x-on:click="open = false"
                class="fixed inset-0 bg-black/60 backdrop-blur-sm"
            ></div>

            {{-- Panel --}}
            <div
                x-show="open"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="app-motion-fade relative z-10 w-full max-w-md rounded-xl border border-slate-200 bg-white p-6 shadow-xl dark:border-slate-800 dark:bg-slate-900"
            >
                <div class="flex items-start gap-3">
                    @if ($danger)
                        <span class="flex size-10 shrink-0 items-center justify-center rounded-full border border-red-200 bg-red-50 text-red-600 dark:border-red-500/20 dark:bg-red-500/10 dark:text-red-400">
                            <flux:icon.exclamation-triangle class="size-5" />
                        </span>
                    @endif

                    <div class="min-w-0 flex-1">
                        <h3 class="text-base font-semibold text-slate-900 dark:text-white">
                            {{ $title }}
                        </h3>

                        @if ($message)
                            <p class="mt-1.5 text-sm text-slate-600 dark:text-slate-400">
                                {{ $message }}
                            </p>
                        @endif
                    </div>
                </div>

                <form
                    @if ($formAction) action="{{ $formAction }}" @endif
                    method="{{ strtoupper($formMethod) === 'GET' ? 'GET' : 'POST' }}"
                    class="mt-5 space-y-4"
                >
                    @csrf
                    @if (!in_array(strtoupper($formMethod), ['GET', 'POST']))
                        @method($formMethod)
                    @endif

                    @if ($requireTextarea)
                        <div>
                            <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                {{ $textareaLabel }} <span class="text-red-600">*</span>
                            </label>
                            <textarea
                                name="{{ $textareaName }}"
                                x-model="reason"
                                rows="3"
                                required
                                placeholder="{{ $textareaPlaceholder }}"
                                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-hidden dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                            ></textarea>
                        </div>
                    @endif

                    @if ($requireText)
                        <div>
                            <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                {{ __('Type :text to confirm', ['text' => $requireText]) }}
                            </label>
                            <input
                                type="text"
                                x-model="confirmText"
                                autocomplete="off"
                                placeholder="{{ $requireText }}"
                                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-hidden dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                            />
                        </div>
                    @endif

                    {{ $slot }}

                    <div class="flex items-center justify-end gap-2.5 pt-2">
                        <button
                            type="button"
                            x-on:click="open = false"
                            class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-xs transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700 dark:focus-visible:ring-offset-slate-900"
                        >
                            {{ $cancelLabel }}
                        </button>

                        <button
                            type="submit"
                            x-bind:disabled="!canSubmit()"
                            @class([
                                'inline-flex items-center justify-center rounded-lg px-3.5 py-2 text-sm font-semibold text-white shadow-xs transition disabled:cursor-not-allowed disabled:opacity-50',
                                'bg-red-600 hover:bg-red-700 dark:bg-red-600 dark:hover:bg-red-700' => $danger,
                                'bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600' => !$danger,
                            ])
                        >
                            {{ $confirmLabel }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </template>
</div>
