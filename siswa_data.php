<?php
// Koneksi database
include_once "library/inc.connection.php"; 

# UNTUK PAGING (PEMBAGIAN HALAMAN)
$baris	= 50;
$hal 	= isset($_GET['hal']) ? $_GET['hal'] : 1;
$pageSql= "SELECT * FROM siswa"; 
$pageQry= mysql_query($pageSql, $koneksidb) or die ("error halaman: ".mysql_error());
$jumlah	= mysql_num_rows($pageQry);
$maks	= ceil($jumlah/$baris);
$mulai	= $baris * ($hal-1); 
?>
<table width="700" border="0" cellspacing="1" cellpadding="3">
  <tr>
    <td colspan="2"><h1> DATA SISWA </h1></td>
  </tr>
  <tr>
    <td colspan="2"><a href="?open=Siswa-Add" target="_self"><img src="images/btn_add_data.png" height="30" border="0" /></a></td>
  </tr>
  <tr>
    <td colspan="2">&nbsp;</td>
  </tr>
  <tr>
    <td colspan="2"><table class="table-list" width="100%" border="0" cellspacing="1" cellpadding="3">
      <tr>
        <td width="4%" bgcolor="#CCCCCC"><strong>No</strong></td>
        <td width="8%" bgcolor="#CCCCCC"><strong>Kode</strong></td>
        <td width="14%" bgcolor="#CCCCCC"><strong>NISN</strong></td>
        <td width="55%" bgcolor="#CCCCCC"><strong>Nama Siswa </strong></td>
        <td width="5%" bgcolor="#CCCCCC"><strong>L/P</strong></td>
        <td colspan="2" align="center" bgcolor="#CCCCCC"><strong>Tools</strong></td>
        </tr>
		
	<?php
	// Skrip menampilkan data Siswa ke layar
	$mySql = "SELECT * FROM siswa ORDER BY kd_siswa ASC LIMIT $mulai, $baris";
	$myQry = mysql_query($mySql, $koneksidb)  or die ("Query salah : ".mysql_error());
	$nomor = $mulai; 
	while ($myData = mysql_fetch_array($myQry)) {
		$nomor++;
		$Kode = $myData['kd_siswa'];
	?>
	
	  <tr>
		<td> <?php echo $nomor; ?> </td>
		<td> <?php echo $myData['kd_siswa']; ?> </td>
		<td> <?php echo $myData['nisn']; ?> </td>
		<td> <?php echo $myData['nm_siswa']; ?> </td>
		<td> <?php echo $myData['kelamin']; ?> </td>
		<td width="7%"><a href="?open=Siswa-Delete&Kode=<?php echo $Kode; ?>" target="_self" alt="Delete Data" 
					onclick="return confirm('YAKIN AKAN MENGHAPUS DATA SISWA INI ... ?')">Delete</a></td>
		<td width="7%"><a href="?open=Siswa-Edit&Kode=<?php echo $Kode; ?>" target="_self">Edit</a></td>
	  </tr>
		  
	<?php } ?> 
    </table></td>
  </tr>
  <tr>
    <td width="317">Jumlah Data : <?php echo $jumlah; ?></td>
    <td width="368" align="right">
	Halaman Ke : 
	<?php
	for ($h = 1; $h <= $maks; $h++) {
		echo " <a href='?open=Siswa-Data&hal=$h'>$h</a> ";
	}
	?></td>
  </tr>
</table>
