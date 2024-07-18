<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Health Analysis') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    @foreach ($analysisData as $memberData)
                        <h3 class="text-lg font-semibold mb-2">{{ $memberData['name'] }}</h3>
                        <div class="grid grid-cols-3 gap-4 mb-6">
                            <div>
                                <h4 class="font-medium">Weight</h4>
                                <p>Average: {{ number_format($memberData['weight']['average'], 1) }} kg</p>
                                <p>Min: {{ number_format($memberData['weight']['min'], 1) }} kg</p>
                                <p>Max: {{ number_format($memberData['weight']['max'], 1) }} kg</p>
                                <p>Trend: {{ $memberData['weight']['trend'] }}</p>
                            </div>
                            <div>
                                <h4 class="font-medium">Blood Pressure</h4>
                                <p>Avg Systolic: {{ number_format($memberData['bloodPressure']['averageSystolic'], 0) }} mmHg</p>
                                <p>Avg Diastolic: {{ number_format($memberData['bloodPressure']['averageDiastolic'], 0) }} mmHg</p>
                                <p>Systolic Trend: {{ $memberData['bloodPressure']['trendSystolic'] }}</p>
                                <p>Diastolic Trend: {{ $memberData['bloodPressure']['trendDiastolic'] }}</p>
                            </div>
                            <div>
                                <h4 class="font-medium">Steps</h4>
                                <p>Total: {{ number_format($memberData['steps']['total']) }}</p>
                                <p>Average: {{ number_format($memberData['steps']['average'], 0) }}</p>
                                <p>Trend: {{ $memberData['steps']['trend'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>