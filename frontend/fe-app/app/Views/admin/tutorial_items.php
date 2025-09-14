<?= $this->extend("admin/template") ?>

<?= $this->section("page_title") ?>
<div class="page-header">
    <h4 class="page-title" style="color: white;">Pengelolaan Data Tutorial Item</h4>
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
            <a style="color: white;" href='<?= base_url("eresto-admin/platforms/$platform->platform_id/tutorials") ?>'>Data Tutorial (<?= $tutorial->title; ?>)</a>
        </li>
        <li class="separator">
            <i class="flaticon-right-arrow text-white"></i>
        </li>
        <li class="nav-item">
            <a style="color: white;" href="">Data Tutorial Item</a>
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
                        <h4 class="card-title">Data Tutorial Item</h4>
                        <a href='<?= base_url("eresto-admin/tutorials/$tutorial->tutorial_id/tutorial-items/view-add") ?>' class="btn btn-primary btn-round ml-auto">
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
                                    <th>Priority</th>
                                    <th>Judul</th>
                                    <th>Tanggal</th>
                                    <th>Pembuat</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $d = 0;
                                foreach ($tutorial_items as $tutorial_item) :
                                    $d++;
                                ?>
                                    <tr>
                                        <td align="text-center"><?= $d ?></td>
                                        <td><?= $tutorial_item->priority ?></td>
                                        <td><?= $tutorial_item->title ?></td>
                                        <td>
                                            <?= date('d-m-Y', strtotime($tutorial_item->date)) ?>
                                        </td>
                                        <td><?= $tutorial_item->user_name ?></td>
                                        <td>
                                            <?php if ($tutorial_item->active == 1) : ?>
                                                <span class="badge badge-success">Aktif</span>
                                            <?php else : ?>
                                                <span class="badge badge-danger">Tidak Aktif</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class='text-center'>
                                            <a href='<?= base_url("eresto-admin/tutorial-items/view-edit/$tutorial_item->tutorial_item_id") ?>' class="btn btn-success btn-sm text-white">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <a href='<?= base_url("eresto-admin/tutorial-items/process-delete/$tutorial_item->tutorial_item_id") ?>' onclick="return confirm('Apakah anda yakin hapus <?= $tutorial_item->title ?>')" class="btn btn-danger btn-sm text-white">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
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