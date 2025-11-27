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
							<th>Total </th>
							<th>Broker Number</th>
							<th>Date Of Birth Day</th>
							<th>Work Details</th>
							<th>School Details</th>
							<th>ID</th>
							<th>Total Number Of Completed Details</th>
							<th>Signup Date</th>
							<th>Kyc Verification</th>
							<th>Action</th>
						</tr>

						
							 @foreach($orders as $index=>$val)
							<tr>
								<td>{{$index +1}}.</td>
								<td>{{$val->product_name}}</td>
								<td>{{$val->user->first_name??''}} {{$val->user->last_name??''}}</td>
								<td style="width: 500px;">{{$val->product_description}}</td>
								<td><img width="100" src="{{asset('broker/upload/images/'.$val->product_image)}}" alt=""></td>
								<td>{{$val->product->category->category_name}}</td>
								<td>{{$val->product->subcategory->subcategory_name}}</td>
								<td>{{$val->broker->broker_name}}</td>
								<td>{{date("M d, Y",strtotime($val->product->created_at))}}</td>
								<td>{{date("M d, Y",strtotime($val->product->updated_at))}}</td>
								<td>{{date("M d, Y",strtotime($val->product->expiry_date))}}</td>
								<td>{{$val->qty}}</td>
								<td>{{$val->product->product_deals_count}}</td>
								<td>{{$val->selling_price * $val->qty}} </td>
								<td>{{$val->broker->phone}}</td>
								<td>
									@if ($val->broker->date_of_birthday)
									{{date("M d, Y",strtotime($val->broker->date_of_birthday))}}
									@endif
								</td>
								<td>{{$val->broker->work_details}}</td>
								<td>{{$val->broker->school_details}}</td>
								<td>{{$val->broker->id}}</td>
								<td>{{$val->broker->compleated_deal_count}}</td>
								<td>{{date("M d, Y",strtotime($val->broker->updated_at))}}</td>
								<td>{{$val->broker->is_doc_veifyed == 1 ? 'Pending': 'Verified' }}</td>
								<td class="active-btn">
								
									 @if($val->status =='1')
									<a href="/deactive_broker/{{$val->id}}"><img src="admin/images/remove.png" alt=""></a>
									@else
									<a href="/active_broker/{{$val->id}}"><img src="admin/images/disable.png" alt=""></a>
									@endif
									<a href="/delete_broker/{{$val->id}}" onclick="return confirm('Are you sure to delete?')" class="show-modal">
										<img src="admin/images/trash.png" alt="">
									</a> 
								</td>
							</tr>
							@endforeach 