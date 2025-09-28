<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Landing Page - Rumah Tahfidz</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
  <link rel="icon" type="image/png" href="assets/img/logo/logo-yayasan.ico">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center" href="#">
      <!-- 5 images -->
      <div class="d-flex me-2">
        <img src="assets/img/logo/logo-yayasan.jpg" class="rounded-circle me-1" alt="img1" width="25" height="25">
        <img src="assets/img/logo/logo-ponpes2.png" class="rounded-circle me-1" alt="img2" width="25" height="25">
        <img src="assets/img/logo/rt_luqmanul_hakim.jpg" class="rounded-circle me-1" alt="img3" width="25" height="25">
        <img src="assets/img/logo/mt_abdurahman_musa.jpg" class="rounded-circle me-1" alt="img4" width="25" height="25">
        <img src="assets/img/logo/mt_nurul_qolbi.jpg" class="rounded-circle" alt="img5" width="25" height="25">
      </div>

      <!-- Brand Text -->
      <span class="d-none d-sm-block">Luqmanul Hakim</span>
      
    </a>

    <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="#profil">Profil</a></li>
        <li class="nav-item"><a class="nav-link" href="#program">Program</a></li>
        <li class="nav-item"><a class="nav-link" href="#galeri">Galeri</a></li>
        <li class="nav-item"><a class="nav-link" href="#jadwal_laporan">Jadwal & Laporan</a></li>
        <li class="nav-item"><a class="nav-link" href="#pendaftaran">Pendaftaran</a></li>
        <li class="nav-item"><a class="btn btn-light ms-2" href="#donasi">Donasi</a></li>
      </ul>
    </div>
  </div>
</nav>

{{ $slot }}


<footer class="footer " >
  <div class="footer-container">
    
    <!-- Kolom Kiri -->
    <div class="footer-col">
      <div class="d-flex me-2 justify-content-center">
        <img src="assets/img/logo/logo-yayasan.jpg" class="rounded-circle me-1" alt="img1" width="25" height="25">
        <img src="assets/img/logo/logo-ponpes2.png" class="rounded-circle me-1" alt="img2" width="25" height="25">
        <img src="assets/img/logo/rt_luqmanul_hakim.jpg" class="rounded-circle me-1" alt="img3" width="25" height="25">
        <img src="assets/img/logo/mt_abdurahman_musa.jpg" class="rounded-circle me-1" alt="img4" width="25" height="25">
        <img src="assets/img/logo/mt_nurul_qolbi.jpg" class="rounded-circle" alt="img5" width="25" height="25">
      </div>
      <h3>Yayasan Lukmanul Hakim</h3>
      <p>Jl. Betawi Raya Komp. Griya Kencana Indah Blok B2 No.12<br>
      Kec. Sematang, Kel. Lebong Gajah, Palembang</p>

      <h4>Hubungi Kami</h4>
      <div class="social-links mb-3">
        <a href="#"><i class="fab fa-whatsapp"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-facebook"></i></a>
        <a href="#"><i class="fab fa-youtube"></i></a>
      </div>
      <a href="https://wa.me/6282177859974?text=Assalamu’alaikum%20warahmatullahi%20wabarakatuh%20Ustadz/Ustadzah,%0A%0APerkenalkan%20saya%20%3CNAMA%3E.
" class="btn-footer text-decoration-none" target="_blank">Chat Admin 1</a>
      <a href="https://wa.me/6282177859974?text=Assalamu’alaikum%20warahmatullahi%20wabarakatuh%20Ustadz/Ustadzah,%0A%0APerkenalkan%20saya%20%3CNAMA%3E.
" class="btn-footer text-decoration-none" target="_blank">Chat Admin 2</a>
    </div>

    <!-- Kolom Tengah -->
    <div class="footer-col">
      <h3>Lihat Maps Kami</h3>
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3984.5705797334126!2d104.794835314284!3d-2.93896804048943!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e3b76e0493835b1%3A0xd6a2ed83d6db8770!2sRumah%20Tahfidz%20Lukmanul%20Hakim!5e0!3m2!1sid!2sid!4v1594621566619!5m2!1sid!2sid" width="100%" height="1000px" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
      <div class="mt-1">
        <p class="fw-bold mb-1">Dukung Progam Kami:</p>
        <p class="mb-0">Bank Syariah Indonesia (BSI)</p>
        <p class="mb-0">No. Rekening: <strong>228-888-004-8</strong></p>
        <p class="mb-0">No. Rekening: <strong>712-711-711-4</strong></p>
        <p>a.n. Yayasan Luqmanul Hakim</p>
      </div>
    </div>

    <!-- Kolom Kanan -->
    <!-- Kolom Donasi -->
<div class="footer-col text-center d-flex flex-column align-items-center" id="donasi">
  <h3 class="fw-bold text-white mb-3">Mari Dukung Kami</h3>
  <p class="text-light">Silakan scan QRIS di bawah ini:</p>

  <!-- QRIS Image -->
  <div class="qris-box mb-3">
    <img src="assets/img/qris-yayasan-luqmanul-hakim.jpg" 
         alt="QRIS Yayasan Luqmanul Hakim" 
         class="img-fluid rounded shadow" 
         style="max-width: 260px; max-height: 360px; object-fit: contain;">
  </div>

  <!-- Tombol -->
  <a href="/donasi" 
     class="btn-footer text-decoration-none px-4 py-2 mt-5 rounded-pill shadow-sm" 
     target="_blank">
     Konfirmasi Donasi
  </a>
</div>


    
    </div>
  <div class="footer-bottom">
    <p>&copy; 2025 Yayasan Lukmanul Hakim. Semua Hak Dilindungi.</p>
  </div>
</footer>




<script>
  Livewire.on('alert', (data) => {
        alert(data.message)
    })

document.addEventListener("DOMContentLoaded", function() {
  const itemsPerPage = 8;
  let currentPage = 1;
  let currentCategory = "all";

  const items = document.querySelectorAll(".gallery-item");
  const prevBtn = document.querySelector(".prev-page");
  const nextBtn = document.querySelector(".next-page");
  const filterBtns = document.querySelectorAll(".filter-btn");

  function showPage(page) {
    let visibleItems = Array.from(items).filter(item =>
      currentCategory === "all" || item.dataset.category === currentCategory
    );

    let totalPages = Math.ceil(visibleItems.length / itemsPerPage);
    if (page < 1) page = 1;
    if (page > totalPages) page = totalPages;
    currentPage = page;

    items.forEach(item => item.style.display = "none");
    let start = (page - 1) * itemsPerPage;
    let end = start + itemsPerPage;
    visibleItems.slice(start, end).forEach(item => item.style.display = "block");

    prevBtn.parentElement.classList.toggle("disabled", page === 1);
    nextBtn.parentElement.classList.toggle("disabled", page === totalPages || totalPages === 0);
  }

  filterBtns.forEach(btn => {
    btn.addEventListener("click", () => {
      filterBtns.forEach(b => b.classList.remove("active", "btn-success"));
      filterBtns.forEach(b => b.classList.add("btn-outline-success"));
      btn.classList.add("active", "btn-success");
      btn.classList.remove("btn-outline-success");

      currentCategory = btn.dataset.category;
      showPage(1);
    });
  });

  prevBtn.addEventListener("click", e => {
    e.preventDefault();
    showPage(currentPage - 1);
  });

  nextBtn.addEventListener("click", e => {
    e.preventDefault();
    showPage(currentPage + 1);
  });

  showPage(1);
});
</script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
