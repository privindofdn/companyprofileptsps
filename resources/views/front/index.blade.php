@extends('partials.front')
@section('title', 'PT Semarang Perdana Semesta')
@section('content')
    <!-- ======= Hero Section ======= -->
    <section id="hero" class="hero d-flex align-items-center">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 d-flex flex-column justify-content-center">
                    <h1 data-aos="fade-up">
                        Kami hadir untuk memenuhi kebutuhan perjalanan Anda secara profesional </h1>
                    <h2 data-aos="fade-up" data-aos-delay="400">
                        <i>Rancang perjalanan terbaik Anda bersama mitra transportasi terpercaya</i>
                    </h2>
                    <div data-aos="fade-up" data-aos-delay="600">
                        <div class="text-center text-lg-start">
                            <a href="#about"
                                class="btn-get-started scrollto d-inline-flex align-items-center justify-content-center align-self-center">
                                <span>Selengkapnya</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Gambar dengan Transisi Fade -->
                <div class="col-lg-6 hero-img position-relative" data-aos="zoom-out" data-aos-delay="200">
                    <img id="image1" src="{{ asset('asset/img/bus.png') }}"
                        class="img-fluid position-absolute end-0 top-50 w-75 translate-middle-y transition-opacity" 
                        style="opacity: 1;" 
                        alt="Bus 1">
                    <img id="image2" src="{{ asset('asset/img/logosps.png') }}"
                        class="img-fluid position-absolute end-0 top-50 w-70 translate-middle-y transition-opacity" 
                        style="opacity: 0;" 
                        alt="Bus 2">
                </div>
            </div>
        </div>
    </section>
    <!-- End Hero -->

    <style>
        .transition-opacity {
            transition: opacity 1s ease-in-out;
        }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const img1 = document.getElementById("image1");
            const img2 = document.getElementById("image2");
            let showFirst = true;

            setInterval(() => {
                if (showFirst) {
                    img1.style.opacity = "0";
                    img2.style.opacity = "1";
                } else {
                    img1.style.opacity = "1";
                    img2.style.opacity = "0";
                }
                showFirst = !showFirst;
            }, 4000); // Ganti setiap 4 detik
        });
    </script>

    <main id="main">
    <!-- ======= About Section ======= -->
    <section id="about" class="about py-5" style="background-color: #f9f9f9;">
    <div class="container" data-aos="fade-up">
        <div class="row justify-content-center mb-5" data-aos="fade-up" data-aos-delay="200">
            <div class="col-lg-10">
                <div class="content text-center">
                    <h2 class="fw-bold text-primary">Tentang Kami</h2>
                    <p class="mt-4 text-justify">
                        <strong>PT Semarang Pesona Semesta</strong> didirikan pada tahun <strong>2015</strong> dan merupakan perusahaan yang bergerak di bidang jasa transportasi darat dan layanan perjalanan wisata. Kami berkomitmen untuk memberikan pengalaman perjalanan yang aman, nyaman, dan tepat waktu.
                    </p>
                    <p class="text-justify">
                        Kami melayani kebutuhan transportasi antarkota, antarprovinsi, serta perjalanan wisata baik untuk kelompok maupun pribadi. Didukung oleh armada bus dan kendaraan travel yang selalu dirawat dengan baik serta tim profesional yang berpengalaman, kami terus berupaya memberikan pelayanan terbaik kepada seluruh pelanggan.
                    </p>
                    <p class="text-justify">
                        Kepercayaan dan kepuasan pelanggan adalah prioritas utama kami. Dengan semangat inovasi dan pelayanan prima, PT Semarang Pesona Semesta terus berkembang menjadi mitra perjalanan terpercaya bagi masyarakat Indonesia — untuk keperluan bisnis, wisata, pendidikan, maupun acara keluarga.
                    </p>

                    <!-- Sosial Media -->
                    <div class="mt-4">
                        <a href="https://www.tiktok.com/@spstourtravel?is_from_webapp=1&sender_device=pc" target="_blank" class="me-3 text-dark">
                            <i class="fab fa-tiktok fa-2x"></i>
                        </a>
                        <a href="https://www.instagram.com/pt.semarang.pesona.semesta/" target="_blank" class="me-3 text-dark">
                            <i class="fab fa-instagram fa-2x"></i>
                        </a>
                        <a href="https://youtube.com/@spsgroup-ptsemarangpesonas240?si=u9NDvDavxcyXYk_q" target="_blank" class="text-dark">
                            <i class="fab fa-youtube fa-2x"></i>
                        </a>
                    </div>
                    <!-- End Sosial Media -->
                </div>
            </div>
        </div>

        <!-- Visi & Misi -->
        <div class="row gx-5">
            <div class="col-md-6 mb-4">
                <div class="p-4 bg-white rounded shadow-sm h-100">
                    <h4 class="text-primary fw-bold">Visi</h4>
                    <p class="mt-2 mb-0">
                        Menjadi perusahaan transportasi dan pariwisata terkemuka yang terpercaya, inovatif, dan berorientasi pada kepuasan pelanggan di Indonesia.
                    </p>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="p-4 bg-white rounded shadow-sm h-100">
                    <h4 class="text-primary fw-bold">Misi</h4>
                    <ul class="mt-2 mb-0 ps-3">
                        <li>Menyediakan layanan transportasi yang aman, nyaman, dan tepat waktu.</li>
                        <li>Meningkatkan kualitas armada dan pelayanan secara berkelanjutan.</li>
                        <li>Menjaga profesionalisme dan integritas tim kerja.</li>
                        <li>Menggunakan teknologi dan inovasi untuk meningkatkan efisiensi.</li>
                        <li>Menjadi mitra perjalanan terpercaya untuk semua kalangan.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>



        <!-- ======= Features Section ======= -->
        <section id="features" class="features">
            <div class="container" data-aos="fade-up">
                <header class="section-header">

                    <p>Keunggulan Layanan Kami</p>
                </header>



                <div class="section-header">
                    <div class="row align-self-center gy-4">
                        <div class="col-md-6" data-aos="zoom-out" data-aos-delay="200">
                            <div class="feature-box d-flex align-items-center">
                                <i class="bi bi-check"></i>
                                <h3>Profesionalisme Tinggi</h3>
                            </div>
                        </div>

                        <div class="col-md-6" data-aos="zoom-out" data-aos-delay="300">
                            <div class="feature-box d-flex align-items-center">
                                <i class="bi bi-check"></i>
                                <h3>Komitmen pada Kedisiplinan</h3>
                            </div>
                        </div>

                        <div class="col-md-6" data-aos="zoom-out" data-aos-delay="400">
                            <div class="feature-box d-flex align-items-center">
                                <i class="bi bi-check"></i>
                                <h3>Inovasi Berkelanjutan</h3>
                            </div>
                        </div>

                        <div class="col-md-6" data-aos="zoom-out" data-aos-delay="500">
                            <div class="feature-box d-flex align-items-center">
                                <i class="bi bi-check"></i>
                                <h3>Pelayanan Pelanggan Terbaik</h3>
                            </div>
                        </div>

                        <div class="col-md-6" data-aos="zoom-out" data-aos-delay="600">
                            <div class="feature-box d-flex align-items-center">
                                <i class="bi bi-check"></i>
                                <h3>Kemitraan yang Berkelanjutan</h3>
                            </div>
                        </div>

                        <div class="col-md-6" data-aos="zoom-out" data-aos-delay="600">
                            <div class="feature-box d-flex align-items-center">
                                <i class="bi bi-check"></i>
                                <h3>Kualitas dan Ketepatan</h3>
                            </div>
                        </div>

                        <div class="col-md-6" data-aos="zoom-out" data-aos-delay="600">
                            <div class="feature-box d-flex align-items-center">
                                <i class="bi bi-check"></i>
                                <h3>Transparansi dan Komunikasi</h3>
                            </div>
                        </div>

                        <div class="col-md-6" data-aos="zoom-out" data-aos-delay="700">
                            <div class="feature-box d-flex align-items-center">
                                <i class="bi bi-check"></i>
                                <h3>Fleksibilitas dan Adaptabilitas</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- / row -->



            </div>
        </section>
        <!-- End Features Section -->

        <!-- ======= Services Section ======= -->
        <section id="services" class="services">
            <div class="container" data-aos="fade-up">
                <header class="section-header">
                    <p>Layanan Kami</p>
                </header>

                <div class="row gy-4">
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="service-box blue">
                            <i class="ri-discuss-line icon"></i>
                            <h3>Layanan Bus Pariwisata</h3>
                            <p>
                                Kami menyediakan armada bus besar dan medium yang siap mengantar perjalanan wisata Anda 
                                ke berbagai destinasi. Cocok untuk keperluan study tour, ziarah, gathering perusahaan, 
                                outing sekolah, dan kegiatan rombongan lainnya. Fasilitas bus meliputi AC, reclining seat, 
                                multimedia, toilet, dan tenaga sopir berpengalaman yang menjamin perjalanan Anda tetap 
                                nyaman dan aman.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="service-box orange">
                            <i class="ri-discuss-line icon"></i>
                            <h3>Layanan Travel Antar Kota</h3>
                            <p>
                                Kami melayani perjalanan travel reguler antar kota dengan jadwal keberangkatan setiap hari. 
                                Penumpang dapat menikmati perjalanan yang efisien dan nyaman dengan kendaraan yang bersih dan 
                                sopir yang ramah. Layanan ini sangat cocok untuk kebutuhan perjalanan pribadi, keluarga, maupun 
                                dinas kantor.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                        <div class="service-box green">
                            <i class="ri-discuss-line icon"></i>
                            <h3>Layanan Sewa Kendaraan (Charter)</h3>
                            <p>
                                Layanan charter kendaraan kami memberikan fleksibilitas bagi pelanggan yang ingin menyewa 
                                mobil atau bus sesuai kebutuhan, baik untuk harian, mingguan, maupun bulanan. Tersedia 
                                berbagai pilihan kendaraan, mulai dari mobil pribadi, elf, hiace, hingga bus besar. Kami 
                                siap melayani perjalanan dalam kota maupun luar kota, untuk individu, rombongan, atau 
                                instansi.
                            </p>

                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="700">
                        <div class="service-box zaitun">
                            <i class="ri-discuss-line icon"></i>
                            <h3>Layanan Pengiriman Paket & Logistik</h3>
                            <p>
                                Kami juga menyediakan layanan pengiriman barang dan logistik ke berbagai wilayah dengan 
                                sistem yang aman dan terpercaya. Layanan ini cocok bagi pelaku usaha, UMKM, maupun 
                                individu yang membutuhkan pengiriman paket atau dokumen penting dengan cepat dan efisien.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
                        <div class="service-box red">
                            <i class="ri-discuss-line icon"></i>
                            <h3>Layanan Wisata & Tour Planner</h3>
                            <p>
                                Bagi Anda yang ingin merencanakan liburan atau perjalanan wisata tanpa repot, kami 
                                menyediakan layanan perencanaan tour secara lengkap. Mulai dari penyediaan kendaraan, 
                                akomodasi, tiket wisata, hingga tour guide profesional yang akan memandu perjalanan Anda 
                                agar lebih berkesan.
                            </p>

                        </div>
                    </div>




                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
                        <div class="service-box purple">
                            <i class="ri-discuss-line icon"></i>
                            <h3>Transportasi Sekolah & Institusi</h3>
                            <p>
                                Melayani kebutuhan antar-jemput siswa sekolah, mahasiswa, atau karyawan institusi dengan 
                                armada yang aman dan terjadwal. Kami memahami pentingnya ketepatan waktu dan keselamatan 
                                dalam transportasi pendidikan. Oleh karena itu, kami menyiapkan rute, jadwal, dan 
                                pengemudi yang terlatih khusus untuk mengantar peserta didik atau pegawai instansi 
                                dengan layanan terbaik, mendukung kegiatan belajar dan bekerja secara efisien.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="700">
                        <div class="service-box kenari">
                            <i class="ri-discuss-line icon"></i>
                            <h3> Layanan City Tour</h3>
                            <p>
                                Nikmati kemudahan menjelajah kota bersama layanan City Tour kami. Dirancang khusus untuk 
                                wisatawan lokal maupun luar kota yang ingin mengeksplorasi destinasi menarik di wilayah 
                                tertentu, layanan ini fleksibel dalam pilihan rute dan durasi. Didampingi oleh pemandu 
                                lokal berpengalaman, City Tour kami akan membawa Anda ke tempat-tempat ikonik, pusat 
                                oleh-oleh, wisata kuliner, dan berbagai spot wisata budaya maupun alam.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="700">
                        <div class="service-box cotu">
                            <i class="ri-discuss-line icon"></i>
                            <h3>Manajemen Perjalanan Dinas & Event</h3>
                            <p>
                                Kami juga melayani kebutuhan perjalanan dinas dan pelaksanaan event institusi seperti 
                                workshop, study banding, gathering kantor, pelatihan, dan seminar. Layanan ini mencakup 
                                pengaturan transportasi, jadwal, rute perjalanan, hingga akomodasi dan konsumsi. Tim kami 
                                siap membantu menyusun perjalanan secara detail dan profesional, memastikan semua agenda 
                                berjalan lancar dan sesuai dengan perencanaan instansi Anda.
                            </p>
                        </div>
                    </div>


                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="700">
                        <div class="service-box pink">
                            <i class="ri-discuss-line icon"></i>
                            <h3>Layanan Kebersihan & Perawatan Armada</h3>
                            <p>
                                Untuk mendukung kelancaran operasional armada, kami memiliki divisi internal yang fokus 
                                pada perawatan dan kebersihan kendaraan. Selain digunakan untuk perawatan armada internal, 
                                layanan ini juga kami buka untuk mitra tertentu yang ingin menjaga kendaraannya tetap bersih 
                                dan dalam kondisi optimal. Semua proses dilakukan dengan standar kebersihan dan keamanan 
                                tinggi.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- End Services Section -->



        <!-- ======= F.A.Q Section ======= -->
        <section id="faq" class="faq">
            <div class="container" data-aos="fade-up">
                <header class="section-header">

                    <p>Pertanyaan yang Sering Diajukan</p>
                </header>

                <div class="row">
                    <div class="col-lg-6">
                        <!-- F.A.Q List 1-->
                        <div class="accordion accordion-flush" id="faqlist1">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#faq-content-1">
                                        Apa saja layanan utama yang disediakan oleh PT. Semarang Pesona Semesta?
                                    </button>
                                </h2>
                                <div id="faq-content-1" class="accordion-collapse collapse" data-bs-parent="#faqlist1">
                                    <div class="accordion-body">
                                        Kami menyediakan layanan transportasi darat seperti sewa bus pariwisata, layanan 
                                        travel reguler dan charter, serta antar-jemput bandara dan perjalanan dinas perusahaan.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#faq-content-2">
                                        Bagaimana cara melakukan pemesanan layanan bus atau travel?
                                    </button>
                                </h2>
                                <div id="faq-content-2" class="accordion-collapse collapse" data-bs-parent="#faqlist1">
                                    <div class="accordion-body">
                                        Pemesanan dapat dilakukan melalui website kami, menghubungi customer service, atau langsung 
                                        datang ke kantor kami. Anda juga bisa mengisi formulir pemesanan online.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#faq-content-3">
                                        Apakah saya bisa menyewa bus untuk perjalanan luar kota atau antar provinsi?
                                    </button>
                                </h2>
                                <div id="faq-content-3" class="accordion-collapse collapse" data-bs-parent="#faqlist1">
                                    <div class="accordion-body">
                                        Tentu saja. Kami melayani perjalanan dalam dan luar kota, termasuk antar provinsi 
                                        dengan armada bus besar, medium, dan travel.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <!-- F.A.Q List 2-->
                        <div class="accordion accordion-flush" id="faqlist2">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#faq2-content-1">
                                        Apakah layanan tersedia untuk perusahaan, sekolah, atau instansi pemerintah?
                                    </button>
                                </h2>
                                <div id="faq2-content-1" class="accordion-collapse collapse" data-bs-parent="#faqlist2">
                                    <div class="accordion-body">
                                        Ya, kami melayani kebutuhan transportasi untuk berbagai institusi seperti perusahaan, 
                                        sekolah, universitas, hingga instansi pemerintah.

                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#faq2-content-2">
                                        Bagaimana dengan standar keamanan dan kenyamanan kendaraan?
                                    </button>
                                </h2>
                                <div id="faq2-content-2" class="accordion-collapse collapse" data-bs-parent="#faqlist2">
                                    <div class="accordion-body">
                                        Armada kami selalu diperiksa secara berkala. Setiap kendaraan dilengkapi dengan AC, 
                                        reclining seat, sabuk pengaman, dan kami menyediakan pengemudi berpengalaman.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#faq2-content-3">
                                        Apakah ada layanan perjalanan wisata atau paket tour?
                                    </button>
                                </h2>
                                <div id="faq2-content-3" class="accordion-collapse collapse" data-bs-parent="#faqlist2">
                                    <div class="accordion-body">
                                        Ya, kami juga menyediakan layanan paket wisata domestik yang mencakup transportasi, 
                                        akomodasi, dan itinerary yang disesuaikan dengan kebutuhan pelanggan.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End F.A.Q Section -->

        <!-- ======= Portfolio Section ======= -->
        <section id="portfolio" class="portfolio">
            <div class="container" data-aos="fade-up">

                <header class="section-header">
                    <p>Portofolio kami</p>
                </header>

        <!-- Video utama -->
        <div class="mb-4">
            <div class="ratio ratio-16x9">
                <iframe src="https://www.youtube.com/embed/lO2JvgATyqY?si=tlQM0znSfDbshdWj" 
                        title="Video utama" frameborder="0" allowfullscreen></iframe>
            </div>
        </div>

        <!-- 3 video kecil -->
        <div class="row g-3">
            <div class="col-md-4">
                <div class="ratio ratio-16x9">
                    <iframe src="https://www.youtube.com/embed/VIDEO_ID_1"
                            title="Video 1" frameborder="0" allowfullscreen></iframe>
                </div>
            </div>
            <div class="col-md-4">
                <div class="ratio ratio-16x9">
                    <iframe src="https://www.youtube.com/embed/VIDEO_ID_2"
                            title="Video 2" frameborder="0" allowfullscreen></iframe>
                </div>
            </div>
            <div class="col-md-4">
                <div class="ratio ratio-16x9">
                    <iframe src="https://www.youtube.com/embed/VIDEO_ID_3"
                            title="Video 3" frameborder="0" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</section> 
        <section id="portfolio" class="portfolio">
            <div class="container" data-aos="fade-up">

                <header class="section-header">
                    <p>Feed Media Sosial</p>
                </header>

                <!-- Grid Flex Responsive -->
                <div class="portfolio" style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center;">

                    <!-- Portofolio Gambar 1 -->
                    <div class="portfolio-item" style="flex: 1 1 350px; max-width: 350px;">
                        <blockquote class="tiktok-embed"
                            cite="https://www.tiktok.com/@spstourtravel/video/7116410438723702042"
                            data-video-id="7116410438723702042"
                            style="width: 100%; background: #fff;" >
                            <section> </section>
                        </blockquote>
                        <p>Demo Aplikasi (Tiktok)</p>
                        <a href="https://www.tiktok.com/@spstourtravel/video/7116410438723702042" class="btn btn-dark w-100" target="_blank">Tonton di Tiktok</a>
                    </div>

                    <!-- Portofolio Gambar 2 -->
                    <div class="portfolio-item" style="flex: 1 1 350px; max-width: 350px;">
                        <blockquote class="tiktok-embed"
                            cite="https://www.tiktok.com/@spstourtravel/video/7116410438723702042"
                            data-video-id="7116410438723702042"
                            style="width: 100%; background: #fff;" >
                            <section> </section>
                        </blockquote>
                        <p>Demo Aplikasi (Tiktok)</p>
                        <a href="https://www.tiktok.com/@spstourtravel/video/7116410438723702042" class="btn btn-dark w-100" target="_blank">Tonton di Tiktok</a>
                    </div>

                    <!-- Portofolio Gambar 3 -->
                    <div class="portfolio-item" style="flex: 1 1 350px; max-width: 350px;">
                        <blockquote class="tiktok-embed"
                            cite="https://www.tiktok.com/@spstourtravel/video/7116410438723702042"
                            data-video-id="7116410438723702042"
                            style="width: 100%; background: #fff;" >
                            <section> </section>
                        </blockquote>
                        <p>Demo Aplikasi (Tiktok)</p>
                        <a href="https://www.tiktok.com/@spstourtravel/video/7116410438723702042" class="btn btn-dark w-100" target="_blank">Tonton di Tiktok</a>
                    </div> 

                    <!-- Portofolio Gambar 4 -->
                    <div class="portfolio-item" style="flex: 1 1 350px; max-width: 350px;">
                        <blockquote class="instagram-media" 
                            data-instgrm-permalink="https://www.instagram.com/reel/C6_hkm8v6lK/?utm_source=ig_embed&amp;utm_campaign=loading" 
                            data-instgrm-version="14" 
                            style="width: 100%; background: #fff;" >
                        </blockquote>
                        <p>Demo Aplikasi (Reels)</p>
                        <a href="https://www.instagram.com/reel/C6_hkm8v6lK/?utm_source=ig_embed&amp;utm_campaign=loading" class="btn btn-dark w-100" target="_blank">Tonton di Instagram</a>
                    </div>

                    <!-- Instagram Reels 1 -->
                    <div class="portfolio-item" style="flex: 1 1 350px; max-width: 350px;">
                        <blockquote class="instagram-media" 
                            data-instgrm-permalink="https://www.instagram.com/reel/DKdmAloT43E/?utm_source=ig_embed&amp;utm_campaign=loading" 
                            data-instgrm-version="14" 
                            style="width: 100%; background: #fff;" >
                        </blockquote>
                        <p>Demo Aplikasi (Reels)</p>
                        <a href="https://www.instagram.com/reel/DKdmAloT43E/?utm_source=ig_embed&amp;utm_campaign=loading" class="btn btn-dark w-100" target="_blank">Tonton di Instagram</a>
                    </div>
                        
                    <!-- Instagram Reels 2 -->
                    <div class="portfolio-item" style="flex: 1 1 350px; max-width: 350px;">
                        <blockquote class="instagram-media"
                            data-instgrm-permalink="https://www.instagram.com/reel/DGkRzIkzYJo/?utm_source=ig_embed&amp;utm_campaign=loading"
                            data-instgrm-version="14"
                            style="width:100%; margin:auto;">
                        </blockquote>
                        <p>Demo Sistem Booking (Reels)</p>
                        <a href="https://www.instagram.com/reel/DGkRzIkzYJo/?utm_source=ig_embed&amp;utm_campaign=loading" target="_blank">Tonton di Instagram</a>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Portfolio Section -->
        <script async src="//www.instagram.com/embed.js"></script>
        <script async src="https://www.tiktok.com/embed.js"></script>
            
        <!-- ======= Team Section ======= -->
        <section id="team" class="team">
            <div class="container" data-aos="fade-up">
                <header class="section-header">
                    <p>Tim Kami</p>
                </header>

                <div class="row gy-4">
                    <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="300">
                        <div class="member">
                            <a href="https://github.com/27rikos" target="_blank">
                                <div class="member-img">
                                    <img src="{{ asset('asset/img/team/team.png') }}" class="img-fluid" alt="Hasrat B. Lafau" />
                                </div>
                            </a>
                            <div class="social">
                                <hr>
                                <p><b>Lulusan Teknik Informatika Ilmu Komputer Universitas Semarang.</b></p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="300">
                        <div class="member">
                            <a href="http://andrezai.my.id/" target="_blank">
                                <div class="member-img">
                                    <img src="{{ asset('asset/img/team/team2.jpg') }}" class="img-fluid" alt="Hasrat B. Lafau" />
                                </div>
                            </a>
                            <div class="social">
                                <hr>
                                <p><b>PT Semarang Pesona Semesta.</b></p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="300">
                        <div class="member">
                            <a href="https://hasratlafau.my.id/" target="_blank">
                                <div class="member-img">
                                    <img src="{{ asset('asset/img/team/team.png') }}" class="img-fluid" alt="Hasrat B. Lafau" />
                                </div>
                            </a>
                            <div class="social">
                                <hr>
                                <p><b>Mahasiswa Magang.</b></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Team Section -->

        <!-- ======= Contact Section ======= -->
        <section id="contact" class="contact">
            <div class="container" data-aos="fade-up">
                <header class="section-header">
                    <p>Kontak</p>
                </header>
                <div class="row gy-4">
                    <div class="col-lg-6">
                        <div class="row gy-4">
                            <div class="col-md-6">
                                <div class="info-box">
                                    <i class="bi bi-geo-alt"></i>
                                    <h3>Alamat</h3>
                                    <p>Jl. Jedung Raya No.13, Gunungpati, Kec. Gn. Pati, Kota Semarang, Jawa Tengah 50224</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-box">
                                    <i class="bi bi-telephone"></i>
                                    <h3>Telepon/Fax</h3>
                                    <p>(024) 76675306<br />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-box">
                                    <i class="bi bi-envelope"></i>
                                    <h3>Email</h3>
                                    <p>semarangpesonasemesta@gmail.com</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-box">
                                    <i class="bi bi-clock"></i>
                                    <h3>Jam Buka</h3>
                                    <p>Senin - Sabtu<br />08.00 - 16.00 WIB</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="map-box">
                            <iframe 
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3959.450493717159!2d110.35866717356794!3d-7.07365336932943!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e70f4c9af1d9d99%3A0xe19561666e0979cc!2sPT.%20Semarang%20Pesona%20Semesta%20Tour%20%26%20Travel!5e0!3m2!1sid!2sid!4v1750279643014!5m2!1sid!2sid" 
                                width="100%" 
                                height="450" 
                                style="border:0;" 
                                allowfullscreen="" 
                                loading="lazy" 
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>

                            {{-- <form action="forms/contact.php" method="post" class="php-email-form mt-4">
                                <div class="row gy-4">
                                    <div class="col-md-6">
                                        <input type="text" name="nama" class="form-control" placeholder="Nama" required />
                                    </div>
                                    <div class="col-md-6">
                                        <input type="email" class="form-control" name="email" placeholder="Email" required />
                                    </div>
                                    <div class="col-md-12">
                                        <input type="text" class="form-control" name="subjek" placeholder="Subjek" required />
                                    </div>
                                    <div class="col-md-12">
                                        <textarea class="form-control" name="Pesan" rows="6" placeholder="Pesan" required></textarea>
                                    </div>
                                    <div class="col-md-12 text-center">
                                        <div class="loading">Memuat...</div>
                                        <div class="error-message"></div>
                                        <div class="sent-message">Pesan Anda telah dikirim. Terima kasih!</div>
                                        <button type="submit">Mengirim pesan</button>
                                    </div>
                                </div>
                            </form> --}}
                        </div>
                        
                    </div>
                </div>
            </div>
        </section>
        
        <!-- End Contact Section -->
    </main>
    <!-- End #main -->
@endsection
