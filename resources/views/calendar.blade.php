<x-app-layout>
    <div class="py-12 bg-blue-50">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
                <div class="p-6 bg-gradient-to-r from-blue-100 to-blue-50">
                    <!-- カレンダーヘッダー部分 -->
                    <div class="flex items-center justify-between mb-4">
                        <a href="?month={{ $previousMonth }}" class="text-blue-500 hover:text-blue-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </a>
                        <div class="text-2xl font-bold text-blue-800">
                            {{ $currentMonth }} {{ $currentYear }}
                        </div>
                        <a href="?month={{ $nextMonth }}" class="text-blue-500 hover:text-blue-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                    
                    <!-- カレンダーグリッド -->
                    <div class="grid grid-cols-7 gap-2">
                        @foreach(['日', '月', '火', '水', '木', '金', '土'] as $index => $dayOfWeek)
                            <div class="text-center font-medium text-blue-700 {{ $index === 0 ? 'text-red-500' : ($index === 6 ? 'text-blue-500' : '') }}">
                                {{ $dayOfWeek }}
                            </div>
                        @endforeach

                        @foreach($calendar as $day)
                            <div class="aspect-square">
                                <a href="{{ route('calendar.showDay', ['date' => $day['date']]) }}">
                                    <div class="h-full flex flex-col p-2 {{ $day['isCurrentMonth'] ? 'bg-white' : 'bg-blue-50' }} rounded-lg shadow-sm transition duration-150 ease-in-out hover:shadow-md overflow-hidden" data-date="{{ $day['date'] }}">
                                      <div class="text-right {{ $day['isCurrentMonth'] ? 'text-blue-800' : 'text-blue-400' }} font-medium mb-1">
                                        {{ $day['day'] }}
                                      </div>
                                      @if($day['isCurrentMonth'])
                                        <!-- デバッグ出力 -->
                                        <!-- <div class="text-xs text-red-500">
                                             Mood: {{ $day['mood'] ?? 'None' }}
                                             </div> -->
                                        @if(isset($day['mood']))
                                          <div class="flex-grow flex items-center justify-center">
                                            <img src="{{ asset('images/button-' . $day['mood'] . '.svg') }}" alt="Mood {{ $day['mood'] }}" class="w-14 h-14">
                                          </div>
                                        @endif
                                        @if($day['appointments']->isNotEmpty())
                                          <div class="flex-grow overflow-y-auto">
                                                @foreach($day['appointments'] as $appointment)
                                                    <div class="{{ isset($appointment->is_google_event) ? 'bg-green-200 text-green-800' : 'bg-blue-200 text-blue-800' }} rounded px-2 py-1 mb-1 text-xs leading-tight">
                                                        <div class="font-semibold truncate">{{ $appointment->familyMember->name }}</div>
                                                        <div class="truncate">{{ $appointment->hospital_name }}</div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                      @endif
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
