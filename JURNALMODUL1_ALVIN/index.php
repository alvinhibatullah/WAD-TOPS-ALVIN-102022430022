<?php
// **********************  1  **************************
// Inisialisasi variabel
$nama = $email = $nomor = $jenis = $tiket = "";
$namaErr = $emailErr = $nomorErr = $jenisErr = $tiketErr = "";


// **********************  2  **************************
// Jika form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // **********************  3  **************************
    // Ambil nilai Nama dari form
    // silakan taruh kode kalian di bawah
    //buatkan validasi yang sesuai
$nama = trim($_POST["nama"]);
if (empty($nama)) {
    $namaerr = "Nama Wajib diisi";
}


    // **********************  4  **************************
    // Ambil nilai Email dari form
    // silakan taruh kode kalian di bawah
    // buatkan validasi yang sesuai
$email = trim($_POST["email"]);
if (empty($email)) { 
  $emailErr = "Email wajib diisi"; 
} elseif (!filter_var($email,FILTER_VALIDATE_EMAIL)) {
    $emailErr = "Format email tidak valid"; }


    // **********************  5  **************************
    // Ambil nilai Nomor HP dari form
    // silakan taruh kode kalian di bawah
    // buatkan validasi yang sesuai
$nomor = trim($_POST["nomor"]);
if (empty($nomor)) { 
  $nomorErr = "Nomor telepon wajib diisi";
  } elseif
(!ctype_digit($nomor)) {
    $nomorErr = "Nomor telepon hanya boleh angka"; }

    // **********************  6  **************************
    // Ambil nilai Film (dropdown)
    // silakan taruh kode kalian di bawah
    // buatkan validasi yang sesuai
$jenis = $_POST["film"] ?? "";
if (empty($jenis)) {
    $jenisErr = "Pilih jenis Film"; }

    // **********************  7  **************************
    // Ambil nilai Jumlah Tiket dari form
    // silakan taruh kode kalian di bawah
    // buatkan validasi yang sesuai
$tiket = trim($_POST["jumlah"]);
if (empty($tiket)) { 
  $tiketErr = "Tiket wajib diisi";
  } elseif
(!ctype_digit($tiket)) {
    $tiketErr = "Tiket hanya boleh angka"; }


}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Form Pemesanan Tiket Bioskop</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="form-container">
  <!-- **********************  8  **************************
    Tambahkan nilai atribut di dalam src dengan nama file gambar logo bioskop
  -->
      
  <img src="EAD.png" alt="Logo Bioskop EAD" class="logo">

  <h2>Form Pemesanan Tiket Bioskop</h2>
  <form method="post" action="">
    <!-- Isi atribut value untuk menampilkan nilai variabel di dalam (...)-->
    <div class = "form-group">
    <label>Nama:</label>
    <input type="text" name="nama" value="<?php echo $nama; ?>">
    <span class="error"><?php echo $namaErr ? "* $namaErr" : "";  ?></span>
    </div>

    <!-- Isi atribut value untuk menampilkan nilai variabel di dalam (...)-->
    <div class = "form-group">
    <label>Email:</label>
    <input type="text" name="email" value="<?php echo $email; ?>">
    <span class="error"><?php echo $emailErr ? "* $emailErr" : ""; ?></span>
    </div>

    <!-- Isi atribut value untuk menampilkan nilai variabel di dalam (...)-->
    <div class = "form-group">
    <label>Nomor HP:</label>
    <input type="text" name="nomor" value="<?php echo $nomor; ?>">
    <span class="error"><?php echo $nomorErr ? "* $nomorErr" : ""; ?></span>
    </div>

    <div class = "form-group">
    <label>Pilih Film:</label>
    <select name="film">
      <option value="">-- Pilih Film --</option>
      <option value="Interstellar">Interstellar</option>
      <option value="Inception">Inception</option>
      <option value="Oppenheimer">Oppenheimer</option>
      <option value="Avengers: Endgame">Avengers: Endgame</option>
    </select>
    <span class="error"><?php echo $jenisErr; ?></span>
    </div>

    <!-- Isi atribut value untuk menampilkan nilai variabel di dalam (...)-->
    <div class = "form-group">
    <label>Jumlah Tiket:</label>
    <input type="text" name="jumlah" value="<?php echo $tiket; ?>">
    <span class="error"><?php echo $tiketErr ? "* $tiketErr" : ""; ?></span>

    <button type="submit">Pesan Tiket</button>
  </form>
  </div>
  
  <!-- **********************  9  ************************** -->
  <!-- Tampilkan hasil input dalam tabel jika semua valid -->
  <!-- silakan taruh kode kalian di bawah -->
  <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && !$namaErr && !$emailErr && !$nomorErr && !$jenisErr && !$tiketErr) {?>
    <div class = "form-container">
      <h3>Data Pemesanan:<h/3>
      <div class= "table-container">
        <table>
            <thead>
              <tr>
              <th widht="15%">Nama</th>
              <th widht="15%">Email</th>
              <th widht="15%">Nomor Telepon</th>
              <th widht="15%">Jenis Perangkat</th>
              <th widht="15%">Tiket</th>
  </tr>
  </thead>
  <tbody>
    <tr>
        <td><?php echo $nama; ?></td>
        <td><?php echo $email; ?></td>
        <td><?php echo $nomor; ?></td>
        <td><?php echo $jenis; ?></td>
        <td><?php echo $tiket; ?></td>
  </tr>
  </tbody>
  </table>
  </div>
  </div>
  <?php  } ?>
  
  ?>
</div>
</body>
</html>