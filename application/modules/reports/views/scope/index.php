<?php $actions = $this->core_layout->getCurrentActions(); ?>

<div class="m-content">
    <div class="row">
        <div class="col-md-3">
            <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">
                                Filter
                            </h3>
                        </div>
                    </div>
                </div>
                <form id="generate-report" action="<?php echo site_url("reports/get_scope_report") ?>" method="POST">
                    <div class="m-portlet__body">
                        <div class="form-group">
                            <label for="">
                                Project Tags <small>( Optional )</small>
                            </label>
                            <select id="tags" name="tags" class="form-control"></select>
                        </div>
                        <div class="form-group">
                            <label for="">
                                Scope of Work <small>( Optional )</small>
                            </label>
                            <select id="scope" name="scope" class="form-control"></select>
                        </div>
    
                        <div class="form-group">
                            <label for="">
                                Sub Scope of Work <small>( Optional )</small>
                            </label>
                            <select id="sub-scope" name="sub_scope" class="form-control"></select>
                        </div>

                        <div class="form-group">
                            <label for="">
                                Items <small>( Optional )</small>
                            </label>
                            <select name="items" class="form-control" id="items"></select>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-12">
                                <label for="">Generated Total by: </label>
                                <div class="m-radio-inline">
                                    <label class="m-radio">
                                        <input type="radio" id="generate-total" name="generate_total" value="percentage" checked> Percentage
                                        <span></span>
                                    </label>
                                    <label class="m-radio">
                                        <input type="radio" id="generate-total" name="generate_total" value="unit"> Unitary
                                        <span></span>
                                    </label>
                                </div>
                            </div>
                        </div>
    
                        <div class="form-group row">
                            <div class="col-md-12">
                                <label for="">Generate Report By</label>
                                <div class="m-radio-inline">
                                    <label class="m-radio">
                                        <input type="radio" name="generate_report" value="tabular" checked> Tabular
                                        <span></span>
                                    </label>
                                    <label class="m-radio">
                                        <input type="radio" name="generate_report" value="chart"> Chart
                                        <span></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="m-portlet__foot text-right">
                        <button type="button" onclick="resetFilter()" class="btn btn-warning text-white btnAdvance_search">Reset Filter</button>
                        <button type="submit" class="btn btn-success btnAdvance_search">Generate</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-md-9" id="report">
            <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">
                                Scope of Work Reports
                            </h3>
                        </div>
                    </div>
                </div>
                <div id="generated-report" class="m-portlet__body">
                    <template v-if="generateBy == 'tabular'">
                        <div id="tabular" class="m_datatable m-datatable m-datatable--default m-datatable--loaded m-datatable--scroll">
                            <table id="tabular-report" class="table table-striped table-bordered" width="100%">
                                <thead>
                                    <th>Scope of Work</th>
                                    <th>Sub Scope of Work</th>
                                    <th>Items</th>
                                    <th>Limit</th>
                                    <th>issued Qty</th>
                                    <th>Total</th>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </template>
                    <template v-else>
                        <div id="scope-chart-container" class="scope-chart-container _container" style="height: 500px;"></div>
                        <div class="chart"></div>
                    </template>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    table tr.dtrg-group.dtrg-start{
        background-color: #c1c1c1 !important;
        color: #fff !important;
    }
    table tbody .dtrg-group td{
        padding: 7px !important;
    }
</style>

