@php
$toCurrency= Session()->all();
@endphp


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, user-scalable=no">

    <title>Home | SUMO</title>

    @include('frontend.include.head')

    <!-- CSS -->
    <style>
        .beta-banner {
            background-color: red;
            color: white;
            text-align: center;
            font-size: 14px;
            padding: 5px 0;
            width: 100%;
            position: absolute;
            top: 0;
            left: 0;
            z-index: 10;
        }

        #toast-container {
            top: 65px;
        }

    </style>

</head>

<body>

    <!-- Header-Section -->

    @include('frontend.include.header')

    @include('frontend.include.tost')

    {{-- @include('frontend.include.loding') --}}


    <div class="loading" style="display:none;"></div>
    <div class="banner-wrap">

        <div id="myCarousel" class="carousel slide" data-ride="carousel">
            @if (request()->path() == 'home-page')
            <div class="beta-banner">
                This site is in Beta Release and available for testing - Note that purchases will be valid
            </div>
            @endif

            <!-- Indicators -->

            <ol class="carousel-indicators">

                @foreach($bannerdata as $key=>$val)

                <li data-target="#myCarousel" data-slide-to="{{$key}}" class="{{$key==0?'active':''}}"></li>

                @endforeach

            </ol>

            <!-- Indicators -->

            <!-- Carousel -->

            <div class="carousel-inner">

                @foreach($bannerdata as $key=>$val)

                <div class="carousel-item {{$key==0?'active':''}}">

                    <div class="carousel-content wow fadeInUp" data-wow-duration="1000ms" data-wow-delay="500ms">

                        <!-- <h2>Introducing Sumo</h2> -->

                        <p>{!!'
                            <pre>'.$val->description.'</pre>'!!}</p>

                    </div>
                    @php

                    $newstring = substr($val->image, -3);

                    @endphp

                    @if($newstring=="mp4")

                    <video {{-- id="home-page-video" --}} width="1920" height="1080" loop muted autoplay controls="true" playsinline style="position: relative; z-index: 1;">

                        <source src="{{asset('admin/banner-image/'.$val->image)}}" type="video/mp4">

                        <source src="{{asset('admin/banner-image/'.$val->image)}}" type="video/ogg">

                        <source src="{{asset('admin/banner-image/'.$val->image)}}" type="video/webm">

                        Your browser does not support the video tag.

                    </video>

                    @else

                    <img src="{{asset('admin/banner-image/'.$val->image)}}" class="img-fluid" alt="">

                    @endif



                </div>

                @endforeach

            </div>

            <!-- Carousel -->

            <!-- Carousel-Controls -->

            <a class="carousel-control-prev" href="#myCarousel" data-slide="prev">

                <i class="fal fa-angle-left"></i>

            </a>

            <a class="carousel-control-next" href="#myCarousel" data-slide="next">

                <i class="fal fa-angle-right"></i>

            </a>

            <!-- Carousel-Controls -->

        </div>

    </div>

    <!-- Header-Section -->

    <!-- Main-Section -->

    <main>

        <!-- Market-Place-Section -->

        <div class="market-place-heading">

            <div class="container">

                <div class="row">

                    <div class="col-lg-12">

                        <div class="heading-in heading-in-new text-left">

                            <h1>{{$marketPlaceModel[0]->title ?? ''}}</h1>

                            <p> {!!'
                                <pre>'.$marketPlaceModel[0]->description.'</pre>' ?? ''!!} </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="market-place-wrap">

            <div class="container">

                <div class="row">

                    <div class="col-lg-6 market-place-first">

                        <div class="market-place-inner">

                            <h1>{{$marketPlaceModel[1]->title ?? ''}}</h1>

                            <p>{!! '
                                <pre>'. $marketPlaceModel[1]->description. '</pre>' ?? ''!!}</p>

                            <ul>

                                <li>

                                    <div class="list-img"><img src="{{asset('admin/common-image/'.$marketPlaceModel[1]->image1)}}" alt=""></div>

                                    {{$marketPlaceModel[1]->Highlights_1 ?? ''}}

                                </li>

                                <li>

                                    <div class="list-img"><img src="{{asset('admin/common-image/'.$marketPlaceModel[1]->image2)}}" alt=""></div>

                                    {{$marketPlaceModel[1]->Highlights_2 ?? ''}}

                                </li>

                                <li>

                                    <div class="list-img"><img src="{{asset('admin/common-image/'.$marketPlaceModel[1]->image3)}}" alt=""></div>

                                    {{$marketPlaceModel[1]->Highlights_3 ?? ''}}

                                </li>

                            </ul>

                        </div>

                    </div>

                    <div class="col-lg-6 market-place-last">

                        <div class="market-place-inner">

                            <h1>{{$marketPlaceModel[2]->title ?? ''}}</h1>

                            <p>{!! '
                                <pre>'.$marketPlaceModel[2]->description .'</pre>'?? '' !!}</p>

                            <ul>

                                <li>

                                    <div class="list-img"><img src="{{asset('admin/common-image/'.$marketPlaceModel[2]->image1)}}" alt=""></div>

                                    {{$marketPlaceModel[2]->Highlights_1 ?? ''}}

                                </li>

                                <li>

                                    <div class="list-img"><img src="{{asset('admin/common-image/'.$marketPlaceModel[2]->image2)}}" alt=""></div>

                                    {{$marketPlaceModel[2]->Highlights_2 ?? ''}}

                                </li>

                                <li>

                                    <div class="list-img"><img src="{{asset('admin/common-image/'.$marketPlaceModel[2]->image3)}}" alt=""></div>

                                    {{$marketPlaceModel[2]->Highlights_3 ?? ''}}

                                </li>

                            </ul>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- Market-Place-Section -->

        <!-- Brokers-Section -->

        {{-- <div class="brokers-wrap">

      <div class="container">

        <div class="row">

          <div class="col-lg-12">

            <div class="heading-in text-left">

              <h1>Top Brokers</h1>

            </div>

          </div>



          <div class="col-lg-12">

            <div id="brokers-slider" class="owl-carousel brokers-slider">

              <!-- 1 -->

              @forelse ($brokers as $broker)

              <div class="brokers-inner">

                <a href="{{route('broker-profile',['id'=>base64_encode($broker->id)])}}">

        <div class="brokers-inner-image">

            <img src="{{!empty($broker->image )? asset('broker/upload/images/'.$broker->image) : asset('broker/images/profile1.jpg')}}" alt="">

            <!-- <img src="frontend/images/brokers/1.jpg" alt=""> -->

        </div>

        <h1>{{$broker->broker_name}}</h1>

        <p>{{$broker->company_name}}</p>

        </a>

        </div>

        @empty



        @endforelse

        </div>

        </div>

        </div>

        </div>

        </div> --}}

        <!-- Brokers-Section -->

        {{-- @if (request()->path() == '/')

    <!-- Categories-Section -->

    <div class="categories-wrap">

      <div class="container">

        <div class="row">

          <div class="col-lg-12">

            <div class="heading-in text-left">

              <h1>Main Categories</h1>

            </div>

          </div>

          <div class="col-lg-12">

            <div id="categories-slider" class="owl-carousel categories-slider">

              <!-- 1 -->

              @forelse ($categories as $category)

              <div class="categories-inner">

                <a href="{{route('getExploreDeals',['cat_id'=>$category->category_name])}}">

        <div class="categories-inner-image">

            <img src="{{$category->image}}" alt="">

        </div>

        <h1>{{$category->category_name}}</h1>

        </a>

        </div>

        @empty

        @endforelse

        </div>

        </div>

        </div>

        </div>

        </div> --}}

        <!-- Categories-Section -->

        <!-- Deals-Section -->

        <div class="deals-wrap">

            <div class="container">

                <div class="row">

                    <div class="col-lg-12">

                        <div class="heading-in text-left">

                            <h1>Near Completion Deals</h1>



                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div id="deals-slider" class="owl-carousel deals-slider">
                            @forelse ($nearcompeation as $product)

                            @php

                            $parsentage = ($product->product_deals_count / $product->unit)

                            @endphp

                            @if($product->product_deals_count < $product->unit)

                                <div class="deals-in" onclick="return window.location.href = `{{route('deal-detail',['slug'=>$product->slug,'id'=>base64_encode($product->id)])}}`">

                                    <div class="deals-image">

                                        @if (round($parsentage * 100) > $compleat_soon)

                                        <h4>Completing Soon</h4>

                                        @endif

                                        @php
                                        $file = $product->product_image;
                                        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                        $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
                                        $videoExtensions = ['mp4', 'webm', 'mov', 'avi', 'mkv'];
                                        @endphp

                                        @if(in_array($extension, $imageExtensions))
                                        <img src="{{ asset('broker/upload/images/' . $file) }}" alt="">
                                        @elseif(in_array($extension, $videoExtensions))
                                        {{-- <img src="{{ asset('broker/upload/video_thumbnails/' . $product->thumbnail) }}" alt=""> --}}
                                        <video controls style="max-width: 100%; height: 100%;">
                                            <source src="{{ asset('broker/upload/videos/' . $file) }}" type="video/{{ $extension }}">
                                            Your browser does not support the video tag.
                                        </video>
                                        @else
                                        <p>Unsupported file type</p>
                                        @endif

                                        {{-- <img src="{{asset('broker/upload/images/'.$product->product_image)}}" alt=""> --}}

                                        <!-- <img src="frontend/images/deals/1.jpg" alt=""> -->

                                    </div>

                                    <div class="deals-contant" style="height:270px;">

                                        {{-- @php

                                        $stars_total = $product->broker ? $product->broker->ratings->sum('broker_rating') : 0;

                                        $rattingaverage = $product->broker ? (count($product->broker->ratings) != 0 ? round($stars_total/count($product->broker->ratings),1) : 0) : 0 ;

                                        @endphp

                                        <ul>

                                            <ul>

                                                @for($i=1;$i<=$rattingaverage;$i++) <li><img src="{{asset('frontend/images/star-rating.png')}}" alt=""></li>

                                                    @endfor

                                            </ul>

                                        </ul> --}}

                                        <h1 title="{{$product->product_name}}">{{ substr($product->product_name,0,42)}}..</h1>

                                       <h2> {{-- {{$product->category->category_name}}--}}</h2> 

                                        <img src="https://flagcdn.com/48x36/{{ strtolower($product->broker_country->shortname) }}.png"
                                            alt="{{ $product->broker_country->name }}" style="display:block; margin:0 auto 10px auto !important; height:36px; width:48px;">

                                        @php
                                        $d= array_key_exists('currecyname',$toCurrency) ? $toCurrency['currecyname'] : "";
                                        if($d!==""){
                                        if($d!=="USD"){
                                        $url = "https://www.google.com/search?q=".'USD'."+to+".$d;
                                        $get = file_get_contents($url);
                                        $data = preg_split('/\D\s(.*?)\s=\s/',$get);

                                        if (isset($data[1])) {
                                        $exhangeRate = (float) substr($data[1],0,7);
                                        $convertedAmount = $product->selling_price*$exhangeRate;
                                        $pvalue=round($convertedAmount,2);
                                        echo "<p>$d".number_format($pvalue,2)."</p>";

                                        } else {
                                        // Handle case when exchange rate is not found
                                        echo "<p>Error: Could not retrieve exchange rate.</p>";
                                        }

                                        }else{
                                        echo "<p>$ ".number_format($product->selling_price,2)."</p>";
                                        }
                                        }else{
                                        echo "<p>$ ".number_format($product->selling_price,2)."</p>";
                                        }
                                        @endphp
                                        <a href="{{route('deal-detail',['slug'=>$product->slug,'id'=>base64_encode($product->id)])}}" {{--  id="join-the-deal" --}}>Join the Deal</a>

                                        <h3>{{$product->product_deals_count}}/{{$product->unit}} commited</h3>

                                        <div class="deal-range-wrap">

                                            <meter id="disk_d" value="{{$parsentage}}">{{$parsentage * 100}}%</meter>

                                            <span>{{round($parsentage * 100)}}%</span>

                                        </div>

                                    </div>
                                </div>
                                @endif
                                @empty
                                @endforelse
                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- Deals-Section -->

        <!-- New-Deals-Section -->

        {{-- <div class="deals-wrap">

      <div class="container">

        <div class="row">

          <div class="col-lg-12">

            <div class="heading-in text-left">

              <h1>New Deals</h1>

            </div>

          </div>

          <div class="col-lg-12">

            <div id="deals-slider-2" class="owl-carousel deals-slider">
              @forelse ($newdeals as $product)
              @php
              if ($product->unit != 0) {
              $parsentage = ($product->product_deals_count / $product->unit);
              } else {
              $parsentage = 0; // or any default value you'd like to use
              }

              @endphp

              @if($product->product_deals_count < $product->unit)

                <div class="deals-in" onclick="return window.location.href = `{{route('deal-detail',['slug'=>$product->slug,'id'=>base64_encode($product->id)])}}`">

        <div class="deals-image">

            @if (round($parsentage * 100) > $compleat_soon)

            <h4>Completing Soon</h4>

            @endif

            <img src="{{asset('broker/upload/images/'.$product->product_image)}}" alt="">

            <!-- <img src="frontend/images/deals/1.jpg" alt=""> -->

        </div>

        <div class="deals-contant">

            @php

            $stars_total = $product->broker ? $product->broker->ratings->sum('broker_rating') : 0;

            $rattingaverage = $product->broker ? (count($product->broker->ratings) != 0 ? round($stars_total/count($product->broker->ratings),1) : 0) : 0 ;

            @endphp

            <ul>

                @for($i=1;$i<=$rattingaverage;$i++) <li><img src="frontend/images/star-rating.png" alt=""></li>

                    @endfor

            </ul>
            <h1 title="{{$product->product_name}}">{{ substr($product->product_name,0,45)}}..</h1>
            <!-- <h4>{{$product->selling_price_usd}}</h4> -->
            <h2>{{!empty($product->category)?$product->category->category_name:''}}</h2>
            @php
            $toCurrency = Session()->all();
            $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";

            if (!empty($d)) {
            if ($d !== "USD") {
            $exchangeData = ExchangeRateHelper::getRateFromUSD($d); // Fetch from database

            if (isset($exchangeData['conversion_rate'])) {
            $exchangeRate = (float) $exchangeData['conversion_rate'];

            if($product->currency == $d){
            $convertedAmount = $product->selling_price;
            } else {
            $convertedAmount = $product->selling_price_usd * $exchangeRate;
            }



            $pvalue = round($convertedAmount, 2); // Keeping round for consistency with original code
            echo "<p>$d " . number_format($pvalue, 2) . "</p>";
            } else {
            // Handle case when conversion rate is not found
            echo "<p>Error: Could not retrieve exchange rate for $d.</p>";
            }
            } else {
            // If currency is USD, display the product price
            echo "<p>$ " . number_format($product->selling_price_usd, 2) . "</p>";
            }
            } else {
            // Default to USD if no currency is selected
            echo "<p>$ " . number_format($product->selling_price_usd, 2) . "</p>";
            }
            @endphp

            <a href="{{route('deal-detail',['slug'=>$product->slug,'id'=>base64_encode($product->id)])}}">Join the Deal</a>

            <h3>{{$product->product_deals_count}}/{{$product->unit}} commited</h3>

            <div class="deal-range-wrap">

                <meter id="disk_d" value="{{$parsentage}}">{{$parsentage * 100}}%</meter>

                <span>{{round($parsentage * 100)}}%</span>

            </div>

        </div>

        </div>

        @endif
        @empty
        @endforelse
        </div>

        </div>

        </div>

        </div>

        </div>

        <!-- New-Deals-Section -->

        <!-- New-Deals-Section -->


        <div class="deals-wrap">

            <div class="container">

                <div class="row">

                    <div class="col-lg-12">

                        <div class="heading-in text-left">

                            <h1>Popular Deals</h1>

                        </div>

                    </div>

                    <div class="col-lg-12">

                        <div id="deals-slider-3" class="owl-carousel deals-slider">

                            @forelse ($populardeal as $product)

                            @php

                            if ($product->unit != 0) {
                            $parsentage = $product->product_deals_count / $product->unit;
                            } else {
                            $parsentage = 0; // or any fallback value you'd like
                            }

                            @endphp

                            @if($product->product_deals_count < $product->unit)

                                <div class="deals-in" onclick="return window.location.href = `{{route('deal-detail',['slug'=>$product->slug,'id'=>base64_encode($product->id)])}}`">

                                    <div class="deals-image">

                                        @if (round($parsentage * 100) > $compleat_soon)

                                        <h4>Completing Soon</h4>

                                        @endif

                                        <img src="{{asset('broker/upload/images/'.$product->product_image)}}" alt="">

                                        <!-- <img src="frontend/images/deals/1.jpg" alt=""> -->

                                    </div>

                                    <div class="deals-contant">

                                        @php

                                        $stars_total = $product->broker ? $product->broker->ratings->sum('broker_rating') : 0;

                                        $rattingaverage = $product->broker ? (count($product->broker->ratings) != 0 ? round($stars_total/count($product->broker->ratings),1) : 0) : 0 ;

                                        @endphp

                                        <ul>

                                            <ul>

                                                @for($i=1;$i<=$rattingaverage;$i++) <li><img src="frontend/images/star-rating.png" alt=""></li>

                                                    @endfor

                                            </ul>

                                        </ul>

                                        <h1 title="{{$product->product_name}}">{{ substr($product->product_name,0,45)}}..</h1>
                                        <!-- <h4>{{$product->selling_price_usd}}</h4> -->
                                        <h2>{{!empty($product->category)?$product->category->category_name:''}}</h2>
                                        @php
                                        $toCurrency = Session()->all();
                                        $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";

                                        if (!empty($d)) {
                                        if ($d !== "USD") {
                                        $exchangeData = ExchangeRateHelper::getRateFromUSD($d); // Fetch from database

                                        if (isset($exchangeData['conversion_rate'])) {
                                        $exchangeRate = (float) $exchangeData['conversion_rate'];

                                        if($product->currency == $d){
                                        $convertedAmount = $product->selling_price;
                                        } else {
                                        $convertedAmount = $product->selling_price_usd * $exchangeRate;
                                        }


                                        $pvalue = round($convertedAmount, 2); // Keeping round for consistency with original code
                                        echo "<p>$d " . number_format($pvalue, 2) . "</p>";
                                        } else {
                                        // Handle case when conversion rate is not found
                                        echo "<p>Error: Could not retrieve exchange rate for $d.</p>";
                                        }
                                        } else {
                                        // If currency is USD, display the product price
                                        echo "<p>$ " . number_format($product->selling_price_usd, 2) . "</p>";
                                        }
                                        } else {
                                        // Default to USD if no currency is selected
                                        echo "<p>$ " . number_format($product->selling_price_usd, 2) . "</p>";
                                        }
                                        @endphp

                                        <a href="{{route('deal-detail',['slug'=>$product->product_name,'id'=>base64_encode($product->id)])}}">Join the Deal</a>

                                        <h3>{{$product->product_deals_count}}/{{$product->unit}} commited</h3>

                                        <div class="deal-range-wrap">

                                            <meter id="disk_d" value="{{$parsentage}}">{{$parsentage * 100}}%</meter>

                                            <span>{{round($parsentage * 100)}}%</span>

                                        </div>

                                    </div>

                                </div>

                                @endif

                                @empty

                                @endforelse


                        </div>

                    </div>

                    <div class="col-lg-12">

                        <div class="bestseller-btn"><a href="{{route('getExploreDeals')}}">Explore More Deals</a></div>

                    </div>

                </div>

            </div>

        </div>

        <!-- New-Deals-Section -->
        @endif --}}

        <div class="feedback-wrap">

            <div class="container">

                <div class="row">

                    <div class="col-lg-12">

                        <div class="heading-in">

                            <h2>You are not alone!</h2>

                        </div>

                    </div>

                </div>

            </div>

            <div class="feed-inner">

                <ul>

                    @foreach($post as $pval)

                    <li> @php

                        echo $pval->post;

                        @endphp</li>

                    @endforeach

            </div>

        </div>
        @if (request()->path() == '/')

        <!-- video-gallery-Section -->

        {{-- <div class="insta-gallery">

      <div class="heading-in">

        <h2>Making Sumo Work For You</h2>

      </div>

      <div class="insta-gallery-inner">

        <ul id="insta-slider" class="owl-carousel">

          @foreach($resources as $val)

          @php

          $newstring = substr($val->image, -3);

          @endphp

          @if($newstring=="mp4")

          <li>

            <a href="/resources">

              <i class="fal fa-play-circle"></i>

              <video width="800" height="200" loop muted>

                <source src="{{asset('admin/faq-image-video/'.$val->image)}}" type="video/mp4">

        <source src="{{asset('admin/faq-image-video/'.$val->image)}}" type="video/ogg">

        Your browser does not support the video tag.

        </video>

        </a>

        </li>

        @else

        @endif

        @endforeach

        </ul>

        </div>

        </div> --}}

        <!-- video-gallery-Section -->
        @endif

    </main>

    <!-- Main-Section -->

    <!-- Footer-Section -->

    @include('frontend.include.footer')

    <!-- <script src="frontend/js/search-product-list.js" type="text/javascript"></script> -->
    <script>
        $(document).ready(function() {
            // Show the loader on page load
            $('.loading').show();

            // Hide the loader when the page is fully loaded
            $(window).on('load', function() {
                $('.loading').hide();
            });
        });

    </script>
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

        .info-container {
            position: relative;
            display: inline-block;
            cursor: pointer;
        }

        .info-icon {
            /* color: #007bff; */
            font-size: 18px;
        }

        .tooltip {
            visibility: hidden;
            width: 240px;
            background-color: #333;
            color: #fff;
            text-align: left;
            border-radius: 6px;
            padding: 10px;
            position: absolute;
            z-index: 1;
            top: 130%;
            /* Below the icon */
            left: 50%;
            transform: translateX(-50%);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .info-container:hover .tooltip {
            visibility: visible;
            opacity: 1;
            width: max-content;
        }

    </style>
</body>

<script>
    // $('#join-the-deal').on('click', function(e) {
    //     $('.loading').show();
    // });
    // $(document).ready(function () {
    //     let video = $("video").get(0);
    //     if (video) {
    //         video.muted = false; // Unmute the video
    //         // video.play(); // Play the video
    //         // video.controls = true; // Show controls (optional)
    //     }
    // });
    // $(document).ready(()=>{

    //   let list = `

    //         <div class="owl-item " style="width: 208.25px; margin-right: 20px;">

    //           <div class="categories-inner">

    //               <a href="#">

    //                 <div class="categories-inner-image">

    //                   <img src="frontend/images/categories/3.jpg" alt="">

    //                 </div>

    //                 <h1>Kids Toys</h1>

    //               </a>

    //             </div>

    //           </div>

    //             `;

    //   $('#categories-slider1').html(list);

    // })

</script>



{{-- <script async src="//www.instagram.com/embed.js"></script> --}}

</html>
