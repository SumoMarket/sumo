<footer>

  <meta name="csrf-token" content="{{ csrf_token() }}">

  <div class="footer-wrap">

    <div class="container">

      <div class="row">

        <div class="col-lg-12 col-md-12 footer-inner-wrap">

          <div class="footer-inner">

            <div class="footer-logo"><a href="/"><img src="{{asset('frontend/images/footer-logo.png')}}" alt=""></a></div>

            <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the

              industry's standard dummy text ever since the 1500s, when an unknown printer. Lorem ipsum dolor sit

              amet, consectetur adipiscing elit.</p>

          </div>

          <div class="footer-inner">

            <h1>Quick Links</h1>

            <p><a href="/">Home</a></p>

            <p><a href="/about-us">About</a></p>

            <p><a href="/deals">Deals</a></p>

            <p><a href="/how-sumo-works">How Sumo Works</a></p>

            <p><a href="/contact-us">Contact Us</a></p>

            <p><a href="/faq">FAQ</a></p>

          </div>

          <div class="footer-inner">

            <h1>Legal</h1>

            <p><a href="/terms-and-conditions">Terms And Conditions</a></p>

            <p><a href="/sumo-service">Sumo Services</a></p>

            <p><a href="/contract">Agreement</a></p>



          </div>

          <div class="footer-inner">

            <h1>Connect With Us</h1>

            <p><a href="javascript:void(0);"><i class="fab fa-instagram footer-icons"></i> Instagram</a></p>

            <p><a href="javascript:void(0);"><i class="fab fa-facebook footer-icons"></i> Facebook</a></p>

            <p><a href="javascript:void(0);"><i class="fab fa-twitter footer-icons"></i> Twitter</a></p>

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

            <p>Copyright © 2023 | All Rights Reserved</p>

            <p>Powered by: <a href="https://sumo.market" target="_blank">Bunches LLC</a></p>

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

                <h1>Seller Sign In</h1>

              </div>

              <form action="" class="share-detail-form" id="broker_sign">

                <input type="hidden" name="_token" value="{{Session::token()}}">

                <input type="text" placeholder="Enter Your Email" name="email" id="broker_email" class="share-detail-text" required>

                <label for="" class="share-detail-lbl">

                  <input type="password" class="password-in" name="user_password" id="broker_password" placeholder="Password">

                  <div class="password-eye"><i class="fas eye-in fa-eye-slash" id="eye"></i></div>

                </label>

                <p><a href="javascript:void(0);" class="show-modal" data-toggle="modal" data-target="#forgot-popup-broker" data-dismiss="modal">Forgot Password?</a></p>

                <!-- <input type="button" value="Submit" class="share-detail-btn" data-toggle="modal" data-target="#sharedetails-submitted-popup" data-dismiss="modal"> -->



                <button type="submit" class="share-detail-btn" class="share-detail-btn">Submit</button>

                <ul>

                  <li><a href="#"><img src="frontend/images/social-icons/5.png" alt=""></a></li>

                  <li><a href="#"><img src="frontend/images/social-icons/6.png" alt=""></a></li>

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

                <h1>Register for Seller</h1>

                <!-- <p>Please submit and someone from our team will reach out with customized quote and <br> exciting

            discounts.</p> -->

              </div>

              <form action="" class="share-detail-form" id="signup-broker">

                <input type="hidden" name="_token" value="{{Session::token()}}">

                <input type="text" name="name" id="name-broker" placeholder="Enter Your Name" class="share-detail-text" required>

                <input type="text" name="email" id="email-broker" placeholder="Enter Your Email" class="share-detail-text" required>

                <label for="" class="share-detail-lbl">

                  <input type="password" name="password" id="s_password-broker" class="password-in" placeholder="Password">

                  <div class="password-eye"><i class="fas eye-in fa-eye-slash" id="eye"></i></div>

                </label>

                <label for="" class="share-detail-lbl-check">

                  <input type="checkbox" required>

                  <p>I agree to the <a href="/terms-and-conditions" target="_blank"><u>terms & condition</u></a>&<a href="/contract" target="_blank"><u>contract details</u></a>

                  </p>

                </label>

                <p class="w-100">NOTE: These are business terms and conditions please read before agreeing</p>

                <!-- <input type="button" value="Submit" class="share-detail-btn"> -->



                <button type="submit" class="share-detail-btn">Submit</button>

                <ul>

                  <li><a href="#"><img src="frontend/images/social-icons/5.png" alt=""></a></li>

                  <li><a href="#"><img src="frontend/images/social-icons/6.png" alt=""></a></li>

                </ul>

                <p>Already have an account? <a href="javascript:void(0);" data-toggle="modal" data-target="#sign-in-popup-broker" data-dismiss="modal">Submit</a></p>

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

                <input type="text" placeholder="Enter Your Registered Email/Phone" name="forgetemail" id="forgetemailbroker" class="share-detail-text" required>

                <!-- <input type="button" value="Submit" class="share-detail-btn" data-toggle="modal" data-target="#verification-popup" data-dismiss="modal"> -->



                <button type="submit" class="share-detail-btn">Submit</button>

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





                <button type="submit" class="share-detail-btn">Submit</button>

                <p><a href="javascript:void(0);" style="color: #055f83;"><u>RESEND</u></a></p>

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

                <h1>fVerification Code</h1>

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





                <button type="submit" class="share-detail-btn">Submit</button>

                <p><a href="javascript:void(0);" style="color: #055f83;"><u>RESEND</u></a></p>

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

                <input type="hidden" name="_token" value="{{Session::token()}}">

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



                <button type="submit" class="share-detail-btn" id="hidebroker" class="share-detail-btn">Submit</button>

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

                <input type="hidden" name="_token" value="{{Session::token()}}">

                <input type="text" placeholder="Enter Your Email/Phone" name="email" id="user_email" class="share-detail-text" required>

                <label for="" class="share-detail-lbl">

                  <input type="password" class="password-in" name="user_password" id="user_password" placeholder="Password">

                  <div class="password-eye"><i class="fas eye-in fa-eye-slash" id="eye"></i></div>

                </label>

                <p><a href="javascript:void(0);" class="show-modal" data-toggle="modal" data-target="#forgot-popup" data-dismiss="modal">Forgot Password?</a></p>

                <!-- <input type="button" value="Submit" class="share-detail-btn" data-toggle="modal" data-target="#sharedetails-submitted-popup" data-dismiss="modal"> -->



                <button type="submit" class="share-detail-btn" class="share-detail-btn">Submit</button>

                <ul>

                  <li><a href="#"><img src="frontend/images/social-icons/5.png" alt=""></a></li>

                  <li><a href="#"><img src="frontend/images/social-icons/6.png" alt=""></a></li>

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

              <form action="" class="share-detail-form" id="signup">

                <input type="hidden" name="_token" value="{{Session::token()}}">

                <input type="text" name="name" id="name" placeholder="Enter Your Name" class="share-detail-text" required>

                <input type="text" name="email" id="email" placeholder="Enter Your Email" class="share-detail-text" required>

                <label for="" class="share-detail-lbl">

                  <input type="password" name="password" id="s_password" class="password-in" placeholder="Password">

                  <div class="password-eye"><i class="fas eye-in fa-eye-slash" id="eye"></i></div>

                </label>

                <label for="" class="share-detail-lbl-check">

                  <input type="checkbox" required>

                  <p>I agree to the <a href="/terms-and-conditions" target="_blank"><u>terms & condition</u></a>&<a href="/contract" target="_blank"><u>contract details</u></a>

                  </p>

                </label>

                <p class="w-100">NOTE: These are business terms and conditions please read before agreeing</p>

                <!-- <input type="button" value="Submit" class="share-detail-btn"> -->



                <button type="submit" class="share-detail-btn">Sign Up</button>

                <ul>

                  <li><a href="#"><img src="frontend/images/social-icons/5.png" alt=""></a></li>

                  <li><a href="#"><img src="frontend/images/social-icons/6.png" alt=""></a></li>

                </ul>

                <p>Already have an account? <a href="javascript:void(0);" data-toggle="modal" data-target="#sign-in-popup" data-dismiss="modal">Join Sumo</a></p>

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

                <input type="text" placeholder="Enter Your Registered Email/Phone" name="forgetemail" id="forgetemail" class="share-detail-text" required>

                <!-- <input type="button" value="Submit" class="share-detail-btn" data-toggle="modal" data-target="#verification-popup" data-dismiss="modal"> -->



                <button type="submit" class="share-detail-btn">Submit</button>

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

                <p><a href="javascript:void(0);" style="color: #055f83;"><u>RESEND</u></a></p>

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

                <h1>fVerification Code</h1>

                <p>Enter the verification code sent to your <br> registered email/phone.</p>

              </div>

              <form action="" class="share-detail-form" id="forget-verification-code">

                <div class="ver-code">

                  <input type="number" name="otp1" id="fotp1" class="sumo-verification-txt inputs" maxlength="1" onkeypress="if(this.value.length==1) return false;">

                  <input type="number" name="otp2" id="fotp2" class="sumo-verification-txt inputs" maxlength="1" onkeypress="if(this.value.length==1) return false;">

                  <input type="number" name="otp3" id="fotp3" class="sumo-verification-txt inputs" maxlength="1" onkeypress="if(this.value.length==1) return false;">

                  <input type="number" name="otp4" id="fotp4" class="sumo-verification-txt inputs" maxlength="1" onkeypress="if(this.value.length==1) return false;">

                </div>

                <!-- <input type="button" value="Submit" class="share-detail-btn" data-toggle="modal" data-target="#reset-password-popup" data-dismiss="modal"> -->





                <button type="submit" class="share-detail-btn">Submit</button>

                <p><a href="javascript:void(0);" style="color: #055f83;"><u>RESEND</u></a></p>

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

                <input type="hidden" name="_token" value="{{Session::token()}}">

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



                <button type="submit" class="share-detail-btn" id="hide" class="share-detail-btn">Submit</button>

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

  <div class="modal fade" id="card-charged-popup" data-backdrop="static" tabindex="-1" role="dialog"

    aria-labelledby="myModalLabel">

    <div class="share-detail-pop">

      <div class="modal-dialog" role="document">

        <div class="modal-content">

          <button type="button" class="close bg-transparent text-dark" data-dismiss="modal" aria-label="Close"><span

              aria-hidden="true">×</span></button>

          <div class="modal-body">

            <div class="share-detail-wrap">

              <div class="share-detail-heading">

                <!-- <img src="images/check.png" alt=""> -->

                <h1>When will my card be charged?</h1>

                <p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec quam felis, ultricies nec Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Donec quam felis, ultricies nec</p>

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

