<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http: //www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">



<head>

    @include('broker.include.head')
    <title>Notification</title>

</head>



<body>

    <!-- SIDEBAR -->

    @include('broker.include.sidebar')

    @include('broker.include.tost')

    <section id="content">

        <!-- NAVBAR -->

        <nav>

            <i class='bx bx-menu'><i class="fal fa-bars"></i></i>

            <div class="admin-icon">

                @if(count($notification1) > 0)

                <a href="{{route('broker.notification')}}"><img src="{{asset('broker/images/notification.png')}}" alt=""></a>

                @else

                <a href="{{route('broker.notification')}}"><img src="{{asset('user/images/notification-2.png')}}" alt=""></a>

                @endif

            </div>

        </nav>

        <!-- NAVBAR -->

        <!-- MAIN -->

        <main>

            <div class="broker-wrap transactions-wrap">

                <div class="profile-inner">

                    <h1>Notifications</h1>

                </div>

                <div class="notifications-table">

                    <table>

                        <tbody>

                            @foreach($notification as $nvalue)

                            <tr>

                                <td>

                                    <div class="description-in">

                                        <div class="description-in-image">

                                            <img src="upload/images/{{$nvalue->image}}" alt="">

                                        </div>

                                        <div class="description-in-text">

                                            <h1>{{$nvalue->title}}</h1>

                                            <p>{{$nvalue->description}}</p>

                                            <p><b>{{$nvalue->created_at}}</b></p>

                                        </div>

                                    </div>

                                </td>

                            </tr>

                            @endforeach



                        </tbody>

                    </table>

                </div>

            </div>

        </main>

        <!-- MAIN -->

    </section>

    <!-- CONTENT -->

    <!-- ADD-BANK-POPUP -->

    <div class="modal fade" id="add-bank" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">

        <div class="modal-dialog modal-dialog-edit" role="document">

            <div class="modal-content clearfix">

                <div class="modal-heading">

                    <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

                        <span aria-hidden="true">×</span>

                    </button>

                    <h1>Add Bank Details</h1>

                </div>



            </div>

        </div>

    </div>

    <!-- ADD-BANK-POPUP -->

    <!-- LOGOUT-POPUP -->

    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">

        <div class="modal-dialog" role="document">

            <div class="modal-content clearfix">

                <div class="modal-body">

                    <div class="logout-in">

                        <i class="fas fa-exclamation-triangle"></i>

                        <h1>Logout</h1>

                        <p>Do you want to Logout?</p>

                        <form>

                            <a href="dashboard-login.html" class="logout-in-btn logout-in-btn-red">Confirm</a>

                            <a href="" type="button" class="logout-in-btn" data-dismiss="modal" aria-label="Close">Cancel</a>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- LOGOUT-POPUP -->

    <!-- JS -->

    @include('broker.include.footerjs')

    <script src="https://phpcoder.tech/multiselect/js/jquery.multiselect.js"></script>

    <link rel="stylesheet" href="https://phpcoder.tech/multiselect/css/jquery.multiselect.css">

    <script>

        $('#message-hide').delay(1000).fadeOut('slow');

    </script>





    <!-- datpicker -->

</body>



</html>