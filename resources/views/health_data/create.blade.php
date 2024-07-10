<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('体調の記録') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h1 class="text-3xl font-bold mb-6">日々の体調を記録</h1>
                    @if(session('success'))
                        <div class="bg-green-500 text-white font-bold py-2 px-4 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif
                    <form action="{{ route('health-data.store') }}" method="POST">
                        @csrf

                        <div class="flex items-center justify-center space-x-2 mb-4">
                            <button type="button" id="prev-day" class="px-2 py-1 bg-gray-300 rounded">前の日</button>
                            <div id="date-buttons" class="flex space-x-2">
                                <!-- 日付ボタンがここに生成されます -->
                            </div>
                            <button type="button" id="next-day" class="px-2 py-1 bg-gray-300 rounded">次の日</button>
                        </div>

                        <input type="hidden" id="record-date" name="record_date" value="{{ date('Y-m-d') }}">

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="mood">気分</label>
                            <input type="text" name="mood" id="mood" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="energy_level">エネルギーレベル (1-10)</label>
                            <input type="number" name="energy_level" id="energy_level" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required min="1" max="10">
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="pain_level">痛みのレベル (1-10)</label>
                            <input type="number" name="pain_level" id="pain_level" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required min="1" max="10">
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="notes">メモ</label>
                            <textarea name="notes" id="notes" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>
                        </div>
                        <div class="flex items-center justify-between">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                記録する
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <x-slot name="footer">
        <footer class="bg-gray-800 text-white py-4 fixed bottom-0 w-full">
            <div class="container mx-auto px-4 flex justify-between items-center">
                <a href="#" class="flex flex-col items-center transform hover:scale-110 transition duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" />
                    </svg>
                    <span class="mt-1 text-sm">話す</span>
                </a>
                <a href="{{ route('health-data.create') }}" class="flex flex-col items-center transform hover:scale-110 transition duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                    <span class="mt-1 text-sm">記録</span>
                </a>
                <a href="#" class="flex flex-col items-center transform hover:scale-110 transition duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span class="mt-1 text-sm">カレンダー</span>
                </a>
            </div>
        </footer>
    </x-slot>
</x-app-layout>

@push('scripts')
<script>
    const dateInput = document.getElementById('record-date');
    const dateButtonsContainer = document.getElementById('date-buttons');
    const selectedDate = new Date(dateInput.value);

    // 日付ボタンの生成
    function generateDateButtons(baseDate) {
        dateButtonsContainer.innerHTML = '';
        const startDate = new Date(baseDate);
        startDate.setDate(startDate.getDate() - 3);

        for (let i = 0; i < 7; i++) {
            const date = new Date(startDate);
            date.setDate(date.getDate() + i);

            const button = document.createElement('button');
            button.classList.add('px-2', 'py-1', 'bg-gray-200', 'rounded');
            button.textContent = `${date.getMonth() + 1}/${date.getDate()}`;
            button.dataset.date = date.toISOString().split('T')[0];
            button.addEventListener('click', () => selectDate(date));
            dateButtonsContainer.appendChild(button);

            if (date.toDateString() === selectedDate.toDateString()) {
                button.classList.add('bg-blue-500', 'text-white');
            }
        }
    }

    // 日付の選択
    function selectDate(date) {
        selectedDate.setTime(date.getTime());
        dateInput.value = selectedDate.toISOString().split('T')[0];
        generateDateButtons(selectedDate);
    }

    // ボタンのクリックイベント
    document.getElementById('prev-day').addEventListener('click', () => {
        selectedDate.setDate(selectedDate.getDate() - 1);
        dateInput.value = selectedDate.toISOString().split('T')[0];
        generateDateButtons(selectedDate);
    });

    document.getElementById('next-day').addEventListener('click', () => {
        selectedDate.setDate(selectedDate.getDate() + 1);
        dateInput.value = currentDate.toISOString().slice(0, 10);
