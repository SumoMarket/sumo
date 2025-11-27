    <script>


     var base_url =  document.getElementById('base_url').value;


    </script>


    


    <script src="{{asset('broker/js/bootstrap.min.js')}}"type="text/javascript"></script>


    <script src="{{asset('broker/js/custom.js')}}"type="text/javascript"></script>


    <script src="{{asset('broker/js/animation.js')}}"type="text/javascript"></script>


    


    <!-- <script src="{{asset('broker/js/datepicker.js')}}"type="text/javascript"></script> -->


    


    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.js"></script>





    <!-- tost -->


    <script src="{{asset('dist/toast/toastr.js')}}"type="text/javascript"></script>

    



<!-- LOGOUT-POPUP -->
<div class="modal fade" id="logout" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
<div class="modal-dialog" role="document">
    <div class="modal-content clearfix">
        <div class="modal-heading">
            <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
            </button>
        </div>
        <div class="modal-body">
            <div class="logout-in">
                <img src="admin/images/logout.png" alt="">
                <p>Are you sure you want to logout?</p>
                <form>
                    <a type="button" class="logout-in-btn" data-dismiss="modal" aria-label="Close">Cancel</a>
                    <a href="{{route('broker-logout')}}"class="logout-in-btn logout-in-btn-red">Logout</a>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
<!-- LOGOUT-POPUP -->