<!-- JS -->

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>

<script src="{{asset('frontend/js/common.js')}}" type="text/javascript"></script>

<script>



</script>























<!-- =========================================================================================== -->

<!-- =====================================BROKER AJAX=========================================== -->

<!-- =========================================================================================== -->





<!------- Sign start------->

<script>
  $('#broker_sign').on('submit', function(e) {

    e.preventDefault();

    let user_email = $("#broker_email").val();

    let password = $("#broker_password").val();

    let _token = $("input[name=_token]").val();

    $.ajax({

      url: base_url + "broker_login",

      type: "POST",

      data: {

        email: user_email,

        password: password,

        _token: _token

      },

      success: function(response) {

        if (response == 1) {

          window.location = '/';

        } else {

          document.getElementById("msgb").innerHTML = "Email And Mobile are Wrong?";

        }

      }

    });



  });
</script>



<script type="text/javascript">
  $.ajaxSetup({

    headers: {

      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

    }

  });

  $('#verification-code-broker').on('submit', function(e) {

    e.preventDefault();

    let otp1 = $("#otpb1").val();

    let otp2 = $("#otpb2").val();

    let otp3 = $("#otpb3").val();

    let otp4 = $("#otpb4").val();

    let _token = $("input[name=_token]").val();

    $.ajax({

      headers: {

        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

      },

      url: base_url + "broker_otp_verify",

      type: "POST",

      data: {

        otp1: otp1,

        otp2: otp2,

        otp3: otp3,

        otp4: otp4,



      },

      success: function(response) {



        if (response == 1) {

          $("#sign-in-popup-broker").modal('show');

          $("#verification-popup-broker").modal('hide');

        } else {

          document.getElementById("vmsgb").innerHTML = "Otp Not Matched ?";

        }



      }

    });



  });
