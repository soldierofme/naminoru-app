<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h2 class="text-2xl font-semibold text-gray-800 mb-4">カレンダー</h2>
                    
                    <div class="flex justify-between items-center mb-4">
                        <a href="{{ route('calendar', ['month' => $previousMonth]) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            前月
                        </a>
                        <h3 class="text-xl font-semibold">{{ $currentMonth->format('Y年n月') }}</h3>
                        <a href="{{ route('calendar', ['month' => $nextMonth]) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            次月
                        </a>
                    </div>

                    <div class="grid grid-cols-7 gap-2">
                        @foreach(['日', '月', '火', '水', '木', '金', '土'] as $dayOfWeek)
                            <div class="text-center font-bold">{{ $dayOfWeek }}</div>
                        @endforeach

                        @foreach($calendar as $day)
                            <div class="border p-2 h-24 {{ $day['isCurrentMonth'] ? 'bg-white' : 'bg-gray-100' }}">
                                <div class="text-right {{ $day['isCurrentMonth'] ? 'text-gray-800' : 'text-gray-400' }}">
                                    {{ $day['day'] }}
                                </div>
                                <!-- ここに各日付のイベントや記録を表示できます -->WWW笑笑笑
                                </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
