<footer>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <div class="loading" style="display: none;">Loading...</div>

  <div class="footer-wrap">
    <div class="container">
      <div class="row">
        <div class="col-lg-12 col-md-12 footer-inner-wrap">
          <div class="footer-inner">
            <div class="footer-logo"><a href="/"><img src="{{asset('frontend/images/logo_footer_sumo.png')}}" alt=""></a></div>
            <p>We are from a time when wisdom and responsible choices were celebrated, fostering a sense of accomplishment and pride in our joint endeavours. Our community upholds the virtues of foresight, maturity, and thoughtful decision-making. <br> <br>
              As we collaborate to plan for our needs, we achieve substantial savings that enable us to invest in meaningful experiences, everlasting memories, and valuable assets. Together, we're crafting a future built on intelligent choices and shared success, echoing the values of days gone by.
            </p>
          </div>
          <div class="footer-inner">
            <h1>Quick Links</h1>
            <p><a href="/">Home (Deals)</a></p>
            <p><a href="/about-us">About</a></p>
            {{-- <p><a href="/getExploreDeals">Deals</a></p> --}}
             <p><a href="/why-sumo">Why Sumo</a></p>
            <p><a href="/how-sumo-works">How Sumo Works</a></p>
            <p><a href="/contact-us">Contact Us</a></p>
            <p><a href="/faq">FAQ</a></p>
          </div>
          <div class="footer-inner">
            <h1>Legal</h1>
            <p><a href="/terms-and-conditions">Terms And Conditions</a></p>
            <p><a href="/privacy-and-policy">Privacy Policy</a></p>
            <p><a href="/sumo-service">Sumo Services</a></p>
            <p><a href="/contract">Contract</a></p>

          </div>
          <div class="footer-inner">
            <h1>Connect With Us</h1>
            <p><a target="_blank" href="https://www.instagram.com/sumo.market.official/"><i class="fab fa-instagram footer-icons"></i> Instagram</a></p>
            <p><a target="_blank" href="https://www.facebook.com/Sumo.Market.Official"><i class="fab fa-facebook footer-icons"></i> Facebook</a></p>
            <p><a target="_blank" href="https://x.com/Sumo_Market"><i class="fab fa-brands fa-x-twitter footer-icons"></i>X (Twitter)</a></p>

          </div>

        </div>
      </div>
    </div>
  </div>
  <div class="footer-wrap-bottom">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-12 col-md-12">
          <div class="footer-inner w-100">
            <p>Copyright &copy; {{ date('Y') }} | All Rights Reserved</p>
            <p>Powered by: <a href="{{ env('BASE_URL', 'http://127.0.0.1:8000/') }}" target="_blank">Bunches LLC.</a></p>
          </div>
        </div>
      </div>
    </div>
  </div>
</footer>

<!-- ======================================================================================================================= -->
<!-- =========================================================BROKER MODEL================================================== -->
<!-- ======================================================================================================================= -->
<div class="modal-box">
  <div class="modal fade" id="sign-in-popup-broker" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="share-detail-pop">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          <div class="modal-body">
            <div class="share-detail-wrap">
              <div class="share-detail-heading">
                <p id="msgb" class="msg"></p>
                <h1>Broker Sign In</h1>
              </div>
              <form action="" class="share-detail-form" id="broker_sign">
                @csrf
                <input type="text" placeholder="Enter Your Email" name="email" id="broker_email" class="share-detail-text" required>
                <label for="" class="share-detail-lbl">
                  <input type="password" class="password-in" name="user_password" id="broker_password" autoComplete="new-password" placeholder="Password">
                  <div class="password-eye"><i class="fas eye-in fa-eye-slash" id="eye"></i></div>
                </label>
                <p><a href="javascript:void(0);" class="show-modal" data-toggle="modal" data-target="#forgot-popup-broker" data-dismiss="modal">Forgot Password?</a></p>
                <!-- <input type="button" value="Submit" class="share-detail-btn" data-toggle="modal" data-target="#sharedetails-submitted-popup" data-dismiss="modal"> -->

                <button type="submit" class="share-detail-btn" class="share-detail-btn broker_sign_submit">Submit</button>
                <ul>
                  <li><a href="{{url('authorized/google/2')}}"><img src="/frontend/images/social-icons/5.png" alt=""></a></li>
                  {{-- <li><a href="{{url('authorized/facebook/2')}}"><img src="/frontend/images/social-icons/6.png" alt=""></a></li> --}}
                </ul>
                <p>Don't have an account?
                  <a href="javascript:void(0);" class="show-modal" data-toggle="modal" data-target="#sign-up-popup-broker" data-dismiss="modal">Join Sumo</a>
                </p>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


<!-- Sign-In-Popup -->
<!-- Sign-Up-Popup -->
<div class="modal-box">
  <div class="modal fade" id="sign-up-popup-broker" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="share-detail-pop">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          <div class="modal-body">
            <div class="share-detail-wrap">
              <div class="share-detail-heading">
                <!-- <span>Free Pick Up and Drop</span> -->
                <p id="pmsg"></p>
                <h1>Register For Broker</h1>
                <!-- <p>Please submit and someone from our team will reach out with customized quote and <br> exciting
            discounts.</p> -->
              </div>
              <form action="" class="share-detail-form" id="signup-broker">
                @csrf
                <input type="text" name="name" id="name-broker" placeholder="Enter Your Name" class="share-detail-text" required>
                <input type="text" name="email" id="email-broker" placeholder="Enter Your Email" class="share-detail-text" required>

                <label for="phone">
                  <div class="input-group custom-input-group">
                    <!-- Hidden fields for phone code and ISO country code -->
                    <input type="hidden" id="phone_code_broker" name="phone_code">
                    <input type="hidden" id="country_broker" name="iso2">

                    <!-- Phone input handled by intlTelInput -->
                    <input type="tel" id="phone_broker" name="phone" class="form-control share-detail-text full-width phone-input" required placeholder="xxx xxx xxxx">
                  </div>
                </label>

                <label for="" class="share-detail-lbl">
                  <input type="password" name="password" id="s_password-broker" class="password-in" autoComplete="new-password" placeholder="Password">
                  <div class="password-eye"><i class="fas eye-in fa-eye-slash" id="eye"></i></div>
                </label>
                <label for="" class="share-detail-lbl-check">
                  <input type="checkbox" required>
                  <p>I agree to the <a href="/terms-and-conditions" target="_blank"><u>terms & condition</u></a>&<a href="/contract" target="_blank"><u>contract details</u></a>
                  </p>
                </label>
                <p class="w-100">NOTE: These are business terms and conditions please read before agreeing</p>
                <!-- <input type="button" value="Submit" class="share-detail-btn"> -->

                <button type="submit" class="share-detail-btn signup_broker_submit">Submit</button>
                <ul>
                  <li><a href="{{url('authorized/google/2')}}"><img src="/frontend/images/social-icons/5.png" alt=""></a></li>
                  {{-- <li><a href="{{url('authorized/facebook/2')}}"><img src="/frontend/images/social-icons/6.png" alt=""></a></li> --}}
                </ul>
                <p>Already have an account? <a href="javascript:void(0);" data-toggle="modal" data-target="#sign-in-popup-broker" data-dismiss="modal">Sign In</a></p>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Sign-Up-Popup -->
<!-- Forgot-Password-Popup -->
<div class="modal-box">
  <div class="modal fade" id="forgot-popup-broker" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="share-detail-pop">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          <div class="modal-body">
            <div class="share-detail-wrap">
              <div class="share-detail-heading">
                <!-- <span>Free Pick Up and Drop</span> -->
                <p id="msgg" class="msg"></p>
                <h1>Forgot Password?</h1>
                <p>Please enter your registered email to reset your password.</p>
              </div>
              <form action="" class="share-detail-form" id="Forgot_Password_broker">
                <input type="text" placeholder="Enter Your Registered Email" name="email" id="forgetemailbroker" class="share-detail-text" required>
                <!-- <input type="button" value="Submit" class="share-detail-btn" data-toggle="modal" data-target="#verification-popup" data-dismiss="modal"> -->

                <button type="submit" class="share-detail-btn broker_forget_submit">Submit</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Forgot-Password-Popup -->
