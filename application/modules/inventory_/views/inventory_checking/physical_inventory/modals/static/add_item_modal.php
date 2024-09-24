<div class="modal fade" tabindex="-1" role="dialog" id="add-item-modal">
    <div class="modal-dialog modal-lg" role="document">
        <form id="frm-add-item">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Items</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-0">
                    <div class="row px-4 pt-4 pb-0">
                        <div class="form-group col-12" style="padding-right: 32px;">
                            <div class="m-input-icon m-input-icon--left m-input-icon--right">
                                <input type="text" class="form-control auto-height normal-case-placeholder clearable-search-box"
                                       placeholder="Looking for an item?" id="search-item">

                                <span class="m-input-icon__icon m-input-icon__icon--left">
                                <span>
                                    <i class="la la-search"></i>
                                    </span>
                                </span>
                                <span class="m-input-icon__icon m-input-icon__icon--right clear-search">
                                    <span>
                                        <i class="la la-close"></i>
                                    </span>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive-sm px-4 pb-4"
                         style="max-height: 600px; overflow-y: auto;" id="table-container">
                        <table class="table table-hover table-bordered"
                               width="100%"
                               id="tbl-item-list">
                            <thead>
                            <tr>
                                <td width="28px">
                                    <label class='m-checkbox item-list-cb'>
                                        <input type='checkbox' class='form-control' style="display: none;"
                                               id="select-all-shown">
                                        <span></span>
                                    </label>
                                </td>
                                <td width="20%">SKU</td>
                                <td>ITEM DESCRIPTION</td>
                                <td width="20%">CURRENT QTY.</td>
                            </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary btnNew">Add</button>
                    <button type="button" class="btn btn-danger btnNew" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>