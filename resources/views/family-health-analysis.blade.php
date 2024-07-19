<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Family Health Analysis') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-semibold mb-4">Latest Health Data</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        @foreach ($latestData as $data)
                            <div class="bg-gray-100 p-4 rounded-lg">
                                <h4 class="font-semibold">{{ $data->family_member }}</h4>
                                <p>Date: {{ $data->date->format('Y-m-d') }}</p>
                                <p>Steps: {{ $data->steps }}</p>
                                <p>Weight: {{ $data->weight }} kg</p>
                                <p>Sleep: {{ $data->sleep_hours }} hours</p>
                                <p>Heart Rate: {{ $data->heart_rate }} bpm</p>
                            </div>
                        @endforeach
                    </div>

                    <h3 class="text-lg font-semibold mt-8 mb-4">Average Health Data</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        @foreach ($averageData as $data)
                            <div class="bg-gray-100 p-4 rounded-lg">
                                <h4 class="font-semibold">{{ $data->family_member }}</h4>
                                <p>Avg Steps: {{ round($data->avg_steps) }}</p>
                                <p>Avg Weight: {{ round($data->avg_weight, 1) }} kg</p>
                                <p>Avg Sleep: {{ round($data->avg_sleep, 1) }} hours</p>
                                <p>Avg Heart Rate: {{ round($data->avg_heart_rate) }} bpm</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>