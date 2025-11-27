<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, user-scalable=no">
  <title>Resources | SUMO</title>
   <link rel="icon" type="image/png" href="{{asset('frontend/images/favi-icon.png')}}">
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
  @include('frontend.include.header')


  <!-- Page-Banner -->
  <div class="page-bg">
    <div class="page-banner bg-transparent pb-0">
      <h1 class="text-white">Resources</h1>
    </div>
    <img src="{{asset('frontend/images/page-bg/resources-bg.jpg')}}" alt="">
  </div>
  <!-- Page-Banner -->
  <!-- Header-Section -->
  <!-- Main-Section -->
  <main>
    <!-- Page-Section -->
    <div class="resources-pg-wrap">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="terms-in resources-detail h-100 mb-3 float-right">
              <div class="resources-detail-image">
                @php
                $newstring = substr($resources->image, -3);
                @endphp
                @if($newstring=="mp4")
                <!-- <video width="800" height="200" loop muted autoplay>
        <source src="{{asset('admin/faq-image-video/'.$resources->image)}}" type="video/mp4">
        <source src="{{asset('admin/faq-image-video/'.$resources->image)}}" type="video/ogg">
        Your browser does not support the video tag.
      </video> -->
                <div class="vid-sec video-section resources-video-section">
                  <div class="position-relative">
                    <video width="800" height="200" controls loop>
                      <source type="video/mp4" src="{{asset('admin/faq-image-video/'.$resources->image)}}">
                      <source type="video/ogg" src="{{asset('admin/faq-image-video/'.$resources->image)}}">

                    </video>
                    <span class="play-btn" style="visibility: visible;"><img src="{{asset('frontend/images/faq/play-btn.png')}}" alt=""></span>
                  </div>
                </div>
                @else
                <img src="{{asset('admin/faq-image-video/'.$resources->image)}}" class="img-fluid" alt="">
                @endif
              </div>
              <h3>{{$resources->title}}</h3>
              <p>{!! $resources->sub_title !!}</p>
            </div>
          </div>
          <div class="col-lg-12 col-md-12">
            <div class="terms-in">
              <h1>Related Resources</h1>
            </div>
          </div>
          @forelse ($related_resources as $resource)
          <div class="col-lg-4 col-md-4">
            <div class="resources-inner">
              <div class="resources-inner-image">
                @php
                $newstring = substr($resource->image, -3);
                @endphp
                @if($newstring=="mp4")
                <!-- <video width="600" height="300" loop muted autoplay>
                  <source src="{{asset('admin/faq-image-video/'.$resource->image)}}" type="video/mp4">
                  <source src="{{asset('admin/faq-image-video/'.$resource->image)}}" type="video/ogg">
                  Your browser does not support the video tag.
                </video> -->
                <div class="vid-sec video-section resources-video-section">
                  <div class="position-relative">

                    <video width="800" height="200" controls loop>
                      <source type="video/mp4" src="{{asset('admin/faq-image-video/'.$resource->image)}}">
                      <source type="video/ogg" src="{{asset('admin/faq-image-video/'.$resource->image)}}">

                    </video>
                    <span class="play-btn" style="visibility: visible;"><img src="{{asset('frontend/images/faq/play-btn.png')}}" alt=""></span>
                  </div>
                </div>

                @else
                <img src="{{asset('admin/faq-image-video/'.$resource->image)}}" class="img-fluid" alt="">
                @endif
                <!--
                  <img src="{{asset('admin/faq-image-video/'.$resource->image)}}" alt=""> -->
              </div>
              <div class="resources-inner-text">
                <h1>{{$resource->title}}</h1>
                <p>{!!substr($resource->sub_title,0,226) !!}...</p>
                <a href="{{route('resources-detail',['id'=>$resource->id])}}">View ></a>
              </div>
            </div>
          </div>
          @empty
          data not found....!
          @endforelse

        </div>
      </div>
    </div>
    <!-- Page-Section -->
  </main>
  <!-- Main-Section -->
  <!-- Footer-Section -->
  @include('frontend.include.footer')
  <!-- Footer-Section -->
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
</body>

</html>
