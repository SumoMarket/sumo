<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
  <head>
    <meta http-equiv="Content-Type"content="text/html; charset=utf-8"/>
    <meta name="viewport"content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, user-scalable=no">
    <title>Sumo Services | SUMO</title>
    <!-- <link rel="icon" type="image/png" href="images/favi-icon.png">
    <link href="frontend/css/bootstrap.min.css"rel="stylesheet"type="text/css"/>
    <link href="frontend/css/bootstrap-theme.min.css"rel="stylesheet"type="text/css"/>
    <link rel="stylesheet"href="https://pro.fontawesome.com/releases/v5.15.4/css/all.css">
    <link href="frontend/css/animation.css"rel="stylesheet"type="text/css">
    <link href="frontend/css/custom.css"rel="stylesheet"type="text/css"/>
    <link href="frontend/css/style.css"rel="stylesheet"type="text/css"/>
    <link href="frontend/fonts/stylesheet.css"rel="stylesheet"type="text/css"/>
    <link href="frontend/css/responsive.css"rel="stylesheet"type="text/css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css"> -->
    <!-- CSS -->
    @include('frontend.include.head')
  </head>
  <body>
    <!-- Header-Section -->
    @include('frontend/include.header')
    <!-- Header-Section -->
    <!-- Main-Section -->
    <main>
      <!-- Page-Section -->
      <div class="terms-page">
        <div class="container">
          <div class="row">
            <div class="col-lg-12">
              <div class="heading-in">
                <h5>Sumo Services</h5>
              </div>
            </div>
            <div class="col-lg-12">
              <div class="terms-in">
                <h2>Sumo Services</h2>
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
   
    <!-- Share-Details-Popup -->
    <!-- Share-Details-Submitted-Popup -->
    
    <!-- Share-Details-Submitted-Popup -->
    <!-- Bottom-To-Top-Section -->
    <a id="scrollToTop" class="scroll-hide" href=""><i class="fal fa-angle-up"></i> </a>
    <!-- Bottom-To-Top-Script-Section -->
    <!-- JS -->
    
  </body>
</html>