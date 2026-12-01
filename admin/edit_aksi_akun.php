<?php
// Koneksi database
include '../koneksi.php';

// Menangkap data yang dikirim dari form
$id = $_POST['id'];
$nama = $_POST['nama'];
$username = $_POST['username'];
$password = $_POST['password']; // Jika Anda ingin memperbarui password

// Jika password diubah, maka kita harus meng-hash password baru sebelum disimpan
if (!empty($password)) {
    $password = $password; // Jangan menggunakan password_hash() jika tidak ingin hashing
} else {
    // Jika password tidak diubah, biarkan password tetap sama
    $query = mysqli_query($koneksi, "SELECT password FROM admin WHERE id='$id'");
    $data = mysqli_fetch_assoc($query);
    $password = $data['password']; // Menyimpan password yang lama
}

// Menangani upload foto (jika ada)
if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
    // Proses upload file gambar
    $foto = $_FILES['foto'];
    $target_dir = "uploads/"; // Folder untuk menyimpan file
    $foto_name = basename($foto['name']);
    $target_file = $target_dir . $foto_name;
    $upload_ok = true;
    $image_file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Validasi jenis file
    if (!in_array($image_file_type, ['jpg', 'png', 'jpeg', 'gif'])) {
        $upload_ok = false;
        echo "<script>alert('Hanya file gambar yang diperbolehkan (JPG, PNG, JPEG, GIF)');</script>";
    }

    // Cek ukuran file (maksimal 2MB)
    if ($foto['size'] > 2097152) {
        $upload_ok = false;
        echo "<script>alert('Ukuran file terlalu besar, maksimal 2MB');</script>";
    }

    // Upload file jika validasi lolos
    if ($upload_ok && move_uploaded_file($foto['tmp_name'], $target_file)) {
        // Update foto baru ke database
        $update_foto = ", foto='$foto_name'";
    } else {
        $update_foto = ""; // Tidak mengganti foto jika upload gagal
    }
} else {
    // Jika foto tidak diganti, ambil nama foto lama
    $foto_lama = $_POST['foto_lama'];
    $update_foto = $foto_lama ? ", foto='$foto_lama'" : "";
}

// Update data akun admin ke database
$update = mysqli_query($koneksi, "UPDATE admin SET nama='$nama', username='$username', password='$password' $update_foto WHERE id='$id'");

// Mengecek apakah query berhasil
if ($update) {
    echo "<script>alert('Akun Admin Berhasil Diperbarui'); window.location = 'daftar_akun.php'</script>";
} else {
    echo "<script>alert('Gagal Memperbarui Akun Admin'); window.location = 'daftar_akun.php'</script>";
}
?>
