<!-- resources/views/health_data/calendar.blade.php -->
@extends('layouts.app')

@section('content')
<div id="calendar-app"></div>
@endsection

@push('scripts')
<script src="{{ mix('js/calendar-app.js') }}"></script>
@endpush
