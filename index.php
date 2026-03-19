<!doctype html>
<?php
// ============================================================
// index.php
// Halaman utama portofolio — versi dinamis (data dari database)
// HTML sama persis dengan tugas 1, hanya data diambil via API
// ============================================================
?>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Rafanov</title>

  <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@300;400;600&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg fixed-top" id="mainNavbar">
    <div class="container-lg">
      <a class="navbar-brand fira-code" href="#home">
        <span class="accent-green">&gt;</span>
        <!-- Nama dari database via Vue (diisi setelah fetch) -->
        {{ profile.name || 'Rafanov' }}
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <i class="bi bi-terminal"></i>
      </button>
      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav ms-auto gap-lg-2">
          <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#about">About Me</a></li>
          <li class="nav-item"><a class="nav-link" href="#certificates">Certificates</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
        </ul>
        <button id="toggleA" class="btn btn-sm ms-lg-3 mt-2 mt-lg-0 btn-theme-toggle">Ayanami Theme</button>
      </div>
    </div>
  </nav>

  <!-- Vue JS app container -->
  <div id="app">

    <!-- =============================================
         SECTION HOME (HERO)
         Data: profile.name, profile.role, profile.tagline
         Sumber: api/profile.php → tabel `profile`
    ============================================= -->
    <section id="home" class="hero-section">
      <div class="container-lg">
        <div class="card main-card">
          <div class="hero d-flex align-items-center flex-wrap gap-4 justify-content-between">

            <div class="logo flex-shrink-0">
              <!-- Foto profil — src dari database -->
              <img :src="profile.photo || 'AyanamiSeriusNjir.jpg'" alt="Profile Photo" class="logo-img">
            </div>

            <div class="who flex-grow-1">
              <!-- Data dari database via Vue interpolation -->
              <h1>{{ profile.name }} <span class="accent-green fira-code fw-semibold">/ {{ profile.role }}</span></h1>
              <p class="lead">{{ profile.tagline }}</p>
              <div class="terminal">
                <div class="prompt">   </div>
                <div class="prompt">$ whoami</div>
                <div>&gt; {{ profile.name }}</div>
                <div style="height:10px"></div>
                <div class="prompt">$ cat skills.txt</div>
                <!-- Skill line dari database — skills digabung jadi 1 string -->
                <div>&gt; {{ skillLine }}</div>
              </div>
            </div>

            <div class="d-flex flex-column gap-2 align-items-end">
              <a href="#contact" class="btn btn-sm btn-outline-accent">Contact →</a>
              <a href="#about" class="btn btn-sm btn-outline-accent">About Me →</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =============================================
         SECTION ABOUT ME
         Data: profile.about_text, skills, projects, experiences
         Sumber: api/profile.php, api/skills.php,
                 api/projects.php, api/experiences.php
    ============================================= -->
    <section id="about" class="py-5">
      <div class="container-lg">
        <div class="row g-4">

          <!-- Kolom kiri -->
          <div class="col-lg-8">

            <!-- About -->
            <div class="panel mb-3">
              <div class="section-title"><span class="pill">About</span></div>
              <!-- Data dari tabel profile → kolom about_text -->
              <p class="text-muted mt-2">{{ profile.about_text }}</p>
            </div>

            <!-- Projects — dari tabel `projects` -->
            <div class="panel mb-3">
              <div class="section-title">
                <strong>Projects</strong>
                <div class="flex-grow-1"></div>
                <small class="text-muted">selected</small>
              </div>
              <!-- v-for me-render setiap row dari tabel projects -->
              <div v-for="proj in projects" :key="proj.name" class="project">
                <strong>{{ proj.name }}</strong>
                <div><small>{{ proj.description }}</small></div>
              </div>
            </div>

            <!-- Experience & Education — dari tabel `experiences` -->
            <div class="panel">
              <div class="section-title"><strong>Experience &amp; Education</strong></div>
              <div class="text-muted" style="font-size:14px">
                <!-- v-for me-render setiap row dari tabel experiences -->
                <div v-for="(exp, idx) in experiences" :key="idx" :class="idx < experiences.length-1 ? 'mb-3' : ''">
                  <strong>{{ exp.title }}</strong> | {{ exp.period }}<br>
                  <small>{{ exp.description }}</small>
                </div>
              </div>
            </div>
          </div>

          <!-- Kolom kanan -->
          <div class="col-lg-4">

            <!-- Skills — dari tabel `skills` -->
            <div class="panel mb-3">
              <div class="section-title"><strong>Skills</strong></div>
              <!-- v-for me-render setiap row dari tabel skills -->
              <!-- Bootstrap progress bar component -->
              <div v-for="skill in skills" :key="skill.name" class="skill mb-3">
                <div class="d-flex justify-content-between mb-1">
                  <strong>{{ skill.name }}</strong>
                  <small class="text-muted">{{ skill.percentage }}%</small>
                </div>
                <div class="progress" style="height:8px;border-radius:999px;background:rgba(255,255,255,0.07)">
                  <div class="progress-bar skill-bar"
                       role="progressbar"
                       :style="{ width: skill.percentage + '%' }"
                       :aria-valuenow="skill.percentage"
                       aria-valuemin="0"
                       aria-valuemax="100">
                  </div>
                </div>
              </div>
            </div>

            <!-- Contact — dari tabel `profile` -->
            <div class="panel" id="contact">
              <div class="section-title"><strong>Contact</strong></div>
              <ul class="contact-list">
                <li>
                  <strong>Email</strong>
                  <span class="flex-grow-1"></span>
                  <!-- Data email dari database -->
                  <a :href="'mailto:' + profile.email">{{ profile.email }}</a>
                </li>
                <li>
                  <strong>GitHub</strong>
                  <span class="flex-grow-1"></span>
                  <!-- Data GitHub dari database -->
                  <a :href="profile.github_url" target="_blank" rel="noopener">
                    {{ profile.github_url ? profile.github_url.replace('https://','') : '' }}
                  </a>
                </li>
                <li>
                  <strong>LinkedIn</strong>
                  <span class="flex-grow-1"></span>
                  <!-- Data LinkedIn dari database -->
                  <a :href="profile.linkedin_url" target="_blank" rel="noopener">raihan-fariz-novanto</a>
                </li>
              </ul>
            </div>

          </div>
        </div>
      </div>
    </section>

    <!-- =============================================
         SECTION CERTIFICATES
         Data: certificates
         Sumber: api/certificates.php → tabel `certificates`
    ============================================= -->
    <section id="certificates" class="py-5">
      <div class="container-lg">
        <div class="panel">
          <div class="section-title mb-4">
            <span class="pill">Certificates</span>
            <div class="flex-grow-1"></div>
            <!-- Jumlah sertifikat otomatis dari panjang array -->
            <small class="text-muted">{{ certificates.length }} certs</small>
          </div>
          <div class="row g-3">
            <!-- v-for me-render setiap row dari tabel certificates -->
            <!-- Bootstrap card grid: 3 kolom desktop, 2 tablet, 1 mobile -->
            <div v-for="cert in certificates" :key="cert.title" class="col-sm-6 col-lg-4">
              <div class="cert-card h-100">
                <div class="cert-icon">
                  <i :class="'bi ' + cert.icon" style="font-size:24px"></i>
                </div>
                <div class="cert-body">
                  <div class="cert-title">{{ cert.title }}</div>
                  <div class="cert-issuer text-muted">{{ cert.issuer }}</div>
                  <div class="cert-year">{{ cert.year }}</div>
                </div>
                <span class="cert-badge">{{ cert.category }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer py-4">
      <div class="text-center text-muted" style="font-size:13px">
        © {{ profile.name }} (Rafanov)
      </div>
    </footer>

  </div><!-- end #app -->

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
  <script src="script.js"></script>
</body>
</html>