<?= $this->extend("admin/template") ?>

<?= $this->section("page_title") ?>
<div class="page-header">
    <h4 class="page-title" style="color: white;">Ubah Platform</h4>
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
            <a style="color: white;" href="#">Ubah Platform</a>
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
                    <h3 class="card-title">Ubah Platform</h3>
                </div>
                <form method="POST" action="<?= base_url('eresto-admin/platforms/process-edit'); ?>" enctype="multipart/form-data">
                    <input type="hidden" name="platform_id" value="<?= $platform->platform_id ?>">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="name"> Nama Platform</label>
                                    <input type="text" class="form-control <?= (validation_show_error('name')) ? 'is-invalid' : ''; ?>" name="name" id="name" placeholder="Masukan nama platform. . . " value="<?= (old('name') ? old('name') : $platform->name) ?>" required autocomplete="off">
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
                                    <input type="text" class="form-control <?= (validation_show_error('title_content')) ? 'is-invalid' : ''; ?>" name="title_content" id="title_content" value="<?= (old('title_content') ? old('title_content') : $platform->title_content) ?>" placeholder="Masukan judul konten . . . " required autocomplete="off">
                                    <div class="invalid-feedback">
                                        <?= validation_show_error('title_content'); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="description_content">Deskripsi Konten</label>
                            <textarea class="form-control" id="description_content" name="description_content" rows="5" placeholder="Masukan deskripsi konten . . . "><?= (old('description_content') ? old('description_content') : $platform->description_content) ?></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="icon"> Ikon <small class="text-primary"><a target="_blank" href="https://themekita.com/demo-atlantis-lite-bootstrap/livepreview/examples/demo1/components/font-awesome-icons.html">(Liat Ikon..)</a></small></label>
                                    <input type="text" value="<?= (old('icon') ? old('icon') : $platform->icon) ?>" class="form-control <?= (validation_show_error('icon')) ? 'is-invalid' : ''; ?>" name="icon" id="icon" placeholder="Masukan ikon . . . " required autocomplete="off">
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
                                    <input type="number" value="<?= (old('priority') ? old('priority') : $platform->priority) ?>" class="form-control <?= (validation_show_error('priority')) ? 'is-invalid' : ''; ?>" name="priority" id="priority" placeholder="Masukan priority . . . " required autocomplete="off">
                                    <div class="invalid-feedback">
                                        <?= validation_show_error('priority'); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <input type="hidden" name="picture_old" value="<?= $platform->picture ?>" id="picture_old">
                            <label><b>Gambar</b></label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="customFile" name="picture" onchange="gambar1edit(this);" accept=".png,.jpeg,.jpg,.gif">
                                <label class="custom-file-label" for="customFile">Choose file</label>
                            </div>
                            <script>
                                function gambar1edit(input) {
                                    if (input.files && input.files[0]) {
                                        var reader = new FileReader();

                                        reader.onload = function(e) {
                                            $('#editPicture')
                                                .attr('src', e.target.result)
                                                .width(250)
                                                .height(150);
                                        };

                                        reader.readAsDataURL(input.files[0]);
                                    }
                                }
                            </script>
                            </script>
                        </div>
                        <div class="form-group">
                            <label for="">Preview Gambar :</label>
                            <img src="<?= base_url('/public/platforms-images/' . $platform->picture) ?>" id="editPicture" class="img-thumbnail" style="max-height: 150px; max-width: 250px;" width="250" height="150">
                        </div>
                        <div class="form-group">
                            <label for="active">Status</label>
                            <select class="form-control" id="active" name="active" required>
                                <option value="1" <?= ($platform->active == 1) ? 'selected' : '' ?>>Aktif</option>
                                <option value="0" <?= ($platform->active == 0) ? 'selected' : '' ?>>Tidak Aktif</option>
                            </select>
                        </div>

                    </div>
                    <div class="card-footer">
                        <a href="<?= base_url('eresto-admin/platforms'); ?>">
                            <button type="button" class="btn btn-danger float-left">Kembali</button>
                        </a>
                        <button type="submit" class="btn btn-primary float-right">Ubah</button>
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