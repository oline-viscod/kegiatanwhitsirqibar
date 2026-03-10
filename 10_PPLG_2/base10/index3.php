<?php include 'system.php'; ?>
<?php // require =  mau eror mau engga tetep jalan appnya ?>
<html>
<head>
    <title>Luas Lingkaran</title>
</head>
<body>
    <h1>phi = <?= cek_data("phi"); ?></h1>
    <h1>r= <?= cek_data("r"); ?></h1>
    <form action="" method= "get">
        <label>sisi</label>
        <input type="number" name="phi">
        <input type="number" name="r">
        <input type="submit" value="kirim">
    </form>
</body>
</html>
