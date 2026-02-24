<?php 
session_start();
include 'config.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<div class="header"> 
    <h1>Data Mahasiswa</h1>
    <a href="create.php" class="btn-primary">Tambah Data</a>
</div>

<div class="filter-box">
<form method="GET">  
<input type="text" name="search" placeholder="Cari Mahasiswa..."
value="<?= $_GET['search'] ?? '' ?>">


<button type="submit">Proses</button>
</form>
</div>

<?php
$search = $_GET['search'] ?? '';
$sort = $_GET['sort'] ?? 'id';

$allowed_sort = ['nama','umur','created_at','id'];
if(!in_array($sort,$allowed_sort)){
    $sort = 'id';
}

$query = "SELECT * FROM mahasiswa WHERE nama LIKE '%$search%' ORDER BY $sort ASC";

$data = mysqli_query($conn,$query);
?>

<?php if(isset($_SESSION['success'])): ?>
    <div class="alert-success">
        <?= $_SESSION["success"]; ?>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<div class="table-container">
    <table>
<tr>
    <th>Nama</th>
    <th>Email</th>
    <th>No HP</th>
    <th>Umur</th>
    <th>Agama</th>
    <th>Gender</th>
    <th>Tanggal Lahir</th>
    <th>Hobi</th>
    <th>Alamat</th>
    <th>Foto</th>
    <th>Dokumen</th>
    <th>Aksi</th>
</tr>

<?php while($row = mysqli_fetch_assoc($data)){ ?>
<tr>
    <td><?= $row['nama']; ?></td>
    <td><?= $row['email']; ?></td>
    <td><?= $row['no_hp']; ?></td>
    <td><?= $row['umur']; ?></td>
    <td><?= $row['agama']; ?></td>
    <td><?= $row['gender']; ?></td>
    <td><?= $row['tanggal_lahir']; ?></td> 
    <td><?= $row['hobi']; ?></td>          
    <td><?= $row['alamat']; ?></td>

    <td>
        <img src="upload/<?= $row['foto']; ?>" width="70">
    </td>

    <td>
    <?php if($row['dokumen']){ ?>
        <a href="upload/<?= $row['dokumen']; ?>" target="_blank" class="btn-doc">
            Buka Dokumen
        </a>
    <?php } else { ?>
        -
    <?php } ?>
</td>
        

    <td>
        <a class="btn-edit" href="edit.php?id=<?= $row['id']; ?>">Edit</a>
        <a class="btn-delete" href="delete.php?id=<?= $row['id']; ?>"
        onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>


</body>
</html>