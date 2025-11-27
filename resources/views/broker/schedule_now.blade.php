<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http: //www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    @include('broker.include.head')
    <title>schedule now</title>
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
                <img src="images/notification.png" alt="">
            </div>
        </nav>

        <!-- NAVBAR -->
        <!-- MAIN -->
        <!-- Calendly inline widget begin -->
        <div class="calendly-inline-widget" data-url="https://calendly.com/sumobunches/5minutes?month=2023-07" style="min-width:320px;height:500px;"></div>
        <script type="text/javascript" src="https://assets.calendly.com/assets/external/widget.js" async></script>
        <!-- Calendly inline widget end -->
        <!-- MAIN -->
    </section>
    <!-- CONTENT -->
    <!-- ADD-BANK-POPUP -->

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
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
    <script>
        $(document).ready(function() {
            // toastr.success('sdfgfdgfd');
            $('.loading').hide()
        })
    </script>




</body>

</html>