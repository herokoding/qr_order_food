<main role="main" class="main-content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="float-right">
                    <button type="button" data-toggle="modal" data-target="#menusModal" class="btn mb-2 btn-outline-primary"><i class="fe fe-plus"></i> Add Menu</button>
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
                                <table class="table datatables" id="dataTable-menus" data-url="<?= base_url('admin/getMenus') ?>">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Title</th>
                                            <th>URL</th>
                                            <th>Icon</th>
                                            <th>Order No</th>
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
    <div class="modal fade" id="menusModal" tabindex="-1" role="dialog" aria-labelledby="menusModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Form User</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">X</span></button>
                </div>
                <form action="<?php echo base_url('admin/storeMenus') ?>" method="post" id="form-users">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-row mb-4">
                                    <label for="">Title Menu</label>
                                    <input type="text" name="title" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-row mb-4">
                                    <label for="">URL Menu</label>
                                    <input type="text" name="url" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-row mb-4">
                                    <label for="">Parent Menu</label>
                                    <select name="parent_id" class="form-control">
                                        <option value="">-- Pilih Role --</option>
                                        <?php foreach ($menus as $menu): ?>
                                            <option value="<?= $menu['id_sidebar'] ?>"><?= $menu['title'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-row mb-4">
                                    <label for="">Icon</label>
                                    <input type="text" name="icon" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-row mb-4">
                                    <label for="">Is Heading</label>
                                    <select name="is_heading" id="" class="form-control">
                                        <option value="0">No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-row mb-4">
                                    <label for="">Order Menu</label>
                                    <input type="number" name="order_no" id="" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save Menu</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="editMenusModal" tabindex="-1" role="dialog" aria-labelledby="menusModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Form Edit Menu</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">X</span></button>
                </div>
                <form action="<?php echo base_url('admin/updateMenus') ?>" method="post" id="form-edit-users">
                    <div class="modal-body">
                        <div class="row">
                            <input type="hidden" name="id_sidebar" id="edit-id_sidebar">

                            <div class="col-md-12">
                                <div class="form-row mb-4">
                                    <label for="">Title Menu</label>
                                    <input type="text" name="title" id="edit-title" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-row mb-4">
                                    <label for="">URL Menu</label>
                                    <input type="text" name="url" id="edit-url" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-row mb-4">
                                    <label for="">Parent Menu</label>
                                    <select name="parent_id" id="edit-parent_id" class="form-control">
                                        <option value="">-- Pilih Role --</option>
                                        <?php foreach ($menus as $menu): ?>
                                            <option value="<?= $menu['id_sidebar'] ?>"><?= $menu['title'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-row mb-4">
                                    <label for="">Icon</label>
                                    <input type="text" name="icon" id="edit-icon" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-row mb-4">
                                    <label for="">Is Heading</label>
                                    <select name="is_heading" id="edit-is_heading" class="form-control">
                                        <option value="0">No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-row mb-4">
                                    <label for="">Order Menu</label>
                                    <input type="number" name="order_no" id="edit-order_no" class="form-control">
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
    <div class="modal fade" id="accessMenusModal" tabindex="-1" role="dialog" aria-labelledby="menusModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Form Access Menu</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">X</span></button>
                </div>
                <form action="<?php echo base_url('admin/updateAccessRole') ?>" method="post" id="form-access-menu">
                    <div class="modal-body">
                        <div class="row">
                            <input type="hidden" name="id_sidebar" id="access_id_sidebar">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="font-weight-bold">Hak Akses Role :</label>
                                    <div class="row pt-2">
                                        <?php foreach ($roles as $role): ?>
                                            <div class="col-md-4 mb-2">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox"
                                                        name="role_id[]"
                                                        value="<?= $role['id_role'] ?>"
                                                        class="custom-control-input role-checkbox"
                                                        id="role_<?= $role['id_role'] ?>">
                                                    <label class="custom-control-label" for="role_<?= $role['id_role'] ?>">
                                                        <?= $role['role_name'] ?>
                                                    </label>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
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
    const URL_MENUS = '<?= base_url('admin/getMenusById') ?>';
    const URL_DELETE_MENUS = '<?= base_url('admin/deleteMenus') ?>';
    const URL_GET_ROLES = '<?= base_url('admin/getRolesByAccess') ?>';
</script>