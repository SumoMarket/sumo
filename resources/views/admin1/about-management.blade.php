<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http: //www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, user-scalable=no">
        <title>About Management</title>
        <!-- <link href="https://fonts.googleapis.com/css2?family=Aleo:ital,wght@0,300;0,400;0,700;1,300;1,400;1,700&display=swap" rel="stylesheet">
        <link href="admin/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
        <link href="admin/css/bootstrap-theme.min.css" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.15.4/css/all.css">
        <link href="admin/css/animation.css" rel="stylesheet" type="text/css">
        <link href="admin/font/stylesheet.css" rel="stylesheet" type="text/css" />
        <link href="admin/css/custom.css" rel="stylesheet" type="text/css" />
        <link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
        <link href="admin/css/style.css" rel="stylesheet" type="text/css" />
        <link href="admin/css/responsive.css" rel="stylesheet" type="text/css" /> -->
        @include('admin.include.header')
        <script src="{{asset('public/ckeditor4/ckeditor.js')}}"></script>
        <!-- CSS -->
    </head>
    <style>
    #valuee tr th
    {
    padding-left: 20px;
    }
    #valuee tr td
    {
    padding-left: 20px;
    }
    #myModal-1 .modal-content {
    border-radius: 10px;
    overflow: hidden;
}
    </style>
    <body>
        <!-- SIDEBAR -->
        @include('admin.include.sidebar')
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
            <main class="bg-light">
                <!-- how to work buyer start -->
                <div class="influ-table">
                    <div id="table-responsive-1" class="table-responsive mb-4">
                        <h1>About Sumo</h1>
                        <table>
                            <tbody id="valuee" class="text-left">
                                <tr>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th style="width: 500px;">Decription</th>
                                    <th>Action</th>
                                </tr>
                                <tr>
                                    <td class="pdf-icn">
                                        <img src="{{asset('frontend/images/about-us/'.$data->image)}}" width="50px" height="50px" alt="">
                                    </td>
                                    <td>{{$data->title}}</td>
                                    <td>{{$data->description}}</td>
                                    <td class="table-butns">
                                        @if($data->status =='1')
                                        <a href="/deactive_about_sumo/{{$data->id}}">Active</a>
                                        @else
                                        <a href="/active_about_sumo/{{$data->id}}">Deactive</a>
                                        @endif
                                        <a href="#" class="edit-about-sumo" data-toggle="modal" id="{{$data->id}}" data-target="#myModal-1">Edit</a>
                                        <!-- <a href="/delete_buyer_sumo_work/{{$data->id}}" onclick="return confirm('Are you sure to delete?')" class="show-modal">
                                            Delete
                                        </a> -->
                                    </td>
                                </tr>
                                
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- why sumo ? -->
                <div class="influ-table">
                    <div id="table-responsive-1" class="table-responsive mb-4">
                        <h1>Why Sumo</h1>
                        <table>
                            <tbody id="valueee" class="text-left">
                                <tr>
                                    <!-- <th>Image</th> -->
                                    <th>Title</th>
                                    <th style="width: 500px;">Decription</th>
                                    <th>Action</th>
                                </tr>
                                <tr>
                                    <!-- <td class="pdf-icn">
                                        <img src="{{asset('frontend/images/about-us/'.$data->image)}}" width="50px" height="50px" alt="">
                                    </td> -->
                                    <td>{{$why_sumo->title}}</td>
                                    <td>{{$why_sumo->description}}</td>
                                    <td class="table-butns">
                                        @if($why_sumo->status =='1')
                                        <a href="/deactive_why_sumo/{{$why_sumo->id}}">Active</a>
                                        @else
                                        <a href="/active_why_sumo/{{$why_sumo->id}}">Deactive</a>
                                        @endif
                                        <a href="#" class="edit-why-sumo" data-toggle="modal" id="{{$why_sumo->id}}" data-target="#myModal-10">Edit</a>
                                        <!-- <a href="/delete_buyer_sumo_work/{{$why_sumo->id}}" onclick="return confirm('Are you sure to delete?')" class="show-modal" disabled>
                                            Delete
                                        </a> -->
                                    </td>
                                </tr>
                                
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- why sumo ? -->
                <!-- how to sumo work buyer end -->
                <div class="influ-table">
                    <div id="table-responsive-1" class="table-responsive mb-4">
                        <h1>For Buyers</h1>
                        <table>
                            <tbody id="valuee" class="text-left">
                                <tr>
                                    <th>Title</th>
                                    <th style="width: 300px;">Decription</th>
                                    <th>Heading</th>
                                    <th>Sub-Heading</th>
                                    <th>Details</th>
                                    <th>Action</th>
                                </tr>
                                @foreach($buyer as $index=>$val)
                                <tr>
                                    <!-- <td>{{$index +1}}.</td> -->
                                    <!-- <td class="pdf-icn">
                                        <img src="{{--$val->image--}}" width="50px" height="50px" alt="">
                                    </td> -->
                                    <td>{{$val->title}}</td>
                                    <td>{{$val->description}}</td>
                                    <td>{{$val->heading}}</td>
                                    <td>{{$val->subheading_1}}</td>
                                    <td>{{$val->detail_1}}</td>
                                    <td class="table-butns">
                                   
                                        @if($val->status =='1')
                                        <a href="/deactive_buyer_sumo_about/{{$val->id}}">Active</a>
                                        @else
                                        <a href="/active_buyer_sumo_about/{{$val->id}}">Deactive</a>
                                        @endif
                                        <!-- <a href="#"><img src="admin/images/disable.png" alt="" class="editbanner" data-toggle="modal" id="{{$val->id}}" data-target="#myModal-3"></a> -->
                                        <a href="#" class="edit-buyer-sumo" data-toggle="modal" id="{{$val->id}}"  data-target="#myModal-3">Edit</a>
                                        <!-- <a href="/delete_buyer_sumo_work/{{$val->id}}" onclick="return confirm('Are you sure to delete?')" class="show-modal" aria-disabled="true" disabled>
                                            Delete
                                        </a> -->
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="influ-table">
                    <div id="table-responsive-1" class="table-responsive mb-4">
                        <h1>For Brokers</h1>
                        <table>
                            <tbody id="valuee" class="text-left">
                                <tr>
                                    <th>Title</th>
                                    <th style="width: 300px;">Decription</th>
                                    <th>Heading</th>
                                    <th>Sub-Heading</th>
                                    <th>Details</th>
                                    <th>Action</th>
                                </tr>
                                @foreach($broker as $index=>$val)
                                <tr>
                                    <!-- <td>{{$index +1}}.</td> -->
                                    <!-- <td class="pdf-icn">
                                        <img src="{{--$val->image--}}" width="50px" height="50px" alt="">
                                    </td> -->
                                    <td>{{$val->title}}</td>
                                    <td>{{$val->description}}</td>
                                    <td>{{$val->heading}}</td>
                                    <td>{{$val->subheading_1}}</td>
                                    <td>{{$val->detail_1}}</td>
                                    <td class="table-butns">
                                   
                                        @if($val->status =='1')
                                        <a href="/deactive_buyer_sumo_about/{{$val->id}}">Active</a>
                                        @else
                                        <a href="/active_buyer_sumo_about/{{$val->id}}">Deactive</a>
                                        @endif
                                        <!-- <a href="#"><img src="admin/images/disable.png" alt="" class="editbanner" data-toggle="modal" id="{{$val->id}}" data-target="#myModal-3"></a> -->
                                        <a href="#" class="edit-buyer-sumo" data-toggle="modal" id="{{$val->id}}"  data-target="#myModal-3">Edit</a>
                                        <!-- <a href="/delete_buyer_sumo_work/{{$val->id}}" onclick="return confirm('Are you sure to delete?')" class="show-modal" aria-disabled="true" disabled>
                                            Delete
                                        </a> -->
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="influ-table">
                    <div id="table-responsive-1" class="table-responsive mb-4">
                        <h1>Mission, Vision & Values</h1>
                        <table>
                            <tbody id="valuee" class="text-left">
                                @forelse ($mission as $data)
                                <tr>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th style="width: 500px;">Decription</th>
                                    <th>Action</th>
                                </tr>
                                <tr>
                                    <td class="pdf-icn">
                                        <img src="{{asset('frontend/images/about-us/'.$data->image)}}" width="50px" height="50px" alt="">
                                    </td>
                                    <td>{{$data->title}}</td>
                                    <td>{{$data->description}}</td>
                                    <td class="table-butns">
                                        @if($data->status =='1')
                                        <a href="/deactive_about_sumo/{{$data->id}}">Active</a>
                                        @else
                                        <a href="/active_about_sumo/{{$data->id}}">Deactive</a>
                                        @endif
                                        <a href="#" class="edit-about-sumo" data-toggle="modal" id="{{$data->id}}" data-target="#myModal-1">Edit</a>
                                        <!-- <a href="/delete_buyer_sumo_work/{{$data->id}}" onclick="return confirm('Are you sure to delete?')" class="show-modal">
                                            Delete
                                        </a> -->
                                    </td>
                                </tr>
                                @empty
                                    
                                @endforelse
                              
                                
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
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
        <!-- EDIT-POPUP -->
        <!-- how to sumo work -->
        <div class="modal fade" id="myModal-2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
            <div class="modal-dialog modal-dialog-edit" role="document">
                <div class="modal-content clearfix">
                    <div class="modal-heading">
                        <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="edit-in">
                            <form action="{{url('update_sumo_work')}}" enctype="multipart/form-data" method="POST">
                                @csrf
                                <label for="">Title</label>
                                <input class="edit-in_txt-2" type="text" id="title" name="title">
                                
                                <input type="hidden" name="id" id="id">
                                <label for="">Description</label>
                                <textarea name="description" id="description" rows="4" cols="50"></textarea>
                                <input class="login-btn edit-in_btn" type="submit" value="Submit">
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- edit how to sumo work -->
        <!-- how to sumo work buyer  -->
        <div class="modal fade" id="myModal-1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
            <div class="modal-dialog modal-dialog-edit" role="document">
                <div class="modal-content clearfix">
                    <div class="modal-heading">
                        <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="edit-in">
                            <form action="{{url('update_about_sumo')}}" enctype="multipart/form-data" method="POST">
                                @csrf
                                <label for="">Title</label>
                                <input class="edit-in_txt-6" type="text" id="about-title" name="title">
                                <input class="edit-in_txt-2" type="file" id="image" name="image" accept="image/*">
                                <span id="image_preview"></span>
                                <input type="hidden" name="id" id="about_id">
                                <label for="">Description</label>
                                <textarea name="description" id="about-description" rows="4" cols="50"></textarea>
                                
                                <input class="login-btn edit-in_btn" type="submit" value="Submit">
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- how to sumo work buyer -->
        <!-- how to sumo work buyer  -->
        <div class="modal fade" id="myModal-10" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
            <div class="modal-dialog modal-dialog-edit" role="document">
                <div class="modal-content clearfix">
                    <div class="modal-heading">
                        <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="edit-in">
                            <form action="{{url('update_about_sumo')}}" enctype="multipart/form-data" method="POST">
                                @csrf
                                <label for="">Title</label>
                                <input class="edit-in_txt-6" type="text" id="about-title-10" name="title">
                                <input type="hidden" name="id" id="why_id">
                                <label for="">Description</label>
                                <textarea name="description" id="about-description-10" rows="4" cols="50"></textarea>
                                
                                <input class="login-btn edit-in_btn" type="submit" value="Submit">
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- how to sumo work buyer -->
        <!-- how to sumo work buyer  -->
        <div class="modal fade" id="myModal-4" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
            <div class="modal-dialog modal-dialog-edit" role="document">
                <div class="modal-content clearfix">
                    <div class="modal-heading">
                        <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="edit-in">
                            <form action="{{url('update_broker_sumo_work')}}" enctype="multipart/form-data" method="POST">
                                @csrf
                                <label for="">Title</label>
                                <input class="edit-in_txt-6" type="text" id="broker_title" name="title">
                                <input type="hidden" name="id" id="broker_id">
                                <label for="">Description</label>
                                <textarea name="description" id="broker_description" rows="4" cols="50"></textarea>
                                <input class="edit-in_txt-2" type="file" id="broker_image" name="image">
                                <h3 id="broker_image_1" style="width: 100px; height: 100px; object-fit: cover; display: inline-block;"></h3>
                                <input class="login-btn edit-in_btn" type="submit" value="Submit">
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- how to sumo work buyer -->
        <!-- how to sumo work buyer  -->
        <div class="modal fade" id="myModal-3" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
            <div class="modal-dialog modal-dialog-edit" role="document">
                <div class="modal-content clearfix">
                    <div class="modal-heading">
                        <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="edit-in">
                            <form action="{{url('update_buyer_sumo_about')}}" enctype="multipart/form-data" method="POST">
                                @csrf
                                <label for="">Title</label>
                                <input class="edit-in_txt-6" type="text" id="buyer_title" name="title">
                                <input type="hidden" name="id" id="buyer_id">
                                <label for="">Description</label>
                                <textarea name="description" id="buyer_description" rows="4" cols="50"></textarea>
                                <label for="">Heading</label>
                                <input class="edit-in_txt-6" type="text" id="buyer_heading" name="heading">
                                <label for="">1. SubHeading</label>
                                <input class="edit-in_txt-6" type="text" id="buyer_subheading_1" name="subheading_1">
                                <label for=""> Detail</label>
                                <textarea name="detail_1" id="buyer_detail_1" rows="4" cols="50"></textarea>
                                <label for="">2. SubHeading</label>
                                <input class="edit-in_txt-6" type="text" id="buyer_subheading_2" name="subheading_2">
                                <label for="">Detail</label>
                                <textarea name="detail_2" id="buyer_detail_2" rows="4" cols="50"></textarea>
                                <label for="">3. SubHeading</label>
                                <input class="edit-in_txt-6" type="text" id="buyer_subheading_3" name="subheading_3">
                                <label for="">Detail</label>
                                <textarea name="detail_3" id="buyer_detail_3" rows="4" cols="50"></textarea>
                                <!-- <h3 id="buyer_image_1" style="width: 100px; height: 100px; object-fit: cover; display: inline-block;"></h3> -->
                                <input class="login-btn edit-in_btn" type="submit" value="Submit">
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- how to sumo work buyer -->
        <!-- JS -->
        <!-- <script src="admin/js/jquery.js" type="text/javascript"></script>
        <script src="admin/js/bootstrap.min.js" type="text/javascript"></script>
        <script src="admin/js/custom.js" type="text/javascript"></script>
        <script src="admin/js/animation.js" type="text/javascript"></script>
        <script src="admin/js/datepicker.js" type="text/javascript"></script>
        <script src="admin/js/buyer_search.js" type="text/javascript"></script> -->
        @include('admin.include.footer')
        <!-- edit_market_place -->
        <script>
        $('.edit-about-sumo').click(function() {
        var id = $(this).attr('id');
        $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: 'POST',
        url: "/edit_about_sumo",
        data: {
        id: id
        },
        dataType: "json",
        success: function(response) {
        if (response) {
        $('#about-description').val(response.description);
        $('#about-title').val(response.title);
        // $('#image').val(response.image);
        $('#image_preview').html(`<image src="frontend/images/about-us/${response.image}" class="img-thumbnail" width="100" height="100" />`);
        $('#about_id').val(response.id);
        } else {
        console.log('Error')
        }
        }
        });
        });
        </script>
        <script>
        $('.edit-why-sumo').click(function() {
        var id = $(this).attr('id');
        $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: 'POST',
        url: "/edit_about_sumo",
        data: {
        id: id
        },
        dataType: "json",
        success: function(response) {
        if (response) {
        $('#about-description-10').val(response.description);
        $('#about-title-10').val(response.title);
        // $('#image').val(response.image);
        // $('#image_preview').html(`<image src="frontend/images/about-us/${response.image}" class="img-thumbnail" width="100" height="100" />`);
        $('#why_id').val(response.id);
        } else {
        console.log('Error')
        }
        }
        });
        });
        </script>
        <!-- edit_market_place -->
        <!-- edit_buyer_sumo -->
        <script>
        $('.edit-buyer-sumo').click(function() {
            var id = $(this).attr('id');
            // console.log('shdjsa',id);

        $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: 'POST',
        url: "/edit_buyer_sumo_about",
        data: {
        id: id
        },
        dataType: "json",
        success: function(response) {
        if (response.data) {
        $('#buyer_description').val(response.data.description);
        $('#buyer_title').val(response.data.title);
        $('#buyer_id').val(response.data.id);
        $('#buyer_heading').val(response.data.heading);
        $('#buyer_subheading_1').val(response.data.subheading_1);
        $('#buyer_detail_1').val(response.data.detail_1);
        $('#buyer_subheading_2').val(response.data.subheading_2);
        $('#buyer_detail_2').val(response.data.detail_2);
        $('#buyer_subheading_3').val(response.data.subheading_3);
        $('#buyer_detail_3').val(response.data.detail_3);
        // $('#buyer_image_1').html('<img src="frontend/images/about-us/' + response.image + '" class="img-thumbnail" width="100" height="100" />');
        } else {
        console.log('Error')
        }
        }
        });
        });
        </script>
        <!-- edit_buyer_sumo -->
        <!-- edit_broker_sumo -->
        <script>
        $('.edit-broker-sumo').click(function() {
        var id = $(this).attr('id');
        $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: 'POST',
        url: "/edit_broker_sumo_work",
        data: {
        id: id
        },
        dataType: "json",
        success: function(response) {
        if (response) {
        $('#broker_description').val(response.description);
        $('#broker_title').val(response.title);
        $('#broker_id').val(response.id);
        $('#broker_image_1').html('<img src="' + response.image + '" class="img-thumbnail" width="100" height="100" />');
        } else {
        console.log('Error')
        }
        }
        });
        });
        </script>
        <!-- edit_buyer_sumo -->
        <script>
        $(function() {
        $("#datepicker").datepicker();
        });
        $(function() {
        $("#datepicker-2").datepicker();
        });
        </script>
        <script>
        CKEDITOR.replace('exampleFormControlTextarea1');
        </script>
        <script>
        CKEDITOR.replace('exampleFormControlTextarea1');
        </script>
        <!-- datpicker -->
    </body>
</html>