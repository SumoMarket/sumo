{{-- @foreach($data as $index=>$val)
<tr>
    <td>{{$index +1}}.</td>
    <td class="pdf-icn">
        <img src="{{$val->image}}" alt="">
    </td>
    <td>{{$val->first_name}}</td>
    <td>{{$val->last_name}}</td>
    <td>{{$val->company_name}}
    </td>
    <td>{{$val->email}}</td>
    <td>{{$val->company_address}}</td>
    <td>{{$val->website}}</td>
    <td>{{$val->document}}</td>
    <td>{{$val->product_description}}</td>
    <td>{{$val->broker_name}}</td>
    <td>{{$val->broker_address}}</td>
    <td>{{$val->date_of_birthday}}</td>
    <td>{{$val->work_details}}</td>
    <td>{{$val->school_details}}</td>
    <td>{{$val->date_time}}</td>
    <td>{{$val->address}}</td>
    <td>rating</td>
    <td>1</td>
    <td>1</td>
    <td>{{$val->date_time}}</td>
    <td></td>
    <td>
        <!-- <a href=""><img src="admin/images/remove.png" alt=""></a>
									<a href="#"><img src="admin/images/disable.png" alt="" data-toggle="modal" data-target="#myModal-2"></a> -->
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
@endforeach --}}

<tr>
    <th>S. No.</th>
    <th>Profile Picture</th>
    <th>Name</th>
    <th>Company Name</th>
    <th>Email</th>
    <th>Company Address</th>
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
    <tr>
        <td>{{$index +1}}.</td>
        <td class="pdf-icn">
            <img src="{{asset('broker/upload/images/'.$val->image)}}" alt="">
        </td>
        <td>{{$val->broker_name}}</td> 
        <td>{{$val->company_name}}</td>
        <td>{{$val->email}}</td>
        <td>{{$val->company_address}}</td>
        <td>
            <ul>
                <li><img src="admin/images/star-fill.png" alt=""></li>
                <li><img src="admin/images/star-fill.png" alt=""></li>
                <li><img src="admin/images/star-fill.png" alt=""></li>
                <li><img src="admin/images/star-fill.png" alt=""></li>
                <li><img src="admin/images/star.png" alt=""></li>
            </ul>
        </td>
        <td>{{$val->website}}</td>
        <td>{{date("M, d Y",strtotime($val->created_at))}}</td>
        <td>{{$val->document}}</td>
        <td>{{$val->product_description}}</td>
        <td>{{$val->phone}}</td>
        <td>{{$val->date_of_birthday}}</td>
        <td>{{$val->work_details}}</td>
        <!-- <td>{{$val->broker_address}}</td> -->
        <td>{{$val->school_details}}</td>
        <td>{{$val->id}}</td>
        <td>{{$val->compleated_deal_count}}</td><!--total no compeation-->
        <td>{{date("M, d Y",strtotime($val->updated_at))}}</td>
        <!-- <td>{{$val->address}}</td> -->
        <td>{{$val->sumo_varifyed == 1? 'Verified':'Pending'}}</td>
        <!-- <td>{{$val->date_time}}</td> -->
        <td class="active-btn">
            <!-- <a href=""><img src="admin/images/remove.png" alt=""></a>
            <a href="#"><img src="admin/images/disable.png" alt="" data-toggle="modal" data-target="#myModal-2"></a> -->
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