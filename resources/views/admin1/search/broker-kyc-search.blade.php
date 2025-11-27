<tr>
    <th>S. No.</th>
    <th>Name</th>
    <th>Date</th>
    <th>Time</th>
    <th>Document Type</th>
    <th>Front Side & Back Side</th>
    <th>Address Proof</th>
    <th>Photograph</th>
    <th>Video</th>
    <th>Call Schedule Date</th>
    <th>Action</th>
    <th>Status</th>
    </tr>
    @foreach($data as $index=>$val)
    <tr>
    <td>{{$index +1}}.</td>
    <td>{{$val->broker_name}}</td>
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
    <td><a class="view-btn" data-toggle="modal1" data-target="#front-back-side1" href="javascript:void(0);" onclick="imageViewDoc('{{$val->identity_proof_front}}','{{$val->identity_proof_back}}')">View</a></td>
    <td><a class="view-btn" data-toggle="modal1" data-target="#front-back-side-21" href="javascript:void(0);" onclick="imageViewAdd('{{$val->address_proof_front}}','{{$val->address_proof_back}}')">View</a></td>
    <td> <img src="{{asset('broker/upload/images/'.$val->photograph)}}" width="50px" height="50px" alt=""></td>
    <!-- <td> <img src="http://127.0.0.1:8000/admin/banner-image/2693.png" width="50px" height="50px" alt=""></td> -->
    <td>
        @if ($val->videograph)
            
        <video width="70" height="70" controls autoplay>
            <source src="{{asset('broker/upload/images/'.$val->videograph)}}" type="video/mp4">
            <source src="{{asset('broker/upload/images/'.$val->videograph)}}" type="video/ogg">
            <!-- <source src="http://127.0.0.1:8000/admin/banner-image/7688.mp4" type="video/mp4">
            <source src="http://127.0.0.1:8000/admin/banner-image/7688.mp4" type="video/ogg"> -->
        </video>
        @endif
    </td>
    <td>
        @if($val->call_schedule)
            {{date('M d, Y',strtotime($val->call_schedule))}}
        @endif
    </td>
    <td>
        <div class="toggle-btn">
            <p>Approve</p>
            <label class="switch">
                <input type="checkbox" {{$val->is_doc_veifyed ==1 ? 'checked':''}} onclick="handelChange('{{$val->id}}')">
                <span class="slider round"></span>
            </label>
            <p>Decline</p>
        </div>
    </td>
    <td>{{$val->status ==1 ? 'Verified':'Pending'}}</td>
</tr>
    @endforeach