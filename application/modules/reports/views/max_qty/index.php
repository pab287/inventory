<style type="text/css">
</style>

<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        ITEM MAX. QUANTITY
                        <small>
                            REPORT
                        </small>
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <div class="table-responsive-sm">
                <table width="100%" class="table table-hover table-bordered"
                       id="mx-qty-rpt-table">
                    <thead>
                    <tr>
                        <th>SKU</th>
                        <th>ITEM DESCRIPTION</th>
                        <th class="text-center">INITIAL MAX. QTY</th>
                        <th class="text-center">CURRENT MAX. QTY</th>
                        <th class="text-center">DISPARITY</th>
                        <th class="text-center">TIMES EXTENDED</th>
                        <th class="text-center">ACTION</th>
                    </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
    $this->load->view('modal/history_modal');
?>
<script type="text/javascript" src="<?= base_url('assets/js/reports/max_qty_report.script.js') ?>"></script>