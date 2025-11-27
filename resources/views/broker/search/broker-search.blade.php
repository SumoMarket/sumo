@foreach($data as $index=>$val)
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
@endforeach