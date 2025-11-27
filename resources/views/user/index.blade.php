@extends('user.layouts.app')
@section('metas')
<title>Buyer Profile</title>
@endsection
@section('containt')
@php
@endphp
<main>
    <div class="broker-wrap">
        <div class="profile-inner">



            <h1 class="text-center mr-0">Profile Information</h1>



            <div class="profile-inner-img">



                @if(!empty($user->profile_image))



                <div class="profile-inner-img-prev" style="background-image: url('{{asset("broker/upload/images/".$user->profile_image)}}');" id="imagePreview"></div>



                @else



                <div class="profile-inner-img-prev" style="background-image: url('images/profile.png');" id="imagePreview"></div>



                @endif



                <!-- <div class="profile-inner-img-prev" style="background-image: url('images/profile.png');" id="imagePreview"></div> -->



                <label class="edit-icon" for="imageUpload">



                    <img src="{{asset('user/images/edit.png')}}" alt="">



                    <input type="file" id="imageUpload" accept=".png, .jpg, .jpeg">



                </label>



            </div>

            <form id="user_profile_form">

                @csrf

                <input class="profile-inner-txt" type="text" placeholder="First Name" name="first_name" id="first_name" value="{{$user->first_name ?? ''}}">

                <input class="profile-inner-txt" type="text" placeholder="Last Name" name="last_name" id="last_name" value="{{$user->last_name ?? ''}}">

                <div class="profile-inner-number">


                    <input type="hidden" name="phone_code" value="{{$user->phone_code ?? '+1'}}" id="phone_code">



                    <input type="hidden" name="iso2" value="{{$user->iso2 ?? 'us'}}" id="country_code">





                    <input type="text" placeholder="XXX-XXX-XXXX" name="phone" id="phone_and_flag" @if (!empty($user->is_phone_verify))

                    readonly
                    @else

                    @endif

                    value="{{$user->phone ?? ''}}">



                    @if (!empty($user->is_phone_verify))

                    <div class="profile-inner-right">

                        Verified
                        <img src="images/buy-verified.png" alt="">

                    </div>


                    @else



                    <div class="profile-inner-right" onclick="mobile_varify('{{$user->id}}')" style="cursor:pointer">
                        Verify Now
                        <img src="images/info.png" alt="">
                    </div>



                    @endif







                </div>



                <div class="profile-inner-number">



                    <input class="pl-0" type="text" name="email" placeholder="example@gmail.com" id="email" @if (!empty($user->is_email_verify))

                    readonly
                    @else

                    @endif

                    value="{{$user->email ?? ''}}">



                    @if (!empty($user->is_email_verify))



                    <div class="profile-inner-right">



                        Verified



                        <img src="images/buy-verified.png" alt="">



                    </div>



                    @else



                    <div class="profile-inner-right" onclick="email_varify('{{$user->id}}')" style="cursor:pointer">
                        Verify Now
                        <img src="images/info.png" alt="">



                    </div>



                    @endif



                </div>


                {{-- <label class="profile-inner-buttons">

                    Login as a Broker? Sign In <input type="checkbox" class="form-check-input" name="as_broker_login" id="as_broker_login"
                    
                    @if(!empty($user->as_broker)){
                    checked
                    disabled
                    }
                    @endif
                    value="1" >

                </label> --}}

                <label class="profile-inner-buttons">

                    {{-- <input type="submit" value="Submit" class="profile-inner-btn-2" onclick=" return formValidation()"> --}}
                    <button type="submit" class="profile-inner-btn-2">Submit</button>




                    <!-- <input type="button" value="Submit" data-toggle="modal" data-target="#verification" data-dismiss="modal" class="profile-inner-btn-2"> -->



                </label>



            </form>

            <!-- <a href="signup-as-broker/{{$user->email}}"> <input type="submit" value="Broker Signup" class="profile-inner-btn-2"></a> -->

        </div>



    </div>



</main>















<!-- VERIFICATION-POPUP -->



<div class="modal fade" id="verification" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">



    <div class="modal-dialog modal-dialog-edit" role="document">



        <div class="modal-content clearfix">



            <div class="modal-heading">



                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">



                    <span aria-hidden="true">×</span>



                </button>



                <h1>Verification Code</h1>



                <p> Please enter the verification code sent to your entered mobile number </p>



            </div>



            <div class="modal-body">



                <div class="edit-in">



                    <form id="profile_form_otp">



                        <div class="ver-code">@csrf



                            <input type="number" name="otp_1" class="sumo-verification-txt inputs" maxlength="1" onkeypress="if(this.value.length==1) return false;">



                            <input type="number" name="otp_2" class="sumo-verification-txt inputs" maxlength="1" onkeypress="if(this.value.length==1) return false;">



                            <input type="number" name="otp_3" class="sumo-verification-txt inputs" maxlength="1" onkeypress="if(this.value.length==1) return false;">



                            <input type="number" name="otp_4" class="sumo-verification-txt inputs" maxlength="1" onkeypress="if(this.value.length==1) return false;">



                        </div>



                        <!-- <a href="javascript:void(0);" onclick="broker_resend_otp()">Resend</a> -->


                        <a href="javascript:void(0);" onclick="user_phone_resend_otp()">Resend</a>

                        <input class="login-btn" type="submit" value="Submit" onclick="OtpValidation()">



                    </form>



                </div>



            </div>



        </div>



    </div>



