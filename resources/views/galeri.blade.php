<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Galeri Produk</title>

<style>
body {
    font-family: 'Inter', -apple-system, sans-serif;
    background: #f1f5f9;
    margin: 0;
    color: #334155;
}

.navbar {
    background: #ffffff;
    padding: 12px 60px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    position: sticky;
    top: 0;
    z-index: 100;
}

.navbar h2 {
    font-size: 20px;
    font-weight: 800;
    letter-spacing: -0.5px;
    margin: 0;
}

.btn-back {
    text-decoration: none;
    color: #334155;
    font-size: 13px;
    font-weight: 600;
    padding: 8px 16px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    transition: 0.2s;
}

.btn-back:hover {
    background: #f8fafc;
}

.container {
    padding: 40px 60px;
    max-width: 1200px;
    margin: 0 auto;
}

h1 {
    font-size: 24px;
    font-weight: 800;
    margin-bottom: 30px;
    color: #1e293b;
    text-align: center;
}

.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 25px;
}

.card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    display: flex;
    flex-direction: column;
}

.card img {
    width: 100%;
    height: 220px;
    object-fit: cover;
}

.card-content {
    padding: 20px;
    display: flex;
    flex-direction: column;
}

h3 {
    margin: 0 0 15px;
    font-size: 18px;
    font-weight: 700;
    color: #0f172a;
}

.komentar-list {
    background: #f8fafc;
    padding: 12px;
    border-radius: 10px;
    margin-bottom: 15px;
    max-height: 120px;
    overflow-y: auto;
    border: 1px solid #f1f5f9;
}

.komentar-item {
    font-size: 13px;
    padding: 6px 0;
    border-bottom: 1px solid #edf2f7;
    color: #475569;
}

.komentar-item:last-child {
    border-bottom: none;
}

.komentar-item b {
    color: #0f172a;
}

textarea {
    width: 100%;
    box-sizing: border-box;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    font-family: inherit;
    font-size: 13px;
    resize: none;
    margin-bottom: 10px;
}

textarea:focus {
    outline: none;
    border-color: #0f172a;
    background: white;
}

button {
    background: #0f172a;
    color: white;
    border: none;
    padding: 10px 16px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 13px;
    cursor: pointer;
    width: 100%;
}

button:hover {
    background: #334155;
}
</style>
</head>

<body>

<div class="navbar">
    <h2>Galeri Produk</h2>
    <a href="/home" class="btn-back">← Kembali</a>
</div>

<div class="container">

    

    <div class="product-grid">

        @foreach($produk as $p)
        <div class="card">
            <img src="/foto/{{$p->foto}}">

            <div class="card-content">
                <h3>{{$p->nama_produk}}</h3>

                <div class="komentar-list">
                    @php $hasComment = false; @endphp
                    @foreach($komentar as $k)
                        @if($k->produk_id == $p->id)
                            <div class="komentar-item">
                                <b>{{$k->name}}</b>: {{$k->komentar}}
                            </div>
                            @php $hasComment = true; @endphp
                        @endif
                    @endforeach
                    
                    @if(!$hasComment)
                        <div class="komentar-item" style="color: #94a3b8; text-align: center;">Belum ada komentar</div>
                    @endif
                </div>

                @if(session('id'))
                <form method="POST" action="/komentar">
                    @csrf
                    <input type="hidden" name="produk_id" value="{{$p->id}}">
                    <textarea name="komentar" rows="2" placeholder="Tulis komentar..."></textarea>
                    <button type="submit">Kirim Komentar</button>
                </form>
                @endif
            </div>
        </div>
        @endforeach

    </div>
</div>

</body>
</html>