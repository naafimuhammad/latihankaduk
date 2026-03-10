<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Studio | Product Collection</title>

    <style>
        :root {
            --bg: #ffffff;
            --text: #000000;
            --border: #000000;
            --card-bg: #ffffff;
            --accent: #f0f0f0;
        }

        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background: var(--bg);
            margin: 0;
            color: var(--text);
            -webkit-font-smoothing: antialiased;
        }

        /* --- Neo-Brutal Header --- */
        .header {
            background: #ffffff;
            padding: 20px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header h2 { 
            font-size: 14px; 
            font-weight: 900; 
            margin: 0; 
            text-transform: uppercase; 
            letter-spacing: 2px; 
        }

        .logout-btn {
            font-size: 11px;
            font-weight: 900;
            color: var(--text);
            text-decoration: none;
            text-transform: uppercase;
            padding: 8px 16px;
            border: 2px solid var(--border);
        }

        .main-content {
            max-width: 600px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* --- Product Box (Card) --- */
        .product-box {
            background: var(--card-bg);
            border: 3px solid var(--border);
            padding: 25px;
            margin-bottom: 60px;
            box-shadow: 12px 12px 0px var(--border); /* Shadow kaku */
        }

        .image-wrapper {
            width: 100%;
            border: 2px solid var(--border);
            overflow: hidden;
            margin-bottom: 25px;
            background: var(--accent);
        }

        .image-wrapper img {
            width: 100%;
            height: auto;
            display: block;
            filter: grayscale(0); /* Tetap berwarna untuk produk */
        }

        .info-section h3 {
            font-size: 24px;
            margin: 0 0 20px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: -1px;
            border-bottom: 2px solid var(--border);
            padding-bottom: 10px;
        }

        /* --- Comments Area --- */
        .comment-list {
            margin-top: 20px;
            padding: 0;
        }

        .comment-item {
            background: var(--accent);
            padding: 15px;
            border: 1px solid var(--border);
            margin-bottom: 10px;
            font-size: 14px;
            line-height: 1.4;
        }

        .comment-item b { 
            text-transform: uppercase; 
            font-size: 11px; 
            display: block;
            margin-bottom: 4px;
            letter-spacing: 1px;
        }

        /* --- Input Group --- */
        .input-group {
            margin-top: 25px;
        }

        .input-group form {
            display: flex;
            border: 2px solid var(--border);
            box-shadow: 4px 4px 0px var(--border);
        }

        .input-group input {
            flex: 1;
            padding: 15px;
            border: none;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            outline: none;
            background: transparent;
        }

        .input-group button {
            background: var(--text);
            color: white;
            border: none;
            border-left: 2px solid var(--border);
            padding: 0 25px;
            font-weight: 900;
            text-transform: uppercase;
            font-size: 11px;
            cursor: pointer;
            letter-spacing: 1px;
        }

    </style>
</head>

<body>

<div class="header">
    <h2>Daftar Produk </h2>
    <a href="/login" class="logout-btn">Logout</a>
</div>

<div class="main-content">

@foreach($produk as $p)
<div class="product-box">
    
    <div class="image-wrapper">
        <img src="/foto/{{$p->foto}}" alt="{{$p->nama_produk}}">
    </div>

    <div class="info-section">
        <h3>{{ $p->nama_produk }}</h3>

        <div class="comment-list">
            @foreach($komentar as $k)
                @if($k->produk_id == $p->id)
                <div class="comment-item">
                    <b>{{$k->name}}</b> 
                    {{$k->komentar}}
                </div>
                @endif
            @endforeach
        </div>

        <div class="input-group">
            <form action="/komentar" method="post">
                @csrf
                <input type="hidden" name="produk_id" value="{{$p->id}}">
                <input type="text" name="komentar" placeholder="..." required>
                <button type="submit">Submit</button>
            </form>
        </div>
    </div>

</div>
@endforeach

</div>

</body>
</html>