<?php include 'system.php'; // include = memasukan file lain ke file ini ?
function cek_data($data){
    // isset = cek apakah datanya sudah di cek
    if(isset($_GET[$data]) == true){
        // NULL = data yang di kirim kosong
        if($_GET[$data] == NULL){
            return 0;

        }else{
            return $_GET[$data];
        }
    }else{
        return 0;
    }
}
function hasil(){
    if (cek_data('+') == "Tambah"){
        return cek_data('angka1') + cek_data('angka2');
    }else if(cek_data('-') == "Kurang"){
        return cek_data("angka1") - cek_data('angka2');
    }
}
function luas_segitiga($alas, $tinggi){
    return 0.5 * cek_data($alas) * cek_data($tinggi);
}
function luas_persegi($sisi){
    return cek_data($sisi) ;
}
function luas_lingkaran($phi,$r){
    return cek_data($phi) * (cek_data($r) * cek_data($r));
}

?>