<!-- Verification-Code-Popup -->
<div class="modal-box">
  <div class="modal fade" id="verification-popup-broker" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="share-detail-pop">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          <div class="modal-body">
            <div class="share-detail-wrap">
              <div class="share-detail-heading">
                <!-- <span>Free Pick Up and Drop</span> -->
                <p id="vmsgb"></p>
                <h1>Verification Code</h1>
                <p>Enter the verification code sent to your <br> registered email/phone.</p>
              </div>
              <form action="" class="share-detail-form" id="verification-code-broker">
                <div class="ver-code">
                  <input type="number" name="otp1" id="otpb1" class="sumo-verification-txt inputs" maxlength="1" onkeypress="if(this.value.length==1) return false;">
                  <input type="number" name="otp2" id="otpb2" class="sumo-verification-txt inputs" maxlength="1" onkeypress="if(this.value.length==1) return false;">
                  <input type="number" name="otp3" id="otpb3" class="sumo-verification-txt inputs" maxlength="1" onkeypress="if(this.value.length==1) return false;">
                  <input type="number" name="otp4" id="otpb4" class="sumo-verification-txt inputs" maxlength="1" onkeypress="if(this.value.length==1) return false;">
                </div>
                <!-- <input type="button" value="Submit" class="share-detail-btn" data-toggle="modal" data-target="#reset-password-popup" data-dismiss="modal"> -->


                <button type="submit" class="share-detail-btn broker_verification_broker">Submit</button>
                <p><a href="javascript:void(0);" style="color: #055f83;" onclick="broker_resend_otp()"><u class="resend_broker">RESEND</u></a></p>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Verification-Code-Popup -->
<!-- ForgetVerification-Code-Popup -->
<div class="modal-box">
  <div class="modal fade" id="forget-verification-popup-broker" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="share-detail-pop">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          <div class="modal-body">
            <div class="share-detail-wrap">
              <div class="share-detail-heading">
                <!-- <span>Free Pick Up and Drop</span> -->
                <p id="fmsgb" class="msg"></p>
                <h1>Verification Code</h1>
                <p>Enter the verification code sent to your <br> registered email/phone.</p>
              </div>
              <form action="" class="share-detail-form" id="forget-verification-code-broker">
                <div class="ver-code">
                  <input type="number" name="otp1" id="fotpb1" class="sumo-verification-txt inputs" maxlength="1" onkeypress="if(this.value.length==1) return false;">
                  <input type="number" name="otp2" id="fotpb2" class="sumo-verification-txt inputs" maxlength="1" onkeypress="if(this.value.length==1) return false;">
                  <input type="number" name="otp3" id="fotpb3" class="sumo-verification-txt inputs" maxlength="1" onkeypress="if(this.value.length==1) return false;">
                  <input type="number" name="otp4" id="fotpb4" class="sumo-verification-txt inputs" maxlength="1" onkeypress="if(this.value.length==1) return false;">
                </div>
                <!-- <input type="button" value="Submit" class="share-detail-btn" data-toggle="modal" data-target="#reset-password-popup" data-dismiss="modal"> -->


                <button type="submit" class="share-detail-btn broker_verification_pop">Submit</button>
                <p><a href="javascript:void(0);" style="color: #055f83;" onclick="broker_resend_otp()"><u class="resend_broker">RESEND</u></a></p>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Forget-Code-Popup -->


<!-- Reset-Password-Popup -->
<div class="modal-box">
  <div class="modal fade" id="reset-password-popup-broker" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="share-detail-pop">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          <div class="modal-body">
            <div class="share-detail-wrap">
              <div class="share-detail-heading">
                <!-- <span>Free Pick Up and Drop</span> -->
                <h1>Reset Password</h1>
                <p>Please create your new password.</p>
              </div>
              <form action="" class="share-detail-form" id="reset-password-broker">
                @csrf
                <label for="" class="share-detail-lbl">
                  <input type="password" class="password-in" id="resetpasswordbroker" name="resetpassword" oninput="BrokerhandleValueChange()" placeholder="Create New Password">
                  <div class="password-eye"><i class="fas eye-in fa-eye-slash" id="eye"></i></div>
                </label>
                <label for="" class="share-detail-lbl">
                  <input type="password" class="password-in" id="conformpasswordbroker" name="conformpassword" oninput="BrokerhandleValueChange()" placeholder="Confirm New Password">
                  <div class="password-eye"><i class="fas eye-in fa-eye-slash" id="eye"></i></div>
                </label>
                <div style="margin-top: 7px;" id="CheckPasswordMatchbroker"></div>
                <!-- <input type="button" value="Submit" class="share-detail-btn" id="hide" data-toggle="modal" data-target="#reset-password-suc-popup" data-dismiss="modal"> -->

                <button type="submit" class="share-detail-btn" id="hidebroker" class="share-detail-btn reset-password-broker-submit">Submit</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Reset-Password-Popup -->
<!-- Reset-Password-Suc-Popup -->
<div class="modal-box">
  <div class="modal fade" id="reset-password-suc-popup-broker" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="share-detail-pop">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <button type="button" class="close bg-transparent text-dark" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          <div class="modal-body">
            <div class="share-detail-wrap">
              <div class="share-detail-heading">
                <!-- <img src="images/check.png" alt=""> -->
                <h1>Reset Password</h1>
                <p>Your password has been changed successfully!</p>
              </div>
              <form action="" class="share-detail-form">
                <input type="button" value="OK" class="share-detail-btn" data-toggle="modal" data-target="#sign-in-popup-broker" data-dismiss="modal">
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


<!-- =================================================================end broker model====================================================== -->
<!-- =================================================================end broker model====================================================== -->
<!-- =================================================================end broker model====================================================== -->


<!-- =================================================================-=============================================================== -->
<!-- ===============================================================USER MODEL======================================================== -->
<!-- =================================================================-=============================================================== -->



<!-- Footer-Section -->
<!-- Footer-Section -->
<!-- Sign-In-Popup -->
<div class="modal-box">
  <div class="modal fade" id="sign-in-popup" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="share-detail-pop">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          <div class="modal-body">
            <div class="share-detail-wrap">
              <div class="share-detail-heading">
                <p id="msg" class="msg"></p>
                <h1>Sign In</h1>
              </div>
              <form action="" class="share-detail-form" id="user_sign">
                @csrf

                <!-- Sign In Type Selection -->
                <!-- <div>
                  <input type="radio" id="sign_in_email" name="login_type" value="email" checked>
                  <label for="sign_in_email">Sign in with Email</label>
                  <input type="radio" id="sign_in_phone" name="login_type" value="phone">
                  <label for="sign_in_phone">Sign in with Phone Number</label>
                </div> -->

                <!-- Email Input -->
                <input type="text" placeholder="Enter Your Email" name="email" id="user_email" class="share-detail-text" required>

                <!-- Phone Number Input (hidden initially) -->
                <input type="text" placeholder="Enter Your Phone Number" name="phone" id="user_phone" class="share-detail-text" style="display: none;">

                <label for="" class="share-detail-lbl">
                  <input type="password" class="password-in" name="user_password" id="user_password" autoComplete="new-password" placeholder="Password">
                  <div class="password-eye"><i class="fas eye-in fa-eye-slash" id="eye"></i></div>
                </label>
                <p><a href="javascript:void(0);" class="show-modal" data-toggle="modal" data-target="#forgot-popup" data-dismiss="modal">Forgot Password?</a></p>

                <button type="submit" class="share-detail-btn">Submit</button>
                <ul>
                  <li><a href="{{url('authorized/google/1')}}"><img src="/frontend/images/social-icons/5.png" alt=""></a></li>
                  {{-- <li><a href="{{url('authorized/facebook/1')}}"><img src="/frontend/images/social-icons/6.png" alt=""></a></li> --}}
                </ul>
                <p>Don't have an account?
                  <a href="javascript:void(0);" class="show-modal" data-toggle="modal" data-target="#sign-up-popup" data-dismiss="modal">Join Sumo</a>
                </p>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Sign-In-Popup -->
