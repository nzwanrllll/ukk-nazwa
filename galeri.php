<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./vendor/bs/bs.min.css">
    <title>Galeri SMKN 4 Tasikmalaya</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
       /* Efek shadow pas scroll */
        .navbar.scrolled {
            box-shadow: 0 4px 6px rgba(255, 227, 227, 0.1);
            transition: box-shadow 0.3s ease-in-out;
        }

        body { 
            font-family: Calibri, Helvetica, Arial, sans-serif; 
        }

        .gallery-container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        .gallery-title {
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .title-line {
            width: 80px;
            height: 2px;
            background-color: #555;
            margin: 10px auto 30px auto;
        }
        .gallery-item img {
            width: 100%;
            border-radius: 10px;
            transition: transform 0.3s;
            cursor: pointer;
        }
        .gallery-item img:hover {
            transform: scale(1.05);
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <img src="galeri/logo.png" width="50" >
                SMKN 4 Tasikmalaya
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="index.html">Beranda</a>
                    </li>
                    
                    <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Profil
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="sejarah.html">Sejarah</a></li>
                        <li><a class="dropdown-item" href="visi.html">Visi & Misi</a></li>
                        <li><a class="dropdown-item" href="identitas.html">Identitas Sekolah</a></li>
                        
                    </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="eskul.html">Ekstrakurikuler</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="galeri.html">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="berita.html">Berita</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- TUTUP NAV -->


    <!-- SECTION GALERY -->
    <?php
       $galeri = [
         'galeri/g.JPG',
         'galeri/g1.JPG',
         'galeri/g2.JPG',
         'galeri/g4.JPG',
         'galeri/g1.JPG',
         'galeri/g2.JPG',
         'galeri/g3.JPG',
         'galeri/g4.JPG',
         'galeri/g3.JPG'
       ];
       $i = 0;
    ?>

    <div class="container gallery-container">
        <h2 class="gallery-title">Upacara Peringatan HUT RI Ke-80</h2>
        <div class="title-line"></div>

        <div class="row g-3">
            <?php while ($i < count($galeri)) : ?>
            <div class="col-md-3 col-sm-6 gallery-item">
                <img src="<?=galeri[$i]?>" alt="Foto 1">
            </div>
           <?php $i++; ?>
           <?php endwhile;?>
        </div>
    </div>
    <div class="container gallery-container">
        <h2 class="gallery-title">Job Fair Tahun 2024</h2>
        <div class="title-line"></div>

        <div class="row g-3">
            <div class="col-md-3 col-sm-6 gallery-item">
                <img src="galeri/j1 (1).JPG" alt="Foto 1">
            </div>
            <div class="col-md-3 col-sm-6 gallery-item">
                <img src="galeri/j1 (2).JPG" alt="Foto 2">
            </div>
            <div class="col-md-3 col-sm-6 gallery-item">
                <img src="galeri/j1 (3).JPG" alt="Foto 3">
            </div>
            <div class="col-md-3 col-sm-6 gallery-item">
                <img src="galeri/j1 (4).JPG" alt="Foto 4">
            </div>
            <div class="col-md-3 col-sm-6 gallery-item">
                <img src="galeri/j1 (5).JPG" alt="Foto 5">
            </div>
            <div class="col-md-3 col-sm-6 gallery-item">
                <img src="galeri/j1 (6).JPG" alt="Foto 6">
            </div>
            <div class="col-md-3 col-sm-6 gallery-item">
                <img src="galeri/j1 (7).JPG" alt="Foto 4">
            </div>
            <div class="col-md-3 col-sm-6 gallery-item">
                <img src="galeri/j1 (8).JPG" alt="Foto 2">
            </div>
        </div>
    </div>
    <div class="container gallery-container">
        <h2 class="gallery-title">Guru SMKN 4 Tasikmalaya</h2>
        <div class="title-line"></div>

        <div class="row g-3">
            <div class="col-md-3 col-sm-6 gallery-item">
                <img src="galeri/gu1.jpg" alt="Foto 1">
            </div>
            <div class="col-md-3 col-sm-6 gallery-item">
                <img src="galeri/gu2.jpg" alt="Foto 2">
            </div>
            <div class="col-md-3 col-sm-6 gallery-item">
                <img src="galeri/gu3.jpg" alt="Foto 3">
            </div>
            <div class="col-md-3 col-sm-6 gallery-item">
                <img src="galeri/gu4.jpg" alt="Foto 4">
            </div>
            <div class="col-md-3 col-sm-6 gallery-item">
                <img src="galeri/gu5.jpg" alt="Foto 5">
            </div>
            <div class="col-md-3 col-sm-6 gallery-item">
                <img src="galeri/gu6.jpg" alt="Foto 6">
            </div>
            <div class="col-md-3 col-sm-6 gallery-item">
                <img src="galeri/gu7.JPG" alt="Foto 4">
            </div>
            <div class="col-md-3 col-sm-6 gallery-item">
                <img src="galeri/gu8.JPG" alt="Foto 2">
            </div>
        </div>
    </div>

    <!-- TUTUP SECTION GALERY -->

    <br><br>

    <!-- SECTION FOOTER -->
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">

                <div class="row">
                    <div class="col-lg-5">
                        <div class="card border-0">
                            <div class="card-body">
                                <h4>Alamat</h4>
                                <hr>
                                <div>
                                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3003.978221871498!2d108.251899073551!3d-7.329939972086924!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f59eeb6bda36f%3A0xa9e724a275da6c2d!2sSMK%20Negeri%204%20Tasikmalaya!5e1!3m2!1sid!2sid!4v1755672121936!5m2!1sid!2sid" width="450" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="card border-0">
                            <div class="card-body">
                                <h4>Kontak</h4>
                                <hr>
                                <p class="bi bi-telephone m-1">     085656956632</p>
                                <p class="bi bi-envelope"> info@smkn4-tsm.sch.id</p>

                                <br>
                                <br>
                                
                                <h4>Media Sosial</h4>
                                <hr>
                                <div class="d-flex gap-2">
                                    <i class="bi bi-facebook"></i>
                                    <i class="bi bi-instagram"></i>
                                    <i class="bi bi-tiktok"></i>
                                    <i class="bi bi-youtube"></i>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="card border-0">
                            <div class="card-body">
                                <h4>Link Lainnya</h4>
                                <hr>
                                <a class="text-black text-decoration-none" href="https://kemendikdasmen.go.id/">Kemdikbud</a><br>
                                <a class="text-black text-decoration-none" href="#">Dapodiknasmen</a><br>
                                <a class="text-black text-decoration-none" href="#">PSMK</a><br>
                                <a class="text-black text-decoration-none" href="#">Disdik Jabar</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <hr>
        <p class="text-center">© 2025 SMK Negeri 4 Tasikmalaya</p>
        <p class="text-center">All rights reserved</p>
        <hr>

        <!-- TUTUP SECTION FOOTER -->
    </div>
    
    <!-- SCRIPT UNTUK EFEK SCROLL -->
    <script>
        window.addEventListener("scroll", function() {
            let navbar = document.querySelector(".navbar");
            if (window.scrollY > 50) {
                navbar.classList.add("scrolled");
            } else {
                navbar.classList.remove("scrolled");
            }
        });
    </script>

</body>
</html>
