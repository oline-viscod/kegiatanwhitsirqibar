<?php 'setingan.php'?>

<html>
    <head>
        <title>Zodiak</title>
    </head>
    <body>
        <!-- taruh urutan zodiak -->
        <h1>Cek zodiak berdasaekan tanggal dan bulan</h1>
        <h1>Zodiak : </h1>
        <hr></hr>
        <form action="" method="get">
            <label>Bulan</label>
            <select name="bulan"></select>
            <option value="1">Januari</option>
            <option value="2">Februari</option>
            <option value="3">Maret</option>
            <option value="4">April</option>
            <option value="5">Mei</option>
            <option value="6">Juni</option>
            <option value="7">Juli</option>
            <option value="8">Agustus</option>
            <option value="9">September</option>
            <option value="10">Oktober</option>
            <option value="11">November</option>
            <option value="12">Desember</option>
        </select>
        <br>
        <label>Tanggal</label>
        <input type="number" name="tanggal">
        <input type="submit" value="cekzodiak">
        <br>
</br>
        </form>
        <a href="index.php">
    </body>
</html>
