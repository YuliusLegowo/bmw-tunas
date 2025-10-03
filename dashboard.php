<?php
session_start();
include "config.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Ambil kategori unik
$kategori_result = mysqli_query($conn, "SELECT DISTINCT kategori FROM katalog ORDER BY kategori ASC");

// Ambil semua data katalog
$result = mysqli_query($conn, "SELECT * FROM katalog ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
  <link rel="stylesheet" href="style1.css">
  <style>
    .filter-buttons {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      justify-content: center;
      margin: 20px 0;
    }
    .filter-btn {
      padding: 8px 14px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      background: #f0f0f0;
      font-size: 14px;
      transition: 0.3s;
    }
    .filter-btn:hover {
      background: #007bff;
      color: #fff;
    }
    .filter-btn.active {
      background: #007bff;
      color: #fff;
    }
    .catalog {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      gap: 20px;
    }
    .catalog .card {
      text-align: center;
      transition: transform 0.2s ease;
      position: relative;
      border: 1px solid #ddd;
      border-radius: 10px;
      padding: 10px;
      background: #fff;
    }
    .catalog .card img {
      width: 100%;
      height: 160px;
      object-fit: contain;
      border-radius: 10px;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>
 <div class="sidebar">
     <div class="logo">
        <img src="img/logo.png" alt="BMW Logo" />
        <h1>BMW Tunas</h1>
      </div>
  <ul>
    <li><a href="dashboard.php" class="active">Dashboard</a></li>
    <li><a href="katalog.php">Katalog</a></li>
    <li><a href="logout.php">Logout</a></li>
  </ul>
</div>


<div class="main-content">
  <header>
    <h1>Selamat Datang di Dashboard</h1>
  </header>

  <div class="card">
    <h3>Informasi</h3>
    <p>Ini adalah area konten utama dashboard Anda.</p>

    <!-- Tombol Filter -->
    <div class="filter-buttons">
      <button class="filter-btn active" data-filter="all">Semua</button>
      <?php while ($kat = mysqli_fetch_assoc($kategori_result)) { ?>
        <button class="filter-btn" data-filter="<?php echo $kat['kategori']; ?>">
          <?php echo $kat['kategori']; ?>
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
  </div>
</div>

<script>
  const filterBtns = document.querySelectorAll(".filter-btn");
  const products = document.querySelectorAll(".catalog .card");

  filterBtns.forEach(btn => {
    btn.addEventListener("click", () => {
      filterBtns.forEach(b => b.classList.remove("active"));
      btn.classList.add("active");

      const filter = btn.getAttribute("data-filter");

      products.forEach(product => {
        if (filter === "all" || product.classList.contains(filter)) {
          product.style.display = "block";
        } else {
          product.style.display = "none";
        }
      });
    });
  });
</script>

</body>
</html>
