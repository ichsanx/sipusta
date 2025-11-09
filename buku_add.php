<?php
// Koneksi database
include_once "library/inc.connection.php";

# SKRIP TOMBOL SIMPAN DIKLIK
if(isset($_POST['btnSimpan'])){
	# SKRIP BACA DATA FORM
	$txtJudul		= $_POST['txtJudul'];
	$txtIsbn		= $_POST['txtIsbn'];
	$txtPengarang	= $_POST['txtPengarang'];
	$txtHalaman		= $_POST['txtHalaman'];
	$txtJumlah		= $_POST['txtJumlah'];
	$txtTahun		= $_POST['txtTahun'];
	$txtSinopsis	= $_POST['txtSinopsis'];
	$cmbKategori	= $_POST['cmbKategori'];
	$cmbPenerbit	= $_POST['cmbPenerbit'];
	
	# SKRIP VALIDASI FORM
	$pesanError = array();
	if (trim($txtJudul)=="") {
		$pesanError[] = "Data <b>Judul Buku</b> tidak boleh kosong, harus dilengkapi !";		
	}
	if (trim($txtIsbn)=="") {
		$pesanError[] = "Data <b>ISBN</b> tidak boleh kosong, bisa diisi - untuk mengosongkan !";		
	}
	if (trim($txtPengarang)=="") {
		$pesanError[] = "Data <b>Pengarang</b> tidak boleh kosong, bisa diisi - untuk mengosongkan !";		
	}
	if (trim($txtHalaman)=="" or ! is_numeric(trim($txtHalaman))) {
		$pesanError[] = "Data <b>Tebal Halaman</b> masih kosong, harus diisi angka !";
	}
	if (trim($txtJumlah)=="" or ! is_numeric(trim($txtJumlah))) {
		$pesanError[] = "Data <b>Jumlah Koleksi</b> masih kosong, harus diisi angka !";		
	}
	if (trim($txtTahun)=="" or ! is_numeric(trim($txtTahun))) {
		$pesanError[] = "Data <b>Tahun Terbit </b> masih kosong, harus diisi angka !";		
	}
	if (trim($txtSinopsis)=="") {
		$pesanError[] = "Data <b>Sinopsis</b> tidak boleh kosong, bisa diisi - untuk mengosongkan !";		
	}
	if (trim($cmbPenerbit)=="Kosong") {
		$pesanError[] = "Data <b>Penerbit</b> belum ada yang dipilih, silahkan pilih dulu !";		
	}
	if (trim($cmbKategori)=="Kosong") {
		$pesanError[] = "Data <b>Kategori</b> belum ada yang dipilih, silahkan pilih dulu !";		
	}
	
	# SKRIP MENAMPILKAN ERROR
	if (count($pesanError)>=1 ){
		echo "<div class='mssgBox'>";
		echo "<img src='images/attention.png'> <br><hr>";
			$noPesan=0;
			foreach ($pesanError as $indeks=>$pesan_tampil) { 
			$noPesan++;
				echo "&nbsp;&nbsp; $noPesan. $pesan_tampil<br>";	
			} 
		echo "</div> <br>"; 
	}
	else {
		# JIKA TIDAK ERROR, SIMPAN DATA KEDATABASE
		// Membuat Kode Buku baru
		$kodeBaru	= buatKode("buku", "B");
		
		# SKRIP UPLOAD FILE FOTO
		# Skrip membaca file gambar
		if (! empty($_FILES['txtNamaFile']['tmp_name'])) {
			// Simpan gambar
			$nama_file = $_FILES['txtNamaFile']['name'];
			$nama_file = stripslashes($nama_file);
			$nama_file = str_replace("'","",$nama_file);
			
			// Mengkopi file gambar ke folder tujuan
			$nama_file = $kodeBaru.".".$nama_file;
			copy($_FILES['txtNamaFile']['tmp_name'],"foto/buku/".$nama_file);
		}
		else {
			$nama_file = "";
		}
		
		// Skrip menyimpan data ke tabel buku
		$mySql	= "INSERT INTO buku (kd_buku, judul, isbn, pengarang, halaman, jumlah, th_terbit, gambar, sinopsis, kd_penerbit, kd_kategori) 
						VALUES ('$kodeBaru', 
								'$txtJudul', 
								'$txtIsbn', 
								'$txtPengarang',
								'$txtHalaman',
								'$txtJumlah',
								'$txtTahun',
								'$nama_file',
								'$txtSinopsis',
								'$cmbPenerbit',
								'$cmbKategori')";
		$myQry	= mysql_query($mySql, $koneksidb) or die ("Gagal query".mysql_error());
		if($myQry){
			echo "<meta http-equiv='refresh' content='0; url=?open=Buku-Add'>";
		}
		exit;			
	}		
}

