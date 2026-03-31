<div class="row">
    <div class="col-md-4 col-md-offset-4">
        <div class="x_panel">
            <div class="x_title">
                <h2>Login Anggota Peminjaman</h2>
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

                <form method="post" action="<?php echo base_url('user/dologin'); ?>">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username Anda" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password Anda" required>
                    </div>
                    <button type="submit" name="submit" class="btn btn-primary btn-block">Login</button>
                    <a href="<?php echo base_url('welcome'); ?>" class="btn btn-default btn-block" style="margin-top:5px;">Batal</a>
                </form>

                <hr>
                <p class="text-center">
                    Belum punya akun? <a href="<?php echo base_url('user/form_register'); ?>">Daftar di sini</a>
                </p>

                <?php if($this->session->userdata('logged_in') && $this->session->userdata('role') === 'member'): ?>
                <hr>
                <a href="<?php echo base_url('user/logout'); ?>" class="btn btn-danger btn-block">Logout Member</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
