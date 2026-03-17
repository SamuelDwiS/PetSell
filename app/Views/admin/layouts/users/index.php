<?= $this->extend('admin/base'); ?>
<?= $this->section('admin_content') ?>
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-r-0 title-margin-right">
                    <div class="page-header">
                        <div class="page-title">
                            <h1><?= $title ?></h1>
                        </div>
                        <form action="" method="get">
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" placeholder="Masukkan Data User" aria-label="Masukkan Data User" aria-describedby="button-addon2" name="cari">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="submit" id="button-addon2" name="submit">Cari</button>
                                </div>
                            </div>
                        </form> 
                        </div>
                    </div>
                    <div class="col-lg-4 p-l-0 title-margin-left">
                        <div class="page-header">
                            <div class="page-title">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="<?= site_url('admin/dashboard') ?>">Dashboard</a></li>
                                    <li class="breadcrumb-item active">Table-Export</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /# column -->

            </div>
            <!-- /# column -->
            <section id="main-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="bootstrap-data-table-panel">
                                    <div class="table-responsive">
                                        <table id="bootstrap-data-table-export" class="table table-striped table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Username</th>
                                                    <th>Role</th>
                                                    <th>Email</th>
                                                    <th>Phone Number</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $i = 1 + (2 * ($current - 1));
                                                foreach ($users as $user):
                                                ?>
                                                    <tr>
                                                        <td><?= $i++ ?></td>
                                                        <td><?= $user['username'] ?></td>
                                                        <td><?= $user['role'] ?></td>
                                                        <td><?= $user['email'] ?></td>
                                                        <td><?= $user['phone_number'] ?></td>
                                                        <td>
                                                            <a href="<?= site_url('admin/users/edit/' . $user['user_id']) ?>" class="btn btn-sm btn-primary">Edit</a>
                                                            <a href="<?= site_url('admin/users/delete/' . $user['user_id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                        <br>
                                        <?= $pager->links('users', 'page_user'); ?>
                                    </div>
                                </div>
                            </div>

                            <!-- /# card -->
                        </div>
                    </div>

                    <!-- /# column -->
                </div>
                <!-- /# row -->

                <div class="row">
                    <div class="col-lg-12">
                        <div class="footer">
                            <p>2018 © Admin Board. - <a href="#">example.com</a></p>
                        </div>
                    </div>
                </div>
            </section>

        </div>
    </div>
    <?= $this->endSection() ?>