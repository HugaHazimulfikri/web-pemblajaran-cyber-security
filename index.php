<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Belajar Cyber Security</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"
    />
    <link rel="stylesheet" href="css/style.css" />
  </head>
  <body id="body">
    <nav
      class="navbar navbar-expand-lg navbar-dark bg-dark shadow-lg fixed-top"
      id="navbar"
    >
      <div class="container">
        <a class="navbar-brand" href="#">Belajar Cyber Security</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div
          class="collapse navbar-collapse text-right"
          id="navbarSupportedContent"
        >
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link active" href="#home">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" href="#website">Website Tips</a>
            </li>
          </ul>
          <div class="d-flex align-items-center ms-3">
            <input
              class="form-control me-2"
              type="search"
              placeholder="Search"
              style="width: 200px"
            />
            <button class="btn btn-outline-success me-3" type="submit">
              Search
            </button>
            <div class="dark-mode-toggle">
              <i class="fas fa-sun"></i>
              <div class="form-check form-switch">
                <input
                  class="form-check-input"
                  type="checkbox"
                  id="darkModeToggle"
                />
              </div>
              <i class="fas fa-moon"></i>
            </div>
          </div>
        </div>
      </div>
    </nav>

    <div class="container-fluid banner" id="home">
      <div class="container text-center">
        <h2 class="display-6">Selamat Datang Di Website Kami</h2>
        <p>Tempat Belajar Dan Sharing Tentang Cyber Security</p>
        <a href="#website">
          <button type="button" class="btn btn-danger btn-lg">
            Mulai Belajar
          </button>
        </a>
      </div>
    </div>

    <div class="container-fluid pt-5 pb-5" id="main-content">
      <div class="container text-center">
        <h2 class="display-3" id="website">Kerentanan Website Populer</h2>
        <p>
          Pelajari berbagai kerentanan keamanan siber yang sering menyerang
          website.
        </p>

        <div class="row pt-4">
          
          <div class="col-md-4 mb-4">
            <div class="card p-3 shadow-sm border-0 h-100 d-flex flex-column">
              <i class="fas fa-database fa-3x text-danger mb-3"></i>
              <h3 class="mt-3">SQL Injection</h3>
              <p class="text-muted">
                Eksploitasi celah pada interaksi database.
              </p>
              <a href="materi.php?kategori=sql-injection" class="mt-auto">
                <button type="button" class="btn btn-primary btn-sm btn-mulai">
                  Mulai Belajar
                </button>
              </a>
            </div>
          </div>

          <div class="col-md-4 mb-4">
            <div class="card p-3 shadow-sm border-0 h-100 d-flex flex-column">
              <i class="fas fa-code fa-3x text-warning mb-3"></i>
              <h3 class="mt-3">XSS (Cross-Site Scripting)</h3>
              <p class="text-muted">
                Serangan injeksi kode berbahaya ke sisi klien.
              </p>
              <a href="materi.php?kategori=xss" class="mt-auto">
                <button type="button" class="btn btn-primary btn-sm btn-mulai">
                  Mulai Belajar
                </button>
              </a>
            </div>
          </div>

          <div class="col-md-4 mb-4">
            <div class="card p-3 shadow-sm border-0 h-100 d-flex flex-column">
              <i class="fas fa-network-wired fa-3x text-primary mb-3"></i>
              <h3 class="mt-3">DDoS</h3>
              <p class="text-muted">
                Membanjiri server dengan lalu lintas palsu.
              </p>
              <a href="materi.php?kategori=ddos" class="mt-auto">
                <button type="button" class="btn btn-primary btn-sm btn-mulai">
                  Mulai Belajar
                </button>
              </a>
            </div>
          </div>

          <div class="col-md-4 mb-4">
            <div class="card p-3 shadow-sm border-0 h-100 d-flex flex-column">
              <i class="fas fa-user-shield fa-3x text-info mb-3"></i>
              <h3 class="mt-3">IDOR</h3>
              <p class="text-muted">Kerentanan kontrol akses pada aplikasi.</p>
              <a href="materi.php?kategori=idor" class="mt-auto">
                <button type="button" class="btn btn-primary btn-sm btn-mulai">
                  Mulai Belajar
                </button>
              </a>
            </div>
          </div>

          <div class="col-md-4 mb-4">
            <div class="card p-3 shadow-sm border-0 h-100 d-flex flex-column">
              <i class="fas fa-envelope fa-3x text-success mb-3"></i>
              <h3 class="mt-3">Phishing</h3>
              <p class="text-muted">Penipuan untuk mencuri data sensitif.</p>
              <a href="materi.php?kategori=phishing" class="mt-auto">
                <button type="button" class="btn btn-primary btn-sm btn-mulai">
                  Mulai Belajar
                </button>
              </a>
            </div>
          </div>

          <div class="col-md-4 mb-4">
            <div class="card p-3 shadow-sm border-0 h-100 d-flex flex-column">
              <i class="fas fa-lock fa-3x text-danger mb-3"></i>
              <h3 class="mt-3">Ransomware</h3>
              <p class="text-muted">Enkripsi data dan meminta tebusan.</p>
              <a href="materi.php?kategori=ransomware" class="mt-auto">
                <button type="button" class="btn btn-primary btn-sm btn-mulai">
                  Mulai Belajar
                </button>
              </a>
            </div>
          </div>

        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
  </body>
</html>