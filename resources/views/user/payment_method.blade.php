@extends('user.layouts.app')
@section('metas')
<title>Payment Method</title>
@endsection

@section('containt')

<input type="hidden" id="base_url" value="{{config('app.base_url')}}">

<script>
	const base_url = document.getElementById('base_url').value;
</script>

<main class="vh-100">

	<div class="broker-wrap">

		<div class="profile-inner">

			<h1>Existing Cards</h1>

			<form class="mt-5">

				<div class="card-wrap">

					<!-- 1 -->

					@forelse ($user_cards as $cards)

					<div class="add-card">

						<a href="javascript:void(0);"><i class="fal fa-times" onclick="card_delete('{{$cards->id}}')"></i></a>

						<label for="" class="card-inner-top">

							<input type="text" value="**** **** ****  {{$cards->card_number}}">

						</label>

						<p>CARD HOLDER <span>VALID THRU</span></p>

						<label for="" class="card-inner-bottom">

							<input type="text" value="{{$cards->card_holder}}">

							<input type="text" value="**/**">

						</label>

					</div>

					@empty

					Please Add your credit/Debit card for payment.

					@endforelse



					{{--<!-- 2 -->

								<div class="add-card">

									<a href="javascript:void(0);"><i class="fal fa-times"></i></a>

									<label for="" class="card-inner-top">

										<input type="text" value="**** **** ****  4444">

									</label>

									<p>CARD HOLDER <span>VALID THRU</span></p>

									<label for="" class="card-inner-bottom">

										<input type="text" value="Berry Andersony">

										<input type="text" value="02/24">

									</label>

								</div>

								<!-- 3 -->

								<div class="add-card">

									<a href="javascript:void(0);"><i class="fal fa-times"></i></a>

									<label for="" class="card-inner-top">

										<input type="text" value="**** **** ****  4444">

									</label>

									<p>CARD HOLDER <span>VALID THRU</span></p>

									<label for="" class="card-inner-bottom">

										<input type="text" value="Berry Andersony">

										<input type="text" value="02/24">

									</label>

								</div>--}}

				</div>

				<label for="" class="profile-inner-buttons">

					<input type="button" value="Add New Card +" data-toggle="modal" data-target="#add-bank" class="profile-inner-btn">

					<!-- <input type="submit" value="Submit" class="profile-inner-btn"> -->

				</label>

			</form>

		</div>

	</div>

</main>



<!-- ADD-BANK-POPUP -->

<div class="modal fade" id="add-bank" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">

	<div class="modal-dialog modal-dialog-edit" role="document">

		<div class="modal-content clearfix">

			<div class="modal-heading">

				<button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

					<span aria-hidden="true">×</span>

				</button>

				<h1>Add a Payment Method</h1>

			</div>

			<div class="modal-body">

				<div class="edit-in">

					<form id="new_card_add" method="post">

						@csrf

						<div class="form-bg">

							<label for="">

								Card Number

								<input class="edit-in_txt-2" type="text" id="cardnumber" placeholder="xxxx xxxx xxxx 1234" data-inputmask="'mask': '9999 9999 9999 9999'">

							</label>

							<label for="">

								Card Holder

								<input class="edit-in_txt-2" type="text" id="card-name" placeholder="Jane Mark">

							</label>

							<div class="card-input-bottom">

								<label for="">

									Exp date

									<input class="edit-in_txt-2" type="text" id="expirationdate" placeholder="08/10" data-inputmask="'mask': '99/99'">

								</label>

								<label for="">

									CVV

									<input class="edit-in_txt-2" type="password" id="securitycode" placeholder="***" data-inputmask="'mask': '999'">

								</label>

							</div>

						</div>

						<input class="login-btn edit-in_btn submit-btn" type="submit" value="Verify Now">

					</form>

				</div>

			</div>

		</div>

	</div>

</div>

<!-- ADD-BANK-POPUP -->

<script>
	$(document).ready(function() {

		// toastr.success('sdfgfdgfd');

		$('.loading').hide()

	})
</script>

<script src="//code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

<script src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/3/jquery.inputmask.bundle.js"></script>



<script>
	$(":input").inputmask();



	$("#phone").inputmask({

		"mask": "(999) 999-9999"

	});
</script>

<script type="text/javascript" src="https://js.stripe.com/v2/"></script>

