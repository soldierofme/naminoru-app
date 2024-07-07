<x-app-layout>
    <div class="container">
        <h2>設定</h2>

        <form method="POST" action="{{ route('settings.update') }}">
            @csrf
            <div class="form-group">
                <label for="cycle_length">生理周期の長さ（日数）:</label>
                <input type="number" class="form-control" id="cycle_length" name="cycle_length" value="{{ $user->cycle_length ?? 28 }}" required>
            </div>
            <div class="form-group">
                <label for="last_period_date">最後の生理開始日:</label>
                <input type="date" class="form-control" id="last_period_date" name="last_period_date" value="{{ $user->last_period_date ?? '' }}" required>
            </div>
            <button type="submit" class="btn btn-primary">保存</button>
        </form>
    </div>
</x-app-layout>
