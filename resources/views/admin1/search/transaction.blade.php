
                        <tr>
							<th>S. No.</th>
							<th>ID</th>
							<th>Buyer Name</th>
							<th>Deal Name</th>
							<th>Broker Name</th>
							<th>Deal Description</th>
							<th>Payment</th>
							<th>Payment Type</th>
							<th>Card Ending</th>
							<th>Amount</th>
							<th>Date</th>
							<th>Time</th>
						</tr>

						
							@forelse ($data as $k=>$d)
							<tr>
								<td>{{++$k}}</td>
								<td>{{$d->id}}</td>
								<td>{{$d->user->first_name ??'' }} {{$d->user->last_name ??'' }}</td>
								<td title="{{$d->product_name ?? ''}}">{{substr($d->product_name ?? '',0,20)}}..</td>
								<td>{{$d->broker->broker_name ??''}} </td>
								<td>{{$d->product_name ?? ''}}</td>
								<td>{{$d->is_paid ==1 ?'paid':'Pending'}}</td>
								<td>{{$d->is_paid ==1 ?'On Completion':'On Going'}} </td>
								<td>**** **** **** 5678</td>
								<td>$ {{$d->selling_price * $d->qty}}</td>
								<td>{{date("M d, Y",strtotime($d->updated_at))}}</td>
								<td>{{date('h:i:s',strtotime($d->updated_at))}}</td>
							</tr>
							@empty
								data not fount...!
							@endforelse