<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-blue-800 leading-tight">
            {{ __('日々の体調を記録') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-blue-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-8">
                <h2 class="text-3xl font-bold mb-6 text-blue-800">日々の体調を記録</h2>
                <form action="{{ route('health-data.store') }}" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label for="date" class="block text-sm font-medium text-gray-700">日付</label>
                            <input type="text" name="date" id="date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" placeholder="年/月/日">
                        </div>
                        <div>
                            <label for="mood" class="block text-sm font-medium text-gray-700">気分</label>
                            <input type="text" name="mood" id="mood" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                        <div>
                            <label for="energy_level" class="block text-sm font-medium text-gray-700">エネルギーレベル (1-10)</label>
                            <input type="number" name="energy_level" id="energy_level" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" min="1" max="10">
                        </div>
                        <div>
                            <label for="pain_level" class="block text-sm font-medium text-gray-700">痛みのレベル (1-10)</label>
                            <input type="number" name="pain_level" id="pain_level" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" min="1" max="10">
                        </div>
                        <div>
                            <label for="memo" class="block text-sm font-medium text-gray-700">メモ</label>
                            <textarea name="memo" id="memo" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"></textarea>
                        </div>
                        <div class="flex justify-end">
                            <a href="{{ url('/input') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring focus:ring-blue-300 disabled:opacity-25 transition">
                                記録する
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
