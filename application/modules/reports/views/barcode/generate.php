<style type="text/css">
    #generated-bar-codes {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        justify-items: center;
        grid-gap: 24px;
    }

    #generated-bar-codes .card {
        margin-right: 4px;
        margin-bottom: 8px;
        min-width: 200px;
        max-width: 200px;
    }

    #generated-bar-codes .card p.title {
        margin-top: 8px;
        margin-bottom: 0;
        font-size: 12px;
        font-weight: 600;
    }

    #generated-bar-codes .card p.subtitle {
        margin-bottom: 0;
        margin-top: 0;
        font-weight: 500;
        line-height: 16px;
        font-size: 10px;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__clear {
        margin-top: 0;
        margin-right: 0;
        font-size: 19px;
    }
</style>

<div class="m-content d-flex" style="min-height: 100%;">
    <div class="m-portlet m-portlet--mobile mb-0" style="width: 100%;">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        GENERATE BARCODE
                        <small>
                            FOR INVENTORY ITEMS
                        </small>
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <div class="row m-row--no-padding">
                <div class="form-group col-xl-6 col-lg-6 col-md-6 col-sm-12">
                    <label for="items">FILTER BY ITEMS</label>
                    <select name="" id="items" class="form-control" multiple></select>
                </div>
                <div class="form-group col-xl-6 col-lg-6 col-md-6 col-sm-12 d-flex flex-row align-items-center pl-4">
                    <button class="btn btn-success m-btn m-btn--icon m-btn--icon-only" style="margin-top: 24px;"
                            onclick="getItems()">
                        <i class="la la-search"></i>
                    </button>
                    <button class="btn btn-primary m-btn m-btn--icon ml-2"
                            style="margin-top: 24px; height: 33px; line-height: 1;"
                            onclick="print();">
                        <span>
                            <i class="la la-print"></i>
                            <span>PRINT</span>
                        </span>
                    </button>
                </div>
            </div>
            <div id="generated-bar-codes" class="mt-3">
            </div>
        </div>
    </div>
</div>

<script type="text/javascript" src="<?= base_url('assets/js/JsBarcode.code128.min.js') ?>"></script>
<script type="text/javascript" src="<?= base_url('assets/js/reports/generate_barcode.script.js') ?>"></script>