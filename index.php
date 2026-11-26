
<?php
session_start();
require_once 'classes.php';

if (isset($_POST['hapus_nama'])) {
    unset($_SESSION['nama_pengunjung']);
}
if (isset($_POST['nama_pengunjung'])) {
    $_SESSION['nama_pengunjung'] = $_POST['nama_pengunjung'];
}

if (isset($_POST['upload_file'])) {
    $namaFile = basename($_FILES['file']['name']);
    $tujuan = "files/" . uniqid() . "_" . $namaFile;

    if (move_uploaded_file($_FILES['file']['tmp_name'], $tujuan)) {
        echo "File berhasil diupload.<br>";
    } else {
        echo "File gagal diupload.<br>";
    }
}

if (isset($_POST['upload_gambar'])) {
    $gambar = $_FILES['gambar'];
    $namaGambar = basename($gambar['name']);

    if (!is_dir("images")) {
        mkdir("images");
    }

    $tujuan = "images/" . uniqid() . "_" . $namaGambar;

    if (getimagesize($gambar['tmp_name']) && move_uploaded_file($gambar['tmp_name'], $tujuan)) {
        echo "Gambar berhasil diupload.<br>";
    } else {
        echo "Gambar gagal diupload atau bukan gambar yang valid.<br>";
    }
}

$makanan1 = new Makanan(1, "Nasi Goreng", 15000);
$makanan2 = new Makanan(2, "Mie Ayam", 12000);
$minuman1 = new Minuman(3, "Es Teh", 5000);
$minuman2 = new Minuman(4, "Kopi", 4000);
?>

<h2>Sistem Pemesanan Makanan di Kantin</h2>

<h3>Pengunjung</h3>

<form method="post">
    Nama Pengunjung:
    <input type="text" name="nama_pengunjung" required>
    <button type="submit">Simpan</button>
</form>

<form method="post">
    <button type="submit" name="hapus_nama">Hapus Nama</button>
</form>

<?php
if (isset($_SESSION['nama_pengunjung'])) {
    echo "Selamat datang, " . htmlspecialchars($_SESSION['nama_pengunjung']) . "<br>";
}
?>

<h3>Daftar Menu</h3>

<?php
echo $makanan1->displayInfo() . "<br>";
echo $makanan2->displayInfo() . "<br>";
echo $minuman1->displayInfo() . "<br>";
echo $minuman2->displayInfo() . "<br>";

$makanan2->setHarga(13000);
echo "<br>Harga Mie Ayam diubah menjadi: Rp " . $makanan2->getHarga();
?>

<h3>Upload File</h3>

<form method="post" enctype="multipart/form-data">
    <input type="file" name="file" required>
    <button type="submit" name="upload_file">Upload File</button>
</form>

<h3>Upload Gambar</h3>

<form method="post" enctype="multipart/form-data">
    <input type="file" name="gambar" accept="image/*" required>
    <button type="submit" name="upload_gambar">Upload Gambar</button>
</form>
