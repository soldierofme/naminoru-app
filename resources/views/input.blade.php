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
                    {{ now()->format('Y年m月d日') }}
                    <div class="text-center mb-6">
                        <h2 class="text-xl font-semibold text-gray-700">
                            @auth
                                {{ auth()->user()->name }}さん、<br>今日の体調はいかがですか？
                            @else
                                今日の体調はいかがですか？
                            @endauth
                        </h2>
                    </div>
                    <!-- 残りのコンテンツ -->
                    
                    <div class="mb-6">
                        <div class="relative w-24 h-24 mx-auto">
                            <div class="absolute inset-0 flex items-center justify-center animate-bounce-slow">
                                <svg class="w-full h-full" viewBox="0 0 103 130" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <g id="ghost" clip-path="url(#clip0_2_508)">
                                        <path id="body" d="M103 65.3441C103 82.7596 94.2552 99.1095 86.583 111.364C77.2415 126.282 62.7373 130 47.2933 130C31.8494 130 13.0337 129.001 3.69219 114.072C-3.96897 101.829 2.67512 82.7596 2.67512 65.3441C2.67512 47.9286 5.56049 34.8753 13.2327 22.6323C22.5632 7.70321 31.8384 0 47.2933 0C62.7483 0 75.2626 5.64976 84.6042 20.5789C92.2653 32.8219 103 47.9286 103 65.3441Z" fill="#F8F8F8"/>
                                        <path id="right_eye" d="M45.7569 22.2883H45.569C43.5602 22.2883 41.9319 23.9232 41.9319 25.9401V34.7866C41.9319 36.8034 43.5602 38.4384 45.569 38.4384H45.7569C47.7656 38.4384 49.394 36.8034 49.394 34.7866V25.9401C49.394 23.9232 47.7656 22.2883 45.7569 22.2883Z" fill="#5537A0"/>
                                        <path id="left_eye" d="M34.2704 22.2883H34.0824C32.0737 22.2883 30.4453 23.9233 30.4453 25.9401V34.7866C30.4453 36.8035 32.0737 38.4384 34.0824 38.4384H34.2704C36.2791 38.4384 37.9075 36.8035 37.9075 34.7866V25.9401C37.9075 23.9233 36.2791 22.2883 34.2704 22.2883Z" fill="#5537A0"/>
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_2_508">
                                            <rect width="103" height="130" fill="white"/>
                                        </clipPath>
                                    </defs>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="w-full max-w-md mx-auto p-4 bg-purple-50 rounded-lg shadow-lg">
                        <div class="flex justify-between mb-6">
                            @for ($i = 1; $i <= 5; $i++)
                                <button class="focus:outline-none transition transform hover:scale-110" onclick="selectMood({{ $i }})">
                                    <img src="{{ asset('images/button-' . $i . '.svg') }}" alt="Button {{ $i }}" class="w-16 h-16">
                                </button>
                            @endfor
                        </div>
                        <button id="adviceButton" class="w-full py-3 bg-pink-300 text-white font-semibold rounded-full hover:bg-pink-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500 transition-colors" disabled>
                            アドバイスを見る
                        </button>
                    </div>

                    {{-- <form action="{{ route('record.store') }}" method="POST"> --}}
                        @csrf
                        <button onclick="openChatbot()" class="w-full bg-pink-400 text-white py-2 px-4 rounded-md hover:bg-pink-500 transition duration-300">
                            相談する
                        </button>

                        <button class="w-full bg-pink-400 text-white py-2 px-4 rounded-md hover:bg-pink-500 transition duration-300" onclick="document.getElementById('chatbot').style.display='block';">相談する</button>

                        <form method="POST" action="{{ route('image_upload') }}" enctype="multipart/form-data">
                            @csrf
                            <div>
                                <input type="file" class="el_form" name="image">
                            </div>
                            <button type="submit">アップロード</button>
                        </form>
                        
                        <div class="bl_imgWrapper">
                            @if(isset($images) && $images->count() > 0)
                                @foreach ($images as $image)
                                    <div class="bl_imgContainer">
                                        <img src="{{ Storage::url($image->path) }}" alt="投稿用画面">
                                    </div>
                                @endforeach
                            @else
                                <p>画像がありません。</p>
                            @endif
                        </div>
                        
                        <script>
                        function openChatbot() {
                            window.open("{{ route('chatbot') }}", "Chatbot", "width=400,height=600");
                        }
                        </script>
                        
                        </form>
                        
                        <div class="bg-gray-100 px-6 py-4 flex justify-around">
                            <div class="text-center">
                                <!-- ここに追加のコンテンツ -->
                            </div>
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