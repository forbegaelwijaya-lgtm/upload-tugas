<?php include 'system.php'; //include = mencegah app jalan jika error?>
<?php //require = mau errorr atau ngga tetep jalan appnya?>
<html>
    <head>
        <title>Luas Lingkaran</title>
    </head>
    <body>
        <h1>jari-jari = <?= cek_data("jari"); ?></h1>
        <h1>Hasil = <?= luas_lingkaran("jari"); ?></h1>
        <hr>
        <form action="" method="get">
            <label>ruas</label>
            <input type="number" name="jari">
            <input type="submit" value="Hasil">
        </form>
    </body>
</html>