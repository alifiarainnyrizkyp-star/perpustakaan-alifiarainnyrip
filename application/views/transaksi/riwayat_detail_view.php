<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Detail Riwayat Peminjaman</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <p><strong>Kode Pinjam:</strong> <?php echo $riwayat->ID_PINJAM; ?></p>
                <p><strong>Anggota:</strong> <?php echo $riwayat->NAMA_ANGGOTA; ?></p>
                <p><strong>Petugas:</strong> <?php echo $riwayat->NAMA_PETUGAS; ?></p>
                <p><strong>Tanggal Pinjam:</strong> <?php echo $riwayat->TGL_PINJAM; ?></p>
                <p><strong>Jumlah Buku:</strong> <?php echo $riwayat->JML_BUKU; ?></p>
                <p><strong>Status:</strong> <?php echo $riwayat->STATS; ?></p>

                <h4>Buku yang dipinjam</h4>
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Buku</th>
                            <th>Judul</th>
                            <th>Pengarang</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $j = 1; foreach($detail as $item): ?>
                        <tr>
                            <td><?php echo $j++; ?></td>
                            <td><?php echo $item->ID_BUKU; ?></td>
                            <td><?php echo $item->TITLE; ?></td>
                            <td><?php echo $item->AUTHOR; ?></td>
                            <td><?php echo $item->STATUS; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <p><a href="<?php echo base_url('riwayat'); ?>" class="btn btn-default">Kembali</a></p>
            </div>
        </div>
    </div>
</div>