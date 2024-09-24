<style>
.dt-buttons {
    text-align: right;
    float: right;
    width: 50%;
    max-width: 50%;
}
.dataTables_length{
  max-width: 50%;
  width: 50%;
}
  </style>
<div class="m-content">
<div class="row">
<div class="col-lg-12">
            <!--begin::Portlet-->
            <div class="m-portlet m-portlet--mobile">
            <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">
                                RECEVING AND Issuance TOTAL Report
                            </h3>
                        </div>
                    </div>
                    <div class="m-portlet__head-tools">
                        <ul class="m-portlet__nav">
                            <li class="m-portlet__nav-item"></li>
                        </ul>
                    </div>
                </div>
                <div class="m-portlet__body">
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
<!-- ///////////// -->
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
    <th >Stock Code</th>
      <th >Description</th>
      <th >Total issuance</th>
    </tr>
  </thead>
  <tbody></tbody>
</table>
</div>
  </div>
  </div>



            </div>

            </div>
</div>
</div>
</div>
</div>


<script>

 // receive daterangepicker
    var fromDate1, toDate1;
    var receiveDateRange = $('#receive_daterange');
    receiveDateRange.daterangepicker({
        buttonClasses: 'm-btn btn',
        applyClass: 'btn-primary',
        cancelClass: 'btn-secondary',
        opens: "center",
        
        ranges: {
          'Today': [moment(), moment()],
          'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
          'Last 7 Days': [moment().subtract(6, 'days'), moment()],
          'Last 30 Days': [moment().subtract(29, 'days'), moment()],
          'Last Year': [moment().subtract(364, 'days'), moment()],
          'All Time': [moment('1999-01-01', 'YYYY-MM-DD'), moment()],
      },
        locale: {
            format: 'YYYY-MM-DD',
            cancelLabel: 'Clear'
             // Set the format as needed
        }
    });
    receiveDateRange.on('apply.daterangepicker', function (ev, picker) {
        fromDate1 = picker.startDate.format('YYYY-MM-DD');
        toDate1 = picker.endDate.format('YYYY-MM-DD');
        receiveitemsTable.ajax.reload();
    });
    receiveDateRange.on('cancel.daterangepicker', function (ev, picker) {
      $(this).val('');
      fromDate1 = ''; 
      toDate1 = '';
        receiveitemsTable.ajax.reload();
    });

    // <!-- start::Total Receiving transactions graph -->
    var typingTimer; //timer identifier
    var doneTypingInterval = 1000;
    var $receiveInput = $('#receiveInput');
    let inputVal = '';
    var receiveitemsTable = $('#receiving1').DataTable({
      "processing": true,
      "serverSide": true,
      "searching": false,

      ajax: {
        url:  base_url + "reports/get_total_receiving_perItem",
        type: 'post',
        dataType: 'JSON',  
        data: function(data) {
          data.search['value'] = inputVal;
          data.fromDate = fromDate1;
          data.toDate = toDate1;
        } 
      },
      columns: [
        { data: 'sku' },
        { data: 'name'},
        { data: 'total_quantity', className: 'text-right',},
    ],
    dom: 'lBfrtip',
    buttons: [
      {
			extend: 'excelHtml5',
            title: "<?php echo ucwords($items->site_name); ?>" + " Receiving Total Report" ,
            className: 'btnExcelAction',
		},
    {
      extend: 'pdfHtml5',
      title: " <?php echo ucwords($items->site_name); ?>" + " Receiving Total Report" ,
      className: 'btnPdfAction',
      orientation: 'portrait',
      pageSize: 'LEGAL',
      customize: function (doc) {
        doc.content[1].table.widths = Array(doc.content[1].table.body[0].length + 1).join('*').split('');
        doc.defaultStyle.alignment = 'center';
      }
    }
     // Add the buttons you want to include
  ],		initComplete: function (settings, json) {
      $(".btnPdfAction").addClass("btn m-btn--square btn-warning text-white");
			$(".btnExcelAction").addClass("btn m-btn--square btn-info text-white");
		}
    });
    $receiveInput.on('keyup', function() {
      clearTimeout(typingTimer);
      typingTimer = setTimeout(doneTyping1, doneTypingInterval);
    });
    $receiveInput.on('keydown', function() {
      clearTimeout(typingTimer);
    });
    function doneTyping1() {
      inputVal = $receiveInput.val();
      receiveitemsTable.ajax.reload();
    }



    // <!-- end::Total receiving transactions graph -->
    // issuance daterangepicker
    var fromDate2, toDate2;
    var issuanceDateRange = $('#issuance_daterange');
    issuanceDateRange.daterangepicker({
      buttonClasses: 'm-btn btn',
      applyClass: 'btn-primary',
      cancelClass: 'btn-secondary',
      opens: "center",
      ranges: {
        'Today': [moment(), moment()],
        'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
        'Last 7 Days': [moment().subtract(6, 'days'), moment()],
        'Last 30 Days': [moment().subtract(29, 'days'), moment()],
        'Last Year': [moment().subtract(364, 'days'), moment()],
        'All Time': [moment('1999-01-01', 'YYYY-MM-DD'), moment()],
    },
      locale: {
        format: 'YYYY-MM-DD',
        cancelLabel: 'Clear' // Set the format as needed
    }
  });

  issuanceDateRange.on('apply.daterangepicker', function (ev, picker) {
      fromDate2 = picker.startDate.format('YYYY-MM-DD');
      toDate2 = picker.endDate.format('YYYY-MM-DD');
      issuanceitemsTable.ajax.reload();
    });
    issuanceDateRange.on('cancel.daterangepicker', function (ev, picker) {
      $(this).val('');
      fromDate2 = ''; 
      toDate2 = '';
      issuanceitemsTable.ajax.reload();
    });

        // <!-- start::Total issuance transactions graph -->
        var $issuanceInput = $('#issuanceInput');
        var issuanceitemsTable = $('#issuance1').DataTable({
          "processing": true,
          "serverSide": true,
          "searching": false,
          ajax: {
            url:  base_url + "reports/get_total_issuance_perItem" ,
            type: 'post',
            dataType: 'JSON',
            data: function(data) {
            data.search['value'] = inputVal;
            data.fromDate = fromDate2;
            data.toDate = toDate2;
            
          }, 
          },
          columns: [
            { data: 'sku' },
            { data: 'name'},
            { data: 'total_quantity', className: 'text-right',},
        ],
        dom: 'lBfrtip',
    buttons: [
      {
			extend: 'excelHtml5',
            title: "<?php echo $items->site_name; ?>"+" Issuance Total Report" ,
            className: 'btnExcelAction',

		},
    {
      extend: 'pdfHtml5',
      title: "<?php echo $items->site_name; ?>"+" Issuance Total Report" ,
      className: 'btnPdfAction',
      orientation: 'portrait',
      pageSize: 'LEGAL',
      customize: function (doc) {
        doc.content[1].table.widths = Array(doc.content[1].table.body[0].length + 1).join('*').split('');
        doc.defaultStyle.alignment = 'center';
      }
    }
     // Add the buttons you want to include
  ],		initComplete: function (settings, json) {

		}
        });
        $issuanceInput.on('keyup', function() {
          clearTimeout(typingTimer);
          typingTimer = setTimeout(doneTyping2, doneTypingInterval);
        });
        $issuanceInput.on('keydown', function() {
          clearTimeout(typingTimer);
        });
        function doneTyping2() {
          inputVal = $issuanceInput.val();
          issuanceitemsTable.ajax.reload();
        }
        // <!-- end::Total transactions graph -->
</script>