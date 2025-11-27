<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http: //www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, user-scalable=no">
	<title>Deal Management</title>
	@include('admin.include.header')
	<!-- CSS -->
</head>

<body>
	<!-- SIDEBAR -->
	@include('admin.include.sidebar')
	<!-- SIDEBAR -->
	<!-- CONTENT -->
	<section id="content">
		<meta name="csrf-token" content="{{ csrf_token() }}">
		<!-- NAVBAR -->
		<nav>
			<i class='bx bx-menu'><i class="fal fa-bars"></i></i>
			<div class="influ-search">
			</div>
			<div class="admin-icon">
				<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" id="Layer_1" x="0px" y="0px" viewBox="0 0 122.88 122.88" style="enable-background:new 0 0 122.88 122.88" xml:space="preserve">
					<g>
						<path d="M61.44,0c8.32,0,16.25,1.66,23.5,4.66l0.11,0.05c7.47,3.11,14.2,7.66,19.83,13.3l0,0c5.66,5.65,10.22,12.42,13.34,19.95 c3.01,7.24,4.66,15.18,4.66,23.49c0,8.32-1.66,16.25-4.66,23.5l-0.05,0.11c-3.12,7.47-7.66,14.2-13.3,19.83l0,0 c-5.65,5.66-12.42,10.22-19.95,13.34c-7.24,3.01-15.18,4.66-23.49,4.66c-8.31,0-16.25-1.66-23.5-4.66l-0.11-0.05 c-7.47-3.11-14.2-7.66-19.83-13.29L18,104.87C12.34,99.21,7.78,92.45,4.66,84.94C1.66,77.69,0,69.76,0,61.44s1.66-16.25,4.66-23.5 l0.05-0.11c3.11-7.47,7.66-14.2,13.29-19.83L18.01,18c5.66-5.66,12.42-10.22,19.94-13.34C45.19,1.66,53.12,0,61.44,0L61.44,0z M16.99,94.47l0.24-0.14c5.9-3.29,21.26-4.38,27.64-8.83c0.47-0.7,0.97-1.72,1.46-2.83c0.73-1.67,1.4-3.5,1.82-4.74 c-1.78-2.1-3.31-4.47-4.77-6.8l-4.83-7.69c-1.76-2.64-2.68-5.04-2.74-7.02c-0.03-0.93,0.13-1.77,0.48-2.52 c0.36-0.78,0.91-1.43,1.66-1.93c0.35-0.24,0.74-0.44,1.17-0.59c-0.32-4.17-0.43-9.42-0.23-13.82c0.1-1.04,0.31-2.09,0.59-3.13 c1.24-4.41,4.33-7.96,8.16-10.4c2.11-1.35,4.43-2.36,6.84-3.04c1.54-0.44-1.31-5.34,0.28-5.51c7.67-0.79,20.08,6.22,25.44,12.01 c2.68,2.9,4.37,6.75,4.73,11.84l-0.3,12.54l0,0c1.34,0.41,2.2,1.26,2.54,2.63c0.39,1.53-0.03,3.67-1.33,6.6l0,0 c-0.02,0.05-0.05,0.11-0.08,0.16l-5.51,9.07c-2.02,3.33-4.08,6.68-6.75,9.31C73.75,80,74,80.35,74.24,80.7 c1.09,1.6,2.19,3.2,3.6,4.63c0.05,0.05,0.09,0.1,0.12,0.15c6.34,4.48,21.77,5.57,27.69,8.87l0.24,0.14 c6.87-9.22,10.93-20.65,10.93-33.03c0-15.29-6.2-29.14-16.22-39.15c-10-10.03-23.85-16.23-39.14-16.23 c-15.29,0-29.14,6.2-39.15,16.22C12.27,32.3,6.07,46.15,6.07,61.44C6.07,73.82,10.13,85.25,16.99,94.47L16.99,94.47L16.99,94.47z" />
					</g>
				</svg>
				Admin
			</div>
		</nav>
		<!-- NAVBAR -->

		<!-- MAIN -->
		<main>

			<div class="influ-strip-2">

				<div class="influ-search" style="flex-basis: 40%;">

					<form>

						<label for="">

							<input type="text" id="deal_manage_search" placeholder="Search by name, broker name etc.">

							<button><img src="admin/images/search.png" alt=""></button>

						</label>

					</form>

				</div>

				<div class="influ-btns transcat-btn">
					<form action="" class="filter_signup w-auto" style="margin-left: 10px;" method="get">

						<input type="text" id="signup_date_5" class="date-range" autocomplete="off" value="{{ request()->get('daterange') != null ? request()->get('daterange') : '' }}" name="daterange" placeholder="Start Date">

						<input type="text" id="signup_date_6" style="margin-left: 10px;" class="date-range" autocomplete="off" value="{{ request()->get('daterange_2') != null ? request()->get('daterange_2') : '' }}" name="daterange_2" placeholder="Expiration Date">

					</form>
					<form action="{{route('deal_manage_export_csv')}}" id="deal_manage_fillter" method="post" class="w-auto">

						<div class="quotes">

							<input type="hidden" name="searchkey_for_csv" id="searchkey_for_csv">

							<div id="dropdown-btn-4" class="dropdown-btn">Status <i class="far fa-chevron-down"></i></div>

							<div id="dropdown-3" class="dropdown" style="display: none">

								<div class="quotes-list">

									<div id="search-value-4" class="search-value">

										<label class="influ-btns-label"><input type="checkbox" name="status[]" value="0">Ongoing</label>

									</div>

									<div id="search-value-4" class="search-value">

										<label class="influ-btns-label"><input type="checkbox" name="status[]" value="1">Completed</label>

									</div>

								</div>

							</div>

						</div>

					</form>

					<form action="{{route('deal_manage_export_csv')}}" id="deal_manage_fillter" method="post" class="w-auto">

						@csrf

						<button type="submit" class="influ-btn">Export CSV <img src="admin/images/export.png" alt=""></button>

					</form>

				</div>

			</div>

			<div class="influ-table">

				<div id="table-responsive-1" class="table-responsive">

					<table>

						<tbody id="valuee">

							<tr>
								<th>S. No.</th>
								<th>Name of Deal</th>
								<th>Buyer Name</th>
								<th style="width: 500px;">Description</th>
								<th>Image/Video</th>
								<th>Category</th>
								<th>Sub-Category</th>
								<th>Broker Name</th>
								<th>Creation Date</th>
								<th>Start Date</th>
								<th>Expiration Date</th>
								<th>Total Buyer Of Commitment</th>
								<th>Total Commitment</th>
								<th>Currency</th>
								<th>Quantity</th>
								<th>Typical Price</th>
								<th>Selling Price</th>
								<th>Transport Cost</th>
								<th>Insurance Cost</th>
								<th>Total Amount</th>
								<th>Payment Time</th>
								<th>Deal ID</th>
								<th>Status</th>
								<th>Action</th>

							</tr>
							@foreach($orders as $index=>$val)

							<tr>


								<td>{{$index + $orders->firstItem()}}.</td>
								<td>
									@if($val->product && $val->product->slug)
									<a href="{{ route('deal-detail', ['slug' => $val->product->slug, 'id' => base64_encode($val->product_id)]) }}">
										{{ $val->product_name }}
									</a>
									@else
									{{ $val->product_name ?? 'N/A' }} <!-- Fallback text if product or slug is missing -->
									@endif
								</td>
								<td>
									{{ $val->user->first_name ?? '' }} {{ $val->user->last_name ?? '' }}
								</td>
								<td style="width: 500px;">
									{{ $val->product->product_description ?? 'N/A' }}
								</td>
                                @php
                                    $file = $val->product_image;
                                    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                    $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
                                    $videoExtensions = ['mp4', 'webm', 'mov', 'avi', 'mkv'];
                                @endphp

                                <td>
                                    @if(in_array($extension, $imageExtensions))
                                        <img width="100" src="{{ asset('broker/upload/images/' . $file) }}" alt="">
                                    @elseif(in_array($extension, $videoExtensions))
                                        <video width="100" controls poster="{{ asset('broker/upload/video_thumbnails/' . pathinfo($file, PATHINFO_FILENAME) . '.jpg') }}">
                                            <source src="{{ asset('broker/upload/videos/' . $file) }}" type="video/{{ $extension }}">
                                            Your browser does not support the video tag.
                                        </video>
                                    @else
                                        <span>Unsupported file type</span>
                                    @endif
                                </td>
								{{-- <td>
									<img width="100" src="{{ asset('broker/upload/images/'.$val->product_image) }}" alt="">
								</td> --}}
								<td>
									{{ !empty($val->product->category) ? $val->product->category->category_name : 'N/A' }}
								</td>
								<td>
									{{ !empty($val->product->subcategory) ? $val->product->subcategory->subcategory_name : 'N/A' }}
								</td>
								<td>
									{{ !empty($val->broker->broker_name) ? $val->broker->broker_name : 'N/A' }}
								</td>
								<td>
									@if($val->product && $val->product->created_at)
									{{ date("d-m-Y", strtotime($val->product->created_at)) }}
									@else
									N/A
									@endif
								</td>
								<td>
									@if($val->product && $val->product->created_at)
									{{ date("d-m-Y", strtotime($val->product->created_at)) }}
									@else
									N/A
									@endif
								</td>
								<td>
									@if($val->product && $val->product->expiry_date)
									{{ date("d-m-Y", strtotime($val->product->expiry_date)) }}
									@else
									N/A
									@endif
								</td>
								<td>{{ $val->qty ?? 'N/A' }}</td>
								<td>{{ $val->product->product_deals_count ?? 'N/A' }}</td>
								<td>{{ $val->currency_symbol }}</td>
								<td>{{ $val->qty ?? 'N/A' }}</td>
								<td>{{ $val->typcal_price ?? 'N/A' }}</td>
								<td>{{ $val->selling_price ?? 'N/A' }}</td>
								<td>{{ $val->transport_cost ?? 'N/A' }}</td>
								<td>{{ $val->insurance_cost ?? 'N/A' }}</td>
								<td>{{ $val->total ?? 'N/A' }}</td>



								<td>
									@if($val->product && $val->product->created_at)
									{{ date("h:i:s A", strtotime($val->product->created_at)) }}
									@else
									N/A
									@endif
								</td>
								<td>
									{{ !empty($val->broker->id) ? $val->broker->id : 'N/A' }}
								</td>
								<td>{{ $val->is_paid == 1 ? 'Completed' : 'Ongoing' }}</td>





								<td class="active-btn">
									@if($val->status =='1')
									<a href="/deactive_broker/{{$val->id}}"><img src="admin/images/remove.png" alt=""></a>
									@else
									<a href="/active_broker/{{$val->id}}"><img src="admin/images/disable.png" alt=""></a>
									@endif
									<a href="" id="{{$val->id}}" data-toggle="modal" class="show-modal  delete-data" data-target="#delete-data">
										<img src="admin/images/trash.png" alt="">
									</a>
								</td>
							</tr>
							@endforeach

						</tbody>
					</table>

				</div>
				{{ $orders->links('paginate.theam') }}
			</div>
		</main>
	</section>
	<!-- CONTENT -->
	<!-- LOGOUT-POPUP -->
	<div class="modal fade" id="logout-pop" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">

		<div class="modal-dialog" role="document">

			<div class="modal-content clearfix">

				<div class="modal-body">

					<div class="logout-in">

						<img src="admin/images/logout.png" alt="">

						<p>Are you sure you want to logout?</p>

						<form>

							<a href="" type="button" class="logout-in-btn logout-in-btn-red" data-dismiss="modal" aria-label="Close">Cancel</a>

							<a href="/logout" class="logout-in-btn-2">Logout</a>

						</form>

					</div>

				</div>

			</div>

		</div>

	</div>

	<!-- LOGOUT-POPUP -->

	<!-- EDIT-POPUP -->

	<div class="modal fade" id="myModal-2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">

		<div class="modal-dialog modal-dialog-edit" role="document">

			<div class="modal-content clearfix">

				<div class="modal-heading">

					<button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

						<span aria-hidden="true">×</span>

					</button>

					<h1>Edit</h1>

				</div>

				<div class="modal-body">

					<div class="edit-in">

						<form>

							<input class="edit-in_txt-2" type="text" placeholder="Carrier">

							<input class="edit-in_txt-2" type="text" placeholder="Plan Name">

							<input class="edit-in_txt-2" type="text" placeholder="HSA Provider">

							<label class="edit-in_txt-2 add-more-plan">

								Attachment

								<img src="images/pdf-icon.png" alt="">

								<input class="edit-in_txt-4" style="height: 40px; display: none;" title="Upload Attachment" type="file">

							</label>

							<input class="login-btn edit-in_btn" type="submit" value="Update">

						</form>

					</div>

				</div>

			</div>

		</div>

	</div>

	<!-- EDIT-POPUP -->

	<!-- INVITE-USERS-POPUP -->

	<div class="modal fade" id="myModal-3" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">

		<div class="modal-dialog modal-dialog-edit" role="document">

			<div class="modal-content clearfix">

				<div class="modal-heading">

					<button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

						<span aria-hidden="true">×</span>

					</button>

					<h1>Invite Users</h1>

				</div>

				<div class="modal-body">

					<div class="edit-in">

						<form>

							<input class="edit-in_txt" type="text" placeholder="First Name*">

							<input class="edit-in_txt" type="text" placeholder="Last Name*">

							<input class="edit-in_txt" type="text" placeholder="Email*">

							<input class="edit-in_txt" type="text" placeholder="Carrier*">

							<input class="edit-in_txt" type="text" placeholder="Employer*">

							<input class="edit-in_txt" type="text" placeholder="Employee ID*">

							<input class="edit-in_txt" type="text" placeholder="Employment Status*">

							<input class="edit-in_txt" type="text" placeholder="Plan*">

							<label class="edit-in_txt"><i class="fal fa-calendar"></i>

								<input type="text" id="datepicker" placeholder="Start Date*" class="datepicker">

							</label>

							<label class="edit-in_txt"><i class="fal fa-calendar"></i>

								<input type="text" id="datepicker-2" placeholder="Renewal Date*" class="datepicker">

							</label>

							<input class="login-btn edit-in_btn" type="submit" value="Invite">

							<a type="button" class="show-modal" data-toggle="modal" data-target="#myModal-4">Invite Multiple Users?</a>

						</form>

					</div>

				</div>

			</div>

		</div>

	</div>

	<!-- INVITE-USERS-POPUP -->

	<!-- INVITE-MULTIPLE-USERS-POPUP -->

	<div class="modal fade" id="myModal-4" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">

		<div class="modal-dialog modal-dialog-edit" role="document">

			<div class="modal-content clearfix">

				<div class="modal-heading">

					<button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

						<span aria-hidden="true">×</span>

					</button>

					<h1>Invite Multiple Users</h1>

				</div>

				<div class="modal-body">

					<div class="edit-in-2">

						<form>

							<label class="add-more-plan">

								Import via CSV*

								<img src="admin/images/import.png" alt="">

								<input class="edit-in_txt-4" style="height: 40px; display: none;" title="Upload Attachment" type="file">

							</label>

							<a href="#">Sample CSV Export</a>

							<input class="login-btn edit-in_btn" type="submit" value="Invite">

						</form>

					</div>

				</div>

			</div>

		</div>

	</div>
	<!-- INVITE-MULTIPLE-USERS-POPUP -->
	<!-- ADD-PLAN-POPUP -->
	<div class="modal fade" id="myModal-6" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<div class="modal-dialog modal-dialog-edit" role="document">
			<div class="modal-content clearfix">
				<div class="modal-heading">
					<button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					</button>
					<h1>Add Plan</h1>
				</div>
				<div class="modal-body">
					<div class="edit-in-4">
						<form>
							<label>
								Carrier
								<input class="edit-in_txt" type="text">
							</label>
							<label>
								Plan Name
								<input class="edit-in_txt" type="text">
							</label>
							<label>
								HSA Provider
								<input class="edit-in_txt" type="text">
							</label>
							<label style="width: 100%;">
								Upload Attachment
								<img src="admin/images/cloud-upload.png" alt="">
								<input class="edit-in_txt-4" title="Upload Attachment" type="file">
							</label>
							<input class="login-btn edit-in_btn" type="submit" value="Save">
							<a type="button" class="show-modal" data-toggle="modal" data-target="#myModal-7">Add Multiple Plans?</a>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- ADD-PLAN-POPUP -->

	<!-- ADD-MULTIPLE-PLAN-POPUP -->

	<div class="modal fade" id="myModal-7" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">

		<div class="modal-dialog modal-dialog-edit" role="document">

			<div class="modal-content clearfix">

				<div class="modal-heading">

					<button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

						<span aria-hidden="true">×</span>

					</button>

					<h1>Add Multiple Plans</h1>

				</div>

				<div class="modal-body">

					<div class="edit-in-2">

						<form>

							<label class="add-more-plan">

								Import Plans via CSV

								<img src="admin/images/import.png" alt="">

								<input class="edit-in_txt-4" style="height: 40px; display: none;" title="Upload Attachment" type="file">

							</label>

							<a href="#">Sample CSV Export</a>

							<input class="login-btn edit-in_btn" type="submit" value="Add Plan">

						</form>

					</div>

				</div>

			</div>

		</div>

	</div>

	<!-- ADD-MULTIPLE-PLAN-POPUP -->

	<!-- SUSPEND-USER-POPUP -->

	<div class="modal fade" id="myModal-13" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">

		<div class="modal-dialog modal-dialog-edit" role="document">

			<div class="modal-content clearfix">

				<div class="modal-heading">

					<button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

						<span aria-hidden="true">×</span>

					</button>

					<h1>Suspend User</h1>

				</div>

				<div class="modal-body">

					<div class="logout-in">

						<p>Please confirm you want to suspend the access of the selected user to ful.</p>

						<form>

							<a type="button" class="show-modal logout-in-btn logout-in-btn-red" data-toggle="modal" data-target="#myModal-14">Confirm</a>

							<a href="" type="button" class="logout-in-btn" data-dismiss="modal" aria-label="Close">Cancel</a>

						</form>

					</div>

				</div>

			</div>

		</div>

	</div>

	<!-- SUSPEND-USER-POPUP -->

	<!-- SUSPEND-SUCCESS-POPUP -->

	<div class="modal fade" id="myModal-14" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">

		<div class="modal-dialog modal-dialog-edit" role="document">

			<div class="modal-content clearfix">

				<div class="modal-heading">

					<button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

						<span aria-hidden="true">×</span>

					</button>

					<!-- <h1>Add Category</h1> -->

				</div>

				<div class="modal-body">

					<div class="logout-in">

						<h1>Success!</h1>

						<p>The selected user is suspended from ful.</p>

						<form>

							<a type="button" class="logout-in-btn logout-in-btn-red" data-dismiss="modal" aria-label="Close">Ok</a>

						</form>

					</div>

				</div>

			</div>

		</div>

	</div>

	@include('admin.include.footer')

	<!-- DATEPICKER -->

	<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>

	<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

	<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />



	<script>
		$(function() {

			$('input[name="daterange"]').daterangepicker({

				opens: 'left',

				autoUpdateInput: false,

			}, function(start, end, label) {

				let date = start.format('MM/DD/YYYY') + '-' + end.format('MM/DD/YYYY')

				$('#signup_date_5').val(date);

			});

		});
	</script>

	<script>
		$(document).on("click", ".applyBtn", function() {



			$(".filter_signup").submit();

		});
	</script>



	<script>
		$(function() {

			$('input[name="daterange_2"]').daterangepicker({

				opens: 'left',

				autoUpdateInput: false,

			}, function(start, end, label) {

				let date = start.format('MM/DD/YYYY') + '-' + end.format('MM/DD/YYYY')

				$('#signup_date_6').val(date);

			});

		});
	</script>

	<script>
		$(document).on("click", ".btn", function() {

			$(".filter_signupp").submit();

		});
	</script>

	<!-- DATEPICKER -->

