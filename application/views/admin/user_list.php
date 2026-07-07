<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="float-right">
                    <button type="button" data-toggle="modal" data-target="#usersModal" class="btn mb-2 btn-outline-primary"><i class="fe fe-plus"></i> Add User</button>
                </div>
                <h2 class="mb-2 page-title"><?= $title ?></h2>
                <div class="row my-4">
                    <?php if ($this->session->flashdata('success')) : ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= $this->session->flashdata('success') ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>
                    <!-- Small table -->
                    <div class="col-md-12">
                        <div class="card shadow">
                            <div class="card-body">
                                <!-- table -->
                                <table class="table datatables" id="dataTable-users" data-url="<?= base_url('admin/getUsers') ?>">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Username</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th>Tenant</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div> <!-- simple table -->
                </div> <!-- end section -->
            </div> <!-- .col-12 -->
        </div> <!-- .row -->
    </div> <!-- .container-fluid -->
    <div class="modal fade modal-notif modal-slide" tabindex="-1" role="dialog" aria-labelledby="defaultModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="defaultModalLabel">Notifications</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="list-group list-group-flush my-n3">
                        <div class="list-group-item bg-transparent">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="fe fe-box fe-24"></span>
                                </div>
                                <div class="col">
                                    <small><strong>Package has uploaded successfull</strong></small>
                                    <div class="my-0 text-muted small">Package is zipped and uploaded</div>
                                    <small class="badge badge-pill badge-light text-muted">1m ago</small>
                                </div>
                            </div>
                        </div>
                        <div class="list-group-item bg-transparent">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="fe fe-download fe-24"></span>
                                </div>
                                <div class="col">
                                    <small><strong>Widgets are updated successfull</strong></small>
                                    <div class="my-0 text-muted small">Just create new layout Index, form, table</div>
                                    <small class="badge badge-pill badge-light text-muted">2m ago</small>
                                </div>
                            </div>
                        </div>
                        <div class="list-group-item bg-transparent">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="fe fe-inbox fe-24"></span>
                                </div>
                                <div class="col">
                                    <small><strong>Notifications have been sent</strong></small>
                                    <div class="my-0 text-muted small">Fusce dapibus, tellus ac cursus commodo</div>
                                    <small class="badge badge-pill badge-light text-muted">30m ago</small>
                                </div>
                            </div> <!-- / .row -->
                        </div>
                        <div class="list-group-item bg-transparent">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="fe fe-link fe-24"></span>
                                </div>
                                <div class="col">
                                    <small><strong>Link was attached to menu</strong></small>
                                    <div class="my-0 text-muted small">New layout has been attached to the menu</div>
                                    <small class="badge badge-pill badge-light text-muted">1h ago</small>
                                </div>
                            </div>
                        </div> <!-- / .row -->
                    </div> <!-- / .list-group -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-block" data-dismiss="modal">Clear All</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="usersModal" tabindex="-1" role="dialog" aria-labelledby="usersModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Form User</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">X</span></button>
                </div>
                <form action="<?php echo base_url('admin/storeUsers') ?>" method="post" id="form-users">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-row mb-4">
                                    <label for="">Username</label>
                                    <input type="text" name="username" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-row mb-4">
                                    <label for="">Email</label>
                                    <input type="email" name="email" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-row mb-4">
                                    <label for="">Role</label>
                                    <select name="role_id" class="form-control">
                                        <option value="">-- Pilih Role --</option>
                                        <?php foreach ($roles as $role): ?>
                                            <option value="<?= $role['id_role'] ?>"><?= $role['role_name'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-row mb-4">
                                    <label for="">Password</label>
                                    <input type="password" name="password" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-row mb-4">
                                    <label for="">Confirm Password</label>
                                    <input type="password" name="confirm_password" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-row mb-4">
                                    <label for="">Tenant</label>
                                    <select name="tenant_id" class="form-control">
                                        <option value="">-- Pilih Tenant --</option>
                                        <?php foreach ($tenants as $tenant): ?>
                                            <option value="<?= $tenant['id_tenant'] ?>"><?= $tenant['name_tenant'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="editUsersModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Form Edit User</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">X</span></button>
                </div>
                <form action="<?php echo base_url('admin/updateUsers') ?>" method="post" id="form-edit-users">
                    <div class="modal-body">
                        <div class="row">
                            <input type="hidden" name="id_user" id="edit-id_user">

                            <div class="col-md-12">
                                <div class="form-row mb-4">
                                    <label for="">Username</label>
                                    <input type="text" name="username" class="form-control" id="edit-username">
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-row mb-4">
                                    <label for="">Email</label>
                                    <input type="email" name="email" class="form-control" id="edit-email">
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-row mb-4">
                                    <label for="">Role</label>
                                    <select name="role_id" class="form-control" id="edit-role">
                                        <option value="">-- Pilih Role --</option>
                                        <?php foreach ($roles as $role): ?>
                                            <option value="<?= $role['id_role'] ?>"><?= $role['role_name'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-row mb-4">
                                    <label for="">Tenant</label>
                                    <select name="tenant_id" class="form-control" id="edit-tenant">
                                        <option value="">-- Pilih Tenant --</option>
                                        <?php foreach ($tenants as $tenant): ?>
                                            <option value="<?= $tenant['id_tenant'] ?>"><?= $tenant['name_tenant'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-row mb-4">
                                    <label for="">Status</label>
                                    <select name="status" class="form-control" id="edit-status">
                                        <option value="">-- Pilih Status --</option>
                                        <option value="active">Active</option>
                                        <option value="disabled">Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main> <!-- main -->

<script>
    const URL_USERS = '<?= base_url('admin/getUsersById') ?>';
    const URL_DELETE_USERS = '<?= base_url('admin/deleteUsers') ?>';
</script>