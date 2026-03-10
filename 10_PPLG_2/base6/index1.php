<?php
//fungsi nama(paramneter)
//parameter bisa di gunakan berkali2 atauu di gunakan lebiih dri seklali 

function best_moment(){
echo "qtime sama dia";
}
function best_of_month($bulan){
    echo $bulan, "adalah  bulan terbaiku";
}
function tambah($a, $b){
    echo $a, " + ", $b, " = ", ($a + $b);
}
?>

<html>
   <head>
     <title>function ajah</title>
</head>
    <body>
        <h1><?php best_moment(); ?></h1>
        <h1><?php best_of_month("maret "); ?></h1>
        <h2><?php tambah(10 , 10); ?></h2>
</body>
</html>


