<?php include 'system.php'; // include = memasukan file lain ke file ini ?>
<html>
<head>
    <title>hm</title>
</head>
<body>
    <h1>Alas = <?= cek_data("alas"); ?></h1>
    <h1>Tinggi = <?= cek_data("tinggi"); ?> </h1>
    <h1>Hasil = <?= luas_segitiga("alas","tinggi"); ?> </h1>
    <form action="" method= "get">
        <label>alas</label>
        <input type="number" name="alas">
        <label>tinggi</label>
        <input type="number" name="tinggi">
        <input type="submit" value="kirim">
    </form>
</body>
</html>







