<style type="text/css">.redClass{background: #ff8888 !important;}</style>
<div class="m-content">
	<div class="row">
		<div class="col-lg-12">
			<!--begin::Portlet-->
			<div class="m-portlet m-portlet--mobile">
				<div class="m-portlet__head">
					<div class="m-portlet__head-caption">
						<div class="m-portlet__head-title">
							<h3 class="m-portlet__head-text">
								Inventory Graph
							</h3>
						</div>
					</div>
					<div class="m-portlet__head-tools">
						<ul class="m-portlet__nav">
                            <li class="m-portlet__nav-item m-dropdown m-dropdown--inline m-dropdown--arrow m-dropdown--align-right m-dropdown--align-push" data-dropdown-toggle="hover" aria-expanded="true">
                                <a href="#" class="m-portlet__nav-link m-portlet__nav-link--icon m-dropdown__toggle">
                                    <i class="la la-ellipsis-h"></i>
                                </a>
                                <div class="m-dropdown__wrapper">
                                    <span class="m-dropdown__arrow m-dropdown__arrow--right m-dropdown__arrow--adjust" style="left: auto; right: 17px;"></span>
                                    <div class="m-dropdown__inner">
                                        <div class="m-dropdown__body">
                                            <div class="m-dropdown__content">
                                                <ul class="m-nav">
                                                    <li class="m-nav__section m-nav__section--first">
                                                        <span class="m-nav__section-text">
                                                            Quick Actions
                                                        </span>
                                                    </li>
                                                    <li class="m-nav__item">
                                                        <a href="" class="m-nav__link" data-toggle="modal" data-target="#m_levelMasterfile">
                                                            <i class="m-nav__link-icon flaticon-folder-2"></i>
                                                            <span class="m-nav__link-text">
                                                                Level Masterfile
                                                            </span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
						</ul>
					</div>
				</div>
				<div class="m-portlet__body">
                    <div id="chartdiv"></div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Level Masterfile :: Start -->
<div class="modal fade" id="m_levelMasterfile" role="dialog">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content lg">
			<div class="modal-header">
				<h5 class="modal-title" id="">
					Level Masterfile
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true" class="la la-remove"></span>
				</button>
			</div>
            <div class="modal-body">
                <!--begin: Datatable -->
                    <div class="m_datatable m-datatable m-datatable--default m-datatable--loaded m-datatable--scroll">
                        <table class="table table-striped table-bordered" id="table-levelMasterfile" width="100%">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Condition</th>
                                    <th>Hex</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>	
                            </tbody>
                        </table>
                    </div>
                <!--end: Datatable -->
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary m-btn" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-brand m-btn btnAdvance_search" onclick="searchrange()">Search</button>
            </div>
		</div>
	</div>
</div>
<!-- Level Masterfile :: End -->

<!-- Styles -->
<style>
#chartdiv {
  width: 100%;
  height: 500px;
}

</style>

<!-- Resources -->
<script src="https://www.amcharts.com/lib/4/core.js"></script>
<script src="https://www.amcharts.com/lib/4/charts.js"></script>
<script src="https://www.amcharts.com/lib/4/themes/animated.js"></script>

<!-- Chart code -->
<script>
var _csrf_token = "<?php echo $this->security->get_csrf_token_name(); ?>";
var _csrf_hash = "<?php echo $this->security->get_csrf_hash(); ?>";

var ntblLevelMasterfile = $("#table-levelMasterfile").DataTable({
	dom: 'B<"#irToolbar.toolbar">frtlip',
	serverSide: false,
	processing: false,
	ajax: {
		url: "<?php echo base_url("reports/get_level_collection"); ?>",
		type: "post",
		dataType: "json",
		data: function(d){
			d._csrf_token = _csrf_hash; 
			d.date_range = _dateRange;
		}
	}, columns: [
		{ data: "sku", width: "15%" },
		{ data: "name", width: "30%" },
		{ data: "uom_code", width: "10%" },
		{ data: "balance_forwarded", width: "10%", className: "text-right"},
		{ data: "inventoryIn", width: "10%", className: "text-right"},
		{ data: "inventoryOut", width: "10%", className: "text-right"},
		{ data: "balance", width: "15%", className: "text-right"},
	], columnDefs: [{ 
		targets: "_all", 
		defaultContent: "", 
	}],

});

