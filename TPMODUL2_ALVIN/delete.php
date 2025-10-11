<?php
include 'connect.php';

// ===============1==============
// If statement untuk mengambil GET request dari URL kemudian simpan di variabel id
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // ==============2=============
    // Definisikan $query untuk menghapus data menggunakan $id
    $query = "DELETE FROM books WHERE id = ?";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    $success = mysqli_stmt_execute($stmt);

    // =============3=============
    // Eksekusi query
    if ($success && mysqli_stmt_affected_rows($stmt) > 0) {
        header("Location: list_books.php");
        exit;
    } else {
        echo "
        <script>
            alert('Failed to delete book'); 
            window.location='list_books.php';
        </script>";
        exit;
    }
}
?>
