@extends('user.layouts.app')

@section('metas')
    <title>Intrests</title>
@endsection

@section('containt')



<main>

	<div class="broker-wrap deals-wrap">

		<div class="deals-inner interests-inner">

			<h1 class="text-center mr-0 mb-4">Interests</h1>

			<div class="deals-inner-search">

				<form action="">

					<label for="" class="interests-search">

						<input type="text" id="search_data" placeholder="Search for your interests among your categories">

						<img src="images/search.png" alt="">

					</label>

					<!-- <a href="javascript:void(0);" data-toggle="modal" data-target="#create-deal">Create Deal</a> -->

				</form>

			</div>

			<div class="deals-inner-heading">

				<h1>My Interests</h1>

			</div>

			<div class="interests-filters">

				<ul>

					@forelse ($user_interest as $interest)




					<li>{{!empty($interest->subcatgory) ? $interest->subcatgory->subcategory_name:''}} <a href="javascript:void(0);" onclick="handelDelete('{{$interest->id}}')"><i class="fal fa-times"></i></a></li>

					@empty

					@endforelse

				</ul>



			</div>



			<h1 class="mr-0">Browse your Interests</h1>



			<div class="interests-list">

				<!-- 1 -->

				@forelse ($categories as $category)

				<div class="deal-search-filter">

					<h2>{{ $category->category_name}} ({{$category->subcategory_count}}) <i class="fas fa-caret-down"></i></h2>

					<div class="deal-search-filter-list">

						<!-- <form action=""> -->

						<ul class="deal-search-filter-list-scroll  country-value">

							@forelse ($category->subcategory as $subcategory )

							<li><a href="javascript:void(0);">{{$subcategory->subcategory_name}} <span></span> <input type="checkbox" {{in_array($subcategory->id, $subcat_ids)? 'checked':''}} value="{{$subcategory->id}}" onclick="handelChecked(this)"></a></li>

							@empty

							@endforelse

						</ul>

						<!-- </form> -->

					</div>

				</div>

				@empty

				@endforelse

				<!-- 2 -->

			</div>

		</div>



	</div>



</main>



<!-- ======================================================================================= -->

<script>
	$(document).ready(function() {

		$('.loading').hide()



	})
</script>

<script>
	function AjaxRequest(subcat_id, check) {

		$.ajaxSetup({



			headers: {



				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')



			}



		});



		$.ajax({



			// cache: false,



			url: '{{route("user.setInterest")}}',



			type: 'post',



			// contentType: 'application/json;charset=utf=8',



			dataType: 'json',



			data: JSON.stringify({

				subcat_id,

				check

			}), //form.serialize()



			processData: false,



			contentType: "application/json; charset=utf-8",



			success: function(res) {

				// console.log('responce',res);

				if (res.status == 200) {

					toastr.success('success');

               location.reload(true);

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







	 function handelChecked(e)



	{

		let check = $(e).is(':checked');



		let subcat_id = e.value;



		var res =  AjaxRequest(subcat_id, check)
		



	}



	function handelDelete(e)



	{

		let check = false;

		let subcat_id = e;
		// AjaxRequest(subcat_id, check)

		// location.reload()
		$.ajaxSetup({
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			}
		});

		$.ajax({
			url: '{{route("user.setInterestdelete")}}',
			type: 'POST',
			dataType: 'json',

			data: {
				subcat_id: subcat_id,

			},
			success: function(response) {


				location.reload(true)
				// if (response == 1) {
				// 	window.location = 'verification-code'
				// } else {
				// 	document.getElementById("msg").innerHTML = "Email And Mobile Number Already Exist?";
				// }
			}

		});
	}
</script>





<script type='text/javascript'>
	$('#search_data').keyup(function() {

		var value = $(this).val().toLowerCase();

		$('.country-value').each(function() {

			var lcval = $(this).text().toLowerCase();

			if (lcval.indexOf(value) > -1) {

				$(this).show();

			} else {

				$(this).hide();

			}

		});

	});
</script>







@endsection