<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, user-scalable=no">
  <title>Contact | SUMO</title>
  @include('frontend.include.head')
  @include('frontend.include.tost')
</head>

<body>
  <div class="loading" style="display:none;"></div>
  <!-- Header-Section -->
  @include('frontend.include.header')

  <!-- Header-Section -->

  <!-- Page-Banner -->

  <div class="page-bg">

    <div class="page-banner bg-transparent pb-0">

      <h1 style="color:#88E755;">Contact</h1>

    </div>

    <img src="frontend/images/page-bg/contact-bg.jpg" alt="">

  </div>

  <!-- Page-Banner -->

  <!-- Main-Section -->

  <main>

    <!-- Page-Section -->

    <div class="contact-pg-wrap">

      <div class="container">

        <div class="row justify-content-center">

          <div class="col-lg-6 col-md-6">

            <div class="contact-pg-inner">

              <h1>Contact Us</h1>

              <p>For queries or assistance, please reach out to us. We're here to help!,</p>

              <div class="contact-pg-info">

                <div class="contact-pg-info-icon">

                  <img src="frontend/images/loc.png" alt="">

                </div>

                <h2>Address <a href="javascript:void(0);">Bunches
                    Sharjah Media City
                    PO Box 515000
                    Sharjah
                    UAE
                  </a></h2>

              </div>

             <!--  <div class="contact-pg-info">

                <div class="contact-pg-info-icon">

                  <img src="frontend/images/call.png" alt="">

                </div>

               <h2>Phone

                   <a href="tel:+971505190274">+971 50 519 0274</a>

                   <a href="tel:0123456789">+1 (XXX) XXX-XXXX</a>

                </h2> 

              </div>-->

              <div class="contact-pg-info">

                <div class="contact-pg-info-icon">

                  <img src="frontend/images/email.png" alt="">

                </div>

                <h2>Email

                  <a href="mailto:support@sumo.market">support@sumo.market </a>

                </h2>

              </div>

            </div>

          </div>

          <div class="col-lg-6 col-md-6">

            <div class="contact-pg-inner">

              <form id="contact_form">

                <h4>Talk To Us</h4>

                <label for="" class="contact-pg-inner-lbl">

                  <input type="text" placeholder="Your Name" name="name" id="name" class="contact-pg-inner-txt">

                </label>

                <label for="" class="contact-pg-inner-lbl">

                  <input type="text" placeholder="Your Email" name="email" id="email" class="contact-pg-inner-txt">

                </label>

                <label for="" class="contact-pg-inner-lbl">

                  <input type="text" placeholder="Phone" name="phone" id="phone" class="contact-pg-inner-txt" style="border: 1px solid #88E755 !important; color: #fff !important;">

                </label>

                <select name="subject" id="subject" class="cart-pg-box-select">

                  <option value="" selected disabled>Subject*</option>

                  <option value="Feedback">Feedback</option>

                  <option value="Complaint">Complaint</option>

                  <option value="Other">Other</option>

                </select>

                <label for="" class="contact-pg-inner-lbl w-100">

                  <textarea class="contact-pg-inner-txtarea" name="message" id="message" placeholder="Message"></textarea>

                </label>

                <label for="" class="contact-pg-inner-lbl w-100">

                  <input type="text" placeholder="Captcha Code" name="captcha" class="contact-pg-inner-txt contact-pg-captcha">

                  <div class="contact-pg-captcha-code captcha"><span>{!! captcha_img('math') !!}</span></div>

                  <!-- <div class="contact-pg-captcha-code"><img src="frontend/images/captha.jpg" alt=""></div> -->

                  <button type="button" class="contact-pg-captcha-btn btn-refresh">

                    <i class="far fa-sync-alt"></i>

                  </button>

                </label>

                <input type="submit" value="submit" class="contact-pg-inner-btn" id="submit-data">

              </form>

            </div>

          </div>

        </div>

      </div>

      <iframe src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d1803.8893533060502!2d55.67930183888912!3d25.27802861979397!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1sBunches%20Sharjah%20Media%20City%20PO%20Box%20515000%20Sharjah%20UAE!5e0!3m2!1sen!2sin!4v1741089785069!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

    </div>

    <!-- Page-Section -->

  </main>

  <!-- Main-Section -->

  <!-- Footer-Section -->

  @include('frontend.include.footer')





  <script type="text/javascript">
    $(".btn-refresh").click(function() {

      $.ajax({

        type: 'GET',

        url: '/refresh_captcha',

        success: function(data) {

          $(".captcha span").html(data.captcha);

        }

      });

    });
  </script>



  <script>
    $('#submit-data').on('click', function() {
        $('.loading').show();
    });
    $('#contact_form').submit(function(e) {

      e.preventDefault();

      let formData = new FormData(this);

      // console.log(formData));

      $.ajax({

        // cache: false,

        url: '{{route("contact_query")}}',

        type: 'POST',

        dataType: 'json',

        data: formData, //form.serialize()

        processData: false,

        contentType: false,

        success: function(res) {

          console.log('res', res);

          if (res.status == 200)

          {

            // setTimeout(window.location.reload(),9000)

            $('#suc-popup-message').modal('show');
            $('.loading').hide();




          } else {

            $.each(res.errors, function(field_name, error) {

              toastr.error(error);
              $('.loading').hide();
            });

            $.ajax({

              type: 'GET',

              url: '/refresh_captcha',

              success: function(data) {

                $(".captcha span").html(data.captcha);

              }

            });

          }

        },

        error: function(result) {

          alert(result);
          $('.loading').hide();

        }

      });

    });
  </script>



  <div class="modal-box">

    <div class="modal fade" id="suc-popup-message" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">

      <div class="share-detail-pop">

        <div class="modal-dialog" role="document">

          <div class="modal-content">

            <!-- <button type="button" class="close bg-transparent text-dark" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button> -->

            <div class="modal-body">

              <div class="share-detail-wrap">

                <div class="share-detail-heading">

                  <!-- <img src="images/check.png" alt=""> -->

                  <h1>Query Submitted</h1>

                  <p>Thankyou for contacting us</p>

                </div>

                <!-- <form action="" class="share-detail-form"> -->

                <input type="button" value="OK" class="share-detail-btn" onclick="return location.reload()">

                <!-- </form> -->

              </div>

            </div>

          </div>

        </div>

      </div>

    </div>

  </div>
  <style>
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
</style>




</body>

</html>
