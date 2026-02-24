<?php 
session_start();
include 'config.php';

$id = $_GET['id'] ?? 0;


if(isset($_POST['update'])){

    $nama   = $_POST['nama'];
    $email  = $_POST['email'];
    $no_hp  = $_POST['no_hp'];
    $umur   = $_POST['umur'];
    $hobi   = $_POST['hobi'];
    $agama  = $_POST['agama'];
    $alamat = $_POST['alamat'];

    $foto = $_FILES['foto']['name'];
    if($foto != ''){
        move_uploaded_file($_FILES['foto']['tmp_name'], "upload/".$foto);
    } else {
        $foto = $_POST['foto_lama'];
    }

    $dokumen = $_FILES['Dokumen']['name'];
    if($dokumen != ''){
        move_uploaded_file($_FILES['Dokumen']['tmp_name'], "upload/".$dokumen);
    } else {
        $dokumen = $_POST['dokumen_lama'];
    }

    $update = "UPDATE mahasiswa SET
                nama='$nama',
                email='$email',
                no_hp='$no_hp',
                umur='$umur',
                hobi='$hobi',
                agama='$agama',
                alamat='$alamat',
                foto='$foto',
                dokumen='$dokumen'
              WHERE id='$id'";

    if(mysqli_query($conn, $update)){
        $_SESSION['success'] = "Data berhasil diperbarui!";
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal update data";
    }
}

$query = "SELECT * FROM mahasiswa WHERE id = '$id'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if(!$data){
    echo "Data tidak ditemukan!";
    exit;
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<div class="header">
    <h1>Edit Data Mahasiswa</h1>
    <a href="index.php" class="btn-secondary">Kembali</a>
</div>

<div class="form-container">

<form method="POST" enctype="multipart/form-data">

<div class="form-group">
    <label>Nama</label>
    <input type="text" name="nama" value="<?= $data['nama']; ?>">
</div>

<div class="form-group">
    <label>Email</label>
    <input type="email" name="email" value="<?= $data['email']; ?>">
</div>

<div class="form-group">
    <label>No HP</label>
    <input type="text" name="no_hp" value="<?= $data['no_hp']; ?>">
</div>

<div class="form-group">
    <label>Umur</label>
    <input type="number" name="umur" value="<?= $data['umur']; ?>">
</div>

<div class="form-group">
    <label>Hobi</label>
    <input type="number" name="hobi" value="<?= $data['umur']; ?>">
</div>

<div class="form-group">
<label>Agama</label>
<select name="agama">
    <option>Islam</option>
    <option>Kristen</option>
    <option>Hindu</option>
    <option>Budha</option>
    <option>Atheis</option>
</select>
</div>    

<div class="form-group">
    <label>Alamat</label>
    <textarea name="alamat"><?= $data['alamat']; ?></textarea>
</div>

<div class="form-group">
    <label>Foto</label>
    
    <?php if(!empty($data['foto'])){ ?>
        <img src="upload/<?= $data['foto']; ?>" width="120" 
             style="display:block; margin-bottom:10px; border-radius:10px;">
    <?php } ?>

    <input type="file" name="foto">
    <input type="hidden" name="foto_lama" value="<?= $data['foto']; ?>">
</div>

<div class="form-group">
    <label>Dokumen</label>

    <?php if(!empty($data['dokumen'])){ ?>
        <a href="upload/<?= $data['dokumen']; ?>"
        target="_blank" class="btn-doc">
        Lihat Dokumen Lama
    </a>
<?php } ?>

    <input type="file" name="Dokumen">
    <input type="hidden" name="dokumen_lama" value="<?= $data['dokumen']; ?>">
</div>

<button type="submit" name="update" class="btn-primary">Update Data</button>

</form>

</div>

</div>
</body>
</html>