</script>





<!------ Sign end------->



<!-- ---- forget password------->

<script>
  $('#Forgot_Password_broker').on('submit', function(e) {

    e.preventDefault();

    let email = $("#forgetemailbroker").val();

    let _token = $("input[name=_token]").val();

    $.ajax({

      url: base_url + "broker_forget_password",

      type: "POST",

      data: {

        email: email,

        _token: _token

      },

      success: function(response) {

        console.log(response)

        if (response == 1) {

          $("#forgot-popup-broker").modal('hide');

          $("#forget-verification-popup-broker").modal('show');

        } else {

          document.getElementById("vmsgb").innerHTML = "Email And Mobile Number Not  exist?";

        }

      }

    });



  });
</script>



<!------- forget password------->





<!-- forgetotpverify -->



<script type="text/javascript">
  $.ajaxSetup({

    headers: {

      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

    }

  });

  $('#forget-verification-code-broker').on('submit', function(e) {

    e.preventDefault();

    let otp1 = $("#fotpb1").val();

    let otp2 = $("#fotpb2").val();

    let otp3 = $("#fotpb3").val();

    let otp4 = $("#fotpb4").val();

    let _token = $("input[name=_token]").val();

    $.ajax({

      headers: {

        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

      },

      url: base_url + "broker_otp_verify",

      type: "POST",

      data: {

        otp1: otp1,

        otp2: otp2,

        otp3: otp3,

        otp4: otp4,



      },

      success: function(response) {

        if (response == 1) {

          $("#reset-password-popup-broker").modal('show');

          $("#forget-verification-popup-broker").modal('hide');

        } else {

          document.getElementById("fmsgb").innerHTML = "Otp Not Matched ?";

        }



      }

    });



  });
