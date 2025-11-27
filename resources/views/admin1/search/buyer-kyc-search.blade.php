
<tr>
    <th>S. No.</th>
    <th>Name</th>
    <th>Date</th>
    <th>Time</th>
    <th>Document Type</th>
    <th>Front Side & Back Side</th>
    <th>Action</th>
    <th>Status</th>
</tr>

@foreach($data as $index=>$val)

<tr>
    <td>{{$index +1}}.</td>
    <td>{{$val->first_name}}</td>
    <td>{{date("M, d Y",strtotime($val->created_at))}}</td>
    <td>{{date("H:s:i",strtotime($val->created_at))}}</td>
    <td>
                
        @if ($val->identity_proof==1)
            Driving Licence
        @elseif ($val->identity_proof == 2)
            Passport
        @else

        @endif
    </td>
    <td><a class="view-btn"  href="javascript:void(0);"  onclick="imageViewDoc('{{$val->identity_proof_front}}','{{$val->identity_proof_back}}')">View</a></td>
    <td>
        <div class="toggle-btn">
            <p>Approve</p>
            <label class="switch">
                <input type="checkbox"  {{$val->identity_proof==1?'checked':''}} onclick="handelChange('{{$val->id}}')">
                <span class="slider round"></span>
            </label>
            <p>Decline</p>
        </div>
    </td>
    <td>{{$val->status ==1?'Verified':''}}</td>
</tr>
@endforeach