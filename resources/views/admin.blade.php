<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Studio Admin | Manager</title>
    <style>
        :root {
            --bg: #ffffff;
            --text: #000000;
            --muted: #757575;
            --border: #000000;
            --input-bg: #ffffff;
        }

        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background-color: var(--bg);
            margin: 0;
            color: var(--text);
            -webkit-font-smoothing: antialiased;
        }

        /* --- Global Border System --- */
        header, .section-header, .reply-box, .product-item img, .fab {
            border: 2px solid var(--border);
        }

        /* --- Header --- */
        header {
            position: sticky;
            top: 0;
            background: #ffffff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 24px;
            margin: -2px -2px 0 -2px; /* Overlap border untuk kesan menyatu */
            z-index: 100;
        }

        header h1 { 
            font-size: 14px; 
            font-weight: 900; 
            margin: 0; 
            text-transform: uppercase; 
            letter-spacing: 2px;
        }

        .logout { 
            font-size: 11px; 
            font-weight: 900; 
            color: var(--text); 
            text-decoration: none; 
            text-transform: uppercase;
            padding: 5px 10px;
            border: 2px solid var(--border);
        }

        .container {
            max-width: 650px;
            margin: 0 auto;
            padding: 0 20px 120px 20px;
        }

        /* --- Section Header --- */
        .section-header {
            margin-top: 40px;
            padding: 15px 20px;
            font-size: 11px;
            font-weight: 900;
            color: var(--text);
            text-transform: uppercase;
            letter-spacing: 3px;
            background: #f0f0f0; /* Memberi kontras pada pemisah */
        }

        /* --- Product Item --- */
        .product-item {
            padding: 30px 0;
            display: flex;
            gap: 25px;
            border-bottom: 1px solid #ddd;
            align-items: flex-start;
        }

        .product-item img {
            width: 85px;
            height: 85px;
            object-fit: cover;
            background: #eee;
        }

        .product-info { flex: 1; }
        .product-info h3 { 
            margin: 0 0 10px 0; 
            font-size: 20px; 
            font-weight: 900; 
            letter-spacing: -0.5px; 
        }

        .btn-row { display: flex; gap: 20px; margin-bottom: 20px; }
        .btn-row a { 
            font-size: 11px; 
            text-decoration: none; 
            font-weight: 900; 
            color: var(--text);
            text-transform: uppercase;
            border-bottom: 2px solid var(--text);
        }

        /* --- Reply Box (Input) --- */
        .reply-box {
            display: flex;
            background: var(--input-bg);
            box-shadow: 4px 4px 0px var(--border); /* Shadow kaku */
        }

        .reply-box input {
            flex: 1; 
            border: none; 
            padding: 12px 15px; 
            font-size: 12px; 
            font-weight: 600;
            outline: none;
            background: transparent;
        }

        .reply-box button {
            background: var(--text); 
            border: none; 
            border-left: 2px solid var(--border);
            color: var(--bg);
            font-weight: 900; 
            font-size: 10px; 
            padding: 0 20px;
            cursor: pointer;
            text-transform: uppercase;
        }

        /* --- Comment Style --- */
        .comment-item {
            padding: 30px 0;
            border-bottom: 1px solid #ddd;
        }

        .comment-item b { 
            font-size: 12px; 
            text-transform: uppercase; 
            letter-spacing: 1px;
            display: block; 
            margin-bottom: 8px; 
        }

        .comment-item p { 
            margin: 0 0 15px 0; 
            font-size: 16px; 
            color: #000; 
            line-height: 1.5;
            font-weight: 500;
        }
        
        .comment-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .tag { 
            font-size: 10px; 
            font-weight: 800;
            color: var(--muted); 
            text-transform: uppercase;
            background: #f5f5f5;
            padding: 4px 8px;
        }

        .btn-del-text { 
            color: #ff0000; 
            text-decoration: none; 
            font-size: 11px; 
            font-weight: 900;
            text-transform: uppercase;
            border-bottom: 1px solid #ff0000;
        }

        /* --- Floating Action Button --- */
        .fab {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--text);
            color: var(--bg);
            padding: 18px 28px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 2px;
            box-shadow: 6px 6px 0px #ccc;
        }

    </style>
</head>
<body>

<header>
    <h1>Welcome Produk Manager</h1>
    <a href="/login" class="logout">Logout</a>
</header>

<div class="container">

    <div class="section-header">Daftar Produk</div>
    
    @foreach($produk as $p)
    <div class="product-item">
        <img src="/foto/{{$p->foto}}" alt="{{$p->nama_produk}}">
        <div class="product-info">
            <h3>{{$p->nama_produk}}</h3>
            <div class="btn-row">
                <a href="/produk/edit/{{$p->id}}">Edit</a>
                <a href="/produk/hapus/{{$p->id}}" style="color: red; border-color: red;">Hapus</a>
            </div>
            <form action="/komentar" method="post" class="reply-box">
                @csrf
                <input type="hidden" name="produk_id" value="{{$p->id}}">
                <input type="text" name="komentar" placeholder="TYPE RESPONSE..." required>
                <button type="submit">Submit</button>
            </form>
        </div>
    </div>
    @endforeach

    <div class="section-header">Komentar Terbaru</div>

    @foreach($komentar as $k)
    <div class="comment-item">
        <b>User: {{$k->name}}</b>
        <p>"{{$k->komentar}}"</p>
        <div class="comment-footer">
            <span class="tag">Ref: {{$k->nama_produk}}</span>
            <a href="/komentar/hapus/{{$k->id}}" class="btn-del-text">Hapus</a>
        </div>
    </div>
    @endforeach

</div>

<a href="/produk/tambah" class="fab">Tambah Produk</a>

</body>
</html>