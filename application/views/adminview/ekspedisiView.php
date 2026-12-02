<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="<?php echo base_url()?>assets/dist/css/adminlte.min.css">
    <title>Data Ekspedisi</title>
</head>
<body>

<?php if (!empty($pesan)): ?>
    <script> alert("<?= $pesan ?>"); </script>
<?php endif; ?>

<div class="content-wrapper">
    <div class="card">
<!---------------------------------------------1--------------------------------------------->
        <div class="card-header">
            <h2 class="card-title"><b>Data Ekspedisi</b></h2>
        </div>
        <!-- /.card-header -->
        <div class="card-body">

            <button type="button" class="btn btn-success mb-3"
                data-toggle="modal" data-target="#modal-tekspedisi">
                Tambah Data
            </button>

            <table id="example1" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="13%">Kd Ekspedisi</th>
                        <th width="22%">Nama Ekspedisi</th>
                        <th width="22%">Tujuan</th>
                        <th width="18%">Ongkir</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
<!---------------------------------------------2--------------------------------------------->
                <tbody>
                    <?php
                    $i=1;
                    foreach ($dtekspedisi as $value){
                    ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $value->kd_ekspedisi;?></td>
                        <td><?php echo $value->nama_ekspedisi;?></td>
                        <td><?php echo $value->tujuan;?></td>
                        <td><?php echo 'Rp. '.number_format($value->ongkir);?></td>
                        <td class="d-flex">
                            <button type="button" class="btn btn-sm btn-info mr-1" data-toggle="modal" data-target="#modal<?php echo $value->kd_ekspedisi; ?>">
                                <i class="fas fa-pencil-alt"></i> Edit
                            </button>

                            <div onclick="javascript: return confirm('Yakin dihapus..')">
                                <?php echo anchor('admincontroller/EkspedisiController/hapus/' . $value->kd_ekspedisi, '<div class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Hapus</div>') ?>
                            </div>
                        </td>
                    </tr>
                    <?php
                    $i++;
                    }
                    ?>
                </tbody>
<!---------------------------------------------2--------------------------------------------->
            </table>
        </div>
<!---------------------------------------------1--------------------------------------------->
    </div>
</div>

<!-- MODAL TAMBAH DATA EKSPEDISI -->
<div class="modal fade" id="modal-tekspedisi">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Tambah Data Ekspedisi</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <?php echo form_open(base_url('admincontroller/EkspedisiController/tambahekspedisi')) ?>
      <div class="modal-body">
        <div class="form-group">
          Nama Ekspedisi
          <input required type="text" class="form-control" name="nmekspedisi" placeholder="Contoh: JNE, YES">
        </div>
        <div class="form-group">
          Tujuan
          <input required type="text" class="form-control" name="tujuan" placeholder="Contoh: Sungailiat, Pangkalpinang">
        </div>
        <div class="form-group">
          Ongkir
          <input required type="number" class="form-control" name="ongkir" placeholder="Masukkan Nominal Ongkir">
        </div>
      </div>
      <div class="modal-footer justify-content-between">
        <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
      <?php echo form_close() ?>
    </div>
  </div>
</div>

<!-- MODAL UBAH DATA EKSPEDISI -->
<?php foreach ($dtekspedisi as $value) { ?>
<div class="modal fade" id="modal<?php echo $value->kd_ekspedisi; ?>">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Ubah Data Ekspedisi</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <?php echo form_open(base_url('admincontroller/EkspedisiController/ubahekspedisi')) ?>
      <div class="modal-body">
        <div class="form-group">
          Nama Ekspedisi
          <input type="hidden" name="kdekspedisi" value="<?php echo $value->kd_ekspedisi; ?>">
          <input required type="text" class="form-control" name="nmekspedisi" value="<?php echo $value->nama_ekspedisi; ?>">
        </div>
        <div class="form-group">
          Tujuan
          <input required type="text" class="form-control" name="tujuan" value="<?php echo $value->tujuan; ?>">
        </div>
        <div class="form-group">
          Ongkir
          <input required type="number" class="form-control" name="ongkir" value="<?php echo $value->ongkir; ?>">
        </div>
      </div>
      <div class="modal-footer justify-content-between">
        <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
      <?php echo form_close() ?>
    </div>
  </div>
</div>
<?php } ?>

</body>
</html>