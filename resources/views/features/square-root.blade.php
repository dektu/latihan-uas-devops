<div class="card">
    <span class="badge">feat/square-root</span>
    <h2>Akar Kuadrat</h2>
    <p class="formula">&radic;x, x tidak boleh negatif</p>

    <form method="POST" action="{{ route('square-root') }}" novalidate>
        @csrf
        <label for="x">Angka (x)</label>
        <input id="x" name="x" type="number" step="any" value="{{ old('x', session('square_root_result.x', 16)) }}">
        @error('x', 'squareRoot')
            <div class="error">{{ $message }}</div>
        @enderror
        <button type="submit">Hitung</button>
    </form>

    @if (session('square_root_result'))
        <div class="result">
            Hasil: <strong>{{ session('square_root_result.hasil') }}</strong>
        </div>
    @endif
</div>