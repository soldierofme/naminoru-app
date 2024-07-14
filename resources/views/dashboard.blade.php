<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
            
            <!-- ここから家族の健康データを表示 -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-4">
                        <button class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700 transition duration-300">&lt;</button>
                        <h3 class="text-xl font-semibold">2024/07/14</h3>
                        <button class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700 transition duration-300">&gt;</button>
                    </div>

                    @isset($familyData)
                        @foreach ($familyData as $member)
                            <div class="mb-4 p-4 bg-gray-100 rounded shadow">
                                <div class="flex items-center">
                                    <div class="mr-4">
                                        <div class="w-12 h-12 bg-purple-600 text-white flex items-center justify-center rounded-full">
                                            <span class="text-2xl">{{ $member['initials'] }}</span>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="font-bold">{{ $member['name'] }}</div>
                                        <div>{{ $member['temperature'] }}</div>
                                        <div>{{ $member['medication'] }}</div>
                                        <div>{{ $member['weight'] }}</div>
                                        <div>{{ $member['sleep'] }}</div>
                                        <div>{{ $member['hospital_visit'] }}</div>
                                        <div>{{ $member['vaccination'] }}</div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endisset
                </div>
            </div>
            <!-- 家族の健康データ表示ここまで -->
        </div>
    </div>
</x-app-layout>
