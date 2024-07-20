<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-blue-800 leading-tight">
            {{ __('家族メンバーの編集') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-blue-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-8">
                <h2 class="text-3xl font-bold mb-6 text-blue-800">家族メンバーを編集</h2>
                @if(session('success'))
                    <div class="bg-green-500 text-white font-bold py-2 px-4 rounded mb-6">
                        {{ session('success') }}
                    </div>
                @endif
                <form action="{{ route('family.update', $familyMember) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="space-y-8">
                        <!-- 基本情報セクション -->
                        <div class="bg-blue-100 p-6 rounded-lg shadow">
                            <h3 class="text-xl font-semibold mb-4 text-blue-800">基本情報</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-blue-700">名前</label>
                                    <input type="text" name="name" id="name" value="{{ old('name', $familyMember->name) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                </div>
                                <div>
                                    <label for="icon" class="block text-sm font-medium text-blue-700">アイコン</label>
                                    <input type="file" name="icon" id="icon" class="mt-1 block w-full text-sm text-blue-700
                                        file:mr-4 file:py-2 file:px-4
                                        file:rounded-full file:border-0
                                        file:text-sm file:font-semibold
                                        file:bg-blue-50 file:text-blue-700
                                        hover:file:bg-blue-100">
                                    @if ($familyMember->icon)
                                        <img src="{{ asset('storage/' . $familyMember->icon) }}" alt="{{ $familyMember->name }}" class="mt-2 h-16 w-16 rounded-full object-cover border-2 border-blue-300">
                                    @endif
                                </div>
                                <div>
                            
                                        <label for="birth_date" class="block text-sm font-medium text-blue-700">生年月日</label>
                                        <input type="text" name="birth_date" id="birth_date" value="{{ old('birth_date', $familyMember->birth_date ?? '') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" placeholder="YYYY/MM/DD">

                                    
                                </div>
                                <div>
                                    <label for="temperature" class="block text-sm font-medium text-blue-700">体温</label>
                                    <input type="range" name="temperature" id="temperature" min="35" max="42" step="0.1" value="{{ old('temperature', $familyMember->temperature) }}" class="w-full" oninput="updateTemperatureInput(this.value)">
                                    <input type="number" step="0.1" name="temperatureInput" id="temperatureInput" value="{{ old('temperature', $familyMember->temperature) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" readonly>
                                </div>
                                <div>
                                    <label for="height" class="block text-sm font-medium text-blue-700">身長 (cm)</label>
                                    <input type="range" name="height" id="height" min="0" max="200" step="0.1" value="{{ old('height', $familyMember->height) }}" class="w-full" oninput="updateHeightInput(this.value)">
                                    <input type="number" step="0.1" name="heightInput" id="heightInput" value="{{ old('height', $familyMember->height) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" readonly>
                                </div>
                                <div>
                                    <label for="weight" class="block text-sm font-medium text-blue-700">体重 (kg)</label>
                                    <input type="range" name="weight" id="weight" min="0" max="200" step="0.1" value="{{ old('weight', $familyMember->weight) }}" class="w-full" oninput="updateWeightInput(this.value)">
                                    <input type="number" step="0.1" name="weightInput" id="weightInput" value="{{ old('weight', $familyMember->weight) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" readonly>
                                </div>
                                <div>
                                    <label for="bmi" class="block text-sm font-medium text-blue-700">BMI</label>
                                    <input type="text" name="bmi" id="bmi" value="{{ old('bmi', $familyMember->bmi) }}" readonly class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 bg-gray-100">
                                </div>
                            </div>
                        </div>

                        <!-- 病院予約セクション -->
                        <div class="bg-blue-100 p-6 rounded-lg shadow">
                            <h3 class="text-xl font-semibold mb-4 text-blue-800">病院予約</h3>
                            <div class="space-y-2" id="hospital-appointment-container">
                                @forelse ($familyMember->hospitalAppointments as $appointment)
                                    <div class="flex items-center space-x-2">
                                        <select name="hospital_names[]" class="rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                            <option value="">病院を選択してください</option>
                                            <option value="ポニー小児科" {{ $appointment->hospital_name == 'ポニー小児科' ? 'selected' : '' }}>ポニー小児科</option>
                                            <option value="緑小児歯科" {{ $appointment->hospital_name == '緑小児歯科' ? 'selected' : '' }}>緑小児歯科</option>
                                            <option value="さくら耳鼻科" {{ $appointment->hospital_name == 'さくら耳鼻科' ? 'selected' : '' }}>さくら耳鼻科</option>
                                            <option value="オンラインクリニクス" {{ $appointment->hospital_name == 'オンラインクリニクス' ? 'selected' : '' }}>オンラインクリニクス</option>
                                        </select>
                                        <input type="date" name="hospital_dates[]" value="{{ old('hospital_dates.' . $loop->index, $appointment->appointment_date) }}" class="rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                    </div>
                                @empty
                                    <div class="flex items-center space-x-2">
                                        <select name="hospital_names[]" class="rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                            <option value="">病院を選択してください</option>
                                            <option value="ポニー小児科">ポニー小児科</option>
                                            <option value="緑小児歯科">緑小児歯科</option>
                                            <option value="さくら耳鼻科">さくら耳鼻科</option>
                                            <option value="オンラインクリニクス">オンラインクリニクス</option>
                                        </select>
                                        <input type="date" name="hospital_dates[]" class="rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                    </div>
                                @endforelse
                            </div>
                            <button type="button" class="mt-4 text-sm text-blue-600 hover:text-blue-800" onclick="addHospitalAppointmentField()">
                                + さらに病院を追加
                            </button>
                        </div>

                        <!-- 健康情報セクション -->
                        <div class="bg-blue-100 p-6 rounded-lg shadow">
                            {{-- <h3 class="text-xl font-semibold mb-4 text-blue-800">健康情報</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="height" class="block text-sm font-medium text-blue-700">身長 (cm)</label>
                                    <input type="range" name="height" id="height" min="0" max="200" step="0.1" value="{{ old('height', $familyMember->height) }}" class="w-full" oninput="updateHeightInput(this.value)">
                                    <input type="number" step="0.1" name="heightInput" id="heightInput" value="{{ old('height', $familyMember->height) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" readonly>
                                </div>
                                <div>
                                    <label for="weight" class="block text-sm font-medium text-blue-700">体重 (kg)</label>
                                    <input type="range" name="weight" id="weight" min="0" max="200" step="0.1" value="{{ old('weight', $familyMember->weight) }}" class="w-full" oninput="updateWeightInput(this.value)">
                                    <input type="number" step="0.1" name="weightInput" id="weightInput" value="{{ old('weight', $familyMember->weight) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" readonly>
                                </div>
                                <div>
                                    <label for="bmi" class="block text-sm font-medium text-blue-700">BMI</label>
                                    <input type="text" name="bmi" id="bmi" value="{{ old('bmi', $familyMember->bmi) }}" readonly class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 bg-gray-100">
                                </div> --}}
                                <div>
                                    <label class="block text-sm font-medium text-blue-700">薬</label>
                                    <div class="mt-1 grid grid-cols-2 gap-2">
                                        @foreach($medications as $medication)
                                            <div>
                                                <label class="inline-flex items-center">
                                                    <input type="checkbox" name="medications[]" value="{{ $medication->id }}" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                                                    {{ $familyMember->medications->contains($medication->id) ? 'checked' : '' }}>
                                                    <span class="ml-2 text-sm text-blue-700">{{ $medication->name }}</span>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div>
                                    <label for="current_condition" class="block text-sm font-medium text-blue-700">現在の状態</label>
                                    <textarea name="current_condition" id="current_condition" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">{{ old('current_condition', $familyMember->current_condition) }}</textarea>
                                </div>
                                <div>
                                    <label for="preventive_care_record" class="block text-sm font-medium text-blue-700">予防接種記録</label>
                                    <textarea name="preventive_care_record" id="preventive_care_record" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">{{ old('preventive_care_record', $familyMember->preventive_care_record) }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- 書類アップロードセクション -->
                        <div class="bg-blue-100 p-6 rounded-lg shadow">
                            <h3 class="text-xl font-semibold mb-4 text-blue-800">書類アップロード</h3>
                            <div class="space-y-2" id="document-upload-container">
                                @forelse ($familyMember->documents as $document)
                                    <div class="flex items-center space-x-2">
                                        <select name="document_types[]" class="rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                            <option value="receipt" {{ $document->document_type == 'receipt' ? 'selected' : '' }}>領収書</option>
                                            <option value="prescription" {{ $document->document_type == 'prescription' ? 'selected' : '' }}>処方箋</option>
                                            <option value="allergy" {{ $document->document_type == 'allergy' ? 'selected' : '' }}>アレルギー</option>
                                            <option value="medical_statement" {{ $document->document_type == 'medical_statement' ? 'selected' : '' }}>診療明細</option>
                                            <option value="other" {{ $document->document_type == 'other' ? 'selected' : '' }}>その他</option>
                                        </select>
                                        <input type="file" name="documents[]" class="block w-full text-sm text-blue-700
                                            file:mr-4 file:py-2 file:px-4
                                            file:rounded-full file:border-0
                                            file:text-sm file:font-semibold
                                            file:bg-blue-50 file:text-blue-700
                                            hover:file:bg-blue-100
                                        ">
                                    </div>
                                @empty
                                    <div class="flex items-center space-x-2">
                                        <select name="document_types[]" class="rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                            <option value="receipt">領収書</option>
                                            <option value="prescription">処方箋</option>
                                            <option value="allergy">アレルギー</option>
                                            <option value="medical_statement">診療明細</option>
                                            <option value="other">その他</option>
                                        </select>
                                        <input type="file" name="documents[]" class="block w-full text-sm text-blue-700
                                        file:mr-4 file:py-2 file:px-4
                                        file:rounded-full file:border-0
                                        file:text-sm file:font-semibold
                                        file:bg-blue-50 file:text-blue-700
                                        hover:file:bg-blue-100">
                                    </div>
                                @endforelse
                            </div>
                            <button type="button" class="mt-4 text-sm text-blue-600 hover:text-blue-800" onclick="addDocumentUploadField()">
                                + さらに書類を追加
                            </button>
                        </div>
                    </div>
                    <div class="mt-8 flex justify-end space-x-4">
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring focus:ring-blue-300 disabled:opacity-25 transition">
                            更新する
                        </button>
                        <a href="{{ route('family.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring focus:ring-gray-300 disabled:opacity-25 transition">
                            キャンセル
                        </a>
                    </div>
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

        function updateTemperatureInput(value) {
            document.getElementById('temperatureInput').value = value;
        }

        function updateHeightInput(value) {
            document.getElementById('heightInput').value = value;
            calculateBMI();
        }

        function updateWeightInput(value) {
            document.getElementById('weightInput').value = value;
            calculateBMI();
        }

        function calculateBMI() {
            const height = document.getElementById('heightInput').value;
            const weight = document.getElementById('weightInput').value;
            if (height && weight) {
                const heightInMeters = height / 100;
                const bmi = (weight / (heightInMeters * heightInMeters)).toFixed(2);
                document.getElementById('bmi').value = bmi;
            } else {
                document.getElementById('bmi').value = '';
            }
        }

        document.getElementById('birth_date').addEventListener('input', function() {
            const birthDate = new Date(this.value);
            const today = new Date();
            let age = today.getFullYear() - birthDate.getFullYear();
            const m = today.getMonth() - birthDate.getMonth();
            if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
                age--;
            }
            document.getElementById('age').innerText = `${age}歳`;
        });

    document.addEventListener('DOMContentLoaded', function() {
        const birthDateInput = document.getElementById('birth_date');
        
        birthDateInput.addEventListener('input', function(e) {
            let value = e.target.value;

            // 全角数字を半角数字に変換
            value = value.replace(/[０-９]/g, function(s) {
                return String.fromCharCode(s.charCodeAt(0) - 0xFEE0);
            });

            // 自動補完 (YYYY/MM/DD形式)
            if (/^\d{4}$/.test(value)) {
                value = value + '/';
            } else if (/^\d{4}\/\d{2}$/.test(value)) {
                value = value + '/';
            }

            e.target.value = value;
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        const birthDateInput = document.getElementById('birth_date');
        
        birthDateInput.addEventListener('input', function(e) {
            let value = e.target.value;

            // 全角数字を半角数字に変換
            value = value.replace(/[０-９]/g, function(s) {
                return String.fromCharCode(s.charCodeAt(0) - 0xFEE0);
            });

            // 自動補完 (YYYY/MM/DD形式)
            if (/^\d{4}$/.test(value)) {
                value = value + '/';
            } else if (/^\d{4}\/\d{2}$/.test(value)) {
                value = value + '/';
            }

            e.target.value = value;
        });
    });




    </script>
</x-app-layout>
