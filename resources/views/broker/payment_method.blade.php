<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http: //www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">



<head>

	@include('broker.include.head')
<title>Payment method</title>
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

		<main class="vh-100">

			<div class="broker-wrap">

				<div class="profile-inner">

					<h1>Add Bank Details</h1>

					@if(session()->has('success'))

					<div id="message-hide" class="alert alert-success">

						{{ session()->get('success') }}

					</div>

					@endif

					<form class="mt-5" method="post">

						@csrf

						<form class="mt-5">

							<div class="card-wrap">

								<!-- 1 -->

								@foreach($bank as $bvalue)

								<div class="add-card">

									<a href="javascript:void(0);"><i class="fal fa-times" onclick="card_delete('{{$bvalue->id}}')"></i></a>

									<p>Bank Name</p>

									<label for="" class="card-inner-top">

										<input type="text" value="{{$bvalue->bank_name}}" style="pointer-events: none;">

									</label>

									<p>Account Holder Name</p>

									<label for="" class="card-inner-top">

										<input type="text" value="{{$bvalue->account_number}}" style="pointer-events: none;">

									</label>

									<p>Routing Number</p>

									<label for="" class="card-inner-top mb-0">

										<input type="text" value="{{$bvalue->routing_no}}" style="pointer-events: none;">

									</label>

								</div>



								@endforeach

							</div>

						</form>

						<label for="" class="profile-inner-buttons">

							<input type="button" value="Add bank +" data-toggle="modal" data-target="#add-bank" class="profile-inner-btn">

							<!-- <input type="submit" value="Submit" class="profile-inner-btn"> -->





						</label>

					</form>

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

						<form class="mt-5" action="{{url('brokers/broker_bank_add')}}" method="post">

							@csrf

							<div class="form-bg">

								<label for="">

									Bank Name

									<input class="edit-in_txt-2" type="text" name="bank_name" required>

								</label>

								<label for="">

									Bank Account Number

									<input class="edit-in_txt-2" type="text" name="account_number">

								</label>
								<label for="">

									Routing No.

									<input class="edit-in_txt-2" type="text" name="routing_no" required>

								</label>
								<label for="">

								Name of the account

									<input class="edit-in_txt-2" type="text" name="account_name" required>

								</label>
								<label for="">

								IBAN number

									<input class="edit-in_txt-2" type="text" name="ibn_number" required>

								</label>
								<label for="">

								Swift Number

									<input class="edit-in_txt-2" type="text" name="swift_number" required>

								</label>
								<label for="">

								Type of account

									<input class="edit-in_txt-2" type="text" name="type_of_account" required>

								</label>
								<label for="">

								Currency of the account

									<input class="edit-in_txt-2" type="text" name="currency_account" required>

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
           if (!$(this).is('[data-target="#logout"]') && !$(this).attr("target")) {
        $('.loading').removeAttr("style").show();
    }
        }
    });
});
	</script>

	<script>

		$('#message-hide').delay(1000).fadeOut('slow');

	</script>



	<script>

		function card_delete(card_id) {

			$.ajaxSetup({

				headers: {

					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

				}

			});

			$.ajax({

				// cache: false,

				url: base_url + `brokers/card_delete`,

				type: 'POST',

				dataType: 'json',

				data: JSON.stringify({

					card_id

				}), //formData,//form.serialize()

				processData: false,

				contentType: "application/json; charset=utf-8",

				success: function(res) {

					if (res = 1) {

						window.location.reload();

					} else {

					}

				},

				error: function(result) {

					toastr.error(result);

				}

			});



		}

	</script>

	<!-- datpicker -->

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