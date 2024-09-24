<div class="modal fade" tabindex="-1" role="dialog"
     id="max-qty-extension-history-modal">
    <div class="modal-dialog modal-lg" role="document"
         style="max-width: 60%;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">MAX. QTY. EXTENSION HISTORY</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="form-group col-xl-2 col-lg-2 col-md-2 col-sm-12">
                        <label for="sku">SKU</label>
                        <input type="text" class="form-control" id="sku" disabled>
                    </div>
                    <div class="form-group col-xl-6 col-lg-6 col-md-6 col-sm-12">
                        <label for="name">ITEM DESCRIPTION</label>
                        <input type="text" class="form-control" id="name" disabled>
                    </div>
                    <div class="form-group col-xl-2 col-lg-2 col-md-2 col-sm-12">
                        <label for="initial-max-qty">INITIAL MAX. QTY.</label>
                        <input type="text" class="form-control" id="initial-max-qty" disabled>
                    </div>
                    <div class="form-group col-xl-2 col-lg-2 col-md-2 col-sm-12">
                        <label for="current-max-qty">CURRENT MAX. QTY</label>
                        <input type="text" class="form-control" id="current-max-qty" disabled>
                    </div>
                </div>
                <div class="table-responsive-sm mt-3">
                    <table id="tbl-max-qty-history" class="table table-hover table-bordered"
                           width="100%">
                        <thead>
                        <tr>
                            <th>Max. Qty.</th>
                            <th>Addt'l</th>
                            <th>Remarks</th>
                            <th>Status</th>
                            <th>Created By</th>
                            <th>Created By</th>
                        </tr>
                        </thead>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary btnHistory" onclick="printHistory()" data-dismiss="modal">Print</button>
                <button type="button" class="btn btn-danger btnHistory" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>