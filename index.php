<?php
// Inisialisasi variabel
$nama = $email = $nim = $jurusan = $alasan = "";
$namaErr = $emailErr = $nimErr = $jurusanErr = $alasanErr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ********************** 1  **************************
    // Tangkap nilai nama dari form
    // silakan taruh kode kalian di bawah
    if (empty($_POST["nama"])) {
        $namaErr = "Nama wajib diisi";
    } else {
        $nama = htmlspecialchars($_POST["nama"]);
    }

    // ********************** 2  **************************
    // Tangkap nilai email dari form
    // silakan taruh kode kalian di bawah
    if (empty($_POST["email"])) {
        $emailErr = "Email wajib diisi";
    } else {
        $email = htmlspecialchars($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Email tidak valid";
        }
    }

    // ********************** 3  **************************
    // Tangkap nilai NIM dari form
    // silakan taruh kode kalian di bawah
    if (empty($_POST["nim"])) {
        $nimErr = "NIM wajib diisi";
    } else {
        $nim = htmlspecialchars($_POST["nim"]);
        if (!is_numeric($nim)) {
            $nimErr = "NIM harus berupa angka";
        }
    }

    // ********************** 4  **************************
    // Tangkap nilai jurusan (dropdown)
    // silakan taruh kode kalian di bawah
    if (empty($_POST["jurusan"])) {
        $jurusanErr = "Jurusan wajib dipilih";
    } else {
        $jurusan = htmlspecialchars($_POST["jurusan"]);
    }

    // ********************** 5  **************************
    // Tangkap nilai alasan (textarea)
    // silakan taruh kode kalian di bawah
    if (empty($_POST["alasan"])) {
        $alasanErr = "Alasan wajib diisi";
    } else {
        $alasan = htmlspecialchars($_POST["alasan"]);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Form Pendaftaran Keanggotaan Lab - EAD Laboratory</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="form-container">
  <img src="EAD.png" alt="Logo EAD" class="logo">
  <h2>Form Pendaftaran Keanggotaan Lab - EAD Laboratory</h2>
  <form method="post" action="">
    <label>Nama:</label>
    <input type="text" name="nama" value="<?php echo $nama; ?>">
    <span class="error"><?php echo $namaErr; ?></span>

    <label>Email:</label>
    <input type="text" name="email" value="<?php echo $email; ?>">
    <span class="error"><?php echo $emailErr; ?></span>

    <label>NIM:</label>
    <input type="text" name="nim" value="<?php echo $nim; ?>">
    <span class="error"><?php echo $nimErr; ?></span>

    <label>Jurusan:</label>
    <select name="jurusan">
      <option value="">-- Pilih Jurusan --</option>
      <option value="Sistem Informasi" <?php if ($jurusan == "Sistem Informasi") echo "selected"; ?>>Sistem Informasi</option>
      <option value="Informatika" <?php if ($jurusan == "Informatika") echo "selected"; ?>>Informatika</option>
      <option value="Teknik Industri" <?php if ($jurusan == "Teknik Industri") echo "selected"; ?>>Teknik Industri</option>
    </select>
    <span class="error"><?php echo $jurusanErr; ?></span>

    <label>Alasan Bergabung:</label>
    <textarea name="alasan"><?php echo $alasan; ?></textarea>
    <span class="error"><?php echo $alasanErr; ?></span>

    <button type="submit">Daftar</button>
  </form>

  <?php
  // ********************** 6  **************************
  // Tampilkan hasil input dalam tabel + logo di atasnya jika semua valid
  // silakan taruh kode kalian di bawah
  if ($_SERVER["REQUEST_METHOD"] == "POST" && $namaErr == "" && $emailErr == "" && $nimErr == "" && $jurusanErr == "" && $alasanErr == "") {
      echo '<div class="output">';
      echo '<img src="EAD.png" alt="Logo EAD" class="logo">';
      echo '<p style="color: green; font-weight: bold;">Data Pendaftaran Berhasil!</p>';
      echo '<table>';
      echo '<tr><td>Nama</td><td>: ' . $nama . '</td></tr>';
      echo '<tr><td>Email</td><td>: ' . $email . '</td></tr>';
      echo '<tr><td>NIM</td><td>: ' . $nim . '</td></tr>';
      echo '<tr><td>Jurusan</td><td>: ' . $jurusan . '</td></tr>';
      echo '<tr><td>Alasan Bergabung</td><td>: ' . $alasan . '</td></tr>';
      echo '</table>';
      echo '</div>';
  }
  ?>
</div>
</body>
</html>