<?php
date_default_timezone_set('Europe/Istanbul');
$host = 'localhost';
$db_adi = 'ariza_takip'; 
$kullanici = 'root';     
$sifre = '';             

try {
    $db = new PDO("mysql:host=$host;dbname=$db_adi;charset=utf8", $kullanici, $sifre);
} catch (PDOException $e) {
    print $e->getMessage();
}
?>