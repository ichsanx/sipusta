<?php
// Koneksi database
include_once "library/inc.connection.php";

# UNTUK PAGING (PEMBAGIAN HALAMAN)
$baris	= 50;
$hal 	= isset($_GET['hal']) ? $_GET['hal'] : 1;
$infoSql= "SELECT * FROM buku"; 
$infoQry= mysql_query($infoSql, $koneksidb) or die ("error paging: ".mysql_error());
$jumlah	= mysql_num_rows($infoQry);
$maks	= ceil($jumlah/$baris);
$mulai	= $baris * ($hal-1);  
?>
<table width="700" border="0" cellspacing="1" cellpadding="3">
  <tr>
    <td colspan="2"><h1> DATA BUKU </h1></td>
  </tr>
  <tr>
    <td colspan="2"><a href="?open=Buku-Add" target="_self"><img src="images/btn_add_data.png" height="30" border="0" /></a></td>
  </tr>
  <tr>
    <td colspan="2">&nbsp;</td>
  </tr>
  <tr>
    <td colspan="2">
	<table class="table-list" width="100%" border="0" cellspacing="1" cellpadding="3">
      <tr>
        <td width="4%" bgcolor="#CCCCCC"><strong>No</strong></td>
        <td width="6%" bgcolor="#CCCCCC"><strong>Kode</strong></td>
        <td width="66%" bgcolor="#CCCCCC"><strong>Judul Buku </strong></td>
        <td width="8%" bgcolor="#CCCCCC"><strong>Jumlah</strong></td>
        <td colspan="2" align="center" bgcolor="#CCCCCC"><strong>Tools</strong></td>
      </tr>
	  
	<?php
	// Skrip menampilkan data Buku ke layar
	$mySql = "SELECT * FROM buku  ORDER BY kd_buku ASC LIMIT $mulai, $baris";
	$myQry = mysql_query($mySql, $koneksidb)  or die ("Query salah : ".mysql_error());
	$nomor = $mulai;  
	while ($myData = mysql_fetch_array($myQry)) {
		$nomor++;
		$Kode = $myData['kd_buku'];
	?>

	  <tr>
		<td> <?php echo $nomor; ?> </td>
		<td> <?php echo $myData['kd_buku']; ?> </td>
		<td> <?php echo $myData['judul']; ?> </td>
		<td> <?php echo $myData['jumlah']; ?> </td>
		<td width="8%" align="center"><a href="?open=Buku-Delete&Kode=<?php echo $Kode; ?>" 
					target="_self" onclick="return confirm('YAKIN INGIN MENGHAPUS DATA BUKU INI ... ?')">Delete</a></td>
		<td width="8%" align="center"><a href="?open=Buku-Edit&Kode=<?php echo $Kode; ?>" target="_self">Edit</a></td>
	  </tr>
	<?php } ?> 
    </table></td>
  </tr>
  <tr>
    <td>Jumlah Data :  <?php echo $jumlah; ?> </td>
    <td align="right">Halaman Ke : 
	<?php
	for ($h = 1; $h <= $maks; $h++) {
		echo " <a href='?open=Buku-Data&hal=$h'>$h</a> ";
	}
	?> 
	</td>
  </tr>
</table>