<script>
	$(".submit-btn").click(function(event) {
		event.preventDefault(); // Prevent form submission on button click

		var $submitButton = $(this); // Reference the submit button
		var originalText = $submitButton.val(); // Store the original button text

		// Disable the button and change its text to "Verifying..."
		$submitButton.attr('disabled', true).val('Verifying...');

		var cardNumber = $("#cardnumber").val();
		var cardHolder = $("#card-name").val();
		var cardExpDate = $("#expirationdate").val();
		var cardCVV = $("#securitycode").val();

		if (cardNumber == "") {
			toastr.error("Card number is required");
			$("#cardnumber").focus();
			$submitButton.attr('disabled', false).val(originalText); // Re-enable the button and restore text on error
		} else if (cardHolder == "") {
			toastr.error("Card holder name is required");
			$("#card-name").focus();
			$submitButton.attr('disabled', false).val(originalText); // Re-enable the button and restore text on error
		} else if (cardExpDate == "") {
			toastr.error("Card expiry date is required");
			$("#expirationdate").focus();
			$submitButton.attr('disabled', false).val(originalText); // Re-enable the button and restore text on error
		} else if (cardCVV == "") {
			toastr.error("Card CVV is required");
			$("#securitycode").focus();
			$submitButton.attr('disabled', false).val(originalText); // Re-enable the button and restore text on error
		}

		if (cardHolder != "" && cardNumber != "" && cardExpDate != "" && cardCVV != "") {
			Stripe.setPublishableKey('{{ config("app.stripe_publish_key") }}');

			let cardDate = cardExpDate.split('/');
			console.log(cardDate);

			// Create Stripe token
			Stripe.createToken({
				number: (cardNumber).trim(),
				cvc: (cardCVV).trim(),
				exp_month: cardDate[0].trim(),
				exp_year: cardDate[1].trim()
			}, stripeResponseHandler);
		}

		// Stripe response handler
		function stripeResponseHandler(status, response) {
			if (response.error) {
				console.log(response.error.message);
				toastr.error([response.error.message]);
				$submitButton.attr('disabled', false).val(originalText); // Re-enable button and restore text on error
			} else {
				// Token contains id, last4, and card type
				var token = response['id'];

				$.ajaxSetup({
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					}
				});

				// Make AJAX request to save the card
				$.ajax({
					url: "{{ url('save-card') }}",
					method: "POST",
					data: {
						token,
						cardHolder,
						cardNumber: cardNumber.substr(cardNumber.length - 4), // Last 4 digits of card number
						card_company_name: $('.card-company').val()
					},
					dataType: 'JSON',
					success: function(data) {
						toastr.success('Success');
						setTimeout(function() {
							location.reload(); // Reload the page after success
						}, 6000);
					},
					error: function(err) {
						$submitButton.attr('disabled', false).val(originalText); // Re-enable button and restore text on error
						toastr.error([err.responseText]);
					}
				});
			}
		}

		// Additional check for .form-submit-second fields (if required)
		if ($(".form-submit-second .cardnumber").val() != "" && $(".form-submit-second .card-name").val() &&
			$(".form-submit-second .expirationdate").val() != "") {
			console.log($(".form-submit-second .cardnumber"));
		} else {
			// Do nothing if additional fields are empty
		}
	});
</script>



<script>
	function card_delete(card_id) {
		// Show a loader or spinner to indicate the process is running
		$('#loading-spinner').show(); // Ensure you have a loader element in your HTML

		$.ajaxSetup({
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			}
		});

		$.ajax({
			url: base_url + `card_delete`,
			type: 'POST',
			dataType: 'json',
			data: JSON.stringify({
				card_id
			}),
			processData: false,
			contentType: "application/json; charset=utf-8",
			success: function(res) {
				// Hide the loader after the process is completed
				$('#loading-spinner').hide();

				console.log('res', res);

				if (res.status === 200) {
					// Show success message using toastr
					toastr.success(res.message);

					// Reload the page after showing the message
					setTimeout(function() {
						window.location.reload(); // Reload the page after 2 seconds (or any other time you prefer)
					}, 2000); // Adjust the time (in milliseconds) to your preference
				} else {
					toastr.error(res.message); // Show error message if something goes wrong
				}
			},
			error: function(result) {
				// Hide the loader and display the error message if request fails
				$('#loading-spinner').hide();
				toastr.error('Something went wrong, please try again!');
			}
		});
	}
</script>

@endsection