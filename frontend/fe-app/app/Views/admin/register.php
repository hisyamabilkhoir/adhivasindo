<?= $this->extend("admin/template_login") ?>

<?= $this->section("page_content") ?>
<section class="ftco-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 text-center mb-1">
                <h2 class="heading-section" style="font-weight: bold; font-size: 24px; margin-bottom: 40px;"><?= config("App")->appName ?> - <?= config("App")->companyName ?></h2>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="wrap">
                    <div class="login-wrap p-4 p-md-5">
                        <div class="w-200 mb-5">
                            <h3 class="mb-4 text-center">Silahkan Registrasi</h3>
                            <?php if (session('msg_status')) : ?>
                                <div class="alert alert-<?= session('msg_status') ?> alert-dismissible fade show" role="alert">
                                    <?= session('msg'); ?>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            <?php endif; ?>
                        </div>
                        <form action="<?= base_url('process-register') ?>" method="POST" class="signin-form" enctype="multipart/form-data">
                            <div class="form-group mt-3 mb-3">
                                <input type="text" name="name" autofocus class="form-control mb-4" required>
                                <label class="form-control-placeholder" for="name">Nama</label>
                            </div>
                            <div class="form-group mt-3 mb-3">
                                <input type="text" name="email" autofocus class="form-control mb-4" required>
                                <label class="form-control-placeholder" for="email">Email</label>
                            </div>
                            <div class="form-group mt-3 mb-3">
                                <select class="custom-select" required name="role">
                                    <option value="">--- Pilih Peran ---</option>
                                    <option value="3">Peserta</option>
                                    <option value="2">Pemateri</option>
                                </select>
                            </div>


                            <div class="form-group mt-3 mb-3">
                                <input id="password-field" name="password" type="password" class="form-control" required>
                                <label class="form-control-placeholder" for="password">Password</label>
                                <span toggle="#password-field" class="fa fa-fw fa-eye field-icon toggle-password"></span>
                            </div>
                            <div class="form-group mt-3 mb-3">
                                <input id="password-confirmation-field" name="password_confirmation" type="password" class="form-control" required>
                                <label class="form-control-placeholder" for="password_confirmation">Konfirmasi Password</label>
                                <span toggle="#password-confirmation-field" class="fa fa-fw fa-eye field-icon toggle-password"></span>
                            </div>
                            <div class="form-group mt-3 mb-3">
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="customFile" name="image" onchange="gambar1(this);" accept=".png,.jpeg,.jpg,.gif" required>
                                    <label class="custom-file-label" for="customFile">Foto</label>
                                </div>
                            </div>
                            <script>
                                function gambar1(input) {
                                    if (input.files && input.files[0]) {
                                        var reader = new FileReader();

                                        reader.onload = function(e) {
                                            $('#G1')
                                                .attr('src', e.target.result)
                                                .attr('class', 'img-thumbnail')
                                                .width(150)
                                                .height(200);
                                            $('#G2').html('Preview Gambar :');
                                            $('#G3').attr('class', 'form-group').attr('style', 'display: block');
                                        };
                                        reader.readAsDataURL(input.files[0]);
                                    }
                                }
                            </script>
                            <div id="G3" style="display: none;">
                                <label id="G2"></label>
                                <img src="" id="G1">
                            </div>
                            <div class="form-group">
                                <button type="submit" style="background-color: #1572e8;" class="form-control text-white btn rounded submit px-3">Daftar</button>
                            </div>
                        </form>
                        <hr>
                        <div class="text-center">
                            Sudah punya akun ? <a href="<?= base_url('/') ?>">Login !</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>