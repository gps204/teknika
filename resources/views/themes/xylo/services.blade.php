@extends('themes.xylo.layouts.master')

@section('css')
<style>
    .page-title-section {
        background: url('{{ asset('img/services-banner.jpg') }}') no-repeat center center;
        background-size: cover;
        padding: 100px 0;
        position: relative;
    }
    .page-title-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.6);
    }
    .page-title-section .container {
        position: relative;
        z-index: 1;
    }
    .service-card {
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        padding: 30px;
        text-align: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
        border-top: 4px solid #b94c25;
    }
    .service-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.12);
    }
    .service-card i {
        font-size: 3rem;
        color: #b94c25;
        margin-bottom: 20px;
    }
    .service-card h3 {
        font-size: 1.5rem;
        font-weight: 600;
        color: #333;
        margin-bottom: 15px;
    }
    .service-card p {
        color: #666;
    }
    .cta-section {
        background-color: #b94c25;
    }
</style>
@endsection

@section('content')

<!-- Page Title Section -->
<section class="page-title-section py-5">
    <div class="container text-center">
        <h1 class="display-4 fw-bold text-white">Layanan Profesional Kami</h1>
        <p class="lead text-white-50">Solusi pengelasan dan konstruksi besi terpercaya untuk segala kebutuhan Anda.</p>
    </div>
</section>

<!-- Services Section -->
<section class="service-section py-5">
    <div class="container">
        <div class="row">
            <!-- Service 1: Jasa Las & Pengelasan -->
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="service-card">
                    <i class="fa fa-wrench"></i>
                    <h3>Jasa Las & Pengelasan</h3>
                    <p>Layanan pengelasan profesional untuk berbagai jenis logam (besi, baja, stainless steel) dengan hasil yang kuat, rapi, dan presisi.</p>
                </div>
            </div>

            <!-- Service 2: Konstruksi Besi & Baja -->
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="service-card">
                    <i class="fa fa-building"></i>
                    <h3>Konstruksi Besi & Baja</h3>
                    <p>Pembuatan dan instalasi struktur konstruksi seperti kanopi, pagar, teralis, tangga, dan rangka bangunan dengan material berkualitas.</p>
                </div>
            </div>

            <!-- Service 3: Fabrikasi Logam Kustom -->
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="service-card">
                    <i class="fa fa-cogs"></i>
                    <h3>Fabrikasi Logam Kustom</h3>
                    <p>Menerima pesanan fabrikasi produk logam sesuai desain dan spesifikasi Anda, dari prototipe hingga produksi massal.</p>
                </div>
            </div>

            <!-- Service 4: Perbaikan & Modifikasi -->
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="service-card">
                    <i class="fa fa-tools"></i>
                    <h3>Perbaikan & Modifikasi</h3>
                    <p>Jasa perbaikan dan modifikasi berbagai produk atau konstruksi besi yang rusak, keropos, atau perlu penyesuaian.</p>
                </div>
            </div>

            <!-- Service 5: Maintenance & Perawatan -->
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="service-card">
                    <i class="fa fa-shield-alt"></i>
                    <h3>Maintenance & Perawatan</h3>
                    <p>Layanan perawatan rutin untuk memastikan konstruksi besi Anda tetap dalam kondisi prima, aman, dan tahan lama.</p>
                </div>
            </div>

            <!-- Service 6: Konsultasi Desain -->
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="service-card">
                    <i class="fa fa-drafting-compass"></i>
                    <h3>Konsultasi Desain</h3>
                    <p>Bantuan konsultasi untuk merancang konstruksi besi yang fungsional, estetis, dan sesuai dengan anggaran Anda.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="cta-section py-5">
    <div class="container text-center text-white">
        <h2 class="display-5 fw-bold mb-3">Punya Proyek Konstruksi Besi?</h2>
        <p class="lead mb-4">Jangan ragu untuk mendiskusikan kebutuhan Anda dengan kami. Dapatkan penawaran harga terbaik hari ini!</p>
        <a href="{{ route('contact') }}" class="btn btn-light btn-lg rounded-pill px-5 py-3">
            <i class="fa fa-paper-plane me-2"></i> Hubungi Kami Sekarang
        </a>
    </div>
</section>

@endsection