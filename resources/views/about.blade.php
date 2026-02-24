<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Praktikum Web</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .nav {
            background: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .nav ul {
            display: flex;
            list-style: none;
            gap: 20px;
            flex-wrap: wrap;
        }

        .nav a {
            text-decoration: none;
            color: #667eea;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .nav a:hover {
            background: #667eea;
            color: white;
        }

        .card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        h1 {
            color: #333;
            margin-bottom: 20px;
            font-size: 2.5em;
            border-bottom: 3px solid #667eea;
            padding-bottom: 10px;
            display: inline-block;
        }

        h2 {
            color: #667eea;
            margin: 25px 0 15px;
        }

        p {
            color: #555;
            line-height: 1.8;
            margin-bottom: 15px;
            font-size: 1.1em;
        }

        .highlight {
            background: linear-gradient(120deg, #a8edea 0%, #fed6e3 100%);
            padding: 20px;
            border-radius: 15px;
            border-left: 5px solid #667eea;
            margin: 20px 0;
        }

        .footer {
            text-align: center;
            color: white;
            padding: 30px;
            margin-top: 50px;
            font-size: 0.9em;
            opacity: 0.9;
        }

        .kampus-logo {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 5px 15px;
            border-radius: 5px;
            font-weight: bold;
            margin-right: 10px;
        }
    </style>
</head>

<body>
    <div class="container">
        <nav class="nav">
            <ul>
                <li><a href="/">Home</a></li>
                <li><a href="/about">About</a></li>
                <li><a href="/profile">Profile</a></li>
                <li><a href="/kampus">Kampus</a></li>
            </ul>
        </nav>

        <div class="card">
            <h1>📚 Tentang Praktikum Ini</h1>

            <div class="highlight">
                <h2>🎯 Tujuan Praktikum</h2>
                <p>Praktikum ini bertujuan untuk mengenalkan Framework Laravel 12
                    kepada mahasiswa STMIK IKMI Cirebon, khususnya dalam pembuatan halaman web statis
                    tanpa melibatkan database.</p>
            </div>

            <h2>📋 Cakupan Materi</h2>
            <p>Pada praktikum pertama ini, kita akan belajar:</p>
            <ul style="margin-left: 30px; color: #555; line-height: 1.8;">
                <li>Instalasi Laravel 12 dan dependencies</li>
                <li>Konsep routing di Laravel</li>
                <li>Pembuatan view dengan Blade template</li>
                <li>Passing data ke view</li>
                <li>Struktur direktori Laravel</li>
                <li>Menjalankan development server</li>
            </ul>

            <h2>🛠 Teknologi yang Digunakan</h2>
            <p>
                <span class="kampus-logo">PHP 8.2+</span>
                <span class="kampus-logo">Laravel 12</span>
                <span class="kampus-logo">Composer</span>
                <span class="kampus-logo">Blade Template</span>
                <span class="kampus-logo">HTML5</span>
                <span class="kampus-logo">CSS3</span>
            </p>

            <h2>⏱ Waktu Pelaksanaan</h2>
            <p>Praktikum ini dilaksanakan selama 3 jam pertemuan di Laboratorium K
                omputer STMIK IKMI Cirebon.</p>

            <h2>📝 Penilaian</h2>
            <p>Penilaian berdasarkan kelengkapan tugas, kreativitas tampilan, dan
                pemahaman konsep dasar Laravel.</p>
        </div>

        <div class="footer">
            <p>Praktikum Pemrograman Web Lanjut - STMIK IKMI Cirebon</p>
            <p>© 2024 - Semester Genap</p>
        </div>
    </div>
</body>

</html>
