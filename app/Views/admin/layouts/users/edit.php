<?= $this->extend('admin/base') ?>
<?= $this->section('admin_content') ?>
<div class="content-wrap">
    <div class="main">
        <!-- /# column -->
        <div class="col-lg-12">
            <div class="card">
                <div class="card-title">
                    <h4><?= $title ?></h4>
                    <?php if (isset($validation)) : ?>
                        <?= $validation->listErrors(); ?>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <div class="horizontal-form-elements">
                        <form class="form-horizontal" method="post" action="<?= site_url('admin/users/update/' . $user['user_id']) ?>" enctype="multipart/data">
                            <?= csrf_field(); ?>
                            <div class="row">
                                <div class="col-lg-7">
                                    <div class="form-group">
                                        <label for="inputUsername" class="col-sm-2 control-label">Username</label>
                                        <div class="col-sm-10">
                                            <input type="text" id="inputUsername" class="form-control <?= ($validation->hasError('username')) ? 'is-invalid' : '' ?>" name="username" value="<?= $user['username'] ?>">
                                            <div class="invalid-feedback">
                                                <?= $validation->getError('username') ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="inputPassword" class="col-sm-2 control-label">Password</label>
                                        <div class="col-sm-10">
                                            <input type="password" id="inputPassword" class="form-control" placeholder="Insert Password" name="password">
                                        </div>
                                        <div class="form-group">
                                            <label for="inputEmail" class="col-sm-2 control-label">Email</label>
                                            <div class="col-sm-10">
                                                <input type="email" id="inputEmail" class="form-control" placeholder="Email" name="email">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="inputPhoneNumber" class="col-sm-5 control-label">Phone Number</label>
                                        <div class="col-sm-10">
                                            <input type="text" id="inputPhoneNumber" class="form-control" placeholder="Insert Phone Number" name="phone_number">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="inputRole" class="col-sm-2 control-label">Role</label>
                                        <div class="col-sm-10">
                                            <select name="role" id="inputRole" class="form-control">
                                                <option value="admin">Admin</option>
                                                <!-- <option value="user">User</option> -->
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                    <!-- <div class="form-group">
                                        <label for="inputTextArea" class="col-sm-2 control-label">Text Area</label>
                                        <div class="col-sm-10">
                                            <textarea class="form-control" rows="3" placeholder="Text input"></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Readonly</label>
                                        <div class="col-sm-10">
                                            <input class="form-control" type="text" value="Readonly value" readonly="">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Disabled</label>
                                        <div class="col-sm-10">
                                            <input class="form-control" type="text" value="Disabled value" disabled="">
                                        </div>
                                    </div> -->
                                </div>
                                <!-- /# column -->
                                <!-- <div class="col-lg-6">
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Static Control</label>
                                        <div class="col-sm-10">
                                            <p class="form-control-static">email@example.com</p>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Helping text</label>
                                        <div class="col-sm-10">
                                            <input class="form-control" type="text" placeholder="Helping text">
                                            <span class="help-block">
                                                <small>A block of help text that breaks onto a new line and may extend beyond one line.</small>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Input Select</label>
                                        <div class="col-sm-10">
                                            <select class="form-control">
                                                <option>1</option>
                                                <option>2</option>
                                                <option>3</option>
                                                <option>4</option>
                                                <option>5</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Multiple Select</label>
                                        <div class="col-sm-10">
                                            <select multiple class="form-control">
                                                <option>1</option>
                                                <option>2</option>
                                                <option>3</option>
                                                <option>4</option>
                                                <option>5</option>
                                            </select>
                                        </div>
                                    </div>
                                </div> -->
                                <!-- /# column -->
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- /# card -->
        </div>
        <!-- /# column -->
    </div>
</div>
<?= $this->endSection() ?>