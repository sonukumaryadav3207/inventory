<div class="row justify-content-center">
    <div class="col-md-4">

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header text-center">Login</div>
            <div class="card-body">

                <form method="post" action="<?= base_url('index.php/auth/login_post') ?>">
                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control">
                    </div>

                    <button class="btn btn-primary w-100">Login</button>
                </form>

            </div>
        </div>
    </div>
</div>