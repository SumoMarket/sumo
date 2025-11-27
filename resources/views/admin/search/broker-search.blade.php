
<tr>

    <th>S. No.</th>

    <th>Profile Picture</th>

    <th>Name</th>

    <th>First Name</th>

    <th>Last Name</th>

    <th>Company Name</th>

    <th>Email</th>

    <th>Company Address</th>

    <th> Broker Address</th>

    <th>Ratings</th>

    <th>Website</th>

    <th>Joined Date</th>

    <th>Documents</th>

    <th>Products Description</th>

    <th>Broker Number</th>

    <th>Date of Birth</th>

    <th>Work Details</th>

    <th>School Details</th>

    <th>ID</th>

    <th>Total Number of Completed Details</th>

    <th>Sign Up Date</th>

    <th>Kyc Verification</th>

    <th>Action</th>

</tr>

@foreach($data as $index=>$val)
@if($val->is_deleted != 1)
<tr>

    <td>{{$index +1}}.</td>

    <td class="pdf-icn">

        <img src="{{asset('broker/upload/images/'.$val->image)}}" alt="">

    </td>

    <td>{{$val->broker_name}}</td>

    <td>{{$val->first_name}}</td>

    <td>{{$val->last_name}}</td>

    <td>{{$val->company_name}}</td>

    <td>{{$val->email}}</td>

    <td>{{$val->company_address}}</td>

    <td>{{$val->broker_address}}</td>

    <td>

        @php

        $totalsumrating= DB::table('tbl_broker_rating')

        ->where('broker_id', $val->id)->sum('broker_rating');

        $totalcountrating= DB::table('tbl_broker_rating')

        ->where('broker_id', $val->id)->count('broker_rating');

        if(!empty($totalsumrating && !empty($totalcountrating))){

        $rattingaverage=round($totalsumrating/$totalcountrating);

        }else{

        $rattingaverage="";

        }

        @endphp

        <ul>

            @if($rattingaverage =="1")

            <li><img src="admin/images/star-fill.png" alt=""></li>

            @elseif($rattingaverage == "2")

            <li><img src="admin/images/star-fill.png" alt=""></li>

            <li><img src="admin/images/star-fill.png" alt=""></li>

            @elseif($rattingaverage == "3")

            <li><img src="admin/images/star-fill.png" alt=""></li>

            <li><img src="admin/images/star-fill.png" alt=""></li>

            <li><img src="admin/images/star-fill.png" alt=""></li>

            @elseif($rattingaverage == "4")

            <li><img src="admin/images/star-fill.png" alt=""></li>

            <li><img src="admin/images/star-fill.png" alt=""></li>

            <li><img src="admin/images/star-fill.png" alt=""></li>

            <li><img src="admin/images/star-fill.png" alt=""></li>

            @elseif($rattingaverage == "5")

            <li><img src="admin/images/star-fill.png" alt=""></li>

            <li><img src="admin/images/star-fill.png" alt=""></li>

            <li><img src="admin/images/star-fill.png" alt=""></li>

            <li><img src="admin/images/star-fill.png" alt=""></li>

            <li><img src="admin/images/star-fill.png" alt=""></li>

            @endif

        </ul>

    </td>

    <td>{{$val->website}}</td>

    <td>{{date("d-m-Y",strtotime($val->created_at))}}</td>

    <td>{{$val->document_name}}	</td>

    <td>{{$val->product_description}}</td>

    <td>{{$val->phone}}</td>

    <td>{{$val->date_of_birthday}}</td>

    <td>{{$val->work_details}}</td>

    <!-- <td>{{$val->broker_address}}</td> -->

    <td>{{$val->school_details}}</td>

    <td><a class="view-btn" data-toggle="modal1" data-target="#front-back-side1" href="javascript:void(0);" onclick="imageViewDoc('{{$val->document}}')">View</a></td>

    <td>{{$val->compleated_deal_count}}</td><!--total no compeation-->

    <td>{{date("d-m-Y",strtotime($val->updated_at))}}</td>

    <!-- <td>{{$val->address}}</td> -->

    <td>{{$val->is_doc_veifyed == 1? 'Verified':'Pending'}}</td>

    <!-- <td>{{$val->date_time}}</td> -->

    <td class="active-btn">

        <!-- <a href=""><img src="admin/images/remove.png" alt=""></a>

            <a href="#"><img src="admin/images/disable.png" alt="" data-toggle="modal" data-target="#myModal-2"></a> -->

        @if($val->status =='1')

        <a href="/deactive_broker/{{$val->id}}"><img src="admin/images/remove.png" alt=""></a>

        @else

        <a href="/active_broker/{{$val->id}}"><img src="admin/images/disable.png" alt=""></a>

        @endif

        <!-- <a href="/delete_broker/{{$val->id}}" onclick="return confirm('Are you sure to delete?')" class="show-modal">

            <img src="admin/images/trash.png" alt="">

        </a> -->

        <a href=""  id="{{$val->id}}"  data-toggle="modal" class="show-modal  delete-data"  data-target="#delete-data" >
										<img src="admin/images/trash.png" alt="">
									</a>
    </td>

</tr>
@endif
@endforeach



	<!-- FRONT-BACK SIDE -->

	<div class="modal fade front-back-side" id="front-back-side" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">

		<div class="modal-dialog modal-dialog-edit" role="document">

			<div class="modal-content clearfix">

				<div class="modal-heading">

					<button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

						<span aria-hidden="true">×</span>

					</button>

					<h1>Document Image</h1>

				</div>

				<div class="modal-body">

					<div class="edit-in">

						<form method="POST" id="image_lavel">

							@csrf



							<label for="">Document Image</label>

							<img src="admin/images/doc-view.png" alt="">



						</form>

					</div>

				</div>

			</div>

		</div>

	</div>

	<!-- FRONT-BACK SIDE -->





<script>

		function imageViewDoc(front) {

			let image = ''

			if (front) {

				image = `

		<label for="">Document Image</label>

		<img src="broker/upload/images/${front}" alt="">

		`;

			} else {

				image = `

		<label for="">Document Image</label>

		<img src="admin/images/doc-view.png" alt="">

		

		`;

			}

			$('#image_lavel').html(image);

			$('#front-back-side').modal('show')



		}

	</script>