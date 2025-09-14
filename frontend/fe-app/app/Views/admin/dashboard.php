<?= $this->extend("admin/template") ?>

<?= $this->section("page_title") ?>
<h2 class="text-white pb-2 fw-bold">Dashboard</h2>
<h5 class="text-white op-7 mb-2">Halaman Dashboard</h5>
<?= $this->endSection() ?>

<?= $this->section("page_content") ?>

<div class="page-inner mt--5">
    <div class="row">
        <div class="col-md-8">
            <?php if ($firstModul): ?>
                <div class="card mt-3">
                    <div class="card-body">
                        <p class="card-title h3 mb-2"><?= esc($firstModul['class']['name']) ?></p>
                        <h1><?= esc($firstModul['name']) ?></h1>
                        <p class="card-text"><?= esc($firstModul['synopsis']) ?></p>
                        <div class="row px-3 align-items-center">
                            <p class="h4 mb-0">
                                <i class="fas fa-user mr-2"></i> Pemateri By <?= esc($firstModul['user']['name']) ?>
                            </p>
                            <p class="h4 mb-0 ml-4">
                                <i class="fas fa-calendar mr-2"></i> <?= esc($firstModul['date']) ?>
                            </p>
                            <button class="btn btn-lg btn-primary ml-auto">Mulai Learning</button>
                        </div>

                    </div>
                </div>
            <?php else: ?>
                <p>Tidak ada data modul</p>
            <?php endif; ?>
        </div>
        <div class="col-md-4">
            <div class="card card-profile">
                <div class="card-header" style="background-image: url('../assets/img/blogpost.jpg')">
                    <div class="profile-picture">
                        <div class="avatar avatar-xl">
                            <img src="<?= esc($profile['image']) ?>" alt="..." class="avatar-img rounded-circle">
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="user-profile text-center">
                        <div class="name">Selamat Datang, <?= esc($profile['name']) ?></div>
                        <div class="desc">Di LMS By Adhivasindo</div>
                        <div class="view-profile">
                            <a href="<?= base_url('app-admin/profile') ?>" class="btn btn-secondary btn-block">View Full Profile</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-8">
            <div class="row">
                <?php if (!empty($classes)): ?>
                    <?php foreach ($classes as $cls): ?>
                        <div class="col-md-4">
                            <div class="card">
                                <img src="<?= esc($cls['image']) ?>" width="200px" height="200px" class="card-img-top" alt="<?= esc($cls['name']) ?>">
                                <div class="card-body">
                                    <h5 class="card-title"><?= esc($cls['name']) ?></h5>
                                    <p class="card-text"><?= esc($cls['description']) ?></p>
                                </div>
                                <?php if (!empty($cls['moduls'])): ?>
                                    <ul class="list-group list-group-flush">
                                        <?php foreach ($cls['moduls'] as $mod): ?>
                                            <?php
                                            $active = '';
                                            if ($firstModul['id'] == $mod['id']) {
                                                $active = 'bg-warning';
                                            }
                                            ?>
                                            <li class="list-group-item <?= $active; ?>"><?= esc($mod['name']) ?> (<?= esc($mod['code']) ?>)</li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php else: ?>
                                    <div class="card-body">
                                        <p class="card-text"><em>Tidak ada modul</em></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Tidak ada data classes.</p>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-round">
                <div class="card-body">
                    <div class="card-title fw-mediumbold">Schedule Terbaru</div>
                    <div class="card-list">
                        <?php if (!empty($schedules['data']['data'])): ?>
                            <?php foreach ($schedules['data']['data'] as $sch): ?>
                                <div class="item-list d-flex align-items-center justify-content-between mb-2">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar">
                                            <img src="<?= esc($sch['image']) ?>"
                                                alt="<?= esc($sch['name']) ?>"
                                                class="avatar-img rounded-circle">
                                        </div>
                                        <div class="info-user ml-3">
                                            <div class="username"><?= esc($sch['name']) ?></div>
                                            <div class="status">
                                                <?= esc($sch['date']) ?>
                                                (<?= esc($sch['start_time']) ?> - <?= esc($sch['end_time']) ?>) With <?= esc($sch['user']['name']) ?>
                                            </div>
                                        </div>
                                    </div>
                                    <button class="btn btn-icon btn-primary btn-round btn-xs">
                                        <i class="fas fa-angle-right"></i>
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted">Tidak ada jadwal.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <div class="row mt--2">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <h4 class="card-title">Nilai Peserta</h4>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="basic-datatables" class="display table table-striped table-hover" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Class</th>
                                    <th>Modul</th>
                                    <th>Point</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($reports['data']['data'])): ?>
                                    <?php $no = 1; ?>
                                    <?php foreach ($reports['data']['data'] as $report): ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= esc($report['user']['name']) ?></td>
                                            <td><?= esc($report['class']['name']) ?></td>
                                            <td><?= esc($report['modul']['code']) ?></td>
                                            <td><?= esc($report['point']) ?></td>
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