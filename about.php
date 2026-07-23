<?php
session_start();
$page_title = 'About Us · ';
include 'header.php';
include 'navbar.php';
?>

<style>
    /* Pastikan semua teks memiliki kontras yang baik */
    .about-hero {
        background: linear-gradient(135deg, #1e1e2f 0%, #2d2d44 100%);
    }
    .about-hero h1,
    .about-hero p {
        color: #ffffff !important;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .story-card {
        background: #ffffff;
        color: #1e1e2f;
    }
    .story-card p {
        color: #3a3a4f !important;
        line-height: 1.8;
    }
    .value-card {
        background: #ffffff;
        color: #1e1e2f;
        transition: transform 0.3s ease;
    }
    .value-card:hover {
        transform: translateY(-8px);
    }
    .value-card .display-3 {
        color: #1e1e2f;
    }
    .value-card p {
        color: #5a5a70 !important;
    }
    .cta-section {
        background: #1e1e2f;
    }
    .cta-section h2,
    .cta-section p {
        color: #ffffff !important;
    }
    /* Untuk mode mobile */
    @media (max-width: 768px) {
        .about-hero h1 {
            font-size: 2.5rem;
        }
    }
</style>

<!-- Hero Section -->
<section class="about-hero py-5">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Define Your Presence.<br>Leave Your Mark.</h1>
                <p class="lead opacity-90">YESTEG — lebih dari sekadar pakaian, ini adalah manifesto gaya hidup.</p>
            </div>
            <div class="col-lg-6">
                <div class="bg-gradient p-1 rounded-4 shadow-lg">
                    <img src="assets/images/about-hero.jpg" alt="YESTEG Studio" class="img-fluid rounded-4" onerror="this.style.display='none'">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Story Section -->
<section class="py-5 bg-light">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 story-card">
                    <div class="card-body">
                        <h2 class="fw-bold mb-4 text-center" style="color: #1e1e2f;">Our Story</h2>
                        <p class="lead mb-4" style="color: #2d2d44;">YESTEG lahir dari pertemuan antara <strong>street culture</strong> dan sentuhan <strong>kemewahan modern</strong>. Kami percaya bahwa pakaian bukan sekadar kebutuhan, tetapi representasi identitas, karakter, dan cara seseorang meninggalkan jejaknya di dunia.</p>
                        <p style="color: #3a3a4f;">Mengusung filosofi <strong>“Upgrade Your Style”</strong>, setiap desain  dirancang dengan detail presisi, menggabungkan estetika minimalis, tipografi berkarakter, dan nuansa eksklusif. Kami menghadirkan koleksi yang tidak hanya terlihat stylish, tetapi juga terasa premium dalam setiap sentuhan.</p>
                        <p style="color: #3a3a4f;">Kami berkomitmen pada kualitas—mulai dari pemilihan bahan, proses produksi, hingga finishing—untuk memastikan setiap produk mencerminkan standar tinggi yang kami junjung.  bukan tentang mengikuti tren, tetapi <strong>menciptakan statement yang abadi</strong>.</p>
                        <p class="mb-0" style="color: #3a3a4f;">Dengan identitas yang kuat dan desain yang berkelas, YESTEG hadir untuk mereka yang berani tampil beda, percaya diri, dan ingin meninggalkan kesan yang tak terlupakan.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="py-5">
    <div class="container py-4">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm text-center p-4 value-card">
                    <div class="card-body">
                        <div class="display-3 mb-3">⚡</div>
                        <h4 class="fw-bold">Street Spirit</h4>
                        <p class="text-secondary">Energi jalanan yang otentik, berani, dan penuh karakter.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm text-center p-4 value-card">
                    <div class="card-body">
                        <div class="display-3 mb-3">✨</div>
                        <h4 class="fw-bold">Modern Luxury</h4>
                        <p class="text-secondary">Sentuhan premium yang elegan tanpa kehilangan jiwa muda.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm text-center p-4 value-card">
                    <div class="card-body">
                        <div class="display-3 mb-3">🎯</div>
                        <h4 class="fw-bold">Precision Detail</h4>
                        <p class="text-secondary">Setiap jahitan, potongan, dan material diperhatikan dengan teliti.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 cta-section">
    <div class="container py-4 text-center">
        <h2 class="fw-bold mb-3">Ready to Upgrade Your Style?</h2>
        <p class="lead opacity-90 mb-4">Jelajahi koleksi terbaru kami dan temukan statement-mu.</p>
        <a href="index.php" class="btn btn-outline-light btn-lg px-5 rounded-pill">Belanja Sekarang</a>
    </div>
</section>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>