<!-- Sign-Up-Popup -->
<div class="modal-box">
  <div class="modal fade" id="sign-up-popup" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="share-detail-pop">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          <div class="modal-body">
            <div class="share-detail-wrap">
              <div class="share-detail-heading">
                <!-- <span>Free Pick Up and Drop</span> -->
                <p id="pmsg"></p>
                <h1>Sign Up</h1>
                <!-- <p>Please submit and someone from our team will reach out with customized quote and <br> exciting
            discounts.</p> -->
              </div>
              <form class="share-detail-form" id="signup" method="post">
                @csrf
                <input type="text" name="name" id="name" placeholder="Enter Your Name" class="share-detail-text" required>
                <input type="text" name="email" id="email" placeholder="Enter Your Email" class="share-detail-text" required>


                <label for="phone">
                  <div class="input-group custom-input-group">
                    <!-- Hidden fields for phone code and ISO country code -->
                    <input type="hidden" id="phone_code" name="phone_code">
                    <input type="hidden" id="country" name="iso2">

                    <!-- Phone input handled by intlTelInput -->
                    <input type="tel" id="phone" name="phone" class="form-control share-detail-text full-width phone-input" required placeholder="xxx xxx xxxx">
                  </div>
                </label>

                <label class="share-detail-lbl">
                  <input type="password" name="password" id="s_password" class="password-in" autocomplete="new-password" placeholder="Password">
                  <div class="password-eye"><i class="fas eye-in fa-eye-slash" id="eye"></i></div>
                </label>

                <label class="share-detail-lbl-check">
                  <input type="checkbox" required>
                  <p>I agree to the <a href="/terms-and-conditions" target="_blank"><u>terms & condition</u></a>&<a href="/contract" target="_blank"><u>contract details</u></a></p>
                </label>

                <button type="submit" class="share-detail-btn user_signup_submit">Submit</button>
              </form>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Sign-Up-Popup -->
<!-- Forgot-Password-Popup -->
<div class="modal-box">
  <div class="modal fade" id="forgot-popup" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="share-detail-pop">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          <div class="modal-body">
            <div class="share-detail-wrap">
              <div class="share-detail-heading">
                <!-- <span>Free Pick Up and Drop</span> -->
                <p id="msgg" class="msg"></p>
                <h1>Forgot Password?</h1>
                <p>Please enter your registered email to reset your password.</p>
              </div>
              <form action="" class="share-detail-form" id="Forgot_Password">
                @csrf
                <input type="email" placeholder="Enter Your Registered Email" name="email" id="forgetemail" class="share-detail-text" required>
                <!-- <input type="button" value="Submit" class="share-detail-btn" data-toggle="modal" data-target="#verification-popup" data-dismiss="modal"> -->

                <button type="submit" class="share-detail-btn user_forget_submit">Submit</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Forgot-Password-Popup -->
<!-- Verification-Code-Popup -->
<div class="modal-box">
  <div class="modal fade" id="verification-popup" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="share-detail-pop">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          <div class="modal-body">
            <div class="share-detail-wrap">
              <div class="share-detail-heading">
                <!-- <span>Free Pick Up and Drop</span> -->
                <p id="vmsg"></p>
                <h1>Verification Code</h1>
                <p>Enter the verification code sent to your <br> registered email/phone.</p>
              </div>
              <form action="" class="share-detail-form" id="verification-code">
                <div class="ver-code">
                  <input type="number" name="otp1" id="otp1" class="sumo-verification-txt inputs" maxlength="1" onkeypress="if(this.value.length==1) return false;">
                  <input type="number" name="otp2" id="otp2" class="sumo-verification-txt inputs" maxlength="1" onkeypress="if(this.value.length==1) return false;">
                  <input type="number" name="otp3" id="otp3" class="sumo-verification-txt inputs" maxlength="1" onkeypress="if(this.value.length==1) return false;">
                  <input type="number" name="otp4" id="otp4" class="sumo-verification-txt inputs" maxlength="1" onkeypress="if(this.value.length==1) return false;">
                </div>
                <!-- <input type="button" value="Submit" class="share-detail-btn" data-toggle="modal" data-target="#reset-password-popup" data-dismiss="modal"> -->


                <button type="submit" class="share-detail-btn">Submit</button>
                <p><a href="javascript:void(0);" style="color: #055f83;" onclick="resend_otp()"><u class="resend">RESEND</u></a></p>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Verification-Code-Popup -->
<!-- ForgetVerification-Code-Popup -->
<div class="modal-box">
  <div class="modal fade" id="forget-verification-popup" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="share-detail-pop">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          <div class="modal-body">
            <div class="share-detail-wrap">
              <div class="share-detail-heading">
                <!-- <span>Free Pick Up and Drop</span> -->
                <p id="fmsg" class="msg"></p>
                <h1>Verification Code</h1>
                <p>Enter the verification code sent to your <br> registered email/phone.</p>
              </div>
              <form action="" class="share-detail-form" id="forget-verification-code">
                @csrf
                <div class="ver-code">
                  <input type="number" name="otp1" id="fotp1" class="sumo-verification-txt inputs" maxlength="1" onkeypress="if(this.value.length==1) return false;">
                  <input type="number" name="otp2" id="fotp2" class="sumo-verification-txt inputs" maxlength="1" onkeypress="if(this.value.length==1) return false;">
                  <input type="number" name="otp3" id="fotp3" class="sumo-verification-txt inputs" maxlength="1" onkeypress="if(this.value.length==1) return false;">
                  <input type="number" name="otp4" id="fotp4" class="sumo-verification-txt inputs" maxlength="1" onkeypress="if(this.value.length==1) return false;">
                </div>
                <!-- <input type="button" value="Submit" class="share-detail-btn" data-toggle="modal" data-target="#reset-password-popup" data-dismiss="modal"> -->


                <button type="submit" class="share-detail-btn user_verification_pop">Submit</button>
                <p><a href="javascript:void(0);" style="color: #055f83;" onclick="resend_otp()"><u class="resend">RESEND</u></a></p>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Forget-Code-Popup -->


<!-- Reset-Password-Popup -->
<div class="modal-box">
  <div class="modal fade" id="reset-password-popup" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="share-detail-pop">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          <div class="modal-body">
            <div class="share-detail-wrap">
              <div class="share-detail-heading">
                <!-- <span>Free Pick Up and Drop</span> -->
                <h1>Reset Password</h1>
                <p>Please create your new password.</p>
              </div>
              <form action="" class="share-detail-form" id="reset-password">
                <!-- <input type="hidden" name="_token"  value="{{Session::token()}}"> -->
                @csrf
                <label for="" class="share-detail-lbl">
                  <input type="password" class="password-in" id="resetpassword" name="resetpassword" oninput="handleValueChange()" placeholder="Create New Password">
                  <div class="password-eye"><i class="fas eye-in fa-eye-slash" id="eye"></i></div>
                </label>
                <label for="" class="share-detail-lbl">
                  <input type="password" class="password-in" id="conformpassword" name="conformpassword" oninput="handleValueChange()" placeholder="Confirm New Password">
                  <div class="password-eye"><i class="fas eye-in fa-eye-slash" id="eye"></i></div>
                </label>
                <div style="margin-top: 7px;" id="CheckPasswordMatch"></div>
                <!-- <input type="button" value="Submit" class="share-detail-btn" id="hide" data-toggle="modal" data-target="#reset-password-suc-popup" data-dismiss="modal"> -->

                <button type="submit" class="share-detail-btn" id="hide" class="share-detail-btn reset_password_submit">Submit</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Reset-Password-Popup -->
<!-- Reset-Password-Suc-Popup -->
<div class="modal-box">
  <div class="modal fade" id="reset-password-suc-popup" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="share-detail-pop">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <button type="button" class="close bg-transparent text-dark" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          <div class="modal-body">
            <div class="share-detail-wrap">
              <div class="share-detail-heading">
                <!-- <img src="images/check.png" alt=""> -->
                <h1>Reset Password</h1>
                <p>Your password has been changed successfully!</p>
              </div>
              <form action="" class="share-detail-form">
                <input type="button" value="OK" class="share-detail-btn" data-toggle="modal" data-target="#sign-in-popup" data-dismiss="modal">
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- =================================================================end USER model====================================================== -->
<!-- =================================================================end USER model====================================================== -->
<!-- =================================================================end USER model====================================================== -->