</body>

<script>
	$('#deal_manage_fillter').change(function() {

		filterSearchDealManage();

	});
</script>

<!-- Delete-POPUP -->
<div class="modal fade" id="delete-data" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<div class="modal-dialog" role="document">
		<div class="modal-content clearfix">
			<div class="modal-body">
				<div class="logout-in">
					<img src="admin/images/delete-sumo.png" alt="">
					<p>Are you sure you want to Delete?</p>
					<form>
						<input type="hidden" id="id-value" name="id" value="">
						<a href="" type="button" class="logout-in-btn logout-in-btn-red  Delete-data-value" data-dismiss="modal" aria-label="Close">Delete</a>
						<a href="" onclick="hideModalsubcatt()" class="logout-in-btn-2">Cancel</a>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- Delete-POPUP -->

<!-- deletemessage -->

<div class="modal fade" id="deletemessage" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<div class="modal-dialog modal-dialog-edit" role="document">
		<div class="modal-content clearfix">
			<div class="modal-heading">
				<h1>Deal delete successfully!</h1>
			</div>
			<div class="modal-body">
				<div class="edit-in">
					<form action="{{--url('add_banner')--}}" enctype="multipart/form-data" method="POST">
						<input class="login-btn edit-in_btn" type="button" onclick="return location.reload()" value="Ok" data-dismiss="modal" aria-label="Close">
					</form>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- deletemessage -->
<!-- delete -->
<script>
	$(document).ready(function() {
		$(document).on('click', '.delete-data', function() {
			var Id = $(this).attr('id');
			$('#id-value').val(Id);
		});
	});
</script>
<script>
	$(document).ready(function() {
		$(".Delete-data-value").click(function() {
			var id = $("#id-value").val();
			$.ajax({
				method: "GET",
				url: "{{ url('deal_delete') }}",
				data: {
					"_token": "{{ csrf_token() }}",
					id: id,
				},
				success: function(response) {
					console.log(response);
					if (response.status == 200) {
						$("#deletemessage").modal("show");
						//location.reload(true);
					}
				}
			});
		});
	});
</script>
<!-- delete -->


</html>
