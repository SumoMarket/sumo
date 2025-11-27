<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http: //www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
	@include('broker.include.head')
		<title>Orders</title>
</head>
<body>
	<!-- SIDEBAR -->
	@include('broker.include.sidebar')
	@include('broker.include.tost')
	<section id="content">
		<!-- NAVBAR -->
		<nav>
			<i class='bx bx-menu'><i class="fal fa-bars"></i></i>
			<div class="admin-icon">
				<img src="images/notification.png" alt="">
			</div>
		</nav>

		<!-- NAVBAR -->
		<!-- MAIN -->
		<main>
			<div class="broker-wrap transactions-wrap">
				<div class="profile-inner">
					<h1>Transactions</h1>
				</div>
				<div class="broker-filters">
					<form action="{{route('broker.getOrderCsv')}}" id="csvExportForm" method="post">
						@csrf
						<input type="text" name="daterange" value="">
						<input type="hidden" id="startDate" name="startDate" value='{{date("m/d/Y",strtotime("-3 months"))}}'>
						<input type="hidden" id="endDate" name="endDate" value='{{date("m/d/Y")}}'>
					</form>
					<div class="broker-download">
						<a href="javascript:void" download="download" onclick="downloadCsv()"><img src="images/download.png" alt="">Download</a>
					</div>
				</div>
				<div class="transactions-table">
					<table id="transaction_list">
						<tr>
							<th>S. No.</th>
							<th>Deals</th>
							<th>Date & Time</th>
							<th>Description</th>
							<th>Status</th>
							<th>Amount</th>
						</tr>

					</table>
				</div>
			</div>
		</main>
		<!-- MAIN -->
	</section>
	<!-- CONTENT -->
	<!-- ADD-BANK-POPUP -->
	<div class="modal fade" id="add-bank" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<div class="modal-dialog modal-dialog-edit" role="document">
			<div class="modal-content clearfix">
				<div class="modal-heading">
					<button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					</button>
					<h1>Add Bank Details</h1>
				</div>
				<div class="modal-body">
					<div class="edit-in">
						<form>
							<div class="form-bg">
								<label for="">
									Bank Name
									<input class="edit-in_txt-2" type="text" value="Bank of America">
								</label>
								<label for="">
									Bank Account Number
									<input class="edit-in_txt-2" type="text" value="xxxx xxxx xxxx 1234">
								</label>
								<label for="">
									Routing No.
									<input class="edit-in_txt-2" type="text" value="081090">
								</label>
							</div>
							<input class="login-btn edit-in_btn" type="submit" value="Submit">
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- ADD-BANK-POPUP -->
	<!-- LOGOUT-POPUP -->
	<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<div class="modal-dialog" role="document">
			<div class="modal-content clearfix">
				<div class="modal-body">
					<div class="logout-in">
						<i class="fas fa-exclamation-triangle"></i>
						<h1>Logout</h1>
						<p>Do you want to Logout?</p>
						<form>
							<a href="dashboard-login.html" class="logout-in-btn logout-in-btn-red">Confirm</a>
							<a href="" type="button" class="logout-in-btn" data-dismiss="modal" aria-label="Close">Cancel</a>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- LOGOUT-POPUP -->
	<!-- JS -->
	@include('broker.include.footerjs')
	<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
	<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
	<script>
		$(document).ready(function() {
			// toastr.success('sdfgfdgfd');
			$('.loading').hide()
		})
	</script>
	<script>
		$(function() {
			$('input[name="daterange"]').daterangepicker({
				opens: 'right',
				startDate: '{{date("m/d/Y",strtotime("-3 months"))}}',
				endDate: '{{date("m/d/Y")}}'
			}, function(start, end, label) {
				// console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
				$('#startDate').val(start.format('MM/DD/YYYY'));
				$('#endDate').val(end.format('MM/DD/YYYY'));
				getTransaction(start, end)
			});
		});
	</script>

	<script>
		$(function() {
			$('input[name="daterange"]').daterangepicker({
				opens: 'right',
				startDate: '{{date("m/d/Y",strtotime("-3 months"))}}',
				endDate: '{{date("m/d/Y")}}'
			}, function(start, end, label) {
				// console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
				$('#startDate').val(start.format('MM/DD/YYYY'));
				$('#endDate').val(end.format('MM/DD/YYYY'));
				getTransaction(start, end)
			});
		});
	</script>

	<script>
		function downloadCsv() {
			$('#csvExportForm').submit();
		}
	</script>
	<script>
		function getTransaction(startDate, endDate) {
			$.ajaxSetup({
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				}
			});
			$('#transaction_list').empty();

			$.ajax({
				// cache: false,
				url: '{{route("broker.getAllOrders")}}',
				type: 'post',
				// contentType: 'application/json;charset=utf=8',
				dataType: 'json',
				data: JSON.stringify({
					startDate,
					endDate
				}), //form.serialize()
				processData: false,
				contentType: "application/json; charset=utf-8",
				success: function(res) {

					// console.log('responce',res);
					let trasaction_list = `
				<tr>
					<th>S. No.</th>
					<th>Deals</th>
					<th>Date & Time</th>
					<th>Description</th>
					<th>Status</th>
					<th>Amount</th>
				</tr>
			`;
					if (res.status == 200) {
						if (res.data) {
							//console.log('data',res.data);
							let resp = res.data;
							let x = 1;
							//console.log('user_cart_item',resp.user_cart_item);
							resp.user_cart_item.length ? resp.user_cart_item.map((item, index) => {
								trasaction_list += `
						<tr>
								<td>${x++}.</td>
								<td>${item.broker.broker_name}</td>									
								<td>${((moment(item.updated_at)).format('DD-MM-YYYY H:s'))}</td>
								<td>
									<div class="description-in">
										<div class="description-in-image">
											<img src="{{asset('broker/upload/images')}}/${item.product_image}" alt="">
										</div>
										<div class="description-in-text">
											<p><b>${item.product_name}</b></p>
											<p>Debit to Bank account</p>
										</div>
									</div>
								</td>
								<td>${item.is_paid == 1? 'Paid':'Unpaid'}</td>
								<td><b>+$${item.typcal_price *item.qty}</b></td>
							</tr>
						`;
							}) : trasaction_list += `<tr><td>data not found..!</td></tr>`;
							if (resp.user_cart_item.length == 0) {
								$('.broker-download').html(`<a href="javascript:void(0)" download="download" id="downloadCsv" ><img src="images/download.png" alt="" >Download</a>`);
							} else {
								$('.broker-download').html(`<a href="javascript:void(0)" download="download" id="downloadCsv" onclick="downloadCsv()"><img src="images/download.png" alt="" >Download</a>`);
							}
						}

						$('#transaction_list').html(trasaction_list)
						// toastr.success('success');
					} else {
						$.each(res.errors, function(field_name, error) {
							toastr.error(error);
							// $(document).find('[name='+field_name+']').after('<span class="text-strong text-danger">' +error+ '</span>');
						});
					}
				},
				error: function(result) {
					alert(result);
				}
			});
		}
	</script>
	<script>
		$(document).ready(function() {

			let startDate = '{{date("m/d/Y",strtotime("-3 months"))}}';
			let endDate = '{{date("m/d/Y")}}';
			getTransaction(startDate, endDate)

		})
	</script>
	<script>
		function getDateTimeFull(date) {
			var options = {
				weekday: 'long',
				year: 'numeric',
				month: 'long',
				day: 'numeric'
			};
			var today = new Date(date);
			console.log(today.toLocaleDateString("en-US", options));
			return today.toLocaleDateString("en-US", options) + ' ' + today.toLocaleTimeString('en-US', {
				hour12: false,
			});
		}
	</script>
</body>

</html>