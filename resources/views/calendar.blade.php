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
                                <div class="h-full flex flex-col justify-between p-2 {{ $day['isCurrentMonth'] ? 'bg-white' : 'bg-gray-50' }} rounded-lg">
                                    <div class="text-right {{ $day['isCurrentMonth'] ? 'text-gray-700' : 'text-gray-400' }} font-medium">
                                        {{ $day['day'] }}
                                    </div>
                                    @if($day['isCurrentMonth'])
                                        <div class="flex justify-center items-end">
                                            @if(isset($day['healthRecord']))
                                                <div class="w-3 h-3 rounded-full 
                                                    {{ $day['healthRecord']->condition === 'good' ? 'bg-green-500' : 
                                                       ($day['healthRecord']->condition === 'normal' ? 'bg-yellow-500' : 'bg-red-500') }}">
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

    <!-- 体調記録用モーダル（オプション） -->
    <div id="healthRecordModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <h3 class="text-lg font-semibold mb-4">体調を記録</h3>
            <form id="healthRecordForm" action="{{ route('health-record.store') }}" method="POST">
                @csrf
                <input type="hidden" name="date" id="selectedDate">
                <div class="mb-4">
                    <label for="condition" class="block text-sm font-medium text-gray-700">体調</label>
                    <select name="condition" id="condition" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        <option value="good">良好</option>
                        <option value="normal">普通</option>
                        <option value="bad">不調</option>
                    </select>
                </div>
                <div class="flex justify-end">
                    <button type="button" onclick="closeModal()" class="mr-2 px-4 py-2 bg-gray-300 text-gray-800 rounded">キャンセル</button>
                    <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded">保存</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

<script>
function openModal(date) {
    document.getElementById('selectedDate').value = date;
    document.getElementById('healthRecordModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('healthRecordModal').classList.add('hidden');
}

// 各日付セルにクリックイベントを追加
document.querySelectorAll('.aspect-square').forEach(cell => {
    cell.addEventListener('click', function() {
        const date = this.querySelector('div').dataset.date;
        if (date) {
            openModal(date);
        }
    });
});
</script>