<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http: //www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
	@include('broker.include.head')
	<title>transaction</title>
</head>

<body>
	<!-- SIDEBAR -->
	@include('broker.include.sidebar')
	@include('broker.include.tost')
	 <div class="loading" style="display:none;"></div>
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
					<div class="broker-date">
						<form action="{{route('broker.getTransactionCsv')}}" id="csvExportForm" method="post">
							@csrf
							<input type="text" name="daterange" value="">
							<input type="hidden" id="startDate" name="startDate" value='{{date("m/d/Y",strtotime("-1 months"))}}'>
							<input type="hidden" id="endDate" name="endDate" value='{{date("m/d/Y")}}'>
						</form>
					</div>
					<div class="broker-download">
						<a href="javascript:void" download="download" onclick="downloadCsv()"><img src="/broker/images/download.png" alt="">Download</a>
					</div>
				</div>
				<div class="transactions-table">
					<div class="table-responsive">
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
		 $(document).ready(function () {
    // If page is loaded directly (refresh/browser reload) -> show loader immediately
    $('.loading').removeAttr("style").show();

    // Hide loader once everything is fully loaded
    $(window).on('load', function () {
        $('.loading').fadeOut("slow");
    });

    // On menu click -> remove style and show loader immediately
    $(document).on('click', '#sidebar a[href]', function (e) {
        if (!$(this).attr("target")) { // ignore links with target="_blank"
            if (!$(this).attr("target") && !$(this).attr("data-toggle")) {
        $('.loading').removeAttr("style").show();
    }
        }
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
		$(function() {
			$('input[name="daterange"]').daterangepicker({
				opens: 'right',
				startDate: '{{date("m/d/Y",strtotime("-1 months"))}}',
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
				url: '{{route("broker.getAllTransaction")}}',
				type: 'post',
				// contentType: 'application/json;charset=utf=8',
				dataType: 'json',
				data: JSON.stringify({
					startDate,
					endDate
				}),
				//form.serialize()
				processData: false,
				contentType: "application/json; charset=utf-8",
				success: function(res) {

					console.log('responce', res);
					let trasaction_list = `
				<tr>
					<th>S. No.</th>
                    <th>User Name</th>
					<th>Deals</th>
					<th>Date & Time</th>
					<th>Description</th>
                    <th>Phone Number</th>
                    <th>Shipping Address</th>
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
								const file = item.image;
								const fileExtension = file && typeof file === 'string' ? file.split('.').pop().toLowerCase() : null;
								const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
								const videoExtensions = ['mp4', 'webm', 'mov', 'avi', 'mkv'];
								let address = item.addresses[0];
								trasaction_list += `
								<tr>
								<td>${x++}.</td>
								
                                <td>${address.full_name ? address.full_name  : '' }</td>
								<td>${item.title}</td>

								<td>${(moment(item.updated_at)).format('DD-MM-YYYY H:s')}</td>


								<td>
									<div class="description-in">
										<div class="description-in-image">`;
								if (imageExtensions.includes(fileExtension)) {
									trasaction_list += `<img src="/broker/upload/images/${file}" alt="" style="max-width: 100%;">`;
								} else if (videoExtensions.includes(fileExtension)) {
									// let thumbnailName = file.replace(/\.[^/.]+$/, ".jpg");
									// trasaction_list += `<img src="/broker/upload/video_thumbnails/${thumbnailName}" alt="" style="max-width: 100%;object-fit: cover;">`;
									trasaction_list += `<video controls style="max-width: 100%;height: 100%;">
                                                                <source src="/broker/upload/videos/${file}" type="video/${fileExtension}">
                                                                Your browser does not support the video tag.
                                                            </video>`;
								} else {
									trasaction_list += `<p>Unsupported file type.</p>`;
								}
								// <img src="${item.image !=null ? '/broker/upload/images/'+item.image : '/dist/build/img/empty.png'}" alt="">
								trasaction_list += `</div>
										<div class="description-in-text">
											<p><b>${item.description}</b></p>
											<p>${item.is_deposit == 1 ?'Deposit to Bank account':'Debit to Bank account'}</p>
										</div>
									</div>
								</td>
                                <td>+${address.phone_code}-${address.mobile}</td>
                                <td>${address.address},${address.city}-${address.zip_cide}</td>
								<td>${item.is_paid == 1? 'Paid':'Unpaid'}</td>
								<td><b>${item.is_deposit == 1 ? '+' :'-'}$${item.amount}</b></td>
							</tr>
						`;
							}) : trasaction_list += `<tr><td>data not found..!</td></tr>`;
							if (resp.user_cart_item.length == 0) {
								$('.broker-download').html(`<a href="javascript:void(0)" download="download" id="downloadCsv" ><img src="/broker/images/download.png" alt="" >Download</a>`);
							} else {
								$('.broker-download').html(`<a href="javascript:void(0)" download="download" id="downloadCsv" onclick="downloadCsv()"><img src="/broker/images/download.png" alt="" >Download</a>`);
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

			let startDate = '{{date("m/d/Y",strtotime("-1 months"))}}';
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
	 <style>
        /* Absolute Center Spinner */


        /* @media (max-width:1366px) { */

        .loading {

            position: fixed;

            z-index: 9999;

            height: 2em;

            width: 2em;

            overflow: show;

            margin: auto;

            top: 0;

            left: 0;

            bottom: 0;

            right: 0;

        }



        /* Transparent Overlay */

        .loading:before {

            content: '';

            display: block;

            position: fixed;

            top: 0;

            left: 0;

            width: 100%;

            height: 100%;

            background: radial-gradient(rgba(20, 20, 20, .8), rgba(0, 0, 0, .8));



            background: -webkit-radial-gradient(rgba(20, 20, 20, .8), rgba(0, 0, 0, .8));

        }



        /* :not(:required) hides these rules from IE9 and below */

        .loading:not(:required) {

            /* hide "loading..." text */

            font: 0/0 a;

            color: transparent;

            text-shadow: none;

            background-color: transparent;

            border: 0;

        }



        .loading:not(:required):after {

            content: '';

            display: block;

            font-size: 10px;

            width: 1em;

            height: 1em;

            margin-top: -0.5em;

            -webkit-animation: spinner 150ms infinite linear;

            -moz-animation: spinner 150ms infinite linear;

            -ms-animation: spinner 150ms infinite linear;

            -o-animation: spinner 150ms infinite linear;

            animation: spinner 150ms infinite linear;

            border-radius: 0.5em;

            -webkit-box-shadow: rgba(255, 255, 255, 0.75) 1.5em 0 0 0, rgba(255, 255, 255, 0.75) 1.1em 1.1em 0 0, rgba(255, 255, 255, 0.75) 0 1.5em 0 0, rgba(255, 255, 255, 0.75) -1.1em 1.1em 0 0, rgba(255, 255, 255, 0.75) -1.5em 0 0 0, rgba(255, 255, 255, 0.75) -1.1em -1.1em 0 0, rgba(255, 255, 255, 0.75) 0 -1.5em 0 0, rgba(255, 255, 255, 0.75) 1.1em -1.1em 0 0;

            box-shadow: rgba(255, 255, 255, 0.75) 1.5em 0 0 0, rgba(255, 255, 255, 0.75) 1.1em 1.1em 0 0, rgba(255, 255, 255, 0.75) 0 1.5em 0 0, rgba(255, 255, 255, 0.75) -1.1em 1.1em 0 0, rgba(255, 255, 255, 0.75) -1.5em 0 0 0, rgba(255, 255, 255, 0.75) -1.1em -1.1em 0 0, rgba(255, 255, 255, 0.75) 0 -1.5em 0 0, rgba(255, 255, 255, 0.75) 1.1em -1.1em 0 0;

        }



        /* Animation */



        @-webkit-keyframes spinner {

            0% {

                -webkit-transform: rotate(0deg);

                -moz-transform: rotate(0deg);

                -ms-transform: rotate(0deg);

                -o-transform: rotate(0deg);

                transform: rotate(0deg);

            }

            100% {

                -webkit-transform: rotate(360deg);

                -moz-transform: rotate(360deg);

                -ms-transform: rotate(360deg);

                -o-transform: rotate(360deg);

                transform: rotate(360deg);

            }

        }

        @-moz-keyframes spinner {

            0% {

                -webkit-transform: rotate(0deg);

                -moz-transform: rotate(0deg);

                -ms-transform: rotate(0deg);

                -o-transform: rotate(0deg);

                transform: rotate(0deg);

            }

            100% {

                -webkit-transform: rotate(360deg);

                -moz-transform: rotate(360deg);

                -ms-transform: rotate(360deg);

                -o-transform: rotate(360deg);

                transform: rotate(360deg);

            }

        }

        @-o-keyframes spinner {

            0% {

                -webkit-transform: rotate(0deg);

                -moz-transform: rotate(0deg);

                -ms-transform: rotate(0deg);

                -o-transform: rotate(0deg);

                transform: rotate(0deg);

            }

            100% {

                -webkit-transform: rotate(360deg);

                -moz-transform: rotate(360deg);

                -ms-transform: rotate(360deg);

                -o-transform: rotate(360deg);

                transform: rotate(360deg);

            }

        }

        @keyframes spinner {

            0% {

                -webkit-transform: rotate(0deg);

                -moz-transform: rotate(0deg);

                -ms-transform: rotate(0deg);

                -o-transform: rotate(0deg);

                transform: rotate(0deg);

            }

            100% {

                -webkit-transform: rotate(360deg);

                -moz-transform: rotate(360deg);

                -ms-transform: rotate(360deg);

                -o-transform: rotate(360deg);

                transform: rotate(360deg);

            }

        }

        /* } */

        .info-container {
            position: relative;
            display: inline-block;
            cursor: pointer;
        }

        .info-icon {
            /* color: #007bff; */
            font-size: 18px;
        }

        .tooltip {
            visibility: hidden;
            width: 240px;
            background-color: #333;
            color: #fff;
            text-align: left;
            border-radius: 6px;
            padding: 10px;
            position: absolute;
            z-index: 1;
            top: 130%;
            /* Below the icon */
            left: 50%;
            transform: translateX(-50%);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .info-container:hover .tooltip {
            visibility: visible;
            opacity: 1;
            width: max-content;
        }

    </style>
</body>

</html>