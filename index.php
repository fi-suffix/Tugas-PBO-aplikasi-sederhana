<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="gaya.css">
</head>
<body>
    <div class="container">
        <div class="Biodata">
        <h1>Buat Biodata</h1>
        <h2>Form Biodata</h2>
        <form action="" method="POST">
            <!-- untuk nama -->
            <label for="nama">Nama Lengkap:</label><br>
            <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap anda" required><br><br>

            <!-- untuk nis -->
            <label for="nis">NIS:</label><br>
            <input type="number" id="nis" name="nis" placeholder="Masukkan NIS anda" required><br><br>

            <!--Untuk Kelamin-->

            <label for="kelamin">Jenis Kelamin:</label><br>
            <div class="radio-group">
                <div>
                    <input type="radio" name="kelamin" id="laki-laki" value="Laki-laki" required>
                    <label for="laki-laki">Laki-laki</label>
                </div>
                <div>
                    <input type="radio" name="kelamin" id="perempuan" value="Perempuan" required>
                    <label for="perempuan">Perempuan</label>
                </div>
            </div>

            <!-- alamat -->
            <label for="alamat">Alamat:</label><br>
            <textarea name="alamat" id="alamat" placeholder="Masukan alamat anda" rows="5" cols="20" required></textarea><br><br>

            <!-- agama -->
            <label for="agama">Agama:</label><br>
            <select name="agama" id="agama" required>
                <option value="">Pilih agama mu</option>
                <option value="Islam">Islam</option>
                <option value="kristen-Katolik">Kristen katolik</option>
                <option value="kristen-Protestan">Kristen protestan</option>
                <option value="hindu">Hindu</option>
                <option value="budha">Budha</option>
                <option value="Konghucu">Konghucu</option>
            </select><br><br>
            <div class="actions">
                <button type="submit" name="submit">Submit</button>
                <button type="reset">Reset</button>
            </div>
        </form>
        </div>

        <!-- ini buat outputnya -->
        <div class="output">
                <h2>Output Data</h2>
                <?php
                if (isset($_POST["submit"])) {
                    $nama = $_POST["nama"];
                    $nis = $_POST["nis"];
                    $kelamin = $_POST["kelamin"];
                    $alamat = $_POST["alamat"];
                    $agama = $_POST["agama"];

                    // nampilin datanya
                    echo "<p><strong>Nama lengkap: </strong>" . htmlspecialchars($nama) . "</p>";
                    echo "<p><strong>NIS: </strong>" . htmlspecialchars($nis) . "</p>";
                    echo "<p><strong>Jenis Kelamin: </strong>" . htmlspecialchars($kelamin) . "</p>";
                    echo "<p><strong>Alamat: </strong>" . htmlspecialchars($alamat) . "</p>";
                    echo "<p><strong>Agama: </strong>" . htmlspecialchars($agama) . "</p>";  
                } else {
                    // data belum disubmit
                    echo "<script>alert('Isi biodata anda!');</script>";
                }
                ?>
            </div>


    </div>
</body>
</html>