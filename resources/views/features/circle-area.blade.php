<div class="card">
    <span class="badge">feat/circle-area</span>
    <h2>Luas &amp; Keliling Lingkaran</h2>
    <p class="formula">Luas = &pi;&middot;r&sup2;, Keliling = 2&middot;&pi;&middot;r, r &gt; 0</p>

    <form method="POST" action="{{ route('circle-area') }}" novalidate>
        @csrf
        <label for="r">Jari-jari (r)</label>
        <input id="r" name="r" type="number" step="any" value="{{ old('r', session('circle_area_result.r', 7)) }}">
        @error('r', 'circleArea')
            <div class="error">{{ $message }}</div>
        @enderror
        <button type="submit">Hitung</button>
    </form>

    @if (session('circle_area_result'))
        <div class="result">
            Luas: <strong>{{ session('circle_area_result.luas') }}</strong><br>
            Keliling: <strong>{{ session('circle_area_result.keliling') }}</strong>
        </div>
    @endif
</div>