<!-- Card-Charged-Popup -->
<div class="modal-box">
  <div class="modal fade" id="card-charged-popup" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="share-detail-pop">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <button type="button" class="close bg-transparent text-dark" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          <div class="modal-body">
            <div class="share-detail-wrap">
              <div class="share-detail-heading">
                <!-- <img src="images/check.png" alt=""> -->
                <h1>When will my card be charged?</h1>
                <p>Upon registering your interest, a nominal $1 test charge will be conducted on your card. The product charge will only be applied after enough buyers join the deal. The specific amounts at execution and fulfillment are stipulated on the product's advent page, ranging from 0% to 100% at triggered*, with the remainder paid upon fulfillment*.</p>
                <p class="mb-1"><b>Refer to T&C and contract for exact details:</b></p>
                <p class="mb-1"><b>•</b> Triggered: Minimum sales reached to start the deal.</p>
                <p><b>•</b> Fulfillment: Product considered completion.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Card-Charged-Popup -->





<!-- Bottom-To-Top-Section -->
<a id="scrollToTop" class="scroll-hide" href=""><i class="fal fa-angle-up"></i> </a>
<!-- Bottom-To-Top-Script-Section -->


{{-- <div id="cookie-popup" class="cookie-popup" style="display: none;"> --}}
    <div id="cookie-popup" class="cookie-popup" style="display: none;">
        <p>
            We use cookies to enhance your browsing experience. By continuing, you agree to our
            <a href="{{ route('privacy.policy') }}" target="_blank">Privacy Policy</a>.
        </p>
        <div class="cookie-buttons">
            <button id="acceptCookies">Accept</button>
        </div>
    </div>



<!-- Cookie Modal -->
<div id="cookie-modal" class="cookie-modal">
    <div class="cookie-modal-content">
        <span class="close">&times;</span>
        <h3>Cookie Preferences</h3>
        <label><input type="checkbox" id="necessaryCookies" checked disabled> Necessary Cookies</label>
        <label><input type="checkbox" id="analyticsCookies"> Analytics Cookies</label>
        <label><input type="checkbox" id="marketingCookies"> Marketing Cookies</label>
        <div class="cookie-modal-buttons">
            <button id="saveCookiePreferences">Save Preferences</button>
        </div>
    </div>
</div>

<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content clearfix">
            <div class="modal-heading">
                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="logout-in">
                    <img src="{{asset('user/images/seller-icon.png')}}" alt="">
                    <p>Proceed to the Broker Dashboard?</p>
                    <!-- <small style="color: red;">You will redirected to the Broker Dashboard</small> -->
                    <form id="sell_on_sumo_direct" method="post">
                        @csrf
                        <span id="sell_on_somo_popup_form_entry"></span>
                        <!-- <a type="button" class="logout-in-btn" data-dismiss="modal" aria-label="Close">Cancel</a> -->
                        <button type="submit" class="logout-in-btn logout-in-btn-red">OK</button>
                    </form>
                </div>



            </div>



        </div>



    </div>
</div>


<!-- progresh loading  -->
<div id="progress_data" class="modal fade" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-m">
        <div class="modal-content">
            <div class="modal-header"><h3 id="progress_bar_heading" style="margin:0;">Loading...</h3></div>
            <div class="modal-body">
                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">
                </div>
            </div>
        </div>
    </div>
</div>



<link rel="stylesheet" href="{{ asset('dist/build/css/intlTelInput.css')}}" />
<script src="{{ asset('dist/build/js/intlTelInput.js')}}"></script>
<script src="{{ asset('dist/build/js/utils.js')}}"></script>



<script>
    document.addEventListener("DOMContentLoaded", function() {
        let cookiePopup = document.getElementById("cookie-popup");

        // Function to get cookie value
        function getCookie(name) {
            let match = document.cookie.match(new RegExp("(^| )" + name + "=([^;]+)"));
            return match ? match[2] : null;
        }

        // Check if cookie exists
        if (!getCookie("cookie_consent")) {
            cookiePopup.style.display = "flex";
        }

        // Accept cookies button
        document.getElementById("acceptCookies").addEventListener("click", function() {
            document.cookie = "cookie_consent=true; path=/; max-age=" + (60 * 60 * 24 * 30);
            cookiePopup.style.display = "none";
        });
    });





  document.addEventListener("DOMContentLoaded", function() {
    const observer = new MutationObserver((mutationsList, observer) => {
      // Loop through all mutations that just occurred
      for (const mutation of mutationsList) {
        if (mutation.type === 'childList') {
          // Check if the added nodes include elements with the class you're targeting
          const newElements = Array.from(mutation.addedNodes).filter(node => node.nodeType === 1 && node.matches('.iti__flag-container'));
          newElements.forEach(element => {
            console.log('New .iti__flag-container element detected'); // Debug log
            // Add a click event listener to toggle the 'test' class on the first <ul>
            element.addEventListener('click', () => {
              const ulElement = element.querySelector('ul');
              if (ulElement) {
                // alert("toggle on");
                console.log('Toggling class on <ul>'); // Debug log
                ulElement.className = 'iti__country-list';
              } else {
                //alert("no toggle");
                console.log('<ul> not found inside .iti__flag-container'); // Debug log
              }
            });
          });
        }
      }
    });

    // Start observing the document body for child additions
    observer.observe(document.body, {
      childList: true,
      subtree: true
    });
    var phoneInput = document.querySelector("#phone");

    // Initialize intlTelInput
    var iti = window.intlTelInput(phoneInput, {
      initialCountry: "us",
      separateDialCode: true,
      utilsScript: "{{ asset('dist/build/js/utils.js')}}",
    });

    var selectedFlag = document.querySelector(".iti__selected-flag");
    var countryList = document.querySelector(".iti__country-list");

    // Toggle visibility and aria-expanded on flag container click
    selectedFlag.addEventListener("click", function() {
      var isExpanded = selectedFlag.getAttribute("aria-expanded") === "true";

      // Toggle aria-expanded attribute
      selectedFlag.setAttribute("aria-expanded", isExpanded ? "false" : "true");

      // Toggle iti__hide class
      countryList.classList.toggle("iti__hide", isExpanded);
    });

    // Listen for clicks on the country list and handle selection
    countryList.addEventListener("click", function(event) {
      let clickedCountry = event.target.closest(".iti__country");

      if (clickedCountry) {
        let countryCode = clickedCountry.getAttribute("data-dial-code");
        let countryIso2 = clickedCountry.getAttribute("data-country-code");

        // Update the phone input to the selected country
        iti.setCountry(countryIso2);

        // Update hidden inputs
        document.querySelector("#phone_code").value = countryCode;
        document.querySelector("#country").value = countryIso2;

        // Close the dropdown after selection
        countryList.classList.add("iti__hide");
        selectedFlag.setAttribute("aria-expanded", "false");
      }
    });

    // Hide dropdown when clicking outside of the dropdown and flag container
    document.addEventListener("click", function(event) {
      let isClickInside =
        event.target.closest(".iti__flag-container") ||
        event.target.closest(".iti__country-list");

      if (!isClickInside) {
        // Close the dropdown if the click is outside
        countryList.classList.add("iti__hide");
        selectedFlag.setAttribute("aria-expanded", "false");
      }
    });
  });
</script>


<script>
  document.addEventListener("DOMContentLoaded", function() {

    var phoneInput = document.querySelector("#phone_broker");

    // Initialize intlTelInput
    var iti = window.intlTelInput(phoneInput, {
      initialCountry: "us",
      separateDialCode: true,
      utilsScript: "{{ asset('dist/build/js/utils.js')}}",
    });

    var selectedFlag = document.querySelector(".iti__selected-flag");
    var countryList = document.querySelector(".iti__country-list");

    // Set default values for hidden fields when the page loads
    document.querySelector("#phone_code_broker").value = iti.getSelectedCountryData().dialCode; // Set phone code
    document.querySelector("#country_broker").value = iti.getSelectedCountryData().iso2; // Set country iso2

    // Toggle visibility and aria-expanded on flag container click
    selectedFlag.addEventListener("click", function() {
      var isExpanded = selectedFlag.getAttribute("aria-expanded") === "true";

      // Toggle aria-expanded attribute
      selectedFlag.setAttribute("aria-expanded", isExpanded ? "false" : "true");

      // Toggle iti__hide class
      countryList.classList.toggle("iti__hide", isExpanded);
    });

    // Listen for clicks on the country list and handle selection
    countryList.addEventListener("click", function(event) {
      let clickedCountry = event.target.closest(".iti__country");

      if (clickedCountry) {
        let countryCode = clickedCountry.getAttribute("data-dial-code");
        let countryIso2 = clickedCountry.getAttribute("data-country-code");

        // Update the phone input to the selected country
        iti.setCountry(countryIso2);

        // Update hidden inputs
        document.querySelector("#phone_code_broker").value = countryCode;
        document.querySelector("#country_broker").value = countryIso2;

        // Close the dropdown after selection
        countryList.classList.add("iti__hide");
        selectedFlag.setAttribute("aria-expanded", "false");
      }
    });

    // Hide dropdown when clicking outside of the dropdown and flag container
    document.addEventListener("click", function(event) {
      let isClickInside =
        event.target.closest(".iti__flag-container") ||
        event.target.closest(".iti__country-list");

      if (!isClickInside) {
        // Close the dropdown if the click is outside
        countryList.classList.add("iti__hide");
        selectedFlag.setAttribute("aria-expanded", "false");
      }
    });
  });
