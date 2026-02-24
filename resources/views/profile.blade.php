<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Mahasiswa</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }

        body {
            background: #f5f7fa;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 30px;
        }

        .profile-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 30px;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
        }

        .avatar {
            width: 150px;
            height: 150px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 50px;
            color: white;
            font-weight: bold;
        }

        .profile-info h1 {
            color: #333;
            margin-bottom: 10px;
        }

        .badge {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9em;
            margin-right: 10px;
            margin-bottom: 10px;
        }

        .section {
            margin-bottom: 30px;
        }

        .section h2 {
            color: #667eea;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .info-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            border-left: 4px solid #667eea;
        }

        .info-item strong {
            color: #333;
            display: block;
            margin-bottom: 5px;
        }

        .info-item span {
            color: #666;
        }

        .back-button {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 10px 25px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 1em;
        }

        .back-button:hover {
            background: #764ba2;
            transform: translateY(-2px);
        }

        .avatar {
            width: 150px;
            height: 150px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 50px;
            color: white;
            font-weight: bold;
            overflow: hidden;
            /* Tambahkan ini agar foto tetap bulat */
            border: 4px solid white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            /* Agar foto tidak gepeng */
        }
    </style>
</head>

<body>
    <div class="container">
        <header>
            <h1>STMIK IKMI CIREBON</h1>
            <p>Praktikum Pemrograman Web Lanjut - Laravel 12</p>
        </header>

        <div class="profile-card">
            <div class="profile-header">
                <div class="avatar">
                    <img src="{{ asset('image/Muhamad Ihsan Al zidane.JPG') }}" alt="Foto Profile"
                        onerror="this.style.display='none'; this.parentElement.innerHtML='{{  substr($nama, 0, 1) }}'">
                </div>
                <div class="profile-info">
                    <h1>{{ $nama }}</h1>
                    <div>
                        <span class="badge">NIM: {{ $nim }}</span>
                        <span class="badge">{{ $kelas }}</span>
                        <span class="badge">Mahasiswa</span>
                    </div>
                </div>
            </div>

            <div class="section">
                <h2>📚 Informasi Akademik</h2>
                <div class="info-grid">
                    <div class="info-item">
                        <strong>Mata Kuliah</strong>
                        <span>{{ $mata_kuliah }}</span>
                    </div>
                    <div class="info-item">
                        <strong>Dosen Pengampu</strong>
                        <span>{{ $dosen }}</span>
                    </div>
                    <div class="info-item">
                        <strong>Program Studi</strong>
                        <span>Teknik Informatika</span>
                    </div>
                    <div class="info-item">
                        <strong>Semester</strong>
                        <span>Semester 4</span>
                    </div>
                </div>
            </div>

            <div class="section">
                <h2>🎯 Tujuan Pembelajaran</h2>
                <div class="info-grid">
                    <div class="info-item">
                        <strong>Pemahaman Framework</strong>
                        <span>Memahami konsep dasar Laravel</span>
                    </div>
                    <div class="info-item">
                        <strong>Routing & Views</strong>
                        <span>Menguasai pembuatan halaman web statis</span>
                    </div>
                    <div class="info-item">
                        <strong>Blade Template</strong>
                        <span>Menggunakan template engine Laravel</span>
                    </div>
                    <div class="info-item">
                        <strong>Development Server</strong>
                        <span>Menjalankan aplikasi lokal</span>
                    </div>
                </div>
            </div>

            <div style="text-align: center; margin-top: 40px;">
                <a href="/" class="back-button">← Kembali ke Home</a>  
                <a href="/cv" class="back-button">Lihat CV saya</a>
                <a href="/about" class="back-button" style="background: #764ba2; m
argin-left: 10px;">Tentang Praktikum →</a>
              
            </div>
        </div>
    </div>
</body>

</html>