<?php include 'proses.php'; 
 //mencari sayur yang idnya sama dengan id url 
 $query ="SELECT * FROM sayur WHERE id_sayur=".cek_data("id");
// mamggil fungsi sql 
 $query $data= mysqli_query(db(), $query);
// memanggil data dari perintahnnya 
$x = mysqli_affect_rows($data); ?>
?>
<html>
    <head>

    </head>
    <body>
        <h1>Rubah Sayur</h1>
        <h2>Pastikan nama sayurnya benarrrrr</h2>
        <form action="" method="get">
            <label>Rubah Sayur</label>
            <input type="hidden" name="id" value="<?= cek_data("nama"); ?>">
            <input type="text" name="rubah_sayur" placeholder="<?= cek_data("nama"); ?>" >
            <input type="submit" name="dor" value="rubah">
        </form>
    </body>
</html>