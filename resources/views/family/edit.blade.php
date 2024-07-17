<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('家族メンバーの編集') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h1 class="text-3xl font-bold mb-6">家族メンバーを編集</h1>
                    @if(session('success'))
                        <div class="bg-green-500 text-white font-bold py-2 px-4 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif
                    <form action="{{ route('family.update', $familyMember) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="name">名前</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $familyMember->name) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="birth_date">生年月日</label>
                            <input type="date" name="birth_date" id="birth_date" value="{{ old('birth_date', $familyMember->birth_date) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="temperature">体温</label>
                            <input type="number" step="0.1" name="temperature" id="temperature" value="{{ old('temperature', $familyMember->temperature) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="next_hospital_visit">次回病院</label>
                            <input type="date" name="next_hospital_visit" id="next_hospital_visit" value="{{ old('next_hospital_visit', $familyMember->next_hospital_visit) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="weight_height_bmi">体重・身長・BMI</label>
                            <input type="text" name="weight_height_bmi" id="weight_height_bmi" value="{{ old('weight_height_bmi', $familyMember->weight_height_bmi) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                        </div>
                        
                        <!-- 薬の選択 -->
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">薬</label>
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2">
                                @foreach($medications as $medication)
                                    <div>
                                        <label class="inline-flex items-center">
                                            <input type="checkbox" name="medications[]" value="{{ $medication->id }}"
                                                   class="form-checkbox h-5 w-5 text-blue-600"
                                                   {{ $familyMember->medications->contains($medication->id) ? 'checked' : '' }}>
                                            <span class="ml-2 text-gray-700">{{ $medication->name }}</span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="current_condition">現在の状態</label>
                            <textarea name="current_condition" id="current_condition" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">{{ old('current_condition', $familyMember->current_condition) }}</textarea>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="uploaded_files">アップロードファイル</label>
                            <input type="text" name="uploaded_files" id="uploaded_files" value="{{ old('uploaded_files', $familyMember->uploaded_files) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="preventive_care_record">予防接種記録</label>
                            <textarea name="preventive_care_record" id="preventive_care_record" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">{{ old('preventive_care_record', $familyMember->preventive_care_record) }}</textarea>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="icon">アイコン</label>
                            <input type="file" name="icon" id="icon" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                        </div>
                        <div class="flex items-center justify-between">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                更新する
                            </button>
                            <a href="{{ route('family.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                キャンセル
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>