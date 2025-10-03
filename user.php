<?php
include "config.php";

// Ambil kategori dari GET
$filter_kategori = isset($_GET['kategori']) ? $_GET['kategori'] : 'all';

$kategori_result = mysqli_query($conn, "SELECT DISTINCT kategori FROM katalog");

// Pagination
$limit = 8;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Query filter + pagination
if ($filter_kategori === 'all') {
    $result = mysqli_query($conn, "SELECT * FROM katalog ORDER BY id DESC LIMIT $start, $limit");
    $total_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM katalog");
} else {
    $result = mysqli_query($conn, "SELECT * FROM katalog WHERE kategori='$filter_kategori' ORDER BY id DESC LIMIT $start, $limit");
    $total_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM katalog WHERE kategori='$filter_kategori'");
}

$total_row = mysqli_fetch_assoc($total_result);
$total = $total_row['total'];
$total_pages = ceil($total / $limit);

?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BMW Tunas</title>
  <link rel="stylesheet" href="style.css" />
  <style>
    /* Catalog Grid */
    .catalog {
      display: grid;
      grid-template-columns: repeat(4, 1fr); /* 4 produk per baris */
      gap: 20px;
      margin-top: 20px;
    }
    .catalog .card {
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      padding: 15px;
      text-align: center;
      transition: transform .2s ease;
    }
    .catalog .card:hover {
      transform: translateY(-5px);
    }
    .catalog img {
      max-width: 100%;
      height: 180px;
      object-fit: contain;
      border-radius: 6px;
      margin-bottom: 10px;
    }
    /* Pagination */
    .pagination {
      text-align: center;
      margin: 30px 0;
    }
    .pagination a {
      display: inline-block;
      margin: 0 5px;
      padding: 8px 14px;
      border-radius: 6px;
      background: #eee;
      color: #333;
      text-decoration: none;
      font-size: 14px;
      transition: 0.3s;
    }
    .pagination a:hover {
      background: #1c69d4;
      color: #fff;
    }
    .pagination a.active {
      background: #1c69d4;
      color: #fff;
      font-weight: bold;
    }
    .menu-toggle {
  display: none;
  cursor: pointer;
  font-size: 24px;
  color: white;
}

nav ul {
  display: flex;
  list-style: none;
  gap: 20px;
}

