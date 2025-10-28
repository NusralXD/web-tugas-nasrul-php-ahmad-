<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anime Layout</title>
    <link rel="stylesheet" href="style1.css">
    
</head>
<body>

    <?php
    include ('skripth/header.php');
    ?>
    <div class="main-container">
        <section class="content">
         <?php
         include 'sistem/tabel.php'
         ?>
        </section>
    <aside>
    <div class="sidebar">
        <?php
        include 'sistem/tambah.php'
        ?>   
    </div>
</aside>
    </div>
    <footer>
        <p>&copy; 2025 Animasi. All Rights Reserved.</p>
    </footer>

</body>
</html>
