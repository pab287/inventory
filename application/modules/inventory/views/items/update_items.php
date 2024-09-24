<?php $actions = $this->core_layout->getCurrentActions(); ?>
<div class="m-content">
	<div class="row">
		<div class="col-lg-12">
			<!--begin::Portlet-->
			<div class="m-portlet m-portlet--mobile">
				<div class="m-portlet__head">
					<div class="m-portlet__head-caption">
						<div class="m-portlet__head-title">
							<h3 class="m-portlet__head-text">
								Inventory - Update Stock Item(s)
							</h3>
						</div>
					</div>
					<div class="m-portlet__head-tools">
						<ul class="m-portlet__nav">
							<li class="m-portlet__nav-item">
								<div class="btn-group m-btn-group" role="group">
									<button type="button"class="m-btn btn btn-secondary btnUpload" data-toggle="modal" data-target="#modal_fileupload">
										<i class="fa fa-upload"></i>
										Import
									</button>
								</div>
							</li>
						</ul>
					</div>
				</div>
				<div class="m-portlet__body">
					<table id="dt_invupdate" class="table table-bordered">
						<col width="30%">
						<col width="70%">
						<thead>
							<tr>
								<th>Code</th>
								<th>Name</th>
							</tr>
						</thead>
					</table>
				</div>
			</div>
		</div>
	</div>
	
	<div class="modal fade" id="modal_fileupload" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Upload</h5>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-md-4">
						<span class="btn btn-success fileinput-button">
							<i class="glyphicon glyphicon-plus"></i>
							<span>Select CSV File</span>
							<input id="fileupload" type="file" name="files[]" />
						</span>
					</div>
					<div class="col-md-8">
						<div id="progress" class="progress" style="display: none; margin: 2% 0%;">
							<div class="progress-bar progress-bar-success"></div>
						</div>
					</div>
				</div>
				<!-- The global progress bar -->
				<!-- The container for the uploaded files -->
				<br>
				<div class="row">
					<div class="col-md-12">
						<div id="files" class="files"></div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button class="btn btn-danger" data-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>
</div>
<script>
var dtUpdated = $("#dt_invupdate").DataTable({
	dom: '<"toolbar">frtlip',
	ordering: false,
	columns: [ 
		{ data: "sku"},
		{ data: "name" },
	],
});
$(function () {
    'use strict';
    var url = "<?php echo site_url("core/upload/update_stock_files"); ?>";
	
    $('#fileupload').fileupload({
        url: url,
        dataType: 'json',
        done: function (e, data) {
			var result = data.result;
			if(result.response){
				var a_count = result.added_count;
				
				$.each(result.files, function (index, file) {
					var uploadContent = "<p class='custom-row'><span>"+file.client_name+"</span>";
					
					if(typeof a_count !== "undefined"){
						uploadContent += "<span class='m-menu__link-badge pull-right' style='margin-left: 5px;'><span class='m-badge m-badge--info m-badge--wide'>Added Items Total "+a_count+"</span></span>";						
					}
					
					uploadContent += '<span class="m-menu__link-badge pull-right"><span class="m-badge m-badge--success m-badge--wide">uploaded</span></span></p>';
					
					
					$('<div/>').addClass("uploaded-file").html(uploadContent).appendTo('#files');
				});
				toastr.success(result.message);
				
				dtUpdated.clear();
				jQuery.each(result.dt_draw, function(i, v){
					dtUpdated.row.add(v);					
				});
				dtUpdated.draw();
			}else{
				toastr.error(result.message);
			}
			
        },
        progressall: function (e, data) {
			$("#progress").show();
            var progress = parseInt(data.loaded / data.total * 100, 10);
			var progressTotal = 0;
			
			var steps = setInterval(function(){
				progressTotal+=10;
				$('#progress .progress-bar').css('width', progressTotal + '%');
				if(progressTotal == 100){
					clearInterval(steps);
					progressTotal = 0;
					setTimeout(function(){
						$('#progress .progress-bar').css('width', progressTotal + '%');						
					}, 1500);
				}
			}, 10);
			
			if(progress == 100){
				setTimeout(function(){
					$("#progress").hide();					
				}, 1000);
			}
        }
    }).prop('disabled', !$.support.fileInput)
        .parent().addClass($.support.fileInput ? undefined : 'disabled');
});
</script>