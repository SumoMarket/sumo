<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http: //www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, user-scalable=no">
    <title>Broker | KYC Verification</title>
    @include('admin.include.header')
    @include('admin.include.tost')
    <!-- CSS -->
</head>

<body>
    <!-- SIDEBAR -->
    @include('admin/include.sidebar')
    <!-- SIDEBAR -->
    <!-- CONTENT -->
    <section id="content">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <!-- NAVBAR -->
        <nav>
            <i class='bx bx-menu'><i class="fal fa-bars"></i></i>
            <div class="influ-search">
            </div>
            <div class="admin-icon">
                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" id="Layer_1" x="0px" y="0px" viewBox="0 0 122.88 122.88" style="enable-background:new 0 0 122.88 122.88" xml:space="preserve">
                    <g>
                        <path d="M61.44,0c8.32,0,16.25,1.66,23.5,4.66l0.11,0.05c7.47,3.11,14.2,7.66,19.83,13.3l0,0c5.66,5.65,10.22,12.42,13.34,19.95 c3.01,7.24,4.66,15.18,4.66,23.49c0,8.32-1.66,16.25-4.66,23.5l-0.05,0.11c-3.12,7.47-7.66,14.2-13.3,19.83l0,0 c-5.65,5.66-12.42,10.22-19.95,13.34c-7.24,3.01-15.18,4.66-23.49,4.66c-8.31,0-16.25-1.66-23.5-4.66l-0.11-0.05 c-7.47-3.11-14.2-7.66-19.83-13.29L18,104.87C12.34,99.21,7.78,92.45,4.66,84.94C1.66,77.69,0,69.76,0,61.44s1.66-16.25,4.66-23.5 l0.05-0.11c3.11-7.47,7.66-14.2,13.29-19.83L18.01,18c5.66-5.66,12.42-10.22,19.94-13.34C45.19,1.66,53.12,0,61.44,0L61.44,0z M16.99,94.47l0.24-0.14c5.9-3.29,21.26-4.38,27.64-8.83c0.47-0.7,0.97-1.72,1.46-2.83c0.73-1.67,1.4-3.5,1.82-4.74 c-1.78-2.1-3.31-4.47-4.77-6.8l-4.83-7.69c-1.76-2.64-2.68-5.04-2.74-7.02c-0.03-0.93,0.13-1.77,0.48-2.52 c0.36-0.78,0.91-1.43,1.66-1.93c0.35-0.24,0.74-0.44,1.17-0.59c-0.32-4.17-0.43-9.42-0.23-13.82c0.1-1.04,0.31-2.09,0.59-3.13 c1.24-4.41,4.33-7.96,8.16-10.4c2.11-1.35,4.43-2.36,6.84-3.04c1.54-0.44-1.31-5.34,0.28-5.51c7.67-0.79,20.08,6.22,25.44,12.01 c2.68,2.9,4.37,6.75,4.73,11.84l-0.3,12.54l0,0c1.34,0.41,2.2,1.26,2.54,2.63c0.39,1.53-0.03,3.67-1.33,6.6l0,0 c-0.02,0.05-0.05,0.11-0.08,0.16l-5.51,9.07c-2.02,3.33-4.08,6.68-6.75,9.31C73.75,80,74,80.35,74.24,80.7 c1.09,1.6,2.19,3.2,3.6,4.63c0.05,0.05,0.09,0.1,0.12,0.15c6.34,4.48,21.77,5.57,27.69,8.87l0.24,0.14 c6.87-9.22,10.93-20.65,10.93-33.03c0-15.29-6.2-29.14-16.22-39.15c-10-10.03-23.85-16.23-39.14-16.23 c-15.29,0-29.14,6.2-39.15,16.22C12.27,32.3,6.07,46.15,6.07,61.44C6.07,73.82,10.13,85.25,16.99,94.47L16.99,94.47L16.99,94.47z" />
                    </g>
                </svg>
                Admin
            </div>
        </nav>
        <!-- NAVBAR -->
        <!-- MAIN -->
        <main>
            <div class="influ-strip-2">
                <div class="influ-search">
                    <form>
                        <label for="">
                            <input type="text" id="broker-kyc-search" placeholder="Search">
                            <button><img src="admin/images/search.png" alt=""></button>
                        </label>
                    </form>
                </div>
                <div class="influ-btns transcat-btn">
                    <form action="" class="filter_signup w-auto" style="margin-left: 10px;" method="get">
                        <input type="text" id="signup_date-3" class="date-range" autocomplete="off" value="{{ request()->get('daterange') != null ? request()->get('daterange') : '' }}" name="daterange" placeholder="Date Range">
                    </form>
                    <form action="{{route('broker_kyc_export_csv')}}" id="broker_kyc_form_filter" method="post" class="w-auto">
                        @csrf
                        <!-- <input type="text" id="datepicker" name="signup_date" placeholder="Date Range" class="influ-date-btn handelfilter"> -->
                        <div class="quotes">
                            <input type="hidden" name="searchkey_for_csv" id="searchkey_for_csv">
                            <div id="dropdown-btn-3" class="dropdown-btn">Status <i class="far fa-chevron-down"></i></div>
                            <div id="dropdown-3" class="dropdown" style="display: none">
                                <div class="quotes-list">
                                    <div id="search-value-3" class="search-value">
                                        <label class="influ-btns-label"><input type="checkbox" class="comman handelfilter" name="verified[]" value="1">Verified</label>
                                    </div>
                                    <div id="search-value-3" class="search-value">
                                        <!-- <label class="influ-btns-label"><input type="checkbox" class="comman" name="verified" value="0">unverified</label> -->
                                        <label class="influ-btns-label"><input type="checkbox" class="comman handelfilter" name="verified[]" value="0">Unverified</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- <button class="influ-btn" type="submit">Export CSV <img src="admin/images/export.png" alt=""></button> -->
                    </form>
                    <form action="{{route('broker_kyc_export_csv')}}" id="broker_kyc_form_filter" method="post" class="w-auto">
                        @csrf
                        <button type="submit" class="influ-btn">Export CSV <img src="admin/images/export.png" alt=""></button>
                    </form>
                </div>
            </div>
            <div class="influ-table">
                <div id="table-responsive-1" class="table-responsive">
                    <table>
                        <tbody id="valuee">
                            <tr>
                                <th>S. No.</th>
                                <th>Name</th>
                                 <th>Email</th>
                                <th>DOC Verify Date</th>
                                <th>DOC Verify Time</th>
                                <th>Document Type</th>
                                <th>Front Side & Back Side</th>
                               
                                <th>Photograph</th>
                               
                               <!--  <th>Call Schedule Date</th> -->
                                <th>Sumo Verified</th>
                                <th>KYC Verified</th>
                                <th>Status</th>
                            </tr>

                            @foreach($data as $index=>$val)

                            <tr>
                                <td>{{$index + $data->firstItem()}}.</td>
                                <td>{{$val->broker_name}}</td>
                                 <td>{{$val->email}}</td>
                                <td>{{!empty($val->doc_varify_date)?date("d-m-Y",strtotime($val->doc_varify_date)):''}}</td>
                                <td>{{!empty($val->doc_varify_date)?date("H:s:i",strtotime($val->doc_varify_date)):''}}</td>
                                <td>

                                    @if($val->identity_proof==1)
                                    Driving Licence
                                    @elseif ($val->identity_proof == 2)
                                    Passport
                                    @elseif ($val->identity_proof == 3)
                                    Others
                                    @else

                                    @endif

                                </td>
                                <td><a class="view-btn" data-toggle="modal1" data-target="#front-back-side1" href="javascript:void(0);" onclick="imageViewDoc('{{$val->identity_proof_front}}','{{$val->identity_proof_back}}')">View</a></td>
                                {{-- <td><a class="view-btn" data-toggle="modal1" data-target="#front-back-side-21" href="javascript:void(0);" onclick="imageViewAdd('{{$val->address_proof_front}}','{{$val->address_proof_back}}')">View</a></td> --}}

                               <td>
                                    @if(!empty($val->photograph) && $val->photograph != ' ')
                                        <!-- Display the photograph if it's not empty -->
                                        <a href="{{ asset('broker/upload/images/'.$val->photograph) }}" target="_blank">
                                            <img src="{{ asset('broker/upload/images/'.$val->photograph) }}" width="50px" height="50px" alt="">
                                        </a>
                                    @elseif(empty($val->photograph) && !empty($val->image))
                                        <!-- If photograph is empty but image is not, display the image -->
                                        <a href="{{ asset('broker/upload/images/'.$val->image) }}" target="_blank">
                                            <img src="{{ asset('broker/upload/images/'.$val->image) }}" width="50px" height="50px" alt="">
                                        </a>
                                    @else
                                        <!-- If both photograph and image are empty, display nothing -->
                                        <!-- You can leave it empty or add a default placeholder if needed -->
                                    @endif
                                </td>
                                <!-- <td> <img src="{{!empty($val->photograph) ? $val->photograph : asset('user/images/empty.jpg') }}" width="50px" height="50px" alt=""></td> -->

                                <!-- <td> <img src="http://127.0.0.1:8000/admin/banner-image/2693.png" width="50px" height="50px" alt=""></td> -->
                                {{-- <td>
                                    @if ($val->videograph)

                                    <video width="70" height="70" controls >
                                        <source src="{{asset('broker/upload/images/'.$val->videograph)}}" type="video/mp4">
                                        <source src="{{asset('broker/upload/images/'.$val->videograph)}}" type="video/ogg">
                                      
                                    </video>
                                    @endif
                                </td> --}}
                              <!--   <td>
                                    @if($val->call_schedule)
                                    {{date('d-m-Y',strtotime($val->call_schedule))}}
                                    @endif
                                </td> -->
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

                </div>
                {{$data->links('paginate.theam')}}
            </div>
        </main>
        <!-- MAIN -->
    </section>


    <!-- CONTENT -->
    <!-- LOGOUT-POPUP -->
    <div class="modal fade" id="logout-pop" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content clearfix">
                <div class="modal-body">
                    <div class="logout-in">
                        <img src="admin/images/logout.png" alt="">
                        <p>Are you sure you want to logout?</p>
                        <form>
                            <a href="" type="button" class="logout-in-btn logout-in-btn-red" data-dismiss="modal" aria-label="Close">Cancel</a>
                            <a href="/logout" class="logout-in-btn-2">Logout</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- LOGOUT-POPUP -->
    <!-- FRONT-BACK SIDE -->
    <div class="modal fade front-back-side" id="front-back-side" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog modal-dialog-edit" role="document">
            <div class="modal-content clearfix">
                <div class="modal-heading">
                    <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                    <h1>Front Side & Back Side</h1>
                </div>
                <div class="modal-body">
                    <div class="edit-in">
                        <form method="POST" id="image_lavel" class="doc-view">
                            @csrf

                            <label for="">Front Side</label>
                            <img src="admin/images/doc-view.png" alt="">
                            <label for="">Back Side</label>
                            <img src="admin/images/doc-view.png" alt="">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- FRONT-BACK SIDE -->
    <!-- FRONT-BACK SIDE-2 -->
    <div class="modal fade front-back-side" id="front-back-side-2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog modal-dialog-edit" role="document">
            <div class="modal-content clearfix">
                <div class="modal-heading">
                    <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                    <h1>Address Proof</h1>
                </div>
                <div class="modal-body">
                    <div class="edit-in">
                        <form method="POST" id="image_lavel_2" class="doc-view">
                            @csrf
                            <label for="">Front Side</label>
                            <img src="admin/images/doc-view.png" alt="">
                            <label for="">Back Side</label>
                            <img src="admin/images/doc-view.png" alt="">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- FRONT-BACK SIDE-2 -->
    <!-- JS -->
    @include('admin.include.footer')
    <!-- DATEPICKER -->
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="/resources/demos/style.css">
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
    <!-- ================================================================================================= -->
    <!-- ================================================================================================= -->
    <!-- ================================================================================================= -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
    <script>
        $(function() {
            $('input[name="daterange"]').daterangepicker({
                opens: 'left',
                autoUpdateInput: false,
            }, function(start, end, label) {
                let date = start.format('MM/DD/YYYY') + '-' + end.format('MM/DD/YYYY')
                $('#signup_date-3').val(date);
            });
        });
    </script>

