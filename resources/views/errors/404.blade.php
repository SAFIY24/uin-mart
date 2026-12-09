<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 | UIN Mart</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center;
            padding: 24px; background: #f3f7f5; color: #18352a;
            font-family: system-ui, sans-serif; }
        main { max-width: 520px; width: 100%; padding: 40px; background: white;
            border: 1px solid #d9e5df; border-radius: 20px; }
        .brand { font-weight: 700; color: #146044; }
        .status { font-size: clamp(56px, 14vw, 96px); font-weight: 800;
            line-height: 1; margin: 24px 0 12px; color: #146044; }
        h1 { font-size: 26px; margin: 0 0 12px; }
        p { line-height: 1.6; }
        a { display: inline-block; margin-top: 12px; padding: 12px 18px;
            border-radius: 10px; color: white; background: #146044;
            text-decoration: none; font-weight: 600; }
        a:focus-visible { outline: 3px solid #18352a; outline-offset: 4px; }
    </style>
</head>
<body>
    <main>
        <div class="brand">UIN Mart</div>
        <div class="status">404</div>
        <h1>Halaman tidak ditemukan</h1>
        <p>Halaman atau produk yang Anda cari tidak tersedia.</p>
        <a href="{{ url('/') }}">Kembali ke beranda</a>
    </main>
</body>
</html>
