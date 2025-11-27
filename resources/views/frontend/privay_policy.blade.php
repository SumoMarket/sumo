<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">



<head>

  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, user-scalable=no">

  <title>Terms & Conditions | SUMO</title>

  <!-- <link rel="icon" type="image/png" href="images/favi-icon.png">

  <link href="frontend/css/bootstrap.min.css" rel="stylesheet" type="text/css" />

  <link href="frontend/css/bootstrap-theme.min.css" rel="stylesheet" type="text/css" />

  <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.15.4/css/all.css">

  <link href="frontend/css/animation.css" rel="stylesheet" type="text/css">

  <link href="frontend/css/custom.css" rel="stylesheet" type="text/css" />

  <link href="frontend/css/style.css" rel="stylesheet" type="text/css" />

  <link href="fonts/stylesheet.css" rel="stylesheet" type="text/css" />

  <link href="frontend/css/responsive.css" rel="stylesheet" type="text/css" />

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css"> -->



  <!-- CSS -->

  @include('frontend.include.head')

</head>



<body>

  <!-- Header-Section -->

  @include('frontend.include.header')

  <!-- Header-Section -->

  <!-- Main-Section -->

  <main>

    <!-- Page-Section -->

    <div class="terms-page">

      <div class="container">

        <div class="row">

          <div class="col-lg-12">

            <div class="heading-in">

              <h5>Terms and Conditions</h5>

            </div>

          </div>

          <div class="col-lg-12">

            <div class="terms-in">

              <h2> Public Privacy Policy Details</h2>

             <b>Google Public Privacy Policy Overview:</b> 



Introduction:

Google is committed to protecting the privacy and security of its users. The privacy policy outlines how Google collects, uses, and protects personal information when users interact with Google's services and products. It covers various aspects such as data collection, storage, usage, sharing, and user controls.



Data Collection:

Google collects information from users when they use its services. This includes information provided directly by users, such as name, email address, or phone number, as well as information collected automatically, such as device information, IP address, and cookies. Google may also collect location data and usage statistics to improve its services.



Data Usage:

Google uses the collected data to provide, maintain, and improve its services. This includes personalizing content, delivering targeted advertisements, and enhancing user experience. Google may analyze the data to develop new features or technologies, troubleshoot issues, and protect against fraudulent or abusive activities.



Data Sharing:

Google may share user information with third parties in limited circumstances. This may include trusted partners, service providers, or affiliates who assist in delivering Google's services or for legal or security purposes. Google does not sell personal information to advertisers or other third parties.



Data Security:

Google takes appropriate measures to protect user data from unauthorized access, alteration, or disclosure. This includes implementing encryption, access controls, and regular security assessments. However, no method of transmission or storage is completely secure, and Google cannot guarantee absolute data security.



User Controls:

Google provides users with various controls and settings to manage their privacy preferences. This may include options to review and delete data, adjust ad personalization settings, and control what information is shared with third-party apps or services. Users can also opt out of certain data collection and targeted advertising.



Legal Compliance:

Google complies with applicable laws and regulations concerning privacy and data protection. It may disclose user information in response to valid legal requests, such as court orders or subpoenas, or to protect its rights, property, or safety.



Updates to the Privacy Policy:

Google's privacy policy may be updated from time to time. When significant changes are made, users may be notified, and their consent may be sought if required by applicable laws.



Please note that the above information is a general overview and may not cover all the specific details and clauses present in Google's actual public privacy policy. It's always advisable to refer to the official Google website or consult their privacy policy for the most accurate and up-to-date information.

            </div>

          </div>

        </div>

      </div>

    </div>

    <!-- Page-Section -->

  </main>

  <!-- Main-Section -->

  <!-- Footer-Section -->

  @include('frontend.include.footer')

  <!-- Footer-Section -->

  <!-- Share-Details-Popup -->

  <div class="modal-box">

    <div class="modal fade" id="sharedetails-popup" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">

      <div class="share-detail-pop">

        <div class="modal-dialog" role="document">

          <div class="modal-content">

            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>

            <div class="modal-body">

              <div class="share-detail-wrap">

                <div class="share-detail-heading">

                  <span>Free Pick Up and Drop</span>

                  <h1>Share Details</h1>

                  <p>Please submit and someone from our team will reach out with customized quote and <br> exciting discounts.</p>

                </div>

                <form action="" class="share-detail-form">

                  <input type="text" placeholder="Name*" class="share-detail-text" required>

                  <input type="text" placeholder="Email*" class="share-detail-text" required>

                  <input type="text" placeholder="Phone*" class="share-detail-text" required>

                  <input type="text" placeholder="Venue" class="share-detail-text">

                  <label for="" class="share-detail-lbl">

                    <input type="text" placeholder="Location">

                    <img src="images/location.png" alt="">

                  </label>

                  <label class="share-detail-lbl" for="datepicker">

                    <input type="date" id="datepicker" placeholder="Date of Event" required="" onfocus="this.showPicker()">

                  </label>

                  <label class="share-detail-lbl" for="timepicker">

                    <input type="time" id="timepicker" placeholder="Time of Event" required="" onfocus="this.showPicker()">

                  </label>

                  <input type="button" value="Please Submit" class="share-detail-btn" data-toggle="modal" data-target="#sharedetails-submitted-popup">

                </form>

              </div>

            </div>

          </div>

        </div>

      </div>

    </div>

  </div>

  <!-- Share-Details-Popup -->

  <!-- Share-Details-Submitted-Popup -->



  <!-- Share-Details-Submitted-Popup -->

  <!-- Bottom-To-Top-Section -->

  <!-- Bottom-To-Top-Script-Section -->

  <!-- JS -->





</body>



</html>