</script>



<!-- forgetotpverify -->





<!-- resetpassword -->



<script>
  $('#reset-password-broker').on('submit', function(e) {

    e.preventDefault();

    let resetpassword = $("#resetpasswordbroker").val();

    let conformpassword = $("#conformpasswordbroker").val();

    let _token = $("input[name=_token]").val();

    $.ajax({

      url: base_url + "broker_create_password",

      type: "POST",

      data: {

        resetpassword: resetpassword,

        conformpassword: conformpassword,

        _token: _token

      },

      success: function(response) {

        console.log(response)

        if (response >= 0) {

          $("#sign-in-popup-broker").modal('show');

          $("#reset-password-popup-broker").modal('hide');

        } else {

          document.getElementById("msgb").innerHTML = "Email And Mobile Number Not  exist?";

        }

      }

    });



  });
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

  $('#verification-code').on('submit', function(e) {

    e.preventDefault();

    let otp1 = $("#otp1").val();

    let otp2 = $("#otp2").val();

    let otp3 = $("#otp3").val();

    let otp4 = $("#otp4").val();

    let _token = $("input[name=_token]").val();

    $.ajax({

      headers: {

        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

      },

      url: '{{route("otp_verify")}}',

      type: "POST",

      data: {

        otp1: otp1,

        otp2: otp2,

        otp3: otp3,

        otp4: otp4,



      },

      success: function(response) {

        if (response == 1) {

          $("#sign-in-popup").modal('show');

          $("#verification-popup").modal('hide');

        } else {

          document.getElementById("vmsg").innerHTML = "Otp Not Matched ?";

        }



      }

    });



  });
