<style>
    #chartdiv {
        width: 100%;
        height: 500px;
    }

    #chart2div {
        width: 100%;
        height: 500px;
    }

    #inventory-chart-stock-storage-life {
        width: 100%;
        /*height: 500px;*/
    }

    #inventory-chart-nearing-min-qty {
        width: 100%;
        /*height: 580px;*/
    }

    #inventory-chart-nearing-min-qty * {
        text-transform: uppercase;
    }

	#chart-average_inventory {
		width: 100%;
		height: 300px;
	}

	#chart-active-transactions {
		width: 100%;
		height: 300px;
	}

	#chart-cancelled-transactions {
		width: 100%;
		height: 300px;
	}

    .legend-color {
        position: relative;
        height: 24px;
        width: 24px;
        border-radius: 3px;
        margin-right: 8px;
    }

    .form-control {
        height: auto;
    }

    .form-control:focus {
        box-shadow: none;
    }

    #search-inventory-inv-stock-storage-life::placeholder, #search-inventory-inv-nearing-min-qty::placeholder {
        text-transform: none;
    }

    #clear-search-inv-stock-storage-life, #clear-search-inv-nearing-min-qty {
        transition: all 150ms;
        cursor: pointer;
    }

    #clear-search-inv-stock-storage-life:hover, #clear-search-inv-nearing-min-qty:hover {
        color: #1E88E5;
    }

    #clear-search-inv-stock-storage-life:active, #clear-search-inv-nearing-min-qty:active {
        color: #0D47A1;
    }

    #graph-min-qty-setting,
    #graph-max-qty-setting,
    #graph-reorder-qty-setting,
    #graph-critical-level-setting {
        height: 500px;
    }

    #tbl-items-for-stock-storage-life_length, #tbl-items-for-nearing-min-qty_length,
    #tbl-items-form-min-qty-setting_length {
        padding-left: 0 !important;
    }

    #tbl-items-for-stock-storage-life_processing,
    #tbl-with-min-qty_processing,
    #tbl-with-min-qty_processing {
        top: 0;
        background-color: #e7e7e7;
        font-weight: 500;
        border: 1px solid #c0c0c0;
        font-size: 16px;
    }

    #no-data-nearing-min-qty {
        display: none;
    }

    #no-data-nearing-min-qty h4 {
        padding: 0 72px;
        font-family: sans-serif;
        color: #505050;
    }

    #no-data-nearing-min-qty h4 > i {
        font-size: 20px;
        margin-right: 8px;
    }

    #scope-of-work span.select2.select2-container.select2-container--default {
        text-align: left !important;
    }
</style>

