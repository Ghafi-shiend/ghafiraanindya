<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Ghafira</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

</head>
<style>
 /* Global Styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    background: radial-gradient(circle, #0f2027, #203a43, #2c5364);
    color: #ffffff;
    line-height: 1.8;
    padding: 20px;
}

.container {
    max-width: 750px;
    margin: 40px auto;
    background: rgba(0, 0, 0, 0.6);
    border-radius: 20px;
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.5);
    overflow: hidden;
    padding: 30px;
    backdrop-filter: blur(10px);
}

.profile-picture img {
    display: block;
    margin: 0 auto 20px;
    width: 220px;
    height: 220px;
    border-radius: 50%;
    border: 4px solid #000000;
    box-shadow: 0 12px 20px rgba(0, 0, 0, 0.3);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.profile-picture img:hover {
    transform: scale(1.1);
    box-shadow: 0 16px 32px rgba(0, 0, 0, 0.5);
}

h1 {
    text-align: center;
    color: #ffcc70;
    font-size: 2.5rem;
    margin-bottom: 20px;
    letter-spacing: 1px;
}

h2 {
    color: #8fdbff;
    font-size: 1.8rem;
    margin-top: 30px;
    margin-bottom: 15px;
    border-bottom: 2px solid #8fdbff;
    padding-bottom: 5px;
    letter-spacing: 0.5px;
}

p {
    margin-bottom: 10px;
    font-size: 1rem;
    line-height: 1.6;
}

a {
    color: #ff79c6;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease, transform 0.2s ease;
}

a:hover {
    color: #ff4da6;
    transform: translateX(4px);
}

.container ul li::marker {
    color: #fdfeff;
    font-size: 1.2rem;
}

footer {
    text-align: center;
    margin-top: 40px;
    font-size: 0.9rem;
    color: #cfcfcf;
}

.header-container {
    margin-bottom: 30px;
    text-align: center;
    background: rgba(255, 255, 255, 0.1);
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 8px 15px rgba(0, 0, 0, 0.3);
}

.footer-container {
    background: rgba(255, 255, 255, 0.1);
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 8px 15px rgba(0, 0, 0, 0.3);
}

.container section {
    margin-bottom: 25px;
}

.container:hover {
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.6);
    transition: box-shadow 0.4s ease;
}

</style>
<body>
    <header>
        <div class="header-container">
            <h1>Selamat Datang di Profil Saya</h1>
        </div>
    </header>
    <main>
        <div class="container">
            <div class="profile-picture">
                <img src="gambar1.jpg" alt="Foto Profil Ghafira Anindya Pasha">
            </div>
            <section class="profile-info">
                <h2>Profil</h2>
                <p><strong>Nama  :</strong> Ghafira Anindya Pasha</p>
                <p><strong>TTL   :</strong> Magelang, 18-09-2008</p>
                <p><strong>Alamat:</strong> Perumahan Graha Gumiwang Indah Blok D.14 RT 04 RW 07 Purwanegara Banjarnegara</p>
                <p><strong>HP    :</strong> 081326486534</p>
                <p><strong>Email :</strong> <a href="mailto:ghafiraanindya89@gmail.com">ghafiraanindya89@gmail.com</a></p>
            </section>
            <section class="social-links">
                <h2>Media Sosial</h2>
                <ul>
                    <li><a href="https://www.instagram.com/ghapir.a?igsh=MTA4dHR6M2JoeW1waA==" target="_blank">Instagram 1</a></li>
                    <li><a href="https://www.instagram.com/jingaluka.shh?igsh=MW5ucXpuZWh3YWJ1OQ==" target="_blank">Instagram 2</a></li>
                    <li><a href="https://www.tiktok.com/@ghapirrrr?_t=ZS-8ssuGegYoqO&_r=1" target="_blank">TikTok</a></li>
                </ul>
            </section>
            <section class="education">
                <h2>Riwayat Pendidikan</h2>
                <ul>
                    <li>Taman Kanak-Kanak (DA Cokroaminoto 1 Gumiwang) - 2015</li>
                    <li>Sekolah Dasar (SD Negeri 2 Gumiwang) - 2021</li>
                    <li>Sekolah Menengah Pertama (MTs Negeri 1 Banjarnegara) - 2024</li>
                </ul>
            </section>
            <section class="skills">
                <h2>Kemampuan/Skill</h2>
                <ul>
                    <li>Menulis kreatif</li>
                    <li>Desain grafis</li>
                    <li>Public speaking</li>
                </ul>
            </section>
            <section class="experience">
                <h2>Pengalaman Organisasi</h2>
                <p> - </p>
            </section>
            <section class="achievements">
                <h2>Kejuaraan</h2>
                <ul>
                    <li>ISIF - 2022</li>
                </ul>
            </section>
        </div>
    </main>
    <footer>
        <div class="footer-container">
            <p>&copy; 2025 | Asha  </p>
        </div>
    </footer>
</body>
</html>
