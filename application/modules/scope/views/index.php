<?php $actions = $this->core_layout->getCurrentActions(); ?>

<style>
    .closed-icon {
        transform: rotate(0);
    }

    .opened-icon {
        transform: rotate(90deg);
    }

    i {
        transition: transform 0.25s ease;
    }

    .bell {
        position: absolute;
        top: 54% !important;
        left: 48% !important;
        transform: translate(-50%, -50%);
        animation-name: bell-ring;
        animation-duration: 2s;
        animation-iteration-count: infinite;
    }

    .swal2-input-label{
        margin: 0 !important;
        font-weight: 700;
    }

    .swal2-textarea{
        margin-top: 5px !important;
    }

    @keyframes bell-ring {
        0% { transform: translate(-50%, -50%); }
        5%, 15% { transform: translate(-50%, -50%) rotate(25deg); }
        10%, 20% { transform: translate(-50%, -50%) rotate(-25deg); }
        25%  { transform: translate(-50%, -50%) rotate(0deg); }
        100% { transform: translate(-50%, -50%) rotate(0deg); }
    }

    @media (min-width: 1244px) {
        #modal-xl {
            max-width: 1563px;
        }
    }

    /* Keep text visible but dimmed */
    #modal-sub-scope_of_work-new .modal-content.dimmed > * {
        position: relative;
        z-index: 11;
    }
    #modal-sub-scope_of_work-new .modal-content.dimmed {
        filter: blur(2px) brightness(0.7);
    }

    label.required:after {
        content: "*";
        padding-left: 4px;
        color: red;
        font-weight: bolder;
    }
</style>

<div class="m-content">
    <div class="row">
        <div class="col-lg-12">
            <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__head">
					<div class="m-portlet__head-caption">
						<div class="m-portlet__head-title">
							<h3 class="m-portlet__head-text">
								Inventory - Scope of Work Masterfile
							</h3>
						</div>
					</div>
					<div class="m-portlet__head-tools" style="position: relative"> 
                        <button type="button" id="notification-approval" class="btn btn-default m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill btnApproving_authority btnApprove d-none" title="Limit for Approval">
                            <i class="la flaticon-bell"></i>
                        </button>

                        <button type="button" id="approval-logs" class="btn btn-default m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill btnApproving_authority btnLogs" title="Approval Trail Logs">
                            <i class="fa flaticon-list-2"></i>
                        </button>
					</div>
				</div>
                <div class="m-portlet__body">
        		    <ul class="nav nav-tabs  m-tabs-line" role="tablist">
                        <li class="nav-item m-tabs__item">
                            <a class="nav-link m-tabs__link active" data-toggle="tab" href="#m_tabs_1_1" role="tab" onclick="tabScope('tags', 1)">Project Tags</a>
                        </li>
                        <li class="nav-item m-tabs__item">
                            <a class="nav-link m-tabs__link" data-toggle="tab" href="#m_tabs_1_2" role="tab" onclick="tabScope('parent', 2)">Scope of Work</a>
                        </li>
                        <li class="nav-item m-tabs__item">
                            <a class="nav-link m-tabs__link" data-toggle="tab" href="#m_tabs_1_3" role="tab" onclick="tabScope('child', 3)">Sub Scope of Work</a>
                        </li>
                    </ul>                        
                    <div class="tab-content">
                        <div class="tab-pane active" id="m_tabs_1_1" role="tabpanel">
                            <div class="m_datatable m-datatable m-datatable--default m-datatable--loaded m-datatable--scroll">
                                <table class="table table-striped table-bordered" id="table-tags" width="100%">
                                    <thead>
                                        <th>Code</th>
                                        <th>Description</th>
                                        <th>Scope of Works</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane" id="m_tabs_1_2" role="tabpanel">
                            <div class="m_datatable m-datatable m-datatable--default m-datatable--loaded m-datatable--scroll">
                                <table class="table table-striped table-bordered" id="table-scope" width="100%">
                                    <thead>
                                        <th></th>
                                        <th>Code</th>
                                        <th>Description</th>
                                        <th>Sub Scope Count <i class="fa fa-question-circle" title="Number of Sub Scope tagged to the parent scope"></i></th>
                                        <th>Project Tag</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div> 
                        </div>
                        <div class="tab-pane" id="m_tabs_1_3" role="tabpanel">
                            <div class="m_datatable m-datatable m-datatable--default m-datatable--loaded m-datatable--scroll">
                                <table class="table table-striped table-bordered" id="table-sub_scope" width="100%">
                                    <thead>
                                        <tr>
                                            <th>Code</th>
                                            <th>Description</th>
                                            <th>Item Limit</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>      
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-scope_of_work-new" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-m" role="document">
		<div class="modal-content">
			<form action="<?php echo base_url('scope/add_scope'); ?>" method="POST" id="form-scope-new">
				<div class="modal-header">
                    <h5 class="modal-title">New Scope of Work</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				</div>
				<div class="modal-body">
					<div class="form-group">
						<label class="form-control-label required">Code</label>
						<input type="text" name="code" class="form-control" data-validation="required" >
					</div>
					<div class="form-group">
						<label class="form-control-label required">Description</label>
                        <textarea name="description" rows="5" class="form-control" data-validation="required"></textarea>
					</div>
                    <div class="form-group">
                        <label class="form-control-label">Projects</label>
                        <select name="project" class="form-control" id="project-tags"></select>
                    </div>
				</div>
				<div class="modal-footer">
					<button type="submit" class="btn btn-primary btn-submit btnSave">Save</button>
					<button class="btn btn-danger" data-dismiss="modal">Cancel</button>
				</div>
			</form>
		</div>
	</div>
</div>

<div class="modal fade" id="modal-scope_of_work-edit" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-m" role="document">
		<div class="modal-content">
			<form action="<?php echo base_url('scope/edit_scope'); ?>" method="POST" id="form-scope-edit">
                <input type="hidden" id="id" name="id">
				<div class="modal-header"><h5 class="modal-title">Edit Scope of Work</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				</div>
				<div class="modal-body">
					<div class="form-group">
						<label class="form-control-label required">Code</label>
						<input type="text" id="edit-code" name="code" class="form-control" data-validation="required">
					</div>
					<div class="form-group">
						<label class="form-control-label required">Description</label>
                        <textarea name="description"  id="edit-description" rows="5" class="form-control" data-validation="required"></textarea>
					</div>

                    <div class="form-group">
                        <label class="form-control-label">Projects</label>
                        <select name="project" class="form-control" id="edit-project-tags"></select>
                    </div>

                    <div class="form-group">
						<label class="form-control-label">Status</label>
						<div class="m-radio-inline">
							<label class="m-radio">
								<input type="radio" name="status" id="active" value="1">
									Active
								<span></span>
							</label>
							<label class="m-radio">
								<input type="radio" name="status" id="disable" value="0">
									Disable
								<span></span>
							</label>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="submit" class="btn btn-primary btn-submit btnSave">Save</button>
					<button class="btn btn-danger" data-dismiss="modal">Cancel</button>
				</div>
			</form>
		</div>
	</div>
</div>

<div class="modal fade" id="modal-sub-scope_of_work-new" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<form action="<?php echo base_url('scope/add_sub_scope'); ?>" method="POST" id="form-scope-new-sub">
				<div class="modal-header"><h5 class="modal-title">New Sub Scope of Work</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				</div>
				<div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-control-label required">Code</label>
                                <input type="text" name="code" class="form-control" data-validation="required" >
                            </div>
                        </div>
                    </div>
					<div class="form-group">
						<label class="form-control-label required">Description</label>
                        <textarea name="description" rows="5" class="form-control" data-validation="required"></textarea>
					</div>
                    <div class="form-group mt-4">
                        <label class="form-control-label required">Scope of Work</label>
                        <select name="scope" id="scope" class="form-control" data-validation="required"></select>
                    </div>

                    <div class="form-group mt-5">
                        <div class="row justify-content-end align-items-center">
                            <div class="col-md-8">
                                <label class="form-control-label m-0"><strong style="color: red">Note:</strong> Mass uploading items will remove all previously added items in this sub scope of work.</label>
                            </div>
                            <div class="col-md-4 text-right">
                                <button type="button" class="btn btn-info btn-sm btnNew" onclick="downloadTemplate()" title="Download Template">
                                    <i class="fa fa-download"></i>
                                </button>
                                <span class="m-portlet__nav-link btn btn-success m-btn m-btn--pill m-btn--air fileinput-button btnUpload">
                                    <i class="fa fa-plus"></i> <span>Mass Upload Items</span> 
                                    <input id="import_csv" type="file" accept=".csv">
                                </span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div id="progress" class="progress" style="display: none; margin: 2% 0%;">
                                    <div class="progress-bar progress-bar-success"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="myRepeatingFields" class="fvrduplicate">
                        <div class="row entry align-items-start">
                            <div class="col-xs-12 col-md-8">
                                <div class="form-group">
                                    <label class="form-control-label required">Item</label>
                                    <select id="item-1" name="item_field[]" class="form-control" data-validation="required"></select>
                                </div>
                            </div>
                            <div class="col-xs-12 col-md-3">
                                <div class="form-group">
                                    <label class="form-control-label required">Limit</label>
                                    <input class="form-control" name="limit_field[]" type="number" step="any" style="height: 35px;" data-validation="required">
                                </div>
                            </div>
                            <div class="col-xs-12 col-md-1">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <button type="button" class="btn btn-success btn-sm btnNew btn-add" style="padding: 5px 10px 2px;">
                                        <i class="fa fa-plus" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
				</div>
				<div class="modal-footer">
					<button type="submit" class="btn btn-primary btn-submit btnNew">Save</button>
					<button class="btn btn-danger" data-dismiss="modal">Cancel</button>
				</div>
			</form>
		</div>
	</div>
