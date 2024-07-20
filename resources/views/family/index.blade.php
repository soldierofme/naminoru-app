<x-app-layout>
    <div class="py-12 bg-blue-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-8">
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-3xl font-bold text-blue-800">家族データ一覧</h2>
                    <button id="addMemberButton" class="text-white bg-blue-500 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-full text-sm p-4 text-center inline-flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </button>
                </div>
                
                <div class="space-y-8">
                    @foreach($familyMembers as $member)
                    <div class="bg-white shadow-lg rounded-lg overflow-hidden border border-blue-200 hover:shadow-xl transition duration-300 mb-6">
                        <div class="bg-gradient-to-r from-blue-300 to-blue-300 p-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 mr-4">
                                        <img src="{{ asset('storage/' . $member->icon) }}" alt="{{ $member->name }}" class="h-24 w-24 rounded-full object-cover border-4 border-white shadow">
                                    </div>
                                    <div>
                                        <h2 class="text-2xl font-bold text-blue-700">{{ $member->name }}</h2>
                                        <p class="text-blue-100">生年月日: {{ $member->birth_date }} <span id="age-{{ $member->id }}"></span></p>
                                    </div>
                                </div>
                                <button class="toggle-details text-white" data-target="details-{{ $member->id }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        
                        <div id="details-{{ $member->id }}" class="p-6 space-y-4 hidden">
                            <div class="grid grid-cols-2 gap-4">
                                <div class="bg-blue-50 p-3 rounded-lg">
                                    <p class="text-sm text-blue-600 font-semibold">体温</p>
                                    <p class="text-lg text-blue-800">{{ $member->temperature }}°C</p>
                                </div>
                                <div class="bg-blue-50 p-3 rounded-lg">
                                    <p class="text-sm text-blue-600 font-semibold">体重</p>
                                    <p class="text-lg text-blue-800">{{ $member->weight }} kg</p>
                                </div>
                                <div class="bg-blue-50 p-3 rounded-lg">
                                    <p class="text-sm text-blue-600 font-semibold">身長</p>
                                    <p class="text-lg text-blue-800">{{ $member->height }} cm</p>
                                </div>
                                <div class="bg-blue-50 p-3 rounded-lg">
                                    <p class="text-sm text-blue-600 font-semibold">BMI</p>
                                    <p class="text-lg text-blue-800">{{ $member->bmi }}</p>
                                </div>
                            </div>
                            
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <p class="text-sm text-blue-600 font-semibold mb-2">薬</p>
                                <p class="text-blue-800">{{ $member->medications->isNotEmpty() ? $member->medications->pluck('name')->implode(', ') : 'なし' }}</p>
                            </div>
                            
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <p class="text-sm text-blue-600 font-semibold mb-2">現在の状態</p>
                                <p class="text-blue-800">{{ $member->current_condition ?: '記録なし' }}</p>
                            </div>
                            
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <p class="text-sm text-blue-600 font-semibold mb-2">予防接種記録</p>
                                <p class="text-blue-800">{{ $member->preventive_care_record ?: '記録なし' }}</p>
                            </div>
                            
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <p class="text-sm text-blue-600 font-semibold mb-2">病院予約</p>
                                @forelse($member->hospitalAppointments as $appointment)
                                    <p class="text-blue-800">{{ $appointment->hospital_name }}: {{ $appointment->appointment_date->format('Y-m-d') }}</p>
                                @empty
                                    <p class="text-blue-800">予約なし</p>
                                @endforelse
                            </div>
                            
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <p class="text-sm text-blue-600 font-semibold mb-2">アップロードされたドキュメント</p>
                                @forelse($member->documents as $document)
                                    <a href="{{ asset('storage/' . $document->file_path) }}" target="_blank" class="block text-blue-600 hover:underline">
                                        {{ $document->file_name }} ({{ ucfirst($document->document_type) }})
                                    </a>
                                @empty
                                    <p class="text-blue-800">ドキュメントなし</p>
                                @endforelse
                            </div>
                        </div>
                        
                        <div class="bg-gray-100 px-6 py-4 flex justify-end space-x-4">
                            <a href="{{ route('family.edit', $member->id) }}" class="text-blue-500 hover:text-blue-700 transition duration-150 ease-in-out">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg>
                            </a>
                            <form action="{{ route('family.destroy', $member->id) }}" method="POST" onsubmit="return confirm('本当に削除しますか？');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 transition duration-150 ease-in-out">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                            <a href="{{ route('family.share', $member->id) }}" class="text-green-500 hover:text-green-700 transition duration-150 ease-in-out" target="_blank">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                                </svg>
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- 新規家族メンバー追加フォーム -->
                <div id="addMemberForm" class="mt-12 bg-white p-8 rounded-lg shadow-md hidden">
                    <h3 class="text-2xl font-bold mb-6 text-blue-800">新規家族メンバー追加</h3>
                    <form action="{{ route('family.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-blue-700">名前</label>
                                <input type="text" name="name" id="name" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                            </div>
                            <div>
                                <label for="icon" class="block text-sm font-medium text-blue-700">アイコン</label>
                                <input type="file" name="icon" id="icon" class="mt-1 block w-full text-sm text-blue-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-full file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-blue-50 file:text-blue-700
                                    hover:file:bg-blue-100">
                            </div>
                            <div>
                                <label for="birth_date" class="block text-sm font-medium text-blue-700">生年月日</label>
                                <input type="text" name="birth_date" id="birth_date" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" placeholder="YYYY/MM/DD">
                            </div>
                            <div>
                                <label for="temperature" class="block text-sm font-medium text-blue-700">体温</label>
                                <input type="range" name="temperature" id="temperature" min="35" max="42" step="0.1" value="36.5" class="w-full" oninput="updateTemperatureInput(this.value)">
                                <input type="number" step="0.1" name="temperatureInput" id="temperatureInput" value="36.5" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" readonly>
                            </div>
                            <div>
                                <label for="height" class="block text-sm font-medium text-blue-700">身長 (cm)</label>
                                <input type="range" name="height" id="height" min="0" max="200" step="0.1" value="0" class="w-full" oninput="updateHeightInput(this.value)">
                                <input type="number" step="0.1" name="heightInput" id="heightInput" value="0" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" readonly>
                            </div>
                            <div>
                                <label for="weight" class="block text-sm font-medium text-blue-700">体重 (kg)</label>
                                <input type="range" name="weight" id="weight" min="0" max="200" step="0.1" value="0" class="w-full" oninput="updateWeightInput(this.value)">
                                <input type="number" step="0.1" name="weightInput" id="weightInput" value="0" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" readonly>
                            </div>
                            <div>
                                <label for="bmi" class="block text-sm font-medium text-blue-700">BMI</label>
                                <input type="text" name="bmi" id="bmi" readonly class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 bg-gray-100">
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-blue-700">病院予約</label>
                                <div id="hospital-appointment-container">
                                    <div class="flex items-center space-x-2 mb-2">
                                        <select name="hospital_names[]" class="rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                            <option value="">病院を選択してください</option>
                                            <option value="ポニー小児科">ポニー小児科</option>
                                            <option value="緑小児歯科">緑小児歯科</option>
                                            <option value="さくら耳鼻科">さくら耳鼻科</option>
                                            <option value="オンラインクリニクス">オンラインクリニクス</option>
                                        </select>
                                        <input type="date" name="hospital_dates[]" class="rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                    </div>
                                </div>
                                <button type="button" class="mt-2 text-sm text-blue-600 hover:text-blue-800" onclick="addHospitalAppointmentField()">
                                    + さらに病院を追加
                                </button>
                            </div>
                            <div>
                                <label for="current_condition" class="block text-sm font-medium text-blue-700">現在の状態</label>
                                <textarea name="current_condition" id="current_condition" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"></textarea>
                            </div>
                            <div>
                                <label for="preventive_care_record" class="block text-sm font-medium text-blue-700">予防接種記録</label>
                                <textarea name="preventive_care_record" id="preventive_care_record" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"></textarea>
                            </div>
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-blue-700">書類アップロード</label>
                                <div class="mt-1 space-y-2" id="document-upload-container">
                                    <div class="flex items-center space-x-2">
                                        <select name="document_types[]" class="rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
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
                                            hover:file:bg-blue-100">
                                    </div>
                                </div>
                                <button type="button" class="mt-2 text-sm text-blue-600 hover:text-blue-800" onclick="addDocumentUploadField()">
                                    + さらに書類を追加
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="mt-4 inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring focus:ring-blue-300 disabled:opacity-25 transition">
                            追加する
                        </button>
                        <a href="{{ route('family.index') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring focus:ring-gray-300 disabled:opacity-25 transition">
                            キャンセル
                        </a>
                    </form>
                </div>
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
            newField.classList.add('flex', 'items-center', 'space-x-2', 'mb-2');
            newField.innerHTML = `
                <select name="hospital_names[]" class="rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    <option value="">病院を選択してください</option>
                    <option value="ポニー小児科">ポニー小児科</option>
                    <option value="緑小児歯科">緑小児歯科</option>
                    <option value="さくら耳鼻科">さくら耳鼻科</option>
                    <option value="オンラインクリニクス">オンラインクリニクス</option>
                </select>
                <input type="date" name="hospital_dates[]" class="rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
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

        document.getElementById('addMemberButton').addEventListener('click', function() {
            const form = document.getElementById('addMemberForm');
            form.classList.toggle('hidden');
        });

        document.querySelectorAll('.toggle-details').forEach(button => {
            button.addEventListener('click', () => {
                const targetId = button.getAttribute('data-target');
                const targetElement = document.getElementById(targetId);
                targetElement.classList.toggle('hidden');
                
                // 矢印アイコンの回転
                const svg = button.querySelector('svg');
                svg.style.transform = targetElement.classList.contains('hidden') ? 'rotate(0deg)' : 'rotate(180deg)';
            });
        });

        // 年齢計算
        function calculateAge(birthDate) {
            const today = new Date();
            const birthDateObj = new Date(birthDate);
            let age = today.getFullYear() - birthDateObj.getFullYear();
            const m = today.getMonth() - birthDateObj.getMonth();
            if (m < 0 || (m === 0 && today.getDate() < birthDateObj.getDate())) {
                age--;
            }
            return age;
        }

        // 各家族メンバーの年齢を計算して表示
        document.querySelectorAll('[id^="age-"]').forEach(element => {
            const memberId = element.id.split('-')[1];
            const birthDate = document.querySelector(`#birth-date-${memberId}`).textContent;
            const age = calculateAge(birthDate);
            element.textContent = `（${age}歳）`;
        });
    </script>
</x-app-layout>