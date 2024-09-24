<div class="modal fade" tabindex="-1" role="dialog"
     id="confirm-modal">
    <form action="" id="frm-confirm-modal">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Modal title</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p style="font-size: 14px;">Modal body text goes here.</p>
                    <div class="form-group pt-3">
                        <label for="confirmed_remarks">Remarks</label>
                        <textarea name="confirmed_remarks" id="confirmed_remarks" class="form-control"></textarea>
                    </div>

                    <input type="hidden" id="item_name" name="item_name">
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary btnApproval">Yes</button>
                    <button type="button" class="btn btn-danger btnApproval" data-dismiss="modal">No</button>
                </div>
            </div>
        </div>
    </form>
</div>