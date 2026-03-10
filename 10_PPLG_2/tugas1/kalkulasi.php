<?php
function convert($temperature, $from, $to) {
 if ($from == 'C' and $to == 'F') {
   return ($temperature * 9/5) + 32;} 
 } 
 if ($from == 'F' and $to == 'C') {
   return ($temperature - 32) * 5/9;
 } 
 if ($from == 'C' and $to == 'K') {
   return $temperature + 273.15;
 } 
 if ($from == 'K' and $to == 'C') {
   return $temperature - 273.15;
 } 
 if ($from == 'F' and $to == 'K') {
   return ($temperature - 32) * 5/9 + 273.15;
 } 
 if ($from == 'K' and $to == 'F') {
   return ($temperature - 273.15) * 9/5 + 32;
 }
 if ($from == 'C' and $to == 'R') {
   return $temperature * 4/5;
 }
if (isset($_POST['konversi'])){
    $temperature = $_POST['temperature'];
     if ($temperature == ""){
        $temperature = 0; 
     }
}
if (isset($_POST['from']) and isset($_POST['to'])){
    $from = $_POST['from'];
    $to = $_POST['to'];
}
$result = convert($temperature, $from , $to);
<?php
function convert($temperature, $from, $to) {
 if ($from == 'C' and $to == 'F') {
   return ($temperature * 9/5) + 32;} 
 } 
 if ($from == 'F' and $to == 'C') {
   return ($temperature - 32) * 5/9;
 } 
 if ($from == 'C' and $to == 'K') {
   return $temperature + 273.15;
 } 
 if ($from == 'K' and $to == 'C') {
   return $temperature - 273.15;
 } 
 if ($from == 'F' and $to == 'K') {
   return ($temperature - 32) * 5/9 + 273.15;
 } 
 if ($from == 'K' and $to == 'F') {
   return ($temperature - 273.15) * 9/5 + 32;
 }
 if ($from == 'C' and $to == 'R') {
   return $temperature * 4/5;
 }
if (isset($_POST['konversi'])){
    $temperature = $_POST['temperature'];
     if ($temperature == ""){
        $temperature = 0; 
     }
}
if (isset($_POST['from']) and isset($_POST['to'])){
    $from = $_POST['from'];
    $to = $_POST['to'];
}
 
  echo "hasil konversi suhu adalah : " . $result;
header("location input.php?message=" . $message);
