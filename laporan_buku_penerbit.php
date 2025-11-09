<?php
include_once "library/inc.connection.php";

// Baca variabel dari Form setelah di Post
$kodePenerbit = isset($_POST['cmbPenerbit']) ? $_POST['cmbPenerbit'] : 'Semua'; 

// Membuat filter SQL
if($kodePenerbit=="Semua") {
	//Query #1 (semua data)
	$filterSQL 	= "";
}
else {
	//Query #2 (filter)
	$filterSQL 	= " WHERE buku.kd_penerbit ='$kodePenerbit'";
}

?>
<h2> LAPORAN DATA BUKU PER PENERBIT</h2>
<form action="<?php $_SERVER['PHP_SELF']; ?>" method="post" name="form1" target="_self" id="form1">
  <table width="450" border="0" cellspacing="1" cellpadding="3">
    <tr>
      <td colspan="2" bgcolor="#CCCCCC"><strong>FILTER DATA </strong></td>
    </tr>
    <tr>
      <td width="84"><strong>Penerbit</strong></td>
      <td width="301">: 
        <select name="cmbPenerbit">
		<option value="Semua">....</option>
		<?php
		// Skrip menampilkan data Penerbit ke dalam  List/Menu 
		$bacaSql = "SELECT * FROM penerbit ORDER BY kd_penerbit";
		$bacaQry = mysql_query($bacaSql, $koneksidb) or die ("Gagal Query".mysql_error());
		while ($bacaData = mysql_fetch_array($bacaQry)) {
			if ($bacaData['kd_penerbit'] == $dataPenerbit) {
				$cek = " selected";
			} else { $cek=""; }
			
			echo "<option value='$bacaData[kd_penerbit]' $cek> $bacaData[nm_penerbit]</option>";
		}
		?>
		</select>
      <input name="btnPilih" type="submit" id="btnPilih" value="Pilih" />      </td>
    </tr>
  </table>
</form>
<table width="700" border="0" cellspacing="1" cellpadding="3">
  <tr>
    <td width="20" bgcolor="#CCCCCC"><strong>No</strong></td>
    <td width="40" bgcolor="#CCCCCC"><strong>Kode</strong></td>
    <td width="387" bgcolor="#CCCCCC"><strong>Judul Buku </strong></td>
    <td width="176" bgcolor="#CCCCCC"><strong>Pengarang</strong></td>
    <td width="41" bgcolor="#CCCCCC"><strong>Jumlah</strong></td>
  </tr>
  
<?php
// Skrip menampilkan data Buku
$mySql 	= "SELECT * FROM buku $filterSQL ORDER BY kd_buku ASC";
$myQry 	= mysql_query($mySql, $koneksidb)  or die ("Query  salah : ".mysql_error());
$nomor  = 0; 
while ($myData = mysql_fetch_array($myQry)) {
	$nomor++;
?>

  <tr>
    <td> <?php echo $nomor; ?> </td>
    <td> <?php echo $myData['kd_buku']; ?> </td>
    <td> <?php echo $myData['judul']; ?> </td>
    <td> <?php echo $myData['pengarang']; ?> </td>
    <td> <?php echo $myData['jumlah']; ?> </td>
  </tr>
  
<?php } ?>

</table>
