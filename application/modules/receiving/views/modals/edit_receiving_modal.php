<div class="modal fade" tabindex="-1" role="dialog" id="edit-receiving-modal">
    <form action="" id="frm-edit-receiving-modal">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Receiving Edit</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="id" name="id">
                    <div class="row">
                        <div class="form-group col-xl-4">
                            <label for="reference_no">Reference No.</label>
                            <input type="text" id="reference_no" class="form-control" disabled>
                        </div>

                        <div class="form-group col-xl-4">
                            <label for="invoice_dir_no">ISSUANCE DR No.</label>
                            <input type="text" id="invoice_dir_no" class="form-control" disabled>
                        </div>

                        <div class="form-group col-xl-4">
                            <label for="po_no">P.O No.</label>
                            <input type="text" id="po_no" class="form-control" disabled>
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group col-xl-4">
                            <label for="received_by">Received By</label>
                            <input type="text" id="received_by" class="form-control" disabled>
                        </div>

                        <div class="form-group col-xl-4">
                            <label for="received_date">Date & Time Received</label>
                            <input type="text" id="received_date" class="form-control" disabled>
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group col-xl-6">
                            <label for="reference_no">Supplier</label>
                            <input type="text" id="reference_no" class="form-control" disabled>
                        </div>

                        <div class="form-group col-xl-6">
                            <label for="project_name">Project Name</label>
                            <input type="text" id="project_name" class="form-control" disabled>
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group col-12">
                            <label for="remarks">Remarks</label>
                            <textarea id="remarks" rows="3" class="form-control" name="remarks"></textarea>
                        </div>
                    </div>

                    <hr/>

                    <div class="table-responsive-sm">
                        <table class="table table-bordered table-striped" id="table-edit-receiving-contents"
                               width="100%">
                            <thead>
                            <tr>
                                <th>SKU</th>
                                <th>ITEM DESCRIPTION</th>
                                <th>UNIT</th>
                                <th>QTY</th>
                                <th>PRICE</th>
                                <th>ACTION</th>
                            </tr>
                            </thead>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger btnCancel" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary btnSave">Update</button>
                </div>
            </div>
        </div>
    </form>
</div>