<?php
session_start();
include "config.php";

// ====== CREATE (tambah produk) ======
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $warna = $_POST['warna'];
    $size = $_POST['size'];
    $harga = $_POST['harga'];
    $code_part = $_POST['code_part'];
    $kategori = $_POST['kategori'];

    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];
    $path = "img/" . $foto;
    move_uploaded_file($tmp, $path);

    $sql = "INSERT INTO katalog (foto, nama, warna, size, harga, code_part, kategori) 
            VALUES ('$path', '$nama', '$warna', '$size', '$harga', '$code_part', '$kategori')";
    mysqli_query($conn, $sql);
    header("Location: katalog.php");
    exit;
}

// ====== UPDATE (edit produk) ======
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $warna = $_POST['warna'];
    $size = $_POST['size'];
    $harga = $_POST['harga'];
    $code_part = $_POST['code_part'];
    $kategori = $_POST['kategori'];

    if (!empty($_FILES['foto']['name'])) {
        $foto = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];
        $path = "img/" . $foto;
        move_uploaded_file($tmp, $path);

        $sql = "UPDATE katalog SET 
                foto='$path', nama='$nama', warna='$warna', size='$size', 
                harga='$harga', code_part='$code_part', kategori='$kategori' 
                WHERE id=$id";
    } else {
        $sql = "UPDATE katalog SET 
                nama='$nama', warna='$warna', size='$size', 
                harga='$harga', code_part='$code_part', kategori='$kategori' 
                WHERE id=$id";
    }
    mysqli_query($conn, $sql);
    header("Location: katalog.php");
    exit;
}

// ambil kategori unik untuk filter
$kategori_result = mysqli_query($conn, "SELECT DISTINCT kategori FROM katalog ORDER BY kategori ASC");

