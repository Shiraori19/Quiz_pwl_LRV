<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Curriculum Vitae - {{ $nama }}</title>
    <style>
        :root {
            --primary: #0f172a; /* Midnight Blue */
            --accent: #3b82f6;  /* Bright Blue */
            --text-main: #1e293b;
            --text-muted: #64748b;
            --bg: #f8fafc;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', system-ui, sans-serif; }
        
        body { background: var(--bg); color: var(--text-main); padding: 40px 20px; }
        
        .cv-wrapper { 
            max-width: 850px; margin: 0 auto; background: white; 
            border-radius: 24px; overflow: hidden; 
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); 
            display: flex; flex-direction: column;
        }

        /* Hero Section */
        .hero { 
            background: var(--primary); color: white; padding: 60px 40px; 
            display: flex; align-items: center; gap: 40px;
        }

        .avatar-box {
            width: 180px; height: 180px; border-radius: 20px;
            overflow: hidden; border: 4px solid rgba(255,255,255,0.1);
            background: #1e293b; flex-shrink: 0;
        }
        .avatar-box img { width: 100%; height: 100%; object-fit: cover; }

        .hero-text h1 { font-size: 2.5rem; letter-spacing: -1px; margin-bottom: 8px; }
        .hero-text p { color: var(--accent); font-weight: 500; font-size: 1.1rem; text-transform: uppercase; }

        /* Content Layout */
        .main-content { padding: 40px; display: grid; grid-template-columns: 2fr 1fr; gap: 40px; }

        .section-title { 
            font-size: 1.2rem; color: var(--primary); margin-bottom: 20px; 
            display: flex; align-items: center; gap: 10px;
        }
        .section-title::after { content: ""; flex: 1; height: 1px; background: #e2e8f0; }

        .about-text { color: var(--text-muted); line-height: 1.8; margin-bottom: 30px; }

        /* Timeline for Education */
        .timeline-item { margin-bottom: 20px; padding-left: 15px; border-left: 2px solid #e2e8f0; }
        .timeline-year { font-size: 0.85rem; color: var(--accent); font-weight: 700; }
        .timeline-desc { font-weight: 600; margin-top: 4px; }

        /* Sidebar Style */
        .sidebar { display: flex; flex-direction: column; gap: 30px; }
        
        .info-card { background: #f1f5f9; padding: 20px; border-radius: 16px; }
        .info-card h4 { font-size: 0.9rem; margin-bottom: 12px; color: var(--primary); }
        .info-list { list-style: none; font-size: 0.9rem; color: var(--text-muted); }
        .info-list li { margin-bottom: 8px; }

        .skill-tag {
            display: inline-block; background: var(--primary); color: white;
            padding: 6px 14px; border-radius: 8px; font-size: 0.8rem; margin: 4px 2px;
        }

        .footer-nav { text-align: center; margin-top: 30px; }
        .btn-back { 
            text-decoration: none; color: var(--text-muted); font-size: 0.9rem;
            transition: color 0.3s;
        }
        .btn-back:hover { color: var(--accent); }

        @media (max-width: 768px) {
            .hero { flex-direction: column; text-align: center; }
            .main-content { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="cv-wrapper">
    <header class="hero">
        <div class="avatar-box">
            <img src="{{ asset('image/Muhamad Ihsan Al zidane.JPG') }}" alt="Profile"
                 onerror="this.style.display='none'; this.parentElement.innerHTML='<div style=\'height:100%; display:flex; align-items:center; justify-content:center; font-size:60px; color:white\'>{{ substr($nama, 0, 1) }}</div>'">
        </div>
        <div class="hero-text">
            <h1>{{ ucwords($nama) }}</h1>
            <p> Manajement Informatics Student • Web Developer</p>
        </div>
    </header>

    <div class="main-content">
        <div class="left-col">
            <section>
                <h3 class="section-title">Tentang Saya</h3>
                <p class="about-text">
                    Saya adalah mahasiswa Manajemen Informatika di STMIK IKMI Cirebon yang berfokus pada pengembangan aplikasi web. 
                    Memiliki antusiasme tinggi dalam mempelajari teknologi terbaru, khususnya ekosistem PHP dan Laravel untuk membangun sistem yang skalabel.
                </p>
            </section>

            <section>
                <h3 class="section-title">Pendidikan</h3>
                <div class="timeline-item">
                    <div class="timeline-year">2024 — SEKARANG</div>
                    <div class="timeline-desc">STMIK IKMI CIREBON</div>
                    <div style="color: var(--text-muted); font-size: 0.9rem;">S1 Teknik Informatika</div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-year">2021 — 2024</div>
                    <div class="timeline-desc">SMA/SMK NEGERI 1 Cilimus</div>
                    <div style="color: var(--text-muted); font-size: 0.9rem;">Jurusan IPA</div>
                </div>
            </section>
        </div>

        <div class="sidebar">
            <div class="info-card">
                <h4>KONTAK</h4>
                <ul class="info-list">
                    <li>📧 alziezau@email.com</li>
                    <li>📍 Cirebon, Jawa Barat</li>
                    <li>🆔 {{ $nim }}</li>
                    <li>🏢 {{ $kelas }}</li>
                </ul>
            </div>

            <div class="info-card">
                <h4>KEAHLIAN</h4>
                <div class="skill-tag">Laravel</div>
                <div class="skill-tag">PHP</div>
                <div class="skill-tag">HTML/CSS</div>
                <div class="skill-tag">Git</div>
                <div class="skill-tag">Database Management</div>
            </div>
        </div>
    </div>
</div>

<div class="footer-nav">
    <a href="{{ url('/profile') }}" class="btn-back">← Kembali ke Profil Utama</a>
</div>

</body>
</html>