<?php 
include 'koneksi.php';

// --- LOGIKA SIMPAN DATA (Create) ---
if (isset($_POST['simpan'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    
    $nama_file = $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];
    $dir = "uploads/";

    if (!is_dir($dir)) { mkdir($dir); } // Buat folder jika belum ada

    if (move_uploaded_file($tmp_name, $dir.$nama_file)) {
        $query = "INSERT INTO posts (judul, deskripsi, gambar) VALUES ('$judul', '$deskripsi', '$nama_file')";
        mysqli_query($conn, $query);
    }
}

// --- LOGIKA HAPUS (Delete) ---
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM posts WHERE id=$id");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kolaborasa - Dashboard</title>
    <style>
        :root {
            --primary: #4a90e2;
            --secondary: #f3f4f6;
            --dark: #333;
            --danger: #e74c3c;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: var(--dark);
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid var(--secondary);
            padding-bottom: 10px;
        }

        header h1 {
            color: var(--primary);
            margin: 0;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* Styling Form */
        .form-section {
            background: var(--secondary);
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 40px;
        }

        .form-group { margin-bottom: 15px; }

        label { display: block; margin-bottom: 5px; font-weight: bold; }

        input[type="text"], textarea, input[type="file"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            width: 100%;
            transition: 0.3s;
        }

        button:hover { background-color: #357abd; }

        /* Styling Tabel */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background-color: var(--primary);
            color: white;
            padding: 12px;
            text-align: left;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        .img-preview {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
        }

        .btn-delete { color: var(--danger); text-decoration: none; font-weight: bold; }
        .btn-delete:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="container">
    <header>
        <h1>KOLABORASA</h1>
        <p>Manajemen Data & Berbagi Ide</p>
    </header>

    <section class="form-section">
        <h3>Tambah Postingan Baru</h3>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Judul Konten</label>
                <input type="text" name="judul" placeholder="Masukkan judul..." required>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="3" placeholder="Tuliskan deskripsi singkat..."></textarea>
            </div>
            <div class="form-group">
                <label>Upload Gambar</label>
                <input type="file" name="gambar" accept="image/*" required>
            </div>
            <button type="submit" name="simpan">SIMPAN DATA & UPLOAD</button>
        </form>
    </section>

    <section class="data-section">
        <h3>Daftar Postingan</h3>
        <table>
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Detail Postingan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $tampil = mysqli_query($conn, "SELECT * FROM posts ORDER BY id DESC");
                if (mysqli_num_rows($tampil) == 0) {
                    echo "<tr><td colspan='3' style='text-align:center;'>Belum ada data.</td></tr>";
                }
                while ($row = mysqli_fetch_array($tampil)) {
                ?>
                <tr>
                    <td>
                        <img src="uploads/<?= $row['gambar']; ?>" class="img-preview" alt="Thumbnail">
                    </td>
                    <td>
                        <strong><?= $row['judul']; ?></strong><br>
                        <small style="color: #777;"><?= $row['deskripsi']; ?></small>
                    </td>
                    <td>
                        <a href="?hapus=<?= $row['id']; ?>" class="btn-delete" onclick="return confirm('Hapus data ini?')">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </section>
</div>

</body>
</html>