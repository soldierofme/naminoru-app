<x-app-layout>
    <div class="py-12 bg-blue-50">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
                <div class="p-6 bg-gradient-to-r from-blue-100 to-blue-50">
                    <!-- カレンダーヘッダー部分 (変更なし) -->
                    
                    <!-- カレンダーグリッド -->
                    <div class="grid grid-cols-7 gap-2">
                        @foreach(['日', '月', '火', '水', '木', '金', '土'] as $index => $dayOfWeek)
                            <div class="text-center font-medium text-blue-700 {{ $index === 0 ? 'text-red-500' : ($index === 6 ? 'text-blue-500' : '') }}">
                                {{ $dayOfWeek }}
                            </div>
                        @endforeach

                        @foreach($calendar as $day)
                            <div class="aspect-square">
                                <div class="h-full flex flex-col p-2 {{ $day['isCurrentMonth'] ? 'bg-white' : 'bg-blue-50' }} rounded-lg shadow-sm transition duration-150 ease-in-out hover:shadow-md overflow-hidden" data-date="{{ $day['date'] }}">
                                    <div class="text-right {{ $day['isCurrentMonth'] ? 'text-blue-800' : 'text-blue-400' }} font-medium mb-1">
                                        {{ $day['day'] }}
                                    </div>
                                    @if($day['isCurrentMonth'] && $day['appointments']->isNotEmpty())
                                        <div class="flex-grow overflow-y-auto">
                                            @foreach($day['appointments'] as $appointment)
                                                <div class="{{ isset($appointment->is_google_event) ? 'bg-green-200 text-green-800' : 'bg-blue-200 text-blue-800' }} rounded px-2 py-1 mb-1 text-xs leading-tight">
                                                    <div class="font-semibold truncate">{{ $appointment->familyMember->name }}</div>
                                                    <div class="truncate">{{ $appointment->hospital_name }}</div>
                                                </div>
                                            @endforeach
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
</x-app-layout>