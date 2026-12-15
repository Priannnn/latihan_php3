<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Daily Journal</title>
    <link rel="icon" href="img/images.jpg" />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
    />
  </head>
  <body>
    <!-- nav begin -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
      <div class="container">
        <a class="navbar-brand" href="#hero">My Daily Journal</a>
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
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link" href="#hero">Home</a></li>
            <li class="nav-item">
              <a class="nav-link" href="#article">Article</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#gallery">Gallery</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#schedule">Schedule</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#profile">Profile</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="login.php" target="_blank">Login</a>
            </li>
          </ul>
          <div class="d-flex gap-2 ms-lg-3 mb-2 mb-lg-0">
            <button
              id="btnDark"
              type="button"
              class="btn btn-dark"
              title="Dark"
            >
              <i class="bi bi-moon-stars-fill"></i> Dark
            </button>
            <button
              id="btnLight"
              type="button"
              class="btn btn-danger"
              title="Light"
            >
              <i class="bi bi-brightness-high-fill"></i> Light
            </button>
          </div>
        </div>
      </div>
    </nav>
    <!-- nav end -->
    <!-- hero begin -->
    <section id="hero" class="text-center bg-primary-subtle p-5 text-sm-start">
      <div class="container">
        <div class="d-sm-flex flex-sm-row-reverse align-items-center">
          <img
            src="img/prian.jpg"
            class="img-fluid"
            width="300"
            alt="Banner Daily Journal"
          />
          <div>
            <h1 class="fw-bold display-4">Halo, saya Wahyu Pri Antiko</h1>
            <h4 class="lead display-6">
              Tempat berbagi cerita, pengalaman, dan perjalanan saya sebagai
              mahasiswa Teknik Informatika.
            </h4>
            <p class="mb-0 mt-3 fw-semibold">
              <i class="bi bi-clock me-1"></i><span id="tanggal-jam"></span>
            </p>
          </div>
        </div>
      </div>
    </section>
    <!-- hero end -->
    <!-- article begin -->
    <section id="article" class="text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Article</h1>
        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
          				<?php
        $sql = "SELECT * FROM article ORDER BY tanggal DESC";
        $hasil = $conn->query($sql); 

        while($row = $hasil->fetch_assoc()){ 
 
        ?>
          <!-- col begin -->
<!-- col begin -->
<div class="col">
  <div class="card h-100">
    <img src="img/<?= $row['gambar']?>" class="card-img-top" alt="..." />
    <div class="card-body">
      <h5 class="card-title"><?= $row['judul']?></h5>
      <p class="card-text">
        <?= $row['isi']?>
      </p>
    </div>
    <div class="card-footer">
      <small class="text-body-secondary"
        ><?= $row['tanggal']?></small
      >
    </div>
  </div>
</div> 
<!-- col end --> 
          <!-- col end -->
           <?php
}
?>
        </div>
      </div>
    </section>
    <!-- article end -->
    <!-- gallery begin -->
    <section id="gallery" class="bg-primary-subtle text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Gallery</h1>
        <div id="carouselExample" class="carousel slide">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img
                src="img/galeri1.jpeg"
                class="d-block w-100"
                alt="Galeri kegiatan 1"
              />
            </div>
            <div class="carousel-item">
              <img
                src="img/galeri2.jpeg"
                class="d-block w-100"
                alt="Galeri kegiatan 2"
              />
            </div>
            <div class="carousel-item">
              <img
                src="img/galeri3.jpeg"
                class="d-block w-100"
                alt="Galeri kegiatan 3"
              />
            </div>
            <div class="carousel-item">
              <img
                src="img/galeri4.jpeg"
                class="d-block w-100"
                alt="Galeri kegiatan 4"
              />
            </div>
            <div class="carousel-item">
              <img
                src="img/galeri5.jpeg"
                class="d-block w-100"
                alt="Galeri kegiatan 5 "
              />
            </div>
          </div>
          <button
            class="carousel-control-prev"
            type="button"
            data-bs-target="#carouselExample"
            data-bs-slide="prev"
          >
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button
            class="carousel-control-next"
            type="button"
            data-bs-target="#carouselExample"
            data-bs-slide="next"
          >
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
    </section>
    <!-- gallery end -->
    <!-- schedule begin -->
    <section id="schedule" class="p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3 text-center">
          Jadwal Kuliah &amp; Kegiatan Mahasiswa
        </h1>
        <div class="row row-cols-1 row-cols-md-4 g-4">
          <div class="col">
            <div class="card h-100 border-primary shadow-sm">
              <div
                class="card-header bg-primary text-white text-center fw-bold"
              >
                Senin
              </div>
              <div
                class="card-body d-flex flex-column justify-content-center align-items-center text-center gap-3"
              >
                <div>
                  <h6 class="fw-bold mb-1">
                    <i class="bi bi-clock me-1"></i>12.30 - 14.10
                  </h6>
                  <p class="card-text mb-0">
                    Pendidikan Kewarganegaraan<br /><i
                      class="bi bi-laptop me-1"
                    ></i
                    >Kulino
                  </p>
                </div>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 border-success shadow-sm">
              <div
                class="card-header bg-success text-white text-center fw-bold"
              >
                Selasa
              </div>
              <div
                class="card-body d-flex flex-column justify-content-center align-items-center text-center gap-3"
              >
                <div>
                  <h6 class="fw-bold mb-1">
                    <i class="bi bi-clock me-1"></i>09.30 - 12.00
                  </h6>
                  <p class="card-text mb-0">
                    Probabilitas dan Statistik<br /><i
                      class="bi bi-geo-alt me-1"
                    ></i
                    >Ruang H.3.10
                  </p>
                </div>
                <div>
                  <h6 class="fw-bold mb-1">
                    <i class="bi bi-clock me-1"></i>14.10 - 15.50
                  </h6>
                  <p class="card-text mb-0">
                    Basis Data<br /><i class="bi bi-geo-alt me-1"></i>Ruang
                    D.3.M
                  </p>
                </div>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 border-danger shadow-sm">
              <div class="card-header bg-danger text-white text-center fw-bold">
                Rabu
              </div>
              <div
                class="card-body d-flex flex-column justify-content-center align-items-center text-center gap-3"
              >
                <div>
                  <h6 class="fw-bold mb-1">
                    <i class="bi bi-clock me-1"></i>07.00 - 09.30
                  </h6>
                  <p class="card-text mb-0">
                    Logika Informatika<br /><i class="bi bi-geo-alt me-1"></i
                    >Ruang H.3.2
                  </p>
                </div>
                <div>
                  <h6 class="fw-bold mb-1">
                    <i class="bi bi-clock me-1"></i>14.10 - 15.50
                  </h6>
                  <p class="card-text mb-0">
                    Pemrograman Berbasis Web<br /><i
                      class="bi bi-geo-alt me-1"
                    ></i
                    >Ruang D.2.K
                  </p>
                </div>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 border-warning shadow-sm">
              <div
                class="card-header bg-warning text-white text-center fw-bold"
              >
                Kamis
              </div>
              <div
                class="card-body d-flex flex-column justify-content-center align-items-center text-center gap-3"
              >
                <div>
                  <h6 class="fw-bold mb-1">
                    <i class="bi bi-clock me-1"></i>07.00 - 09.30
                  </h6>
                  <p class="card-text mb-0">
                    Rekayasa Perangkat Lunak<br /><i
                      class="bi bi-geo-alt me-1"
                    ></i
                    >Ruang H.3.1
                  </p>
                </div>
                <div>
                  <h6 class="fw-bold mb-1">
                    <i class="bi bi-clock me-1"></i>12.30 - 15.00
                  </h6>
                  <p class="card-text mb-0">
                    Sistem Operasi<br /><i class="bi bi-geo-alt me-1"></i>Ruang
                    H.3.2
                  </p>
                </div>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 border-info shadow-sm">
              <div class="card-header bg-info text-white text-center fw-bold">
                Jumat
              </div>
              <div
                class="card-body d-flex flex-column justify-content-center align-items-center text-center gap-3"
              >
                <div>
                  <h6 class="fw-bold mb-1">
                    <i class="bi bi-clock me-1"></i>07.00 - 08.40
                  </h6>
                  <p class="card-text mb-0">
                    Basis Data<br /><i class="bi bi-geo-alt me-1"></i>Ruang
                    H.5.11
                  </p>
                </div>
                <div>
                  <h6 class="fw-bold mb-1">
                    <i class="bi bi-clock me-1"></i>12.30 - 14.10
                  </h6>
                  <p class="card-text mb-0">
                    Technopreneurship<br /><i class="bi bi-geo-alt me-1"></i
                    >Ruang H.4.3
                  </p>
                </div>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 border-secondary shadow-sm">
              <div
                class="card-header bg-secondary text-white text-center fw-bold"
              >
                Sabtu
              </div>
              <div
                class="card-body d-flex flex-column justify-content-center align-items-center text-center gap-3"
              >
                <p class="card-text text-body-secondary mb-0">
                  Tidak Ada Jadwal
                </p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 border-dark shadow-sm">
              <div class="card-header bg-dark text-white text-center fw-bold">
                Minggu
              </div>
              <div
                class="card-body d-flex flex-column justify-content-center align-items-center text-center gap-3"
              >
                <p class="card-text text-body-secondary mb-0">
                  Tidak Ada Jadwal
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- schedule end -->
    <!-- profile begin -->
    <section id="profile" class="bg-primary-subtle text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Profil Mahasiswa</h1>
        <div class="row align-items-center justify-content-center g-4">
          <div class="col-12 col-md-5 text-center">
            <img
              src="img/profil.jpg"
              class="rounded-circle object-fit-cover border"
              style="width: min(260px, 100%); aspect-ratio: 1 / 1"
              alt="Foto Wahyu Pri Antiko"
            />
          </div>
          <div class="col-12 col-md-7 col-lg-6">
            <div class="card text-center shadow-sm">
              <div class="card-body">
                <h4 class="card-title fw-bold mb-0">Wahyu Pri Antiko</h4>
                <p class="card-text text-body-secondary">
                  Mahasiswa Teknik Informatika
                </p>
                <table
                  class="table table-borderless table-sm w-auto mx-auto mb-0"
                >
                  <tbody>
                    <tr>
                      <th scope="row" class="text-end">NIM</th>
                      <td class="text-start">: A11.2025.16219</td>
                    </tr>
                    <tr>
                      <th scope="row" class="text-end">Program Studi</th>
                      <td class="text-start">: Teknik Informatika</td>
                    </tr>
                    <tr>
                      <th scope="row" class="text-end">Email</th>
                      <td class="text-start text-break">
                        : 111202516219@mhs.dinus.ac.id
                      </td>
                    </tr>
                    <tr>
                      <th scope="row" class="text-end">Telepon</th>
                      <td class="text-start">: 082241773918</td>
                    </tr>
                    <tr>
                      <th scope="row" class="text-end">Alamat</th>
                      <td class="text-start">
                        : Pusponjolo tengah, Semarang Barat, Semarang
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- profile end -->
    <!-- footer begin -->
    <footer class="text-center p-5">
      <div>
        <a href="https://www.instagram.com/prianrn/" class="text-reset"
          ><i class="h2 bi bi-instagram p-2"></i
        ></a>
        <a href="https://github.com/Priannnn" class="text-reset"
          ><i class="h2 bi bi-github p-2"></i
        ></a>
        <a href="https://wa.me/6282241773918" class="text-reset"
          ><i class="h2 bi bi-whatsapp p-2"></i
        ></a>
      </div>
      <div><p>&copy; 2026 Wahyu Pri Antiko</p></div>
    </footer>
    <!-- footer end -->

    <button
      id="btnScrollTop"
      type="button"
      class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-4 p-0 d-none align-items-center justify-content-center shadow"
      style="width: 48px; height: 48px"
      title="Kembali ke atas"
      aria-label="Kembali ke atas"
    >
      <i class="bi bi-arrow-up fs-4"></i>
    </button>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
    <script type="text/javascript">
      function pad(angka) {
        return String(angka).padStart(2, "0");
      }

      function tampilkanWaktu() {
        const waktu = new Date();
        const tanggal =
          pad(waktu.getDate()) +
          "/" +
          pad(waktu.getMonth() + 1) +
          "/" +
          waktu.getFullYear();
        const jam =
          pad(waktu.getHours()) +
          ":" +
          pad(waktu.getMinutes()) +
          ":" +
          pad(waktu.getSeconds());
        document.getElementById("tanggal-jam").innerText = tanggal + " " + jam;
      }

      tampilkanWaktu();
      setInterval(tampilkanWaktu, 1000);

      const btnScrollTop = document.getElementById("btnScrollTop");

      window.addEventListener("scroll", function () {
        if (window.scrollY > 200) {
          btnScrollTop.classList.remove("d-none");
          btnScrollTop.classList.add("d-flex");
        } else {
          btnScrollTop.classList.remove("d-flex");
          btnScrollTop.classList.add("d-none");
        }
      });

      btnScrollTop.addEventListener("click", function () {
        window.scrollTo({ top: 0, behavior: "smooth" });
      });

      function setTema(tema) {
        document.documentElement.setAttribute("data-bs-theme", tema);
        try {
          localStorage.setItem("tema", tema);
        } catch (e) {}
      }

      document.getElementById("btnDark").onclick = function () {
        setTema("dark");
      };

      document.getElementById("btnLight").onclick = function () {
        setTema("light");
      };

      try {
        const temaTersimpan = localStorage.getItem("tema");
        if (temaTersimpan) {
          setTema(temaTersimpan);
        }
      } catch (e) {}
    </script>
  </body>
</html>