</script>

<!-- Style for phonenumber in -->
<style>
  /* Ensure all form inputs stretch to full width */
  .share-detail-text,
  .full-width {
    width: 100% !important;
    box-sizing: border-box;
  }

  /* Adjust the input group container */
  .custom-input-group {
    width: 100%;
  }

  /* Phone input specific styles */
  #phone {
    width: 100% !important;
    padding: 10px;
    padding-left: 7%;
    border-radius: 4px;
    border: 1px solid #ccc;
  }

  #phone_broker {
    width: 100% !important;
    padding: 10px;
    padding-left: 7%;
    border-radius: 4px;
    border: 1px solid #ccc;
  }

  .iti {
    width: 100% !important;
  }

  ul#iti-0__country-listbox {
    width: 350px;
    height: 150px;
  }

  ul#iti-1__country-listbox {
    width: 350px;
    height: 150px;
  }

  .iti__country-list.iti__hide {
    display: none !important;
  }

  .iti__country-list {
    visibility: visible;
    display: block !important;
    max-height: 200px;
    overflow-y: auto;
    position: absolute !important;
    z-index: 1050;
    background: #fff;
    border: 1px solid #ccc;
    border-radius: 4px;
    width: 100%;
  }

  .iti__country {
    display: flex !important;
    align-items: center;
    padding: 5px 10px;
    cursor: pointer;
  }

  .iti__country:hover {
    background-color: #f0f0f0;
  }

  .iti__flag-container {
    cursor: pointer;
  }
   #cookie-popup {
        /* opacity: 0; */
        /* visibility: hidden; */
        /* transition: opacity 0.3s ease-in-out; */
        /* position: fixed; */
        /* bottom: 20px; */
        /* right: 20px; */
        /* background: white; */
        /* padding: 10px; */
        /* box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); */
    }

</style>





<!-- JS -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
{{-- <script src="{{asset('frontend/js/common.js')}}" type="text/javascript"></script> --}}




<!-- =========================================================================================== -->
<!-- =====================================BROKER AJAX=========================================== -->
<!-- =========================================================================================== -->


<!------- Sign start------->


<script type="text/javascript">
  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });
</script>


<!------ Sign end------->

<!-- ---- forget password------->


<!------- forget password------->


<!-- forgetotpverify -->

<script type="text/javascript">
  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });
</script>

<!-- forgetotpverify -->


<!-- resetpassword -->

<script>

</script>

<script>
  function BrokerhandleValueChange() {
    var password = document.getElementById('resetpasswordbroker').value;
    var cconfirm_password = document.getElementById('conformpasswordbroker').value;
    if (password == cconfirm_password) {
      var passworcheck = document.getElementById('CheckPasswordMatchbroker');
      passworcheck.innerHTML = 'password match';
      document.getElementById('hidebroker').disabled = false;
    } else {
      var passworchecked = document.getElementById('CheckPasswordMatchbroker');
      passworchecked.innerHTML = 'password Not match';
      document.getElementById('hidebroker').disabled = true;
    }
  }
</script>
<!-- ==================================END BROKER AJAX========================================= -->
<!-- =========================================================================================== -->


<script type="text/javascript">
  // var base_url =
  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });
</script>


<!------- Sign end------->



<!------- forget password------->


<!-- forgetotpverify -->

<script type="text/javascript">
  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });
</script>

<!-- forgetotpverify -->


<!-- resetpassword -->


<!-- resetpassword -->

<script>
  function handleValueChange() {
    var password = document.getElementById('resetpassword').value;
    var cconfirm_password = document.getElementById('conformpassword').value;
    if (password == cconfirm_password) {
      var passworcheck = document.getElementById('CheckPasswordMatch');
      passworcheck.innerHTML = 'password match';
      document.getElementById('hide').disabled = false;
    } else {
      var passworchecked = document.getElementById('CheckPasswordMatch');
      passworchecked.innerHTML = 'password Not match';
      document.getElementById('hide').disabled = true;
    }
  }
</script>
<style>
  #msgb {
    font-size: medium;
    font-weight: bold;
    color: red;
  }

  #msg {
    font-size: medium;
    font-weight: bold;
    color: #FF0000;
  }

  #msgg {
    font-size: medium;
    font-weight: bold;
    color: #FF0000;
  }

  #msggg {
    font-size: medium;
    font-weight: bold;
    color: #FF0000;
  }

  #pmsg {
    font-size: medium;
    font-weight: bold;
    color: #FF0000;
  }

  #vmsg {
    font-size: medium;
    font-weight: bold;
    color: #FF0000;
  }

  #fmsg {
    font-size: medium;
    font-weight: bold;
    color: #FF0000;
  }
</style>

<!-- Heema-->

<!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.9/css/intlTelInput.css" rel="stylesheet" media="screen">
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.9/js/intlTelInput.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.9/js/intlTelInput.min.js"></script> -->








<!-- <script src="{{asset('frontend/js/jquery.js')}}" type="text/javascript"></script> -->
<script src="{{asset('frontend/js/bootstrap.min.js')}}" type="text/javascript"></script>
<script src="{{asset('frontend/js/custom.js')}}" type="text/javascript"></script>
<script src="{{asset('frontend/js/owl-slider.js')}}" type="text/javascript"></script>
<script src="{{asset('frontend/js/animation.js')}}" type="text/javascript"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script src="{{asset('frontend/js/search-product-list.js')}}" type="text/javascript"></script>
<script src="{{asset('dist/toast/toastr.js')}}" type="text/javascript"></script>
<script src="{{asset('dist/social/share.js')}}" type="text/javascript"></script>

<!-- ================================================================================================== -->
<!-- ================================================================================================== -->
<!-- ================================================================================================== -->
<!-- ================================================================================================== -->
<script>
 $('#signup').submit(function(e) {
    e.preventDefault(); // Prevent normal form submission
    console.log('Form submitted');
    $('.user_signup_submit').attr('disabled', true).text('Submitting...');
     $('.loading').show();
    // Create FormData object to send form data
    let formData = new FormData(this);

    // You can log formData here to check the values
    console.log(formData);

    // Send the AJAX request
    $.ajax({
      url: '{{ route("user_signup") }}', // Ensure this route is correct
      type: 'POST',
      dataType: 'json',
      data: formData,
      processData: false, // Prevent jQuery from converting the FormData object
      contentType: false, // Let FormData set its own content type (multipart/form-data)
      success: function(res) {
        console.log(res); // Log the response from the server
        $('.user_signup_submit').attr('disabled', false).text('Submit');

        if (res.status == 200) {
          $('.loading').hide();

          // On success, hide the signup modal and show verification modal
          $('#sign-up-popup').modal('hide');
          $('#verification-popup').modal('show');
          // Optionally, redirect after successful signup
          // window.location = '/summary-price-details';
        } else {
          // If validation errors occur, show error messages
           $('.loading').hide();
          $.each(res.errors, function(field_name, error) {
            toastr.error(error); // Show toastr error
          });
        }
      },
      error: function(xhr, status, error) {
        // In case of an AJAX error
         $('.loading').hide();
        $('.user_signup_submit').attr('disabled', false).text('Submit');
        console.log("Error:", error); // Log the error
        console.log("Response:", xhr.responseText); // Log the response for debugging
        toastr.error('Something went wrong, please try again later.');
      }
    });
  });
  // opt varification ===========================

