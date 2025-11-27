<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http: //www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

    <head>

        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

        <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, user-scalable=no">

        <title>Market Place | Manage Home</title>

        <!-- <link href="https://fonts.googleapis.com/css2?family=Aleo:ital,wght@0,300;0,400;0,700;1,300;1,400;1,700&display=swap" rel="stylesheet">

        <link href="admin/css/bootstrap.min.css" rel="stylesheet" type="text/css" />

        <link href="admin/css/bootstrap-theme.min.css" rel="stylesheet" type="text/css" />

        <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.15.4/css/all.css">

        <link href="admin/css/animation.css" rel="stylesheet" type="text/css">

        <link href="admin/font/stylesheet.css" rel="stylesheet" type="text/css" />

        <link href="admin/css/custom.css" rel="stylesheet" type="text/css" />

        <link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>

        <link href="admin/css/style.css" rel="stylesheet" type="text/css" />

        <link href="admin/css/responsive.css" rel="stylesheet" type="text/css" />

        <script src="public/ckeditor4/ckeditor.js"></script> -->

        @include('admin.include.header')
        <script src="{{asset('ckeditor4/ckeditor.js')}}"></script>

       {{-- @include('admin.include.tost') --}}







        <!-- CSS -->

    </head>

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

                <div class="market-place">

                    <div class="market-place-inner">

                        <a href="#" class="editmarket"  data-toggle="modal" id="{{$market_place->id}}" data-target="#myModal-2"><img  src="admin/images/edit.png" alt="ff"></a>

                        <h1>{{$market_place->title}}</h1>

                        <p>{{$market_place->description}} </p>

                    </div>

                    <div class="row">

                        <div class="col-lg-6">

                            <div class="market-place-inner bg-light">

                                <a href="#" class="editbuyer"  data-toggle="modal" id="{{$buyer->id}}" data-target="#myModal-3"><img src="admin/images/edit.png" alt="ff"></a>

                                <h1>{{$buyer->title}}</h1>

                                <p>{{$buyer->description}}</p>

                                <ul>

                                    <li><img src="{{asset('admin/common-image/'.$buyer->image1)}}" alt=""></li>

                                    <li><img src="{{asset('admin/common-image/'.$buyer->image2)}}" alt=""></li>

                                    <li><img src="{{asset('admin/common-image/'.$buyer->image3)}}" alt=""></li>

                                </ul>

                            </div>

                        </div>

                        <div class="col-lg-6">

                            <div class="market-place-inner bg-light">

                                <a href="#"  class="editbroker"  data-toggle="modal" id="{{$broker->id}}" data-target="#myModal-4"><img src="admin/images/edit.png" alt=""></a>

                                <h1>{{$broker->title}}</h1>

                                <p>{{$broker->description}}</p>

                                <ul>

                                    <li><img src="{{asset('admin/common-image/'.$broker->image1)}}" alt=""></li>

                                    <li><img src="{{asset('admin/common-image/'.$broker->image2)}}" alt=""></li>

                                    <li><img src="{{asset('admin/common-image/'.$broker->image3)}}" alt=""></li>

                                </ul>

                            </div>

                        </div>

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

        <!-- Edit Market Place 2.0 -->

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

                            <form action="{{url('update_market_place')}}" enctype="multipart/form-data" method="POST">

                                @csrf

                                <label for="">Title</label>

                                <input class="edit-in_txt-6" type="text" id="title" name="title">

                                <input type="hidden" name="id" id="id">

                                <label for="">Description</label>

                                <textarea name="description" id="description" rows="4" cols="50"></textarea>

                                <!-- <input class="login-btn edit-in_btn" type="button" value="Save" data-dismiss="modal" data-toggle="modal" data-target="#add-banner-succ"> -->

                                <input class="login-btn edit-in_btn" type="submit" value="Save" data-dismiss="modal1" data-toggle="modal1" data-target="#add-banner-succ1">

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- edit_market_place -->

        <!-- Edit Buyer-->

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

                            <form action="{{url('update_buyer')}}" enctype="multipart/form-data" method="POST">

                                @csrf

                                <label for="">Title</label>

                                <input class="edit-in_txt-6" type="text" id="buyer_title" name="title">

                                <label for="">Highlights 1</label>

                                <input class="edit-in_txt-6" type="text" id="Highlights_1" name="Highlights_1">

                                <label for="">Highlights 2</label>

                                <input class="edit-in_txt-6" type="text" id="Highlights_2" name="Highlights_2">

                                <label for=""> Highlights 3</label>

                                <input class="edit-in_txt-6" type="text" id="Highlights_3" name="Highlights_3">

                                <label for="">Image </label>

                                <input class="edit-in_txt-2" type="file"  name="image1">

                                <h3 id="image1" class="image-thumb" style="width: 100px; height: 100px; object-fit: cover; display: inline-block;"></h3>

                                <label for="">Image</label>

                                <input class="edit-in_txt-2" type="file"  name="image2">

                                <h3 id="image2" class="image-thumb" style="width: 100px; height: 100px; object-fit: cover; display: inline-block;"></h3>

                                <label for="">Image</label>

                                <input class="edit-in_txt-2" type="file"  name="image3">

                                <h3 id="image3" class="image-thumb" style="width: 100px; height: 100px; object-fit: cover; display: inline-block;"></h3>

                                <input type="hidden" name="id" id="buyer_id">

                                <label for="">Description</label>

                                <textarea name="description" id="buyer_description" rows="4" cols="50"></textarea>

                                <!-- <input class="login-btn edit-in_btn" type="submit" value="Save" data-dismiss="modal1" data-toggle="modal1" data-target="#add-banner-succ1"> -->

                                <input class="login-btn edit-in_btn" type="submit" value="Save" data-dismiss="modal1" data-toggle="modal1" data-target="#add-banner-succ1">

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- edit_buyer -->

        

        <!-- Edit Broker-->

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

                            <form action="{{url('update_broker')}}" enctype="multipart/form-data" method="POST" id="update_b">

                                @csrf

                                <label for="">Title</label>

                                <input class="edit-in_txt-6" type="text" id="broker_title" name="title">

                                <label for="">Highlights 1</label>

                                <input class="edit-in_txt-6" type="text" id="Highlights_4" name="Highlights_1">

                                <label for="">Highlights 2</label>

                                <input class="edit-in_txt-6" type="text" id="Highlights_5" name="Highlights_2">

                                <label for=""> Highlights 3</label>

                                <input class="edit-in_txt-6" type="text" id="Highlights_6" name="Highlights_3">



                                <label for="">Image </label>

                                <input class="edit-in_txt-2" type="file"  name="image1">

                                <h3 id="image4" class="image-thumb" style="width: 100px; height: 100px; object-fit: cover; display: inline-block;"></h3>

                                <label for="">Image</label>

                                <input class="edit-in_txt-2" type="file"  name="image2">

                                <h3 id="image5" class="image-thumb" style="width: 100px; height: 100px; object-fit: cover; display: inline-block;"></h3>

                                <label for="">Image</label>

                                <input class="edit-in_txt-2" type="file"  name="image3">

                                <h3 id="image6" class="image-thumb" style="width: 100px; height: 100px; object-fit: cover; display: inline-block;"></h3>

                                <input type="hidden" name="id" id="broker_id">

                                <label for="">Description</label>

                                <textarea name="description" id="broker_description" rows="4" cols="50"></textarea>

                                <input class="login-btn edit-in_btn" type="submit" value="Save" data-dismiss="modal1" data-toggle="modal1" data-target="#add-banner-succ1">

                                <!-- <input class="login-btn edit-in_btn" type="button" value="Save" data-dismiss="modal" data-toggle="modal" data-target="#add-banner-succ"> -->

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- edit_broker -->

        <!-- Add-Banner-Successfully -->

        <div class="modal fade" id="add-banner-succ" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">

            <div class="modal-dialog modal-dialog-edit" role="document">

                <div class="modal-content clearfix">

                    <div class="modal-heading">

                        <h1>Saved successfully!</h1>

                    </div>

                    <div class="modal-body">

                        <div class="edit-in">

                            <form action="{{--url('add_banner')--}}" enctype="multipart/form-data" method="POST">

                                @csrf

                                <input class="login-btn edit-in_btn" type="button" value="Ok" data-dismiss="modal" aria-label="Close">

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- Add-Banner-Successfully -->

        

        <!-- Edit Market Place 2.0 -->

        <!-- EDIT-Add-Banner  -->

        <!-- JS -->

        @include('admin.include.footer')

        <!-- <script src="admin/js/jquery.js" type="text/javascript"></script>

        <script src="admin/js/bootstrap.min.js" type="text/javascript"></script>

        <script src="admin/js/custom.js" type="text/javascript"></script>

        <script src="admin/js/animation.js" type="text/javascript"></script>

        <script src="admin/js/datepicker.js" type="text/javascript"></script>

        <script src="admin/js/buyer_search.js" type="text/javascript"></script> -->

        

        <!-- edit_market_place -->

        @if(Session::get('success'))

        

        <script>

            $('#add-banner-succ').modal('show');

        </script>

        @endif



        <script>

        $('.editmarket').click(function() {

        var id = $(this).attr('id');

        $.ajax({

        headers: {

        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

        },

        type: 'POST',

        url: "/edit_market_place",

        data: {

        id: id

        },

        dataType: "json",

        success: function(response) {

        if (response) {

        $('#description').val(response.description);

        $('#title').val(response.title);

        $('#id').val(response.id);

        

        } else {

        console.log('Error')

        }

        }

        });

        });

        </script>

        <!-- edit_market_place -->

        <!-- edit_buyer -->

        <script>

        $('.editbuyer').click(function() {

        var id = $(this).attr('id');

        $.ajax({

        headers: {

        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

        },

        type: 'POST',

        url: "/edit_market_place",

        data: {

        id: id

        },

        dataType: "json",

        success: function(response) {

        if (response) {

        $('#buyer_description').val(response.description);

        $('#buyer_title').val(response.title);

        $('#Highlights_1').val(response.Highlights_1);

        $('#Highlights_2').val(response.Highlights_2);

        $('#Highlights_3').val(response.Highlights_3);

        $('#image1').html('<img src="admin/common-image/' + response.image1 + '" class="img-thumbnail" width="100" height="100" />');

        $('#image2').html('<img src="admin/common-image/' + response.image2 + '" class="img-thumbnail" width="100" height="100" />');

        $('#image3').html('<img src="admin/common-image/' + response.image3 + '" class="img-thumbnail" width="100" height="100" />');

        $('#buyer_id').val(response.id);

        

        } else {

        console.log('Error')

        }

        }

        });

        });

        </script>

        <script>

        $('.editbroker').click(function() {

        var id = $(this).attr('id');

        $.ajax({

        headers: {

        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

        },

        type: 'POST',

        url: "/edit_market_place",

        data: {

        id: id

        },

        dataType: "json",

        success: function(response) {

        if (response) {

        $('#broker_description').val(response.description);

        $('#broker_title').val(response.title);

        $('#Highlights_4').val(response.Highlights_1);

        $('#Highlights_5').val(response.Highlights_2);

        $('#Highlights_6').val(response.Highlights_3);

        $('#image4').html('<img src="admin/common-image/' + response.image1 + '" class="img-thumbnail" width="100" height="100" />');

        $('#image5').html('<img src="admin/common-image/' + response.image2 + '" class="img-thumbnail" width="100" height="100" />');

        $('#image6').html('<img src="admin/common-image/' + response.image3 + '" class="img-thumbnail" width="100" height="100" />');

        $('#broker_id').val(response.id);

        

        } else {

        console.log('Error')

        }

        }

        });

        });

        </script>

        <!-- edit_buyer -->

        <script>

            $(function() {

           

                $("#datepicker").datepicker();

            });

            $(function() {

                $("#datepicker-2").datepicker();

            });

        </script>

        <script>
            // CKEDITOR.replace('description');
            // CKEDITOR.replace('buyer_description');
            // CKEDITOR.replace('broker_description');
            // CKEDITOR.replace('exampleFormControlTextarea1');

        </script>

        <script>

            // CKEDITOR.replace('exampleFormControlTextarea1');

        </script>

        <!-- datpicker -->



        <script>



        </script>

    </body>

</html>