<?php
include_once "library/inc.connection.php";

// Baca variabel dari Form setelah di Post
$kodeKategori = isset($_POST['cmbKategori']) ? $_POST['cmbKategori'] : 'Semua'; 

// Membuat filter SQL 
if($kodeKategori=="Semua") {
	//Query #1 (semua data)
	$filterSQL 	= "";
}
else {
	//Query #2 (filter)
	$filterSQL 	= " WHERE buku.kd_kategori ='$kodeKategori'";
}

?>
<h2> LAPORAN DATA BUKU PER KATEGORI </h2>
<form action="<?php $_SERVER['PHP_SELF']; ?>" method="post" name="form1" target="_self" id="form1">
  <table class="table-list" width="450" border="0" cellspacing="1" cellpadding="3">
    <tr>
      <td colspan="2" bgcolor="#CCCCCC"><strong>FILTER DATA </strong></td>
    </tr>
    <tr>
      <td width="84"><strong>Kategori</strong></td>
      <td width="301">: 
        <select name="cmbKategori" id="cmbKategori">
		<option value="Semua">....</option>
		<?php
		// Skrip menampilkan data kategori ke dalam  List/Menu 
		$bacaSql = "SELECT * FROM kategori ORDER BY kd_kategori";
		$bacaQry = mysql_query($bacaSql, $koneksidb) or die ("Gagal Query".mysql_error());
		while ($bacaData = mysql_fetch_array($bacaQry)) {
			if ($bacaData['kd_kategori'] == $kodeKategori) {
				$cek = " selected";
			} else { $cek=""; }
			
			echo "<option value='$bacaData[kd_kategori]' $cek> $bacaData[nm_kategori]</option>";
		}
		?>
		</select>
      <input name="btnPilih" type="submit" id="btnPilih" value="Pilih" />      </td>
    </tr>
  </table>
</form>
<table class="table-list" width="700" border="0" cellspacing="1" cellpadding="3">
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
