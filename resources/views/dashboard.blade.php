<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ダッシュボード</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 dark:bg-gray-900">
    <div class="container mx-auto p-4">
        <div class="bg-white p-4 rounded shadow-md">
            <h1 class="text-2xl font-bold mb-4">現在の周期: {{ $currentPhase }}</h1>
            <p class="mb-4">おすすめの食事: {{ $recommendations['食事'] }}</p>
            <p>おすすめの運動: {{ $recommendations['運動'] }}</p>
        </div>
        <!-- Google Calendarに生理予定日を追加ボタン -->
        <div class="mt-4">
            <a href="{{ route('google.redirect') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Google Calendarに生理予定日を追加
            </a>
        </div>
        <a href="{{ route('settings') }}" class="btn btn-primary mt-4">設定</a>
    </div>
    <!-- 成功・失敗メッセージの表示 -->
    @if (session('success'))
        <div class="bg-green-500 text-white font-bold py-2 px-4 rounded">
            {{ session('success') }}
        </div>
    @elseif (session('error'))
        <div class="bg-red-500 text-white font-bold py-2 px-4 rounded">
            {{ session('error') }}
        </div>
    @endif
</body>
</html>
