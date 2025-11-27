<tr>
                            <th>S. No.</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Subject</th>
                            <th>Message</th>
                            <th>Action</th>
                            <th>Status</th>
                        </tr>
                            @foreach($data as $index=>$val)
                            <tr>
                                <td>{{$index +1}}.</td>
                                <td>{{$val->name}}</td>
                                <td>{{$val->email}}</td>
                                <td>{{date("M d, Y",strtotime($val->created_at))}}</td>
                                <td>{{date("H:s:i",strtotime($val->created_at))}}</td>
                                <td>{{$val->subject}}</td>
                                <td>{{$val->message}} </td>
                            
                                <td>
                                    <a target="_top" href="mailto:{{$val->email}}?subject={{$val->subject}}">
                                <button class="respond-btn" type="button" >Respond</button></a>
                                </td>
                                <td>
                                        <div class="toggle-btn">
                                            <p>Unresolved</p>
                                            <label class="switch">
                                                <input type="checkbox" {{$val->status==1?'checked':''}} onclick="changeStataus('{{$val->id}}')">
                                                <span class="slider round"></span>
                                            </label>
                                            <p>Resolved</p>
                                        </div>
                                    </td>
                            </tr>
                            @endforeach