<?= $this->extend("admin/template") ?>

<?= $this->section("page_title") ?>
<div class="page-header">
    <h4 class="page-title" style="color: white;">Tambah Data Tutorial</h4>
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
            <a style="color: white;" href="">Tambah Data Tutorial</a>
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
                    <h3 class="card-title">Tambah Tutorial</h3>
                </div>
                <form method="POST" action="<?= base_url('eresto-admin/tutorials/process-add'); ?>" enctype="multipart/form-data">
                    <input type="hidden" name="platform_id" value="<?= $platform->platform_id; ?>">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="title"> Judul </label>
                                    <input type="text" class="form-control <?= (validation_show_error('title')) ? 'is-invalid' : ''; ?>" value="<?= old('title') ?>" name="title" id="title" placeholder="Masukan judul . . . " required autocomplete="off">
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
                                    <input type="number" class="form-control <?= (validation_show_error('priority')) ? 'is-invalid' : ''; ?>" value="<?= old('priority') ?>" name="priority" id="priority" placeholder="Masukan priority . . . " required autocomplete="off">
                                    <div class="invalid-feedback">
                                        <?= validation_show_error('priority'); ?>
                                    </div>
                                </div>
                            </div>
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
                        <a href='<?= base_url("eresto-admin/platforms/$platform->platform_id/tutorials") ?>'>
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