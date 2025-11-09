<?php
include_once "library/inc.connection.php";
include_once "library/inc.library.php";

# UNTUK PAGING (PEMBAGIAN HALAMAN)
$baris	= 50;
$hal 	= isset($_GET['hal']) ? $_GET['hal'] : 1;
$infoSql= "SELECT * FROM pengadaan"; 
$infoQry= mysql_query($infoSql, $koneksidb) or die ("error halaman: ".mysql_error());
$jumlah	= mysql_num_rows($infoQry);
$maks	= ceil($jumlah/$baris);
$mulai	= $baris * ($hal-1); 
?>
<h2> LAPORAN DATA PENGADAAN</h2>

<table class="table-list"  width="650" border="0" cellspacing="1" cellpadding="3">
  <tr>
    <td width="20" bgcolor="#CCCCCC"><strong>No</strong></td>
    <td width="45" bgcolor="#CCCCCC"><strong>Kode</strong></td>
    <td width="75" bgcolor="#CCCCCC"><strong>Tanggal</strong></td>
    <td width="433" bgcolor="#CCCCCC"><strong>Judul Buku </strong></td>
    <td width="41" bgcolor="#CCCCCC"><strong>Jumlah</strong></td>
  </tr>
  
<?php
// Skrip menampilkan data Pengadaan ke layar
$mySql = "SELECT pengadaan.*, buku.judul FROM pengadaan 
			LEFT JOIN buku ON pengadaan.kd_buku = buku.kd_buku 
			ORDER BY no_pengadaan ASC LIMIT $mulai, $baris";
$myQry = mysql_query($mySql, $koneksidb)  or die ("Query salah : ".mysql_error());
$nomor = $mulai; 
while ($myData = mysql_fetch_array($myQry)) {
	$nomor++; 
?>

  <tr>
    <td> <?php echo $nomor; ?> </td>
    <td> <?php echo $myData['no_pengadaan']; ?> </td>
    <td> <?php echo IndonesiaTgl($myData['tgl_pengadaan']); ?> </td>
    <td> <?php echo $myData['judul']; ?> </td>
    <td> <?php echo $myData['jumlah']; ?> </td>
  </tr>

<?php } ?>

  <tr>
    <td colspan="3"><strong>Jumlah Data : </strong> <?php echo $jumlah; ?></td>
    <td colspan="2" align="right"><strong>Halaman Ke : </strong>
	<?php
	for ($h = 1; $h <= $maks; $h++) {
		echo " <a href='?open=Laporan-Pengadaan&hal=$h'>$h</a> ";
	}
	?> </td>
  </tr>
</table>
 
