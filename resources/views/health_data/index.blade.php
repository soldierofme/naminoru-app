<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('健康データと家族メンバー一覧') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-semibold mb-4">健康データ</h3>
                    @if($healthData->isEmpty())
                        <p>健康データがありません。</p>
                    @else
                        <table class="min-w-full mb-8">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3 border-b-2 border-gray-300 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">日付</th>
                                    <th class="px-6 py-3 border-b-2 border-gray-300 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">気分</th>
                                    <th class="px-6 py-3 border-b-2 border-gray-300 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">エネルギーレベル</th>
                                    <th class="px-6 py-3 border-b-2 border-gray-300 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">痛みレベル</th>
                                    <th class="px-6 py-3 border-b-2 border-gray-300 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">操作</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($healthData as $data)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-no-wrap border-b border-gray-500">{{ $data->date }}</td>
                                        <td class="px-6 py-4 whitespace-no-wrap border-b border-gray-500">{{ $data->mood }}</td>
                                        <td class="px-6 py-4 whitespace-no-wrap border-b border-gray-500">{{ $data->energy_level }}</td>
                                        <td class="px-6 py-4 whitespace-no-wrap border-b border-gray-500">{{ $data->pain_level }}</td>
                                        <td class="px-6 py-4 whitespace-no-wrap border-b border-gray-500">
                                            <a href="{{ route('health-data.edit', $data) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mr-2">
                                                更新
                                            </a>
                                            <form action="{{ route('health-data.destroy', $data) }}" method="POST" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="return confirm('本当に削除しますか？');">
                                                    削除
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="mt-4 mb-8">
                            {{ $healthData->links() }}
                        </div>
                    @endif

                    <h3 class="text-lg font-semibold mb-4">家族メンバー</h3>
                    @if($familyMembers->isEmpty())
                        <p>家族メンバーがいません。</p>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($familyMembers as $member)
                                <div class="bg-white p-4 rounded-lg shadow-md relative">
                                    <h4 class="text-xl font-semibold mb-2">{{ $member->name }}</h4>
                                    <p class="text-sm text-gray-600 mb-1">生年月日: {{ $member->birth_date }}</p>
                                    <p class="text-sm text-gray-600 mb-1">体温: {{ $member->temperature }}°C</p>
                                    <p class="text-sm text-gray-600 mb-1">次回病院: {{ $member->next_hospital_visit }}</p>
                                    <p class="text-sm text-gray-600 mb-1">体重・身長・BMI: {{ $member->weight_height_bmi }}</p>
                                    <p class="text-sm text-gray-600 mb-1">現在の状態: {{ $member->current_condition }}</p>
                                    <p class="text-sm text-gray-600 mb-1">薬:
                                        @if($member->medications->isNotEmpty())
                                            {{ $member->medications->pluck('name')->implode(', ') }}
                                        @else
                                            なし
                                        @endif
                                    </p>
                                    <div class="absolute bottom-2 right-2 flex space-x-2">
                                        <a href="{{ route('family.edit', $member->id) }}" class="text-blue-500 hover:text-blue-700">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                            </svg>
                                        </a>
                                        <form action="{{ route('family.destroy', $member->id) }}" method="POST" onsubmit="return confirm('本当に削除しますか？');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        </form>
                                        <a href="{{ route('family.share', $member->id) }}" class="text-green-500 hover:text-green-700" target="_blank">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M19.365 9.863c.349 0 .63.285.63.631 0 .345-.281.63-.63.63H17.61v1.125h1.755c.349 0 .63.283.63.63 0 .344-.281.629-.63.629h-1.755v1.125h1.755c.349 0 .63.283.63.63 0 .345-.281.63-.63.63H15.98v1.125c0 .345-.282.63-.63.63-.347 0-.63-.285-.63-.63v-1.125H7.61v1.125c0 .345-.282.63-.63.63-.346 0-.63-.285-.63-.63v-1.125H4.64c-.35 0-.63-.285-.63-.63 0-.347.28-.63.63-.63h1.755v-1.125H4.64c-.35 0-.63-.285-.63-.63 0-.346.28-.629.63-.629h1.755v-1.125H4.64c-.35 0-.63-.285-.63-.63 0-.346.28-.631.63-.631h1.755V9.23c0-.346.284-.63.63-.63.348 0 .63.284.63.63v1.125h7.11V9.23c0-.346.282-.63.63-.63.348 0 .63.284.63.63v1.125h1.755zm-3.855 3.016v-1.125H7.61v1.125h7.9zm0-2.016v-1.125H7.61v1.125h7.9z"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>