<script>
		$(document).on("click", ".applyBtn", function() {

			$(".filter_signup").submit();
		});

		function user_filter() {
			$(".filter_signup").submit();
		}
	</script>
    <!-- DATEPICKER -->
    <script>
        function imageViewDoc(front, back) {
            let image = '';

            const frontExt = front ? front.split('.').pop().toLowerCase() : '';
            const backExt = back ? back.split('.').pop().toLowerCase() : '';

            if (front || back) {
                image += `<label for="">Front Side</label>`;
                if (frontExt === 'pdf') {
                    image += `
                        <embed src="broker/upload/images/${front}" type="application/pdf" width="100px" height="100px" />
                        <br><a href="broker/upload/images/${front}" download style="color:#007bff;">⬇ Download PDF</a>
                    `;
                } else {
                    image += `
                        <a href="broker/upload/images/${front}" download>
                            <img src="broker/upload/images/${front}" alt="" style="max-width: 100px;" />
                        </a>
                    `;
                }

                image += `<label for="">Back Side</label>`;
                if (backExt === 'pdf') {
                    image += `
                        <embed src="broker/upload/images/${back}" type="application/pdf" width="100px" height="100px" />
                        <br><a href="broker/upload/images/${back}" download style="color:#007bff;">⬇ Download PDF</a>
                    `;
                } else {
                    image += `
                        <a href="broker/upload/images/${back}" download>
                            <img src="broker/upload/images/${back}" alt="" style="max-width: 100px;" />
                        </a>
                    `;
                }

            } else {
                image = `
                    <label for="">Front Side</label>
                    <img src="admin/images/doc-view.png" alt="">
                    <label for="">Back Side</label>
                    <img src="admin/images/doc-view.png" alt="">
                `;
            }

            $('#image_lavel').html(image);
            $('#front-back-side').modal('show');
        }


        function imageViewAdd(front, back) {
            let image = '';

            const frontExt = front ? front.split('.').pop().toLowerCase() : '';
            const backExt = back ? back.split('.').pop().toLowerCase() : '';

            if (front || back) {
                image += `<label for="">Front Side</label>`;
                if (frontExt === 'pdf') {
                    image += `
                        <embed src="broker/upload/images/${front}" type="application/pdf" width="100px" height="100px" />
                        <br><a href="broker/upload/images/${front}" download style="color:#007bff;">⬇ Download PDF</a>
                    `;
                } else {
                    image += `
                        <a href="broker/upload/images/${front}" download>
                            <img src="broker/upload/images/${front}" alt="" style="max-width: 100px;" />
                        </a>
                    `;
                }

                image += `<label for="">Back Side</label>`;
                if (backExt === 'pdf') {
                    image += `
                        <embed src="broker/upload/images/${back}" type="application/pdf" width="100px" height="100px" />
                        <br><a href="broker/upload/images/${back}" download style="color:#007bff;">⬇ Download PDF</a>
                    `;
                } else {
                    image += `
                        <a href="broker/upload/images/${back}" download>
                            <img src="broker/upload/images/${back}" alt="" style="max-width: 100px;" />
                        </a>
                    `;
                }

            } else {
                image = `
                    <label for="">Front Side</label>
                    <img src="admin/images/doc-view.png" alt="">
                    <label for="">Back Side</label>
                    <img src="admin/images/doc-view.png" alt="">
                `;
            }

            $('#image_lavel_2').html(image);
            $('#front-back-side-2').modal('show');
        }


        function handelChange(id) {
            // console.log('id',id);

            $.ajax({
                // cache: false,
                url: '{{route("broker_change_status")}}',
                type: 'post',
                // contentType: 'application/json;charset=utf=8',
                dataType: 'json',
                data: JSON.stringify({
                    id
                }), //form.serialize()
                processData: false,
                contentType: 'application/json; charset=utf-8',
                success: function(res) {

                    // console.log('responce',res);
                    if (res.status == 200) {
                        toastr.success('success');
                        setTimeout(function() {
                            window.location.reload();
                        }, 2000);
                    } else {
                        $.each(res.errors, function(field_name, error) {
                            toastr.error(error);
                            // $(document).find('[name='+field_name+']').after('<span class="text-strong text-danger">' +error+ '</span>');
                        });
                        setTimeout(function() {
                            window.location.reload();
                        }, 5000);
                    }
                },
                error: function(result) {
                    alert(result);
                }
            });

        }

        function handelChangeSumoVarifyed(id) {
            // console.log('id',id);

            $.ajax({
                // cache: false,
                url: '{{route("broker_change_sumo_varify_status")}}',
                type: 'post',
                // contentType: 'application/json;charset=utf=8',
                dataType: 'json',
                data: JSON.stringify({
                    id
                }), //form.serialize()
                processData: false,
                contentType: 'application/json; charset=utf-8',
                success: function(res) {

                    // console.log('responce',res);
                    if (res.status == 200) {
                        toastr.success('success');
                        setTimeout(function() {
                            window.location.reload();
                        }, 2000);
                    } else {
                        $.each(res.errors, function(field_name, error) {
                            toastr.error(error);
                            // $(document).find('[name='+field_name+']').after('<span class="text-strong text-danger">' +error+ '</span>');
                        });
                        setTimeout(function() {
                            window.location.reload();
                        }, 5000);
                    }
                },
                error: function(result) {
                    alert(result);
                }
            });

        }
    </script>

    <script>
        $('.handelfilter').change(() => {
            filterSearchBrokerKYC();
        })
    </script>
</body>

</html>