$('#verification-code').on('submit', function(e) {
    e.preventDefault();
    $('.loading').show();
    const $submitBtn = $(this).find('.share-detail-btn');
    $submitBtn.prop('disabled', true).text('Submitting...');

    let formData = new FormData(this);

    $.ajax({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: '{{ route("otp_verify") }}',
        type: "POST",
        processData: false,
        contentType: false,
        data: formData,
        success: function(res) {
            $submitBtn.prop('disabled', false).text('Submit');

            if (res.status == 200) {
              $('.loading').hide();
                toastr.success(res.msg);
                toastr.success('Please Login');
                $("#sign-in-popup").modal('show');
                $("#verification-popup").modal('hide');
            } else {
              $('.loading').hide();
                $.each(res.errors, function(field_name, error) {
                    toastr.error(error);
                });
            }
        },
        error: function() {
            $submitBtn.prop('disabled', false).text('Submit');
            toastr.error('Something went wrong');
        }
    });
});

</script>


<!------- Sign with phone and email start------->
<!-- <script>
  $('input[name="login_type"]').on('change', function() {
    if ($('#sign_in_email').is(':checked')) {
      $('#user_email').show().prop('required', true);
      $('#user_phone').hide().prop('required', false);
    } else if ($('#sign_in_phone').is(':checked')) {
      $('#user_email').hide().prop('required', false);
      $('#user_phone').show().prop('required', true);
    }
  });


  $(document).ready(function() {
    if ($('#sign_in_email').is(':checked')) {
      $('#user_email').show();
      $('#user_phone').hide();
    } else {
      $('#user_email').hide();
      $('#user_phone').show();
    }
  });
  </script> -->

<!------- Sign start------->
<script>
  $('#user_sign').on('submit', function(e) {
    e.preventDefault(); // prevent default form submission

    let formData = new FormData(this);

    // Show loading indicator immediately after submit
    $('.loading').show();

    $.ajax({
      url: '{{route("user_login")}}',
      type: "POST",
      dataType: 'json',
      processData: false,
      contentType: false,
      data: formData,
      success: function(res) {
        if (res.status == 200) {
          toastr.success(res.msg);

          // Keep loading visible during redirect/reload
          setTimeout(function () {
            location.reload(); // or use window.location.href = 'new-url';
          }, 1000);
        } else {
          // Hide loading if there are errors
          $('.loading').hide();

          $.each(res.errors, function(field_name, error) {
            toastr.error(error);
          });
        }
      },
      error: function() {
        $('.loading').hide();
        toastr.error('Something went wrong. Please try again.');
      }
    });
  });
</script>
<!------- forget password------->
<script>
  $('#Forgot_Password').on('submit', function(e) {
    e.preventDefault();
    // let email = $("#forgetemail").val();
    // let _token = $("input[name=_token]").val();

    $('.user_forget_submit').attr('disabled', true).text('Submitting..');
   if ($('#forgetemail')[0].checkValidity()) {
      $('.loading').show();
    }
    let formData = new FormData(this);
    $.ajax({
      url: "{{route('user_forget_password')}}",
      type: "POST",
      // data: {
      //   email: email,
      //   _token: _token
      // },
      dataType: 'json',
      processData: false,
      contentType: false,
      data: formData,
      success: function(res) {
        $('.loading').show();
        console.log(res)
        $('.user_forget_submit').attr('disabled', false).text('Submit');
        if (res.status == 200) {
           $('.loading').hide();
          $("#forgot-popup").modal('hide');
          $("#forget-verification-popup").modal('show');
        } else {
          $('.loading').hide();
          // document.getElementById("vmsg").innerHTML = "Email And Mobile Number Not  exist?";
          $.each(res.errors, function(field_name, error) {
            toastr.error(error);
          });
        }
      }
    });

  });
</script>
<script>
  $('#forget-verification-code').on('submit', function(e) {
    e.preventDefault();
    // let otp1 = $("#fotp1").val();
    // let otp2 = $("#fotp2").val();
    // let otp3 = $("#fotp3").val();
    // let otp4 = $("#fotp4").val();

    $('.user_verification_pop').attr('disabled', true).text('Submitting..');
    let formData = new FormData(this);
    // let _token = $("input[name=_token]").val();
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      url: '{{route("forget_otp_verify")}}',
      type: "POST",
      dataType: 'json',
      // data: {
      //   otp1: otp1,
      //   otp2: otp2,
      //   otp3: otp3,
      //   otp4: otp4,

      // },
      processData: false,
      contentType: false,
      data: formData,
      success: function(res) {
        $('.user_verification_pop').attr('disabled', false).text('Submit');

        if (res.status == 200) {
          $("#reset-password-popup").modal('show');
          $("#forget-verification-popup").modal('hide');

        } else {
          $.each(res.errors, function(field_name, error) {
            toastr.error(error);
          });
          // document.getElementById("fmsg").innerHTML = "Otp Not Matched ?";
        }

      }
    });

  });
</script>
<script>
  $('#reset-password').on('submit', function(e) {
    e.preventDefault();
    // let resetpassword = $("#resetpassword").val();
    // let conformpassword = $("#conformpassword").val();
    // let _token = $("input[name=_token]").val();

     const password = $('#resetpassword').val();
    const confirmPassword = $('#conformpassword').val();

    
    if (password !== confirmPassword) {
      toastr.error("Passwords do not match");
      return;
    }

    $('.reset_password_submit').attr('disabled', true).text('Submitting..');
      $('.loading').show();
    let formData = new FormData(this);
    $.ajax({
      url: '{{route("user_create_password")}}',
      type: "POST",
      dataType: 'json',
      // data: {
      //   resetpassword: resetpassword,
      //   conformpassword: conformpassword,
      //   _token: _token
      // },
      processData: false,
      contentType: false,
      data: formData,
      success: function(res) {
        // console.log(res)
          $('.loading').hide();
        $('.reset_password_submit').attr('disabled', false).text('Submit');
        if (res.status == 200) {
          $("#sign-in-popup").modal('show');
          $("#reset-password-popup").modal('hide');
          toastr.success(res.msg);
          toastr.success('Please Login');
        } else {
          $.each(res.errors, function(field_name, error) {
            toastr.error(error);
          });
          // document.getElementById("msg").innerHTML = "Email And Mobile Number Not  exist?";
        }
      }
    });

  });
</script>

<!-- =================================================================================================== -->
<!-- =============================================Broker============================================== -->
<!-- =================================================================================================== -->

<script>
  $('#broker_sign').on('submit', function(e) {
    e.preventDefault();
    // let user_email = $("#broker_email").val();
    // let password = $("#broker_password").val();
    // let _token = $("input[name=_token]").val();
    let formData = new FormData(this);
    $.ajax({
      url: '{{route("broker_login")}}',
      type: "POST",
      dataType: 'json',
      // data: {
      //   email: user_email,
      //   password: password,
      //   _token: _token
      // },
      processData: false,
      contentType: false,
      data: formData,
      success: function(res) {
        if (res.status == 200) {
          // window.location = '/';
          toastr.success(res.msg)
          location.reload();
        } else {
          // document.getElementById("msg").innerHTML = "Email And Mobile are Wrong?";
          $.each(res.errors, function(field_name, error) {
            toastr.error(error);
          });
        }
      }
    });

  });
</script>
<script>
  $('#signup-broker').submit(function(e) {
    e.preventDefault();

    $('.signup_broker_submit').attr('disabled', true).text('Submitting..');
    let formData = new FormData(this);
    // console.log(formData));
    $.ajax({
      // cache: false,
      url: '{{route("broker_signup")}}',
      type: 'POST',
      headers: {
        'X-CSRF-TOKEN':  $('meta[name="csrf-token"]').attr('content')
      },
      dataType: 'json',
      data: formData, //form.serialize()
      processData: false,
      contentType: false,
      success: function(res) {
        $('.signup_broker_submit').attr('disabled', false).text('Submit');
        if (res.status == 200) {
          $('#sign-up-popup-broker').modal('hide');
          $('#verification-popup-broker').modal('show');


          // window.location = '/summary-price-details';
        } else {
          $.each(res.errors, function(field_name, error) {
            toastr.error(error);
          });
        }
      },
      error: function(result) {
        $('.signup_broker_submit').attr('disabled', false).text('Submit');
        alert(result);
      }
    });
  })