<div class="m-content">
    <div class="row mt-3">
        <!-- start::average inventory graph -->
        <div class="col-4">
            <div class="m-portlet">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">Average Inventory</h3>
                        </div>
                    </div>
                    <div class="m-portlet__head-tools">
                        <button class="btn btn-default btnNew" onClick="window.open('<?php echo site_url('reports/average_inventory');?>');">
                            SHOW TABULAR LIST
                        </button>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <div class="row">
						<div id="chart-average_inventory"></div>
					</div>
				</div>
			</div>
		</div>
	    <!-- end::average inventory graph -->

	    <!-- start::Active transactions graph -->
	    <div class="col-4">
            <div class="m-portlet">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">Active Transactions</h3>
                        </div>
                    </div>
                    <div class="m-portlet__head-tools">
						<ul class="m-portlet__nav">
                            <li class="m-portlet__nav-item m-dropdown m-dropdown--inline m-dropdown--arrow m-dropdown--align-right m-dropdown--align-push" data-dropdown-toggle="hover">
                                <a href="#" class="m-portlet__nav-link m-dropdown__toggle dropdown-toggle btn btn--sm m-btn--pill btnNew btn-secondary m-btn m-btn--label-brand">
                                    This Month
                                </a>
                                <div class="m-dropdown__wrapper">
                                    <span class="m-dropdown__arrow m-dropdown__arrow--right m-dropdown__arrow--adjust"></span>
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
                                                        <a href="" class="m-nav__link">
                                                            <span class="m-nav__link-text">
                                                                Last Month
                                                            </span>
                                                        </a>
                                                    </li>
                                                    <li class="m-nav__item">
                                                        <a href="" class="m-nav__link">
                                                            <span class="m-nav__link-text">
                                                                Last Year
                                                            </span>
                                                        </a>
                                                    </li>
                                                    <li class="m-nav__item">
                                                        <a href="" class="m-nav__link">
                                                            <span class="m-nav__link-text">
                                                                All Time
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
                    <div class="row">
						<div id="chart-active-transactions"></div>
					</div>
				</div>
			</div>
		</div>
	    <!-- start::Active transactions graph -->

	    <!-- start::cancelled transactions graph -->
        <div class="col-4">
            <div class="m-portlet">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">Cancelled Transactions</h3>
                        </div>
                    </div>
                    <div class="m-portlet__head-tools">
                        <button class="btn btn-default btnNew" onClick="window.open('<?php echo site_url('reports/average_inventory');?>');">
                            SHOW TABULAR LIST
                        </button>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <div class="row">
						<div id="chart-cancelled-transactions"></div>
					</div>
				</div>
			</div>
		</div>
        <!-- end::cancelled transactions graph -->
	</div>

    <!-- start::Total transactions graph -->
  
    <div class='row'>
        <div class='col-6'>
            <div class='m-portlet'>
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">Receiving</h3>
                        </div>
                    </div>
                </div>
                <div class='m-portlet__body'>
                    <div class='form-group row'>
                        <div class="input-group input-group-sm mb-3 col-3">
                            <input type="search" id="receiveInput" class="form-control rounded" placeholder="Search" aria-label="Search" aria-describedby="search-addon" />
                        </div>
                        <div class="input-group input-group-sm mb-3 col-3">
                            <input type="text" name="daterange" class="form-control" id="receive_daterange" readonly="" placeholder="Select Daterange">
                        </div>
                    </div>
                    <table class='table' id='receiving1'>  
                        <thead>
                            <tr>
                                <th scope="col">Stock Code</th>
                                <th scope="col">Description</th>
                                <th scope="col">Total Receiving</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class='col-6'>
            <div class='m-portlet'>
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">Issuance</h3>
                        </div>
                    </div>
                </div>
                <div class='m-portlet__body'>
                    <div class='form-group row'>
                        <div class="input-group input-group-sm mb-3 col-3">
                            <input type="search" id="issuanceInput" class="form-control rounded" placeholder="Search" aria-label="Search2" aria-describedby="search-addon" />
                        </div>
                        <div class="input-group input-group-sm mb-3 col-3">
                            <input type="text" name="daterange" class="form-control" id="issuance_daterange" readonly="" placeholder="Select Daterange">
                        </div>
                    </div>
                    <table class='table' id='issuance1'>  
                        <thead>
                            <tr>
                                <th>Stock Code</th>
                                <th>Description</th>
                                <th>Total issuance</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    <!-- end::Total transactions graph -->
    <!-- here -->

    <div class="row mt-3">
        <div class="col-12">
            <div class="m-portlet">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">Inventory - Nearing Minimum Qty.</h3>
                        </div>
                    </div>
                    <div class="m-portlet__head-tools">
                        <button class="btn btn-default btnNew"
                                data-toggle="modal" data-target="#inventory-items-for-nearing-min-qty">
                            SHOW TABULAR LIST
                        </button>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <div class="row"
                         style="padding: 8px 0 16px;">
                        <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12"
                             style="padding-left: 76px;">
                            <div class="m-btn-group m-btn-group--pill btn-group btn-group-sm">
                                <button id="first-inv-nearing-min-qty" onclick="move('first', 'nearing min. qty.')"
                                        class="btn m-btn btn-default"
                                        style="padding-left: 16px;">First
                                </button>
                                <button id="prev-inv-nearing-min-qty" onclick="move('prev', 'nearing min. qty.')"
                                        class="btn m-btn btn-default">Previous
                                </button>
                                <input id="page-content-inv-nearing-min-qty"
                                       type="text" class="form-control text-center"
                                       readonly value="Loading..." style="text-transform: none;">
                                <button id="next-inv-nearing-min-qty" onclick="move('next', 'nearing min. qty.')"
                                        class="btn m-btn btn-default">Next
                                </button>
                                <button id="last-inv-nearing-min-qty" onclick="move('last', 'nearing min. qty.')"
                                        class="btn m-btn btn-default"
                                        style="padding-right: 16px;">Last
                                </button>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12"
                             style="padding-right: 62px;">
                            <div class="d-flex flex-row">
                                <div class="m-input-icon m-input-icon--left m-input-icon--right mr-2">
                                    <input type="search" class="form-control m-input m-input--pill"
                                           id="search-inventory-inv-nearing-min-qty"
                                           placeholder="Looking for an item? Search here...">
                                    <span class="m-input-icon__icon m-input-icon__icon--left">
                                        <span>
                                            <i class="fa fa-search"></i>
                                        </span>
                                    </span>
                                    <span class="m-input-icon__icon m-input-icon__icon--right d-none"
                                          id="clear-search-container-inv-nearing-min-qty">
                                        <span>
                                            <i class="fa fa-times" id="clear-search-inv-nearing-min-qty"></i>
                                        </span>
                                    </span>
                                </div>
                                <div class="flex-grow-0 flex-shrink-0">
                                    <button class="btn btn-success m-btn m-btn--icon m-btn--icon-only m-btn--pill"
                                            data-toggle="m-tooltip" data-original-title="Sort & Filter Options"
                                            data-skin="dark" data-delay='{"show": 300}'
                                            onclick="openAdvanceFilterModal('nearing min qty')">
                                        <i class="fa fa-cog"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="no-data-nearing-min-qty" class="mt-4">
                        <h4>
                            <i class="fa fa-line-chart"></i>
                            <span>No record to show.</span>
                        </h4>
                    </div>
                    <div id="inventory-chart-nearing-min-qty"></div>
                    <div class="legend-container-nearing-min-qty d-flex flex-row justify-content-center align-items-center"
                         style="margin-top: 32px;">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-3" id="scope-of-work">
        <div class="col-12">
            <div class="m-portlet">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">Inventory - Scope of Work</h3>
                        </div>
                    </div>
                    <div class="m-portlet__head-tools">
                        <div class="row justify-content-end">
                            <div class="col-md-4">
                                <select id="scope-tags" class="form-control"></select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-12">
                            <div class="m-scrollable m-scrollable--track m-scroller ps ps--active-y" data-scrollable="true" style="height: 250px; overflow: hidden;">
                                <div id="mCSB_3_container" class="mCSB_container" style="position: relative; top: 0px; left: 0px;" dir="ltr">
                                    <template v-if="!isEmpty(row)">
                                        <template v-for="(item, index) in row">
                                            <div class="mb-4">
                                                <h5 class="text-center"> <strong>SCOPE OF WORK:</strong> {{ index }} </h5>
                                                <template v-if="!isEmpty(item)">
                                                    <template v-for="(v, i) in item">
        
                                                        <div class="row mb-2">
                                                            <div class="col-md-8 offset-md-2">
                                                                <h6><strong>SUB OF SCOPE:</strong> {{ i }}</h6>
        
                                                                <template v-if="!isEmpty(v)">
                                                                    <template v-for="(vv, ii) in v">
                                                                        <div class="row mb-2 align-items-center">
                                                                            <div class="col-md-4 text-right">
                                                                                <h6 class="mb-0">{{ vv.text }}</h6>
                                                                            </div>
                                                                            <div class="col-md-7">
                                                                                <template v-if="vv.total_received_issued == '0' || vv.total_received_issued == '0.00'">
                                                                                    <div class="progress" style="height: 17px; display: block">
                                                                                        {{ vv.total_received_issued }}%
                                                                                    </div>
                                                                                </template>
                                                                                <template v-else>
                                                                                    <div class="progress" style="height: 17px">
                                                                                        <div class="progress-bar" :class="progressBg(vv.total_received_issued)" role="progressbar" style="height: 100%" :style="'width:' + vv.total_received_issued + '%'" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                                                                                            {{ vv.total_received_issued }}%
                                                                                        </div>
                                                                                    </div>
                                                                                </template>
                                                                            </div>
                                                                        </div>
                                                                    </template>
                                                                </template>
                                                            </div>
                                                        </div>
                                                    </template>
                                                </template>
                                            </div>
                                        </template>
                                    </template>
                                    <template v-else class="text-center">
                                        <div class="row justify-content-center align-items-center" style="height: 250px">
                                            <h3>NO DATA FOUND.</h3>
                                        </div>
                                    </template>
                                </div>
                                <div class="ps__rail-x" style="left: 0px; bottom: 0px;">
                                    <div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- <div class="row mt-3">
        <div class="col-12">
            <div class="m-portlet">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">Inventory - Nearing Minimum Qty.</h3>
                        </div>
                    </div>
                    <div class="m-portlet__head-tools">
                        <button class="btn btn-default btnNew"
                                data-toggle="modal" data-target="#inventory-items-for-nearing-min-qty">
                            SHOW TABULAR LIST
                        </button>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <div class="row"
                         style="padding: 8px 0 16px;">
                        <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12"
                             style="padding-left: 76px;">
                            <div class="m-btn-group m-btn-group--pill btn-group btn-group-sm">
                                <button id="first-inv-nearing-min-qty" onclick="move('first', 'nearing min. qty.')"
                                        class="btn m-btn btn-default"
                                        style="padding-left: 16px;">First
                                </button>
                                <button id="prev-inv-nearing-min-qty" onclick="move('prev', 'nearing min. qty.')"
                                        class="btn m-btn btn-default">Previous
                                </button>
                                <input id="page-content-inv-nearing-min-qty"
                                       type="text" class="form-control text-center"
                                       readonly value="Loading..." style="text-transform: none;">
                                <button id="next-inv-nearing-min-qty" onclick="move('next', 'nearing min. qty.')"
                                        class="btn m-btn btn-default">Next
                                </button>
                                <button id="last-inv-nearing-min-qty" onclick="move('last', 'nearing min. qty.')"
                                        class="btn m-btn btn-default"
                                        style="padding-right: 16px;">Last
                                </button>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12"
                             style="padding-right: 62px;">
                            <div class="d-flex flex-row">
                                <div class="m-input-icon m-input-icon--left m-input-icon--right mr-2">
                                    <input type="search" class="form-control m-input m-input--pill"
                                           id="search-inventory-inv-nearing-min-qty"
                                           placeholder="Looking for an item? Search here...">
                                    <span class="m-input-icon__icon m-input-icon__icon--left">
                                        <span>
                                            <i class="fa fa-search"></i>
                                        </span>
                                    </span>
                                    <span class="m-input-icon__icon m-input-icon__icon--right d-none"
                                          id="clear-search-container-inv-nearing-min-qty">
                                        <span>
                                            <i class="fa fa-times" id="clear-search-inv-nearing-min-qty"></i>
                                        </span>
                                    </span>
                                </div>
                                <div class="flex-grow-0 flex-shrink-0">
                                    <button class="btn btn-success m-btn m-btn--icon m-btn--icon-only m-btn--pill"
                                            data-toggle="m-tooltip" data-original-title="Sort & Filter Options"
                                            data-skin="dark" data-delay='{"show": 300}'
                                            onclick="openAdvanceFilterModal('nearing min qty')">
                                        <i class="fa fa-cog"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="no-data-nearing-min-qty" class="mt-4">
                        <h4>
                            <i class="fa fa-line-chart"></i>
                            <span>No record to show.</span>
                        </h4>
                    </div>
                    <div id="inventory-chart-nearing-min-qty"></div>
                    <div class="legend-container-nearing-min-qty d-flex flex-row justify-content-center align-items-center"
                         style="margin-top: 32px;">
                    </div>
                </div>
            </div>
        </div>
    </div> -->

    <!-- STORAGE LIFE GRAPH -->
    <div class="row mt-3">
        <div class="col-12">
            <div class="m-portlet">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">Inventory - STOCK STORAGE LIFE</h3>
                        </div>
                    </div>
                    <div class="m-portlet__head-tools">
                        <button class="btn btn-default btnNew" onclick="openModalForStockStorageLifeItems()">
                            SHOW TABULAR LIST
                        </button>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <div class="row"
                         style="padding: 8px 0 16px;">
                        <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12"
                             style="padding-left: 76px;">
                            <div class="m-btn-group m-btn-group--pill btn-group btn-group-sm">
                                <button id="first-inv-stock-storage-life" onclick="move('first', 'stock storage life')"
                                        class="btn m-btn btn-default"
                                        style="padding-left: 16px;">First
                                </button>
                                <button id="prev-inv-stock-storage-life" onclick="move('prev', 'stock storage life')"
                                        class="btn m-btn btn-default">Previous
                                </button>
                                <input id="page-content-inv-stock-storage-life"
                                       type="text" class="form-control text-center"
                                       readonly value="Loading..." style="text-transform: none;">
                                <button id="next-inv-stock-storage-life" onclick="move('next', 'stock storage life')"
                                        class="btn m-btn btn-default">Next
                                </button>
                                <button id="last-inv-stock-storage-life" onclick="move('last', 'stock storage life')"
                                        class="btn m-btn btn-default"
                                        style="padding-right: 16px;">Last
                                </button>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12"
                             style="padding-right: 62px;">
                            <div class="d-flex flex-row">
                                <div class="m-input-icon m-input-icon--left m-input-icon--right mr-2">
                                    <input type="search" class="form-control m-input m-input--pill"
                                           id="search-inventory-inv-stock-storage-life"
                                           placeholder="Looking for an item? Search here..." autocomplete="off">
                                    <span class="m-input-icon__icon m-input-icon__icon--left">
                                        <span>
                                            <i class="fa fa-search"></i>
                                        </span>
                                    </span>
                                    <span class="m-input-icon__icon m-input-icon__icon--right d-none"
                                          id="clear-search-container-inv-stock-storage-life">
                                        <span>
                                            <i class="fa fa-times" id="clear-search-inv-stock-storage-life"></i>
                                        </span>
                                    </span>
                                </div>
                                <div class="flex-grow-0 flex-shrink-0">
                                    <button class="btn btn-success m-btn m-btn--icon m-btn--icon-only m-btn--pill"
                                            data-toggle="m-tooltip" data-original-title="Sort & Filter Options"
                                            data-skin="dark" data-delay='{"show": 300}'
                                            onclick="openAdvanceFilterModal('stock storage life')">
                                        <i class="fa fa-cog"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="legend-container d-flex flex-row justify-content-center align-items-center"
                         style="margin-top: 16px; margin-bottom: 8px;">
                    </div>
                    <div id="inventory-chart-stock-storage-life"></div>
                </div>
            </div>
        </div>
    </div>
    <!-- END STORAGE LIFE GRAPH -->

    <!-- START GRAPH FOR MIN.QTY. SETTING -->
    <div class="row">
        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
            <div class="m-portlet">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">Inventory - Minimum Qty. Setting</h3>
                        </div>
                    </div>
                    <div class="m-portlet__head-tools">
                        <div class="m-dropdown m-dropdown--inline m-dropdown--arrow m-dropdown--align-right"
                             data-dropdown-toggle="click" aria-expanded="true">
                            <button class="m-dropdown__toggle btn btn-default dropdown-toggle btnNew">
                                SHOW TABULAR LIST
                            </button>
                            <div class="m-dropdown__wrapper">
                                <span class="m-dropdown__arrow m-dropdown__arrow--right"></span>
                                <div class="m-dropdown__inner">
                                    <div class="m-dropdown__body">
                                        <div class="m-dropdown__content">
                                            <ul class="m-nav">
                                                <li class="m-nav__item">
                                                    <a href="" class="m-nav__link"
                                                       onclick="openModalForMinQtySettingItemList(); return false;">
                                                        <span class="m-nav__link-text">
															W/ Minimum Qty. Items
														</span>
                                                    </a>
                                                </li>
                                                <li class="m-nav__item">
                                                    <a href="" class="m-nav__link"
                                                       onclick="openModalForMinQtySettingItemList(0); return false;">
                                                        <span class="m-nav__link-text">
															W/O Minimum Qty. Items
														</span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <div id="graph-min-qty-setting"></div>
                </div>
            </div>
        </div>
        <!-- END GRAPH FOR MIN.QTY SETTING -->

        <!-- START GRAPH FOR MAX.QTY. SETTING -->
        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
            <div class="m-portlet">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">Inventory - Maximum Qty. Setting</h3>
                        </div>
                    </div>
                    <div class="m-portlet__head-tools">
                        <div class="m-dropdown m-dropdown--inline m-dropdown--arrow m-dropdown--align-right"
                             data-dropdown-toggle="click" aria-expanded="true">
                            <button class="m-dropdown__toggle btn btn-default dropdown-toggle btnNew">
                                SHOW TABULAR LIST
                            </button>
                            <div class="m-dropdown__wrapper">
                                <span class="m-dropdown__arrow m-dropdown__arrow--right"></span>
                                <div class="m-dropdown__inner">
                                    <div class="m-dropdown__body">
                                        <div class="m-dropdown__content">
                                            <ul class="m-nav">
                                                <li class="m-nav__item">
                                                    <a href="" class="m-nav__link"
                                                       onclick="openModalForMaxQtySettingItemList(); return false;">
                                                        <span class="m-nav__link-text">
															W/ Maximum Qty. Items
														</span>
                                                    </a>
                                                </li>
                                                <li class="m-nav__item">
                                                    <a href="" class="m-nav__link"
                                                       onclick="openModalForMaxQtySettingItemList(0); return false;">
                                                        <span class="m-nav__link-text">
															W/O Maximum Qty. Items
														</span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <div id="graph-max-qty-setting"></div>
                </div>
            </div>
        </div>
        <!-- END GRAPH FOR MAX.QTY SETTING -->
    </div>

    <!-- START GRAPH FOR REORDER QTY. SETTING -->
    <div class="row">
        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
            <div class="m-portlet">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">Inventory - Reorder Qty. Setting</h3>
                        </div>
                    </div>
                    <div class="m-portlet__head-tools">
                        <div class="m-dropdown m-dropdown--inline m-dropdown--arrow m-dropdown--align-right"
                             data-dropdown-toggle="click" aria-expanded="true">
                            <button class="m-dropdown__toggle btn btn-default dropdown-toggle btnNew">
                                SHOW TABULAR LIST
                            </button>
                            <div class="m-dropdown__wrapper">
                                <span class="m-dropdown__arrow m-dropdown__arrow--right"></span>
                                <div class="m-dropdown__inner">
                                    <div class="m-dropdown__body">
                                        <div class="m-dropdown__content">
                                            <ul class="m-nav">
                                                <li class="m-nav__item">
                                                    <a href="" class="m-nav__link"
                                                       onclick="openModalForReorderQtySettingItemList(); return false;">
                                                        <span class="m-nav__link-text">
															W/ Reorder Qty. Items
														</span>
                                                    </a>
                                                </li>
                                                <li class="m-nav__item">
                                                    <a href="" class="m-nav__link"
                                                       onclick="openModalForReorderQtySettingItemList(0); return false;">
                                                        <span class="m-nav__link-text">
															W/O Reorder Qty. Items
														</span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <div id="graph-reorder-qty-setting"></div>
                </div>
            </div>
        </div>
        <!-- END GRAPH FOR REORDER QTY. SETTING -->

        <!-- START GRAPH FOR CRITICAL LEVEL PERCENTAGE SETTING -->
        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
            <div class="m-portlet">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">Inventory - Critical Level Setting</h3>
                        </div>
                    </div>
                    <div class="m-portlet__head-tools">
                        <div class="m-dropdown m-dropdown--inline m-dropdown--arrow m-dropdown--align-right"
                             data-dropdown-toggle="click" aria-expanded="true">
                            <button class="m-dropdown__toggle btn btn-default dropdown-toggle btnNew">
                                SHOW TABULAR LIST
                            </button>
                            <div class="m-dropdown__wrapper">
                                <span class="m-dropdown__arrow m-dropdown__arrow--right"></span>
                                <div class="m-dropdown__inner">
                                    <div class="m-dropdown__body">
                                        <div class="m-dropdown__content">
                                            <ul class="m-nav">
                                                <li class="m-nav__item">
                                                    <a href="" class="m-nav__link"
                                                       onclick="openModalForCriticalLevelPercentageSettingItemList(); return false;">
                                                        <span class="m-nav__link-text">
															W/ Critical Level % Items
														</span>
                                                    </a>
                                                </li>
                                                <li class="m-nav__item">
                                                    <a href="" class="m-nav__link"
                                                       onclick="openModalForCriticalLevelPercentageSettingItemList(0); return false;">
                                                        <span class="m-nav__link-text">
															W/O Critical Level % Items
														</span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <div id="graph-critical-level-setting"></div>
                </div>
            </div>
        </div>
        <!-- END GRAPH FOR CRITICAL LEVEL PERCENTAGE SETTING -->
    </div>

    <div class="row">
        <div class="col-md-6 col-lg-6">
            <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">RECEIVED ITEMS</h3>
                        </div>
                    </div>
                    <div class="m-portlet__head-tools">
                        <ul class="nav nav-pills nav-pills--brand m-nav-pills--align-right m-nav-pills--btn-pill m-nav-pills--btn-sm"
                            role="tablist">
                            <li class="nav-item m-tabs__item">
                                <a class="nav-link m-tabs__link active" data-toggle="tab"
                                   href="#m_widget_receiving_tab1_content" role="tab">
                                    Today
                                </a>
                            </li>
                            <li class="nav-item m-tabs__item">
                                <a class="nav-link m-tabs__link" data-toggle="tab"
                                   href="#m_widget_receiving_tab2_content" role="tab">
                                    Week
                                </a>
                            </li>
                            <li class="nav-item m-tabs__item">
                                <a class="nav-link m-tabs__link" data-toggle="tab"
                                   href="#m_widget_receiving_tab3_content" role="tab">
                                    Month
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div id="chartdiv"></div>
                <hr>
                <div class="m-portlet__body">
                    <div class="tab-content">
                        <div class="tab-pane active" id="m_widget_receiving_tab1_content">
                            <?php if (isset($received_today) && $received_today) : ?>
                                <div class="m-scrollable mCustomScrollbar _mCS_3 mCS-autoHide" data-scrollable="true"
                                     data-max-height="400">
                                    <?php foreach ($received_today as $item) : ?>
                                        <div class="m-widget2">
                                            <div class="m-widget2__item m-widget2__item--primary">
                                                <div class="m-widget2__checkbox">&nbsp;</div>
                                                <div class="m-widget2__desc">
                                                    <p class="m-widget2__text text-justify" style="margin: 0;">
                                                        An item <?php echo "{$item->sku} {$item->name}"; ?> has been
                                                        received from
                                                        <strong class="m--font-primary"><?php echo $item->supplier; ?></strong>
                                                        with REFERENCE # <?php echo $item->reference_no; ?>
                                                    </p>
                                                    <span class="m-widget2__user-name"><small><strong
                                                                    class="m--font-success"><?php echo $item->created_by; ?></strong></small></span>
                                                    <span class="m-widget2__user-created_date pull-right"><small><strong
                                                                    class="m--font-danger"><?php echo date("F d, Y h:i A", strtotime($item->created_at)); ?></strong></small></span>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else : ?>
                                <div class="m-alert m-alert--icon m-alert--icon-solid m-alert--outline alert alert-primary alert-dismissible fade show"
                                     role="alert">
                                    <div class="m-alert__icon">
                                        <i class="flaticon-exclamation-1"></i>
                                        <span></span>
                                    </div>
                                    <div class="m-alert__text">
                                        <strong>No Received Items!</strong> as of today
                                        (<?php echo date("F d, Y h:i A"); ?>)
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="tab-pane" id="m_widget_receiving_tab2_content">
                            <?php if (isset($received_weekly) && $received_weekly) : ?>
                                <div class="m-scrollable mCustomScrollbar _mCS_3 mCS-autoHide" data-scrollable="true"
                                     data-max-height="400">
                                    <?php foreach ($received_weekly as $item) : ?>
                                        <div class="m-widget2">
                                            <div class="m-widget2__item m-widget2__item--primary">
                                                <div class="m-widget2__checkbox">&nbsp;</div>
                                                <div class="m-widget2__desc">
                                                    <p class="m-widget2__text text-justify" style="margin: 0;">
                                                        An item <?php echo "{$item->sku} {$item->name}"; ?> has been
                                                        received from
                                                        <strong class="m--font-primary"><?php echo $item->supplier; ?></strong>
                                                        with REFERENCE # <?php echo $item->reference_no; ?>
                                                    </p>
                                                    <span class="m-widget2__user-name"><small><strong
                                                                    class="m--font-success"><?php echo $item->created_by; ?></strong></small></span>
                                                    <span class="m-widget2__user-created_date pull-right"><small><strong
                                                                    class="m--font-danger"><?php echo date("F d, Y h:i A", strtotime($item->created_at)); ?></strong></small></span>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else : ?>
                                <div class="m-alert m-alert--icon m-alert--icon-solid m-alert--outline alert alert-primary alert-dismissible fade show"
                                     role="alert">
                                    <div class="m-alert__icon">
                                        <i class="flaticon-exclamation-1"></i>
                                        <span></span>
                                    </div>
                                    <div class="m-alert__text">
                                        <strong>No Received Items!</strong> as of today
                                        (<?php echo date("F d, Y h:i A"); ?>)
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="tab-pane" id="m_widget_receiving_tab3_content">
                            <?php if (isset($received_monthly) && $received_monthly) : ?>
                                <div class="m-scrollable mCustomScrollbar _mCS_3 mCS-autoHide" data-scrollable="true"
                                     data-max-height="400">
                                    <?php foreach ($received_monthly as $item) : ?>
                                        <div class="m-widget2">
                                            <div class="m-widget2__item m-widget2__item--primary">
                                                <div class="m-widget2__checkbox">&nbsp;</div>
                                                <div class="m-widget2__desc">
                                                    <p class="m-widget2__text text-justify" style="margin: 0;">
                                                        An item <?php echo "{$item->sku} {$item->name}"; ?> has been
                                                        received from
                                                        <strong class="m--font-primary"><?php echo $item->supplier; ?></strong>
                                                        with REFERENCE # <?php echo $item->reference_no; ?>
                                                    </p>
                                                    <span class="m-widget2__user-name"><small><strong
                                                                    class="m--font-success"><?php echo $item->created_by; ?></strong></small></span>
                                                    <span class="m-widget2__user-created_date pull-right"><small><strong
                                                                    class="m--font-danger"><?php echo date("F d, Y h:i A", strtotime($item->created_at)); ?></strong></small></span>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else : ?>
                                <div class="m-alert m-alert--icon m-alert--icon-solid m-alert--outline alert alert-primary alert-dismissible fade show"
                                     role="alert">
                                    <div class="m-alert__icon">
                                        <i class="flaticon-exclamation-1"></i>
                                        <span></span>
                                    </div>
                                    <div class="m-alert__text">
                                        <strong>No Received Items!</strong> as of today
                                        (<?php echo date("F d, Y h:i A"); ?>)
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-6">
            <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">ISSUED ITEMS</h3>
                        </div>
                    </div>
                    <div class="m-portlet__head-tools">
                        <ul class="nav nav-pills nav-pills--brand m-nav-pills--align-right m-nav-pills--btn-pill m-nav-pills--btn-sm"
                            role="tablist">
                            <li class="nav-item m-tabs__item">
                                <a class="nav-link m-tabs__link active" data-toggle="tab"
                                   href="#m_widget_issuance_tab1_content" role="tab">
                                    Today
                                </a>
                            </li>
                            <li class="nav-item m-tabs__item">
                                <a class="nav-link m-tabs__link" data-toggle="tab"
                                   href="#m_widget_issuance_tab2_content" role="tab">
                                    Week
                                </a>
                            </li>
                            <li class="nav-item m-tabs__item">
                                <a class="nav-link m-tabs__link" data-toggle="tab"
                                   href="#m_widget_issuance_tab3_content" role="tab">
                                    Month
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div id="chart2div"></div>
                <hr>
                <div class="m-portlet__body">
                    <div class="tab-content">
                        <div class="tab-pane active" id="m_widget_issuance_tab1_content">
                            <?php if (isset($issued_today) && $issued_today) : ?>
                                <div class="m-scrollable mCustomScrollbar _mCS_3 mCS-autoHide" data-scrollable="true"
                                     data-max-height="400">
                                    <?php foreach ($issued_today as $item) : ?>
                                        <div class="m-widget2">
                                            <div class="m-widget2__item m-widget2__item--danger">
                                                <div class="m-widget2__checkbox">&nbsp;</div>
                                                <div class="m-widget2__desc">
                                                    <p class="m-widget2__text text-justify" style="margin: 0;">
                                                        An item <?php echo "{$item->sku} {$item->name}"; ?> has been
                                                        issued to
                                                        <strong class="m--font-primary"><?php echo $item->contractor; ?></strong>
                                                        with REFERENCE # <?php echo $item->reference_no; ?>
                                                    </p>
                                                    <span class="m-widget2__user-name"><small><strong
                                                                    class="m--font-success"><?php echo $item->created_by; ?></strong></small></span>
                                                    <span class="m-widget2__user-created_date pull-right"><small><strong
                                                                    class="m--font-danger"><?php echo date("F d, Y h:i A", strtotime($item->created_at)); ?></strong></small></span>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else : ?>
                                <div class="m-alert m-alert--icon m-alert--icon-solid m-alert--outline alert alert-danger alert-dismissible fade show"
                                     role="alert">
                                    <div class="m-alert__icon">
                                        <i class="flaticon-exclamation-1"></i>
                                        <span></span>
                                    </div>
                                    <div class="m-alert__text">
                                        <strong>No Issued Items!</strong> as of today
                                        (<?php echo date("F d, Y h:i A"); ?>)
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="tab-pane" id="m_widget_issuance_tab2_content">
                            <?php if (isset($issued_weekly) && $issued_weekly) : ?>
                                <div class="m-scrollable mCustomScrollbar _mCS_3 mCS-autoHide" data-scrollable="true"
                                     data-max-height="400">
                                    <?php foreach ($issued_weekly as $item) : ?>
                                        <div class="m-widget2">
                                            <div class="m-widget2__item m-widget2__item--danger">
                                                <div class="m-widget2__checkbox">&nbsp;</div>
                                                <div class="m-widget2__desc">
                                                    <p class="m-widget2__text text-justify" style="margin: 0;">
                                                        An item <?php echo "{$item->sku} {$item->name}"; ?> has been
                                                        issued to
                                                        <strong class="m--font-primary"><?php echo $item->contractor; ?></strong>
                                                        with REFERENCE # <?php echo $item->reference_no; ?>
                                                    </p>
                                                    <span class="m-widget2__user-name"><small><strong
                                                                    class="m--font-success"><?php echo $item->created_by; ?></strong></small></span>
                                                    <span class="m-widget2__user-created_date pull-right"><small><strong
                                                                    class="m--font-danger"><?php echo date("F d, Y h:i A", strtotime($item->created_at)); ?></strong></small></span>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else : ?>
                                <div class="m-alert m-alert--icon m-alert--icon-solid m-alert--outline alert alert-danger alert-dismissible fade show"
                                     role="alert">
                                    <div class="m-alert__icon">
                                        <i class="flaticon-exclamation-1"></i>
                                        <span></span>
                                    </div>
                                    <div class="m-alert__text">
                                        <strong>No Issued Items!</strong> as of today
                                        (<?php echo date("F d, Y h:i A"); ?>)
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="tab-pane" id="m_widget_issuance_tab3_content">
                            <?php if (isset($issued_monthly) && $issued_monthly) : ?>
                                <div class="m-scrollable mCustomScrollbar _mCS_3 mCS-autoHide" data-scrollable="true"
                                     data-max-height="400">
                                    <?php foreach ($issued_monthly as $item) : ?>
                                        <div class="m-widget2">
                                            <div class="m-widget2__item m-widget2__item--danger">
                                                <div class="m-widget2__checkbox">&nbsp;</div>
                                                <div class="m-widget2__desc">
                                                    <p class="m-widget2__text text-justify" style="margin: 0;">
                                                        An item <?php echo "{$item->sku} {$item->name}"; ?> has been
                                                        issued to
                                                        <strong class="m--font-primary"><?php echo $item->contractor; ?></strong>
                                                        with REFERENCE # <?php echo $item->reference_no; ?>
                                                    </p>
                                                    <span class="m-widget2__user-name"><small><strong
                                                                    class="m--font-success"><?php echo $item->created_by; ?></strong></small></span>
                                                    <span class="m-widget2__user-created_date pull-right"><small><strong
                                                                    class="m--font-danger"><?php echo date("F d, Y h:i A", strtotime($item->created_at)); ?></strong></small></span>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else : ?>
                                <div class="m-alert m-alert--icon m-alert--icon-solid m-alert--outline alert alert-danger alert-dismissible fade show"
                                     role="alert">
                                    <div class="m-alert__icon">
                                        <i class="flaticon-exclamation-1"></i>
                                        <span></span>
                                    </div>
                                    <div class="m-alert__text">
                                        <strong>No Issued Items!</strong> as of today
                                        (<?php echo date("F d, Y h:i A"); ?>)
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- start filter modal -->
    <?php $this->load->view('modals/inventory_filter_modal', $list, FALSE); ?>
    <!--  end filter modal -->

    <!-- items modal for min qty setting list -->
    <?php $this->load->view('modals/minimum_qty/inventory_items_with_min_qty', NULL, FALSE); ?>
    <?php $this->load->view('modals/minimum_qty/inventory_items_without_min_qty', NULL, FALSE); ?>
    <!-- items modal for min qty setting list -->

    <!-- items modal for max qty setting list -->
    <?php $this->load->view('modals/maximum_qty/inventory_items_with_max_qty', NULL, FALSE); ?>
    <?php $this->load->view('modals/maximum_qty/inventory_items_without_max_qty', NULL, FALSE); ?>
    <!-- items modal for max qty setting list -->

    <!-- items modal for reorder qty setting list -->
    <?php $this->load->view('modals/reorder_qty/inventory_items_with_reorder_qty', NULL, FALSE); ?>
    <?php $this->load->view('modals/reorder_qty/inventory_items_without_reorder_qty', NULL, FALSE); ?>
    <!-- items modal for reorder qty setting list -->

    <!-- items modal for critical level percentage setting list -->
    <?php $this->load->view('modals/critical_level_percentage/inventory_items_with_critical_level_percentage', NULL, FALSE); ?>
    <?php $this->load->view('modals/critical_level_percentage/inventory_items_without_critical_level_percentage', NULL, FALSE); ?>
    <!-- items modal for critical level percentage setting list -->

    <!-- items modal for stock storage life -->
    <?php $this->load->view('modals/inventory_items_for_stock_storage_life_modal', NULL, FALSE); ?>
    <!-- items modal for stock storage life -->

    <!-- items modal for nearing min. qty -->
    <?php $this->load->view('modals/inventory_items_for_nearing_min_qty_modal', NULL, FALSE); ?>
    <!-- items modal for nearing min. qty -->
</div>

<script src="<?= base_url('assets/js/dashboard/dashboard.js') ?>" type="text/javascript"></script>
