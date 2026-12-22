<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sesi 1 — Geometri & Akar Bilangan</title>
    <style>
        * { box-sizing: border-box; font-family: system-ui, -apple-system, sans-serif; }
        body { margin: 0; background: #f1f5f9; color: #0f172a; }
        header { background: #1e4280; color: #fff; text-align: center; padding: 28px 16px; }
        header h1 { margin: 0 0 6px; font-size: 26px; }
        header p { margin: 0; font-size: 14px; color: #dbeafe; }
        .grid { max-width: 1120px; margin: 28px auto; padding: 0 16px; display: grid; grid-template-columns: repeat(auto-fit, minmax(310px, 1fr)); gap: 20px; }
        .card { background: #fff; border-radius: 12px; padding: 22px; box-shadow: 0 1px 4px rgba(15, 23, 42, 0.08); display: flex; flex-direction: column; }
        .badge { display: inline-block; align-self: flex-start; background: #e0ecff; color: #1d4ed8; font-size: 12px; font-weight: 600; padding: 4px 10px; border-radius: 999px; margin-bottom: 12px; }
        .card h2 { margin: 0 0 4px; font-size: 18px; }
        .formula { margin: 0 0 16px; font-size: 13px; color: #64748b; }
        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        label { display: block; font-size: 13px; font-weight: 500; margin-bottom: 4px; color: #334155; }
        input, select { width: 100%; padding: 9px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; margin-bottom: 12px; background: #fff; }
        button { width: 100%; padding: 10px; border: none; border-radius: 8px; background: #2563eb; color: #fff; font-weight: 600; font-size: 14px; cursor: pointer; margin-top: auto; }
        button:hover { background: #1d4ed8; }
        .result { margin-top: 12px; padding: 10px 12px; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; font-size: 14px; color: #1e3a8a; }
        .error { margin: -6px 0 10px; font-size: 12px; color: #dc2626; }
    </style>
</head>
<body>
    <header>
        <h1>Sesi 1 — Geometri &amp; Akar Bilangan</h1>
        <p>Uji Kompetensi DevOps · CI/CD Laravel · 2305551042</p>
    </header>

    <main class="grid">
        @include('features.square-root')
        @include('features.circle-area')
        {{-- SLOT FITUR --}}
    </main>
</body>
</html>