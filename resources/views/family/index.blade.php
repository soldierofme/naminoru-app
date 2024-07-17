<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <h2 class="text-2xl font-bold mb-4">家族データ一覧</h2>
                
                @foreach($familyMembers as $member)
                    <div class="mb-4 p-4 border border-gray-200 rounded-lg shadow-sm relative bg-white">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 mr-4">
                                @if($member->icon)
                                    <img src="{{ asset('storage/' . $member->icon) }}" alt="{{ $member->name }}" class="h-12 w-12 rounded-full object-cover">
                                @else
                                    <div class="h-12 w-12 rounded-full bg-gray-300 flex items-center justify-center">
                                        <span class="text-xl font-semibold text-gray-600">{{ substr($member->name, 0, 1) }}</span>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-grow">
                                <p class="font-bold text-lg text-gray-800 mb-2">{{ $member->name }}</p>
                                <p class="text-sm text-gray-600">体温: <span class="font-medium">{{ $member->temperature }}°C</span></p>
                                <p class="text-sm text-gray-600">次回病院: <span class="font-medium">{{ $member->next_hospital_visit }}</span></p>
                                <p class="text-sm text-gray-600">生年月日: <span class="font-medium">{{ $member->birth_date }}</span></p>
                                <p class="text-sm text-gray-600">体重・身長・BMI: <span class="font-medium">{{ $member->weight_height_bmi }}</span></p>
                                <p class="text-sm text-gray-600">薬:
                                    <span class="font-medium">
                                        @if($member->medications->isNotEmpty())
                                            {{ $member->medications->pluck('name')->implode(', ') }}
                                        @else
                                            なし
                                        @endif
                                    </span>
                                </p>
                                <p class="text-sm text-gray-600">現在の状態: <span class="font-medium">{{ $member->current_condition }}</span></p>
                                <p class="text-sm text-gray-600">アップロードファイル: <span class="font-medium">{{ $member->uploaded_files }}</span></p>
                                <p class="text-sm text-gray-600">予防接種記録: <span class="font-medium">{{ $member->preventive_care_record }}</span></p>
                            </div>
                        </div>
                        
                        <!-- 編集、削除、LINEシェアアイコン -->
                        <div class="absolute bottom-2 right-2 flex space-x-2">
                            <a href="{{ route('family.edit', $member->id) }}" class="text-blue-500 hover:text-blue-700 transition duration-150 ease-in-out">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg>
                            </a>
                            <form action="{{ route('family.destroy', $member->id) }}" method="POST" onsubmit="return confirm('本当に削除しますか？');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 transition duration-150 ease-in-out">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                            <a href="{{ route('family.share', $member->id) }}" class="text-green-500 hover:text-green-700 transition duration-150 ease-in-out" target="_blank">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M19.365 9.863c.349 0 .63.285.63.631 0 .345-.281.63-.63.63H17.61v1.125h1.755c.349 0 .63.283.63.63 0 .344-.281.629-.63.629h-1.755v1.125h1.755c.349 0 .63.283.63.63 0 .345-.281.63-.63.63H15.98v1.125c0 .345-.282.63-.63.63-.347 0-.63-.285-.63-.63v-1.125H7.61v1.125c0 .345-.282.63-.63.63-.346 0-.63-.285-.63-.63v-1.125H4.64c-.35 0-.63-.285-.63-.63 0-.347.28-.63.63-.63h1.755v-1.125H4.64c-.35 0-.63-.285-.63-.63 0-.346.28-.629.63-.629h1.755v-1.125H4.64c-.35 0-.63-.285-.63-.63 0-.346.28-.631.63-.631h1.755V9.23c0-.346.284-.63.63-.63.348 0 .63.284.63.63v1.125h7.11V9.23c0-.346.282-.63.63-.63.348 0 .63.284.63.63v1.125h1.755zm-3.855 3.016v-1.125H7.61v1.125h7.9zm0-2.016v-1.125H7.61v1.125h7.9z"/>
                                </svg>
                            </a>
                        </div>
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
                            <label class="block text-sm font-medium text-gray-700">薬</label>
                            <div class="mt-1 grid grid-cols-2 gap-2">
                                @foreach($medications as $medication)
                                    <div>
                                        <label class="inline-flex items-center">
                                            <input type="checkbox" name="medications[]" value="{{ $medication->id }}" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                            <span class="ml-2">{{ $medication->name }}</span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div>
                            <label for="current_condition" class="block text-sm font-medium text-gray-700">現在の状態</label>
                            <textarea name="current_condition" id="current_condition" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"></textarea>
                        </div>
                        <div>
                            <label for="uploaded_files" class="block text-sm font-medium text-gray-700">アップロードファイル</label>
                            <input type="text" name="uploaded_files" id="uploaded_files" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                        <div>
                            <label for="preventive_care_record" class="block text-sm font-medium text-gray-700">予防接種記録</label>
                            <textarea name="preventive_care_record" id="preventive_care_record" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"></textarea>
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