@extends('themes.xylo.layouts.master')

@section('css')
<style>
    .about-section, .vision-mission-section {
        padding: 60px 0;
    }
    .about-section {
        background-color: #f8f9fa;
    }
    .vision-mission-section {
        background-color: #fff;
    }
    .section-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: #b94c25;
        margin-bottom: 20px;
    }
    .section-subtitle {
        font-size: 1.5rem;
        font-weight: 600;
        color: #333;
        margin-bottom: 30px;
    }
    .about-text p {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #666;
        margin-bottom: 20px;
    }
    .about-image img {
        max-width: 100%;
        border-radius: 10px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    .vision-mission-box {
        background-color: #fff;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        height: 100%;
        border-left: 5px solid #b94c25;
    }
    .vision-mission-box h3 {
        color: #b94c25;
        margin-bottom: 15px;
    }
    .vision-mission-box ul {
        padding-left: 20px;
    }
    .vision-mission-box ul li {
        margin-bottom: 10px;
        font-size: 1.05rem;
        color: #555;
    }
    .banner-area.inner-banner {
        background: url('{{ asset('img/welding-banner.jpg') }}') no-repeat center center;
        background-size: cover;
        padding: 120px 0;
        position: relative;
    }
    .banner-area.inner-banner::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.5);
    }
    .banner-area.inner-banner h1 {
        color: #fff;
        font-weight: 700;
        position: relative;
        z-index: 1;
    }
</style>
@endsection

@section('content')
    <!-- Banner Section -->
    <section class="banner-area inner-banner">
        <div class="container">
            <h1 class="text-center display-4">Tentang Teknika Las</h1>
        </div>
    </section>

    <!-- About Us Section -->
    <section class="about-section">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-12">
                    <div class="about-text">
                        <h2 class="section-title">Bengkel Teknika Las</h2>
                        <h4 class="section-subtitle">Solusi Konstruksi & Pengelasan Terdepan</h4>
                        <p>
                            Bengkel Teknika Las adalah usaha profesional yang berdedikasi untuk menyediakan solusi pengelasan dan pembuatan konstruksi besi/baja terdepan bagi hunian, bisnis, maupun industri. Berawal dari komitmen untuk meningkatkan kualitas serta efisiensi layanan pengelasan, kami terus bertransformasi menghadirkan pengerjaan yang presisi, kokoh, dan estetis.
                        </p>
                        <p>
                            Kami mengkhususkan diri dalam pembuatan serta pemasangan berbagai kebutuhan konstruksi logam, seperti Kanopi, Pagar Besi, Pintu Besi/Teralis, hingga Struktur Bangunan Baja. Dengan didukung oleh tenaga ahli/tukang las yang berpengalaman, penggunaan metode pengelasan standar (seperti SMAW), serta pemanfaatan sistem manajemen dan pemesanan yang modern, kami memastikan setiap proyek dikerjakan dengan standar tertinggi—mulai dari tahap perencanaan, pengerjaan, hingga pemeliharaan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Vision & Mission Section -->
    <section class="vision-mission-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Visi & Misi Kami</h2>
            </div>
            <div class="row">
                <div class="col-md-6 mb-4 mb-md-0">
                    <div class="vision-mission-box">
                        <h3>Visi</h3>
                        <p>Menjadi bengkel dan penyedia jasa konstruksi las terkemuka serta terpercaya yang menghadirkan hasil karya inovatif, kokoh, dan andal, sekaligus menjadi pelopor pemanfaatan teknologi digital dalam industri jasa pengelasan di Indonesia.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="vision-mission-box">
                        <h3>Misi</h3>
                        <ul>
                            <li>Menghasilkan konstruksi las yang kokoh, presisi, dan aman sesuai spesifikasi klien.</li>
                            <li>Memberikan pelayanan profesional yang jujur dan dapat dipercaya untuk membangun kemitraan jangka panjang.</li>
                            <li>Memanfaatkan teknologi digital untuk menyediakan proses pemesanan yang cepat, praktis, dan transparan.</li>
                            <li>Mengembangkan keahlian tim secara berkelanjutan guna memastikan hasil pengerjaan tepat waktu dan rapi.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>


@endsection