@php
    $notifications = \App\Models\SiteNotification::visible()->latest()->get();
@endphp

@if ($notifications->isNotEmpty())
    <div x-data="notificationPopup()" x-init="init()" x-cloak>
        @foreach ($notifications as $notif)
            <div x-show="show_{{ $notif->id }}" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-4"
                class="fixed inset-x-0 bottom-0 z-[100] p-4 sm:inset-x-auto sm:bottom-6 sm:right-6 sm:max-w-md">
                <div class="rounded-2xl border p-5 shadow-2xl
                    {{ match($notif->type) {
                        'success' => 'border-green-200 bg-green-50 dark:border-green-800 dark:bg-green-950',
                        'warning' => 'border-amber-200 bg-amber-50 dark:border-amber-800 dark:bg-amber-950',
                        'error' => 'border-red-200 bg-red-50 dark:border-red-800 dark:bg-red-950',
                        default => 'border-primary-200 bg-primary-50 dark:border-primary-800 dark:bg-primary-950',
                    } }}">
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full
                            {{ match($notif->type) {
                                'success' => 'bg-green-100 text-green-600 dark:bg-green-900 dark:text-green-400',
                                'warning' => 'bg-amber-100 text-amber-600 dark:bg-amber-900 dark:text-amber-400',
                                'error' => 'bg-red-100 text-red-600 dark:bg-red-900 dark:text-red-400',
                                default => 'bg-primary-100 text-primary-600 dark:bg-primary-900 dark:text-primary-400',
                            } }}">
                            <x-ui.icon name="bell" class="h-4 w-4" />
                        </span>
                        <div class="flex-1">
                            <h4 class="text-sm font-semibold text-content-strong">{{ $notif->title }}</h4>
                            <p class="mt-1 text-sm text-content-muted">{{ $notif->body }}</p>
                            @if ($notif->button_label && $notif->button_url)
                                <a href="{{ $notif->button_url }}"
                                    class="mt-3 inline-flex items-center gap-1 text-sm font-medium text-primary-700 hover:text-primary-800 dark:text-primary-300">
                                    {{ $notif->button_label }}
                                    <x-ui.icon name="arrow-right" class="h-3.5 w-3.5" />
                                </a>
                            @endif
                        </div>
                        <button type="button" x-on:click="dismiss({{ $notif->id }})"
                            class="shrink-0 rounded-lg p-1 text-content-muted hover:text-content-strong">
                            <x-ui.icon name="x" class="h-4 w-4" />
                        </button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @push('scripts')
    <script>
        function notificationPopup() {
            return {
                show_{{ collect($notifications)->pluck('id')->implode(': false, show_') }}: false,
                init() {
                    @foreach ($notifications as $notif)
                        if (!localStorage.getItem('notif_dismissed_{{ $notif->id }}')) {
                            setTimeout(() => { this.show_{{ $notif->id }} = true; }, {{ 1000 + ($loop->index * 500) }});
                        }
                    @endforeach
                },
                dismiss(id) {
                    this['show_' + id] = false;
                    localStorage.setItem('notif_dismissed_' + id, '1');
                }
            };
        }
    </script>
    @endpush
@endif
