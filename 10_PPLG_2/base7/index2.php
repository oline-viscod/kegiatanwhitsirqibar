<?php
function cek_data($data){
    if (isset($_POST[$data])){
        return $_POST[$data];
    } else {
        return "";
    }
}
//jika isset sudah benar  maka
    //kembalikan nilainya 
    //lainnya, jembalikan sebelum umurnya 

$umur = cek_data("umur");
?> 
<html>
    <head>
        <title>cek umur</title>
</head>
        <body>
            <form action="" method="post">
                <label>umur</label>
                <input type="number" name="umur">
                <input type="submit" value="cek umur">
            </form>

            <?php
             if (isset($_POST['umur'])){
            if($umur >=16){
                echo "sudah cukup untuk dewasa";
            }else{
                echo "belum cukup umur";
            }
        }
            ?>
        </body>
</html>
       





 