</script>
<script>
  $('#verification-code-broker').on('submit', function(e) {
    e.preventDefault();
    // let otp1 = $("#otpb1").val();
    // let otp2 = $("#otpb2").val();
    // let otp3 = $("#otpb3").val();
    // let otp4 = $("#otpb4").val();
    // let _token = $("input[name=_token]").val();

    $('.broker_verification_broker').attr('disabled', true).text('Submitting..');
    let formData = new FormData(this);
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      url: "{{route('broker_otp_verify')}}",
      type: "POST",
      dataType: 'json',
      // data: {
      //   otp1: otp1,
      //   otp2: otp2,
      //   otp3: otp3,
      //   otp4: otp4,

      // },
      processData: false,
      contentType: false,
      data: formData,
      success: function(res) {
        $('.broker_verification_broker').attr('disabled', false).text('Submit');
        if (res.status == 200) {
          toastr.success(res.msg);
          toastr.success('Please Login');
          $("#sign-in-popup-broker").modal('show');
          $("#verification-popup-broker").modal('hide');
        } else {
          $.each(res.errors, function(field_name, error) {
            toastr.error(error);
          });
          // document.getElementById("vmsg").innerHTML = "Otp Not Matched ?";
        }

      }

    });

  });
</script>
<script>
  $('#reset-password-broker').on('submit', function(e) {
    e.preventDefault();
    // let resetpassword = $("#resetpasswordbroker").val();
    // let conformpassword = $("#conformpasswordbroker").val();
    // let _token = $("input[name=_token]").val();

    $('.reset-password-broker-submit').attr('disabled', true).text('Submitting..');
    let formData = new FormData(this);
    $.ajax({
      url: '{{route("broker_create_password")}}',
      type: "POST",
      dataType: 'json',
      // data: {
      //   resetpassword: resetpassword,
      //   conformpassword: conformpassword,
      //   _token: _token
      // },
      processData: false,
      contentType: false,
      data: formData,
      success: function(res) {
        $('.reset-password-broker-submit').attr('disabled', false).text('Submit');
        if (res.status == 200) {
          $("#sign-in-popup-broker").modal('show');
          $("#reset-password-popup-broker").modal('hide');
          toastr.success(res.msg);
          toastr.success('Please Login');
        } else {
          $.each(res.errors, function(field_name, error) {
            toastr.error(error);
          });
          // document.getElementById("msg").innerHTML = "Email And Mobile Number Not  exist?";
        }
      }
    });

  });
</script>
<script>
  $('#forget-verification-code-broker').on('submit', function(e) {
    e.preventDefault();
    // let otp1 = $("#fotpb1").val();
    // let otp2 = $("#fotpb2").val();
    // let otp3 = $("#fotpb3").val();
    // let otp4 = $("#fotpb4").val();
    // let _token = $("input[name=_token]").val();

    $('.broker_verification_pop').attr('disabled', true).text('Submitting..');
    let formData = new FormData(this);
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      url: '{{route("broker_forget_otp_verify")}}',
      type: "POST",
      dataType: 'json',
      // data: {
      //   otp1: otp1,
      //   otp2: otp2,
      //   otp3: otp3,
      //   otp4: otp4,

      // },
      processData: false,
      contentType: false,
      data: formData,
      success: function(res) {
        $('.broker_verification_pop').attr('disabled', false).text('Submit');
        if (res.status == 200) {
          $("#reset-password-popup-broker").modal('show');
          $("#forget-verification-popup-broker").modal('hide');

        } else {
          $.each(res.errors, function(field_name, error) {
            toastr.error(error);
          });
          // document.getElementById("fmsg").innerHTML = "Otp Not Matched ?";
        }

      }

    });

  });
</script>
<script>
  $('#Forgot_Password_broker').on('submit', function(e) {
    e.preventDefault();
    // let email = $("#forgetemailbroker").val();
    // let _token = $("input[name=_token]").val();
    $('.broker_forget_submit').attr('disabled', true).text('Submitting..');
    let formData = new FormData(this);
    $.ajax({
      url: '{{route("broker_forget_password")}}',
      type: "POST",
      dataType: 'json',
      // data: {
      //   email: email,
      //   _token: _token
      // },
      processData: false,
      contentType: false,
      data: formData,
      success: function(res) {
        $('.broker_forget_submit').attr('disabled', false).text('Submit');
        if (res.status == 200) {
          $("#forgot-popup-broker").modal('hide');
          $("#forget-verification-popup-broker").modal('show');
        } else {
          // document.getElementById("vmsg").innerHTML = "Email And Mobile Number Not  exist?";
          $.each(res.errors, function(field_name, error) {
            toastr.error(error);
          });
        }
      }
    });

  });
</script>
<script>
  function resend_otp(e) {

    $('.resend').text('Sending..');
    $.ajax({
      url: '{{route("resend_otp")}}',
      type: "get",
      dataType: 'json',
      // data: {
      //   email: email,
      //   _token: _token
      // },
      processData: false,
      contentType: false,
      // data:formData,
      success: function(res) {
        console.log(res)
        $('.resend').text('RESEND');
        if (res.status == 200) {
          toastr.success(res.msg);
          // $("#forgot-popup-broker").modal('hide');
          // $("#forget-verification-popup-broker").modal('show');
        } else {
          // document.getElementById("vmsg").innerHTML = "Email And Mobile Number Not  exist?";
          $.each(res.errors, function(field_name, error) {
            toastr.error(error);
          });
        }
      }
    });

  };
</script>
<script>
  function broker_resend_otp() {

    $('.resend_broker').text('Sending..');
    $.ajax({
      url: '{{route("broker_resend_otp")}}',
      type: "get",
      dataType: 'json',
      // data: {
      //   email: email,
      //   _token: _token
      // },
      processData: false,
      contentType: false,
      // data:formData,
      success: function(res) {
        $('.resend_broker').text('RESEND');
        console.log(res)
        if (res.status == 200) {
          toastr.success(res.msg);
          // $("#forgot-popup-broker").modal('hide');
          // $("#forget-verification-popup-broker").modal('show');
        } else {
          // document.getElementById("vmsg").innerHTML = "Email And Mobile Number Not  exist?";
          $.each(res.errors, function(field_name, error) {
            toastr.error(error);
          });
        }
      }
    });

  };
</script>

<script>
  function timeSince(date) {

    var seconds = Math.floor((new Date() - date) / 1000);

    var interval = seconds / 31536000;

    if (interval > 1) {
      return Math.floor(interval) + " years";
    }
    interval = seconds / 2592000;
    if (interval > 1) {
      return Math.floor(interval) + " months";
    }
    interval = seconds / 86400;
    if (interval > 1) {
      return Math.floor(interval) + " days";
    }
    interval = seconds / 3600;
    if (interval > 1) {
      return Math.floor(interval) + " hours";
    }
    interval = seconds / 60;
    if (interval > 1) {
      return Math.floor(interval) + " minutes";
    }
    return Math.floor(seconds) + " seconds";
  }
</script>

<!-- <script>

  function cartCount()
  {


  }
</script> -->
<script>
  $(document).ready(function() {
    // toastr.success('success');
    // $('#cart_counter').html(0);


    if ('{{auth_user()}}') {
      $.ajax({
        url: "/login_user_cart_count",
        type: "get",
        dataType: 'json',
        processData: false,
        contentType: false,
        success: function(response) {
          if (response.status == 200) {

            $('#cart_counter_auth_user').html(response.cart_count);
          } else {
            toastr.error('Email And Mobile are Wrong?');
          }
        }
      });
    } else {
      $('#cart_counter').html(localStorage.getItem('cart_count') ?? 0);
    }


  });

