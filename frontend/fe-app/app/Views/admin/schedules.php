<?= $this->extend("admin/template") ?>

<?= $this->section("page_title") ?>
<div class="page-header">
    <h4 class="page-title" style="color: white;">Pengelolaan Data Jadwal</h4>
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
            <a style="color: white;" href="">Data Jadwal</a>
        </li>
    </ul>
</div>
<?= $this->endSection() ?>

<?= $this->section("page_content") ?>

<div class="page-inner mt--5">
    <div class="row mt--2">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <h4 class="card-title">Data Jadwal</h4>
                        <a href='' class="btn btn-primary btn-round ml-auto">
                            <i class="fa fa-plus"></i>
                            Tambah Data
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="basic-datatables" class="display table table-striped table-hover" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Gambar</th>
                                    <th>Pemateri</th>
                                    <th>Nama</th>
                                    <th>Tanggal</th>
                                    <th>Jam</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($schedules['data']['data'])): ?>
                                    <?php $no = 1; ?>
                                    <?php foreach ($schedules['data']['data'] as $schedule): ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><img src="<?= esc($schedule['image']) ?>" alt="" width="50px" height="50px"></td>
                                            <td><?= esc($schedule['user']['name']) ?></td>
                                            <td><?= esc($schedule['name']) ?></td>
                                            <td><?= esc($schedule['date']) ?></td>
                                            <td><?= esc($schedule['start_time']) ?> - <?= esc($schedule['end_time']) ?></td>
                                            <td class='text-center'>
                                                <a href="" class="btn btn-success btn-sm text-white">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <a href="" onclick="return confirm('Apakah anda yakin hapus')" class="btn btn-danger btn-sm text-white">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center">Tidak ada data.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
<?= $this->endSection() ?>

<?= $this->section("page_script") ?>
<?= $this->endSection() ?>