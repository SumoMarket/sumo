<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http: //www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, user-scalable=no">
    <link rel="icon" type="image/png" href="{{ asset('frontend/images/favi-icon.png')}}">
    <meta name="csrf-token" content="hMYRFthY6AFCUKBKuEV1bMAALtlsdmfmGRgVLuQH">
    <!-- <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet"> -->
    <link href="{{ asset('user/css/bootstrap.min.css" rel="stylesheet" type="text/css')}}" />
    <link href="{{ asset('user/css/bootstrap-theme.min.css" rel="stylesheet" type="text/css')}}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.15.4/css/all.css">
    <link href="{{ asset('user/css/animation.css')}}" rel="stylesheet" type="text/css">
    <link href="{{ asset('user/font/stylesheet.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('user/css/custom.css')}}" rel="stylesheet" type="text/css" />
    <link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
    <link href="{{ asset('user/css/style.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('user/css/responsive.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('dist/toast/toastr.css')}}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{ asset('dist/build/css/intlTelInput.css')}}" />
    <link rel="stylesheet" href="{{ asset('dist/build/css/demo.css')}}" />
    <script src="{{ asset('user/js/jquery.js')}}" type="text/javascript"></script>
    <script src="{{ asset('dist/build/js/intlTelInput.js')}}"></script>
    <!-- CSS -->
</head>

<body>
    <section id="content">

        <main>
            <div class="broker-wrap">
                <div class="profile-inner">

                    <form id="user_profile_form">

                        <input type="hidden" name="_token" value="hMYRFthY6AFCUKBKuEV1bMAALtlsdmfmGRgVLuQH">

                        <div class="profile-inner-number">

                            <input type="hidden" name="phone_code" value="27" id="phone_code">

                            <input type="hidden" name="iso2" value="us" id="country">

                            <input type="text" placeholder="XXX-XXX-XXXX" name="phone" id="phone_and_flag"

                                value="0761715238">

                        </div>

                        <label class="profile-inner-buttons">

                            <button type="submit" class="profile-inner-btn-2">Submit</button>

                        </label>

                    </form>

                </div>
            </div>
        </main>

        <script>
            var input = document.querySelector("#phone_and_flag");

            var iti = window.intlTelInput(input, {

                initialCountry: "us",

                separateDialCode: true,

                utilsScript: "{{ asset('dist/build/js/utils.js') }}"

            });
        </script>
        <script>
            input.addEventListener("countrychange", function(e) {
                //    let country_code =  $('.iti__selected-dial-code').text();

                //    dialCode.value = "+" + iti.getSelectedCountryData().dialCode;

                let intelInput = iti.getSelectedCountryData()

                console.log(iti.getSelectedCountryData());

                $('#phone_code').val(intelInput.dialCode);

                $('#country').val(intelInput.iso2);

                // console.log('dssadadsa',country_code);

                // do something with iti.getSelectedCountryData()
            });

            $('#phone_and_flag').keyup(function() {

                this.value = this.value.replace(/[^0-9\.]/g, '');

            });
        </script>

    </section>
    <script src="{{ asset('user/js/bootstrap.min.js')}}" type="text/javascript"></script>
    <script src="{{ asset('user/js/datepicker.js')}}" type="text/javascript"></script>
    <script src="{{ asset('user/js/custom.js')}}" type="text/javascript"></script>
    <script src="{{ asset('user/js/animation.js')}}" type="text/javascript"></script>
    <!-- <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script> -->
    <script src="{{ asset('dist/toast/toastr.js')}}" type="text/javascript"></script>
</body>

</html>
