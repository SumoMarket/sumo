<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http: //www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
	@include('broker.include.head')
	<title>user rating</title>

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
			<div class="broker-wrap deals-wrap">
				<div class="deals-inner align-items-start">
					<div class="deal-back">
						<a href="{{route('broker_deals')}}">
							<i class="far fa-arrow-left"></i>
						</a>
					</div>
					<!-- <div class="deals-inner-search mb-0">
						<form action="">
							<label for="">
								<input type="text" placeholder="Search your Deals">
								<img src="images/search.png" alt="">
							</label>
						</form>
					</div> -->
					<div class="deals-inner-pro deals-inner-rate">
						<table>
							<tbody>

								<tr>
									<td>
										<div class="deals-inner-product">
											<div class="deals-inner-product-img">
												<img src="{{url('broker/upload/images').'/'.$deal->product_image}}" alt="">
											</div>
											<div class="deals-inner-product-txt">
												<a href="#">
													<h2>{{$deal->product_name}}</h2>
													<p>delivered on {{date('M d', strtotime($deal->expiry_date))}}</p>

													
													<div class="deal-range-wrap">
														<meter id="disk_d" value="{{$deal->product_deals_count / $deal->unit}}">{{round(($deal->product_deals_count / $deal->unit)*100)}}%%</meter>
														<span>{{round(($deal->product_deals_count / $deal->unit)*100)}}%</span>
														
														
													</div>
												</a>
											</div>
										</div>
									</td>
									
									<td>
										<h3>{{$deal->unit}} Item</h3>
										<h3>${{$deal->selling_price}}/unit</h3>
									</td>
									<td>
										<h4>Payment Type : Execution</h4>
										<h4>Card Ending : 5278</h4>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
					<div class="deals-inner-heading">
						<h1>Buyers</h1>
					</div>
					@if(session()->has('success'))
					<div id="message-hide" class="alert alert-success">
						{{ session()->get('success') }}
					</div>
					@endif
					<div class="buyer-rating-wrap scrolling">
						<div class="panel-group faq-inner" id="accordion" role="tablist" aria-multiselectable="true">
							@foreach($deal_users as $index=>$value)

							@if(!empty($value->user))

							<div class="panel panel-default">
								<div class="panel-heading" role="tab" id="heading6">
									<h4 class="panel-title faq-titel">
										<a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse{{$value->id}}" aria-expanded="true" aria-controls="collapse6">
											<div class="buyer-inner">
												<div class="buyer-inner-left">
													<div class="buyer-inner-img">
													
														<img src="{{asset('broker/upload/images/'.$value->user->profile_image)}}" alt="">
													</div>
													<div class="buyer-inner-txt">
														<p>{{$value->user->first_name}}</p>
														<p>{{$value->user->email}}</p>
														<p>{{$value->user->phone}}</p>
													</div>
												</div>
												<div class="buyer-inner-right">
													
													<p>Rate Buyer</p>
													<ul>
														@php
														
														$totalcountrating= DB::table('tbl_user_rating')->where('user_id', $value->user->id)->where('broker_id',$value->broker_id)->where('product_id',$deal->id)->first();
														$rating = 0;
														if(!empty($totalcountrating)){
															$rating = $totalcountrating->rating;
														}
														@endphp
														@for($i=1;$i<=$rating;$i++) <li><i class="fas fa-star"></i></li>@endfor
													</ul>
												</div>
											</div>
										</a>
									</h4>
								</div>
								<div id="collapse{{$value->id}}" class="panel-collapse in collapse" role="tabpanel" aria-labelledby="heading6" style="">
									<div class="panel-body faq-body review-wrap">
										<div class="review-inner">
											<form action="{{url('brokers/add_rating')}}" method="post">
												@csrf
												<input type="hidden" name="user_id" value="{{$value->user->id}}">
												<input type="hidden" name="deal_id" value="{{$deal->id}}">
												<div class="full-stars-example-two">
													<h4>Rate the Buyers</h4>
													<div class="rating-group">
														<label aria-label="1 star" class="rating__label" for="rating6-{{$value->id + $index + 1 }}"><img class="rating__icon rating__icon--star" src="{{url('broker/images/star-rating.png')}}"></label>
														<input class="rating__input" name="rating6" id="rating6-{{$value->id + $index + 1 }}" value="1" type="radio">
														<label aria-label="2 stars" class="rating__label" for="rating6-{{$value->id + $index + 2 }}"><img class="rating__icon rating__icon--star" src="{{url('broker/images/star-rating.png')}}"></label>
														<input class="rating__input" name="rating6" id="rating6-{{$value->id + $index + 2 }}" value="2" type="radio">
														<label aria-label="3 stars" class="rating__label" for="rating6-{{$value->id + $index + 3 }}"><img class="rating__icon rating__icon--star" src="{{url('broker/images/star-rating.png')}}"></label>
														<input class="rating__input" name="rating6" id="rating6-{{$value->id + $index + 3 }}" value="3" type="radio">
														<label aria-label="4 stars" class="rating__label" for="rating6-{{$value->id + $index + 4 }}"><img class="rating__icon rating__icon--star" src="{{url('broker/images/star-rating.png')}}"></label>
														<input class="rating__input" name="rating6" id="rating6-{{$value->id + $index + 4 }}" value="4" type="radio">
														<label aria-label="5 stars" class="rating__label" for="rating6-{{$value->id + $index + 5  }}"><img class="rating__icon rating__icon--star" src="{{url('broker/images/star-rating.png')}}"></label>
														<input class="rating__input" name="rating6" id="rating6-{{$value->id + $index + 5 }}" value="5" type="radio">
														<input disabled="" class="rating__input rating__input--none" name="rating6" id="rating{{$value->id}}-none" value="0" type="radio">
													</div>
												</div>
												<!-- <input type="hidden" name="id" value="{{$value->id}}"> -->
												<label for="">
													<p>Write your review</p>
													<textarea placeholder="Description" name="desc"></textarea>
												</label>
												<input type="submit" value="Submit">
											</form>


										</div>
									</div>
								</div>
							</div>
							@endif
							@endforeach

						</div>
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
	<script src="https://phpcoder.tech/multiselect/js/jquery.multiselect.js"></script>
	<link rel="stylesheet" href="https://phpcoder.tech/multiselect/css/jquery.multiselect.css">

	<script>
		$('#message-hide').delay(1000).fadeOut('slow');
	</script>

	<!-- datpicker -->
</body>

</html>