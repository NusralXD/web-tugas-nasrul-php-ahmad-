<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card-container">
        <?php
            include 'config.php';
            $mysql = "SELECT * FROM user";
            $result = mysqli_query($connect, $mysql);
            $no = 1;
            while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <div class="card">
            <div class="card-img">
                <img src="asset/<?= $row['gambar']; ?>" alt="<?= $row['nama']; ?>">
                <div class="episode">#<?= $no++; ?></div>
            </div>
            <div class="card-info">
                <h3><?= $row['nama']; ?></h3>
                <p><?= $row['email']; ?></p>
                <span class="role"><?= $row['role']; ?></span>
            </div>
            <div class="btn-group">
                <button class="btn ubah">Ubah</button>
                <a href="hapus.php?id=<?= $row['UserId']; ?>" ><button class="btn hapus">Hapus</button></a>
            </div>
        </div>
        <?php } ?>
    </div>

</body>
</html>
