@php
    $notifications = \App\Models\SiteNotification::visible()->get();
@endphp

@if ($notifications->isNotEmpty())
    @php
        $notifs = $notifications->values();
        $count = $notifs->count();
        $isCarousel = $count > 1;
    @endphp

    <div x-data="notifCarousel({{ $count }})" x-init="init()" x-cloak
        class="fixed inset-0 z-[200] flex items-center justify-center p-3 sm:p-4"
        x-show="active" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

        {{-- Backdrop --}}
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" x-on:click="close()"></div>

        {{-- Modal --}}
        <div class="relative z-10 w-full overflow-hidden rounded-2xl bg-white shadow-2xl dark:bg-gray-900 sm:max-w-lg md:max-w-xl"
            x-show="active"
            x-transition:enter="transition ease-out duration-300 delay-100"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-on:click.stop>

            {{-- Close button --}}
            <button type="button" x-on:click="close()"
                class="absolute right-3 top-3 z-20 flex h-8 w-8 items-center justify-center rounded-full bg-black/40 text-white backdrop-blur-sm transition hover:bg-black/60">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" x2="6" y1="6" y2="18"/><line x1="6" x2="18" y1="6" y2="18"/></svg>
            </button>

            {{-- Counter badge (multi) --}}
            @if ($isCarousel)
                <div class="absolute left-3 top-3 z-20 rounded-full bg-black/50 px-2.5 py-0.5 text-xs font-medium text-white backdrop-blur-sm">
                    <span x-text="current + 1"></span> / {{ $count }}
                </div>
            @endif

            {{-- Slides --}}
            @foreach ($notifs as $i => $notif)
                <div x-show="current === {{ $i }}" x-cloak
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

                    {{-- Banner image --}}
                    @if ($notif->image)
                        <div class="relative h-40 w-full overflow-hidden sm:h-52">
                            <img src="{{ $notif->image }}" alt="{{ $notif->title }}"
                                class="h-full w-full object-cover" loading="lazy" />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
                        </div>
                    @else
                        <div class="relative h-16 w-full
                            {{ match($notif->type) {
                                'success' => 'bg-gradient-to-r from-green-500 to-emerald-600',
                                'warning' => 'bg-gradient-to-r from-amber-500 to-orange-600',
                                'error' => 'bg-gradient-to-r from-red-500 to-rose-600',
                                default => 'bg-gradient-to-r from-primary-600 to-secondary-700',
                            } }}">
                        </div>
                    @endif

                    {{-- Content --}}
                    <div class="p-5 sm:p-6">
                        {{-- Type badge --}}
                        <span class="mb-2 inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[11px] font-semibold uppercase tracking-wider
                            {{ match($notif->type) {
                                'success' => 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300',
                                'warning' => 'bg-amber-100 text-amber-700 dark:bg-amber-900 dark:text-amber-300',
                                'error' => 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300',
                                default => 'bg-primary-100 text-primary-700 dark:bg-primary-900 dark:text-primary-300',
                            } }}">
                            {{ ucfirst($notif->type) }}
                        </span>

                        <h3 class="text-lg font-bold text-gray-900 dark:text-white sm:text-xl">{{ $notif->title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-gray-600 dark:text-gray-400">{{ $notif->body }}</p>

                        {{-- Inline image --}}
                        @if ($notif->content_type === 'image' && $notif->content_url)
                            <div class="mt-4 overflow-hidden rounded-xl border border-gray-200 dark:border-gray-700">
                                <img src="{{ $notif->content_url }}" alt="{{ $notif->title }}"
                                    class="w-full object-contain" style="max-height: 300px;" loading="lazy" />
                            </div>
                        @endif

                        {{-- PDF link --}}
                        @if ($notif->content_type === 'pdf' && $notif->content_url)
                            <a href="{{ $notif->content_url }}" target="_blank" rel="noopener"
                                class="mt-4 flex items-center gap-3 rounded-xl border border-gray-200 p-3 transition hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-800">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-red-100 dark:bg-red-900/50">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-red-600 dark:text-red-400"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-medium text-gray-900 dark:text-white">View PDF Document</p>
                                    <p class="text-xs text-gray-500">Opens in a new tab</p>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 text-gray-400"><path d="M15 3h6v6"/><path d="M10 14 21 3"/><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/></svg>
                            </a>
                        @endif

                        {{-- Action buttons --}}
                        <div class="mt-5 flex flex-col gap-2.5 sm:flex-row">
                            @if ($notif->button_label && $notif->button_url)
                                <a href="{{ $notif->button_url }}" x-on:click="close()"
                                    class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold text-white transition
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
                            @if ($isCarousel)
                                <button type="button" x-on:click="next()"
                                    class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-800">
                                    <span x-text="current < {{ $count - 1 }} ? 'Next' : 'Close'" x-cloak></span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                                </button>
                            @else
                                <button type="button" x-on:click="close()"
                                    class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-800">
                                    Close
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- Navigation arrows (multi) --}}
            @if ($isCarousel)
                <button type="button" x-show="current > 0" x-on:click="prev()"
                    class="absolute left-2 top-1/2 z-20 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-gray-700 shadow-md transition hover:bg-white dark:bg-gray-800/90 dark:text-gray-300 dark:hover:bg-gray-800">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                </button>
                <button type="button" x-show="current < {{ $count - 1 }}" x-on:click="next()"
                    class="absolute right-2 top-1/2 z-20 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-gray-700 shadow-md transition hover:bg-white dark:bg-gray-800/90 dark:text-gray-300 dark:hover:bg-gray-800">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                </button>
            @endif

            {{-- Dots (multi) --}}
            @if ($isCarousel)
                <div class="flex items-center justify-center gap-1.5 px-5 pb-4 pt-1">
                    @foreach ($notifs as $i => $notif)
                        <button type="button" x-on:click="goTo({{ $i }})"
                            class="h-2 rounded-full transition-all duration-200"
                            :class="current === {{ $i }}
                                ? 'w-6 bg-primary-600 dark:bg-primary-400'
                                : 'w-2 bg-gray-300 hover:bg-gray-400 dark:bg-gray-600 dark:hover:bg-gray-500'">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <script>
        function notifCarousel(total) {
            return {
                active: false,
                current: 0,
                total: total,
                init() {
                    if (!localStorage.getItem('notif_popup_dismissed')) {
                        setTimeout(() => { this.active = true; }, 1500);
                    }
                },
                next() {
                    if (this.current < this.total - 1) {
                        this.current++;
                    } else {
                        this.close();
                    }
                },
                prev() {
                    if (this.current > 0) this.current--;
                },
                goTo(i) {
                    this.current = i;
                },
                close() {
                    this.active = false;
                    localStorage.setItem('notif_popup_dismissed', '1');
                }
            };
        }
    </script>
@endif
