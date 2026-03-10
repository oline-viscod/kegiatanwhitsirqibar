<?php

function cek_data($data){
    if(isset($_GET[$data]) == true){
        if($_GET[$data] == NULL){
            return "tombol sudah di klik tapi anda belum mengisi";
        }else{
            return $_GET[$data];
        }
    } else{
        return "anda belum mengisi dan klik tombol";
    }
}
?>
<html>
    <head>
        <title>Calkulator</title>
</head>
<h1><?php echo cek_data('angka1'); ?></h1>
<hr>
     <body>
        <form action="" method="get">
            <label>Angka Pertama</label>
            <input type="number" name="angka1">
            <input type="submit" value="Cek angka">
        </form>
   </body>
</html>