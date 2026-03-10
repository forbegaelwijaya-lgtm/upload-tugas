<?php include 'proses.php';
if (cek_data_get("status") == "imigran"){
    echo "
    <script>
    alert('IMIGRAN GELAP JANGAN MASUK!')
    </script>
    ";
}
?>
<html>
    <head>
        <title>login dan Register menggunakan mysql</title>
    </head>     
    <body>
        <h1>Login</h1>
        <form action="" method="post">
            <label for="">Username</label>
            <input type="text" name="user">
            <br>
            <label for="">Password</label>
            <input type="password" name="pass">
            <br>
            <input type="submit" name="dor" value="Login">
        </form>
        <h2>Tidak ada akun?<a href="register.php">Klik Disini!</a></h2>
    </body>
</html>
