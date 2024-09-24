<style>
    table .help-block.form-error {
        display: none;
    }

    input.disabled {
        outline: none !important;
        box-shadow: none !important;
        border-width: initial;
        border-style: none;
        border-image: initial;
    }
</style>

<div class="m-content" id="new-physical-inventory">
    <form id="frm-edit-physical-inventory">
        <div class="row">
            <div class="col-xl-9 col-lg-9 col-md-9 col-sm-12">
                <div class="m-portlet m-portlet--mobile">
                    <div class="m-portlet__head">
                        <div class="m-portlet__head-caption">
                            <div class="m-portlet__head-title d-flex flex-row align-items-center">
                                <a class="btn btn-default m-btn m-btn--icon m-btn--icon-only m-btn--hover-primary m-btn--pill btnNew"
                                   href="<?= base_url('inventory/physical_inventory') ?>">
                                    <i class="fa fa-arrow-left"></i>
                                </a>
                                <h3 class="m-portlet__head-text mb-0 ml-3">Edit Physical Inventory</h3>
                            </div>
                        </div>
                        <div class="m-portlet__head-tools">
                            <ul class="m-portlet__nav">
                                <li class="m-portlet__nav-item">
                                    <?php if ((int)$data->main->status === 0): ?>
                                        <button class="m-portlet__nav-link btn btn-sm btn-success m-btn m-btn--icon btnNew"
                                                type="button" style="font-family: sans-serif;" data-toggle="modal"
                                                data-target="#scan-item-modal">
                                            <span>
                                                <i class="la la-barcode"></i>
                                                <span>SCAN ITEM</span>
                                            </span>
                                        </button>
                                        <button class="m-portlet__nav-link btn btn-sm btn-success m-btn m-btn--icon btnNew"
                                                type="button" style="font-family: sans-serif;" data-toggle="modal"
                                                data-target="#add-item-modal">
                                            <span>
                                                <i class="fa fa-plus"></i>
                                                <span>Add ITEMS</span>
                                            </span>
                                        </button>
                                    <?php else: ?>
                                        <?php
                                        $badgeColor = null;
                                        $statusName = null;
                                        switch ((int)$data->main->status) {
                                            case 0:
                                                $badgeColor = "m-badge--warning";
                                                $statusName = "Pending";
                                                break;
                                            case 1:
                                                $badgeColor = "m-badge--success";
                                                $statusName = "Verified";
                                                break;
                                            case 2:
                                                $badgeColor = "m-badge--danger";
                                                $statusName = "Cancelled";
                                                break;
                                            default:
                                                $badgeColor = "m-badge--metal";
                                                $statusName = "Void";
                                                break;
                                        }
                                        ?>
                                        <span class="m-badge <?= $badgeColor ?> m-badge--wide m--font-boldest mr-3"><?= $statusName ?></span>
                                    <?php endif; ?>

                                    <button type="button" class="btnPrint btn btn-default m-btn m-btn--icon btn-sm"
                                            onclick="window.open('<?= base_url("/inventory/printable/physical_inventory/" . $data->main->id) ?>', '_blank')">
                                        <span>
                                            <i class="fa fa-print"></i>
                                            <span>Print</span>
                                        </span>
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="m-portlet__body">
                        <div class="table-responsive-sm">
                            <table class="table table-bordered table-hover" id="tbl-selected-items">
                                <thead>
                                <tr>
                                    <th style="width: 13%;">SKU</th>
                                    <th>ITEM DESCRIPTION</th>
                                    <th style="width: 13%;">CURRENT QTY.</th>
                                    <th style="width: 13%;">PHYSICAL COUNT</th>
                                    <th style="width: 10%;">VARIANCE</th>
                                    <th style="width: 5%;"></th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($data->contents AS $content): ?>
                                    <tr id="row-selected-<?= $content->id ?>"
                                        style="<?= ($content->status === 'invalid') ? 'background-color: #f4f4f5;' : '' ?>">
                                        <td>
                                            <?= $content->sku ?>
                                            <input type='hidden' value='<?= $content->id ?>' name='id[]'>
                                            <input type='hidden' value='<?= $content->content_id ?>' name='content_id[]'>
                                            <input type='hidden' value='<?= $content->qty ?>' name='qty[]'>
                                        </td>
                                        <td><?= $content->name ?></td>
                                        <td><?= $content->qty ?></td>
                                        <td>
                                            <input type='text' class='form-control <?= $content->status === 'valid' ? '' : 'disabled' ?>'
                                                   name='count[]' data-validation='required'
                                                   oninput='determineVariance(<?= $content->qty ?>, <?= $content->id ?>, this)'
                                                   value="<?= $content->count ?>"
                                                   <?= ((int)$data->main->status === 0) ? "" : "disabled" ?>
                                                   <?= $content->status === 'valid' ? '' : 'readonly' ?>>
                                        </td>
                                        <td>
                                            <div id='row-selected-variance-<?= $content->id ?>'>
                                                <span class='m--font-boldest2 m-badge m-badge--wide <?= ($content->variance > 0 ? "m-badge--success" : "m-badge--danger") ?>'>
                                                    <?= $content->variance ?>
                                                </span>
                                            </div>
                                            <input type='hidden' value='<?= $content->variance ?>' name='variance[]'>
                                        </td>
                                        <td class="text-center">
                                            <button class='btn btn-sm btn-danger m-btn m-btn--icon m-btn--icon-only btnEdit'
                                                    onclick="deleteContentPermanently(<?= $content->content_id ?>, '<?= htmlspecialchars($content->name) ?>', <?= $content->id ?>)"
                                                    type="button"
                                                    <?= ((int)$data->main->status === 0 && $content->status === 'valid') ? "" : "disabled" ?>>
                                                <i class='fa fa-trash-o'></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12">
                <div class="m-portlet m-portlet--mobile">
                    <div class="m-portlet__head">
                        <div class="m-portlet__head-caption">
                            <div class="m-portlet__head-title">
                                <h3 class="m-portlet__head-text">Details</h3>
                            </div>
                        </div>
                        <div class="m-portlet__head-tools">
                            <ul class="m-portlet__nav">
                                <li class="m-portlet__nav-item"></li>
                            </ul>
                        </div>
                    </div>
                    <div class="m-portlet__body">
                        <div class="form-group">
                            <label for="">Reference No.</label>
                            <input type="text" disabled class="form-control" value="<?= $data->main->ref_no ?>">
                            <input type="hidden" class="form-control" name="ref_no" value="<?= $data->main->ref_no ?>">
                            <input type="hidden" name="m_id" value="<?= $data->main->id ?>">
                        </div>
                        <div class="form-group">
                            <label for="">
                                <span>Remarks</span>
                                <span class="text-danger font-weight-bold">*</span>
                            </label>
                            <textarea class="form-control" rows="4" data-validation="required"
                                      name="remarks" <?= ((int)$data->main->status) !== 0 ? "disabled" : ""; ?>><?= $data->main->remarks ?></textarea>
                        </div>
                        <div class="form-group pt-3">
                            <label for="">Created By</label>
                            <input type="text" disabled class="form-control" value="<?= $data->main->created_by_name ?>">
                        </div>
                        <div class="form-group">
                            <label for="">Created At</label>
                            <input type="text" disabled class="form-control" id="created_at"
                                   value="<?= date('M d, Y h:i:s a', strtotime($data->main->created_at)) ?>">
                        </div>

                        <div class="form-group pt-4">
                            <label for="">Last Updated By</label>
                            <input type="text" disabled class="form-control" value="<?= $data->main->last_updated_by_name ?>">
                        </div>
                        <div class="form-group">
                            <label for="">Updated At</label>
                            <input type="text" disabled class="form-control"
                                   value="<?= !empty($data->main->last_updated_at) ? date('M d, Y h:i:s a', strtotime($data->main->last_updated_at)) : '' ?>">
                        </div>

                        <?php if ((int)$data->main->status !== 0): ?>
                            <div class="form-group pt-4">
                                <label for=""><?= (int)$data->main->status === 1 ? "Verified" : "Cancelled" ?> By</label>
                                <input type="text" disabled class="form-control"
                                       value="<?= $data->main->_confirmed_by ?>">
                            </div>
                            <div class="form-group">
                                <label for=""><?= (int)$data->main->status === 1 ? "Verified" : "Cancelled" ?> At</label>
                                <input type="text" disabled class="form-control"
                                       value="<?= !empty($data->main->_confirmed_by) ? date('M d, Y h:i:s a', strtotime($data->main->date_confirmed)) : "---"; ?>">
                            </div>
                        <?php endif; ?>

                        <div class="row pt-3">
                            <?php if ((int)$data->main->status === 0): ?>
                                <div class="col-12 text-right">
                                    <button class="btn m-btn btn-primary btnSave" type="submit">Save Changes</button>
                                </div>
                                <!--<div class="col-12">
                                    <div class="m-alert m-alert--outline alert alert-info">
                                        For viewing only.
                                    </div>
                                </div>-->
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<div class="modal fade" tabindex="-1" role="dialog" id="modal-confirm-permanent-remove-item">
    <form action="" id="frm-confirm-permanent-remove-item">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Remove Confirmation</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Modal body text goes here.</p>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary btnEdit">Yes</button>
                    <button type="button" class="btn btn-danger btnEdit" data-dismiss="modal">No</button>
                </div>
            </div>
        </div>
    </form>
</div>

<?php $this->load->view("inventory_checking/physical_inventory/modals/static/add_item_modal"); ?>
<?php $this->load->view("inventory_checking/physical_inventory/modals/static/scan_item_modal"); ?>

<script type="text/javascript">
    let selectedItems = <?=json_encode($data->contents)?>;
</script>
<script type="text/javascript" src="<?= base_url('assets/js/inventory_checking/edit_physical_inventory.script.js') ?>"></script>
