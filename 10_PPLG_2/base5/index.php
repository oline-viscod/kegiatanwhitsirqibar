<?php
//include = ambil file php , dari mulai variable 
//sampai outputnya 

include 'db.php';
$data = mysqli_query(
        $db_connect,
        "SELECT * FROM jadwal"
);
?>
<html>
    <head>
        <title>GURU KU</title>
    <body>
        <h1>Daftar Guru</h1>
                <table border=1></table>
                <tr>
                    <th>No</th>
                    <th>Matpel</th>
                    <th>Nama Guru</th>
                    <th>hari</th>

                </tr>
            <?php
            foreach($data as $x){
            ?>
            <tr>
                <td><?=$x["no"] ?></td>
                <td><?=$x["mata_pelajaran"] ?></td>
                <td><?=$x["nama_guru"] ?></td>
                <td><?=$x["Hari"] ?></td>
            
            </tr>
            <?php
};
    </body>
</html>