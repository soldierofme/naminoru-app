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
                            <!-- テーブルの内容は以前と同じ -->
                        </table>
                    </div>
                </div>
            </div>

            <!-- 平均健康データ -->
            <div class="bg-white overflow-hidden shadow-lg rounded-lg">
                <div class="p-6">
                    <h3 class="text-2xl font-light mb-4 text-blue-700">平均健康データ</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <!-- 平均データの内容は以前と同じ -->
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