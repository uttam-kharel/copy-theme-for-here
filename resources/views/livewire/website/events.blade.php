<div class="min-h-screen bg-gray-50 dark:bg-gray-900 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Events & Camps</h1>
        <p class="text-gray-600 dark:text-gray-400 mb-8">Upcoming health camps, workshops, and events</p>

        <div class="flex gap-2 mb-8">
            <button wire:click="$set('view', 'upcoming')" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ $view === 'upcoming' ? 'bg-primary text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-400' }}">Upcoming Events</button>
            <button wire:click="$set('view', 'past')" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ $view === 'past' ? 'bg-primary text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-400' }}">Past Events</button>
        </div>

        @php $events = $view === 'upcoming' ? $upcoming : $past; @endphp

        @if(count($events))
            <div class="space-y-6">
                @foreach($events as $event)
                <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 overflow-hidden flex flex-col sm:flex-row">
                    @if($event['image'])
                    <div class="sm:w-48 h-40 sm:h-auto bg-gray-100 dark:bg-gray-700 shrink-0">
                        <img src="{{ $event['image'] }}" alt="{{ $event['title'] }}" class="w-full h-full object-cover" />
                    </div>
                    @endif
                    <div class="p-6 flex-1">
                        <div class="flex flex-wrap gap-3 items-center mb-2">
                            @if($event['date'])
                            <span class="inline-flex items-center gap-1 text-xs font-medium text-primary bg-primary/10 px-2.5 py-1 rounded-full">
                                <x-ui.icon name="calendar" class="h-3 w-3" />
                                {{ \Carbon\Carbon::parse($event['date'])->format('M d, Y') }}
                            </span>
                            @endif
                            @if($event['time'])
                            <span class="inline-flex items-center gap-1 text-xs font-medium text-gray-600 dark:text-gray-400 bg-gray-100 dark:bg-gray-700 px-2.5 py-1 rounded-full">
                                <x-ui.icon name="clock" class="h-3 w-3" />
                                {{ $event['time'] }}
                            </span>
                            @endif
                            @if($event['location'])
                            <span class="inline-flex items-center gap-1 text-xs font-medium text-gray-600 dark:text-gray-400 bg-gray-100 dark:bg-gray-700 px-2.5 py-1 rounded-full">
                                <x-ui.icon name="map-pin" class="h-3 w-3" />
                                {{ $event['location'] }}
                            </span>
                            @endif
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-1">{{ $event['title'] }}</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-3">{!! strip_tags($event['description']) !!}</p>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12 bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700">
                <x-ui.icon name="calendar" class="h-12 w-12 text-gray-300 mx-auto mb-3" />
                <p class="text-gray-500">No {{ $view }} events at this time</p>
            </div>
        @endif
    </div>
</div>