</div>
<div class="modal fade" id="email_verification" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-dialog-edit" role="document">
        <div class="modal-content clearfix">
            <div class="modal-heading">
                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>

                </button>
                <h1>Verification Code</h1>
                <p> Please enter the verification code sent to your entered mobile number </p>
            </div>
            <div class="modal-body">
                <div class="edit-in">
                    <form id="profile_form_otp_email" method="post">
                        <div class="ver-code">@csrf
                            <input type="number" name="otp_1" class="sumo-verification-txt inputs" maxlength="1" onkeypress="if(this.value.length==1) return false;">
                            <input type="number" name="otp_2" class="sumo-verification-txt inputs" maxlength="1" onkeypress="if(this.value.length==1) return false;">
                            <input type="number" name="otp_3" class="sumo-verification-txt inputs" maxlength="1" onkeypress="if(this.value.length==1) return false;">
                            <input type="number" name="otp_4" class="sumo-verification-txt inputs" maxlength="1" onkeypress="if(this.value.length==1) return false;">
                            <div id="profile_form_otp_email_append">

                            </div>
                        </div>
                        <!-- <a href="javascript:void(0);" onclick="broker_resend_otp()">Resend</a> -->
                        <a href="javascript:void(0);" onclick="user_phone_resend_otp()">Resend</a>
                        <!-- <input " value="Submit" > -->
                        <button class="login-btn" type="submit">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="mobile_verification" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-dialog-edit" role="document">
        <div class="modal-content clearfix">
            <div class="modal-heading">
                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <h1>Verification Code</h1>
                <p> Please enter the verification code sent to your entered mobile number </p>
            </div>
            <div class="modal-body">
                <div class="edit-in">
                    <form id="profile_form_otp_mobile">
                        <div class="ver-code">@csrf
                            <input type="number" name="otp_1" class="sumo-verification-txt inputs" maxlength="1" onkeypress="if(this.value.length==1) return false;">
                            <input type="number" name="otp_2" class="sumo-verification-txt inputs" maxlength="1" onkeypress="if(this.value.length==1) return false;">
                            <input type="number" name="otp_3" class="sumo-verification-txt inputs" maxlength="1" onkeypress="if(this.value.length==1) return false;">
                            <input type="number" name="otp_4" class="sumo-verification-txt inputs" maxlength="1" onkeypress="if(this.value.length==1) return false;">
                        </div>
                        <div id="profile_form_otp_mobile_append">

                        </div>
                        <!-- <a href="javascript:void(0);" onclick="broker_resend_otp()">Resend</a> -->
                        <a href="javascript:void(0);" onclick="user_phone_resend_otp()">Resend</a>
                        <input class="login-btn" type="submit" value="Submit">
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- VERIFICATION-POPUP -->


<script>
    $(document).ready(function() {

        // toastr.success('sdfgfdgfd');

        $('.loading').hide()


    })
</script>



<script>
    function formValidation()



    {



        // debugger;



        var msg = "";



        msg += CheckQueryFirstName();



        msg += CheckQueryLastName();



        msg += CheckQuerymobile();



        msg += CheckQuerymobileCode();



        msg += CheckQueryEmail();



        // msg += CheckQueryDescription();



        // msg += CheckQueryAdditionalInfo();







        if (msg != "") {



            toastr.error(msg);



            return false;



        } else {



            return true;



        }



    }



    // =========call method =====



    function CheckQueryFirstName() {



        let name = document.getElementById('first_name').value;



        var reg = /^[A-z ]+$/



        if (name == "") {



            return "Enter the First Name!<br/>";



        } else if (reg.test(name)) {



            return "";



        } else {



            return "Please Enter the valid Name with Character !<br/>";



        }



    }



    function CheckQueryLastName() {



        let name = document.getElementById('last_name').value;



        var reg = /^[A-z ]+$/



        if (name == "") {



            return "Enter the Last Name!<br/>";



        } else if (reg.test(name)) {



            return "";



        } else {



            return "Please Enter the valid Name with Character !<br/>";



        }



    }







    // function CheckQuerymobile() {



    //     let name = document.getElementById('phone_and_flag').value;



    //     var reg = /^[0-9]*$/



    //     if (name == "") {



    //         return "Enter the Phone No.!<br/>";



    //     } else if (reg.test(name)) {



    //         return "";



    //     } else {



    //         return "Please Enter the valid Mobile number!\n";



    //     }



    // }



    function CheckQuerymobileCode() {



        let name = document.getElementById('country_code').value;



        // var reg = /^[0-9]*$/



        console.log('name ', name);



        if (name == "") {



            return "Enter the Phone Code.!<br/>";



        } else {



            return "";



        }



    }



    function CheckQueryEmail() {



        let name = document.getElementById('email').value;



        var reg = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/



        if (name == "") {



            return "Enter the Email!<br/>";



        } else if (reg.test(name)) {



            return "";



        } else {



            return "Please Enter the valid Email!<br/>";



        }



    }
