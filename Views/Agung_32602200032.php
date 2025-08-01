<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - Agung Widy Saputro</title>
    <link rel="stylesheet" href="<?= base_url('style.css') ?>">
</head>
<body>

    <div class="navbar">
        <div class="navbar-page">
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#">About Us</a></li>
                <li><a href="#">Portfolio</a></li>
                <li><a href="#">Contact</a></li>
            </ul>
        </div>
        <div class="navbar-sosmed">
            <ul>
                <li><a href="#">LinkedIn</a></li>
                <li><a href="#">Instagram</a></li>
                <li><a href="#">Facebook</a></li>
                <li><a href="#">Whatsapp</a></li>
            </ul>
        </div>
    </div>

    <div class="banner">
        <span class="name">AGUNG WIDY SAPUTRO</span><br>
        <span class="description">Mahasiswa Fakultas Teknologi Industri, Jurusan Teknik Informatika</span>
    </div>

    <div class="container">
        <div class="main-content">
            <div class="about">
                <h1>About Us</h1>
                <p>An undergraduate student at the university, focusing on web development and data science. Enthusiastic about creating efficient and user-friendly web applications.</p>
            </div>

            <div class="experience-section">
                <h2>experience</h2>
                <table class="experience-table">
                    <thead>
                        <tr>
                            <th>Direct of Photography</th>
                            <th>Processing Audio Video 2D & 3D</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <span class="year">2020</span>
                                Jakarta, Indonesia
                            </td>
                            <td>
                                <span class="year">2021</span>
                                Jakarta, Indonesia
                            </td>
                        </tr>
                        <tr>
                            <td>Being Responsible for Placing an Angel in a Short Film</td>
                            <td>Final Value Determinants that process an audio visual, 2D and 3D animation</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>




<?= $this->section('...') ?>
...
<?= $this->endSection() ?>