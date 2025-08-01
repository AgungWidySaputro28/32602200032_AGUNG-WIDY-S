<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Me - Agung Widy Saputro</title>
    <style>
        /* 🎨 1. Global & Variabel Warna */
        :root {
            --primary-bg: #ffffff;
            --secondary-bg: #f4f7f6;
            --text-dark: #2c3e50;
            --text-light: #7f8c8d;
            --accent-color: #3498db;
            --border-color: #ecf0f1;
            --shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--secondary-bg);
            color: var(--text-dark);
            line-height: 1.6;
        }

        /* LAYOUTING UTAMA (FLEXBOX) */
        .container {
            display: flex;
            max-width: 1200px;
            margin: 2rem auto;
            background: var(--primary-bg);
            border-radius: 12px;
            box-shadow: var(--shadow);
            overflow: hidden; /* Agar border-radius rapi */
        }

        /* 🎨 2. Sidebar (Sisi Kiri) */
        .sidebar {
            flex: 0 0 300px; /* Lebar tetap 300px */
            background: var(--secondary-bg);
            padding: 2rem;
            border-right: 1px solid var(--border-color);
            text-align: center;
        }

        .profile-pic {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid var(--accent-color);
            margin-bottom: 1rem;
            object-fit: cover;
        }

        .profile-info h1 {
            font-size: 1.5rem;
            color: var(--text-dark);
            margin-bottom: 0.25rem;
        }

        .profile-info p {
            font-size: 0.95rem;
            color: var(--text-light);
            margin-bottom: 1.5rem;
        }

        .main-nav a {
            display: block;
            text-decoration: none;
            color: var(--text-dark);
            padding: 0.75rem 0;
            border-radius: 8px;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
        }

        .main-nav a:hover, .main-nav a.active {
            background-color: var(--accent-color);
            color: var(--primary-bg);
            transform: translateX(5px);
        }
        
        .social-links {
            margin-top: 2rem;
            display: flex;
            justify-content: center;
            gap: 1rem;
        }

        .social-links a {
            text-decoration: none;
            font-size: 1.5rem;
            color: var(--text-light);
            transition: color 0.3s ease;
        }

        .social-links a:hover {
            color: var(--accent-color);
        }

        /* 🎨 3. Konten Utama (Sisi Kanan) */
        .main-content {
            flex: 1; /* Mengambil sisa ruang */
            padding: 2.5rem;
        }
        
        .main-content h2 {
            font-size: 2rem;
            color: var(--accent-color);
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--border-color);
            position: relative;
        }

        .main-content h2::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 80px;
            height: 2px;
            background-color: var(--accent-color);
        }

        .main-content p {
            margin-bottom: 1.5rem;
            font-size: 1rem;
            color: var(--text-dark);
        }

        /* 🎨 4. Kartu Pengalaman */
        .experience-section {
            display: grid;
            gap: 1.5rem; /* Jarak antar kartu */
        }
        
        .experience-item {
            background: var(--primary-bg);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 1.5rem;
            transition: all 0.3s ease;
            display: flex;
            gap: 1.5rem;
            align-items: flex-start;
        }

        .experience-item:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow);
            border-left: 5px solid var(--accent-color);
        }

        .experience-date {
            font-weight: bold;
            color: var(--accent-color);
            flex-shrink: 0; /* Agar tidak menyusut */
        }
        
        .experience-details h3 {
            font-size: 1.1rem;
            margin-bottom: 0.25rem;
            color: var(--text-dark);
        }

        .experience-details p {
            font-size: 0.95rem;
            color: var(--text-light);
            margin-bottom: 0;
        }


        /* 📱 5. Desain Responsif */
        /* Tablet */
        @media (max-width: 992px) {
            .container {
                flex-direction: column;
                margin: 1rem;
            }
            .sidebar {
                flex: 1;
                border-right: none;
                border-bottom: 1px solid var(--border-color);
            }
            .main-content {
                padding: 1.5rem;
            }
        }

        /* Handphone */
        @media (max-width: 576px) {
            .sidebar {
                flex-basis: auto; /* Lebar kembali otomatis */
                padding: 1.5rem;
            }
            .profile-info h1 {
                font-size: 1.3rem;
            }
            .main-content h2 {
                font-size: 1.5rem;
            }
            .experience-item {
                flex-direction: column; /* Konten kartu di-stack ke bawah */
                gap: 0.5rem;
                border-left: 5px solid var(--accent-color); /* Beri aksen permanen di mobile */
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

    <div class="container">
        <aside class="sidebar">
           <img src="/images/foto-profil.jpg" alt="Foto Profil Agung Widy Saputro" class="profile-pic">

            <div class="profile-info">
                <h1>Agung Widy Saputro</h1>
                <p>Mahasiswa Teknik Informatika<br>Fakultas Teknologi Industri</p>
            </div>

            <nav class="main-nav">
                <a href="#">Home</a>
                <a href="#" class="active">About Us</a>
                <a href="#">Portofolio</a>
                <a href="#">Contact</a>
            </nav>

            <div class="social-links">
                <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            </div>
        </aside>

        <main class="main-content">
            <section id="about">
                <h2>About Me</h2>
                <p>
                    An undergraduate student at the Faculty of Industrial Technology, majoring in Informatics Engineering from the Islamic University of Sultan Agung Semarang. Passionate about web development and always eager to learn new technologies to create amazing and useful applications.
                </p>
            </section>

            <section id="experience">
                <h2>Experience</h2>
                <div class="experience-section">
                    <div class="experience-item">
                        <div class="experience-date">2023</div>
                        <div class="experience-details">
                            <h3>Processing Audio Video 3D</h3>
                            <p>Final value determinants that process an audio visual 3D animation.</p>
                        </div>
                    </div>

                    <div class="experience-item">
                        <div class="experience-date">2022</div>
                        <div class="experience-details">
                            <h3>Director of Photography</h3>
                            <p>Being responsible for placing an angel in a short film.</p>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

</body>
</html>