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
              <h2>Terms and Conditions Details</h2>
              {!!$data->description!!}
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