am4core.ready(function() {

// Themes begin
am4core.useTheme(am4themes_animated);
// Themes end

var chart = am4core.create("chartdiv", am4charts.XYChart);
chart.hiddenState.properties.opacity = 0; // this creates initial fade-in

chart.data = [
  {
    category: "One",
    value1: 1,
    value2: 5,
    value3: 3
  },
  {
    category: "Two",
    value1: 2,
    value2: 5,
    value3: 3
  },
  {
    category: "Three",
    value1: 3,
    value2: 5,
    value3: 4
  },
  {
    category: "Four",
    value1: 4,
    value2: 5,
    value3: 6
  },
  {
    category: "Five",
    value1: 3,
    value2: 5,
    value3: 4
  },
  {
    category: "Six",
    value1: 2,
    value2: 13,
    value3: 1
  }
];

chart.colors.step = 2;
chart.padding(30, 30, 10, 30);
chart.legend = new am4charts.Legend();

var categoryAxis = chart.xAxes.push(new am4charts.CategoryAxis());
categoryAxis.dataFields.category = "category";
categoryAxis.renderer.grid.template.location = 0;

var valueAxis = chart.yAxes.push(new am4charts.ValueAxis());
valueAxis.min = 0;
valueAxis.max = 100;
valueAxis.strictMinMax = true;
valueAxis.calculateTotals = true;
valueAxis.renderer.minWidth = 50;


var series1 = chart.series.push(new am4charts.ColumnSeries());
series1.columns.template.width = am4core.percent(80);
series1.columns.template.tooltipText =
  "{name}: {valueY.totalPercent.formatNumber('#.00')}%";
series1.name = "Series 1";
series1.dataFields.categoryX = "category";
series1.dataFields.valueY = "value1";
series1.dataFields.valueYShow = "totalPercent";
series1.dataItems.template.locations.categoryX = 0.5;
series1.stacked = true;
series1.tooltip.pointerOrientation = "vertical";

var bullet1 = series1.bullets.push(new am4charts.LabelBullet());
bullet1.interactionsEnabled = false;
bullet1.label.text = "{valueY.totalPercent.formatNumber('#.00')}%";
bullet1.label.fill = am4core.color("#ffffff");
bullet1.locationY = 0.5;

var series2 = chart.series.push(new am4charts.ColumnSeries());
series2.columns.template.width = am4core.percent(80);
series2.columns.template.tooltipText =
  "{name}: {valueY.totalPercent.formatNumber('#.00')}%";
series2.name = "Series 2";
series2.dataFields.categoryX = "category";
series2.dataFields.valueY = "value2";
series2.dataFields.valueYShow = "totalPercent";
series2.dataItems.template.locations.categoryX = 0.5;
series2.stacked = true;
series2.tooltip.pointerOrientation = "vertical";

var bullet2 = series2.bullets.push(new am4charts.LabelBullet());
bullet2.interactionsEnabled = false;
bullet2.label.text = "{valueY.totalPercent.formatNumber('#.00')}%";
bullet2.locationY = 0.5;
bullet2.label.fill = am4core.color("#ffffff");

var series3 = chart.series.push(new am4charts.ColumnSeries());
series3.columns.template.width = am4core.percent(80);
series3.columns.template.tooltipText =
  "{name}: {valueY.totalPercent.formatNumber('#.00')}%";
series3.name = "Series 3";
series3.dataFields.categoryX = "category";
series3.dataFields.valueY = "value3";
series3.dataFields.valueYShow = "totalPercent";
series3.dataItems.template.locations.categoryX = 0.5;
series3.stacked = true;
series3.tooltip.pointerOrientation = "vertical";

var bullet3 = series3.bullets.push(new am4charts.LabelBullet());
bullet3.interactionsEnabled = false;
bullet3.label.text = "{valueY.totalPercent.formatNumber('#.00')}%";
bullet3.locationY = 0.5;
bullet3.label.fill = am4core.color("#ffffff");

chart.scrollbarX = new am4core.Scrollbar();

}); // end am4core.ready()
</script>

<!-- HTML -->