<script>
    var _currentActions = <?php echo json_encode($actions); ?>;
    var _csrf_token = "<?php echo $this->security->get_csrf_token_name(); ?>";
    var _csrf_hash = "<?php echo $this->security->get_csrf_hash(); ?>";
    let table;
    let colorSet = new am4core.ColorSet();
    let ScopeChart;
    let ScopeChartData;

    $(document).ready( function(){
        select2Scope('#scope', true);
        select2SubScope('#sub-scope', true, 0);
        select2Items("#items", true);
        select2Tags('#tags', true);
    });

    function select2Scope(targetElement, select2Destroy = false, tagId = 0){
        const currentTarget = $(targetElement);
        const select2Init = currentTarget.data('select2');

        if(typeof currentTarget !== "undefined" && currentTarget.length == 1){
            if(typeof select2Init !== "undefined"){ currentTarget.select2('destroy'); }
            if(select2Destroy){ currentTarget.empty(); currentTarget.off('select2:select'); }
            
            currentTarget.select2({
                placeholder: { id: '-1', text: 'Select an option' },
                width: '100%',
                allowClear: true,
                ajax: {
                    url: '<?php echo base_url('reports/get_all_scope'); ?>',
                    delay: 250,
                    data: function (params) {
                        var query = {
                            q: params.term,
                            tagId: tagId,
                        }

                        return query;
                    },
                    processResults: function (data) {
                        return { results: data };
                    }
                }
            }).on("select2:select", function(e){
                var data = e.params.data;
                var self = $(e.target);
                self.validate();

                select2SubScope('#sub-scope', true, data.id);
                select2Items("#items", true, data.id);
            });
        }

    }

    function select2SubScope(targetElement, select2Destroy = false, parentId = 0){
        const currentTarget = $(targetElement);
        const select2Init = currentTarget.data('select2');

        if(typeof currentTarget !== "undefined" && currentTarget.length == 1){
            if(typeof select2Init !== "undefined"){ currentTarget.select2('destroy'); }
            if(select2Destroy){ currentTarget.empty(); currentTarget.off('select2:select'); }

            currentTarget.select2({
                placeholder: { id: '-1', text: 'Select an option' },
                width: '100%',
                allowClear: true,
                ajax: {
                    url: '<?php echo base_url('reports/get_all_sub_scope'); ?>/' + parentId,
                    delay: 250,
                    processResults: function (data) {
                        return { results: data };
                    }
                }
            }).on("select2:select", function(e){
                var data = e.params.data;
                var self = $(e.target);

                select2Items("#items", true, parentId, data.id);
            });
        }
    }

    function select2Items(targetElement, select2Destroy = false, parentId = 0, subScopeId = 0){
        const currentTarget = $(targetElement);
        const select2Init = currentTarget.data('select2');

        if(typeof currentTarget !== "undefined" && currentTarget.length == 1){
            if(typeof select2Init !== "undefined"){ currentTarget.select2('destroy'); }
            if(select2Destroy){ currentTarget.empty(); currentTarget.off('select2:select'); }

            currentTarget.select2({
                placeholder: { id: '-1', text: 'Select an option' },
                width: '100%',
                allowClear: true,
                ajax: {
                    url: '<?php echo base_url('reports/get_all_items'); ?>/' + parentId + '/' + subScopeId,
                    delay: 250,
                    processResults: function (data) {
                        return { results: data };
                    }
                }
            });
        }
    }

    function select2Tags(targetElement, select2Destroy = false){
        const currentTarget = $(targetElement);
        const select2Init = currentTarget.data('select2');

        if(typeof currentTarget !== "undefined" && currentTarget.length == 1){
            if(typeof select2Init !== "undefined"){ currentTarget.select2('destroy'); }
            if(select2Destroy){ currentTarget.empty(); currentTarget.off('select2:select'); }

            currentTarget.select2({
                placeholder: { id: '-1', text: 'Select an option' },
                width: '100%',
                allowClear: true,
                ajax: {
                    url: '<?php echo base_url('reports/get_all_tags'); ?>',
                    delay: 250,
                    processResults: function (data) {
                        return { results: data };
                    }
                }
            }).on('select2:select', function(e){
                var data = e.params.data;

                select2Scope('#scope', true, data.id);
            }).on('select2:unselect', function(e){
                select2Scope('#scope', true);
            });
        }
    }

    $.validate({
        form: '#generate-report',
        lang: 'en',
        onSuccess: function(form){
            var sub_scope = $("#sub-scope").val();

            $.ajax({
                url: form[0].action,
                type: "POST",
                data: $("#generate-report").serialize(),
                beforeSend: function(){
                    $(".btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
                },
                success: function(data){
                    report.tabularRow = Object.assign({}, data.data);
                    report.generateBy = data.generate_by;

                    if(data.generate_by == 'tabular'){

                        if(sub_scope){
                            report.hasSearchSub = true;
                        }else{
                            report.hasSearchSub = false;
                        }

                        setTimeout( function(){
                            table = report.renderTable();
                            table.rows().invalidate();
                            table.clear().rows.add(data.data).draw();
                        }, 200);
                    }else{
                        setTimeout( function(){
                            report.generateScopeReportChart(data.data);
                        }, 300);
                    }

                    $(".btn-submit").removeClass("m-btn--custom m-loader m-loader--light m-loader--right");
                }
            });

            return false;
        }
    });

    var report = new Vue({
        el: '#report',
        data: {
            generateBy: 'tabular',
            tabularRow: {},
            hasSearchSub: false
        },
        mounted: function(){
            var instance = this;

            instance.renderTable();
        },
        methods: {
            isEmpty(arr){
                return $.isEmptyObject(arr);
            }, renderTable(){
                const element = this.$el;
                const instance = this;
                let isVisible = false;

                if(this.hasSearchSub){
                    isVisible = true;
                }

                if(typeof table != 'undefined' && !instance.isEmpty(table)){
                    $(element).find('#tabular-report').empty();
                    table.clear().destroy();
                }
                
                table = $(element).find('#tabular-report').DataTable({
                    dom: "<'row mb-3'<'col-xl-6 col-lg-6 col-md-6 col-sm-12 exportDropdown'B><'col-xl-6 col-lg-6 col-md-6 col-sm-12'f>>rtlip",
                    serverSide: false,
                    processing: false,
                    paging: true,
                    searching: true,
                    bInfo : true,
                    ordering: false,
                    retrieve: true,
                    data: [],
                    columns: [
                        { title: 'Scope of Work', data: 'scope', defaultContent: "-", width: '20%', visible: isVisible },
                        { title: 'Sub Scope of Work', defaultContent: "-", data: 'sub_scope', width: '30%' },
                        { title: 'Items', data: 'text', defaultContent: "-", width: '30%' },
                        { title: 'Limit', data: 'limit', defaultContent: "-", width: '10%' },
                        { title: 'Issued Qty', data: 'total', defaultContent: "-", width: '10%' },
                        { title: 'Balance', className: 'text-center', data: 'overall_total', defaultContent: "-", width: '12%' },
                    ],
                    rowGroup: {
                        dataSrc: 'scope',
                        startRender: function ( rows, group ) {
                            if(!isVisible){
                                var comp = rows.data().pluck('scope');
                                return '<b>Scope of Work:</b> ' + group;
                            }
                        }
                    },
                    buttons: [
                        {
                            extend: 'pdfHtml5',
                            className: 'btn btn-warning btn-sm btnPrint btn-pdf text-white',
                            title: function () {
                                return "Scope of Work Report as of " + moment().format('LL');
                            },
                            customize: function (win) {
                                win.content[1].table.widths = ["20%", "20%", "30%", "8%", "10%", '12%'];

                                var tblBody = win.content[1].table.body;
                                
                                for (i = 1; i < tblBody.length; i++) {
                                    win.content[1].table.body[i][0].alignment = 'center';
                                    win.content[1].table.body[i][1].alignment = 'center';
                                    win.content[1].table.body[i][3].alignment = 'center';
                                    win.content[1].table.body[i][4].alignment = 'center';
                                    win.content[1].table.body[i][5].alignment = 'center';
                                }
                            }
                        },
                        {
                            extend: 'excelHtml5',
                            className: 'btn btn-warning btn-sm btnPrint btn-excel text-white',
                            title: function () {
                                return "Scope of Work Report as of " + moment().format('LL');
                            },
                            customize: function(xlsx){
                                var sheet = xlsx.xl.worksheets['sheet1.xml'];

                                var col = $('col', sheet);

                                $('row c[r^="C"]', sheet).each(function() {
                                    $(this).attr('s', '55');
                                });
                            }
                        }
                    ],
                    drawCallback: function(settings){
                        const nTable = settings.nTable;
                        var api = this.api();
                        var data = api.rows().data();

                        if(data.length > 0){
                            $('.btn-pdf').attr('disabled', false);
                            $('.btn-excel').attr('disabled', false);
                        }else{
                            $('.btn-pdf').attr('disabled', true);
                            $('.btn-excel').attr('disabled', true);
                        }
                    }
                });

                return table;
            }, generateScopeReportChart(data = []){
                am4core.ready(function () {
                    ScopeChart = am4core.create("scope-chart-container", am4core.Container);
                    ScopeChart.width = am4core.percent(100);
                    ScopeChart.height = am4core.percent(100);

                    ScopeChartData = new am4charts.XYChart3D();
                    ScopeChartData.responsive.enabled = true;
                    ScopeChartData.parent = ScopeChart;
                    ScopeChartData.data = data;
                    
                    var categoryAxis_empStatus = ScopeChartData.yAxes.push(new am4charts.CategoryAxis());
                    categoryAxis_empStatus.dataFields.category = "chartText";
                    categoryAxis_empStatus.renderer.minGridDistance = 20;

                    var valueAxis_empStatus = ScopeChartData.xAxes.push(new am4charts.ValueAxis());
                    valueAxis_empStatus.dataFields.category = "overall_total";
                    valueAxis_empStatus.renderer.minGridDistance = 100;

                    var series = ScopeChartData.series.push(new am4charts.ColumnSeries3D());
                    series.dataFields.categoryY = "chartText";
                    series.dataFields.valueX = "overall_total";
                    series.columns.template.propertyFields.fill = "color";
                    series.columns.template.tooltipText = "Limit: {limit} \n Issued Qty: {total} \n Total: {overall_total}";
                    series.columns.template.column3D.stroke = am4core.color("#fff");
                    series.columns.template.column3D.strokeOpacity = 0.2;
                    series.columns.template.adapter.add("fill", function(fill, target){
                        return ScopeChartData.colors.getIndex(target.dataItem.index);
                    });
                });
            }
        }
    });

    function resetFilter(){
        $("#generate-report").trigger('reset');
        select2Scope('#scope', true);
        select2SubScope('#sub-scope', true, 0);
    }
</script>