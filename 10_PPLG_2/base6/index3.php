<?php
//function
function box($a){
       echo $a;
}
//$data = parameter mengambil data dari luar 
//apakah sudah ada datanya atau belum
//$_GET[$data] == memanggil data
// daro form dengan method get
function tampil($data){
    if (isset($_GET['data']) == true){
                echo $_GET['data'];
            }else{
                echo "Anda belum memasukan sepatah katapun!";
            }
}
?>
<html>
    <head>
        <title>function</title>
    </head>
    <body>
           <h1>
           <?php tampil('data'); ?>
        </h1>
        <hr>
        <form action="" method="get">
            <label>Masukan Kata</label>
            <input type ="text" name="kata">
            <input type ="submit" value ="kirim">
        <hr>
        </form> 
    </body>
</html>
