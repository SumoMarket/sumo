<div  class="table-responsive">
                    <table>
                        <tbody>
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
                                <th>Sumo Verified</th>
                                <th>KYC Verified</th>
                                <th>Status</th>
                            </tr>
                            @foreach($data as $index=>$val)
                            <tr>
                                <td>{{$index + $data->firstItem()}}.</td>
                                <td>{{$val->broker_name}}</td>
                                <td>{{!empty($val->created_at)?date("d-m-Y",strtotime($val->created_at)):''}}</td>
                                <td>{{!empty($val->created_at)?date("H:s:i",strtotime($val->created_at)):''}}</td>
                                <td>

                                    @if ($val->identity_proof==1)
                                    Driving Licence
                                    @elseif ($val->identity_proof == 2)
                                    Passport
                                    @elseif ($val->identity_proof == 3)
                                    Others
                                    @else

                                    @endif

                                </td>
                                <td><a class="view-btn" data-toggle="modal1" data-target="#front-back-side1" href="javascript:void(0);" onclick="imageViewDoc('{{$val->identity_proof_front}}','{{$val->identity_proof_back}}')">View</a></td>
                                <td><a class="view-btn" data-toggle="modal1" data-target="#front-back-side-21" href="javascript:void(0);" onclick="imageViewAdd('{{$val->address_proof_front}}','{{$val->address_proof_back}}')">View</a></td>
                                <td> <img src="{{asset('broker/upload/images/'.$val->photograph)}}" width="50px" height="50px" alt=""></td>
                                <!-- <td> <img src="http://127.0.0.1:8000/admin/banner-image/2693.png" width="50px" height="50px" alt=""></td> -->
                                <td>
                                    @if ($val->videograph)

                                    <video width="70" height="70" controls >
                                        <source src="{{asset('broker/upload/images/'.$val->videograph)}}" type="video/mp4">
                                        <source src="{{asset('broker/upload/images/'.$val->videograph)}}" type="video/ogg">
                                        <!-- <source src="http://127.0.0.1:8000/admin/banner-image/7688.mp4" type="video/mp4">
                                            <source src="http://127.0.0.1:8000/admin/banner-image/7688.mp4" type="video/ogg"> -->
                                    </video>
                                    @endif
                                </td>
                                <td>
                                    @if($val->call_schedule)
                                    {{date('d-m-Y',strtotime($val->call_schedule))}}
                                    @endif
                                </td>
                                <td>
                                    <div class="toggle-btn">
                                        <p>Decline</p>
                                        <label class="switch">
                                            <input type="checkbox" {{$val->sumo_varifyed ==1 ? 'checked':''}} onclick="handelChangeSumoVarifyed('{{$val->id}}')">
                                            <span class="slider round"></span>
                                        </label>
                                        <p>Approve</p>
                                    </div>
                                </td>
                                <td>
                                    <div class="toggle-btn">
                                        <p>Decline</p>
                                        <label class="switch">
                                            <input type="checkbox" {{$val->is_doc_veifyed ==1 ? 'checked':''}} onclick="handelChange('{{$val->id}}')">
                                            <span class="slider round"></span>
                                        </label>
                                        <p>Approve</p>
                                    </div>
                                </td>
                                <td>{{$val->is_doc_veifyed ==1 ? 'Verified':'Pending'}}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{$data->links('paginate.theam')}}
                </div>