// ====== READ ======
$result = mysqli_query($conn, "SELECT * FROM katalog ORDER BY id DESC");

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Katalog Produk</title>
  <link rel="stylesheet" href="style1.css">
  <style>
    .btn-add {
      display: inline-block;
      padding: 10px 16px;
      background: #34597e;
      color: #fff;
      border-radius: 8px;
      text-decoration: none;
      margin-bottom: 20px;
      cursor: pointer;
    }
    .btn-add:hover { background: #1b63b6; }

    .modal {
      display: none;
      position: fixed;
      z-index: 1000;
      left: 0; top: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.6);
      justify-content: center;
      align-items: center;
    }
    .modal-content {
      background: #fff;
      padding: 20px;
      border-radius: 12px;
      width: 400px;
      max-width: 90%;
      position: relative;
    }
    .modal-content input,
    .modal-content select {
      width: 100%;
      padding: 10px;
      margin: 5px 0 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
    .modal-content button {
      padding: 10px 16px;
      border: none;
      border-radius: 6px;
      background: #34597e;
      color: #fff;
      cursor: pointer;
    }
    .modal-content .close {
      position: absolute;
      right: 15px; top: 10px;
      font-size: 20px;
      cursor: pointer;
      color: #888;
    }
    .catalog {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      gap: 20px;
    }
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
    .catalog .card {
      text-align: center;
      background: #fff;
      border-radius: 10px;
      padding: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    .catalog .card img {
      width: 100%;
      height: 160px;
      object-fit: contain;
      border-radius: 10px;
      margin-bottom: 10px;
    }
    .actions { margin-top: 10px; }
    .actions a, .actions button {
      text-decoration: none;
      padding: 6px 10px;
      border-radius: 6px;
      margin: 0 3px;
      font-size: 14px;
      border: none;
      cursor: pointer;
    }
    .btn-edit { background: #3498db; color: #fff; }
    .btn-del { background: #e74c3c; color: #fff; }
  </style>
</head>
<body>

<div class="sidebar">
   <div class="logo">
        <img src="img/logo.png" alt="BMW Logo" />
        <h1>BMW Tunas</h1>
      </div>
  <ul>
    <li><a href="dashboard.php">Dashboard</a></li>
    <li><a href="katalog.php" class="active">Katalog</a></li>
    <li><a href="logout.php">Logout</a></li>
  </ul>
</div>

<!-- Main Content -->
<div class="main-content">
  <header>
    <h1>Katalog Produk</h1>
  </header>

  <!-- Tombol Tambah Produk -->
  <button class="btn-add" onclick="openModal('modalAdd')">+ Tambah Produk</button>

  <!-- Modal Tambah Produk -->
  <div class="modal" id="modalAdd">
    <div class="modal-content">
      <span class="close" onclick="closeModal('modalAdd')">&times;</span>
      <h3>Tambah Produk</h3>
      <form method="post" enctype="multipart/form-data">
        <input type="text" name="nama" placeholder="Nama Produk" required>
        <input type="text" name="warna" placeholder="Warna Produk">
        <input type="text" name="size" placeholder="Ukuran Produk">
        <input type="number" name="harga" placeholder="Harga Produk" required>
        <input type="text" name="code_part" placeholder="Kode Part (unik)" required>
        <select name="kategori" required>
          <option value="Apparels">Apparels</option>
          <option value="Bags">Bags & Luggage</option>
          <option value="Accessories">Accessories & Miniatur</option>
          <option value="Bottles">Bottles & Umbrellas</option>
          <option value="Cars Care">Cars Care</option>
          <option value="Cap">Caps</option>
          <option value="Sparepart">SparePart</option>
        </select>
        <input type="file" name="foto" accept="image/*" required>
        <button type="submit" name="tambah">Simpan</button>
      </form>
    </div>
</div>

  <!-- Modal Edit Produk -->
  <div class="modal" id="modalEdit">
    <div class="modal-content">
      <span class="close" onclick="closeModal('modalEdit')">&times;</span>
      <h3>Edit Produk</h3>
      <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" id="edit-id">
        <input type="text" name="nama" id="edit-nama" required>
        <input type="text" name="warna" id="edit-warna">
        <input type="text" name="size" id="edit-size">
        <input type="number" name="harga" id="edit-harga" required>
        <input type="text" name="code_part" id="edit-code_part" required>
        <select name="kategori" id="edit-kategori" required>
          <option value="Apparels">Apparels</option>
          <option value="Bags">Bags & Luggage</option>
          <option value="Accessories ">Accessories & Miniatur</option>
          <option value="Bottles">Bottles & Umbrellas</option>
          <option value="Cars Care">Cars Care</option>
          <option value="Cap">Caps</option>
          <option value="Sparepart">SparePart</option>
        </select>
        <p>Foto Sekarang:</p>
        <img id="edit-foto" src="" width="100"><br>
        <input type="file" name="foto" accept="image/*">
        <button type="submit" name="update">Update</button>
      </form>
    </div>
  </div>
  <div class="filter-buttons">
    <button class="filter-btn active" data-filter="all">Semua</button>
    <?php while ($kat = mysqli_fetch_assoc($kategori_result)) { ?>
      <button class="filter-btn" data-filter="<?php echo $kat['kategori']; ?>">
        <?php echo $kat['kategori']; ?>
      </button>
    <?php } ?>
  </div>
  <!-- Produk -->
  <div class="catalog">
  <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <div class="card" data-category="<?php echo $row['kategori']; ?>">
      <img src="<?php echo $row['foto']; ?>" alt="<?php echo $row['nama']; ?>">
      <h3><?php echo $row['nama']; ?></h3>   
      <p>Warna : <?php echo $row['warna']; ?></p>
      <p>Size : <?php echo $row['size']; ?></p>
      <p><b>Rp <?php echo number_format($row['harga'],0,",","."); ?></b></p>
      <p>Kode Part : <?php echo $row['code_part']?> </p>
      <div class="actions">
        <button class="btn-edit" onclick="openEditModal(
          '<?php echo $row['id']; ?>',
          '<?php echo $row['nama']; ?>',
          '<?php echo $row['warna']; ?>',
          '<?php echo $row['size']; ?>',
          '<?php echo $row['harga']; ?>',
          '<?php echo $row['code_part']; ?>',
          '<?php echo $row['kategori']; ?>',
          '<?php echo $row['foto']; ?>'
        )">Edit</button>
        <a href="delete_katalog.php?id=<?php echo $row['id']; ?>" class="btn-del" onclick="return confirm('Hapus produk ini?')">Hapus</a>
      </div>
    </div>
  <?php } ?>
</div>
</div>

<script>
function openModal(id) {
  document.getElementById(id).style.display = "flex";
}
function closeModal(id) {
  document.getElementById(id).style.display = "none";
}
window.onclick = function(event) {
  let add = document.getElementById("modalAdd");
  let edit = document.getElementById("modalEdit");
  if (event.target == add) add.style.display = "none";
  if (event.target == edit) edit.style.display = "none";
}

// === Buka Modal Edit dengan data ===
function openEditModal(id, nama, warna, size, harga, code_part, kategori, foto) {
  document.getElementById("edit-id").value = id;
  document.getElementById("edit-nama").value = nama;
  document.getElementById("edit-warna").value = warna;
  document.getElementById("edit-size").value = size;
  document.getElementById("edit-harga").value = harga;
  document.getElementById("edit-code_part").value = code_part;
  document.getElementById("edit-kategori").value = kategori;
  document.getElementById("edit-foto").src = foto;
  openModal("modalEdit");
}
document.addEventListener("DOMContentLoaded", () => {
  const filterBtns = document.querySelectorAll(".filter-btn");
  const cards = document.querySelectorAll(".card");

  filterBtns.forEach(btn => {
    btn.addEventListener("click", () => {
      filterBtns.forEach(b => b.classList.remove("active"));
      btn.classList.add("active");

      const filterValue = btn.getAttribute("data-filter");

      cards.forEach(card => {
        const category = card.getAttribute("data-category");

        if (filterValue === "all" || filterValue === category) {
          card.style.display = "block";
        } else {
          card.style.display = "none";
        }
      });
    });
  });
});
</script>
</body>
</html>