</div>

<div class="modal fade" id="modal-sub-scope_of_work-edit" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<form action="<?php echo base_url('scope/edit_sub_scope'); ?>" method="POST" id="form-scope-edit-sub">
                <input type="hidden" id="id" name="id" :value="row.id">
				<div class="modal-header"><h5 class="modal-title">Edit Sub Scope of Work</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				</div>
				<div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-control-label required">Code</label>
                                <input type="text" name="code" class="form-control" data-validation="required" :value="row.code">
                            </div>
                        </div>
                    </div>
					<div class="form-group">
						<label class="form-control-label required">Description</label>
                        <textarea name="description" rows="5" class="form-control" data-validation="required" :value="row.description"></textarea>
					</div>
                    <div class="form-group mt-5">
                        <label class="form-control-label required">Scope of Work</label>
                        <select name="scope" id="scope-edit" class="form-control" data-validation="required"></select>
                    </div>

                    <div id="myRepeatingFieldsEdit" class="fvrduplicateEdit">
                        <template v-if="!isEmpty(row.item_limit_meta)">
                            <template v-for="(item, index) in row.item_limit_meta">
                                <div class="row entry align-items-center">
                                    <div class="col-xs-12 col-md-8">
                                        <div class="form-group">
                                            <label class="form-control-label required">Item</label>
                                            <select :id="'item-edit-' + (index + 1)" class="form-control" data-validation="required" disabled></select>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-md-3">
                                        <div class="form-group">
                                            <label class="form-control-label required">Limit</label>
                                            <input class="form-control" name="limit_field[]" type="number" style="height: 35px;" data-validation="required" step="any" :value="item.limit" @blur="checkLimit($event, item, index)">
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-md-1">
                                        <template v-if="((limit_count - 1) == index)">
                                            <div class="form-group">
                                                <label>&nbsp;</label>
                                                <button type="button" class="btn btn-success btn-sm btnNew btn-add-edit isAdded" style="padding: 5px 10px 2px;">
                                                    <i class="fa fa-plus" aria-hidden="true"></i>
                                                </button>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </template>
                        <template v-else>
                            <div class="row entry align-items-center">
                                <div class="col-xs-12 col-md-8">
                                    <div class="form-group">
                                        <label>Item</label>
                                        <select id="item-edit-1" class="form-control" data-validation="required"></select>
                                    </div>
                                </div>
                                <div class="col-xs-12 col-md-3">
                                    <div class="form-group">
                                        <label>Limit</label>
                                        <input class="form-control" name="limit_field[]" type="number" style="height: 35px;" data-validation="required">
                                    </div>
                                </div>
                                <div class="col-xs-12 col-md-1">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <button type="button" class="btn btn-success btn-sm btnNew btn-add-edit" style="padding: 5px 10px 2px;">
                                            <i class="fa fa-plus" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="form-group">
						<label class="form-control-label">Status</label>
						<div class="m-radio-inline">
							<label class="m-radio">
								<input type="radio" name="status" id="active" value="1" :checked="row.status == 1 ? 'checked' : false">
									Active
								<span></span>
							</label>
							<label class="m-radio">
								<input type="radio" name="status" id="disable" value="0" :checked="row.status == 0 ? 'checked' : false">
									Disable
								<span></span>
							</label>
						</div>
					</div>
				</div>
				<div class="modal-footer">
                    <?php if (in_array('approving_authority', $actions)): ?>
                        <button type="submit" class="btn btn-primary btn-submit btnApproving_authority">Save and Approve</button>
                    <?php else: ?>
                        <button type="submit" class="btn btn-primary btn-submit btnEdit">Save</button>
                    <?php endif; ?>
					<button class="btn btn-danger" data-dismiss="modal">Cancel</button>
				</div>
			</form>
		</div>
	</div>
</div>

<div class="modal fade" id="modal-sub-scope-of-work-approve" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" id="modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">For Approval</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="m_datatable m-datatable m-datatable--default m-datatable--loaded m-datatable--scroll">
                    <table class="table table-striped table-bordered" id="table-sub_temp" width="100%">
                        <colgroup>
                            <col width="30%" />
                            <col width="10%" />
                            <col width="10%" />
                            <col width="10%" />
                            <col width="10%" />
                            <col width="18%" />
                            <col width="5%" />
                        </colgroup>
                        <thead>
                            <th></th>
                            <th></th>
                            <th>Item</th>
                            <th>Limit</th>
                            <th>Original Limit</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Created By</th>
                            <th>Action</th>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-logs" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" id="modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Trail Logs</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="m_datatable m-datatable m-datatable--default m-datatable--loaded m-datatable--scroll">
                    <table class="table table-striped table-bordered" id="table-logs" width="100%">
                        <colgroup>
                            <col width="20%" />
                            <col width="45%" />
                            <col width="10%" />
                            <col width="10%" />
                            <col width="15%" />
                        </colgroup>
                        <thead>
                            <th>User</th>
                            <th>Description</th>
                            <th>Action</th>
                            <th>Type</th>
                            <th>Date</th>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-scope_of_work-tag" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-m" role="document">
        <div class="modal-content">
            <form action="<?php echo base_url('scope/add_tag'); ?>" method="POST" id="form-scope-tag-new">
                <div class="modal-header">
                    <h5 class="modal-title">New Project Tag</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
						<label class="form-control-label required">Code</label>
						<input type="text" name="code" class="form-control" data-validation="required" >
					</div>
                    <div class="form-group">
						<label class="form-control-label required">Description</label>
                        <textarea name="description" rows="5" class="form-control" data-validation="required"></textarea>
					</div>
                </div>
                <div class="modal-footer">
					<button type="submit" class="btn btn-primary btn-submit btnSave">Save</button>
					<button class="btn btn-danger" data-dismiss="modal">Cancel</button>
				</div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-scope_of_work-tag-edit" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-m" role="document">
		<div class="modal-content">
			<form action="<?php echo base_url('scope/edit_tag'); ?>" method="POST" id="form-scope-tag-edit">
                <input type="hidden" id="id" name="id">
				<div class="modal-header"><h5 class="modal-title">Edit Project Tag</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				</div>
				<div class="modal-body">
					<div class="form-group">
						<label class="form-control-label required">Code</label>
						<input type="text" id="edit-code" name="code" class="form-control" data-validation="required">
					</div>
					<div class="form-group">
						<label class="form-control-label required">Description</label>
                        <textarea name="description"  id="edit-description" rows="5" class="form-control" data-validation="required"></textarea>
					</div>

                    <div class="form-group">
						<label class="form-control-label">Status</label>
						<div class="m-radio-inline">
							<label class="m-radio">
								<input type="radio" name="status" id="active" value="1">
									Active
								<span></span>
							</label>
							<label class="m-radio">
								<input type="radio" name="status" id="disable" value="0">
									Disable
								<span></span>
							</label>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="submit" class="btn btn-primary btn-submit btnSave">Save</button>
					<button class="btn btn-danger" data-dismiss="modal">Cancel</button>
				</div>
			</form>
		</div>
	</div>
</div>

<div class="modal fade" id="modal-uploaded_items" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Sub Scope of Work Items</h5>
            </div>
            <div class="modal-body">
                <div class="m_datatable m-datatable m-datatable--default m-datatable--loaded m-datatable--scroll">
                    <table id="table-uploaded_items" class="table table-striped table-bordered" width="100%">
                        <thead>
                            <th>Item</th>
                            <th>Description</th>
                            <th>Limit</th>
                            <th>Remarks</th>
                        </thead>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
				<button type="button" id="saveUploaded" class="btn btn-primary btn-submit btnSave">Add</button>
                <button class="btn btn-danger" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="scopeModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="scopeModalTitle">Scope of Work</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div id="scopeModalContent"></div>
            </div>
        </div>
    </div>