</script>

<!------- Sign start------->

<script>
  $('#user_sign').on('submit', function(e) {

    e.preventDefault();

    let user_email = $("#user_email").val();

    let password = $("#user_password").val();

    let _token = $("input[name=_token]").val();

    $.ajax({

      url: base_url + "user_login",

      type: "POST",

      data: {

        email: user_email,

        password: password,

        _token: _token

      },

      success: function(response) {

        if (response == 1) {

          // window.location = '/';

          location.reload();

        } else {

          document.getElementById("msg").innerHTML = "Email And Mobile are Wrong?";

        }

      }

    });



  });
</script>



<!------- Sign end------->



<!------- forget password------->

<script>
  $('#Forgot_Password').on('submit', function(e) {

    e.preventDefault();

    let email = $("#forgetemail").val();

    let _token = $("input[name=_token]").val();

    $.ajax({

      url: base_url + "user_forget_password",

      type: "POST",

      data: {

        email: email,

        _token: _token

      },

      success: function(response) {

        console.log(response)

        if (response == 1) {

          $("#forgot-popup").modal('hide');

          $("#forget-verification-popup").modal('show');

        } else {

          document.getElementById("vmsg").innerHTML = "Email And Mobile Number Not  exist?";

        }

      }

    });



  });
</script>



<!------- forget password------->





<!-- forgetotpverify -->



<script type="text/javascript">
  $.ajaxSetup({

    headers: {

      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

    }

  });

  $('#forget-verification-code').on('submit', function(e) {

    e.preventDefault();

    let otp1 = $("#fotp1").val();

    let otp2 = $("#fotp2").val();

    let otp3 = $("#fotp3").val();

    let otp4 = $("#fotp4").val();

    let _token = $("input[name=_token]").val();

    $.ajax({

      headers: {

        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

      },

      url: base_url + "otp_verify",

      type: "POST",

      data: {

        otp1: otp1,

        otp2: otp2,

        otp3: otp3,

        otp4: otp4,



      },

      success: function(response) {

        if (response == 1) {

          $("#reset-password-popup").modal('show');

          $("#forget-verification-popup").modal('hide');

        } else {

          document.getElementById("fmsg").innerHTML = "Otp Not Matched ?";

        }



      }

    });



  });
</script>



<!-- forgetotpverify -->





<!-- resetpassword -->



<script>
  $('#reset-password').on('submit', function(e) {

    e.preventDefault();

    let resetpassword = $("#resetpassword").val();

    let conformpassword = $("#conformpassword").val();

    let _token = $("input[name=_token]").val();

    $.ajax({

      url: "/user_create_password",

      type: "POST",

      data: {

        resetpassword: resetpassword,

        conformpassword: conformpassword,

        _token: _token

      },

      success: function(response) {

        console.log(response)

        if (response >= 0) {

          $("#sign-in-popup").modal('show');

          $("#reset-password-popup").modal('hide');

        } else {

          document.getElementById("msg").innerHTML = "Email And Mobile Number Not  exist?";

        }

      }

    });



  });
</script>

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

<!-- <script src="{{asset('frontend/js/jquery.js')}}" type="text/javascript"></script> -->

<script src="{{asset('frontend/js/bootstrap.min.js')}}" type="text/javascript"></script>

<script src="{{asset('frontend/js/custom.js')}}" type="text/javascript"></script>

<script src="{{asset('frontend/js/owl-slider.js')}}" type="text/javascript"></script>

<script src="{{asset('frontend/js/animation.js')}}" type="text/javascript"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<script src="{{asset('frontend/js/search-product-list.js')}}" type="text/javascript"></script>

<script src="{{asset('dist/toast/toastr.js')}}" type="text/javascript"></script>



<script>
  $('#signup').submit(() => {



  })
</script>