# VARIABEL DATA UNTUK KOTAK FORM
$dataKode		= buatKode("buku", "B");
$dataJudul		= isset($_POST['txtJudul']) ? $_POST['txtJudul'] : '';
$dataIsbn		= isset($_POST['txtIsbn']) ? $_POST['txtIsbn'] : '';
$dataPengarang	= isset($_POST['txtPengarang']) ? $_POST['txtPengarang'] : '';
$dataHalaman	= isset($_POST['txtHalaman']) ? $_POST['txtHalaman'] : '';
$dataJumlah		= isset($_POST['txtJumlah']) ? $_POST['txtJumlah'] : '';
$dataTahun		= isset($_POST['txtTahun']) ? $_POST['txtTahun'] : '';
$dataSinopsis	= isset($_POST['txtSinopsis']) ? $_POST['txtSinopsis'] : '';
$dataPenerbit	= isset($_POST['cmbPenerbit']) ? $_POST['cmbPenerbit'] : '';
$dataKategori	= isset($_POST['cmbKategori']) ? $_POST['cmbKategori'] : '';
?>
<form action="<?php $_SERVER['PHP_SELF']; ?>" method="post" enctype="multipart/form-data" name="form1" target="_self" id="form1">
  <table class="table-list" width="700" border="0" cellspacing="1" cellpadding="3">
    <tr>
      <td colspan="3" bgcolor="#CCCCCC"><strong>TAMBAH DATA BUKU </strong></td>
    </tr>
    <tr>
      <td width="17%">Kode</td>
      <td width="1%">:</td>
      <td width="82%"><input name="textfield" value="<?php echo $dataKode; ?>" size="14" maxlength="10" readonly="readonly"/></td>
    </tr>
    <tr>
      <td>Judul Buku </td>
      <td>:</td>
      <td><input name="txtJudul" value="<?php echo $dataJudul; ?>" size="70" maxlength="100" /></td>
    </tr>
    <tr>
      <td>ISBN</td>
      <td>:</td>
      <td><input name="txtIsbn" id="txtIsbn" value="<?php echo $dataIsbn; ?>" size="40" maxlength="40" /></td>
    </tr>
    <tr>
      <td>Pengarang</td>
      <td>:</td>
      <td><input name="txtPengarang" value="<?php echo $dataPengarang; ?>" size="70" maxlength="100" /></td>
    </tr>
    <tr>
      <td>Halaman</td>
      <td>:</td>
      <td><input name="txtHalaman" value="<?php echo $dataHalaman; ?>" size="10" maxlength="4"/></td>
    </tr>
    <tr>
      <td>Jumlah</td>
      <td>:</td>
      <td><input name="txtJumlah" value="<?php echo $dataJumlah; ?>" size="10" maxlength="4"/></td>
    </tr>
    <tr>
      <td>Tahun Terbit</td>
      <td>:</td>
      <td><input name="txtTahun" value="<?php echo $dataTahun; ?>" size="10" maxlength="4"/></td>
    </tr>
    <tr>
      <td>Gambar</td>
      <td>:</td>
      <td><input name="txtNamaFile" type="file" id="txtNamaFile" size="40" /></td>
    </tr>
    <tr>
      <td>Sinopsis</td>
      <td>:</td>
      <td><textarea name="txtSinopsis" cols="50" rows="3"><?php echo $dataSinopsis; ?></textarea></td>
    </tr>
    <tr>
      <td>Penerbit</td>
      <td>:</td>
      <td> 
	<select name="cmbPenerbit">
		<option value="Kosong">....</option>
		<?php
		// Skrip menampilkan data Penerbit ke dalam List/Menu 
		$bacaSql = "SELECT * FROM penerbit ORDER BY kd_penerbit";
		$bacaQry = mysql_query($bacaSql, $koneksidb) or die ("Gagal Query".mysql_error());
		while ($bacaData = mysql_fetch_array($bacaQry)) {
			if ($bacaData['kd_penerbit'] == $dataPenerbit) {
				$cek = " selected";
			} else { $cek=""; }
			
			echo "<option value='$bacaData[kd_penerbit]' $cek> $bacaData[nm_penerbit] </option>";
		}
		?>
	</select>
      </td>
    </tr>
    <tr>
      <td>Kategori</td>
      <td>:</td>
      <td>
	<select name="cmbKategori">
	<option value="Kosong">....</option>
	<?php
	// Skrip menampilkan data Kategori ke dalam ComboBox (List/Menu)
	$bacaSql = "SELECT * FROM kategori ORDER BY kd_kategori";
	$bacaQry = mysql_query($bacaSql, $koneksidb) or die ("Gagal Query".mysql_error());
	while ($bacaData = mysql_fetch_array($bacaQry)) {
		if ($bacaData['kd_kategori'] == $dataKategori) {
			$cek = " selected";
		} else { $cek=""; }
		
		echo "<option value='$bacaData[kd_kategori]' $cek> $bacaData[nm_kategori]</option>";
	}
	?>
	</select>
	  </td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
      <td><input type="submit" name="btnSimpan" value=" SIMPAN " style="cursor:pointer;" /></td>
    </tr>
  </table>
</form>
