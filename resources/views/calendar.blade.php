<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white">
                    <div class="flex justify-between items-center mb-8">
                        <h3 class="text-2xl font-bold text-gray-800">{{ $currentMonth->format('Y年n月') }}</h3>
                        <div class="flex space-x-4">
                            <a href="{{ route('calendar', ['month' => $previousMonth]) }}" class="text-gray-600 hover:text-gray-800">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                            </a>
                            <a href="{{ route('calendar', ['month' => $nextMonth]) }}" class="text-gray-600 hover:text-gray-800">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-7 gap-4">
                        @foreach(['S', 'M', 'T', 'W', 'T', 'F', 'S'] as $dayOfWeek)
                            <div class="text-center font-medium text-gray-400">{{ $dayOfWeek }}</div>
                        @endforeach

                        @foreach($calendar as $day)
                            <div class="aspect-square">
                                <div class="h-full flex flex-col justify-between p-2 {{ $day['isCurrentMonth'] ? 'bg-white' : 'bg-gray-50' }} rounded-lg" data-date="{{ $day['date'] }}">
                                    <div class="text-right {{ $day['isCurrentMonth'] ? 'text-gray-700' : 'text-gray-400' }} font-medium">
                                        {{ $day['day'] }}
                                    </div>
                                    @if($day['isCurrentMonth'])
                                        <div class="flex justify-center items-end">
                                            @if(isset($day['healthRecord']))
                                                <div class="w-3 h-3 rounded-full 
                                                    {{ $day['healthRecord']->mood === 'good' ? 'bg-green-500' : 
                                                       ($day['healthRecord']->mood === 'normal' ? 'bg-yellow-500' : 'bg-red-500') }}">
                                                </div>
                                            @else
                                                <div class="w-3 h-3 rounded-full bg-gray-300"></div>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- モーダルの内容 -->

</x-app-layout>

<script>
    // JavaScriptコード
</script>