$('#broker_sumo_dashboard').on('click',function() {
    let user_id = `{{session('login_id')}}`;
    console.log('hjjdgf',user_id);
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $.ajax({

        // cache: false,
        url: '{{route("profilebyId")}}',
        type: 'POST',
        dataType: 'json',
        data: JSON.stringify({user_id}),
        processData: false,
        contentType: "application/json; charset=utf-8",
        success: function(res) {
        if (res.status == 200)
        {


            // let html =  `
            // <input type="hidden" name="first_name" value="${res.data.first_name}"/>
            // <input type="hidden" name="last_name" value="${res.data.last_name}"/>
            // <input type="hidden" name="phone_code" value="${res.data.phone_code}"/>
            // <input type="hidden" name="iso2" value="${res.data.iso2}"/>
            // <input type="hidden" name="phone" value="${res.data.phone}"/>
            // <input type="hidden" name="email" value="${res.data.email}"/>
            // <input type="hidden" name="password" value="${res.data.password}"/>
            // <input type="hidden" name="as_broker_login" value="1"/>
            // `;
            let html = {
                first_name : res.data.first_name,
                last_name : res.data.last_name,
                phone_code : res.data.phone_code,
                iso2 : res.data.iso2,
                phone : res.data.phone,
                email : res.data.email,
                password : res.data.password,
                as_broker_login : 1
            }

            sell_on_sumo_direct(html);
            // $('#sell_on_somo_popup_form_entry').html(html);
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

});


// $('#sell_on_sumo_direct').submit(function(event){
//     event.preventDefault();
function sell_on_sumo_direct(html){
    let userData = html;
    console.log("response sell_on_sumo_direct:-",userData);

    // let formData = new FormData(this);
    // $('#exampleModal').modal('hide');
    // $('#progress_data').modal('show');

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $.ajax({
        // cache: false,
        url: '{{route("sell_on_sumo_direct")}}',
        type: 'POST',
        dataType: 'json',
        data: userData,
        // processData: false,
        // contentType: false,
        success: function(res) {
        if (res.status == 200)
        {
            window.location.href = '{{route("broker_profile")}}'
            // $('#progress_data').modal('show');

            //     setTimeout(function () {
            //         $('#progress_bar_heading').html('Redirect to the Broker Dashboard..')
            //     }, 2000);
            //     setTimeout(function () {
            //         window.location.href = '{{route("broker_profile")}}'
            //     }, 5000);
            // $('#sell_on_somo_popup_form_entry').html(html);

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

};
</script>


<style>
  /* General styling for the input group */
  .custom-input-group {
    display: flex;
    align-items: center;
    width: 100%;
    /* Ensure the group takes full width */
  }

  /* Style for the select dropdown */
  .custom-select {
    display: flex;
    align-items: center;
    border: 1px solid #ccc;
    border-right: none;
    height: 40px;
    padding-left: 10px;
    font-size: 16px;
    width: 100px;
    /* Fixed width to fit the flag + country code */
    background-color: #fff;
  }

  /* Flag image inside the select dropdown */
  .flag-img {
    width: 20px;
    /* Adjust flag size */
    height: 15px;
    margin-right: 5px;
  }

  /* Style for the phone number input field */
  .form-control {
    flex-grow: 1;
    border: 1px solid #ccc;
    border-left: none;
    /* No border between the country code and phone input */
    height: 40px;
    padding-left: 10px;
    /* Space between number and input field */
    font-size: 16px;
    background-color: #fff;
  }

  /* Add custom focus effect */
  .form-control:focus,
  .custom-select:focus {
    outline: none;
    border-color: #007bff;
  }

  /* Remove the default arrow from select */
  .custom-select::-ms-expand {
    display: none;
  }

  /* Styling for input group append section */
  .input-group-append {
    margin-left: 0;
    display: flex;
  }

  /* Optional: Add some spacing around the form */
  .form-group {
    margin-bottom: 15px;
  }
</style>

<style>
    /* Absolute Center Spinner */


    /* @media (max-width:1366px) { */

    .loading {

        position: fixed;

        z-index: 9999;

        height: 2em;

        width: 2em;

        overflow: show;

        margin: auto;

        top: 0;

        left: 0;

        bottom: 0;

        right: 0;

    }



    /* Transparent Overlay */

    .loading:before {

        content: '';

        display: block;

        position: fixed;

        top: 0;

        left: 0;

        width: 100%;

        height: 100%;

        background: radial-gradient(rgba(20, 20, 20, .8), rgba(0, 0, 0, .8));



        background: -webkit-radial-gradient(rgba(20, 20, 20, .8), rgba(0, 0, 0, .8));

    }



    /* :not(:required) hides these rules from IE9 and below */

    .loading:not(:required) {

        /* hide "loading..." text */

        font: 0/0 a;

        color: transparent;

        text-shadow: none;

        background-color: transparent;

        border: 0;

    }



    .loading:not(:required):after {

        content: '';

        display: block;

        font-size: 10px;

        width: 1em;

        height: 1em;

        margin-top: -0.5em;

        -webkit-animation: spinner 150ms infinite linear;

        -moz-animation: spinner 150ms infinite linear;

        -ms-animation: spinner 150ms infinite linear;

        -o-animation: spinner 150ms infinite linear;

        animation: spinner 150ms infinite linear;

        border-radius: 0.5em;

        -webkit-box-shadow: rgba(255, 255, 255, 0.75) 1.5em 0 0 0, rgba(255, 255, 255, 0.75) 1.1em 1.1em 0 0, rgba(255, 255, 255, 0.75) 0 1.5em 0 0, rgba(255, 255, 255, 0.75) -1.1em 1.1em 0 0, rgba(255, 255, 255, 0.75) -1.5em 0 0 0, rgba(255, 255, 255, 0.75) -1.1em -1.1em 0 0, rgba(255, 255, 255, 0.75) 0 -1.5em 0 0, rgba(255, 255, 255, 0.75) 1.1em -1.1em 0 0;

        box-shadow: rgba(255, 255, 255, 0.75) 1.5em 0 0 0, rgba(255, 255, 255, 0.75) 1.1em 1.1em 0 0, rgba(255, 255, 255, 0.75) 0 1.5em 0 0, rgba(255, 255, 255, 0.75) -1.1em 1.1em 0 0, rgba(255, 255, 255, 0.75) -1.5em 0 0 0, rgba(255, 255, 255, 0.75) -1.1em -1.1em 0 0, rgba(255, 255, 255, 0.75) 0 -1.5em 0 0, rgba(255, 255, 255, 0.75) 1.1em -1.1em 0 0;

    }



    /* Animation */



    @-webkit-keyframes spinner {

        0% {

            -webkit-transform: rotate(0deg);

            -moz-transform: rotate(0deg);

            -ms-transform: rotate(0deg);

            -o-transform: rotate(0deg);

            transform: rotate(0deg);

        }

        100% {

            -webkit-transform: rotate(360deg);

            -moz-transform: rotate(360deg);

            -ms-transform: rotate(360deg);

            -o-transform: rotate(360deg);

            transform: rotate(360deg);

        }

    }

    @-moz-keyframes spinner {

        0% {

            -webkit-transform: rotate(0deg);

            -moz-transform: rotate(0deg);

            -ms-transform: rotate(0deg);

            -o-transform: rotate(0deg);

            transform: rotate(0deg);

        }

        100% {

            -webkit-transform: rotate(360deg);

            -moz-transform: rotate(360deg);

            -ms-transform: rotate(360deg);

            -o-transform: rotate(360deg);

            transform: rotate(360deg);

        }

    }

    @-o-keyframes spinner {

        0% {

            -webkit-transform: rotate(0deg);

            -moz-transform: rotate(0deg);

            -ms-transform: rotate(0deg);

            -o-transform: rotate(0deg);

            transform: rotate(0deg);

        }

        100% {

            -webkit-transform: rotate(360deg);

            -moz-transform: rotate(360deg);

            -ms-transform: rotate(360deg);

            -o-transform: rotate(360deg);

            transform: rotate(360deg);

        }

    }

    @keyframes spinner {

        0% {

            -webkit-transform: rotate(0deg);

            -moz-transform: rotate(0deg);

            -ms-transform: rotate(0deg);

            -o-transform: rotate(0deg);

            transform: rotate(0deg);

        }

        100% {

            -webkit-transform: rotate(360deg);

            -moz-transform: rotate(360deg);

            -ms-transform: rotate(360deg);

            -o-transform: rotate(360deg);

            transform: rotate(360deg);

        }

    }

    /* } */
</style>
