<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-4">
                        <button class="text-purple-600">&lt;</button>
                        <h3 class="text-xl font-semibold">{{ $currentDate }}</h3>
                        <button class="text-purple-600">&gt;</button>
                    </div>

                    @foreach ($familyData as $member)
                        <div class="mb-4 p-4 bg-pink-50 rounded-lg shadow">
                            <div class="flex items-center">
                                <div class="mr-4">
                                    <div class="w-12 h-12 bg-purple-600 text-white flex items-center justify-center rounded-full">
                                        <img src="{{ asset('images/' . $member['icon'] . '.svg') }}" 
                                             alt="{{ $member['name'] }}" 
                                             class="w-8 h-8 text-white"
                                             style="filter: invert(1);">
                                    </div>
                                </div>
                                <div class="font-bold">{{ $member['name'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>