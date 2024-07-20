<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-light text-blue-800 leading-tight">
            {{ __('家族の健康分析') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-blue-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <!-- 健康データ推移グラフ -->
            <div class="bg-white overflow-hidden shadow-lg rounded-lg">
                <div class="p-6">
                    <h3 class="text-2xl font-light mb-4 text-blue-700">健康データ推移</h3>
                    <div class="mb-4">
                        <label for="familyMemberSelect" class="block text-sm font-medium text-gray-700">家族メンバーを選択:</label>
                        <select id="familyMemberSelect" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                            @foreach($familyMembers as $member)
                                <option value="{{ $member }}">{{ $member }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="dataTypeSelect" class="block text-sm font-medium text-gray-700">データタイプを選択:</label>
                        <select id="dataTypeSelect" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                            <option value="bmi">BMI</option>
                            <option value="weight">体重</option>
                            <option value="steps">歩数</option>
                            <option value="sleep_hours">睡眠時間</option>
                            <option value="heart_rate">心拍数</option>
                        </select>
                    </div>
                    <canvas id="healthChart" width="400" height="200"></canvas>
                </div>
            </div>

            <!-- 最新の健康データ -->
            <div class="bg-white overflow-hidden shadow-lg rounded-lg">
                <div class="p-6">
                    <h3 class="text-2xl font-light mb-4 text-blue-700">最新の健康データ</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-blue-200">
                            <thead class="bg-blue-100">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-blue-700 uppercase tracking-wider">家族</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-blue-700 uppercase tracking-wider">日付</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-blue-700 uppercase tracking-wider">歩数</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-blue-700 uppercase tracking-wider">体重 (kg)</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-blue-700 uppercase tracking-wider">身長 (cm)</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-blue-700 uppercase tracking-wider">BMI</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-blue-700 uppercase tracking-wider">睡眠時間</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-blue-700 uppercase tracking-wider">心拍数</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-blue-200">
                                @foreach ($latestData as $data)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $data->family_member }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $data->date }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $data->steps }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $data->weight }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $data->height }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $data->bmi }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $data->sleep_hours }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $data->heart_rate }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- 平均健康データ -->
            <div class="bg-white overflow-hidden shadow-lg rounded-lg">
                <div class="p-6">
                    <h3 class="text-2xl font-light mb-4 text-blue-700">平均健康データ</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        @foreach ($averageData as $data)
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <h4 class="font-semibold text-lg text-blue-700 mb-2">{{ $data->family_member }}</h4>
                                <p class="text-sm text-gray-600">平均歩数: <span class="font-medium">{{ round($data->avg_steps) }}</span></p>
                                <p class="text-sm text-gray-600">平均体重: <span class="font-medium">{{ round($data->avg_weight, 1) }} kg</span></p>
                                <p class="text-sm text-gray-600">平均身長: <span class="font-medium">{{ round($data->avg_height, 1) }} cm</span></p>
                                <p class="text-sm text-gray-600">平均BMI: <span class="font-medium">{{ round($data->avg_bmi, 1) }}</span></p>
                                <p class="text-sm text-gray-600">平均睡眠時間: <span class="font-medium">{{ round($data->avg_sleep, 1) }} 時間</span></p>
                                <p class="text-sm text-gray-600">平均心拍数: <span class="font-medium">{{ round($data->avg_heart_rate) }} bpm</span></p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- アドバイスセクション -->
            <div class="bg-white overflow-hidden shadow-lg rounded-lg">
                <div class="p-6">
                    <h3 class="text-2xl font-light mb-4 text-blue-700">パーソナライズドアドバイス</h3>
                    <div class="space-y-4">
                        @foreach ($advice as $member => $adv)
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <h4 class="font-semibold text-lg text-blue-700 mb-2">{{ $member }}</h4>
                                <p class="text-sm text-gray-600 whitespace-pre-line">{{ $adv }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const healthData = @json($healthTrends);
        let chart;

        function updateChart(member, dataType) {
            const ctx = document.getElementById('healthChart').getContext('2d');
            const data = healthData[member].map(item => ({
                x: item.date,
                y: item[dataType]
            }));

            if (chart) {
                chart.destroy();
            }

            chart = new Chart(ctx, {
                type: 'line',
                data: {
                    datasets: [{
                        label: `${member}の${dataType}推移`,
                        data: data,
                        borderColor: 'rgb(59, 130, 246)',
                        tension: 0.1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        x: {
                            type: 'time',
                            time: {
                                unit: 'day'
                            }
                        },
                        y: {
                            beginAtZero: false
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        title: {
                            display: true,
                            text: `${member}の${dataType}推移`
                        }
                    }
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            const memberSelect = document.getElementById('familyMemberSelect');
            const dataTypeSelect = document.getElementById('dataTypeSelect');

            function updateChartFromSelects() {
                updateChart(memberSelect.value, dataTypeSelect.value);
            }

            memberSelect.addEventListener('change', updateChartFromSelects);
            dataTypeSelect.addEventListener('change', updateChartFromSelects);

            // 初期表示
            updateChartFromSelects();
        });
    </script>
    @endpush
</x-app-layout>
