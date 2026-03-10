<?php

function cek_data($data){
    if(isset($_GET[$data]) == true){
        if($_GET[$data] == NULL){
            return "tombol sudah di klik, tapi anda belum isi"
        }else{
            return $_GET[$data];
        }
    }else{
        return "anda belum mengisi dan klik tombol";
    }
}

?>

<html>
    <heAD>
        <title>kalkulator</title>
    </heAD>
    <body>
        <h1><?php echo cek_data('angka1'); ?></h1>
        <hr>
        <form action="" method="get">
            <label>angka pertama</label>
        <input type="number" name="angka1">
        <input type="submit" value="cek angka">
        </form>
    </body>
</html>