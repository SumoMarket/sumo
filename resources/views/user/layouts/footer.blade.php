	<!-- LOGOUT-POPUP -->



    <div class="modal fade" id="logout" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
			<div class="modal-dialog" role="document">



				<div class="modal-content clearfix">



					<div class="modal-heading">



						<button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">



						<span aria-hidden="true">×</span>



						</button>



					</div>



					<div class="modal-body">



						<div class="logout-in">



							<img src="images/logout.png" alt="">



							<p>Are you sure you want to logout?</p>



							<form>



								<a type="button" class="logout-in-btn" data-dismiss="modal" aria-label="Close">Cancel</a>



								<a href="{{route('user.logout')}}"class="logout-in-btn logout-in-btn-red">Logout</a>



							</form>



						</div>



					</div>



				</div>



			</div>
		</div>



		<!-- LOGOUT-POPUP -->

        {{-- {{dd()}} --}}

	<!-- RATING-POPUP -->

	<div class="modal fade" id="rating-popup" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">

		<div class="modal-dialog modal-dialog-edit" role="document">

			<div class="modal-content clearfix">

				<div class="modal-heading">

					<button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>

				</div>

				<div class="modal-body">

					<div class="edit-in">

                        @if (isset($totalcountrating) && $totalcountrating != "" && $totalcountrating != null)
                            <form action="{{url('user/update_broker_ratting')}}" method="POST">
                                @csrf
                                @method('PUT')
                        @else
						    <form action="{{url('user/add_broker_ratting')}}" method="post">
                                @csrf
                        @endif


							<input type="hidden" name="broker_id" value="" id="iddd">
                            {{-- <script>
                                $(document).on("click", ".ratting-form", function() {
                                    var itemId = $(this).attr("data-id");
                                    console.log("itemId:-", itemId);
                                    $("#item-id").val(itemId);
                                });
                            </script>
                            <input type="hidden" name="item-id" id="item-id" value=""> --}}


							<!-- <div class="full-stars-example-two">

								<h4>Rate this Deal</h4>





								<div class="rating-group">

									<input disabled="" checked="" class="rating__input rating__input--none" name="rating1" id="rating1-none" value="0" type="radio">

									<label aria-label="1 star" class="rating__label" for="rating1-1"><img class="rating__icon rating__icon--star" src="images/star-rating.png"></label>

									<input class="rating__input" name="rating1" id="rating1-1" value="1" type="radio">

									<label aria-label="2 stars" class="rating__label" for="rating1-2"><img class="rating__icon rating__icon--star" src="images/star-rating.png"></label>

									<input class="rating__input" name="rating1" id="rating1-2" value="2" type="radio">

									<label aria-label="3 stars" class="rating__label" for="rating1-3"><img class="rating__icon rating__icon--star" src="images/star-rating.png"></label>

									<input class="rating__input" name="rating1" id="rating1-3" value="3" type="radio">

									<label aria-label="4 stars" class="rating__label" for="rating1-4"><img class="rating__icon rating__icon--star" src="images/star-rating.png"></label>

									<input class="rating__input" name="rating1" id="rating1-4" value="4" type="radio">

									<label aria-label="5 stars" class="rating__label" for="rating1-5"><img class="rating__icon rating__icon--star" src="images/star-rating.png"></label>

									<input class="rating__input" name="rating1" id="rating1-5" value="5" type="radio">

								</div>

							</div> -->

                            {{-- @php
                                // dd($broker_id);
                                // $totalcountrating= DB::table('tbl_broker_rating')/* ->where('user_id', $value->user->id)->where('broker_id',$value->broker_id)->where('product_id',$deal->id) */->first();
                                $rating = $totalcountrating->broker_rating ?? 0;
                            @endphp --}}

                            {{-- <div class="full-stars-example-two">
                                <h4>Rate the Broker</h4>
                                <div class="rating-group">
                                    @for($i = 1; $i <= 5; $i++)
                                        <label aria-label="{{ $i }} star" class="rating__label" for="rating2-{{ $i }}">
                                            <img class="rating__icon rating__icon--star" src="images/star-rating.png"
                                                style="filter: {{ $i <= $rating ? 'brightness(1)' : 'brightness(0.5)' }};">
                                        </label>
                                    @endfor
                                </div>
                            </div> --}}
                            {{-- @for($i=1;$i<=$rating;$i++) <li><i class="fas fa-star"></i></li>@endfor --}}

							<div class="full-stars-example-two">
                                <h4>Rate the Broker</h4>
                                <div class="rating-group">
                                    @if (isset($totalcountrating) && $totalcountrating != "" && $totalcountrating != null)
                                        @php
                                            $rating = $totalcountrating->broker_rating ?? 0;
                                        @endphp
                                            <input disabled="" {{ $rating == 0 ? 'checked' : '' }} class="rating__input rating__input--none" name="rating2" id="rating2-none" value="0" type="radio">

                                            @for($i = 1; $i <= 5; $i++)
                                                <label aria-label="{{ $i }} star" class="rating__label" for="rating2-{{ $i }}">
                                                    <img class="rating__icon rating__icon--star" src="images/star-rating.png">
                                                </label>
                                                <input class="rating__input" name="rating2" id="rating2-{{ $i }}" value="{{ $i }}" type="radio" {{ $rating == $i ? 'checked' : '' }}>
                                            @endfor
                                        </div>
                                    @else
                                        <input disabled="" checked="" class="rating__input rating__input--none" name="rating2" id="rating2-none" value="0" type="radio">

                                        <label aria-label="1 star" class="rating__label" for="rating2-1"><img class="rating__icon rating__icon--star" src="images/star-rating.png"></label>

                                        <input class="rating__input" name="rating2" id="rating2-1" value="1" type="radio">

                                        <label aria-label="2 stars" class="rating__label" for="rating2-2"><img class="rating__icon rating__icon--star" src="images/star-rating.png"></label>

                                        <input class="rating__input" name="rating2" id="rating2-2" value="2" type="radio">

                                        <label aria-label="3 stars" class="rating__label" for="rating2-3"><img class="rating__icon rating__icon--star" src="images/star-rating.png"></label>

                                        <input class="rating__input" name="rating2" id="rating2-3" value="3" type="radio">

                                        <label aria-label="4 stars" class="rating__label" for="rating2-4"><img class="rating__icon rating__icon--star" src="images/star-rating.png"></label>

                                        <input class="rating__input" name="rating2" id="rating2-4" value="4" type="radio">

                                        <label aria-label="5 stars" class="rating__label" for="rating2-5"><img class="rating__icon rating__icon--star" src="images/star-rating.png"></label>

                                        <input class="rating__input" name="rating2" id="rating2-5" value="5" type="radio">
                                    @endif
                                </div>
                            </div>

							<div class="review-pop-body">

								<h2>Write your review</h2>
                                @if (isset($totalcountrating) && $totalcountrating != "" && $totalcountrating != null)
								    <textarea name="des" placeholder="Description">{{$totalcountrating->des ? $totalcountrating->des : ''}}</textarea>
                                @else
								    <textarea name="des" placeholder="Description"></textarea>
                                @endif

								<!-- <label class="share-detail-file">

									<img src="images/question-upload.png" alt="">

									<input type="file">

								</label> -->

							</div>

							<input class="login-btn" type="submit" value="Submit">

						</form>

					</div>

				</div>

			</div>

		</div>

	</div>

	<!-- RATING-POPUP -->



