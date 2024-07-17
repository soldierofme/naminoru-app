<x-app-layout>
    <div class="py-12 bg-blue-50">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
                <div class="p-6 bg-gradient-to-r from-blue-100 to-blue-50">
                    <div class="flex items-center justify-between mb-4">
                        <a href="{{ route('calendar.index', ['month' => \Carbon\Carbon::parse($date)->format('Y-m')]) }}" class="text-blue-500 hover:text-blue-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </a>
                        <div class="text-2xl font-bold text-blue-800">
                            {{ \Carbon\Carbon::parse($date)->format('Y年m月d日') }}
                        </div>
                        <div></div>
                    </div>
                    <div class="space-y-4">
                        @forelse($appointments as $appointment)
                            <div class="bg-white p-4 rounded-lg shadow-md">
                                <div class="text-lg font-semibold text-blue-800">
                                    {{ $appointment->familyMember->name }}
                                </div>
                                <div class="text-sm text-blue-600">
                                    {{ $appointment->hospital_name }}
                                </div>
                                @if(isset($appointment->is_google_event))
                                    <div class="text-xs text-green-600">Google Calendar Event</div>
                                @endif
                            </div>
                        @empty
                            <div class="text-center text-blue-800">
                                この日の予定はありません。
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
