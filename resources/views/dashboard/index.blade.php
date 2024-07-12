@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ __('Dashboard') }}</div>

                    <div class="card-body">
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

                        <p>本日の日付: {{ \Carbon\Carbon::now()->format('Y年m月d日') }}</p>

                        {{ __('You are logged in!') }}

                        <div class="mt-4">
                            <a href="{{ route('calendar.index') }}" class="btn btn-primary">
                                カレンダーを開く
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection