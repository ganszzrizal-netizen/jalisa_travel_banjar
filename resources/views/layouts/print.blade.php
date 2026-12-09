<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Cetak') — {{ config('app.name') }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; color: #111827; margin: 32px; font-size: 13px; }
        h1 { font-size: 20px; margin: 0 0 4px; }
        h2 { font-size: 16px; margin: 24px 0 8px; }
        .muted { color: #6b7280; }
        .header { text-align: center; border-bottom: 2px solid #111827; padding-bottom: 12px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #d1d5db; padding: 7px 8px; text-align: left; vertical-align: top; }
        th { background: #f3f4f6; }
        .text-right { text-align: right; }
        .total-row td { font-weight: bold; background: #f9fafb; }
        .actions { margin-bottom: 20px; }
        .btn { border: 1px solid #111827; background: #111827; color: white; padding: 8px 16px; border-radius: 6px; cursor: pointer; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px 24px; }
        .label { color: #6b7280; }
        @media print {
            body { margin: 0; }
            .actions { display: none; }
        }
    </style>
</head>
<body>
    <div class="actions">
        <button class="btn" onclick="window.print()">Cetak / Simpan PDF</button>
        <a href="{{ url()->previous() }}">Kembali</a>
    </div>

    @yield('content')
</body>
</html>
