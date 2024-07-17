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
                                <p class="text-sm text-gray-600">病院予約日と病院名:</p>
                                @foreach($member->hospitalAppointments as $appointment)
                                    <p class="text-sm text-gray-600 ml-4">
                                        - {{ $appointment->hospital_name }}: <span class="font-medium">{{ $appointment->appointment_date }}</span>
                                    </p>
                                @endforeach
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

                                <!-- アップロードされたドキュメント表示部分 -->
                                <div class="mt-2">
                                    <p class="text-sm font-medium text-gray-700">アップロードされたドキュメント:</p>
                                    @forelse($member->documents as $document)
                                        <div class="flex items-center space-x-2 mt-1">
                                            <a href="{{ asset('storage/' . $document->file_path) }}" target="_blank" class="text-blue-600 hover:underline">
                                                {{ $document->file_name }} ({{ ucfirst($document->document_type) }})
                                            </a>
                                        </div>
                                    @empty
                                        <p class="text-sm text-gray-500">ドキュメントはありません</p>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                        
                        <!-- 編集、削除、共有アイコン -->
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
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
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
                            <label class="block text-sm font-medium text-gray-700">病院と予約日</label>
                            <div class="mt-1 space-y-2" id="hospital-appointment-container">
                                <div class="flex items-center space-x-2">
                                    <select name="hospital_names[]" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                        <option value="">病院を選択してください</option>
                                        <option value="ポニー小児科">ポニー小児科</option>
                                        <option value="緑小児歯科">緑小児歯科</option>
                                        <option value="さくら耳鼻科">さくら耳鼻科</option>
                                        <option value="オンラインクリニクス">オンラインクリニクス</option>
                                    </select>
                                    <input type="date" name="hospital_dates[]" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                </div>
                            </div>
                            <button type="button" class="mt-2 text-sm text-blue-600 hover:text-blue-800" onclick="addHospitalAppointmentField()">
                                + さらに病院を追加
                            </button>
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
                        <!-- ドキュメントアップロード部分 -->
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700">書類アップロード</label>
                            <div class="mt-1 space-y-2" id="document-upload-container">
                                <div class="flex items-center space-x-2">
                                    <select name="document_types[]" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                        <option value="receipt">領収書</option>
                                        <option value="prescription">処方箋</option>
                                        <option value="allergy">アレルギー</option>
                                        <option value="medical_statement">診療明細</option>
                                        <option value="other">その他</option>
                                    </select>
                                    <input type="file" name="documents[]" class="block w-full text-sm text-gray-500
                                        file:mr-4 file:py-2 file:px-4
                                        file:rounded-full file:border-0
                                        file:text-sm file:font-semibold
                                        file:bg-blue-50 file:text-blue-700
                                        hover:file:bg-blue-100
                                    ">
                                </div>
                            </div>
                            <button type="button" class="mt-2 text-sm text-blue-600 hover:text-blue-800" onclick="addDocumentUploadField()">
                                + さらに書類を追加
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="mt-4 inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring focus:ring-blue-300 disabled:opacity-25 transition">
                        追加
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
    function addDocumentUploadField() {
        const container = document.getElementById('document-upload-container');
        const newField = document.createElement('div');
        newField.classList.add('flex', 'items-center', 'space-x-2', 'mt-2');
        newField.innerHTML = `
            <select name="document_types[]" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                <option value="receipt">領収書</option>
                <option value="prescription">処方箋</option>
                <option value="allergy">アレルギー</option>
                <option value="medical_statement">診療明細</option>
                <option value="other">その他</option>
            </select>
            <input type="file" name="documents[]" class="block w-full text-sm text-gray-500
                file:mr-4 file:py-2 file:px-4
                file:rounded-full file:border-0
                file:text-sm file:font-semibold
                file:bg-blue-50 file:text-blue-700
                hover:file:bg-blue-100
            ">
        `;
        container.appendChild(newField);
    }

    function addHospitalAppointmentField() {
        const container = document.getElementById('hospital-appointment-container');
        const newField = document.createElement('div');
        newField.classList.add('flex', 'items-center', 'space-x-2', 'mt-2');
        newField.innerHTML = `
            <select name="hospital_names[]" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                <option value="">病院を選択してください</option>
                <option value="ポニー小児科">ポニー小児科</option>
                <option value="緑小児歯科">緑小児歯科</option>
                <option value="さくら耳鼻科">さくら耳鼻科</option>
                <option value="オンラインクリニクス">オンラインクリニクス</option>
            </select>
            <input type="date" name="hospital_dates[]" class="rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
        `;
        container.appendChild(newField);
    }
    </script>
</x-app-layout>
