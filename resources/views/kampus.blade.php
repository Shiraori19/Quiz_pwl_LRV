<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Kampus - {{ $nama_kampus }}</title>
    <style>
        /* Menggunakan Style yang sama dengan About agar konsisten */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        .nav { background: white; padding: 20px; border-radius: 15px; margin-bottom: 30px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); }
        .nav ul { display: flex; list-style: none; gap: 20px; }
        .nav a { text-decoration: none; color: #667eea; font-weight: 600; padding: 10px 20px; border-radius: 50px; transition: 0.3s; }
        .nav a:hover { background: #667eea; color: white; }
        .card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1); }
        h1 { color: #333; margin-bottom: 20px; border-bottom: 3px solid #667eea; padding-bottom: 10px; display: inline-block; }
        h2 { color: #667eea; margin: 25px 0 15px; }
        .highlight { background: linear-gradient(120deg, #a8edea 0%, #fed6e3 100%); padding: 20px; border-radius: 15px; border-left: 5px solid #667eea; margin: 20px 0; }
        .kampus-logo { display: inline-block; background: #667eea; color: white; padding: 5px 15px; border-radius: 5px; font-weight: bold; margin: 5px; }
        .footer { text-align: center; color: white; padding: 30px; opacity: 0.9; }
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
            <h1>🏫 Profil Institusi</h1>

            <div class="highlight">
                <h2>{{ $nama_kampus }}</h2>
                <p><strong>Alamat:</strong> {{ $alamat }}</p>
            </div>

            <h2>🎓 Daftar Fakultas</h2>
            <p>Berikut adalah fakultas yang tersedia di {{ $nama_kampus }}:</p>
            <div style="margin-top: 15px;">
                {{-- Loop untuk menampilkan array fakultas dari Route --}}
                @foreach($fakultas as $item)
                    <span class="kampus-logo">{{ $item }}</span>
                @endforeach
            </div>

            <h2 style="margin-top: 40px;">📍 Lokasi Strategis</h2>
            <p>Kampus kami terletak di pusat kota Cirebon, memberikan akses mudah bagi seluruh mahasiswa untuk menunjang kegiatan akademik dan non-akademik.</p>
        </div>

        <div class="footer">
            <p>Sistem Informasi Kampus - {{ $nama_kampus }}</p>
            <p>© 2024 - Dibuat untuk Praktikum Laravel</p>
        </div>
    </div>
</body>
</html>