</div>

<script>
    var _currentActions = <?php echo json_encode($actions); ?>;
    var _csrf_token = "<?php echo $this->security->get_csrf_token_name(); ?>";
    var _csrf_hash = "<?php echo $this->security->get_csrf_hash(); ?>";
    var selectedItems = [];
    var selectedItemsEdit = [];

    var table = $("#table-scope").DataTable({
        dom: '<"toolbar">frtlip',
        deferLoading: 0,
        serverSide: true,
        processing: true,
        destroy: true,
        retrieve: true,
        order: [[1, "desc"]],
        ajax: {
            url: "<?php echo base_url("scope/get_scope_list"); ?>",
            type: "post",
            dataType: "json",
            data: {  _csrf_token : _csrf_hash }
        },
        columns: [
            { data: null, orderable: false, className: "dt-column-center dt-control", width: "4%", defaultContent: '', visible: false,
                render: function(data, type, row, meta){
                    var hasSub = row.subs.length > 0 ? 'class="fa fa-caret-right closed-icon text-success" style="font-size: 23px !important"' : 'class="fa fa-square closed-icon text-danger" style="font-size: 12px !important"';
                    return `<i ${hasSub} title="${row.subs.length > 0 ? 'Show Current Sub Scope of Work' : 'No Current Sub Scope of Work'}"></i>`;
                }
            },
            { data: "code", width: '20%' },
            { data: "description"},
            { data: null, orderable: false,
                render: function(data, type, row, meta){
                    return row.subs.length;
                }
            },
            { data: null, orderable: false, 
                render: function(data, type, row, meta){
                    let html = ``;

                    html += '<div class="m-demo__preview m-demo__preview--badge">';
                        if (row.tags.length > 0) {
                            $.each (row.tags, function (key, value) {
                                html += `<span class="m-badge m-badge--metal m-badge--wide text-white mr-1">${value.text}</span>`;
                            });
                        } else {
                            html += `<span class="m-badge m-badge--warning m-badge--wide text-white">No Tag(s) Assigned</span>`;
                        }
                    html += '</div>';

                    return html;
                }
            },
            { data: 'status',
                render: function(data){
                    var html = ``;
                    html = data == 1 ? '<span class="m-badge m-badge--success m-badge--wide">Active</span>' : '<span class="m-badge m-badge--grey m-danger--wide">Disabled</span>';

                    return html;
                }
            },
            { data: null },
        ],
        columnDefs: [
            {
                data: null,
                defaultContent: "",
                targets: -1,
                orderable: false,
                render: function ( data, type, row, meta ) { return itemDatatableActions(row.id); },
            }
        ],
        rowCallback: function(row, data, index){
            var td = $(row).find('.dt-control');

            var isClickable = data.subs.length > 0 ? 'clickable' : '';
            td.addClass(isClickable);
        },
        initComplete: function(settings, json){
            if(typeof roleActionUpdate == "function"){ roleActionUpdate(); }
        }
    });

    $("#table-scope_wrapper div.toolbar").html('<button type="button" id="inventory_item-new" class="m-portlet__nav-link btn m-btn--square btn-success btnNew" data-toggle="modal" data-target="#modal-scope_of_work-new"><i class="fa fa-plus"></i> New </button>');
    $('#table-scope_wrapper div.toolbar').addClass("mb-3");

    function itemDatatableActions($id){
        if($id){
            var _actionButton ="";
            if(typeof _currentActions !== "undefined" && jQuery.inArray("edit", _currentActions) !== -1){
                _actionButton += " <button type='button' class='btn btn-default m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill btnEdit btnEditItem' data-id='"+$id+"'><i class='la la-edit'></i></button>";				
            }

            if(typeof _currentActions !== "undefined" && jQuery.inArray("archive", _currentActions) !== -1){
                _actionButton += " <button type='button' class='btn btn-default m-btn m-btn--hover-danger m-btn--icon m-btn--icon-only m-btn--pill btnArchive btnArchiveItem' data-id='"+$id+"' data-type='2'><i class='la la-trash'></i></button>";
            }

            return _actionButton;
        }else{ return false; }
    }

    $("#modal-scope_of_work-new").on("show.bs.modal", function (e) {
        $("#form-scope-new").trigger("reset");

        select2Tag("#project-tags", true);
    })

    $.validate({
        form : '#form-scope-new',
        lang: 'en',
        onSuccess : function(form) {
            $.ajax({
                url: form[0].action,
                type: "POST",
                data: $("#form-scope-new").serialize(),
                beforeSend: function(){
                    $("#form-scope-new .btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
                },
                success: function(data){
                    if(data.state){
                        toastr.success(data.msg, "Notice", 5000);
                        $("#modal-scope_of_work-new").modal("hide");
                        table.ajax.reload();

                        $("#form-scope-new").trigger("reset");
                    }else{
                        toastr.error(data.msg, "Notice", 5000);
                    }
                    $("#form-scope-new .btn-submit").removeClass("m-btn--custom m-loader m-loader--light m-loader--right");
                }
            });
            return false;
        },
    });

    jQuery(document).on("click", ".btnEditItem", function(){
        var _dataId = $(this).data("id");

        $.ajax({
            url: "<?php echo site_url("scope/get_scope"); ?>" + '/' + _dataId,
            type: "get",
            dataType: "json",
            success: function(json){
                if(json.response){
                    $("#modal-scope_of_work-edit").modal("show");
                    
                    $("#form-scope-edit input[name=id]").val(json.data.id);
                    $("#form-scope-edit input[name=code]").val(json.data.code);
                    $("#form-scope-edit textarea[name=description]").val(json.data.description);

                    if(json.data.status == 1){
                        $("#form-scope-edit #active").prop("checked", true);
                    }else{
                        $("#form-scope-edit #disable").prop("checked", true);
                    }

                    $("#form-scope-edit #edit-project-tags").empty();

                    select2Tag("#edit-project-tags", false, json.data.tags);
                }else{
                    toastr.error(json.msg, "Error ", 5000);
                }
            }
            
        });	
    });

    $.validate({
        form : '#form-scope-edit',
        lang: 'en',
        onSuccess : function(form) {
            $.ajax({
                url: form[0].action,
                type: "POST",
                data: $("#form-scope-edit").serialize(),
                beforeSend: function(){
                    $(".btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
                },
                success: function(data){
                    if(data.state){
                        toastr.success(data.msg, "Notice", 5000);
                        $("#form-scope-edit .btn-submit").removeClass("m-btn--custom m-loader m-loader--light m-loader--right");
                        $("#modal-scope_of_work-edit").modal("hide");
                    }else{
                        toastr.error(data.msg, "Notice", 5000);
                    }
                    
                    table.ajax.reload();

                }
            });
            return false;
        },
    });

    table.on('click', 'tbody td.dt-control.clickable', function () {
        var tr = $(this).closest('tr');
        var row = table.row( tr );
        var td = tr.find('td.dt-control');

        var data = row.data();

        if ( row.child.isShown() ) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');

            td.find('i').removeClass('opened-icon').addClass('closed-icon');
        } else {
            // Open this row
            row.child( format(data) ).show();
            tr.addClass('shown');
            tr.next().addClass('shown-tr');

            td.find('i').removeClass('closed-icon').addClass('opened-icon');
        }
    });

    function format ( d ) {
        var html = ``;

        html += '<table id="subs" class="table table-striped table-bordered dataTable no-footer" width="100%">';
            html += '<thead>';
                html += '<tr style="background: #fff !important">';
                    html += '<th width="10%">Code</th>';
                    html += '<th width="50%">Description</th>';
                    html += '<th width="40%">Item Limits</th>';
                html += '</tr>';
            html += '</thead>';
            html += '<tbody>';
                $.each(d.subs, function(index, item){
                    html += `<tr class="${index % 2 != 0 ? 'odd' : 'even'}">`;
                        html += '<td>'+item.code+'</td>';
                        html += '<td>'+item.description+'</td>';
                        html += '<td>';
                            html += '<ul style="padding: 0 0 0 16px !important">';
                            $.each(item.item_limit_meta, function(i, v){
                                html += '<li class="m-0">'+v.text+': <strong>'+v.limit+'</strong></li>';
                            })
                            html += '</ul>';
                        html += '</td>';
                    html += '</tr>';
                });
            html += '</tbody>';
        html += '</table>';

        return html;
    }

    function select2Tag(element, select2Destroy = false, formData = {}) {
        const currentTarget = $(element);
        const select2Init = currentTarget.data('select2');

        if(typeof currentTarget !== "undefined" && currentTarget.length == 1){
            if(typeof select2Init !== "undefined"){ currentTarget.select2('destroy'); }
            if(select2Destroy){ currentTarget.empty(); currentTarget.off('select2:select'); }

            if (typeof formData != 'undefined' && formData.length > 0) {
                $.each(formData, function(i, v){
                    var option = new Option(v.text, v.id, true, true);
                    currentTarget.append(option);
                });
            }

            currentTarget.select2({
                placeholder: 'Select a Tag',
                width: '100%',
                dropdownParent: $(element).closest('.modal'),
                ajax: {
                    url: '<?php echo base_url('scope/get_all_tag'); ?>',
                    delay: 250,
                    processResults: function (data) {
                        return { results: data };
                    }
                }
            }).on("select2:select", function(e){
                var self = $(e.target);
                self.validate();
            });

            if (select2Destroy) { currentTarget.val([]).trigger("change"); }
        }
    }

    // sub scope
    var sub_table = $("#table-sub_scope").DataTable({
        dom: '<"toolbar">frtlip',
        serverSide: true,
        processing: true,
        deferLoading: 0,
        destroy: true,
        retrieve: true,
        ajax: {
            url: "<?php echo base_url("scope/get_sub_scope_list"); ?>",
            type: "post",
            dataType: "json",
            data: {  _csrf_token : _csrf_hash }
        },
        columns: [
            { data: "code", width: '20%' },
            { data: "description" },
            { data: "item_limit_meta", width: '30%',
                render: function(data){
                    let html = ``;

                    html += `<div class="limits">`;
                        html += `<ul class="m-0" style="padding-left: 20px">`;
                            $.each(data, function(index, value){
                                html += `<li>${value.text}: <strong>${value.limit}</strong></li>`;
                            });
                        html += `</ul>`;
                    html += `</div>`;

                    if(jQuery.isEmptyObject(data)){
                        html = 'No Selected Items';
                    }

                    return html;
                }
            },
            { data: 'status',
                render: function(data){
                    var html = ``;
                    html = data == 1 ? '<span class="m-badge m-badge--success m-badge--wide">Active</span>' : '<span class="m-badge m-badge--grey m-danger--wide">Disabled</span>';

                    return html;
                }
            },
            { data: null },
        ],
        columnDefs: [
            {
                data: null,
                defaultContent: "",
                targets: -1,
                orderable: false,
                render: function ( data, type, row, meta ) { return subItemDatatableActions(row.id, row.temp); },
            }
        ],
        order: [[ 0, "desc" ]],
        initComplete: function(settings, json){
            if(typeof roleActionUpdate == "function"){ roleActionUpdate(); }
        }
    });

    $("#table-sub_scope_wrapper div.toolbar").html('<button type="button" id="inventory_item-new" class="m-portlet__nav-link btn m-btn--square btn-success btnNew" data-toggle="modal" onclick="addScope()"><i class="fa fa-plus"></i> New </button>');
    $('#table-sub_scope_wrapper div.toolbar').addClass("mb-3");

    function subItemDatatableActions($id, tempCount = 0){
        if($id){
            var _actionButton ="";
            _actionButton += " <button type='button' class='btn btn-default m-btn m-btn--hover-warning m-btn--icon m-btn--icon-only m-btn--pill btnEdit btnEditItemSub mr-1' data-id='"+$id+"'><i class='la la-edit'></i></button>";

            if (typeof _currentActions !== "undefined" && jQuery.inArray("archive", _currentActions) !== -1){
                _actionButton += " <button type='button' class='btn btn-default m-btn m-btn--hover-danger m-btn--icon m-btn--icon-only m-btn--pill btnArchive btnArchiveSubItem' data-id='"+$id+"' data-type='1'><i class='la la-trash'></i></button>";
            }
            
            return _actionButton;
        }else{ return false; }
    }

    function addScope(){
        $('#modal-sub-scope_of_work-new').modal();

        $("#form-scope-new-sub").trigger("reset");
        select2Scope('#scope', true);
        select2Items('#item-1', true);

        vmDataUpload.uploaded_items = {};
        vmDataUpload.count = 0;

        $('.fvrduplicate .entry:first').find('.btnNew')
        .addClass('btn-add').removeClass('btn-remove')
        .addClass('btn-success').removeClass('btn-danger')
        .html('<i class="fa fa-plus" aria-hidden="true"></i>');
    }

    function select2Scope(targetElement , select2Destroy = false, formData = {}){
        const currentTarget = $(targetElement);
        const select2Init = currentTarget.data('select2');

        if(typeof currentTarget !== "undefined" && currentTarget.length == 1){
            if(typeof select2Init !== "undefined"){ currentTarget.select2('destroy'); }
            if(select2Destroy){ currentTarget.empty(); }

            if(typeof formData.parent_id != 'undefined' && formData.parent_id){
                const select2Option = new Option(formData.text, formData.parent_id, false, true);
                currentTarget.html(select2Option);
            }

            currentTarget.select2({
                placeholder: { id: '-1', text: 'Select an option' },
                width: '100%',
                ajax: {
                    url: '<?php echo base_url('scope/get_all_scope'); ?>',
                    delay: 250,
                    processResults: function (data) {
                        return { results: data };
                    }
                }
            }).on("select2:select", function(e){
                var self = $(e.target);
                self.validate();
            });
        }
    }

    $.validate({
        form : '#form-scope-new-sub',
        lang: 'en',
        onSuccess: function(form){
            $.ajax({
                url: form[0].action,
                type: "POST",
                data: $("#form-scope-new-sub").serialize(),
                beforeSend: function(){
                    $("#modal-sub-scope_of_work-new .btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
                },
                success: function(data){
                    if(data.state){
                        toastr.success(data.msg, "Notice", 5000);

                        $("#form-scope-new-sub").trigger("reset");

                    }else{
                        toastr.error(data.msg, "Notice", 5000);
                    }
                    $("#modal-sub-scope_of_work-new .btn-submit").removeClass("m-btn--custom m-loader m-loader--light m-loader--right");
                    $("#modal-sub-scope_of_work-new").modal("hide");
                    sub_table.ajax.reload();

                }
            });

            return false;
        }
    });

    jQuery(document).on("click", ".btnEditItemSub", function(){
        var _dataId = $(this).data("id");

        if(typeof $('.cloned-item') != 'undefined' && $(".cloned-item").length > 0){
            $(".cloned-item").remove();
        }

        $.ajax({
            url: "<?php echo site_url("scope/get_sub_scope"); ?>" + '/' + _dataId,
            type: "get",
            dataType: "json",
            success: function(json){
                if(json.response){
                    $("#modal-sub-scope_of_work-edit").modal("show");
                    
                    vmData.row = Object.assign({}, json.data);
                    vmData.limit_count = json.data.item_limit_meta.length;
                    select2Scope('#scope-edit', true, json.data);
                    selectedItemsEdit = [];

                    $(".fvrduplicateEdit .entry:last").find('.btn-add-edit').css("display", "block");

                    if(vmData.limit_count > 0){
                        $.each(json.data.item_limit_meta, function(index, value){
                            selectedItemsEdit.push(value.item);
                            setTimeout( function(){
                                select2ItemsEdit('#item-edit-' + (index + 1), true, value, selectedItemsEdit);
                            }, 500);
                        });
                    }else{
                        setTimeout( function(){
                            select2ItemsEdit('#item-edit-1', true);
                        }, 500);
                    }
                    
                    $.validate({
                        form : '#form-scope-edit-sub',
                        lang: 'en',
                        onSuccess : function(form) {
                            let has_deducted = false;
                            editSub(form, selectedItemsEdit, vmData.reasons, json);
                            return false;
                        },
                    });
                }else{
                    toastr.error(json.msg, "Error ", 5000);
                }
            }
            
        });	
    });

    function editSub(form, select2ItemsEdit, reason = [], json){
        var _data = $("#form-scope-edit-sub").serialize();

        $.each(selectedItemsEdit, function(index, value){
            _data += "&item_field%5B%5D=" + value;
        });

        if (reason && reason.length > 0) {
            _data += "&reason=" + JSON.stringify(reason);
        }

        $.ajax({
            url: form[0].action,
            type: "POST",
            data: _data,
            beforeSend: function(){
                $(".btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
            },
            success: function(data){
                $(".btn-submit").removeClass("m-btn--custom m-loader m-loader--light m-loader--right");

                if(data.state){
                    toastr.success(data.msg, "Notice", 5000);

                    $("#modal-sub-scope_of_work-edit").modal("hide");
                    sub_table.ajax.reload();
                    vmData.row = Object.assign({});

                }else{
                    toastr.error(data.msg, "Notice", 5000);

                    if (typeof data.data !== 'undefined' && data.data) {
                        
                        Swal.fire({
                            title: "<h5>Found some item(s) with pending approval. Still want to continue?</h5>",
                            html: data.message,
                            icon: "question",
                            showCancelButton: true,
                            confirmButtonText: "Continue",
                            confirmButtonColor: "#3085d6",
                            cancelButtonColor: "#d33",
                            allowOutsideClick: false
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $.ajax({
                                    url: '<?=base_url('scope/save_for_approval') ?>',
                                    type: 'POST',
                                    datatype: 'JSON',
                                    data: {
                                        _csrf_token : _csrf_hash,
                                        data: data.data,
                                        id: json.data.id
                                    },
                                    beforeSend: function(){
                                        $(".btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
                                    },
                                    success: function(response){
                                        $(".btn-submit").removeClass("m-btn--custom m-loader m-loader--light m-loader--right");

                                        if (response.state) {
                                            toastr.success(response.msg, "Notice", 5000);

                                            $("#modal-sub-scope_of_work-edit").modal("hide");
                                            sub_table.ajax.reload();
                                            vmData.row = Object.assign({});
                                        } else {
                                            toastr.error(response.msg, "Notice", 5000);
                                        }
                                    }
                                });
                            } else {
                                Swal.fire({
                                    'title': 'Cancelled',
                                    'text': 'Updated item limit will not be saved for approval.',
                                    'icon': 'error'
                                })
                            }
                        });
                    }
                }
                
            }
        });
    }

    $('#number-only').keypress( function(e){
        var charCode = (e.which) ? e.which : e.keyCode    
    
        if (String.fromCharCode(charCode).match(/[^0-9]/g)){
            return false;     
        }
    });
    
    $('#number-only-edit').keypress( function(e){
        var charCode = (e.which) ? e.which : e.keyCode    
    
        if (String.fromCharCode(charCode).match(/[^0-9]/g)){
            return false;     
        }
    });

    function select2Items(targetElement, select2Destroy = false, formData = {}, uploadedItems = {}){
        const currentTarget = $(targetElement);
        const select2Init = currentTarget.data('select2');

        if(typeof currentTarget !== "undefined" && currentTarget.length == 1){
            if(typeof select2Init !== "undefined"){ currentTarget.select2('destroy'); }
            if(select2Destroy){ currentTarget.empty();  currentTarget.off('select2:select'); }

            if(typeof uploadedItems.id != 'undefined' && uploadedItems.id){
                const option = new Option(uploadedItems.stock_code + ' | ' + uploadedItems.description, uploadedItems.id, true, true);
                currentTarget.html(option);
            }

            currentTarget.select2({
                placeholder: { id: '-1', text: 'Select an option' },
                width: '100%',
                ajax: {
                    url: '<?php echo base_url('scope/get_all_item'); ?>',
                    data: function(params){
                        var query = {
                            items: formData,
                            q: params.term
                        }

                        return query;
                    },
                    delay: 250,
                    processResults: function (data) {
                        return { results: data };
                    }
                },
                dropdownParent: $("#myRepeatingFields")
            }).on("select2:select", function(e){
                var self = $(e.target);
                self.validate();

                selectedItems.push(e.params.data.id);
            });

            if(select2Destroy == false){ currentTarget.val("").trigger("change"); }
        }
    }
    
    function select2ItemsEdit(targetElement, select2Destroy = false, formData = {}, selected = {}){
        const currentTarget = $(targetElement);
        const select2Init = currentTarget.data('select2');

        if(typeof currentTarget !== "undefined" && currentTarget.length == 1){
            if(typeof select2Init !== "undefined"){ currentTarget.select2('destroy'); }
            if(select2Destroy){ currentTarget.empty();  currentTarget.off('select2:select'); }

            if(typeof formData.item != 'undefined' && formData.item){
                const option = new Option(formData.text, formData.item, true, true);
                currentTarget.html(option);
            }

            currentTarget.select2({
                placeholder: { id: '-1', text: 'Select an option' },
                width: '100%',
                ajax: {
                    url: '<?php echo base_url('scope/get_all_item'); ?>',
                    data: function(params){
                        var query = {
                            items: selected,
                            q: params.term
                        }

                        return query;
                    },
                    delay: 250,
                    processResults: function (data) {
                        return { results: data };
                    }
                },
                dropdownParent: $("#myRepeatingFieldsEdit")
            }).on("select2:select", function(e){
                var self = $(e.target);
                self.validate();

                selectedItemsEdit.push(e.params.data.id);
            });

            if(select2Destroy == false){ currentTarget.val("").trigger("change"); }
        }
    }

    var count = 1;
    $(document).on('click', '.btn-add', function(e) {
        e.preventDefault();

        var controlForm = $('.fvrduplicate:first'),
            currentEntry = $(this).closest('.entry'),
            newEntry = $(currentEntry.clone()).appendTo(controlForm);
        
        if(newEntry.find('.select2.select2-container').length > 0){
            newEntry.find('.select2.select2-container').remove();
        }

        var maxId = 0;
        controlForm.find('.entry select[id^="item-"]').each(function() {
            var num = parseInt(this.id.replace('item-', ''), 10);
            if(num > maxId) maxId = num;
        });
        var nextId = maxId + 1;

        newEntry.find('input').val('');
        newEntry.find('select').attr('id', 'item-' + nextId);
        select2Items('#item-' + nextId, true, selectedItems);

        controlForm.find('.entry:not(:last) .btn-add')
            .removeClass('btn-add').addClass('btn-remove')
            .removeClass('btn-success').addClass('btn-danger')
            .html('<i class="fa fa-minus" aria-hidden="true"></i>');
    }).on('click', '.btn-remove', function(e) {
        e.preventDefault();

        var toRemove = $(this).closest('.entry').find('select').val();
        var index = getIndex(selectedItems, toRemove);
        selectedItems.splice(index, 1);

        $(this).closest('.entry').remove();
        return false;
    });

    var vmData = new Vue({
        el: "#modal-sub-scope_of_work-edit",
        data: { row: {}, limit_count: 0, deducted_items: [], reasons: [] },
        methods: {
            isEmpty(arr){
                return jQuery.isEmptyObject(arr) ? true : false;
            }, checkLimit(e, arr, arrIndex){
                var instance = this;
                var val = e.target.value;

                if (parseFloat(val) < parseFloat(arr.limit)) {
                    var total_remaining = parseFloat(arr.limit) - parseFloat(arr.issued_qty);

                    if (parseFloat(val) > parseFloat(total_remaining) && parseFloat(arr.issued_qty) > 0) {

                        swal.fire({
                            title: 'Cannot exceed the total remaining quantity.',
                            text: 'Remaining Quantity: ' + total_remaining,
                            icon: 'warning',
                            showConfirmButton: true,
                        });

                        $(e.target).val(arr.limit);
                    } else {

                        swal.fire({
                            title: `Reason for adjustment?`,
                            html: `You are about to adjust the budget for '<strong>${arr.text.toUpperCase()}</strong>'. Please specify the reason for the adjustment.`,
                            input: 'textarea',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'Save',
                            showLoaderOnConfirm: true,
                            allowOutsideClick: false,
                            focusConfirm: false, 
                            target: '#modal-sub-scope_of_work-edit .modal-content',
                            didOpen: () => {
                                const ta = Swal.getInput();
                                if (ta) ta.focus();
                            }  
                        }).then((result) => {
                            if (result.isConfirmed) {
                                if (result.value) {
                                    reason = result.value;
                                    arr.reason = reason;

                                    if (!instance.hasDuplicate(instance.reasons, arr.item)){
                                        instance.reasons.push(arr);
                                    } else {
                                        var index = instance.getIndex(instance.reasons, arr.item);
                                        instance.reasons[index] = arr;
                                    }
                                } else {
                                    Swal.fire({
                                        'title': 'Reason is required.',
                                        'text': 'Updated item limit will be reverted to its original value.',
                                        'icon': 'warning'
                                    })

                                    $(e.target).val(arr.limit);
                                }
                            } else {
                                $(e.target).val(arr.limit);
                            }
                        });
                    }
                } 
                
                if (parseFloat(val) > parseFloat(arr.limit)) {
                    swal.fire({
                        title: 'Reason for adjustment?',
                        html: `You are about to adjust the budget for '<strong>${arr.text.toUpperCase()}</strong>'. Please specify the reason for the adjustment.`,
                        input: 'textarea',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Save',
                        showLoaderOnConfirm: true,
                        allowOutsideClick: false,
                        focusConfirm: false,
                        target: '#modal-sub-scope_of_work-edit .modal-content',
                        didOpen: () => {
                            const ta = Swal.getInput();
                            if (ta) ta.focus();
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            if (result.value) {
                                reason = result.value;
                                arr.reason = reason;

                                if (!instance.hasDuplicate(instance.reasons, arr.item)){
                                    instance.reasons.push(arr);
                                } else {
                                    var index = instance.getIndex(instance.reasons, arr.item);
                                    instance.reasons[index] = arr;
                                }
                            } else {
                                Swal.fire({
                                    'title': 'Reason is required.',
                                    'text': 'Updated item limit will be reverted to its original value.',
                                    'icon': 'warning'
                                });

                                $(e.target).val(arr.limit);
                            }
                        } else {
                            $(e.target).val(arr.limit);
                        }
                    });
                }
            }, hasDuplicate(arr, val){
                for (const obj of arr) {
                    if (parseInt(obj.item) == parseInt(val)) {
                        return true;
                    }
                }

                return false;
            }, getIndex(arr, val){
                var index; 
        
                arr.findIndex(function (entry, i) { 
                    if (entry.item == val) { 
                        index = i; 
                        return true; 
                    } 
                }); 
                
                return index;
            }
        }
    });

    var editcount = 1;
    $(document).on('click', '.btn-add-edit', function(e) {
        e.preventDefault();

        editcount = editcount > vmData.limit_count ? editcount + 1 : editcount + vmData.limit_count;

        var controlForm = $('.fvrduplicateEdit:first'),
            currentEntry = $(this).parents('.entry:first'),
            newEntry = $(currentEntry.clone()).appendTo(controlForm);
        
        if(newEntry.find('.select2.select2-container').length > 0){
            newEntry.find('.select2.select2-container').remove();
        }

        newEntry.find('input').val('');
        newEntry.find('select').removeAttr('id').attr('id', 'item-edit-' + editcount).prop('disabled', false);
        newEntry.addClass('cloned-item');
        newEntry.find('button').removeClass("isAdded");
        select2ItemsEdit('#item-edit-' + editcount, true, {}, selectedItemsEdit);

        controlForm.find('.entry:not(:last) .btn-add-edit:not(.isAdded)')
            .removeClass('btn-add-edit').addClass('btn-remove-edit')
            .removeClass('btn-success').addClass('btn-danger')
            .html('<i class="fa fa-minus" aria-hidden="true"></i>');
        
        controlForm.find('.btn-add-edit.isAdded').hide();
    }).on('click', '.btn-remove-edit', function(e) {
        e.preventDefault();

        var toRemove = $(this).parents('.entry:first').find('select').val() ?? false;

        if (toRemove) {
            var index = getIndex(selectedItemsEdit, toRemove);
            selectedItemsEdit.splice(index, 1);
        }

        $(this).parents('.entry:first').remove();
        return false;
    });

    function getIndex(arr, val){
        var index; 

        arr.findIndex(function (entry, i) { 
            if (entry == val) { 
                index = i; 
                return true; 
            } 
        }); 
        
        return index;
    }

    $(document).on('click', '.btnApprove', function(e){
        $("#modal-sub-scope-of-work-approve").modal();
        tempTable.ajax.reload();
    });

    var tempTable = $("#table-sub_temp").DataTable({
        deferLoading: true,
        serverSide: true,
        processing: true,
        destroy: true,
        retrieve: true,
        ajax: {
            url: "<?php echo base_url("scope/get_sub_temp"); ?>",
            type: "post",
            dataType: "json",
            data: function (d) {
                d.csrf_token = _csrf_hash;

                return d;
            }
        },
        order: [[ 1, "desc" ]],
        columns: [
            { data: 'sub_scope', visible: false },
            { data: 'created_at', visible: false },
            { data: 'item', width: '40%' },
            { data: 'limit', width: '13%',
                render: function (data, type, row, meta) {
                    return row.is_archived == 1 ? '---' : data;
                }
            },
            { data: 'original_value', width: '13%',
                render: function (data, type, row, meta) {
                    return row.is_archived == 1 ? '---' : data;
                }
            },
            { data: 'reason', width: '10%',
                render: function (data) {
                    return data ?? ' --- ';
                }
            },
            { data: 'status', width: '10%', 
                render: function (data) {
                    return tableStatus(data);
                }
            },
            { data: 'firstname', width: '18%',
                render: function(data, type, row, meta){
                    html = ``;

                    html += `<p class="m-0"><strong>${row.name}</strong></p>`;
                    html += `<p class="m-0">${ moment(row.created_at).format('LLL') }</p>`;

                    return html;
                }
            },
            { data: null, width: '5%',
                render: function(data, type, row, meta) {
                    var html = ``;
                    var item = JSON.stringify(Object.assign({}, {'item': row.item, 'item_id': row.item_id, 'sub_id': row.sub_id, is_archived: row.is_archived, type: row.type }));

                    html += `<button type="button" id="approve" class="btn btn-default m-btn m-btn--hover-success m-btn--icon m-btn--icon-only m-btn--pill btnApproving_authority mr-1" data-id="${row.id}" data-item='${item}'><i class="fa fa-thumbs-up"></i></button>`;

                    html += `<button type="button" id="disapprove" class="btn btn-default m-btn m-btn--hover-danger m-btn--icon m-btn--icon-only m-btn--pill btnApproving_authority" data-id="${row.id}" data-item='${item}'><i class="fa fa-thumbs-down"></i></button>`;

                    return html;
                }
            }
        ],
        drawCallback: function(settings){
            var api = this.api();
            var rows = api.rows({ page: 'current' }).nodes();
            var last = null;
    
            api.column(0, { page: 'current' }).data().each(function (group, i) {
                if (group && last !== group) {
                    let text = group == 'Archived' ? 'For Archival' : 'SUB SCOPE OF WORK: ' +group;
                    $(rows).eq(i).before(
                        '<tr class="group">' +
                            '<td colspan="7">' +
                                text +
                            '</td>' +
                        '</tr>'
                    );

                    last = group;
                }
            });
        }
    });

    function tableStatus(data){
        switch(data) {
            case 1:
                html = '<span class="m-badge m-badge--success m-badge--wide text-white">Approved</span>';
                break;
            case 2:
                html = '<span class="m-badge m-badge--danger m-badge--wide text-white">Disapproved</span>';
                break;
            case 3:
                html = '<span class="m-badge m-badge--metal m-badge--wide text-white">Cancelled</span>';
                break;
            default:
                html = '<span class="m-badge m-badge--warning m-badge--wide text-white">Pending</span>';
                break;
        }

        return html;
    }

    $(document).on('click', '#approve', function(){
        var id = $(this).data('id');
        var item = $(this).data('item');
        let itemType = '';

        var html = '';

        if (item.is_archived == 1) {
            switch (parseInt(item.type)) {
                case 2:
                    itemType = 'Scope of Work';
                    break;
                case 3:
                    itemType = 'Project Tag';
                    break;
                default:
                    itemType = 'Sub Scope of Work';
                    break;
            }

            html += `<p>You are about to approve the archival of this ${itemType}. Do you want to continue?</p>`;
        } else {
            html += '<p>You are about to approve a new limit. Do you want to continue?</p>';
            html += '<small><strong class="text-danger">Note:</strong> All item <strong>`' + item.item.toUpperCase() + '`</strong> with the same status of <strong class="text-warning">`PENDING`</strong> will be <strong class="text-danger">CANCELLED</strong>.</small>';
        }

        swal.fire({
            title : 'Are you sure?',
            html : html,
            icon : 'question',
            showCancelButton: true,
            confirmButtonText: "Approve",
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            allowOutsideClick: false
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url : '<?=base_url('scope/approve_temp') ?>',
                    type : 'POST',
                    datatype: 'JSON',
                    data: {
                        _csrf_token : _csrf_hash,
                        id: id,
                        item_id : item.item_id,
                        status: 1,
                        sub_id: item.sub_id,
                        is_archived: item.is_archived,
                        type: item.type
                    },
                    beforeSend: function (){
                        $(".btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
                    },
                    success: function (response) {
                        if (response.state) {
                            swal.fire({
                                title : 'Success',
                                text : response.msg,
                                icon : 'success',
                                timer : 2000,
                                showConfirmButton : true
                            });

                            checkForApproval();
                            tempTable.ajax.reload();
                            
                            if (item.type == 1) {
                                tabScope('child', 3);
                            } else if (item.type == 2) {
                                tabScope('parent', 2);
                            } else {
                                tabScope('tags', 1);
                            }
                        } else {
                            toastr.error(response.msg, "Approve Error.", {timeOut: 10000});
                        }
                    }
                })
            }
        })
    });

    $(document).on('click', '#disapprove', function(){
        var id = $(this).data('id');
        var item = $(this).data('item');

        var html = '';
        let itemType = '';

        if (item.is_archived == 1) {
            switch (parseInt(item.type)) {
                case 2:
                    itemType = 'Scope of Work';
                    break;
                case 3:
                    itemType = 'Project Tag';
                    break;
                default:
                    itemType = 'Sub Scope of Work';
                    break;
            }

            html += `<p>You are about to approve the archival of this ${itemType}. Do you want to continue?</p>`;
        } else {
            html += '<p>You are about to disapprove a new limit. Do you want to continue?</p>';
        }

        swal.fire({
            title : 'Are you sure?',
            html : html,
            icon : 'question',
            showCancelButton: true,
            confirmButtonText: "Disapprove",
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            allowOutsideClick: false
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url : '<?=base_url('scope/disapprove_temp') ?>',
                    type : 'POST',
                    datatype: 'JSON',
                    data: {
                        _csrf_token : _csrf_hash,
                        id: id,
                        item_id : item.item_id,
                        status: 2,
                        sub_id: item.sub_id,
                        is_archived: item.is_archived,
                        type: item.type
                    },
                    beforeSend: function (){
                        $(".btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
                    },
                    success: function (response) {
                        if (response.state) {
                            swal.fire({
                                title : 'Success',
                                text : response.msg,
                                icon : 'success',
                                timer : 2000,
                                showConfirmButton : true
                            });

                            checkForApproval();
                            tempTable.ajax.reload();
                        } else {
                            toastr.error(response.msg, "Disapprove Error.", {timeOut: 10000});
                        }
                    }
                })
            }
        })
    });
    
    if(typeof _currentActions !== "undefined" && jQuery.inArray("approving_authority", _currentActions) !== -1){
        checkForApproval();
    }

    function checkForApproval() {
        $.ajax({
            url: '<?=base_url('scope/check_for_approval') ?>',
            type: 'GET',
            datatype: 'JSON',
            success: function (response) {
                if (response.count > 0) {
                    $("#notification-approval i").addClass("bell");
                    $("#notification-approval").removeClass('d-none').show();
                } else {
                    $("#notification-approval i").removeClass("bell");
                    $("#notification-approval").addClass('d-none').hide();
                }
            }
        })
    }

    $(document).ready(function() {
        $(window).keydown(function(event){
            if( (event.keyCode == 13)) {
                event.preventDefault();
                return false;
            }
        });
    });

    $(document).on('click', '#approval-logs', function(){

        $("#modal-logs").modal();
        logTable.ajax.reload();
    });
    
    var logTable = $("#table-logs").DataTable({
        deferLoading: true,
        serverSide: true,
        processing: true,
        destroy: true,
        retrieve: true,
        ajax: {
            url: "<?php echo base_url("scope/get_scope_logs"); ?>",
            type: "post",
            dataType: "json",
            data: function (d) {
                d.csrf_token = _csrf_hash;

                return d;
            }
        },
        order: [[ 4, "desc" ]],
        columns: [
            { data: "name", },
            { data: "log_message", },
            { data: "user_action", },
            { data: "type", },
            { data: "created_at", 
                render: function (data) {
                    return moment(data).format('LLL');
                }
            },
        ]
    });

    // project tags
    var tagTable = $("#table-tags").DataTable({
        dom: '<"toolbar">frtlip',
        serverSide: true,
        processing: true,
        destroy: true,
        retrieve: true,
        ajax: {
            url: "<?php echo base_url("scope/get_scope_tags"); ?>",
            type: "post",
            dataType: "json",
            data: function (d) {
                d.csrf_token = _csrf_hash;

                return d;
            }
        },
        order: [[ 0, "asc" ]],
        columns: [
            { data: "code", },
            { data: "description", },
            { data: null, width: "35%",
                render: function(data, type, row, meta){
                    var html = ``;

                    html += '<div class="m-demo__preview m-demo__preview--badge">';
                        if (row.scope.length > 0) {
                            const maxDisplay = 5;
                            const total = row.scope.length;

                            $.each(row.scope, function (key, value) {
                                if (key < maxDisplay) {
                                    html += `<span class="m-badge m-badge--success m-badge--wide text-white mr-1 mb-1">
                                        ${value}
                                    </span>`;
                                }
                            });

                            if (row.scope.length > maxDisplay) {
                                html += `<a href="javascript:void(0)"
                                        class="ml-1 text-primary view-all-scope"
                                        data-project-tag='${data.code}'
                                        data-id='${row.id}'>
                                        +${row.scope.length - maxDisplay} more
                                    </a>`;
                            }

                        } else {
                            html += `<span class="m-badge m-badge--warning m-badge--wide text-white">
                                    No Scope of work Assigned
                                </span>`;
                        }

                    html += '</div>';

                    return html;
                }
            },
            { data: 'status', 
                render: function(data){
                    var html = ``;
                    html = data == 1 ? '<span class="m-badge m-badge--success m-badge--wide">Active</span>' : '<span class="m-badge m-badge--grey m-danger--wide">Disabled</span>';

                    return html;
                }
            },
            { data: null, width: "10%",
                render: function ( data, type, row, meta ) { return tagItemDatatableActions(row.id, row.temp); },
            },
        ],
        initComplete: function(settings, json){
            if(typeof roleActionUpdate == "function"){ roleActionUpdate(); }
        }
    });

    $("#table-tags_wrapper div.toolbar").html('<button type="button" id="tag-new" class="m-portlet__nav-link btn m-btn--square btn-success btnNew" data-toggle="modal" data-target="#modal-scope_of_work-tag"><i class="fa fa-plus"></i> New </button>');
    $('#table-tags_wrapper div.toolbar').addClass("mb-3");

    function tagItemDatatableActions($id){
        if($id){
            var _actionButton ="";
            if(typeof _currentActions !== "undefined" && jQuery.inArray("edit", _currentActions) !== -1){
                _actionButton += " <button type='button' class='btn btn-default m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill btnEdit btnEditTagItem' data-id='"+$id+"'><i class='la la-edit'></i></button>";				
            }

            if (typeof _currentActions !== "undefined" && jQuery.inArray("archive", _currentActions) !== -1){
                _actionButton += " <button type='button' class='btn btn-default m-btn m-btn--hover-danger m-btn--icon m-btn--icon-only m-btn--pill btnArchive btnArchiveTagItem' data-id='"+$id+"' data-type='3'><i class='la la-trash'></i></button>";
            }

            return _actionButton;
        }else{ return false; }
    }

    $.validate({
        form : '#form-scope-tag-new',
        lang: 'en',
        onSuccess : function(form) {
            $.ajax({
                url: form[0].action,
                type: "POST",
                data: $("#form-scope-tag-new").serialize(),
                beforeSend: function(){
                    $("#modal-scope_of_work-tag .btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
                },
                success: function(data){
                    if(data.state){
                        toastr.success(data.msg, "Notice", 5000);
                        $("#modal-scope_of_work-tag").modal("hide");
                        tagTable.ajax.reload();
                        $("#form-scope-tag-new").trigger("reset");

                    }else{
                        toastr.error(data.msg, "Notice", 5000);
                    }
                    
                    $("#modal-scope_of_work-tag .btn-submit").removeClass("m-btn--custom m-loader m-loader--light m-loader--right");
                }
            })

            return false;
        }
    });

    jQuery(document).on("click", ".btnEditTagItem", function(){
        var _dataId = $(this).data("id");

        $.ajax({
            url: "<?php echo site_url("scope/get_tag"); ?>" + '/' + _dataId,
            type: "get",
            dataType: "json",
            success: function(json){
                if(json.response){
                    $("#modal-scope_of_work-tag-edit").modal("show");
                    
                    $("#form-scope-tag-edit input[name=id]").val(json.data.id);
                    $("#form-scope-tag-edit input[name=code]").val(json.data.code);
                    $("#form-scope-tag-edit textarea[name=description]").val(json.data.description);

                    if(parseInt(json.data.status) == 1){
                        $("#form-scope-tag-edit #active").prop("checked", true);
                    }else{
                        $("#form-scope-tag-edit #disable").prop("checked", true);
                    }
                }else{
                    toastr.error(json.msg, "Error ", 5000);
                }
            }
            
        });	
    });

    $.validate({
        form : '#form-scope-tag-edit',
        lang: 'en',
        onSuccess : function(form) {
            $.ajax({
                url: form[0].action,
                type: "POST",
                data: $("#form-scope-tag-edit").serialize(),
                beforeSend: function(){
                    $("#form-scope-tag-edit .btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
                },
                success: function(data){
                    if(data.state){
                        toastr.success(data.msg, "Notice", 5000);
                    }else{
                        toastr.error(data.msg, "Notice", 5000);
                    }
                    $("#form-scope-tag-edit .btn-submit").removeClass("m-btn--custom m-loader m-loader--light m-loader--right");
                    $("#modal-scope_of_work-tag-edit").modal("hide");
                    tagTable.ajax.reload();

                }
            });
            return false;
        },
    });

    function tabScope(tab, index) {
        $(`.tab-pane:not(#m_tabs_1_${index})`).removeClass('active');

        if (tab == 'parent') {
            table.ajax.reload();
        }

        if (tab == 'child') {
            sub_table.ajax.reload();
        }

        if (tab == 'tags') {
            tagTable.ajax.reload();
        }
    }

    $(document).on('click', '.btnArchive', function() {
        const id = $(this).data('id');
        const type = $(this).data('type');
        let itemType = '';

        switch (type) {
            case 2:
                itemType = 'Scope of Work';
                break;
            case 3:
                itemType = 'Project Tag';
                break;
            default:
                itemType = 'Sub Scope of Work';
                break;
        }

        Swal.fire({
            title: 'Are you sure you want to archive this item?',
            text: "This action cannot be undone.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, archive it!',
            input: "textarea",
            inputLabel: `Reason for undoing ${itemType}`,
            inputValidator: (result) => {
                return !result && "Reason is required!";
            },
        }).then((result) => {
            if (result.isConfirmed && typeof result.value !== "undefined" && result.value) {
                $.ajax({
                    url: '<?=base_url('scope/archive_data') ?>',
                    type: 'POST',
                    datatype: 'JSON',
                    data: {
                        _csrf_token: _csrf_hash,
                        id: id,
                        type: type,
                        reason: result.value
                    },
                    success: function(response) {
                        if (response.state) {
                            Swal.fire(
                                'Archive for Approval!',
                                response.msg,
                                'success'
                            );

                            if (type == 1) {
                                tabScope('child', 3);
                            } else if (type == 2) {
                                tabScope('parent', 2);
                            } else {
                                tabScope('tags', 1);
                            }

                            checkForApproval();
                        } else {
                            toastr.error(response.msg, "Archive Error.", { timeOut: 10000 });
                        }
                    }
                });
            }
        });
    });

    var uploadedItemsTable;

    $(function () {
        'use strict';
        var url = "<?php echo site_url("core/upload/import_sub_scope_items"); ?>";
        $('#import_csv').fileupload({
            url: url,
            dataType: 'json',
            add: function (e, data) {
                if (vmDataUpload.count > 0) {
                    Swal.fire({
                        title: 'Are you sure you want to upload this file?',
                        text: "Uploading new items will overwrite existing items.",
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Upload',
                        cancelButtonText: 'Cancel',
                        allowOutsideClick: false
                    }).then((result) => {
                        if (result.isConfirmed) {
                            data.submit();
                        }
                    });
                } else {
                    data.submit();
                }
            },
            done: function (e, data) {
                var result = data.result;
                if (result.response) {

                setTimeout(function () {
                    vmDataUpload.uploaded_items = Object.assign({}, result.data);
                    vmDataUpload.count = result.data.length;
                    uploadedItemsTable.clear().rows.add(result.data).draw();

                    $("#modal-uploaded_items").modal({
                        backdrop: 'static',
                        keyboard: false
                    });
                }, 1500);

                    toastr.success(result.message);
                } else {
                    toastr.error(result.message);
                }

            },
            progressall: function (e, data) {
                $("#progress").show();
                var progress = parseInt(data.loaded / data.total * 100, 10);
                var progressTotal = 0;

                var steps = setInterval(function () {
                    progressTotal += 10;
                    $('#progress .progress-bar').css('width', progressTotal + '%');
                    if (progressTotal == 100) {
                        clearInterval(steps);
                        progressTotal = 0;
                        setTimeout(function () {
                            $('#progress .progress-bar').css('width', progressTotal + '%');
                        }, 1500);
                    }
                }, 10);

                if (progress == 100) {
                    setTimeout(function () {
                        $("#progress").hide();
                    }, 1000);
                }
            }
        }).prop('disabled', !$.support.fileInput).parent().addClass($.support.fileInput ? undefined : 'disabled');
    });

    var vmDataUpload = new Vue({
        el: "#modal-uploaded_items",
        data: { uploaded_items: [], count: 0 },
        methods: {
            isEmpty(arr){
                return jQuery.isEmptyObject(arr) ? true : false;
            }
        }
    });

    $("#modal-uploaded_items").on('shown.bs.modal', function(){
        $("#modal-sub-scope_of_work-new .modal-content").addClass('dimmed');
    });

    if (typeof $("#table-uploaded_items") !== "undefined") {
        uploadedItemsTable = $("#table-uploaded_items").DataTable({
            destroy: true,
            ordering: false,
            columns: [
                { data: 'stock_code', width: '30%' },
                { data: 'description', width: '40%' },
                { data: 'limit', width: '10%' },
                { data: null, width: '20%',
                    render: function(data, type, row, meta) {
                        var html = '';

                        if (row.is_duplicate == 1 || row.is_valid == 0) {
                            if (row.is_duplicate == 1) {
                                html += `<span class="m-badge m-badge--danger m-badge--wide text-white" title="${row.duplicate_message}">Duplicate</span>`;
                            }

                            if (row.is_valid == 0) {
                                html += `<span class="m-badge m-badge--danger m-badge--wide text-white">Invalid Code</span>`;
                            }
                        } else {
                            html += `---`;
                        }

                        return html;
                    }
                }
            ]
        });
    }

    $("#modal-uploaded_items").on('hidden.bs.modal', function(){
        if (typeof  $("#table-uploaded_items").DataTable() !== "undefined") {
            uploadedItemsTable.clear().draw();
        }

        $("#modal-sub-scope_of_work-new .modal-content").removeClass('dimmed');
    });

    $(document).on('click', '#saveUploaded', function() {
        const count = vmDataUpload.count;
        const items = vmDataUpload.uploaded_items;

        if (count > 0) {
            selectedItems = [];

            const entries = $('.fvrduplicate').find('.entry');

            if (typeof entries !== "undefined" && entries) {
                $.each(entries, function(index, entry) {
                    if (index !== 0) {
                        entry.remove();
                    }
                });
                $('.fvrduplicate .entry:first').find('.btnNew')
                .addClass('btn-add').removeClass('btn-remove')
                .addClass('btn-success').removeClass('btn-danger')
                .html('<i class="fa fa-plus" aria-hidden="true"></i>');
            }

            $.each(items, function(index, item) {
                if (!item.is_duplicate) {
                    selectedItems.push(item.id);
                }
            });

            var _count = 1;
            var controlForm = $('.fvrduplicate');
            var templateEntry = controlForm.find('.entry:first'); // template row (no Select2 applied)

            $.each(items, function(index, item) {
                if (item.is_duplicate == 0 && item.is_valid == 1) {
                    
                    var newEntry;

                    if (_count == 1) {
                        newEntry = templateEntry;
                    } else {
                        newEntry = $(templateEntry.clone()).appendTo(controlForm);
                        newEntry.find('span.select2').remove();
                        newEntry.find('input').val('');
                        newEntry.find('select').attr('id', 'item-' + _count);
                    }

                    newEntry.find('input').val(item.limit);
                    select2Items('#item-' + _count, true, selectedItems, item);

                    _count++;
                }
            });

            controlForm.find('.entry:not(:last) .btn-add')
                .removeClass('btn-add').addClass('btn-remove')
                .removeClass('btn-success').addClass('btn-danger')
                .html('<i class="fa fa-minus" aria-hidden="true"></i>');

            $("#modal-uploaded_items").modal('hide');
        }
    });

    $("#modal-sub-scope_of_work-new").on('hidden.bs.modal', function(){
        const entries = $('.fvrduplicate').find('.entry');

        if (typeof entries !== "undefined" && entries) {
            $.each(entries, function(index, entry) {
                if (index !== 0) {
                    entry.remove();
                }
            });

        }
    });

    function downloadTemplate() {
        $.ajax({
            url: '<?=site_url("scope/download_scope_items_template"); ?>',
            type: "GET",
            dataType: "JSON",
            success: function (data) {
                const a = document.createElement("a");
                a.href = data.file;
                a.download = "scope_item_template.csv";
                document.body.appendChild(a);
                a.click()
            }
        });
    }

    $(document).on('click', '.view-all-scope', function () {
        let id = $(this).data('id');
        let project = $(this).data('project-tag');
        $('#scopeModalTitle').text(`Scope of Work for Project Tag: ${project}`);

        $.ajax({
            url: '<?=site_url('scope/get_scope_by_tag/') ?>' + id,
            type: 'GET',
            datatype: 'JSON',
            success: function(response) {
                let html = '';

                if (response.scope.length == 0) {
                    html = `<span class="m-badge m-badge--warning m-badge--wide text-white">
                        No Scope of work Assigned
                    </span>`;
                } else {
                    $.each(response.scope, function (i, value) {
                        html += `<span class="m-badge m-badge--success m-badge--wide text-white mr-1 mb-1">
                            ${value}
                        </span>`;
                    });
                }

                $('#scopeModalContent').html(html);
                $('#scopeModal').modal('show');
            }
        });
    });
</script>