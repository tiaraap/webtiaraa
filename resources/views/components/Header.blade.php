<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="./vendor/bd/bs.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <title>SMKN 4 Tasikmalaya</title>
    <style>
      .text-container {
            padding-right: 20px;
      }
      .sambutan{
           background-color:#6c757d;
            padding: 20px;
      }
      .konsentrasi {
            background-color: #6c757d;
            padding: 20px;
      }

     .btn[href="/berita"] {
        display: block;
        margin: 20px auto; /* otomatis posisi tengah */
        width: fit-content; /* agar ukuran pas dengan tombol */
    }

    .btn[href="/galeri"] {
        display: block;
        margin: 20px auto; /* otomatis posisi tengah */
        width: fit-content; /* agar ukuran pas dengan tombol */
    }

      .gallery-card {
    transition: transform 0.3s, box-shadow 0.3s;
  }

  .gallery-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 16px rgba(0,0,0,0.15);
  }

  .gallery-img {
    height: 250px;
    object-fit: cover;
    cursor: pointer;
    border-top-left-radius: 0.75rem;
    border-top-right-radius: 0.75rem;
  }

  .card-title {
    font-weight: 600;
  }
    </style>
  </head>
  <body>
    <!-- SECTION NAVBAR -->
    <nav class="navbar bg-secondary navbar-expand-lg sticky-top">
      <div class=" container-fluid text-white">
        <a class="navbar-brand " href="#">
            <img src="https://upload.wikimedia.org/wikipedia/id/9/9e/Logo_SMK_Negeri_4_Tasikmalaya.png" width="45px" height="50px" alt="">
        </a>
        <h5>SMKN 4 Tasikmalaya</h5>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse text-right" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 ">
            <li class="nav-item">
              <a class="nav-link active text-white" aria-current="page" href="/"><i class="bi bi-house-door-fill"></i>Beranda</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active text-white" aria-current="page" href="/profil">Profil</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active text-white" aria-current="page" href="/berita">Berita</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active text-white" aria-current="page" href="/ekstrakulikuler">Ekstrakulikuler</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active text-white" aria-current="page" href="/galeri">Galeri</a>
            </li>
        </div>
      </div>
    </nav>
    <!-- TUTUP SECTION NAVBAR -->