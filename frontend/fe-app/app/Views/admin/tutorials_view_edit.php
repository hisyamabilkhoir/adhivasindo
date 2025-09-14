<?= $this->extend("admin/template") ?>

<?= $this->section("page_title") ?>
<div class="page-header">
    <h4 class="page-title" style="color: white;">Ubah Data Tutorial</h4>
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
            <a style="color: white;" href="<?= base_url('eresto-admin/platforms'); ?>">Data Platform (<?= $platform->name; ?>)</a>
        </li>
        <li class="separator">
            <i class="flaticon-right-arrow text-white"></i>
        </li>
        <li class="nav-item">
            <a style="color: white;" href='<?= base_url("eresto-admin/platforms/$platform->platform_id/tutorials") ?>'>Data Tutorial</a>
        </li>
        <li class="separator">
            <i class="flaticon-right-arrow text-white"></i>
        </li>
        <li class="nav-item">
            <a style="color: white;" href="">Ubah Data Tutorial</a>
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
                    <h3 class="card-title">Ubah Tutorial</h3>
                </div>
                <form method="POST" action="<?= base_url('eresto-admin/tutorials/process-edit'); ?>" enctype="multipart/form-data">
                    <input type="hidden" name="platform_id" value="<?= $platform->platform_id; ?>">
                    <input type="hidden" name="tutorial_id" value="<?= $tutorial->tutorial_id; ?>">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="title"> Judul </label>
                                    <input type="text" class="form-control <?= (validation_show_error('title')) ? 'is-invalid' : ''; ?>" value="<?= (old('title') ? old('title') : $tutorial->title) ?>" name="title" id="title" placeholder="Masukan judul . . . " required autocomplete="off">
                                    <div class="invalid-feedback">
                                        <?= validation_show_error('title'); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="priority"> Priority </label>
                                    <input type="number" class="form-control <?= (validation_show_error('priority')) ? 'is-invalid' : ''; ?>" value="<?= (old('priority') ? old('priority') : $tutorial->priority) ?>" name="priority" id="priority" placeholder="Masukan priority . . . " required autocomplete="off">
                                    <div class="invalid-feedback">
                                        <?= validation_show_error('priority'); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="active">Status</label>
                            <select class="form-control" id="active" name="active" required>
                                <option value="1" <?= ($tutorial->active == 1) ? 'selected' : '' ?>>Aktif</option>
                                <option value="0" <?= ($tutorial->active == 0) ? 'selected' : '' ?>>Tidak Aktif</option>
                            </select>
                        </div>

                    </div>
                    <div class="card-footer">
                        <a href='<?= base_url("eresto-admin/platforms/$platform->platform_id/tutorials") ?>'>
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