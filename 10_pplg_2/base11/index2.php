<?php include 'setingan.php'; ?>
<html>
    <head>
        <title>zodiak</title>
    </head>
    <body>
        <!-- zodiak  -->
        <!-- aries= 21 maret - 17 april -->
        <!-- taurus= 20 april - 20 mei -->
        <!-- gemini= 21 mei - 20 juni -->
        <!-- cancer= 21 juni - 22 juli -->
        <!-- libra= 23 september - 22 oktober -->
        <!-- scorpio= 23 oktober - 21 november -->
        <!-- sagitarius= 22 november - 21 desember -->
        <!-- capricon= 22 desember - 19 januari -->
        <!-- aquarius= 20 januari - 18 februari -->
        <!-- pisces= 19 febuari - 20 maret -->

        <h1>cek zodiac berdasarkan tanggal dan bulan</h1>
        <h1>zodiac : </h1>
        <hr>
        <form action="" method="get">
            <label>bulan</label>
            <select name="bulan">
                <option value="1">januari</option>
                <option value="2">febuari</option>
                <option value="3">maret</option>
                <option value="4">april</option>
                <option value="5">mei</option>
                <option value="6">juni</option>
                <option value="7">juli</option>
                <option value="8">agustus</option>
                <option value="9">september</option>
                <option value="10">oktober</option>
                <option value="11">november</option>
                <option value="12">decemver</option>
            </select>
            <br>
            <label>tanggal</label>
            <input type="number" name="tanggal">
            <input type="submit" value="cek zodiak">
        </form>
        <a href="index.php">
            <button>Bersihkan</button>
        </a>
    </body>
</html>