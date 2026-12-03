<?php
$mysql_user="root";
$mysql_password="";
$mysql_database="persediaan";
$mysql_host="localhost";
$koneksi_db = mysql_connect($mysql_host, $mysql_user, $mysql_password);
mysql_select_db($mysql_database, $koneksi_db);  

define( 'VALIDASI', 1 );
define("nama_aplikasi","SISTEM KELUAR MASUK BARANG");
define("nama_perusahaan","PT SAPTA SARI TAMA");
define("alamat_perusahaan","Jalan raya kiajurum no.30 serang-banten");
define("nama_pimpinan","LASMINTO");

error_reporting(E_STRICT  | ~E_NOTICE);

include('fungsi.php');

?>
