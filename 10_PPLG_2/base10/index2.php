<?php include 'system.php'; ?>
<?php // require =  mau eror mau engga tetep jalan appnya ?>
<html>
<head>
    <title>hm</title>
</head>
<body>
    <h1>Sisi= <?= cek_data("sisi"); ?></h1>
    <h1>Hasil = <?= luas_persegi("sisi"); ?> </h1>
    <form action="" method= "get">
        <label>sisi</label>
        <input type="number" name="sisi">
        <input type="number" name="tinggi">
        <input type="submit" value="kirim">
    </form>
</body>
</html>
