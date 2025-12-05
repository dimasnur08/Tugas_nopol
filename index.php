<?php
require_once 'koneksi.php';

function cekJenisNopol($nopol) {
    $angka_terakhir = preg_replace('/[^0-9]/', '', $nopol);
    $angka_terakhir = substr($angka_terakhir, -1);
    
    return ($angka_terakhir % 2 == 0) ? 'genap' : 'ganjil';
}

// CREATE 
if (isset($_POST['tambah'])) {
    $nomor = $conn->real_escape_string($_POST['nomor']);
    $nama_pemilik = $conn->real_escape_string($_POST['nama_pemilik']);
    $jenis = cekJenisNopol($nomor);
    
    $sql = "INSERT INTO nomor_polisii (nomor, nama_pemilik, jenis) VALUES ('$nomor', '$nama_pemilik', '$jenis')";
    if ($conn->query($sql) === TRUE) {
        $pesan = "Nomor polisi berhasil ditambahkan!";
    } else {
        $pesan = "Error: " . $sql . "<br>" . $conn->error;
    }
}

// READ 
$sql = "SELECT * FROM nomor_polisii ORDER BY jenis, tanggal_input DESC";
$result = $conn->query($sql);

if ($result === false) {
    die("Error: " . $conn->error); 
}

// DELETE 
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $sql = "DELETE FROM nomor_polisii WHERE id=$id";
    if ($conn->query($sql)) {
        $pesan = "Nomor polisi berhasil dihapus!";
        header("Location: index.php"); 
        exit();
    }
}

// UPDATE
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $sql = "SELECT * FROM nomor_polisii WHERE id=$id";
    $result_edit = $conn->query($sql);
    $edit_data = $result_edit->fetch_assoc();
}

// UPDATE
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nomor = $conn->real_escape_string($_POST['nomor']);
    $nama_pemilik = $conn->real_escape_string($_POST['nama_pemilik']);
    $jenis = cekJenisNopol($nomor);
    
    $sql = "UPDATE nomor_polisii SET nomor='$nomor', nama_pemilik='$nama_pemilik', jenis='$jenis' WHERE id=$id";
    if ($conn->query($sql)) {
        $pesan = "Nomor polisi berhasil diperbarui!";
        header("Location: index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sistem Nomor Polisi Ganjil/Genap</title>
    <link href="style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <h1>Sistem Nomor Polisi Ganjil/Genap</h1>
        
        <?php if (isset($pesan)): ?>
            <div class="pesan <?php echo strpos($pesan, 'Error') !== false ? 'error' : 'sukses'; ?>">
                <?php echo $pesan; ?>
            </div>
        <?php endif; ?>
        
        <h2><?php echo $edit_data ? 'Edit Nomor Polisi' : 'Tambah Nomor Polisi'; ?></h2>
        <form method="post">
            <?php if ($edit_data): ?>
                <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label for="nomor">Nomor Polisi:</label>
                <input type="text" id="nomor" name="nomor" required 
                       value="<?php echo $edit_data ? $edit_data['nomor'] : ''; ?>">
                <small>Contoh: B 1234 ABC</small>
            </div>
            
            <div class="form-group">
                <label for="nama_pemilik">Nama Pemilik:</label>
                <input type="text" id="nama_pemilik" name="nama_pemilik" required 
                       value="<?php echo $edit_data ? $edit_data['nama_pemilik'] : ''; ?>">
                <small>Masukkan nama lengkap pemilik kendaraan</small>
            </div>
            
            <div class="form-group">
                <?php if ($edit_data): ?>
                    <button type="submit" name="update">Update</button>
                    <a href="index.php">Batal</a>
                <?php else: ?>
                    <button type="submit" name="tambah">Tambah</button>
                <?php endif; ?>
            </div>
        </form>
        
        <h2>Daftar Nomor Polisi</h2>
        <table>
            <tr>
                <th>No</th>
                <th>Nomor Polisi</th>
                <th>Nama Pemilik</th>
                <th>Jenis</th>
                <th>Tanggal Input</th>
                <th>Aksi</th>
            </tr>
            <?php if ($result->num_rows > 0): ?>
                <?php $no = 1; ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr class="<?php echo $row['jenis']; ?>">
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $row['nomor']; ?></td>
                        <td><?php echo $row['nama_pemilik']; ?></td>
                        <td><?php echo ucfirst($row['jenis']); ?></td>
                        <td><?php echo $row['tanggal_input']; ?></td>
                        <td>
                            <a href="index.php?edit=<?php echo $row['id']; ?>">Edit</a> | 
                            <a href="index.php?hapus=<?php echo $row['id']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">Tidak ada data nomor polisi</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>

<?php $conn->close(); ?>