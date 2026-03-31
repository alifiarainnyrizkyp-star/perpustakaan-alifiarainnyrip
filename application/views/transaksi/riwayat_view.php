<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Riwayat Peminjaman</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <?php if($this->session->flashdata('announce')): ?>
                    <div class="alert alert-info"><?php echo $this->session->flashdata('announce'); ?></div>
                <?php endif; ?>
                <table id="datatable-riwayat" class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Pinjam</th>
                            <th>Anggota</th>
                            <th>Petugas</th>
                            <th>Tgl Pinjam</th>
                            <th>Jumlah Buku</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach($riwayat as $row): ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo $row->ID_PINJAM; ?></td>
                            <td><?php echo $row->NAMA_ANGGOTA; ?></td>
                            <td><?php echo $row->NAMA_PETUGAS; ?></td>
                            <td><?php echo $row->TGL_PINJAM; ?></td>
                            <td><?php echo $row->JML_BUKU; ?></td>
                            <td><?php echo $row->STATS; ?></td>
                            <td><a href="<?php echo base_url('riwayat/detail/'.$row->ID_PINJAM); ?>" class="btn btn-xs btn-primary">Detail</a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#datatable-riwayat').DataTable();
});
</script> 