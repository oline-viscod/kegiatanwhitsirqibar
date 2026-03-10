<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Konversi suhu=</title>
</head>
<body>
  <form action="kalkulasi.php" method="post">
    <input type="text" name="temperature" value="0">
    <select name="from" id="">
      <option value="C">C</option>
      <option value="F">F</option>
      <option value="K">K</option>
    </select>
    <select name="to" id="to">
      <option value="C">C</option>
      <option value="F">F</option>
      <option value="K">K</option>
    </select>
      <input type="submit" value="Konversi" name="konversi">

  </form>
  <h2>
    <?php 
    if (!empty($_GET['message'])) {
       echo $_GET['message']; 
       } else {
        echo "Hasil Konversi";
       }

  ?>
  </h2>
</body>
</html>