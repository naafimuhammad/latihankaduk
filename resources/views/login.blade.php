<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Studio Admin | Login</title>
    <style>
        :root {
            --bg: #ffffff;
            --text: #000000;
            --border: #000000;
            --input-bg: #ffffff;
        }

        body {
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: var(--bg);
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        /* --- Card Style --- */
        .card {
            background: var(--bg);
            padding: 40px;
            border: 3px solid var(--border);
            width: 100%;
            max-width: 360px;
            box-shadow: 12px 12px 0px var(--border); /* Shadow kaku khas brutalism */
        }

        h2 {
            margin: 0 0 5px;
            font-size: 24px;
            font-weight: 900;
            color: var(--text);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        p.subtitle {
            margin-bottom: 35px;
            color: var(--text);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.6;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .input-group {
            display: flex;
            flex-direction: column;
            gap: 10px;
            font-weight: 900;
            font-size: 11px;
            color: var(--text);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        input {
            padding: 15px;
            border: 2px solid var(--border);
            background: var(--input-bg);
            font-size: 14px;
            font-weight: 700;
            color: var(--text);
            outline: none;
            /* Animasi fokus & transisi dihapus */
        }

        input:focus {
            background: #f0f0f0;
            box-shadow: 4px 4px 0px var(--border);
        }

        /* --- Button --- */
        button {
            margin-top: 10px;
            padding: 18px;
            border: 2px solid var(--border);
            background: var(--text);
            color: white;
            font-size: 13px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            box-shadow: 6px 6px 0px #ccc;
        }

        /* --- Register Link --- */
        .register-link {
            margin-top: 30px;
            text-align: center;
            font-size: 11px;
            font-weight: 800;
            color: var(--text);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .register-link a {
            color: var(--text);
            text-decoration: none;
            border-bottom: 2px solid var(--text);
            padding-bottom: 2px;
        }

    </style>
</head>
<body>

<div class="card">
    <h2>Login</h2>
    <p class="subtitle">Silakan isi identitas Anda</p>

    <form method="POST" action="/login">
        @csrf

        <div class="input-group">
            User Email
            <input type="email" name="email" placeholder="ADMIN@.COM" required>
        </div>

        <div class="input-group">
            Password
            <input type="password" name="password" placeholder="••••••••" required>
        </div>

        <button type="submit">Login</button>

    </form>

    <div class="register-link">
        ga punya akun? <a href="/register">Daftar disini</a>
    </div>
</div>

</body>
</html>