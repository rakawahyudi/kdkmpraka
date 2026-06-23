<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kedai Sembako KDMP</title>
<style>
  * { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI', Arial, sans-serif; }
  body { background:#fdfaf3; color:#2e2e2e; }

  /* Navbar */
  header {
    background:#1f7a3f;
    color:#fff;
    position:sticky;
    top:0;
    z-index:100;
    box-shadow:0 2px 6px rgba(0,0,0,0.15);
  }
  .navbar {
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:14px 6%;
  }
  .logo { font-size:1.5rem; font-weight:bold; }
  .logo span { color:#ffd54f; }
  nav ul {
    list-style:none;
    display:flex;
    gap:24px;
  }
  nav ul li a {
    color:#fff;
    text-decoration:none;
    font-weight:500;
    transition:0.3s;
  }
  nav ul li a:hover { color:#ffd54f; }
  .menu-toggle {
    display:none;
    font-size:1.6rem;
    cursor:pointer;
    background:none;
    border:none;
    color:#fff;
  }

  /* Hero */
  .hero {
    background:linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)), url('https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=1600&q=60');
    background-size:cover;
    background-position:center;
    color:#fff;
    text-align:center;
    padding:100px 20px;
  }
  .hero h1 { font-size:2.4rem; margin-bottom:12px; }
  .hero p { font-size:1.1rem; margin-bottom:20px; }
  .btn {
    background:#ffd54f;
    color:#1f3d2b;
    padding:12px 28px;
    border:none;
    border-radius:6px;
    font-weight:bold;
    cursor:pointer;
    text-decoration:none;
    display:inline-block;
    transition:0.3s;
  }
  .btn:hover { background:#ffb300; }

  /* Section umum */
  section { padding:60px 6%; }
  .section-title {
    text-align:center;
    font-size:1.8rem;
    margin-bottom:10px;
    color:#1f7a3f;
  }
  .section-sub {
    text-align:center;
    color:#666;
    margin-bottom:40px;
  }

  /* Kategori */
  .kategori-grid {
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(150px,1fr));
    gap:20px;
  }
  .kategori-card {
    background:#fff;
    border-radius:10px;
    padding:24px 10px;
    text-align:center;
    box-shadow:0 2px 8px rgba(0,0,0,0.08);
    cursor:pointer;
    transition:0.3s;
  }
  .kategori-card:hover { transform:translateY(-5px); box-shadow:0 6px 14px rgba(0,0,0,0.12); }
  .kategori-card .icon { font-size:2.2rem; margin-bottom:10px; }

  /* Produk */
  .produk-grid {
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(220px,1fr));
    gap:24px;
  }
  .produk-card {
    background:#fff;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 2px 8px rgba(0,0,0,0.08);
    transition:0.3s;
  }
  .produk-card:hover { transform:translateY(-4px); }
  .produk-card img { width:100%; height:160px; object-fit:cover; }
  .produk-info { padding:14px; }
  .produk-info h3 { font-size:1.05rem; margin-bottom:6px; }
  .harga { color:#1f7a3f; font-weight:bold; margin:8px 0; }
  .produk-info button {
    width:100%;
    background:#1f7a3f;
    color:#fff;
    border:none;
    padding:10px;
    border-radius:6px;
    cursor:pointer;
    transition:0.3s;
  }
  .produk-info button:hover { background:#16572c; }

  /* Tentang */
  .tentang {
    background:#eef5ec;
    display:flex;
    flex-wrap:wrap;
    align-items:center;
    gap:30px;
  }
  .tentang-text { flex:1; min-width:260px; }
  .tentang-img { flex:1; min-width:260px; }
  .tentang-img img { width:100%; border-radius:10px; }

  /* Kontak */
  .kontak-wrap {
    display:flex;
    flex-wrap:wrap;
    gap:30px;
  }
  .kontak-info { flex:1; min-width:260px; }
  .kontak-info p { margin:10px 0; }
  .kontak-form { flex:1; min-width:260px; display:flex; flex-direction:column; gap:12px; }
  .kontak-form input, .kontak-form textarea {
    padding:12px;
    border:1px solid #ccc;
    border-radius:6px;
    font-size:0.95rem;
  }

  footer {
    background:#1f3d2b;
    color:#fff;
    text-align:center;
    padding:20px;
    font-size:0.9rem;
  }

  @media (max-width:768px) {
    nav ul {
      position:absolute;
      top:64px;
      right:0;
      background:#1f7a3f;
      flex-direction:column;
      width:200px;
      padding:10px 0;
      display:none;
    }
    nav ul.show { display:flex; }
    nav ul li { padding:10px 20px; }
    .menu-toggle { display:block; }
  }
</style>
</head>
<body>

<header>
  <div class="navbar">
    <div class="logo">Kedai <span>KDMP</span></div>
    <nav>
      <ul id="navMenu">
        <li><a href="#home">Home</a></li>
        <li><a href="#kategori">Kategori</a></li>
        <li><a href="#produk">Produk</a></li>
        <li><a href="#tentang">Tentang</a></li>
        <li><a href="#kontak">Kontak</a></li>
      </ul>
    </nav>
    <button class="menu-toggle" id="menuToggle">&#9776;</button>
  </div>
</header>

<section class="hero" id="home">
  <h1>Kedai Sembako KDMP</h1>
  <p>Belanja kebutuhan sehari-hari lengkap, segar, dan harga bersahabat</p>
  <a href="#produk" class="btn">Lihat Produk</a>
</section>

<section id="kategori">
  <h2 class="section-title">Kategori Produk</h2>
  <p class="section-sub">Pilih kebutuhan Anda</p>
  <div class="kategori-grid">
    <div class="kategori-card"><div class="icon">🌾</div><h3>Beras</h3></div>
    <div class="kategori-card"><div class="icon">🛢️</div><h3>Minyak Goreng</h3></div>
    <div class="kategori-card"><div class="icon">🍬</div><h3>Gula & Bumbu</h3></div>
    <div class="kategori-card"><div class="icon">🥤</div><h3>Minuman</h3></div>
    <div class="kategori-card"><div class="icon">🧼</div><h3>Sabun & Sanitasi</h3></div>
    <div class="kategori-card"><div class="icon">🍚</div><h3>Sembako Lainnya</h3></div>
  </div>
</section>

<section id="produk" style="background:#f6f1e7;">
  <h2 class="section-title">Produk Unggulan</h2>
  <p class="section-sub">Stok selalu tersedia setiap hari</p>
  <div class="produk-grid" id="produkGrid"></div>
</section>

<section class="tentang" id="tentang">
  <div class="tentang-img">
    <img src="https://images.unsplash.com/photo-1604719312566-8912e9227c6a?auto=format&fit=crop&w=800&q=60" alt="Kedai Sembako">
  </div>
  <div class="tentang-text">
    <h2 class="section-title" style="text-align:left;">Tentang Kedai KDMP</h2>
    <p>Kedai Sembako KDMP melayani kebutuhan pokok masyarakat sekitar dengan harga terjangkau dan kualitas terjamin. Kami buka setiap hari dan selalu menjaga ketersediaan stok agar belanja Anda lebih mudah dan praktis.</p>
  </div>
</section>

<section id="kontak">
  <h2 class="section-title">Hubungi Kami</h2>
  <div class="kontak-wrap">
    <div class="kontak-info">
      <p>📍 Alamat: Jl. Contoh No. 123, Kota Anda</p>
      <p>📞 Telepon/WA: 0812-3456-7890</p>
      <p>🕒 Jam Buka: 07.00 - 21.00 WIB</p>
    </div>
    <form class="kontak-form" id="formKontak">
      <input type="text" placeholder="Nama Anda" required>
      <input type="text" placeholder="No. WhatsApp" required>
      <textarea rows="4" placeholder="Pesan / Pesanan Anda" required></textarea>
      <button type="submit" class="btn">Kirim Pesan</button>
    </form>
  </div>
</section>

<footer>
  &copy; 2026 Kedai Sembako KDMP. Semua hak dilindungi.
</footer>

<script>
  // Toggle menu mobile
  const menuToggle = document.getElementById('menuToggle');
  const navMenu = document.getElementById('navMenu');
  menuToggle.addEventListener('click', () => {
    navMenu.classList.toggle('show');
  });

  // Data produk contoh
  const produkList = [
    { nama:"Beras Premium 5kg", harga:"Rp 65.000", img:"https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&w=400&q=60" },
    { nama:"Minyak Goreng 2L", harga:"Rp 32.000", img:"https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?auto=format&fit=crop&w=400&q=60" },
    { nama:"Gula Pasir 1kg", harga:"Rp 14.000", img:"https://images.unsplash.com/photo-1610725664285-7c57e6eea0e4?auto=format&fit=crop&w=400&q=60" },
    { nama:"Telur Ayam 1kg", harga:"Rp 28.000", img:"https://images.unsplash.com/photo-1582722872445-44dc5f7e3c8f?auto=format&fit=crop&w=400&q=60" },
    { nama:"Mie Instan (dus)", harga:"Rp 95.000", img:"https://images.unsplash.com/photo-1612927601601-6638404737ce?auto=format&fit=crop&w=400&q=60" },
    { nama:"Kopi Sachet (renteng)", harga:"Rp 18.000", img:"https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=400&q=60" }
  ];

  const produkGrid = document.getElementById('produkGrid');
  produkList.forEach(p => {
    produkGrid.innerHTML += `
      <div class="produk-card">
        <img src="${p.img}" alt="${p.nama}">
        <div class="produk-info">
          <h3>${p.nama}</h3>
          <p class="harga">${p.harga}</p>
          <button onclick="pesanProduk('${p.nama}')">Pesan Sekarang</button>
        </div>
      </div>`;
  });

  function pesanProduk(nama) {
    alert("Produk \"" + nama + "\" ditambahkan ke pesanan! Silakan lanjut ke form kontak untuk konfirmasi.");
  }

  // Form kontak sederhana
  document.getElementById('formKontak').addEventListener('submit', function(e){
    e.preventDefault();
    alert("Terima kasih! Pesan Anda telah terkirim. Kami akan segera menghubungi Anda.");
    this.reset();
  });
</script>

</body>
</html>