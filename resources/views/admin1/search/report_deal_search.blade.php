<tr>
<th>S. No.</th>
<th>Reported By</th>
<th>Name of Deal</th>
<th>Description</th>
<th>Images</th>
<th>Broker Name</th>
<th>Date</th>
<th>Time</th>
<th>Reason</th>
<th>Actions</th>
<th>Status</th>
</tr>

@foreach($data as $index=>$val)
<tr>

    <td>{{++$index }}.</td>
    <td>{{$val->user->first_name.' '.$val->user->last_name}}</td>
    <td>{{$val->product->product_name}}</td>
    <td>{{$val->product->description}}</td>
    <td class="pdf-icn">
        <img src="{{!empty($val->product->product_image) ? asset('broker/upload/images/'.$val->product->product_image) :'Admin/images/icon17.png'}}" alt="">
    </td>
    <td>{{$val->broker->broker_name}}</td>
    <td>{{date("M d, Y",strtotime($val->created_at))}}</td>
    <td>{{date("H:s:i",strtotime($val->created_at))}}</td>
    <td>{{$val->reasion}}</td>
    <td><a href="mailto:{{$val->user->email}}"><button class="respond-btn" type="button"> Respond</button></a></td>
    <td class="active-btn">
        <!-- @if($val->status =='1')
        <a href="/deactive_buyer/{{$val->id}}"><img src="admin/images/remove.png" alt=""></a>
        @else
        <a href="/active_buyer/{{$val->id}}"><img src="admin/images/disable.png" alt=""></a>
        @endif
        <a href="/delete_buyer/{{$val->id}}" onclick="return confirm('Are you sure to delete?')" class="show-modal">
            <img src="admin/images/trash.png" alt="">
        </a> -->

        <div class="toggle-btn">
            <p>Unresolved</p>
            <label class="switch">
                <input type="checkbox" {{$val->status==1?'checked':''}} onclick="statusChange('{{$val->id}}')"> 
                <span class="slider round"></span>
            </label>
            <p>Resolved</p>
            </div>
    </td>
</tr>
@endforeach