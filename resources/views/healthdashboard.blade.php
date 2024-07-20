<x-app-layout>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Health Dashboard</title>
        <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
        <style>
            .card {
                background-color: white;
                border-radius: 15px;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
                padding: 20px;
            }
            .header {
                font-size: 1.5rem;
                font-weight: 300;
                color: #2c3e50;
            }
            .sub-header {
                font-size: 1.25rem;
                font-weight: 300;
                color: #34495e;
            }
            .info {
                font-size: 1rem;
                font-weight: 300;
                color: #7f8c8d;
            }
            .alert {
                background-color: #f8d7da;
                color: #721c24;
                border-radius: 10px;
                padding: 10px;
                margin-bottom: 10px;
            }
            .notification {
                background-color: #d1ecf1;
                color: #0c5460;
                border-radius: 10px;
                padding: 10px;
                margin-bottom: 10px;
            }
            .advice {
                background-color: #d4edda;
                color: #155724;
                border-radius: 10px;
                padding: 10px;
                margin-bottom: 10px;
            }
        </style>
    </head>
    <body class="bg-green-50"> <!-- ここで背景色を設定 -->
        <div class="container mx-auto py-12">
            <div class="text-center mb-12">
                <h1 class="text-4xl font-light text-blue-500">Health Dashboard</h1>
            </div>
    
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($familyMembers as $member)
                    <div class="card">
                        <div class="header">{{ $member->name }}</div>
                        <p class="info">体温: {{ $member->temperature }}°C</p>
                        <p class="info">生年月日: {{ $member->birth_date }}</p>
                        <p class="info">体重・身長・BMI: {{ $member->weight_height_bmi }}</p>
                        <p class="info">薬: {{ $member->medications->pluck('name')->implode(', ') ?: 'なし' }}</p>
                        <p class="info">現在の状態: {{ $member->current_condition }}</p>
                        <p class="info">予防接種記録: {{ $member->preventive_care_record }}</p>
                        <p class="info">アップロードファイル: {{ $member->uploaded_files }}</p>
    
                        <div class="mt-4">
                            <div class="sub-header">病院予約日:</div>
                            @foreach($member->hospitalAppointments as $appointment)
                                <p class="info">{{ $appointment->hospital_name }}: {{ $appointment->appointment_date->format('Y-m-d') }}</p>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
    
            <div class="mt-12">
                <div class="header">Alerts</div>
                @foreach($alerts as $alert)
                    <div class="alert">
                        {{ $alert }}
                    </div>
                @endforeach
            </div>
    
            <div class="mt-12">
                <div class="header">Notifications</div>
                @foreach($notifications as $notification)
                    <div class="notification">
                        {{ $notification }}
                    </div>
                @endforeach
            </div>
    
            <div class="mt-12">
                <div class="header">Today's Information</div>
                <p class="info">気温: {{ $currentTemperature }}°C</p>
                <p class="info">気圧: {{ $currentPressure }} hPa</p>
                <p class="info">生理周期: {{ $menstrualCycle }}日目</p>
                <div class="advice">
                    今日のアドバイス: {{ $advice }}
                </div>
            </div>
        </div>
    </body>
    </html>
    </x-app-layout>
    