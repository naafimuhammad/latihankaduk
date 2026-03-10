<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Studio Admin | Edit Data</title>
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

        /* --- Header --- */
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

        /* --- Label --- */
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

        /* --- Form Fields --- */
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

        /* --- Image Upload Area --- */
        .upload-container {
            display: flex;
            flex-direction: column;
            gap: 20px;
            padding: 20px;
            border: 2px dashed var(--border);
            background: var(--accent-bg);
            margin-top: 10px;
        }

        .current-preview {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border: 2px solid var(--border);
            background: white;
        }

        input[type="file"] {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        /* --- Action Button --- */
        .action-area {
            margin-top: 40px;
        }

        .btn-update {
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

        .cancel-link {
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

        .cancel-link:hover {
            color: var(--text);
            text-decoration: underline;
        }

    </style>
</head>
<body>

<header>
    <a href="/admin" class="back-nav">Kembali</a>
    <h1>Edit Produk</h1>
    <div class="spacer"></div>
</header>

<div class="container">
    <form method="POST" action="/produk/update/{{$produk->id}}" enctype="multipart/form-data">
        @csrf

        <div class="section-label">Informasi</div>
        
        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama_produk" value="{{$produk->nama_produk}}" required placeholder="ENTER NAME...">
        </div>

        <div class="section-label">Gambar</div>

        <div class="form-group">
            <label>Source Image File</label>
            <div class="upload-container">
                <img src="/foto/{{$produk->foto}}" class="current-preview" alt="Preview">
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    <label style="font-size: 9px; margin-bottom: 0;">Filenya disini:</label>
                    <input type="file" name="foto">
                </div>
            </div>
        </div>

        <div class="action-area">
            <button type="submit" class="btn-update">Update</button>
            <a href="/admin" class="cancel-link">Kembali ke Dashboard</a>
        </div>
    </form>
</div>

</body>
</html>