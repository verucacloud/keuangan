<?php
require 'cek-sesi.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title>Dashboard - Admin</title>

  <!-- Custom fonts for this template-->
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

  <!-- Custom styles for this template-->
  <link href="css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body id="page-top">

<?php 
require 'koneksi.php';
require ('sidebar.php');

$sekarang =mysqli_query($koneksi, "SELECT jumlah FROM pengeluaran
WHERE tgl_pengeluaran = CURDATE()");
$sekarang = mysqli_fetch_array($sekarang);

$satuhari =mysqli_query($koneksi, "SELECT jumlah FROM pengeluaran
WHERE tgl_pengeluaran = CURDATE() - INTERVAL 1 DAY");
$satuhari= mysqli_fetch_array($satuhari);


$duahari =mysqli_query($koneksi, "SELECT jumlah FROM pengeluaran
WHERE tgl_pengeluaran = CURDATE() - INTERVAL 2 DAY");
$duahari= mysqli_fetch_array($duahari);

$tigahari =mysqli_query($koneksi, "SELECT jumlah FROM pengeluaran
WHERE tgl_pengeluaran = CURDATE() - INTERVAL 3 DAY");
$tigahari= mysqli_fetch_array($tigahari);

$empathari =mysqli_query($koneksi, "SELECT jumlah FROM pengeluaran
WHERE tgl_pengeluaran = CURDATE() - INTERVAL 4 DAY");
$empathari= mysqli_fetch_array($empathari);

$limahari =mysqli_query($koneksi, "SELECT jumlah FROM pengeluaran
WHERE tgl_pengeluaran = CURDATE() - INTERVAL 5 DAY");
$limahari= mysqli_fetch_array($limahari);

$enamhari =mysqli_query($koneksi, "SELECT jumlah FROM pengeluaran
WHERE tgl_pengeluaran = CURDATE() - INTERVAL 6 DAY");
$enamhari= mysqli_fetch_array($enamhari);

$tujuhhari =mysqli_query($koneksi, "SELECT jumlah FROM pengeluaran
WHERE tgl_pengeluaran = CURDATE() - INTERVAL 7 DAY");
$tujuhhari= mysqli_fetch_array($tujuhhari);
?>   
     <!-- Main Content -->
      <div id="content">

<?php require ('navbar.php');?>  
		
		        <!-- Begin Page Content -->
        <div class="container-fluid">
   <!-- Content Row -->
          <div class="row">

            <!-- Content Column -->
            <div class="col-lg-6 mb-4">

              <!-- Project Card Example -->
              <div class="card shadow mb-4">
                <div class="card-header py-3">
                  <h6 class="m-0 font-weight-bold text-primary">Sumber Pengeluaran</h6>
                </div>
                <div class="card-body">
				<?php
				$namasumber1 = mysqli_query($koneksi,"SELECT * FROM `sumber` where id_sumber= 8 ");
				$sumbern1= mysqli_fetch_assoc($namasumber1);
				
				$namasumber2 = mysqli_query($koneksi,"SELECT * FROM `sumber` where id_sumber= 9 ");
				$sumbern2= mysqli_fetch_assoc($namasumber2);
				
				$namasumber3 = mysqli_query($koneksi,"SELECT * FROM `sumber` where id_sumber= 10 ");
				$sumbern3= mysqli_fetch_assoc($namasumber3);
				
				$namasumber4 = mysqli_query($koneksi,"SELECT * FROM `sumber` where id_sumber= 11 ");
				$sumbern4= mysqli_fetch_assoc($namasumber4);
				
				$namasumber5 = mysqli_query($koneksi,"SELECT * FROM `sumber` where id_sumber= 12 ");
				$sumbern5= mysqli_fetch_assoc($namasumber5);
				
				$namasumber6 = mysqli_query($koneksi,"SELECT * FROM `sumber` where id_sumber= 13 ");
				$sumbern6= mysqli_fetch_assoc($namasumber6);
				
				$namasumber7 = mysqli_query($koneksi,"SELECT * FROM `sumber` where id_sumber= 14 ");
				$sumbern7= mysqli_fetch_assoc($namasumber7);
				
				$namasumber8 = mysqli_query($koneksi,"SELECT * FROM `sumber` where id_sumber= 15 ");
				$sumbern8= mysqli_fetch_assoc($namasumber8);
				
				$namasumber9 = mysqli_query($koneksi,"SELECT * FROM `sumber` where id_sumber= 16");
				$sumbern9= mysqli_fetch_assoc($namasumber9);
				
				$namasumber10 = mysqli_query($koneksi,"SELECT * FROM `sumber` where id_sumber= 17 ");
				$sumbern10= mysqli_fetch_assoc($namasumber10);
				
				$namasumber11 = mysqli_query($koneksi,"SELECT * FROM `sumber` where id_sumber= 18 ");
				$sumbern11= mysqli_fetch_assoc($namasumber11);
				
				$hasil1=mysqli_query($koneksi,"SELECT * FROM pengeluaran where id_sumber = 8");
				while ($jumlah1=mysqli_fetch_array($hasil1)){
				$arrayhasil1[] = $jumlah1['jumlah'];
				}
				$jumlahhasil1 = array_sum($arrayhasil1);
				
				$hasil2=mysqli_query($koneksi,"SELECT * FROM pengeluaran where id_sumber = 9");
				while ($jumlah2=mysqli_fetch_array($hasil2)){
				$arrayhasil2[] = $jumlah2['jumlah'];
				}
				$jumlahhasil2 = array_sum($arrayhasil2);
				
				$hasil3=mysqli_query($koneksi,"SELECT * FROM pengeluaran where id_sumber = 10");
				while ($jumlah3=mysqli_fetch_array($hasil3)){
				$arrayhasil3[] = $jumlah3['jumlah'];
				}
				$jumlahhasil3 = array_sum($arrayhasil3);
				
				$hasil4=mysqli_query($koneksi,"SELECT * FROM pengeluaran where id_sumber = 11");
				while ($jumlah4=mysqli_fetch_array($hasil4)){
				$arrayhasil4[] = $jumlah4['jumlah'];
				}
				$jumlahhasil4 = array_sum($arrayhasil4);
				
				$hasil5=mysqli_query($koneksi,"SELECT * FROM pengeluaran where id_sumber = 12");
				while ($jumlah5=mysqli_fetch_array($hasil5)){
				$arrayhasil5[] = $jumlah5['jumlah'];
				}
				$jumlahhasil5 = array_sum($arrayhasil5);
				
				$hasil6=mysqli_query($koneksi,"SELECT * FROM pengeluaran where id_sumber = 13");
				while ($jumlah6=mysqli_fetch_array($hasil6)){
				$arrayhasil6[] = $jumlah1['jumlah'];
				}
				$jumlahhasil6 = array_sum($arrayhasil6);
				
				$hasil7=mysqli_query($koneksi,"SELECT * FROM pengeluaran where id_sumber = 14");
				while ($jumlah7=mysqli_fetch_array($hasil7)){
				$arrayhasil7[] = $jumlah2['jumlah'];
				}
				$jumlahhasil7 = array_sum($arrayhasil7);
				
				$hasil8=mysqli_query($koneksi,"SELECT * FROM pengeluaran where id_sumber = 15");
				while ($jumlah8=mysqli_fetch_array($hasil8)){
				$arrayhasil8[] = $jumlah8['jumlah'];
				}
				$jumlahhasil8 = array_sum($arrayhasil8);
				
				$hasil9=mysqli_query($koneksi,"SELECT * FROM pengeluaran where id_sumber = 16");
				while ($jumlah9=mysqli_fetch_array($hasil9)){
				$arrayhasil9[] = $jumlah9['jumlah'];
				}
				$jumlahhasil9 = array_sum($arrayhasil9);
				
				$hasil10=mysqli_query($koneksi,"SELECT * FROM pengeluaran where id_sumber = 17");
				while ($jumlah10=mysqli_fetch_array($hasil10)){
				$arrayhasil10[] = $jumlah10['jumlah'];
				}
				$jumlahhasil10 = array_sum($arrayhasil10);
				
				$hasil11=mysqli_query($koneksi,"SELECT * FROM pengeluaran where id_sumber = 18");
				while ($jumlah11=mysqli_fetch_array($hasil11)){
				$arrayhasil11[] = $jumlah9['jumlah'];
				}
				$jumlahhasil11 = array_sum($arrayhasil11);
						
				$sumber1 = mysqli_query($koneksi,"SELECT id_sumber FROM pengeluaran where id_sumber ='8'");
				$sumber1text = mysqli_num_rows($sumber1);
				$sumber1 = mysqli_num_rows($sumber1);
				$sumber1 = $sumber1 * 10;
				
				$sumber2 = mysqli_query($koneksi,"SELECT id_sumber FROM pengeluaran where id_sumber ='9'");
				$sumber2text = mysqli_num_rows($sumber2);
				$sumber2 = mysqli_num_rows($sumber2);
				$sumber2 = $sumber2 * 10;
				
				$sumber3 = mysqli_query($koneksi,"SELECT id_sumber FROM pengeluaran where id_sumber ='10'");
				$sumber3text = mysqli_num_rows($sumber3);
				$sumber3 = mysqli_num_rows($sumber3);
				$sumber3 = $sumber3 * 10;
				
				$sumber4 = mysqli_query($koneksi,"SELECT id_sumber FROM pengeluaran where id_sumber ='11'");
				$sumber4text = mysqli_num_rows($sumber4);
				$sumber4 = mysqli_num_rows($sumber4);
				$sumber4 = $sumber4 * 10;
				
				$sumber5 = mysqli_query($koneksi,"SELECT id_sumber FROM pengeluaran where id_sumber ='12'");
				$sumber5text = mysqli_num_rows($sumber5);
				$sumber5 = mysqli_num_rows($sumber5);
				$sumber5 = $sumber5 * 10;
				
				$sumber6 = mysqli_query($koneksi,"SELECT id_sumber FROM pengeluaran where id_sumber ='13'");
				$sumber6text = mysqli_num_rows($sumber6);
				$sumber6 = mysqli_num_rows($sumber6);
				$sumber6 = $sumber6 * 10;
				
				$sumber7 = mysqli_query($koneksi,"SELECT id_sumber FROM pengeluaran where id_sumber ='14'");
				$sumber7text = mysqli_num_rows($sumber7);
				$sumber7 = mysqli_num_rows($sumber7);
				$sumber7 = $sumber7 * 10;
				
				$sumber8 = mysqli_query($koneksi,"SELECT id_sumber FROM pengeluaran where id_sumber ='15'");
				$sumber8text = mysqli_num_rows($sumber8);
				$sumber8 = mysqli_num_rows($sumber8);
				$sumber8 = $sumber8 * 10;
				
				$sumber9 = mysqli_query($koneksi,"SELECT id_sumber FROM pengeluaran where id_sumber ='16'");
				$sumber9text = mysqli_num_rows($sumber9);
				$sumber9 = mysqli_num_rows($sumber9);
				$sumber9 = $sumber9 * 10;
				
				$sumber10 = mysqli_query($koneksi,"SELECT id_sumber FROM pengeluaran where id_sumber ='17'");
				$sumber10text = mysqli_num_rows($sumber10);
				$sumber10 = mysqli_num_rows($sumber10);
				$sumber10 = $sumber10 * 10;
				
				$sumber11 = mysqli_query($koneksi,"SELECT id_sumber FROM pengeluaran where id_sumber ='18'");
				$sumber11text = mysqli_num_rows($sumber11);
				$sumber11 = mysqli_num_rows($sumber11);
				$sumber11 = $sumber11 * 10;
				
					$no=1;
				echo '
                  <h4 class="small font-weight-bold">'.$sumbern1['nama'].'<span class="float-right">Rp. '.number_format($jumlahhasil1,2,',','.').'</span></h4>
                  <div class="progress mb-4">
                    <div class="progress-bar bg-danger" role="progressbar" style="width:'.$sumber1.'%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">'.$sumber1text.' Kali</div>
                  </div>
				  <h4 class="small font-weight-bold">'.$sumbern2['nama'].'<span class="float-right">Rp. '.number_format($jumlahhasil2,2,',','.').'</span></h4>
                  <div class="progress mb-4">
                    <div class="progress-bar bg-warning" role="progressbar" style="width:'.$sumber2.'%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">'.$sumber2text.' Kali</div>
                  </div>
				  <h4 class="small font-weight-bold">'.$sumbern3['nama'].'<span class="float-right">Rp. '.number_format($jumlahhasil3,2,',','.').'</span></h4>
                  <div class="progress mb-4">
                    <div class="progress-bar bg-info" role="progressbar" style="width:'.$sumber3.'%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">'.$sumber3text.' Kali</div>
                  </div>
				  <h4 class="small font-weight-bold">'.$sumbern4['nama'].'<span class="float-right">Rp. '.number_format($jumlahhasil4,2,',','.').'</span></h4>
                  <div class="progress mb-4">
                    <div class="progress-bar bg-primary" role="progressbar" style="width:'.$sumber4.'%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">'.$sumber4text.' Kali</div>
                  </div>
				  <h4 class="small font-weight-bold">'.$sumbern5['nama'].'<span class="float-right">Rp. '.number_format($jumlahhasil5,2,',','.').'</span></h4>
                  <div class="progress mb-4">
                    <div class="progress-bar bg-success" role="progressbar" style="width:'.$sumber5.'%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">'.$sumber5text.' Kali</div>
                  </div>
				   <h4 class="small font-weight-bold">'.$sumbern6['nama'].'<span class="float-right">Rp. '.number_format($jumlahhasil6,2,',','.').'</span></h4>
                  <div class="progress mb-4">
                    <div class="progress-bar bg-danger" role="progressbar" style="width:'.$sumber6.'%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">'.$sumber6text.' Kali</div>
                  </div>
				  <h4 class="small font-weight-bold">'.$sumbern7['nama'].'<span class="float-right">Rp. '.number_format($jumlahhasil7,2,',','.').'</span></h4>
                  <div class="progress mb-4">
                    <div class="progress-bar bg-warning" role="progressbar" style="width:'.$sumber7.'%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">'.$sumber7text.' Kali</div>
                  </div>
				  <h4 class="small font-weight-bold">'.$sumbern8['nama'].'<span class="float-right">Rp. '.number_format($jumlahhasil8,2,',','.').'</span></h4>
                  <div class="progress mb-4">
                    <div class="progress-bar bg-info" role="progressbar" style="width:'.$sumber8.'%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">'.$sumber8text.' Kali</div>
                  </div>
				  <h4 class="small font-weight-bold">'.$sumbern9['nama'].'<span class="float-right">Rp. '.number_format($jumlahhasil9,2,',','.').'</span></h4>
                  <div class="progress mb-4">
                    <div class="progress-bar bg-primary" role="progressbar" style="width:'.$sumber9.'%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">'.$sumber9text.' Kali</div>
                  </div>
				  <h4 class="small font-weight-bold">'.$sumbern10['nama'].'<span class="float-right">Rp. '.number_format($jumlahhasil10,2,',','.').'</span></h4>
                  <div class="progress mb-4">
                    <div class="progress-bar bg-success" role="progressbar" style="width:'.$sumber10.'%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">'.$sumber10text.' Kali</div>
                  </div>
				  <h4 class="small font-weight-bold">'.$sumbern11['nama'].'<span class="float-right">Rp. '.number_format($jumlahhasil11,2,',','.').'</span></h4>
                  <div class="progress mb-4">
                    <div class="progress-bar bg-primary" role="progressbar" style="width:'.$sumber11.'%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">'.$sumber11text.' Kali</div>
                  </div>';
				  ?>
                </div>
              </div>
			  </div>
			  
			  
			              <div class="col-lg-6">
			                <!-- Collapsable Card Example -->
              <div class="card shadow mb-4">
                <!-- Card Header - Accordion -->
                <a href="#collapseCardExample" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="collapseCardExample">
                  <h6 class="m-0 font-weight-bold text-primary">Catatan 1</h6>
                </a>
                <!-- Card Content - Collapse -->
                <div class="collapse show" id="collapseCardExample">
                  <div class="card-body">
                    <?php
					$catatan = mysqli_query($koneksi, "SELECT catatan From catatan WHERE id_catatan = 3");
					$catatan = mysqli_fetch_array($catatan);
					echo $catatan['catatan'];
					?>
                  </div>
                </div>
              </div>
			                <div class="card shadow mb-4">
                <!-- Card Header - Accordion -->
                <a href="#collapseCardExample1" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="collapseCardExample1">
                  <h6 class="m-0 font-weight-bold text-primary">Catatan 2</h6>
                </a>
                <!-- Card Content - Collapse -->
                <div class="collapse show" id="collapseCardExample1">
                  <div class="card-body">
                     <?php
					$catatan = mysqli_query($koneksi, "SELECT catatan From catatan WHERE id_catatan = 4");
					$catatan = mysqli_fetch_array($catatan);
					echo $catatan['catatan'];
					?>
                  </div>
                </div>
              </div>
			  </div>
			  </div>
			  
			  		  
		                <!-- Area Chart -->
						<div class="col-xl-8 col-lg-7">
              <div class="card shadow mb-4">
                <div class="card-header py-3">
                  <h6 class="m-0 font-weight-bold text-primary">Area Chart</h6>
                </div>
                <div class="card-body">
                  <div class="chart-area">
                    <canvas id="myAreaChart"></canvas>
                  </div>
                  <hr>
                </div>
              </div>
			  </div>
			  
			  
			<button type="button" class="btn btn-success" style="margin:5px" data-toggle="modal" data-target="#myModalTambah"><i class="fa fa-plus"> Pengeluaran</i></button><br>
           <!-- DataTales Example -->
	<div class="row">
		<div class="col-xl-8 col-lg-7">
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Transaksi Keluar</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>ID Pengeluaran</th>
                      <th>Tanggal</th>
                      <th>Jumlah</th>
                      <th>Sumber</th>
					  <th>Aksi</th>
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                      <th>ID Pengeluaran</th>
                      <th>Tanggal</th>
                      <th>Jumlah</th>
                      <th>Sumber</th>
                      <th>Aksi</th>
                    </tr>
                  </tfoot>
                  <tbody>
				  <?php 
$query = mysqli_query($koneksi,"SELECT * FROM pengeluaran");
$no = 1;
while ($data = mysqli_fetch_assoc($query)) 
{
?>
                    <tr>
                      <td><?=$data['id_pengeluaran']?></td>
                      <td><?=$data['tgl_pengeluaran']?></td>
                      <td>Rp. <?=number_format($data['jumlah'],2,',','.');?></td>
                      <td><?=$data['id_sumber']?></td>
					  <td>
                    <!-- Button untuk modal -->
<a href="#" type="button" class=" fa fa-edit btn btn-primary btn-md" data-toggle="modal" data-target="#myModal<?php echo $data['id_pengeluaran']; ?>"></a>
</td>
</tr>
<!-- Modal Edit Mahasiswa-->
<div class="modal fade" id="myModal<?php echo $data['id_pengeluaran']; ?>" role="dialog">
<div class="modal-dialog">

<!-- Modal content-->
<div class="modal-content">
<div class="modal-header">
<h4 class="modal-title">Ubah Data Pengeluaran</h4>
<button type="button" class="close" data-dismiss="modal">&times;</button>
</div>
<div class="modal-body">
<form role="form" action="proses-edit-pengeluaran.php" method="get">

<?php
$id = $data['id_pengeluaran']; 
$query_edit = mysqli_query($koneksi,"SELECT * FROM pengeluaran WHERE id_pengeluaran='$id'");
//$result = mysqli_query($conn, $query);
while ($row = mysqli_fetch_array($query_edit)) {  
?>


<input type="hidden" name="id_pengeluaran" value="<?php echo $row['id_pengeluaran']; ?>">

<div class="form-group">
<label>Id</label>
<input type="text" name="id_pengeluaran" class="form-control" value="<?php echo $row['id_pengeluaran']; ?>" disabled>      
</div>

<div class="form-group">
<label>Tanggal</label>
<input type="date" name="tgl_pengeluaran" class="form-control" value="<?php echo $row['tgl_pengeluaran']; ?>">      
</div>

<div class="form-group">
<label>Jumlah</label>
<input type="text" name="jumlah" class="form-control" value="<?php echo $row['jumlah']; ?>">      
</div>

<div class="form-group">
<label>Sumber</label>
<?php
if ($row['id_sumber'] == 8){
	$querynama1 = mysqli_query($koneksi, "SELECT nama FROM sumber where id_sumber=8");
	$querynama1 = mysqli_fetch_array($querynama1);
} else if ($row['id_sumber'] == 9){
	$querynama2 = mysqli_query($koneksi, "SELECT nama FROM sumber where id_sumber=9");
	$querynama2 = mysqli_fetch_array($querynama2);
} else if ($row['id_sumber'] == 10){
	$querynama3 = mysqli_query($koneksi, "SELECT nama FROM sumber where id_sumber=10");
	$querynama3 = mysqli_fetch_array($querynama3);
} else if ($row['id_sumber'] == 11){
	$querynama4 = mysqli_query($koneksi, "SELECT nama FROM sumber where id_sumber=11");
	$querynama4 = mysqli_fetch_array($querynama4);
}
 else if ($row['id_sumber'] == 12){
	$querynama5 = mysqli_query($koneksi, "SELECT nama FROM sumber where id_sumber=12");
	$querynama5 = mysqli_fetch_array($querynama5);
}
else if ($row['id_sumber'] == 13){
	$querynama6 = mysqli_query($koneksi, "SELECT nama FROM sumber where id_sumber=13");
	$querynama6 = mysqli_fetch_array($querynama6);
} else if ($row['id_sumber'] == 14){
	$querynama7 = mysqli_query($koneksi, "SELECT nama FROM sumber where id_sumber=14");
	$querynama7 = mysqli_fetch_array($querynama7);
} else if ($row['id_sumber'] == 15){
	$querynama8 = mysqli_query($koneksi, "SELECT nama FROM sumber where id_sumber=15");
	$querynama8 = mysqli_fetch_array($querynama8);
}
 else if ($row['id_sumber'] == 16){
	$querynama9 = mysqli_query($koneksi, "SELECT nama FROM sumber where id_sumber=16");
	$querynama9 = mysqli_fetch_array($querynama9);
}else if ($row['id_sumber'] == 17){
	$querynama10 = mysqli_query($koneksi, "SELECT nama FROM sumber where id_sumber=17");
	$querynama10 = mysqli_fetch_array($querynama10);
}
 else if ($row['id_sumber'] == 18){
	$querynama11 = mysqli_query($koneksi, "SELECT nama FROM sumber where id_sumber=18");
	$querynama11 = mysqli_fetch_array($querynama11);
}
?>

<select class="form-control" name='id_sumber'>
<?php 
$queri = mysqli_query($koneksi, "SELECT * FROM sumber");
	$no = 1;
	$noo = 1;
while($querynama = mysqli_fetch_array($queri)){

echo '<option value="'.$no++.'">'.$noo++.'.'.$querynama["nama"].'</option>';
}
?>
</select>     
</div>

<div class="modal-footer">  
<button type="submit" class="btn btn-success">Ubah</button>
<a href="hapus-pengeluaran.php?id_pengeluaran=<?=$row['id_pengeluaran'];?>" Onclick="confirm('Anda Yakin Ingin Menghapus?')" class="btn btn-danger">Hapus</a>
<button type="button" class="btn btn-default" data-dismiss="modal">Keluar</button>
</div>
<?php 
}
//mysql_close($host);
?>  
       
</form>
</div>
</div>

</div>
</div>



 <!-- Modal -->
  <div id="myModalTambah" class="modal fade" role="dialog">
    <div class="modal-dialog">

      <!-- konten modal-->
      <div class="modal-content">
        <!-- heading modal -->
        <div class="modal-header">
          <h4 class="modal-title">Tambah Pengeluaran</h4>
		    <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <!-- body modal -->
		<form action="tambah-pengeluaran.php" method="get">
        <div class="modal-body">
		Tanggal : 
         <input type="date" class="form-control" name="tgl_pengeluaran">
		Jumlah : 
         <input type="number" class="form-control" name="jumlah">
		Sumber : 
         <select class="form-control" name="sumber">
		 <option value="8" >8. BBM</option>
		 <option value="9" >9. Toll</option>
		 <option value="10" >10. Sewa Armada</option>
		 <option value="11" >11. Gaji Supir</option>
		 <option value="12" >12. Bongkar Muat</option>
		 <option value="13" >13. Gaji Admin</option>
		 <option value="14" >14. Listrik</option>
		 <option value="15" >15. Internet</option>
		 <option value="16" >16. Servis Kendaraan</option>
		 <option value="17" >17. Pajak</option>
		 <option value="18" >18. Biaya Tambahan Lain</option>
		 </select>
        </div>
        <!-- footer modal -->
        <div class="modal-footer">
		<button type="submit" class="btn btn-success" >Tambah</button>
		</form>
          <button type="button" class="btn btn-default" data-dismiss="modal">Keluar</button>
        </div>
      </div>

    </div>
  </div>


<?php               
} 
?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
		  	</div>


       </div>
        <!-- /.container-fluid -->

      </div>
      <!-- End of Main Content -->

<?php require 'footer.php'?>

    </div>
    <!-- End of Content Wrapper -->

  </div>
  <!-- End of Page Wrapper -->

  <!-- Scroll to Top Button-->
  <a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
  </a>

  <!-- Logout Modal-->
<?php require 'logout-modal.php';?>

  <!-- Bootstrap core JavaScript-->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Core plugin JavaScript-->
  <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

  <!-- Custom scripts for all pages-->
  <script src="js/sb-admin-2.min.js"></script>

  <!-- Page level plugins -->
  <script src="vendor/chart.js/Chart.min.js"></script>

  <!-- Page level custom scripts -->
 <!-- Page level custom scripts -->
  <script type="text/javascript">
  // Set new default font family and font color to mimic Bootstrap's default styling
Chart.defaults.global.defaultFontFamily = 'Nunito', '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
Chart.defaults.global.defaultFontColor = '#858796';

function number_format(number, decimals, dec_point, thousands_sep) {
  // *     example: number_format(1234.56, 2, ',', ' ');
  // *     return: '1 234,56'
  number = (number + '').replace(',', '').replace(' ', '');
  var n = !isFinite(+number) ? 0 : +number,
    prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
    sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
    dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
    s = '',
    toFixedFix = function(n, prec) {
      var k = Math.pow(10, prec);
      return '' + Math.round(n * k) / k;
    };
  // Fix for IE parseFloat(0.55).toFixed(0) = 0;
  s = (prec ? toFixedFix(n, prec) : '' + Math.round(n)).split('.');
  if (s[0].length > 3) {
    s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
  }
  if ((s[1] || '').length < prec) {
    s[1] = s[1] || '';
    s[1] += new Array(prec - s[1].length + 1).join('0');
  }
  return s.join(dec);
}

// Area Chart Example
var ctx = document.getElementById("myAreaChart");
var myLineChart = new Chart(ctx, {
  type: 'line',
  data: {
    labels: ["7 hari lalu","6 hari lalu", "5 hari lalu", "4 hari lalu", "3 hari lalu", "2 hari lalu", "1 hari lalu"],
    datasets: [{
      label: "Pendapatan",
      lineTension: 0.3,
      backgroundColor: "rgba(78, 115, 223, 0.05)",
      borderColor: "rgba(78, 115, 223, 1)",
      pointRadius: 3,
      pointBackgroundColor: "rgba(78, 115, 223, 1)",
      pointBorderColor: "rgba(78, 115, 223, 1)",
      pointHoverRadius: 3,
      pointHoverBackgroundColor: "rgba(78, 115, 223, 1)",
      pointHoverBorderColor: "rgba(78, 115, 223, 1)",
      pointHitRadius: 10,
      pointBorderWidth: 2,
      data: [<?php echo $tujuhhari['0']?>, <?php echo $enamhari['0'] ?>, <?php echo $limahari['0'] ?>, <?php echo $empathari['0'] ?>, <?php echo $tigahari['0'] ?>, <?php echo $duahari['0'] ?>, <?php echo $satuhari['0'] ?>],
    }],
  },
  options: {
    maintainAspectRatio: false,
    layout: {
      padding: {
        left: 10,
        right: 25,
        top: 25,
        bottom: 0
      }
    },
    scales: {
      xAxes: [{
        time: {
          unit: 'date'
        },
        gridLines: {
          display: false,
          drawBorder: false
        },
        ticks: {
          maxTicksLimit: 7
        }
      }],
      yAxes: [{
        ticks: {
          maxTicksLimit: 5,
          padding: 10,
          // Include a dollar sign in the ticks
          callback: function(value, index, values) {
            return 'Rp.' + number_format(value);
          }
        },
        gridLines: {
          color: "rgb(234, 236, 244)",
          zeroLineColor: "rgb(234, 236, 244)",
          drawBorder: false,
          borderDash: [2],
          zeroLineBorderDash: [2]
        }
      }],
    },
    legend: {
      display: false
    },
    tooltips: {
      backgroundColor: "rgb(255,255,255)",
      bodyFontColor: "#858796",
      titleMarginBottom: 10,
      titleFontColor: '#6e707e',
      titleFontSize: 14,
      borderColor: '#dddfeb',
      borderWidth: 1,
      xPadding: 15,
      yPadding: 15,
      displayColors: false,
      intersect: false,
      mode: 'index',
      caretPadding: 10,
      callbacks: {
        label: function(tooltipItem, chart) {
          var datasetLabel = chart.datasets[tooltipItem.datasetIndex].label || '';
          return datasetLabel + ': Rp.' + number_format(tooltipItem.yLabel);
        }
      }
    }
  }
});

  
  </script>
  

  <!-- Page level plugins -->
  <script src="vendor/datatables/jquery.dataTables.min.js"></script>
  <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

  <!-- Page level custom scripts -->
  <script src="js/demo/datatables-demo.js"></script>

</body>

</html>