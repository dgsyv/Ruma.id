<?php 
include 'koneksi.php';

function upload() {
    $namaFile = $_FILES['foto']['name'];
    $error = $_FILES['foto']['error'];
    $tmpName = $_FILES['foto']['tmp_name'];

    // cek apakah tidak ada gambar yang diupload
    if($error === 4) {
        echo "
            <script>
                alert('Gambar Harus Diisi');
                window.location = 'categories-tambah.php';
            </script>
        ";

        return false;
    }

    // cek apakah yang diupload adalah gambar
    $ekstentiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = explode('.', $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));

    if(!in_array($ekstensiGambar, $ekstentiGambarValid)) {
        echo "
            <script>
                alert('File Harus Berupa Gambar');
                window.location = 'kategori-tambah.php';
            </script>
        ";

        return null;
    }

    // lolos pengecekan, upload gambar
    $namaFileBaru = uniqid();
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiGambar;

    $oke =  move_uploaded_file($tmpName, 'aset/' . $namaFileBaru);
    return $namaFileBaru;

}

if(isset($_POST['simpan'])) {
    $kategori = $_POST['Kategori'];
    $Harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $foto = upload();

    if(!$foto) {
        return false;
    }
    var_dump($foto, $kategori, $Harga, $deskripsi);

    $sql = "INSERT INTO tb_kategori VALUES(NULL, '$foto', '$kategori', '$Harga','$deskripsi')";

    if(empty($kategori) || empty($Harga)|| empty($deskripsi)) {
        // echo "
        //     <script>
        //         alert('Pastikan Anda Mengisi Semua Data');
        //         window.location = 'kategori-tambah.php';
        //     </script>
        // ";
    }elseif(mysqli_query($koneksi, $sql)) {
        echo "
            <script>
                alert('Data Categories Berhasil Ditambahkan');
                window.location = 'kategori.php'
            </script>
        ";
    }else {
        echo "
            <script>
                alert('Terjadi Kesalahan');
                window.location = 'kategori-tambah.php'
            </script>
        ";
    }
}elseif(isset($_POST['edit'])) {
    $id         = $_POST['id'];
    $kategori = $_POST['kategori'];
    $Harga      = $_POST['Harga'];
    $deskripsi = $_POST['deskripsi'];
    $photoLama = $_POST['photoLama'];

    // cek apakah user pilih gambar atau tidak
    if($_FILES['foto']['error']) {
        $foto = $photoLama;
    }else {
        // foto lama akan dihapus dan diganti foto baru
        unlink('aset/' . $photoLama);
        $foto = upload();
    }

    $sql = "UPDATE tb_kategori SET 
            foto = '$footo',
            kategori = '$kategori',
            Harga = '$Harga',
            deskripsi = '$deskripsi'
            WHERE id = $id 
            ";

    if(mysqli_query($koneksi, $sql)) {
        echo "
            <script>
                alert('Data kategori Berhasil Diubah');
                window.location = 'ketegori.php';
            </script>
        ";
    }else {
        echo "
            <script>
                alert('Terjadi Kesalahan');
                window.location = 'kategori-edit.php';
            </script>
        ";
    }
}elseif(isset($_POST['hapus'])) {
    $id = $_POST['id'];

    // hapus gambar
    $sql = "SELECT * FROM tb_kategori WHERE id = $id";
    $result = mysqli_query($koneksi, $sql);
    $row = mysqli_fetch_assoc($result);
    $photo = $row['foto'];
    unlink('aset/' . $photo);
    

    $sql = "DELETE FROM tb_kategori WHERE id = $id";
    if(mysqli_query($koneksi, $sql)) {
        echo "
            <script>
                alert('Data Categories Berhasil Dihapus');
                window.location = 'Kategori.php';
            </script>
        ";
    }else {
        echo "
            <script>
                alert('Data Categories Gagal Dihapus');
                window.location = 'kategori.php';
            </script>
        ";
    }
}else {
    header('location: kategori.php');
}
?>