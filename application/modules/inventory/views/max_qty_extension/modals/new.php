<div class="modal fade" tabindex="-1" role="dialog"
     aria-labelledby="exampleModalLabel" aria-hidden="true"
     id="new-extension-request-modal">
    <form id="frm-new-extension-request">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">New Request</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="item">Select Item</label>
                        <select name="item_id" id="item" class="form-control" data-validation="required"></select>
                    </div>

                    <div class="row pt-3">
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                            <div class="form-group">
                                <label for="curr_max_qty">Current Max. Qty.</label>
                                <input type="text" id="curr_max_qty" class="form-control" disabled>
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                            <div class="form-group">
                                <label for="extend_qty">Addt'l Qty.</label>
                                <input type="text" id="extend_qty" class="form-control" data-validation="required"
                                       autocomplete="off" name="qty_increase">
                            </div>
                        </div>
                    </div>

                    <div class="form-group pt-3">
                        <label for="remarks">Remarks</label>
                        <textarea name="remarks" id="remarks" class="form-control" data-validation="required"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary btnSave">Save</button>
                    <button type="button" class="btn btn-danger btnSave" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </form>
</div>