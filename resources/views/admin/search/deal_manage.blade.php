<tr>

	<th>S. No.</th>
	<th>Name of Deal</th>
	<th>Buyer Name</th>
	<th style="width: 500px;">Description</th>
	<th>Image</th>
	<th>Category</th>
	<th>Sub-Category</th>
	<th>Broker Name</th>
	<th>Creation Date</th>
	<th>Start Date</th>
	<th>Expiration Date</th>
	<th>Total Buyer Of Commitment</th>
	<th>Total Commitment</th>
	<th>Total Number Of Completed Deals</th>
	<th>Typical Price</th>
	<th>Selling Price</th>
	<th>Payment Time</th>
	<th>Deal ID</th>
	<th>Status</th>
	<th>Action</th>
</tr>
@foreach($orders as $index=>$val)
<tr>
	<td>{{$index +1}}.</td>
	<td><a href="{{route('deal-detail',['slug'=>$val->product->slug,'id'=>base64_encode($val->product_id)])}}">{{$val->product_name}}</a></td>
	<td>{{$val->user->first_name??''}} {{$val->user->last_name??''}}</td>
	<td style="width: 500px;">{{$val->product->product_description}}</td>
	<td><img width="100" src="{{asset('broker/upload/images/'.$val->product_image)}}" alt=""></td>
	<td>{{!empty($val->product->category) ? $val->product->category->category_name:''}}</td>
	<td>{{!empty($val->product->subcategory) ? $val->product->subcategory->subcategory_name:''}}</td>
	<td>{{!empty($val->broker->broker_name) ? $val->broker->broker_name:''}}</td>
	<td>{{date("d-m-Y",strtotime($val->product->created_at))}}</td>
	<td>{{date("d-m-Y",strtotime($val->product->updated_at))}}</td>
	<td>{{date("d-m-Y",strtotime($val->product->expiry_date))}}</td>
	<td>{{$val->qty}}</td>
	<td>{{$val->product->product_deals_count}}</td>
	<td>{{!empty($val->broker->compleated_deal_count) ? $val->broker->compleated_deal_count:''}}</td>
	<td>{{$val->typcal_price}}</td>
	<td>{{$val->selling_price}}</td>
	<td>{{date("h:i:s A",strtotime($val->product->created_at))}}</td>
	<td>{{$val->id}}</td>
	<td>{{$val->is_paid == 1 ? 'Completed': 'Ongoing' }}</td>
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