<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Belajar form</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="login">
            <center><h1 class="judul">Form Memesan</h1></center>
            <form action="cekpesan.php" method="post">
                <p>
                <label>Masukan Nama:</label>
                <input type="text" name="nama" class="form_memesan" placeholder="Nama">
                </p>
                <p>
                <label>kelas:</label>
                <input type="text" name="kelas" class="form_memesan" placeholder="kelas">
                </p>
                <p>
                <label>Sekolah:</label>
                <input type="text" name="sekolah" class="form_memesan" placeholder="sekolah">
                </p>
                <p>
                <label>kopi:</label>
                <input type="text" name="kopi" class="form_memesan" placeholder="kopi">
                </p>
                <p>
                <label>Pesanan:</label>
                <input type="text" name="pesanan" class="form_memesan" placeholder="Pesanan">
                </p>
                <input type="submit" class="tombol_kirim" value="kirim">
            </form>
       </div>
    </body>
</html>