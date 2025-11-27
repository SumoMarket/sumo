@extends('user.layouts.app')
@section('metas')
<title>Transactions</title>
@endsection
@section('containt')
<main>
	<div class="broker-wrap transactions-wrap">
		<div class="profile-inner">
			<h1> Transaction


			</h1>
		</div>
		<div class="broker-filters">
			<div class="broker-date">
				<form action="{{route('user.getTransactionCsv')}}" id="csvExportForm" method="post">
					@csrf
					<input type="text" name="daterange" value="">
					<input type="hidden" id="startDate" name="startDate" value='{{date("m/d/Y",strtotime("-3 months"))}}'>
					<input type="hidden" id="endDate" name="endDate" value='{{date("m/d/Y",strtotime("+1 days"))}}'>
				</form>
			</div>
			<div class="broker-download">
				<a href="javascript:void(0)" download="download" id="downloadCsv" onclick="downloadCsv()"><img src="images/download.png" alt="">Download</a>
			</div>
		</div>
		<div class="transactions-table table-responsive">
			<table id="transaction_list">
				<tr>
					<th>S. No.</th>
					<th>Deals</th>
					<th>Date & Time</th>
					<th style="width: 450px; text-align: left;">Description</th>
					<th>Status</th>
					<th>Quantity</th>
					<th>Amount</th>
				</tr>

			</table>
		</div>
	</div>
</main>

<!-- ========================================================================================== -->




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
			endDate: '{{date("m/d/Y",strtotime("+1 days"))}}'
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
			url: '{{route("user.getAllTransaction")}}',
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
					<th>Quantity</th>
					<th>Amount</th>
				</tr>
			`;
				if (res.status == 200) {
					if (res.data) {
						console.log('data', res.data);
						let resp = res.data;
						let x = 1;
						console.log('user_cart_item123', resp.user_cart_item);
						resp.user_cart_item.length ? resp.user_cart_item.map((item, index) => {
                            const file = item.image;
                            const fileExtension = file && typeof file === 'string' ? file.split('.').pop().toLowerCase() : null;
                            const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
                            const videoExtensions = ['mp4', 'webm', 'mov', 'avi', 'mkv'];
							trasaction_list += `
						<tr>
								<td>${x++}.</td>
								<td>${item.title}</td>
								<td>${(moment(item.updated_at)).format('DD-MM-YYYY H:s')}</td>
								<td>
									<div class="description-in">
										<div class="description-in-image">`;
                                            if (imageExtensions.includes(fileExtension)) {
                                                trasaction_list += `<img src="/broker/upload/images/${file}" alt="" style="max-width: 100%;object-fit: cover !important;">`;
                                            } else if (videoExtensions.includes(fileExtension)) {
                                                let thumbnailName = file.replace(/\.[^/.]+$/, ".jpg");
                                                // trasaction_list += `<img src="/broker/upload/video_thumbnails/${thumbnailName}" alt="" style="max-width: 100%;object-fit: cover !important;">`;
                                                trasaction_list += `<video controls style="max-width: 100%;height: 100%;">
                                                <source src="/broker/upload/videos/${file}" type="video/${fileExtension}">
                                                Your browser does not support the video tag.
                                            </video>`;
                                            } else {
                                                trasaction_list += `<img src="/dist/build/img/credit-card.png" alt="" style="max-width: 100%;">`;
                                            }
											// <img src="${item.image !=null ? '/broker/upload/images/'+item.image : '/dist/build/img/credit-card.png'}" alt="">
                                        trasaction_list += `</div>
										<div class="description-in-text">
											<p><b>${item.description}</b></p>
											<p>${item.is_deposit == 1 ?'Deposit From Bank account':'Debit from bank account '}</p>
										</div>
									</div>
								</td>
								<td>${item.is_paid == 1? 'Paid':'Unpaid'}</td>
								<td>${item.qty !== null ? item.qty : 0}</td>
								<td><b>${item.is_deposit == 1 ? '+' :'-'} ${!item.currency || item.currency=='USD'?'$':item.currency}${item.amount}</b></td>
							</tr>
						`;
						}) : trasaction_list += `<tr><td>Sorry, No transaction found.</td></tr>`;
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
		let endDate = '{{date("m/d/Y",strtotime("+1 days"))}}';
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

@endsection