</script>



<script>
    var input = document.querySelector("#phone_and_flag");



    var iti = window.intlTelInput(input, {
         nationalMode: false,


        // allowDropdown: false,



        // autoInsertDialCode: true,



        // autoPlaceholder: "off",



        // dropdownContainer: document.body,



        // excludeCountries: ["us"],



        // formatOnDisplay: false,



        // geoIpLookup: function(callback) {



        //   fetch("https://ipapi.co/json")



        //     .then(function(res) { return res.json(); })



        //     .then(function(data) { callback(data.country_code); })



        //     .catch(function() { callback("us"); });



        // },



        // hiddenInput: "full_number",



        initialCountry: "{{$user->iso2 ?? 'us'}}",



        // localizedCountries: { 'de': 'Deutschland' },



        // nationalMode: false,



        // onlyCountries: ['us', 'gb', 'ch', 'ca', 'do'],



        // placeholderNumberType: "MOBILE",



        // preferredCountries: ['cn', 'jp'],



        separateDialCode: true,



        // showFlags: false,



        utilsScript: "{{asset('dist/build/js/utils.js')}}"



    });
</script>



<script>
    input.addEventListener("countrychange", function(e) {



        //    let country_code =  $('.iti__selected-dial-code').text();



        //    dialCode.value = "+" + iti.getSelectedCountryData().dialCode;



        let intelInput = iti.getSelectedCountryData()



        console.log(iti.getSelectedCountryData());



        $('#phone_code').val(intelInput.dialCode);



        $('#country_code').val(intelInput.iso2);



        // console.log('dssadadsa',country_code);



        // do something with iti.getSelectedCountryData()







    });







    $('#phone_and_flag').keyup(function() {



        this.value = this.value.replace(/[^0-9\.]/g, '');



    });
</script>











<script>
    $('#user_profile_form').submit(function(e) {
        e.preventDefault();

        let formData = new FormData(this)

        $.ajax({

            url: '{{route("user.profile_update")}}',
            type: 'post',

            dataType: 'json',

            data: formData, //form.serialize()

            processData: false,

            contentType: false,
            success: function(res) {
                if (res.status == 200) {
                    // $('#verification').modal('show');

                    toastr.success('Update successfully');

                    setTimeout(function() {
                        window.location.reload();
                    }, 5000);

                } else {
                    $.each(res.errors, function(field_name, error) {
                        toastr.error(error);
                    });
                }
            },
            error: function(result) {
                // alert('Please add Valid Phone Number');
                //toastr.error('Please Add Valid Phone Number');
                toastr.success('Update successfully');
                // setTimeout(function() {
                //     location.reload(true)
                // }, 3000);
                //$('#verificationn').modal('show');
            }
        });











    })
</script>











<!-- ==============================otp================================================= -->



<script>
    function OtpValidation()



    {



        let otp_1 = $("input[name=otp_1]").val();



        let otp_2 = $("input[name=otp_2]").val();



        let otp_3 = $("input[name=otp_3]").val();



        let otp_4 = $("input[name=otp_4]").val();



        if (!otp_1 || !otp_2 || !otp_3 || !otp_4)



        {



            toastr.error('Please Fill OTP Field');



            return false



        }



        return true;



    }
</script>







<script>
    $('#profile_form_otp').submit(function(e) {



        e.preventDefault();



        let formData = new FormData(this)



        $.ajax({



            // cache: false,



            url: '{{route("user.profile_update_otp")}}',



            type: 'post',



            // contentType: 'application/json;charset=utf=8',



            dataType: 'json',



            data: formData, //form.serialize()



            processData: false,



            contentType: false,



            success: function(res) {







                if (res.status == 200)



                {



                    $('#verification').modal('hide');



                    toastr.success('Profile Updated..!');
                    setTimeout(location.reload(), 3000);


                } else {



                    $.each(res.errors, function(field_name, error) {



                        toastr.error(error);



                    });



                }



            },



            error: function(result) {



                alert(result);



            }



        });







        console.log('sdgdg');



    })
