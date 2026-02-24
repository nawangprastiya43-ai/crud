<?php include 'config.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
<div class="header">
    <h1>Tambah Data</h1>
    <a href="index.php" class="btn-secondary">Kembali</a>
</div>

<div class="form-container">

<form method="POST" enctype="multipart/form-data">

<div class="form-group">
<label>Nama</label>
<input type="text" name="nama" required>
</div>

<div class="form-group">
<label>Email</label>
<input type="email" name="email" required>
</div>

<div class="form-group">
<label>No_HP</label>
<input type="text" name="no_hp" required>
</div>

<div class="form-group">
<label>Umur</label>
<input type="number" name="umur" required>
</div>

<div class="form-group">
<label>Gender</label>
<div class="radio-group">
<input type="radio" name="gender" value="laki-laki">Laki-laki 
<input type="radio" name="gender" value="perempuan">Perempuan 
</div>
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
<label>Hobi</label>
<div class="checkbox-group">
<input type="checkbox" name="hobi[]" value="Mancing">mancing
<input type="checkbox" name="hobi[]" value="Gaming">gaming
<input type="checkbox" name="hobi[]" value="Ngoding">ngoding
</div>
</div>

<div class="form-group">
<label>Tanggal Lahir</label>
<input type="date" name="tanggal_lahir" required>
</div>

<div class="form-group">
<label>Alamat</label>
<textarea name="alamat"></textarea>
</div>

<div class="form-group">
<label>Foto</label>
<input type="file" name="foto" accept="image/*" required>
</div>

<div class="form-group">
<label>Dokumen</label>
<input type="file" name="dokumen" accept="application/pdf" required>
</div>

<button type="submit" name="submit" class="btn-primary">Simpan</button>

</form>
</div>
</div>

</body>
</html>

<?php
if(isset($_POST['submit'])){

$nama = $_POST['nama'];
$email = $_POST['email'];
$no_hp = $_POST['no_hp'];
$umur = $_POST['umur'];
$gender = $_POST['gender'];
$agama = $_POST['agama'];
$hobi = isset($_POST['hobi']) ? implode(",", $_POST['hobi']) : "";
$tanggal_lahir = $_POST['tanggal_lahir'];
$alamat = $_POST['alamat'];
$foto = $_FILES['foto'];
$dokumen = $_FILES['dokumen'];

if($foto['size'] > 2000000){
    die("Foto maksimal 2MB");
}

if($dokumen['size'] > 5000000){
    die("Dokumen maksimal 5MB");
}

$nama_foto = $foto['name'];
$nama_dokumen = $dokumen['name'];

move_uploaded_file($foto['tmp_name'], "upload/".$nama_foto);
move_uploaded_file($dokumen['tmp_name'], "upload/".$nama_dokumen);

$query = "INSERT INTO mahasiswa
(nama,email,no_hp,umur,gender,agama,hobi,tanggal_lahir,alamat,foto,dokumen)
VALUES
('$nama','$email','$no_hp','$umur','$gender','$agama','$hobi','$tanggal_lahir','$alamat','$nama_foto','$nama_dokumen')";

if(mysqli_query($conn,$query)){
    header("Location: index.php");
    exit;
}else{
    echo "Gagal: " . mysqli_error($conn);
}

}
?>