@media (max-width: 768px) {
  nav ul {
    display: none;
    flex-direction: column;
    gap: 20px;
    align-items: center;
    text-align: center;
    background: rgba(0, 0, 0, 0.4); /* background blur partial */
    backdrop-filter: blur(8px); /* efek blur */
    position: absolute;
    top: 70px; /* di bawah header */
    right: 0;
    width: 250px; /* ukuran menu */
    padding: 20px;
    border-radius: 0 0 0 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    transition: transform 0.3s ease;
    transform: translateX(100%);
  }

  nav ul.active {
    display: flex;
    transform: translateX(0); /* munculkan menu */
  }

  nav ul li {
    width: 100%;
  }

  nav ul li a {
    display: block;
    width: 100%;
    padding: 12px 0;
    font-size: 1.1rem;
    color: #fff;
    text-decoration: none;
  }

  nav ul li a:hover {
    background: rgba(255, 255, 255, 0.1);
  }

  .menu-toggle {
    display: block;
    cursor: pointer;
    z-index: 1100;
    font-size: 24px;
    color: #fff;
  }
}
  .filter-buttons { text-align:center; margin:20px 0; }
  .filter-buttons button { margin:5px; padding:8px 16px; border:none; border-radius:6px; background:#eee; cursor:pointer; }
  .filter-buttons button.active, .filter-buttons button:hover { background:#1c69d4; color:#fff; }




    /* Responsive */
    @media (max-width: 1024px) {
      .catalog { grid-template-columns: repeat(3, 1fr); }
    }
    @media (max-width: 768px) {
      .catalog { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 480px) {
      .catalog { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

  <!-- ================= Header ================= -->
  <header>
    <div class="container">
      <div class="logo">
        <img src="img/logo.png" alt="BMW Logo" />
        <h1>BMW Tunas</h1>
      </div>
      <nav>
        <div class="menu-toggle">☰</div>
        <ul>
          <li><a href="#beranda">Beranda</a></li>
          <li><a href="#tentang">Tentang</a></li>
          <li><a href="#katalog">Katalog</a></li>
          <li><a href="#galeri">Galeri</a></li>
          <li><a href="#kontak">Hubungi Kami</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <!-- ================ Hero Section ================ -->
  <section id="beranda" class="hero">
    <div class="container">
      <h2>Perawatan & Servis BMW Terbaik</h2>
      <p>Kami spesialis dalam perawatan dan perbaikan semua seri BMW.</p>
    </div>
  </section>

  <!-- ================ Tentang Kami ================ -->
  <section id="tentang" class="about">
    <div class="container about-content">
      <div class="about-text">
        <h2>Tentang Kami</h2>
        <p>
          Dengan pengalaman lebih dari 10 tahun, <strong>Bengkel BMW Spesialis</strong> telah menjadi mitra terpercaya bagi para pemilik mobil BMW. 
          Kami berkomitmen memberikan layanan perawatan dan perbaikan dengan standar tertinggi, menggunakan peralatan modern dan teknisi bersertifikat.
        </p>
      </div>
      <div class="about-image">
        <img src="img/bengkel.jpg" alt="Bengkel BMW" />
      </div>
    </div>
  </section>

  <!-- ================ Katalog Merchandise ================ -->
  <section id="katalog" class="services">
    <div class="container">
      <h2>Katalog Merchandise</h2>
      <!-- Filter Tombol -->
      <div class="filter-buttons">
         <button onclick="window.location.href='?kategori=all'" class="<?= ($filter_kategori==='all'?'active':''); ?>">Semua</button>
      <?php while ($kat = mysqli_fetch_assoc($kategori_result)) { ?>
        <button onclick="window.location.href='?kategori=<?= $kat['kategori']; ?>'" 
                class="<?= ($filter_kategori===$kat['kategori']?'active':''); ?>">
          <?= $kat['kategori']; ?>
        </button>
      <?php } ?>
      </div>

      <!-- Produk Katalog -->
      <div class="catalog">
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
          <div class="card <?php echo $row['kategori']; ?>">
            <img src="<?php echo $row['foto']; ?>" alt="<?php echo $row['nama']; ?>">
            <h3><?php echo $row['nama']; ?></h3>   
            <p>Warna : <?php echo $row['warna']; ?></p>
            <p>Size : <?php echo $row['size']; ?></p>
            <p><b>Rp <?php echo number_format($row['harga'],0,",","."); ?></b></p>
            <p>Kode Part : <?php echo $row['code_part']?> </p>
          </div>
        <?php } ?>
      </div>

      <!-- Pagination -->
       <div class="pagination">
      <?php if ($page > 1): ?>
        <a href="?kategori=<?= $filter_kategori; ?>&page=<?= $page-1; ?>">&laquo; Prev</a>
      <?php endif; ?>

      <?php for ($i=1; $i <= $total_pages; $i++): ?>
        <a href="?kategori=<?= $filter_kategori; ?>&page=<?= $i; ?>" class="<?= ($i==$page)?'active':''; ?>">
          <?= $i; ?>
        </a>
      <?php endfor; ?>

      <?php if ($page < $total_pages): ?>
        <a href="?kategori=<?= $filter_kategori; ?>&page=<?= $page+1; ?>">Next &raquo;</a>
      <?php endif; ?>
    </div>

    </div>
  </section>

 <section id="galeri" class="gallery">
    <div class="container">
      <h2>Galeri</h2>
      <div class="images">
        <img src="img/bm.jpeg" alt="BMW Service" />
        <img src="img/bk.jpg" alt="BMW Repair" />
      </div>
    </div>
  </section>


  <!-- ================ Footer ================ -->
   <footer>
    <div  id="kontak" class="container">
        <h2>Hubungi Kami</h2>
      <p>📍  Jl. Tomang Raya No.19, RT.1/RW.1, Tomang</p>
      <p>📞  0812-9348-8801</p>
      <p>📧 bengkelbmw@example.com</p>
      <p>&copy; <?= date("Y"); ?> BMW Tunas - Semua Hak Dilindungi</p>
    </div>
  </footer>
<script>
document.addEventListener("DOMContentLoaded", function() {
  const filterBtns = document.querySelectorAll(".filter-btn");
  const catalogItems = document.querySelectorAll(".catalog .card");

  filterBtns.forEach(btn => {
    btn.addEventListener("click", () => {
      // Hapus kelas active dari semua tombol
      filterBtns.forEach(b => b.classList.remove("active"));
      btn.classList.add("active");

      const filter = btn.getAttribute("data-filter");

      catalogItems.forEach(item => {
        if (filter === "all") {
          item.style.display = "block";
        } else {
          if (item.classList.contains(filter)) {
            item.style.display = "block";
          } else {
            item.style.display = "none";
          }
        }
      });
    });
  });
});
document.addEventListener("DOMContentLoaded", function() {
  const menuToggle = document.querySelector(".menu-toggle");
  const navMenu = document.querySelector("nav ul");

  menuToggle.addEventListener("click", function() {
    navMenu.classList.toggle("active");
  });
});

</script>

</body>
</html>