</script>







<script>
    $.ajaxSetup({



        headers: {



            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')



        }



    });



    $("#imageUpload").change(function(e) {







        // var form = $("#imageUpload");



        let fd = new FormData();



        let files = $('#imageUpload')[0].files;



        console.log(files.length);



        if (files.length > 0) {



            fd.append('profile_image', files[0]);



        }







        //submit the form here



        // let profile_image = $('#imageUpload')[0].files;



        //   console.log('profile_image',profile_image);



        $.ajax({



            // cache: false,



            url: '{{route("user_profile_image")}}',



            type: 'post',



            // contentType: 'application/json;charset=utf=8',



            dataType: 'json',



            data: fd, //form.serialize()



            processData: false,



            contentType: false,



            success: function(res) {







                // console.log('responce',res);



                if (res.status == 200)



                {



                    toastr.success('success');



                    setTimeout(location.reload(), 3000);



                } else {



                    $.each(res.errors, function(field_name, error) {



                        toastr.error(error);



                        // $(document).find('[name='+field_name+']').after('<span class="text-strong text-danger">' +error+ '</span>');



                    });







                }



            },



            error: function(result) {



                alert(result);



            }



        });







    });
</script>

<script>
    function user_phone_resend_otp() {



        console.log('hfjsdgf')

        $.ajax({

            url: '{{route("user_phone_resend_otp")}}',

            type: "get",

            processData: false,

            contentType: false,

            success: function(res) {

                console.log(res)

                if (res.status == 200) {

                    toastr.success('otp send successfully');

                } else {

                    $.each(res.errors, function(field_name, error) {

                        toastr.error(error);

                    });

                }

            }

        });



    };








    function email_varify(user_id) {
        // console.log('user_id',user_id);
        $.ajax({
            url: `/user/user_email_varify_send_otp/${user_id}`,
            type: "get",
            processData: false,
            contentType: false,
            success: function(res) {
                console.log(res)
                if (res.status == 200) {
                    toastr.success('otp send successfully');
                    $('#email_verification').modal('show');
                    $('#profile_form_otp_email_append').html(`<input type="hidden" name="user_id" value="${user_id}">`)
                } else {
                    $.each(res.errors, function(field_name, error) {
                        toastr.error(error);
                    });
                }
            }
        });
    }

    $('#profile_form_otp_email').submit(function(e) {
        e.preventDefault();
        let formdata = new FormData(this);
        $.ajax({
            url: '{{route("user.user_email_varify_send_otp_submit")}}',
            type: "post",
            data: formdata,
            processData: false,
            contentType: false,
            success: function(res) {
                console.log(res)
                if (res.status == 200) {
                    $('#email_verification').modal('hide');
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    $.each(res.errors, function(field_name, error) {
                        toastr.error(error);
                    });
                }
            }
        });
    });


    function mobile_varify(user_id) {
        // Get phone number, country code, and ISO2 from the form
        let phone = $('#phone_and_flag').val();
        let phone_code = $('#phone_code').val();
        let iso2 = $('#country_code').val();

        $.ajax({
            url: `/user/user_mobile_varify_send_otp/${user_id}`,
            type: "get",
            data: {
                phone: phone,
                phone_code: phone_code,
                iso2: iso2
            },
            success: function(res) {
                if (res.status == 200) {
                    alert('OTP sent successfully!');
                    toastr.success('OTP sent successfully');

                    // Show modal for OTP input
                    $('#mobile_verification').modal('show');
                    $('#profile_form_otp_mobile_append').html(`<input type="hidden" name="user_id" value="${user_id}">`);
                } else {
                    alert('Failed to send OTP. Please try again.');
                    $.each(res.errors, function(field_name, error) {
                        toastr.error(error);
                    });
                }
            },
            error: function() {
                alert('An error occurred while sending the OTP. Please try again.');
                toastr.error('An error occurred while sending the OTP.');
            }
        });
    }



    $('#profile_form_otp_mobile').submit(function(e) {
        e.preventDefault();
        let formdata = new FormData(this);
        $.ajax({
            url: '{{route("user.user_mobile_varify_send_otp_submit")}}',
            type: "post",
            data: formdata,
            processData: false,
            contentType: false,
            success: function(res) {
                console.log(res)
                if (res.status == 200) {
                    $('#email_verification').modal('hide');
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    $.each(res.errors, function(field_name, error) {
                        toastr.error(error);
                    });
                }
            }
        });
    });
</script>





@endsection