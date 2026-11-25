<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="<?php echo base_url()?>assets/dist/css/adminlte.min.css">
    <title>Data Barang</title>
</head>
<body>

<?php if (!empty($pesan)): ?>
    <script> alert("<?= $pesan ?>"); </script>
<?php endif; ?>

<div class="content-wrapper">
    <div class="card">

        <!--==========================================1==========================================-->

        <div class="card-header">
            <h2 class="card-title"><b>Data Barang</b></h2>
        </div>

        <!-- /.card-header -->

        <div class="card-body">

            <button type="button" class="btn btn-success mb-3"
                data-toggle="modal" data-target="#modal-tbarang">
                Tambah Data
            </button>

            <table id="example1" class="table table-bordered table-striped">

                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="7%">Kd Brg</th>
                        <th width="15%">Nama Barang</th>
                        <th width="5%">Stok</th>
                        <th width="13%">Harga</th>
                        <th>Satuan</th>
                        <th>Keterangan</th>
                        <th width="15%">Gambar</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>

                <!--==========================================2==========================================-->

                <tbody>
                    <?php
                    $i=1;
                    foreach ($dtbarang as $value){
                    ?>

                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $value->kd_barang; ?></td>
                        <td><?php echo $value->nama_barang; ?></td>
                        <td><?php echo $value->stok; ?></td>
                        <td><?php echo 'Rp. '.number_format($value->harga); ?></td>
                        <td><?php echo $value->satuan; ?></td>
                        <td><?php echo $value->keterangan; ?></td>
                        <td><?php echo $value->gambar; ?></td>

                        <td class="d-flex">
                            <button type="button" class="btn btn-sm btn-info mr-1" data-toggle="modal" data-target="#modal<?php echo $value->kd_barang; ?>">
                                <i class="fas fa-pencil-alt"></i> Edit
                            </button>

                            <!------------------HAPUS-------------------->
                            <div onclick="javascript: return confirm('Yakin dihapus..')"><?php echo anchor('admincontroller/BarangController/hapus/'.$value->kd_barang,'<div class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Hapus</div>')?></div>
                            <!------------------HAPUS-------------------->
                        </td>
                    </tr>

                    <?php
                    $i++;
                    }
                    ?>
                </tbody>

            </table>

        </div>

        <!--==========================================3==========================================-->

    </div>
</div>

<!-- MODAL TAMBAH DATA BARANG -->
<div class="modal fade" id="modal-tbarang">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Tambah Data Barang</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <?php echo form_open_multipart(site_url('admincontroller/BarangController/getbrg'))?>
      <div class="modal-body">
        <div class="form-group">
          Nama Barang
          <input required type="text" class="form-control" name="nmbrg" placeholder="Masukkan Nama Barang">
        </div>
        <div class="form-group">
          Stok
          <input required type="number" class="form-control" name="stok" placeholder="Masukkan Stok">
        </div>
        <div class="form-group">
          Harga
          <input required type="number" class="form-control" name="hrgbrg" placeholder="Masukkan Harga">
        </div>
        <div class="form-group">
          Satuan
          <input required type="text" class="form-control" name="satuan" placeholder="Contoh: Pcs, Unit, Box">
        </div>
        <div class="form-group">
          Keterangan
          <input required type="text" class="form-control" name="ket" placeholder="Masukkan Keterangan">
        </div>
        <div class="form-group">
          File Gambar
          <div class="input-group">
            <input required type="file" name="imgbrg" class="form-control">
          </div>
        </div>
      </div>
      <div class="modal-footer justify-content-between">
        <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
      <?php echo form_close()?>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<!-----------------------5------------------------>
<!-- MODAL UBAH DATA BARANG -->
<?php foreach ($dtbarang as $value) { ?>
    <div class="modal fade" id="modal<?php echo $value->kd_barang;?>">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Ubah Data Barang</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <?php echo form_open_multipart(site_url('admincontroller/BarangController/ubahbrg'))?>
          <div class="modal-body">
            <div class="form-group">
              Nama Barang
              <input type="hidden" class="form-control" name="kdbrg" value="<?php echo $value->kd_barang;?>">
              <input required type="text" class="form-control" name="nmbrg" value="<?php echo $value->nama_barang;?>">
            </div>
            <div class="form-group">
              Stok<input required type="number" class="form-control" name="stok" value="<?php echo $value->stok;?>">
            </div>
            <div class="form-group">
              Harga<input required type="number" class="form-control" name="hrgbrg" value="<?php echo $value->harga;?>">
            </div>
            <div class="form-group">
              Satuan<input required type="text" class="form-control" name="satuan" value="<?php echo $value->satuan;?>">
            </div>
            <div class="form-group">
              Keterangan<input required type="text" class="form-control" name="ket" value="<?php echo $value->keterangan;?>">
            </div>
            <div class="form-group">
              File
              <div class="input-group">
                <input type="file" name="imgbrg" class="form-control">
                <input type="hidden" class="form-control" name="imgbrgasli" value="<?php echo $value->gambar;?>">
              </div>
            </div>
          </div>
          <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-default" data-dismiss="modal">tutup</button>
            <button type="submit" class="btn btn-primary">Simpan</button>
          </div>
          <?php echo form_close()?>
        </div>
        <!-- /.modal-content -->
      </div>
      <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->
<?php } ?>

</body>
</html>