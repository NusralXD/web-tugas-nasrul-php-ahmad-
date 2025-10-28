<?php
    include 'config.php';
    if(isset($_POST['submit'])){
        $nama = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $role = $_POST['role'];

        $gambar = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];
        

        $mysql = "INSERT INTO user (nama, email, password, gambar, role) values ('$nama', '$email', '$password', '$gambar', '$role')";
        
        $upload = "asset/".$gambar;
        move_uploaded_file($tmp, $upload);
        
        mysqli_query($connect, $mysql);
        header("Location: tes.php");
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
  .form-input div {
        margin-bottom: 1.5rem;
    }
    .form-input label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: bold;
        color: #00fff2ff;
        font-size: 1rem;
        
    }
    .form-input input {
        width: 100%;
        padding: 12px;
        border: 2px solid #00fff2ff;
        border-radius: 8px;
        font-size: 1rem;
        color:#00fff2ff;
        transition: border-color 0.3s;
        box-sizing: border-box;
        background: #303033ff;
    }
    .form-input button {
        width: 100%;
        padding: 14px;
        background: linear-gradient(45deg, #4CAF50, #45a049);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 1.1rem;
        font-weight: bold;
        cursor: pointer;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .form-input button:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }
</style>
<body>
     <div class="a1">
            <div class="a2" >
                
                <form method="post" action="tes.php" class="form-input" enctype="multipart/form-data">
                    <div style="margin-bottom: 1.5rem;">
                        <label for="username" >👤 Nama</label>
                        <input type="text" id="username" name="username" required placeholder="Masukkan nama lengkap">
                    </div>
                    <div style="margin-bottom: 1.5rem;">
                        <label for="email" >📧 Email</label>
                        <input type="email" id="email" name="email" required placeholder="Masukkan alamat email" >
                    </div>
                    <div style="margin-bottom: 1.5rem;">
                        <label for="password" >🔒 Password</label>
                        <input type="password" id="password" name="password" required placeholder="Masukkan password" >
                    </div>
                    <div style="margin-bottom: 2rem;">
                        <label for="role">👥 Role</label>
                        <input type="text" id="role" name="role" required placeholder="Masukkan role pengguna" >
                    </div>
                    <div>
                        <label >gambar</label>
                        <input type="file" name="gambar" id="gambar" required>
                    </div>
                    <button type="submit" name="submit" >➕ Tambahkan</button>
                </form>
            </div>
        </div>
</body>
</html>
  