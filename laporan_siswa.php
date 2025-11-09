<?php
include_once "library/inc.connection.php";

# UNTUK PAGING (PEMBAGIAN HALAMAN)
$baris	= 50;
$hal 	= isset($_GET['hal']) ? $_GET['hal'] : 1;
$infoSql= "SELECT * FROM siswa"; 
$infoQry= mysql_query($infoSql, $koneksidb) or die ("error halaman: ".mysql_error());
$jumlah	= mysql_num_rows($infoQry);
$maks	= ceil($jumlah/$baris);
$mulai	= $baris * ($hal-1); 
?>
<h2> LAPORAN DATA SISWA </h2>

<table class="table-list" width="650" border="0" cellspacing="1" cellpadding="3">
  <tr>
    <td width="22" bgcolor="#CCCCCC"><strong>No</strong></td>
    <td width="44" bgcolor="#CCCCCC"><strong>Kode</strong></td>
    <td width="70" bgcolor="#CCCCCC"><strong>NIS</strong></td>
    <td width="306" bgcolor="#CCCCCC"><strong>Nama Siswa </strong></td>
    <td width="35" bgcolor="#CCCCCC"><strong>L/P</strong></td>
    <td width="130" bgcolor="#CCCCCC"><strong>No. Telepon </strong></td>
  </tr>
  
<?php
// Skrip menampilkan data Siswa
$mySql 	= "SELECT * FROM siswa ORDER BY kd_siswa ASC LIMIT $mulai, $baris";
$myQry 	= mysql_query($mySql, $koneksidb)  or die ("Query  salah : ".mysql_error());
$nomor  = $mulai; 
while ($myData = mysql_fetch_array($myQry)) {
	$nomor++;
?>

  <tr>
	<td> <?php echo $nomor; ?> </td>
	<td> <?php echo $myData['kd_siswa']; ?> </td>
	<td> <?php echo $myData['nisn']; ?> </td>
	<td> <?php echo $myData['nm_siswa']; ?> </td>
	<td> <?php echo $myData['kelamin']; ?> </td>
	<td> <?php echo $myData['no_telepon']; ?> </td>
  </tr>
  
<?php } ?>

  <tr>
    <td colspan="3"><strong>Jumlah Data : </strong> <?php echo $jumlah; ?></td>
    <td colspan="3" align="right"><strong>Halaman Ke : </strong>
	<?php
	for ($h = 1; $h <= $maks; $h++) {
		echo " <a href='?open=Laporan-Siswa&hal=$h'>$h</a> ";
	}
	?>
	</td>
  </tr>
</table>
