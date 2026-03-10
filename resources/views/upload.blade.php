<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Produk</title>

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
}

.navbar h2 {
    font-size: 20px;
    font-weight: 800;
    letter-spacing: -0.5px;
    margin: 0;
}

.container {
    padding: 60px 20px;
    max-width: 450px;
    margin: 0 auto;
}

.card {
    background: white;
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
}

h1 {
    font-size: 22px;
    font-weight: 800;
    margin-bottom: 25px;
    color: #1e293b;
    text-align: center;
}

form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

label {
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    color: #64748b;
    margin-bottom: -5px;
}

input[type="text"] {
    padding: 12px 16px;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    font-size: 14px;
    transition: 0.2s;
}

input[type="text"]:focus {
    outline: none;
    border-color: #0f172a;
    background: white;
}

input[type="file"] {
    font-size: 13px;
    color: #64748b;
    padding: 10px;
    border: 1px dashed #cbd5e1;
    border-radius: 10px;
    background: #f8fafc;
}

button {
    background: #0f172a;
    color: white;
    border: none;
    padding: 14px;
    border-radius: 10px;
    font-weight: 600;
    font-size: 14px;
    cursor: pointer;
    margin-top: 10px;
}

button:hover {
    background: #334155;
}

.back-link {
    display: block;
    margin-top: 20px;
    text-align: center;
    text-decoration: none;
    color: #64748b;
    font-size: 14px;
    font-weight: 500;
}

.back-link:hover {
    color: #0f172a;
    text-decoration: underline;
}
</style>
</head>

<body>

<div class="navbar">
    <h2>Tambah Produk</h2>
</div>

<div class="container">
    <div class="card">
        

        <form method="POST" action="/tambah" enctype="multipart/form-data">
        @csrf

        <label>Nama Produk</label>
        <input type="text" name="nama_produk" required placeholder="Contoh: Kopi Susu">

        <label>Foto Produk</label>
        <input type="file" name="foto" required>

        <button type="submit">Simpan Produk</button>
        </form>

        <a href="/home" class="back-link">← Kembali ke Galeri</a>
    </div>
</div>

</body>
</html>