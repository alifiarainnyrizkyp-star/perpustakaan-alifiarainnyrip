<div class="row">
    <div class="col-md-6 col-md-offset-3">
        <div class="x_panel">
            <div class="x_title">
                <h2>Registrasi Anggota Baru</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <?php if($this->session->flashdata('announce')): ?>
                <div class="alert alert-danger alert-dismissible" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <?php echo $this->session->flashdata('announce'); ?>
                </div>
                <?php endif; ?>
                
                <?php if($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <?php echo $this->session->flashdata('success'); ?>
                </div>
                <?php endif; ?>

                <form method="post" action="<?php echo base_url('user/register'); ?>" class="form-horizontal">
                    <div class="form-group">
                        <label class="control-label col-md-3">Nama Lengkap</label>
                        <div class="col-md-9">
                            <input type="text" name="full_name" class="form-control" 
                                   value="<?php echo set_value('full_name'); ?>" required>
                            <?php echo form_error('full_name', '<span class="help-block">', '</span>'); ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-3">Tempat Lahir</label>
                        <div class="col-md-9">
                            <input type="text" name="tmp_lahir" class="form-control" 
                                   value="<?php echo set_value('tmp_lahir'); ?>" required>
                            <?php echo form_error('tmp_lahir', '<span class="help-block">', '</span>'); ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-3">Tanggal Lahir</label>
                        <div class="col-md-9">
                            <input type="date" name="tgl_lahir" class="form-control" 
                                   value="<?php echo set_value('tgl_lahir'); ?>" required>
                            <?php echo form_error('tgl_lahir', '<span class="help-block">', '</span>'); ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-3">Kelas / Organisasi</label>
                        <div class="col-md-9">
                            <input type="text" name="kelas" class="form-control" 
                                   value="<?php echo set_value('kelas'); ?>" placeholder="Contoh: 12 IPA 1">
                            <?php echo form_error('kelas', '<span class="help-block">', '</span>'); ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-3">Jurusan / Program</label>
                        <div class="col-md-9">
                            <input type="text" name="jurusan" class="form-control" 
                                   value="<?php echo set_value('jurusan'); ?>" required>
                            <?php echo form_error('jurusan', '<span class="help-block">', '</span>'); ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-3">Jenis Kelamin</label>
                        <div class="col-md-9">
                            <select name="gender" class="form-control" required>
                                <option value="">-- Pilih --</option>
                                <option value="L" <?php echo set_select('gender', 'L'); ?>>Laki-laki</option>
                                <option value="P" <?php echo set_select('gender', 'P'); ?>>Perempuan</option>
                            </select>
                            <?php echo form_error('gender', '<span class="help-block">', '</span>'); ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-3">No. Telepon</label>
                        <div class="col-md-9">
                            <input type="text" name="telp" class="form-control" 
                                   value="<?php echo set_value('telp'); ?>">
                            <?php echo form_error('telp', '<span class="help-block">', '</span>'); ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-3">Alamat</label>
                        <div class="col-md-9">
                            <textarea name="alamat" class="form-control" rows="3" required><?php echo set_value('alamat'); ?></textarea>
                            <?php echo form_error('alamat', '<span class="help-block">', '</span>'); ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-3">Username</label>
                        <div class="col-md-9">
                            <input type="text" name="username" class="form-control" 
                                   value="<?php echo set_value('username'); ?>" required>
                            <small class="text-muted">Username minimal 5 karakter dan unik</small>
                            <?php echo form_error('username', '<span class="help-block">', '</span>'); ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-3">Password</label>
                        <div class="col-md-9">
                            <input type="password" name="password" class="form-control" required>
                            <small class="text-muted">Password minimal 6 karakter</small>
                            <?php echo form_error('password', '<span class="help-block">', '</span>'); ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-3">Konfirmasi Password</label>
                        <div class="col-md-9">
                            <input type="password" name="password_confirm" class="form-control" required>
                            <?php echo form_error('password_confirm', '<span class="help-block">', '</span>'); ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="col-md-9 col-md-offset-3">
                            <button type="submit" name="register" class="btn btn-primary">Daftar</button>
                            <a href="<?php echo base_url('user'); ?>" class="btn btn-default">Kembali ke Login</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
