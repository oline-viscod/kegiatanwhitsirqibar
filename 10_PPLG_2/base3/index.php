<?php
// cara buat koneksi dari php ke mysql


$data = mysqli_connect(
    "localhost", 
    "root",
    "root",
    "10_PPLG_2"
);

var_dump($data);
?>