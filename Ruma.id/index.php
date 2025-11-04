<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ruma.id - Temukan Rumah Impianmu</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <header class="navbar">
    <div class="logo">🏡 Ruma.id</div>
    <nav>
      <a href="index.php">Beranda</a>
      <a href="kategori.php">Kategori</a>
      <a href="login.php" class="btn-nav">Login</a>
    </nav>
  </header>

  <section class="hero">
    <div class="hero-content">
      <h1 id="hero-title">Temukan Rumah Impianmu</h1>
      <p id="hero-desc">Jelajahi ribuan properti dari seluruh Indonesia hanya di Ruma.id</p>
      <a href="#" id="explore-btn" class="btn">Jelajahi Properti</a>
    </div>
  </section>

<section class="highlight">
    <h2>Rekomendasi Populer</h2>
    <div class="property-list">
      <div class="property-card">
        <img style="height: 157px;" src="https://events.rumah123.com/wp-content/uploads/sites/38/2022/07/13025639/Rumah-Modern-Sederhana-1024x606.jpg" alt="">
        <div class="info">
          <h3>Rumah Modern di Jakarta</h3>
          <p>Rp 950.000.000</p>
        </div>
      </div>
      <div class="property-card">
        <img style="height: 157px;"src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR9kbZnkeHxXWOXrIZH6OfyxLDam2kt9IOyHQ&s/300x200" alt="">
        <div class="info">
          <h3>Apartemen Asri di Bandung</h3>
          <p>Rp 1.200.000.000</p>
        </div>
      </div>
      <div class="property-card">
        <img style="height: 157px;" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRvL5UUsxb9bHFXAEG0JreNYKoxuH_AgdrKbg&s" alt="">
        <div class="info">
          <h3>Rumah Modern di Depok</h3>
          <p>Rp 650.000.000</p>
        </div>
      </div>
    </div>

    <p id="property-count" class="property-count"></p>
  </section>

  <footer>
    <p>© 2025 Ruma.id | Platform Properti Terpercaya</p>
  </footer>

  <!-- Toast -->
  <div id="toast"></div>

<script>
    // DOM #1: Ubah teks otomatis di Hero Section
    const heroTitle = document.getElementById("hero-title");
    const heroDesc = document.getElementById("hero-desc");

    setTimeout(() => {
      heroTitle.innerText = "Temukan Hunian Nyaman Bersamamu 💙";
      heroDesc.innerText = "Ruma.id membantu kamu mencari rumah terbaik untuk keluarga.";
    }, 8000);

    // DOM #2: Hitung jumlah properti
    const propertyCards = document.querySelectorAll(".property-card");
    const propertyCount = document.getElementById("property-count");
    propertyCount.innerHTML = `Jumlah properti yang tersedia: <b>${propertyCards.length}</b> properti`;

    // DOM #3: Ubah warna card saat hover
    propertyCards.forEach(card => {
      card.addEventListener("mouseover", () => {
        card.style.backgroundColor = "#03fc03";
        card.style.transition = "0.3s";
      });
      card.addEventListener("mouseout", () => {
        card.style.backgroundColor = "white";
      });
    });

    // Toast/Snackbar Function
    const toast = document.getElementById("toast");
    const exploreBtn = document.getElementById("explore-btn");

    exploreBtn.addEventListener("click", (e) => {
      e.preventDefault();
      showToast("🔍 Menampilkan properti pilihan untukmu!");
    });

    function showToast(message) {
      toast.textContent = message;
      toast.className = "show";
      setTimeout(() => {
        toast.className = toast.className.replace("show", "");
      }, 3000);
    }
  </script>
</body>

</html>