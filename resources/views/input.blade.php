<x-app-layout>
    @push('styles')
        @vite('resources/css/app.css')
    @endpush

    @push('scripts')
        @vite('resources/js/app.js')
    @endpush

    <div class="py-12">
        <div class="min-h-screen bg-pink-50 flex flex-col items-center justify-center p-4">
            <div class="w-full max-w-md bg-white rounded-lg shadow-md overflow-hidden">
                <div class="p-6">
                    <div class="text-center mb-6">
                        <h2 class="text-xl font-semibold text-gray-700">今日の体調は？</h2>
                    </div>
                    
                    <div class="mb-6">
                        <div class="w-24 h-24 mx-auto bg-gray-200 rounded-full flex items-center justify-center">
                            <!-- ゴーストのアイコンを表示 -->
                            <svg width="103" height="130" viewBox="0 0 103 130" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <!-- SVGの内容 -->
                            </svg>
                        </div>
                    </div>

                    <form action="{{ route('record.store') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full bg-pink-400 text-white py-2 px-4 rounded-md hover:bg-pink-500 transition duration-300">
                            記録する
                        </button>
                    </form>
                </div>
                
                <div class="bg-gray-100 px-6 py-4 flex justify-around">
                    <div class="text-center">
                        <p class="text-sm text-gray-600">25,519歩</p>
                        <svg class="w-6 h-6 mx-auto text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <div class="text-center">
                        <p class="text-sm text-gray-600">99時間99分</p>
                        <svg class="w-6 h-6 mx-auto text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="text-center">
                        <p class="text-sm text-gray-600">voice</p>
                        <svg class="w-6 h-6 mx-auto text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>