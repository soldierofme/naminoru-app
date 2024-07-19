<footer class="bg-white border-t border-gray-200 fixed bottom-0 w-full">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center py-2">
            <a href="{{ route('family-health-analysis') }}" class="flex flex-col items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 3a.75.75 0 00-.75.75V6h-.75A3.75 3.75 0 004.5 9.75v.752H2.75a.75.75 0 000 1.5H4.5v3.248H2.75a.75.75 0 000 1.5H4.5v.752A3.75 3.75 0 008.25 21h7.5A3.75 3.75 0 0019.5 17.75v-.752h1.75a.75.75 0 000-1.5H19.5v-3.248h1.75a.75.75 0 000-1.5H19.5v-.752A3.75 3.75 0 0015.75 6H15V3.75a.75.75 0 00-1.5 0V6h-3V3.75a.75.75 0 00-.75-.75h-.75zM8.25 7.5A2.25 2.25 0 016 9.75v6.498a2.25 2.25 0 002.25 2.25h7.5a2.25 2.25 0 002.25-2.25V9.75A2.25 2.25 0 0015.75 7.5h-7.5zM8 10.5a.5.5 0 01.5-.5h7a.5.5 0 110 1h-7a.5.5 0 01-.5-.5z" />
                </svg>
                <span class="mt-1 text-xs text-gray-600">分析</span>
            </a>
            
            <a href="{{ route('health-data.create') }}" class="flex flex-col items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg>
                <span class="mt-1 text-xs text-gray-600">記録</span>
            </a>
            <a href="{{ route('calendar.index') }}" class="flex flex-col items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span class="mt-1 text-xs text-gray-600">カレンダー</span>
            </a>
            <a href="{{ route('family.index') }}" class="flex flex-col items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <span class="mt-1 text-xs text-gray-600">家族</span>
            </a>
        </div>
    </div>
</footer>
