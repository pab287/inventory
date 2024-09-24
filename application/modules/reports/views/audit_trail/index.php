<style>
    .span-link {
        color: #000;
        cursor: pointer;
    }

    .span-link:hover {
        border-bottom: 1px dotted #000;
    }
</style>

<div class="m-content">
    <div class="row">
        <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12">
            <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">
                                Audit Trail
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <div class="table-responsive-sm">
                        <table id="tbl-audit-trail" class="table table-hover table-bordered">
                            <thead>
                            <tr>
                                <th>DATES</th>
                                <th>_DATES</th>
                            </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-9 col-lg-9 col-md-9 col-sm-12">
            <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text" id="log-details-title">
                                LOG DETAILS FOR <span class="m--font-boldest2" id="title-date"><?=date("F d, Y")?></span>
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <div class="table-responsive-sm">
                        <table id="tbl-audit-trail-details" class="table table-hover table-bordered">
                            <thead>
                            <tr>
                                <th>TIME</th>
                                <th>USER</th>
                                <th>ACTION</th>
                            </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript" src="<?= base_url('assets/js/reports/audit_trail.script.js') ?>"></script>