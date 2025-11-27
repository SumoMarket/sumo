<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">



<head>

  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, user-scalable=no">

  <title>Resources | SUMO</title>

  @include('frontend.include.head')

</head>



<body>

  <!-- Header-Section -->

  @include('frontend/include.header')

  <!-- Header-Section -->

  <!-- Page-Banner -->

  <div class="page-bg">

    <div class="page-banner bg-transparent pb-0">

      <h1 style="color:#DFFECD !important">Resources</h1>

    </div>

    <img src="{{asset('frontend/images/page-bg/resources-bg.jpg')}}" alt="">

  </div>

  <!-- Page-Banner -->

  <!-- Main-Section -->

  <main>

    <!-- Page-Section -->

    <div class="resources-pg-wrap">

      <div class="container">

        <div class="row">

          @forelse ($resources as $resource)

          <div class="col-lg-4 col-md-4">

            <div class="resources-inner">

              <div class="resources-inner-image">

                <a href="{{route('resources-detail',['id'=>$resource->id])}}">

                  @php

                  $newstring = substr($resource->image, -3);

                  @endphp

                  @if($newstring=="mp4")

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

                  <img src="{{asset('admin/faq-image-video/'.$resource->image)}}" alt="">

                  @endif

                  <!-- <img src="frontend/images/resources/1.jpg" alt=""> -->

                </a>

              </div>

              <div class="resources-inner-text">

                <h1>{{$resource->title}}</h1>

                <p>{!! substr($resource->sub_title,0,226) !!}...</p>

                <a href="{{route('resources-detail',['id'=>$resource->id])}}">View ></a>

              </div>

            </div>

          </div>

          @empty

          @endforelse

          <div class="col-lg-12">

            <div class="bestseller-btn"><a href="/allresources">Show More <i class="far fa-chevron-down"></i></a></div>

          </div>

        </div>

      </div>

    </div>

    <!-- Page-Section -->

  </main>

  <!-- Main-Section -->

  <!-- Footer-Section -->

  @include('frontend/include.footer')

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
