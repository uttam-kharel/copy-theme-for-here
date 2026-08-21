@php
    use \App\Models\Setting;
@endphp

<div x-data="{
    open: false,
    query: '',
    results: [],
    loading: false,
    init() {
        $watch('query', (val) => {
            if (val.length >= 2) {
                this.loading = true;
                Livewire.dispatch('search-site', { query: val });
            } else {
                this.results = [];
            }
        });
        window.addEventListener('open-search', () => this.open = true);
        window.addEventListener('close-search', () => this.open = false);
        document.addEventListener('keydown', (e) => {
            if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
                e.preventDefault();
                this.open = !this.open;
            }
            if (e.key === 'Escape') this.open = false;
        });
    }
}" x-show="open" x-transition.opacity x-cloak class="fixed inset-0 z-[250] flex items-start justify-center pt-[15vh]">
    <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" x-on:click="open = false"></div>
    <div class="relative z-10 w-full max-w-2xl mx-4 bg-white rounded-2xl shadow-2xl overflow-hidden" x-transition.scale>
        <div class="flex items-center gap-3 px-5 py-4 border-b border-gray-100">
            <x-ui.icon name="search" class="h-5 w-5 text-gray-400 shrink-0" />
            <input x-model="query" x-ref="searchInput" x-init="$watch('open', v => v && setTimeout(() => $refs.searchInput.focus(), 100))"
                type="text" placeholder="{{ Setting::get('search_placeholder', 'Search departments, doctors, services...') }}"
                class="flex-1 text-lg outline-none bg-transparent text-gray-900 placeholder-gray-400" />
            <kbd class="hidden sm:inline-flex items-center px-2 py-0.5 text-xs font-mono text-gray-400 bg-gray-100 rounded">ESC</kbd>
        </div>
        <div class="max-h-[50vh] overflow-y-auto p-3" x-ref="resultsContainer">
            <template x-if="loading && query.length >= 2">
                <div class="flex items-center justify-center py-8 text-gray-400">
                    <svg class="animate-spin h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    Searching...
                </div>
            </template>
            <template x-if="!loading && query.length >= 2 && results.length === 0">
                <div class="text-center py-8 text-gray-400">
                    <x-ui.icon name="search" class="h-8 w-8 mx-auto mb-2 opacity-40" />
                    No results found for "<span x-text="query" class="font-medium text-gray-600"></span>"
                </div>
            </template>
            <template x-for="(group, index) in results" :key="index">
                <div class="mb-3">
                    <div class="px-3 py-1.5 text-xs font-semibold uppercase tracking-wider text-gray-400" x-text="group.title"></div>
                    <template x-for="item in group.items" :key="item.url">
                        <a :href="item.url" class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-gray-50 transition-colors group" x-on:click="open = false">
                            <div class="h-8 w-8 rounded-lg flex items-center justify-center shrink-0" :class="item.color || 'bg-primary/10 text-primary'">
                                <span x-html="item.icon || '📄'"></span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="text-sm font-medium text-gray-900 truncate group-hover:text-primary" x-text="item.title"></div>
                                <div class="text-xs text-gray-400 truncate" x-text="item.subtitle"></div>
                            </div>
                            <x-ui.icon name="arrow-right" class="h-4 w-4 text-gray-300 opacity-0 group-hover:opacity-100 transition-opacity shrink-0" />
                        </a>
                    </template>
                </div>
            </template>
            <template x-if="query.length < 2">
                <div class="py-8 text-center text-gray-400">
                    <x-ui.icon name="search" class="h-8 w-8 mx-auto mb-2 opacity-40" />
                    <p class="text-sm">Type at least 2 characters to search</p>
                    <div class="mt-4 flex flex-wrap gap-2 justify-center">
                        <template x-for="tag in ['Departments', 'Doctors', 'Services', 'Blog']">
                            <button x-on:click="query = tag.toLowerCase()" class="px-3 py-1 text-xs bg-gray-100 rounded-full hover:bg-primary/10 hover:text-primary transition-colors" x-text="tag"></button>
                        </template>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>
