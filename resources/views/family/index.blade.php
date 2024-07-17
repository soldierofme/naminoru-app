<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <h2 class="text-2xl font-bold mb-4">家族データ一覧</h2>
                
                <!-- 既存の家族メンバー一覧 -->
                @foreach($familyMembers as $member)
                    <div class="mb-4 p-4 border rounded">
                        <div class="flex-shrink-0 mr-4">
                            @if($member->icon)
                                <img src="{{ asset('storage/' . $member->icon) }}" alt="{{ $member->name }}" class="h-12 w-12 rounded-full">
                            @else
                                <div class="h-12 w-12 rounded-full bg-gray-300 flex items-center justify-center">
                                    <span class="text-xl text-gray-600">{{ substr($member->name, 0, 1) }}</span>
                                </div>
                            @endif
                        </div>
                        <p class="font-bold">{{ $member->name }}</p>
                        <p>体温: {{ $member->temperature }}°C</p>
                        <p>次回病院: {{ $member->next_hospital_visit }}</p>
                        <p>生年月日: {{ $member->birth_date }}</p>
                        <p>体重・身長・BMI: {{ $member->weight_height_bmi }}</p>
                        <p>現在の薬: {{ $member->current_medication }}</p>
                        <p>過去の薬: {{ $member->past_medication }}</p>
                        <p>現在の状態: {{ $member->current_condition }}</p>
                        <p>アップロードファイル: {{ $member->uploaded_files }}</p>
                        <p>予防接種記録: {{ $member->preventive_care_record }}</p>
                    </div>
                @endforeach

                <!-- 新規家族メンバー追加フォーム -->
                <form action="{{ route('family.store') }}" method="POST" enctype="multipart/form-data" class="mt-6">
                    @csrf
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">名前</label>
                            <input type="text" name="name" id="name" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                        <div>
                            <label for="icon" class="block text-sm font-medium text-gray-700">アイコン</label>
                            <input type="file" name="icon" id="icon" class="mt-1 block w-full">
                        </div>
                        <div>
                            <label for="birth_date" class="block text-sm font-medium text-gray-700">生年月日</label>
                            <input type="date" name="birth_date" id="birth_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                        <div>
                            <label for="temperature" class="block text-sm font-medium text-gray-700">体温</label>
                            <input type="number" step="0.1" name="temperature" id="temperature" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                        <div>
                            <label for="next_hospital_visit" class="block text-sm font-medium text-gray-700">次回病院</label>
                            <input type="date" name="next_hospital_visit" id="next_hospital_visit" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                        <div>
                            <label for="weight_height_bmi" class="block text-sm font-medium text-gray-700">体重・身長・BMI</label>
                            <input type="text" name="weight_height_bmi" id="weight_height_bmi" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                        <div>
                            <label for="current_medication" class="block text-sm font-medium text-gray-700">現在の薬</label>
                            <input type="text" name="current_medication" id="current_medication" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                        <div>
                            <label for="past_medication" class="block text-sm font-medium text-gray-700">過去の薬</label>
                            <input type="text" name="past_medication" id="past_medication" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                        <div>
                            <label for="current_condition" class="block text-sm font-medium text-gray-700">現在の状態</label>
                            <input type="text" name="current_condition" id="current_condition" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                        <div>
                            <label for="uploaded_files" class="block text-sm font-medium text-gray-700">アップロードファイル</label>
                            <input type="text" name="uploaded_files" id="uploaded_files" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                        <div>
                            <label for="preventive_care_record" class="block text-sm font-medium text-gray-700">予防接種記録</label>
                            <input type="text" name="preventive_care_record" id="preventive_care_record" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                    </div>
                    <button type="submit" class="mt-4 inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring focus:ring-blue-300 disabled:opacity-25 transition">
                        追加
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>