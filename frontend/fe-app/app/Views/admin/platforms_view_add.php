<?= $this->extend("admin/template") ?>

<?= $this->section("page_title") ?>
<div class="page-header">
    <h4 class="page-title" style="color: white;">Tambah Platform</h4>
    <ul class="breadcrumbs">
        <li class="nav-home">
            <a style="color: white;" href="<?= base_url('eresto-admin/dashboard'); ?>">
                <i class="flaticon-home"></i>
            </a>
        </li>
        <li class="separator">
            <i class="flaticon-right-arrow text-white"></i>
        </li>
        <li class="nav-item">
            <a style="color: white;" href="<?= base_url('eresto-admin/platforms'); ?>">Data Platform</a>
        </li>
        <li class="separator">
            <i class="flaticon-right-arrow text-white"></i>
        </li>
        <li class="nav-item">
            <a style="color: white;" href="#">Tambah Platform</a>
        </li>
    </ul>
</div>
<?= $this->endSection() ?>

<?= $this->section("page_content") ?>

<div class="page-inner mt--5">
    <div class="row mt--2">
        <div class="col-md-12">
            <div class="card" style="padding-bottom: 15px;">
                <div class="card-header">
                    <h3 class="card-title">Tambah Platform</h3>
                </div>
                <form method="POST" action="<?= base_url('eresto-admin/platforms/process-add'); ?>" enctype="multipart/form-data">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="name"> Nama Platform</label>
                                    <input type="text" class="form-control <?= (validation_show_error('name')) ? 'is-invalid' : ''; ?>" value="<?= old("name") ?>" name="name" id="name" placeholder="Masukan nama platform. . . " required autocomplete="off">
                                    <div class="invalid-feedback">
                                        <?= validation_show_error('name'); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="title_content"> Judul Konten </label>
                                    <input type="text" class="form-control <?= (validation_show_error('title_content')) ? 'is-invalid' : ''; ?>" value="<?= old("title_content") ?>" name="title_content" id="title_content" placeholder="Masukan judul konten . . . " required autocomplete="off">
                                    <div class="invalid-feedback">
                                        <?= validation_show_error('title_content'); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="description_content">Deskripsi Konten</label>
                            <textarea class="form-control" id="description_content" name="description_content" rows="5" placeholder="Masukan deskripsi konten . . . "><?= old("description_content") ?></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="icon"> Ikon <small class="text-primary"><a target="_blank" href="https://themekita.com/demo-atlantis-lite-bootstrap/livepreview/examples/demo1/components/font-awesome-icons.html">(Liat Ikon..)</a></small></label>
                                    <input type="text" class="form-control <?= (validation_show_error('icon')) ? 'is-invalid' : ''; ?>" value="<?= old("icon") ?>" name="icon" id="icon" placeholder="Masukan ikon . . . " required autocomplete="off">
                                    <div class="invalid-feedback">
                                        <?= validation_show_error('icon'); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="priority"> Priority </label>
                                    <input type="number" class="form-control <?= (validation_show_error('priority')) ? 'is-invalid' : ''; ?>" value="<?= old("priority") ?>" name="priority" id="priority" placeholder="Masukan priority . . . " required autocomplete="off">
                                    <div class="invalid-feedback">
                                        <?= validation_show_error('priority'); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label><b>Gambar Konten</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="customFile" name="picture" onchange="gambar1(this);" accept=".png,.jpeg,.jpg,.gif" required>
                                <label class="custom-file-label" for="customFile">Choose file</label>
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
                                        };

                                        reader.readAsDataURL(input.files[0]);


                                    }
                                }
                            </script>
                        </div>
                        <div class="form-group">
                            <label for="">Preview Gambar :</label>
                            <img src="" id="G1">
                        </div>
                        <div class="form-group">
                            <label for="active">Status</label>
                            <select class="form-control form-control" id="active" name="active" required>
                                <option value="1">Aktif</option>
                                <option value="0">Tidak Aktif</option>
                            </select>
                        </div>

                    </div>
                    <div class="card-footer">
                        <a href="<?= base_url('eresto-admin/platforms'); ?>">
                            <button type="button" class="btn btn-danger float-left">Kembali</button>
                        </a>
                        <button type="submit" class="btn btn-primary float-right">Tambah</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section("page_script") ?>
<script>
    document.addEventListener('trix-file-accept', function(e) {
        e.preventDefault();
    })
</script>
<?= $this->endSection() ?>