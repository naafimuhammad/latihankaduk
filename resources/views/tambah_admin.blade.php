<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Studio Admin | New Entry</title>
    <style>
        :root {
            --bg: #ffffff;
            --text: #000000;
            --muted: #757575;
            --border: #000000;
            --accent-bg: #f0f0f0;
        }

        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background-color: var(--bg);
            margin: 0;
            color: var(--text);
            -webkit-font-smoothing: antialiased;
        }

        header {
            position: sticky;
            top: 0;
            background: #ffffff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 24px;
            border-bottom: 2px solid var(--border);
            z-index: 100;
        }

        header h1 { 
            font-size: 14px; 
            font-weight: 900; 
            margin: 0; 
            text-transform: uppercase; 
            letter-spacing: 2px;
            flex: 1;
            text-align: center;
        }

        .back-nav { 
            font-size: 11px; 
            font-weight: 900; 
            color: var(--text); 
            text-decoration: none; 
            text-transform: uppercase;
            padding: 5px 10px;
            border: 2px solid var(--border);
            width: 50px;
            text-align: center;
        }

        .spacer { width: 50px; }

        .container {
            max-width: 500px;
            margin: 0 auto;
            padding: 0 20px 60px 20px;
        }

        .section-label {
            margin-top: 40px;
            padding: 15px 0;
            font-size: 11px;
            font-weight: 900;
            color: var(--text);
            text-transform: uppercase;
            letter-spacing: 3px;
            border-bottom: 2px solid var(--border);
        }

        .form-group {
            padding: 25px 0;
        }

        .form-group label {
            display: block;
            font-size: 11px;
            font-weight: 900;
            color: var(--text);
            margin-bottom: 12px;
            text-transform: uppercase;
        }

        input[type="text"] {
            width: 100%;
            border: 2px solid var(--border);
            padding: 15px;
            font-size: 16px;
            font-weight: 700;
            color: var(--text);
            outline: none;
            background: var(--bg);
            box-sizing: border-box;
            box-shadow: 4px 4px 0px var(--border);
        }

        .file-upload-box {
            border: 2px dashed var(--border);
            background: var(--accent-bg);
            padding: 30px 20px;
            text-align: center;
            margin-top: 10px;
        }

        input[type="file"] {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            cursor: pointer;
        }

        .action-area {
            margin-top: 40px;
        }

        .btn-save {
            width: 100%;
            background: var(--text);
            color: var(--bg);
            border: 2px solid var(--border);
            padding: 20px;
            font-size: 13px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            box-shadow: 8px 8px 0px #ccc;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: var(--muted);
            text-decoration: none;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

    </style>
</head>
<body>

<header>
    <a href="/admin" class="back-nav">Kembali</a>
    <h1>Tambah Produk</h1>
    <div class="spacer"></div>
</header>

<div class="container">
    <form method="POST" action="/produk/simpan" enctype="multipart/form-data">
        @csrf

        <div class="section-label">Data Produk</div>
        
        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama_produk" placeholder="INPUT ITEM NAME..." required>
        </div>

        <div class="section-label">Gambar</div>

        <div class="form-group">
            <label>Source Image File</label>
            <div class="file-upload-box">
                <input type="file" name="foto" required>
            </div>
        </div>

        <div class="action-area">
            <button type="submit" class="btn-save">Tambahkan</button>
            <a href="/admin" class="back-link">Kembali Ke Dashboard</a>
        </div>
    </form>
</div>

</body>
</html>