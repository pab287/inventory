<div class="modal fade" tabindex="-1" role="dialog" id="edit-received-item_modal">
    <form action="" id="frm-edit-received-item-modal">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Receiving Item Edit</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id">

                    <div class="row mb-4" id="pi-ref-container">
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                            <label for="pi_ref_no">
                                <span data-toggle="m-tooltip" data-original-title="Physical Inventory"
                                      data-skin="dark">P.I.</span>
                                Reference No.
                            </label>
                            <input type="text" id="pi_ref_no" disabled class="form-control">
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                            <label for="variance">Variance</label>
                            <input type="text" id="variance" disabled class="form-control">
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group col-xl-6 col-lg-6 col-md-6 col-sm-1">
                            <label for="sku">SKU</label>
                            <input type="text" class="form-control" disabled id="sku">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description">Item Description</label>
                        <input type="text" class="form-control" disabled id="description">
                    </div>

                    <div class="row">
                        <div class="form-group col-xl-6 col-lg-6 col-md-6 col-sm-1">
                            <label for="old_qty">QTY</label>
                            <div class="input-group">
                                <input type="text" class="form-control" disabled id="old-qty">
                                <!--<span class="input-group-btn">
                                    <button class="btn btn-default m-btn m-btn--icon m-btn--icon-only btnEdit m-btn--hover-primary"
                                            type="button" id="btn-edit-qty"
                                            style="height: calc(2.25rem + 2px);line-height: 1.25;">
                                        <i class="fa fa-pencil"></i>
                                    </button>
                                </span>-->
                            </div>
                        </div>
                        <div class="form-group col-xl-6 col-lg-6 col-md-6 col-sm-1"
                             id="new-qty-container">
                            <label for="old_qty">NEW QTY</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="new-qty" name="qty_change" autocomplete="off"/>
                                <!--<span class="input-group-btn">
                                    <button class="btn btn-default m-btn m-btn--icon m-btn--icon-only btnEdit"
                                            type="button" id="btn-cancel-edit-qty"
                                            style="height: calc(2.25rem + 2px); line-height: 1.25;">
                                        <i class="fa fa-ban"></i>
                                    </button>
                                </span>-->
                            </div>
                        </div>
                    </div>

                    <div id="error-message-container"></div>

                    <div class="row">
                        <div class="form-group col-xl-6 col-lg-6 col-md-6 col-sm-1">
                            <label for="old_qty">PRICE</label>
                            <div class="input-group">
                                <input type="text" class="form-control" disabled id="old-price">
                                <!--<span class="input-group-btn">
                                    <button class="btn btn-default m-btn m-btn--icon m-btn--icon-only btnEdit m-btn--hover-primary"
                                            type="button" id="btn-edit-price"
                                            style="height: calc(2.25rem + 2px);line-height: 1.25;">
                                        <i class="fa fa-pencil"></i>
                                    </button>
                                </span>-->
                            </div>
                        </div>
                        <div class="form-group col-xl-6 col-lg-6 col-md-6 col-sm-1"
                             id="new-price-container">
                            <label for="old_qty">NEW PRICE</label>
                            <div class="input-group">
                                <input type="text" class="form-control" autocomplete="off" id="new-price" name="price_change"/>
                                <!--<span class="input-group-btn">
                                    <button class="btn btn-default m-btn m-btn--icon m-btn--icon-only btnEdit"
                                            type="button" id="btn-cancel-edit-price"
                                            style="height: calc(2.25rem + 2px); line-height: 1.25;">
                                        <i class="fa fa-ban"></i>
                                    </button>
                                </span>-->
                            </div>
                        </div>
                    </div>

                    <div id="update-remarks-container" class="mt-3">
                        <div class="form-group">
                            <label class="form-control-label" for="update-remarks">REASON/REMARKS FOR UPDATING</label>
                            <textarea class="form-control m-input" name="remarks" rows="2" id="update-remarks"></textarea>
                        </div>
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