<!-- @foreach($data as $index=>$val)

<tr>

    <td>{{$index +1}}.</td>

    <td class="pdf-icn">

        <img src="Admin/images/icon17.png" alt="">

    </td>

    <td>{{$val->first_name}}</td>

    <td>{{$val->last_name}}</td>

    <td>{{$val->phone}}

    </td>

    <td>{{$val->email}}</td>

    <td>{{$val->address}}</td>

    <td>rating</td>

    <td>1</td>

    <td>1</td>

    <td>Nov 01, 2022</td>

    <td>

        @if($val->status =='1')

        <a href="/deactive_buyer/{{$val->id}}"><img src="admin/images/remove.png" alt=""></a>

        @else

        <a href="/active_buyer/{{$val->id}}"><img src="admin/images/disable.png" alt=""></a>

        @endif

        <a href="/delete_buyer/{{$val->id}}" onclick="return confirm('Are you sure to delete?')" class="show-modal">

            <img src="admin/images/trash.png" alt="">

        </a>

    </td>

</tr>

@endforeach

<tr> -->

    <th>S. No.</th>

    <th>Profile Picture</th>

    <th>First Name</th>

    <th>Last Name</th>

    <th>Phone</th>

    <th>Email</th>

    <th>Address</th>

    <th>Ratings</th>

    <th>Number of Ongoing Deals</th>

    <th>Total Number of Completed Deals</th>

    <th>Sign Up Date</th>

    <th>Action</th>

</tr>



@foreach($data as $index=>$val)
@if($val->is_deleted != 1)
<tr>
    <td>{{$index + $data->firstItem()}}.</td>
    <td class="pdf-icn">
        <img src="{{asset('broker/upload/images/'.$val->profile_image)}}" alt="">
    </td>
    <td>{{$val->first_name ?? ''}}</td>
    <td>{{$val->last_name ?? ''}}</td>
    <td>{{$val->phone_code? "+".$val->phone_code."-":''}}{{$val->phone ?? ''}}
    </td>
    <td>{{$val->email ?? ''}}</td>
    @if (count($val->BillingAddress))
    <td>{{$val->BillingAddress[0]->address??''}}, <br>{{$val->BillingAddress[0]->city??''}}, {{$val->BillingAddress[0]->state->name ?? ''}},<br> {{$val->BillingAddress[0]->country->name??''}}</td>
    @else
    <td> </td>
    @endif
    <td>
        @php
        $totalsumrating= DB::table('tbl_user_rating')
        ->where('user_id', $val->id)->sum('rating');
        $totalcountrating= DB::table('tbl_user_rating')
        ->where('user_id', $val->id)->count('rating');
        if(!empty($totalsumrating && !empty($totalcountrating))){
        $rattingaverage=round($totalsumrating/$totalcountrating);
        }else{
        $rattingaverage="";
        }
        @endphp
        <ul>
            @for($i=1;$i<=$rattingaverage;$i++) <li><img src="admin/images/star-fill.png" alt=""></li>
                @endfor
        </ul>
    </td>
    <td>{{$val->ongoing_deal_count}}</td>
    <td>{{$val->compleated_deal_count}}</td>
    <td>{{date("d-m-Y",strtotime($val->created_at))}}</td>
    <td class="active-btn">
        @if($val->status =='1')
        <a href="/deactive_buyer/{{$val->id}}"><img src="admin/images/remove.png" alt=""></a>
        @else
        <a href="/active_buyer/{{$val->id}}"><img src="admin/images/disable.png" alt=""></a>
        @endif
        <!-- <a href="/delete_buyer/{{$val->id}}" onclick="return confirm('Are you sure to delete?')" class="show-modal">
                <img src="admin/images/trash.png" alt="">
            </a> -->

            <a href=""  id="{{$val->id}}"  data-toggle="modal" class="show-modal  delete-data"  data-target="#delete-data" >
										<img src="admin/images/trash.png" alt="">
									</a>
    </td>
</tr>
@endif
@endforeach





