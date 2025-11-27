<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">



<head>

  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, user-scalable=no">

  <title>About Us | SUMO</title>

  @include('frontend.include.head')



</head>



<body>

  <!-- Header-Section -->

  @include('frontend.include.header')

  <!-- Header-Section -->

  <!-- Page-Banner -->

  <div class="page-bg">

    <div class="page-banner bg-transparent pb-0">

      <h1 class="text-white">About Us</h1>

    </div>

    <img src="{{asset('frontend/images/page-bg/about-bg.jpg')}}" alt="">

  </div>

  <!-- Page-Banner -->

  <!-- Main-Section -->

  <main>

    <!-- Market-Place-Section -->

    <div class="market-place-heading">

      <div class="container">

        <div class="row">

          <div class="col-lg-6 col-md-12">

            <div class="about-img about-page-img">

              @if ($about_us[0]->image)

              <img src="{{asset('frontend/images/about-us/'.$about_us[0]->image)}}" alt="">

              @else

              <img src="frontend/images/about-us/2.png" alt="">

              @endif

            </div>

          </div>

          <div class="col-lg-6 col-md-12">

            <div class="about-text">

              <h1>{{$about_us[0]->title ?? ''}}</h1>

      
              <p> {!!'<pre>'.$about_us[0]->description.'</pre>' ?? ''!!} </p>

            </div>

          </div>

          <div class="col-lg-12">

            <div class="heading-in about-pg-heading">

              <h2>{{$about_us[1]->title ?? ''}}</h2>

              <p>{{$about_us[1]->description ?? ''}}t</p>

            </div>

          </div>

        </div>

      </div>

    </div>

    <div class="market-place-wrap">

      <div class="container">

        <div class="row">

          <div class="col-lg-6">

            <div class="market-place-inner">

              <h1>{{$buyer[0]->title}}</h1>

              <p>{{$buyer[0]->description}}</p>

              <h2>{{$buyer[0]->heading}}</h2>

              <p><b>{{$buyer[0]->subheading_1}}</b></p>

              <p>{{$buyer[0]->detail_1}}</p>

              <p><b>{{$buyer[0]->subheading_2}}</b></p>

              <p>{{$buyer[0]->detail_2}}</p>

              <p><b>{{$buyer[0]->subheading_3}}</b></p>

              <p>{{$buyer[0]->detail_3}}</p>

            </div>

          </div>

          <div class="col-lg-6">

            <div class="market-place-inner">

              <h1>{{$broker[0]->title}}</h1>

              <p>{{$broker[0]->description}}</p>

              <h2>{{$broker[0]->heading}}</h2>

              <p><b>{{$broker[0]->subheading_1}}</b></p>

              <p>{{$broker[0]->detail_1}}</p>

              <p><b>{{$broker[0]->subheading_2}}</b></p>

              <p>{{$broker[0]->detail_2}}</p>

              <p><b>{{$broker[0]->subheading_3}}</b></p>

              <p>{{$broker[0]->detail_3}}</p>

            </div>

          </div>

        </div>

      </div>

    </div>

    <div class="about-mission-wrap">

      <div class="container">

        <div class="row">

          @forelse ($mission as $data)

          @if($data->image_position == 0)

          @if ($data->status == 1)

          <div class="col-lg-3 col-md-3">

            <div class="about-img about-page-img about-mission">

              <img src="{{asset('frontend/images/about-us/'.$data->image)}}" alt="">

            </div>

          </div>

          <div class="col-lg-9 col-md-9">

            <div class="about-text">

              <h1>{{$data->title??''}}</h1>

              <p>{{$data->description??''}}</p>

            </div>

          </div>

          @endif

          @else

          @if ($data->status == 1)

          <div class="col-lg-9 col-md-9">

            <div class="about-text">

              <h1>{{$data->title??''}}</h1>

              <p>{{$data->description??''}}</p>

            </div>

          </div>

          <div class="col-lg-3 col-md-3">

            <div class="about-img about-page-img ml-auto about-mission">

              <img src="{{asset('frontend/images/about-us/'.$data->image)}}" alt="">

            </div>

          </div>

          @endif

          @endif

          @empty

          @endforelse

          <div class="col-lg-12">

            @if(empty(auth_user()))

            <div class="bestseller-btn"><a href="javascript:void(0);" data-toggle="modal" data-target="#sign-up-popup" data-dismiss="modal" style="color: #055F82;">Join Us</a></div>

            @endif

          </div>

        </div>

      </div>

    </div>

    <!-- Market-Place-Section -->

  </main>

  <!-- Main-Section -->

  <!-- Footer-Section -->

  @include('frontend/include.footer')



</body>







</html>