@php
    $notifications = \App\Models\SiteNotification::visible()->latest()->get();
@endphp

@if ($notifications->isNotEmpty())
    <div x-data="{
        @foreach ($notifications as $notif)
            show{{ $notif->id }}: false,
        @endforeach
        dismiss(id) {
            this['show' + id] = false;
            localStorage.setItem('notif_dismissed_' + id, '1');
        },
        init() {
            @foreach ($notifications as $notif)
                if (!localStorage.getItem('notif_dismissed_{{ $notif->id }}')) {
                    setTimeout(() => { this.show{{ $notif->id }} = true; }, {{ 1500 + ($loop->index * 800) }});
                }
            @endforeach
        }
    }" x-init="init()" x-cloak>

        @foreach ($notifications as $notif)
            {{-- Full-screen overlay --}}
            <div x-show="show{{ $notif->id }}"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 z-[200] flex items-center justify-center bg-black/60 p-4 backdrop-blur-sm"
                x-on:click.self="dismiss({{ $notif->id }})">

                {{-- Modal card --}}
                <div x-show="show{{ $notif->id }}"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                    class="relative w-full max-w-lg overflow-hidden rounded-2xl bg-white shadow-2xl dark:bg-gray-900"
                    x-on:click.stop>

                    {{-- Close button --}}
                    <button type="button" x-on:click="dismiss({{ $notif->id }})"
                        class="absolute right-3 top-3 z-10 flex h-8 w-8 items-center justify-center rounded-full bg-black/30 text-white backdrop-blur-sm transition hover:bg-black/50">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" x2="6" y1="6" y2="18"/><line x1="6" x2="18" y1="6" y2="18"/></svg>
                    </button>

                    {{-- Image --}}
                    @if ($notif->image)
                        <div class="relative h-56 w-full overflow-hidden sm:h-64">
                            <img src="{{ $notif->image }}" alt="{{ $notif->title }}"
                                class="h-full w-full object-cover" />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                        </div>
                    @else
                        {{-- Gradient header when no image --}}
                        <div class="relative h-24 w-full
                            {{ match($notif->type) {
                                'success' => 'bg-gradient-to-r from-green-500 to-emerald-600',
                                'warning' => 'bg-gradient-to-r from-amber-500 to-orange-600',
                                'error' => 'bg-gradient-to-r from-red-500 to-rose-600',
                                default => 'bg-gradient-to-r from-primary-600 to-secondary-700',
                            } }}">
                        </div>
                    @endif

                    {{-- Content --}}
                    <div class="p-6 text-center">
                        {{-- Type badge --}}
                        <span class="mb-3 inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold
                            {{ match($notif->type) {
                                'success' => 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300',
                                'warning' => 'bg-amber-100 text-amber-700 dark:bg-amber-900 dark:text-amber-300',
                                'error' => 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300',
                                default => 'bg-primary-100 text-primary-700 dark:bg-primary-900 dark:text-primary-300',
                            } }}">
                            @if ($notif->type === 'success')
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            @elseif ($notif->type === 'warning')
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
                            @elseif ($notif->type === 'error')
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" x2="9" y1="9" y2="15"/><line x1="9" x2="15" y1="9" y2="15"/></svg>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                            @endif
                            {{ ucfirst($notif->type) }}
                        </span>

                        <h3 class="text-xl font-bold text-gray-900 dark:text-white">{{ $notif->title }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-gray-600 dark:text-gray-400">{{ $notif->body }}</p>

                        {{-- Action buttons --}}
                        <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:justify-center">
                            @if ($notif->button_label && $notif->button_url)
                                <a href="{{ $notif->button_url }}"
                                    x-on:click="dismiss({{ $notif->id }})"
                                    class="inline-flex items-center justify-center gap-2 rounded-xl px-6 py-3 text-sm font-semibold text-white transition
                                        {{ match($notif->type) {
                                            'success' => 'bg-green-600 hover:bg-green-700',
                                            'warning' => 'bg-amber-600 hover:bg-amber-700',
                                            'error' => 'bg-red-600 hover:bg-red-700',
                                            default => 'bg-primary-600 hover:bg-primary-700',
                                        } }}">
                                    {{ $notif->button_label }}
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" x2="19" y1="12" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                                </a>
                            @endif
                            <button type="button" x-on:click="dismiss({{ $notif->id }})"
                                class="inline-flex items-center justify-center rounded-xl border border-gray-300 px-6 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                                Maybe Later
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
