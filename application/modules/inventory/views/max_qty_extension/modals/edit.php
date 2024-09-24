<div class="modal fade" tabindex="-1" role="dialog"
     aria-labelledby="exampleModalLabel" aria-hidden="true"
     id="edit-extension-request-modal">
    <form id="frm-edit-extension-request">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Edit Request</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="id" name="id">
                    <div class="row">
                        <div class="form-group col-xl-6 col-lg-6 col-md-6 col-sm-12">
                            <label for="sku">SKU</label>
                            <input type="text" id="sku" disabled class="form-control">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-12">
                            <label for="name">ITEM DESCRIPTION</label>
                            <input type="text" id="name" disabled class="form-control">
                        </div>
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
                    <button type="submit" class="btn btn-primary btnUpdate">Save Changes</button>
                    <button type="button" class="btn btn-danger btnUpdate" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </form>
</div>