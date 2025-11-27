@extends('user.layouts.app')
@section('metas')
    <title>Verification</title>
@endsection
@section('containt')
<script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.25/webcam.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css" />
<style>
	.takescreenshort {
		display: none;
	}
</style>
<main>

	<div class="broker-wrap">
		<div class="verification-inner">
			<h1>Broker KYC Process</h1>
			<form id="kyc_form" method="post" enctype="multipart/form-data">
				@csrf

				<h2>Identity Verification*</h2>

				<select name="identity_proof_type">

					<option value="">Select Document Type</option>

					<option value="1" {{$userModal->identity_proof == 1 ? 'selected':''}}>Driving Licence</option>

					<option value="2" {{$userModal->identity_proof == 2 ? 'selected':''}}>Passport</option>
					<option value="3" {{$userModal->identity_proof == 3 ? 'selected':''}}>Others</option>

				</select>

				<div class="upload-inner">

					<div class="upload-doc">

						<p>Front Side</p>

						<label for="front-side-1">Upload Document<img id="perview-front-side-1" src="{{$userModal->identity_proof_front ? asset('broker/upload/images/'. $userModal->identity_proof_front) : asset('broker/images/upload-doc.png')}}" alt=""></label>

						<input type="file" name="identity_proof_front" id="front-side-1" hidden>

					</div>

					<div class="upload-doc">

						<p>Back Side</p>

						<label for="back-side-1">Upload Document<img id="perview-back-side-1" src="{{$userModal->identity_proof_back ? asset('broker/upload/images/'. $userModal->identity_proof_back) : asset('broker/images/upload-doc.png')}}" alt=""></label>

						<input type="file" name="identity_proof_back" id="back-side-1" hidden>

					</div>

				</div>

				<div class="address-drop-btn">

					<h3>For Registering as a Broker <i class="fas fa-sort-down"></i></h3>

					<div class="address-dropdown">
						<h2>Address Proof*</h2>

						<select name="address_proof_type">

							<option value="">Select Document Type</option>

							<option value="1" {{ !empty($broker->address_proof) && $broker->address_proof == 1 ? 'selected':''}}>Driving Licence</option>

							<option value="2" {{ !empty($broker->address_proof) && $broker->address_proof == 2 ? 'selected':''}}>Passport</option>
							<option value="3" {{ !empty($broker->address_proof) && $broker->address_proof == 3 ? 'selected':''}}>Others</option>
						</select>

						<div class="upload-inner">

							<div class="upload-doc">

								<p>Front Side</p>


								<label for="front-side-2">Upload Document<img id="perview-front-side-2" src="{{!empty($broker->address_proof_front) ? asset('broker/upload/images/'. $broker->address_proof_front) : asset('broker/images/upload-doc.png')}}" alt=""></label>

								<input type="file" name="address_proof_front" id="front-side-2" hidden>

							</div>

							<div class="upload-doc">

								<p>Back Side</p>

								<label for="back-side-2">Upload Document<img id="perview-back-side-2" src="{{!empty($broker->address_proof_back) ?asset('broker/upload/images/'. $broker->address_proof_back) : asset('broker/images/upload-doc.png')}}" alt=""></label>

								<input type="file" name="address_proof_back" id="back-side-2" hidden>

							</div>

						</div>

						<h2>Photograph</h2>

						<div class="upload-inner">

							<div class="upload-doc">

								<label for="photograph" onclick="$('#photograph').removeAttr('capture')">Upload your photograph<img id="perview-photograph" src="{{!empty($broker->photograph) ? $broker->photograph : asset('broker/images/upload-doc.png')}}" alt=""></label>


								<input type="file" name="photograph" id="photograph" hidden>

								<input type="hidden" hidden name="photograph2" id="photograph2" class="image-tag">

							</div>
							<div id="results">Your captured image will appear here...</div>

							<div id="my_cameraa"></div>
						</div>

						<div class="cam-buttons">

							<!-- <a href="javascript:void(0);" onclick="$('#photograph').attr('capture','camera').click();   $('.address-dropdown').slideDown('fast');">Camera</a> -->
							<!-- <input  onclick="$('#photograph').attr('capture','camera').click(); $('.address-dropdown').css('display','block');" value="Camera1" > -->
							<a href="javascript:void(0);" class="camerahide" onClick="cameraopen()">Camera</a>

							<a href="javascript:void(0);" class="takescreenshort" onClick="take_snapshot()">Take Snapshot</a>
							<a href="javascript:void(0);" onclick="$('#photograph').removeAttr('capture').click();  $('.address-dropdown').slideDown('fast');">Browse</a>

						</div>

						<h2>Video</h2>

						<div class="upload-inner">

							<div class="upload-doc">

								<label for="videograph" onclick="$('#videograph').removeAttr('capture')">Upload your video <span id="perview-videograph"><video width="150" controls>

											<source src="{{!empty($broker->videograph)?asset('broker/upload/images/'.$broker->videograph):''}}" type="video/mp4">

											<source src="{{!empty($broker->videograph)?asset('broker/upload/images/'.$broker->videograph):''}}" type="video/ogg">

											Your browser does not support HTML video.

										</video></span></label>

								<input type="file" name="videograph" id="videograph" accept="video/mp4,video/x-m4v,video/*" capture="camcorder" hidden>

							</div>

						</div>

						<div class="cam-buttons">

							<a href="javascript:void(0);" onclick="$('#videograph').attr('capture','camcorder').click();  $('.address-dropdown').slideDown('fast'); ">Camera</a>

							<a href="javascript:void(0);" onclick="$('#videograph').removeAttr('capture').click();  $('.address-dropdown').slideDown('fast');">Browse</a>

						</div>

						<h2>OR</h2>

						<h2>Schedule Video Verification</h2>

						<p>Please schedule your video verification where one of our representatives will ask you to show your ID documents uploaded above. This will help us verify your identity and make the Sumo Apps safest of the platforms.</p>

						<div class="cam-buttons cam-buttons-2">

							<a href="/user/Schedule-now">Schedule Now</a>

							<!-- <input type="submit" value="Submit" class=""> -->

						</div>

					</div>

				</div>

				<input type="submit" value="Submit" class="verification-submit">

			</form>

			<div class="verification-inner-right">

				<h2>Instructions</h2>

				<h4>1. Document Uploads:</h4>
				<p>Please upload the following documents:</p>
				<ul>
					<li><span>•</span>A clear scan or photo of your government-issued identification (passport, driver's license, or national ID). Ensure all details are visible and legible.</li>
					<li> <span>•</span>A document confirming your address. This can be a utility bill, bank statement, or any official document showing your name and address. It should not be older than 3 months.</li>
					<li> <span>•</span>Make sure all documents are scanned in high resolution, are not cropped, and the information is easily readable.</li>
				</ul>


				<h4>2. ID Verification:</h4>
				<p>Please note, you need to choose either the photo upload or the video call for verification, not both.</p>
				<ul>
					<li>
						<h5>Option 1:</h5>Verification Photo:
					</li>
					<li>Hold a piece of paper with the current date and "Sumo" written on it in your handwriting. Ensure this piece of paper is clearly visible and readable.<br />
						Tips for acceptance: The entire face should be visible, no hats or sunglasses. Your written paper should be easily<br /> legible, no light reflections or shadows on the paper. The photo should not be blurred or pixelated.<br />
						f the photo doesn’t meet these requirements, it may lead to a delay in your verification process.
					</li>

					<li>
						<h5>Option 2:</h5>Video Call:
					</li>
					<li><span>•</span>If you prefer, you can choose to schedule a video call for verification instead of submitting the photo.</li>
					<li><span>•</span>To schedule a video call, please follow the provided link and choose a time slot that suits you.</li>
					<li><span>•</span>Ensure you have a stable internet connection for the video call. Keep your government-issued ID ready to show during the call.</li>
				</ul>
				<p>Please remember, failure to complete these steps may delay your verification process or could lead to rejection. Should you encounter any problems, please contact our support team. We are here to assist you.</p>

			</div>

		</div>

	</div>

</main>



<script>
	$(document).ready(function() {

		// toastr.success('sdfgfdgfd');

		$('.loading').hide()

	})
</script>

<script>
	$("#front-side-1").change(function() {

		let file = this.files[0];

		console.log('dhghj', file);

		if (file) {

			let reader = new FileReader();

			reader.onload = function(event) {

				console.log('event.target.result', event.target.result);
				$("#perview-front-side-1")

					.attr("src", event.target.result);

			};
			reader.readAsDataURL(file);
		}

	});

	$("#back-side-1").change(function() {

		let file = this.files[0];

		console.log('dhghj', file);

		if (file) {

			let reader = new FileReader();

			reader.onload = function(event) {

				console.log('event.target.result', event.target.result);
				$("#perview-back-side-1")

					.attr("src", event.target.result);
			};
			reader.readAsDataURL(file);
		}

	});

	$("#front-side-2").change(function() {

		let file = this.files[0];

		console.log('dhghj', file);

		if (file) {

			let reader = new FileReader();

			reader.onload = function(event) {
				console.log('event.target.result', event.target.result);
				$("#perview-front-side-2")
					.attr("src", event.target.result);
			};
			reader.readAsDataURL(file);

		}

	});



	$("#back-side-2").change(function() {

		let file = this.files[0];

		console.log('dhghj', file);

		if (file) {

			let reader = new FileReader();

			reader.onload = function(event) {

				console.log('event.target.result', event.target.result);



				$("#perview-back-side-2")

					.attr("src", event.target.result);

			};

			reader.readAsDataURL(file);

		}

	});

	// ===========

	$("#photograph").change(function() {

		let file = this.files[0];

		console.log('dhghj', file);

		if (file) {

			let reader = new FileReader();

			reader.onload = function(event) {

				console.log('event.target.result', event.target.result);



				$("#perview-photograph")

					.attr("src", event.target.result);

			};

			reader.readAsDataURL(file);

		}

	});



	$("#videograph").change(function() {

		let file = this.files[0];

		console.log('dhghj', file);

		if (file) {

			let reader = new FileReader();

			reader.onload = function(event) {

				console.log('event.target.result', event.target.result);



				$("#perview-videograph").html(`<video id="perview-videograph" width="150" controls>

  <source src="${event.target.result}" type="video/mp4">

  <source src="${event.target.result}" type="video/ogg">

  Your browser does not support HTML video.

</video>`)

				// .attr("src", event.target.result);



			};

			reader.readAsDataURL(file);

		}

	});
</script>



<script type="text/javascript">
	$.ajaxSetup({

		headers: {

			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

		}

	});

	$("#kyc_form").submit(function(e) {

		e.preventDefault();

		var form = $("#kyc_form");

		var fd = new FormData(this);

		// var checkbox = $('#register_broker').is(':checked');

		let register = $('.address-dropdown').css("display") == 'block';
		fd.append('register_borker', '0');
		if (register) {
			fd.append('register_borker', '1');
		}


		var front_side_1 = $('#front-side-1')[0].files;
		var back_side_1 = $('#back-side-1')[0].files;
		var front_side_2 = $('#front-side-2')[0].files;
		var back_side_2 = $('#back-side-2')[0].files;



		// console.log(files.length);



		if (front_side_1.length > 0) {

			fd.append('front_side_1', front_side_1[0]);

		}

		if (back_side_1.length > 0) {

			fd.append('back_side_1', back_side_1[0]);

		}

		if (front_side_2.length > 0) {

			fd.append('front_side_2', front_side_2[0]);

		}

		if (back_side_2.length > 0) {

			fd.append('back_side_2', back_side_2[0]);

		}



		// alert('sdfsdf');

		$.ajax({

			// cache: false,

			url: '{{route("user.kyc_upload")}}',

			type: 'post',

			// contentType: 'application/json;charset=utf=8',

			dataType: 'json',

			data: fd, //form.serialize()

			processData: false,

			contentType: false,

			success: function(res) {



				// console.log('responce',res);

				if (res.status == 200) {
					toastr.success('success');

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

	});
</script>

<script language="JavaScript">
	function cameraopen() {
		try {
			// console.log(Webcam.video[0]);
			Webcam.set({
				width: 50,
				height: 50,
				image_format: 'jpeg',
				jpeg_quality: 90
			});

			Webcam.attach('#my_cameraa');

			Webcam.on('live', function() {
				// camera is live, showing preview image
				$(".takescreenshort").css("display", "block");
				$(".camerahide").css("display", "none");
			});
			Webcam.on('error', function(err) {
				// an error occurred (see 'err')
				alert("camera not found ?")
			})

		} catch (error) {
			console.log(error);
		}

	}

	function take_snapshot() {
		Webcam.snap(function(data_uri) {
			console.log(data_uri);
			$(".image-tag").val(data_uri);
			document.getElementById('results').innerHTML = '<img src="' + data_uri + '"/>';
		});
	}
</script>


@endsection