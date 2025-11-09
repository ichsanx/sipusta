<?php
include_once "library/inc.connection.php";

# UNTUK PAGING (PEMBAGIAN HALAMAN)
$baris		= 50;
$hal 		= isset($_GET['hal']) ? $_GET['hal'] : 1;
$barisSql	= "SELECT * FROM pengadaan";
$barisQry	= mysql_query($barisSql, $koneksidb) or die ("error paging: ".mysql_error());
$jumlah		= mysql_num_rows($barisQry);
$maks		= ceil($jumlah/$baris);
$mulai		= $baris * ($hal-1); 
?>
<table width="700" border="0" cellspacing="1" cellpadding="3">
  <tr>
    <td colspan="2"><h1>DATA PENGADAAN</h1></td>
  </tr>
  <tr>
    <td colspan="2"><a href="?open=Pengadaan-Add" target="_self"><img src="images/btn_add_data.png" height="30" border="0" /></a></td>
  </tr>
  <tr>
    <td colspan="2">&nbsp;</td>
  </tr>
  <tr>
    <td colspan="2"><table class="table-list" width="100%" border="0" cellspacing="1" cellpadding="3">
      <tr>
        <td width="4%" bgcolor="#CCCCCC"><strong>No</strong></td>
        <td width="6%" bgcolor="#CCCCCC"><strong>Kode</strong></td>
        <td width="11%" bgcolor="#CCCCCC"><strong>Tanggal</strong></td>
        <td width="58%" bgcolor="#CCCCCC"><strong>Judul Buku </strong></td>
        <td width="7%" bgcolor="#CCCCCC"><strong>Jumlah</strong></td>
        <td colspan="2" align="center" bgcolor="#CCCCCC"><strong>Tools</strong></td>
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
		$Kode = $myData['no_pengadaan']; 
	?>

	  <tr>
		<td> <?php echo $nomor; ?> </td>
		<td> <?php echo $myData['no_pengadaan']; ?> </td>
		<td> <?php echo IndonesiaTgl($myData['tgl_pengadaan']); ?> </td>
		<td> <?php echo $myData['judul']; ?> </td>
		<td> <?php echo $myData['jumlah']; ?> </td>
		<td width="7%"><a href="?open=Pengadaan-Delete&Kode=<?php echo $Kode; ?>" target="_self">Delete</a></td>
		<td width="7%"><a href="?open=Pengadaan-Edit&Kode=<?php echo $Kode; ?>" target="_self">Edit</a></td>
	  </tr>
	<?php } ?>
    </table></td>
  </tr>
  <tr>
    <td width="348">Jumlah Data : <?php echo $jumlah; ?></td>
    <td width="337" align="right">Halaman Ke : 
	<?php
	for ($h = 1; $h <= $maks; $h++) {
		echo " <a href='?open=Pengadaan-Data&hal=$h'>$h</a> ";
	}
	?></td>
  </tr>
</table>