<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
			<div class="modal-dialog" role="document">
				<div class="modal-content clearfix">
					<div class="modal-heading">
						<button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
						</button>
					</div>
					<div class="modal-body">
						<div class="logout-in">
							<img src="{{asset('user/images/seller-icon.png')}}" alt="">
							<p>Proceed to the Broker Dashboard?</p>
							<!-- <small style="color: red;">You will redirected to the Broker Dashboard</small> -->
							<form id="sell_on_sumo_direct" method="post">
								@csrf
								<span id="sell_on_somo_popup_form_entry"></span>
								<!-- <a type="button" class="logout-in-btn" data-dismiss="modal" aria-label="Close">Cancel</a> -->
								<button type="submit" class="logout-in-btn logout-in-btn-red">OK</button>
							</form>
						</div>



					</div>



				</div>



			</div>
		</div>



		<!-- progresh loading  -->
		<div id="progress_data" class="modal fade" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
			<div class="modal-dialog modal-m">
				<div class="modal-content">
					<div class="modal-header"><h3 id="progress_bar_heading" style="margin:0;">Loading...</h3></div>
					<div class="modal-body">
						<div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">
						</div>
					</div>

				</div>
		</div>
		</div>
		<script>
			function sell_sumo_modal(user_id)
			{
				console.log('hjjdgf',user_id);
				$.ajaxSetup({
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					}
				});

				$.ajax({

					// cache: false,
					url: '{{route("profilebyId")}}',
					type: 'POST',
					dataType: 'json',
					data: JSON.stringify({user_id}),
					processData: false,
					contentType: "application/json; charset=utf-8",
					success: function(res) {
					if (res.status == 200)
					{
						console.log(res.data);


						let html =  `
						<input type="hidden" name="first_name" value="${res.data.first_name}"/>
						<input type="hidden" name="last_name" value="${res.data.last_name}"/>
						<input type="hidden" name="phone_code" value="${res.data.phone_code}"/>
						<input type="hidden" name="iso2" value="${res.data.iso2}"/>
						<input type="hidden" name="phone" value="${res.data.phone}"/>
						<input type="hidden" name="email" value="${res.data.email}"/>
						<input type="hidden" name="password" value="${res.data.password}"/>
						<input type="hidden" name="as_broker_login" value="1"/>
						`;

						$('#sell_on_somo_popup_form_entry').html(html);


					} else {
						$.each(res.errors, function(field_name, error) {
						toastr.error(error);
						});
					}
					},
					error: function(result) {
					alert(result);
					}
				});

			}


			$('#sell_on_sumo_direct').submit(function(event){
				event.preventDefault();

				let formData = new FormData(this);
				$('#exampleModal').modal('hide');
				$('#progress_data').modal('show');
				$.ajax({
					// cache: false,
					url: '{{route("sell_on_sumo_direct")}}',
					type: 'POST',
					dataType: 'json',
					data: formData,
					processData: false,
					contentType: false,
					success: function(res) {
					if (res.status == 200)
					{

						// $('#progress_data').modal('show');

							setTimeout(function () {
								$('#progress_bar_heading').html('Redirect to the Broker Dashboard..')
							}, 2000);
							setTimeout(function () {
								window.location.href = '{{route("broker_profile")}}'
							}, 5000);
						$('#sell_on_somo_popup_form_entry').html(html);

					} else {
						$.each(res.errors, function(field_name, error) {
						toastr.error(error);
						});
					}
					},
					error: function(result) {
					alert(result);
					}
				});

			});
		</script>

