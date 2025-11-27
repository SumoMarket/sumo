<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, user-scalable=no">
  <title>Explore Deals | SUMO</title>
  <!-- CSS -->
  @include('frontend.include.head')
  @php
  $toCurrency = Session()->all();
  $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";

  if ($d !== "") {
  if ($d !== "USD") {
   $apiData = ExchangeRateHelper::getRateFromUSD($d);

  if ($apiData) {
  if (isset($apiData['conversion_rate'])) {
  $exhangeRate = (float) $apiData['conversion_rate'];
  } else {
  // Fallback if conversion_rate is not found
  $exhangeRate = "";
  $d = ' ';
  }
  } else {
  // Fallback in case the API request fails
  $exhangeRate = "";
  $d = ' ';
  }
  } else {
  $exhangeRate = "";
  $d = ' ';
  }
  } else {
  $exhangeRate = "";
  $d = ' ';
  }
  @endphp


  <script>
    let charancysymbol = "<?php echo $d; ?>";

    let exchangevalue = "<?php echo $exhangeRate; ?>";
  </script>

</head>



<body>
    <div class="loading" style="display:none;"></div>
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
            {{-- @if (request()->path() == 'explore-deals') --}}
                <!-- Deals-Section -->
                {{-- @if ($nearCompletionDealsPresent > 0) --}}
                    {{-- <div class="deals-wrap">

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

                                    $parsentage = ($product->product_deals_sum_qty / $product->unit)

                                    @endphp


                                    @if($product->product_deals_sum_qty < $product->unit)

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

                                                    @for($i=1;$i<=$rattingaverage;$i++) <li><img src="{{asset('frontend/images/star-rating.png')}}" alt=""></li>

                                                    @endfor

                                                </ul>

                                                </ul>

                                                <h1 title="{{$product->product_name}}">{{ substr($product->product_name,0,45)}}..</h1>

                                                <h2>{{$product->category->category_name}}</h2>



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
                                                <a href="{{route('deal-detail',['slug'=>$product->slug,'id'=>base64_encode($product->id)])}}">Join the Deal</a>

                                                <h3>{{$product->product_deals_sum_qty}}/{{$product->unit}} commited</h3>

                                                <div class="deal-range-wrap">

                                                <meter id="disk_d" value="{{$parsentage}}">{{$parsentage * 100}}%</meter>

                                                <span>{{round($parsentage * 100)}}%</span>

                                                </div>

                                            </div>
                                        </div>
                                    @endif
                                @empty
                                    <p>No Near Completion Deals are available at the moment.</p>
                                @endforelse
                                </div>

                            </div>

                            </div>

                        </div>

                    </div> --}}
                {{-- @endif --}}
                <!-- Deals-Section -->

                <!-- New-Deals-Section -->

                <div class="deals-wrap">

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
                            $parsentage = ($product->product_deals_sum_qty / $product->unit);
                            } else {
                            $parsentage = 0; // or any default value you'd like to use
                            }
                            if($product->product_deals_sum_qty == null){
                                $product->product_deals_sum_qty = 0;
                            }

                            @endphp

                            {{-- @if($product->product_deals_sum_qty < $product->unit) --}}

                            <div class="deals-in" onclick="return window.location.href = `{{route('deal-detail',['slug'=>$product->slug,'id'=>base64_encode($product->id)])}}`">

                                <div class="deals-image">

                                @if (round($parsentage * 100) > $compleat_soon)

                                <h4>Completing Soon</h4>

                                @endif

                                @php
                                    $file = $product->product_image;
                                    $thumb = $product->thumbnail ? $product->thumbnail : null;
                                    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                    $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
                                    $videoExtensions = ['mp4', 'webm', 'mov', 'avi', 'mkv'];
                                @endphp

                                @if(in_array($extension, $imageExtensions))
                                    <img src="{{ asset('broker/upload/images/' . $file) }}" alt="">
                                @elseif(in_array($extension, $videoExtensions))
                                    {{-- <img src="{{ asset('broker/upload/video_thumbnails/' . $thumb) }}" alt="" style="max-width: 100%;"> --}}
                                    <video controls style="max-width: 100%;height: 100%; width:100%;">
                                        <source src="{{ asset('broker/upload/videos/' . $file) }}" type="video/{{ $extension }}">
                                        Your browser does not support the video tag.
                                    </video>
                                @else
                                    <p>Unsupported file type</p>
                                @endif

                                {{-- <img src="{{asset('broker/upload/images/'.$product->product_image)}}" alt=""> --}}

                                <!-- <img src="frontend/images/deals/1.jpg" alt=""> -->

                                </div>

                                <div class="deals-contant" style="height:230px;">

                                {{-- @php

                                $stars_total = $product->broker ? $product->broker->ratings->sum('broker_rating') : 0;

                                $rattingaverage = $product->broker ? (count($product->broker->ratings) != 0 ? round($stars_total/count($product->broker->ratings),1) : 0) : 0 ;

                                @endphp

                                <ul>

                                    @for($i=1;$i<=$rattingaverage;$i++) <li><img src="frontend/images/star-rating.png" alt=""></li>

                                    @endfor

                                </ul> --}}
                               <h1 style=" min-height:44px ;">{{ Str::limit($product->product_name, 40) }}</h1>

                                   @if(!empty($product->broker_country))
                                    <div style="margin-top:15px; ">
                                    {{-- Broker Country: {{ $item->broker_country->name }}   &nbsp; --}}
                                        {{-- Broker Country: {{ $item->broker_country->id }} - {{ $item->broker_country->name }} --}}
                                        <img src="https://flagcdn.com/48x36/{{ strtolower($product->broker_country->shortname) }}.png"
                                            alt="{{ $product->broker_country->name }}" style="display:block; margin:0 auto; height:36px; width:48px;">
                                    </div>
                                    @endif
                                <!-- <h4>{{$product->selling_price_usd}}</h4> -->
                                <h2>
                                {{-- {{!empty($product->category)?$product->category->category_name:''}} --}}
                                </h2>
                                @php
                                $toCurrency = Session()->all();
                                $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";

                                if (!empty($d)) {
                                if ($d !== "USD") {
                                $apiData = ExchangeRateHelper::getRateFromUSD($d);

                                if (isset($apiData['conversion_rate'])) {
                                $exchangeRate = (float) $apiData['conversion_rate'];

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

                                <a id="new_deal" href="{{route('deal-detail',['slug'=>$product->slug,'id'=>base64_encode($product->id)])}}">Join the Deal</a>

                                {{-- <h3>{{$product->product_deals_sum_qty}}/{{$product->unit}} commited</h3> --}}

                                {{-- <div class="deal-range-wrap">

                                    <meter id="disk_d" value="{{$parsentage}}">{{$parsentage * 100}}%</meter>

                                    <span>{{round($parsentage * 100)}}%</span>

                                </div> --}}

                                </div>

                            </div>

                            {{-- @endif --}}
                            @empty
                            @endforelse
                        </div>

                        </div>

                    </div>

                    </div>

                </div>

                <!-- New-Deals-Section -->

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

                </div>

                <!-- Categories-Section -->
            {{-- @endif --}}

            <div class="heading-in">

              <h4>Explore Deals</h4>

            </div>

          </div>

          <div class="col-lg-3 col-md-6">

            <div class="explore-deals-inner">

              <div class="explore-deals-cat" id="category-filter">

                <h1>By Categories</h1>
                <!-- FILTERS -->
                <!-- 1 -->
                @forelse ($categories as $category)
                <div class="deal-filter">
                  <h2>{{$category->category_name}}<i class="fas fa-caret-down"></i></h2>
                  <div class="deal-filter-list" style="display:none;">
                    <ul>
                      @forelse ($category->subcategoryproduct as $subcategory)
                      <li><a href="{{route('getExploreDeals',['cat_id'=>$category->category_name,'subcat_id'=>$subcategory->subcategory_name])}}">{{$subcategory->subcategory_name}} ({{$subcategory->products_count}})</a></li>
                      @empty
                      @endforelse

                    </ul>

                  </div>

                </div>

                @empty
                @endforelse

                <!-- FILTERS -->

              </div>
              <!-- SEARCH-FILTERS -->

              <!-- 1 -->
              <div class="deal-search-filter" id="deal-search-filter-1">
                <h2>Broker Source Country <i class="fas fa-caret-down"></i></h2>
                <div class="deal-search-filter-list deal-search-filter-list-1">
                  <form action="">
                    <label for="">
                      <i class="far fa-search"></i>
                      <input type="text" id="country-search" placeholder="Select Country">
                    </label>
                    <ul class="deal-search-filter-list-scroll" id="country-value">
                      <!-- <li><a href="javascript:void(0);">Any <input type="checkbox"></a></li> -->
                      @foreach($country as $countryvalue)
                      <li class="country-value">
                        <a href="javascript:void(0);">{{$countryvalue->name }}<input name="country" value="{{$countryvalue->id }}" type="checkbox" onchange="filter()"></a>
                      </li>
                      @endforeach
                    </ul>

                  </form>

                </div>

              </div>

              <!-- 2 -->

              <div class="deal-search-filter" id="deal-search-filter-2">

                <h2>Country Offered to <i class="fas fa-caret-down"></i></h2>

                <div class="deal-search-filter-list deal-search-filter-list-2" style="display: none;">

                  <form action="">

                    <label for="">

                      <i class="far fa-search"></i>

                      <input type="text" id="offered-country-search" placeholder="Select Country">

                    </label>

                    <ul class="deal-search-filter-list-scroll">

                      <!-- <li><a href="javascript:void(0);">Any <input type="checkbox"></a></li> -->

                      @foreach($country as $offered_country_value)

                      <li class="offered-country-name">
                        <a href="javascript:void(0);">{{$offered_country_value->name}} <input name="offered_country_value" value="{{$offered_country_value->id}}" type="checkbox" onclick="filter()">
                        </a>
                      </li>
                      @endforeach

                    </ul>

                  </form>

                </div>

              </div>

              <!-- 3 -->

              <div class="deal-search-filter" id="deal-search-filter-3">

                <h2>Payment <i class="fas fa-caret-down"></i></h2>

                <div class="deal-search-filter-list deal-search-filter-list-3" style="display: none;">

                  <form action="">

                    <ul>

                      <!-- <li><a href="javascript:void(0);">Execution <input type="checkbox" name="payment_type" value="0" onclick="filter()"></a></li> -->
                      <li><a href="javascript:void(0);">When triggered <input type="checkbox" name="payment_type" value="0" onclick="filter()"></a></li>

                      <li><a href="javascript:void(0);">On Delivery <input type="checkbox" name="payment_type" value="1" onclick="filter()"></a></li>

                    </ul>

                  </form>

                </div>

              </div>

              <!-- SEARCH-FILTERS -->

            </div>

          </div>

          <div class="col-lg-9 col-md-6">

            <div class="deals-inner-filter">

              <span>Sort by :</span>

              <h2>

                <span id="short_text">Completing Soon </span> <i class="fas fa-caret-down"></i>

                <div class="deals-inner-filter-list" style="display: none;">

                  <ul>

                    <li><a href="javascript:void(0)" onclick="handelChange('Completing Soon')">Completing Soon</a></li>

                    <li><a href="javascript:void(0)" onclick="handelChange('Latest') ">Latest</a></li>

                    <li><a href="javascript:void(0)" onclick="handelChange('Popular')">Popular</a></li>

                    <li><a href="javascript:void(0)" onclick="handelChange('Broker Ratings (High to low)')">Broker Ratings (High to low)</a></li>

                  </ul>

                </div>

              </h2>

            </div>

            <div class="explore-deals-products" id="explore_deal_list">

              @forelse ($getAllDeals as $item)

              {{-- @if($item->product_deals_sum_qty < $item->unit) --}}

                <div class="deals-in" onclick="return window.location.href = `{{route('deal-detail',['slug'=>$item->slug,'id'=>base64_encode($item->id)])}}`">

                  <div class="deals-image">

                    @if(round(($item->product_deals_sum_qty / $item->unit)*100) > 60 )

                    <h4>Completing Soon</h4>

                    @endif

                    @php
                        $file = $item->product_image;
                        $thumb = $item->thumbnail ? $item->thumbnail : null;
                        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                        $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
                        $videoExtensions = ['mp4', 'webm', 'mov', 'avi', 'mkv'];
                    @endphp

                    @if(in_array($extension, $imageExtensions))
                        <img src="{{!empty($item->product_image) ? asset('broker/upload/images/'.$item->product_image): asset('frontend/images/deals/2.jpg')}}" alt="">
                    @elseif(in_array($extension, $videoExtensions))
                        {{-- <img src="{{ asset('broker/upload/video_thumbnails/' . $thumb) }}" alt="" style="max-width: 100%;"> --}}
                        <video controls style="max-width: 100%;height: 100%;  width:100%;">
                            <source src="{{ asset('broker/upload/videos/' . $file) }}" type="video/{{ $extension }}">
                            Your browser does not support the video tag.
                        </video>
                    @else
                        <p>Unsupported file type</p>
                    @endif

                    {{-- <img src="{{!empty($item->product_image) ? asset('broker/upload/images/'.$item->product_image): asset('frontend/images/deals/2.jpg')}}" alt=""> --}}
                  </div>
                  <div class="deals-contant 1" style="height: 290px !important; margin-top: -5px !important;">

                    @php
                    $stars_total = $item->broker ? $item->broker->ratings->sum('broker_rating') : 0;
                    $rattingaverage = $item->broker ? (count($item->broker->ratings) != 0 ? round($stars_total/count($item->broker->ratings),1) : 0) : 0 ;
                    if($item->product_deals_sum_qty == null){
                        $item->product_deals_sum_qty = 0;
                    }
                    @endphp
                    <ul style="margin-bottom: -7px !important; margin-top: -5px;">
                      <ul >
                        @for($i=1;$i<=$rattingaverage;$i++) <li><img src="{{asset('frontend/images/star-rating.png')}}" alt=""></li>
                          @endfor
                      </ul>
                    </ul>
                    <h1 style="min-height:44px ;">{{ Str::limit($item->product_name, 42) }}</h1>

                    {{-- <h2>{{$item->category->category_name??''}}</h2> --}}
                    @if(!empty($item->broker_country))
                    <h2 style="margin-top:5px; margin-bottom: 5px !important;">
                    {{-- Broker Country: {{ $item->broker_country->name }}   &nbsp; --}}
                        {{-- Broker Country: {{ $item->broker_country->id }} - {{ $item->broker_country->name }} --}}
                        <img src="https://flagcdn.com/48x36/{{ strtolower($item->broker_country->shortname) }}.png"
                            alt="{{ $item->broker_country->name }}">
                    </h2>
                    @endif
                    <div class="deals-contant-inner" style=" margin-top: 8px !important;">

                      @php
                      $toCurrency = Session()->all();
                      $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";

                      if ($d !== "") {
                      if ($d !== "USD") {
                      $apiData = ExchangeRateHelper::getRateFromUSD($d);
                      if ($apiData) {
                     

                      // Check if the API response contains the conversion rate
                      if (isset($apiData['conversion_rate'])) {
                      $exhangeRate = (float) $apiData['conversion_rate'];
                      if($d == $item->currency){
                      $convertedAmount = $item->selling_price;
                      } else {
                      $convertedAmount = $item->selling_price_usd * $exhangeRate;
                      }


                      $pvalue = number_format($convertedAmount, 2);
                      echo "<p>$d $pvalue</p>";
                      } else {
                      // Handle case when conversion rate is not found
                      echo "<p>Error: Could not retrieve exchange rate.</p>";
                      }
                      } else {
                      // Handle case when the API request fails
                      echo "<p>Error: Unable to fetch data from the exchange rate API.</p>";
                      }
                      } else {
                      echo "<h4>$ " . number_format($item->selling_price_usd, 2) . "</h4>";
                      }
                      } else {

                      echo "<p>$ " . number_format($item->selling_price_usd, 2) . "</p>";
                      }
                      @endphp


                      @if($item->product_deals_sum_qty < $item->unit)
                        <a id="explore-deal" href="/deal-detail/{{$item->slug}}/{{base64_encode($item->id)}}">Join the Deal</a>

                        @else
                        <a href="/deal-detail/{{$item->slug}}/{{base64_encode($item->id)}}" class="bg-secondary text-white">Deal closed</a>
                        @endif
                        <h3>{{$item->product_deals_sum_qty}}/{{$item->unit}} commited</h3>
                        <div class="deal-range-wrap">
                          <meter id="disk_d" value="{{$item->product_deals_sum_qty / $item->unit}}">{{($item->product_deals_sum_qty / $item->unit) * 100}}%</meter>
                          <span>{{round(($item->product_deals_sum_qty / $item->unit) * 100)}}%</span>
                        </div>
                       
                    </div>
                  </div>
                </div>
                {{-- @endif --}}
                @empty
                <tr>
                  <td>
                    <p>No deal Found</p>

                  </td>
                </tr>
                @endforelse



            </div>

          </div>
          {{-- <div class="d-flex justify-content-center mt-4 col-lg-12"> --}}
          <div class="d-flex justify-content-between align-items-center mt-4 col-lg-12">
            <div id="pageination">
                Showing {{ $getAllDeals->firstItem() }} to {{ $getAllDeals->lastItem() }} of {{ $getAllDeals->total() }} records
            </div>
            <div id="pageination1">
                {{ $getAllDeals->appends(request()->query())->links() }}
            </div>
          </div>
          {{-- @if (request()->path() == 'explore-deals') --}}

            <!-- Brokers-Section -->

            <div class="brokers-wrap">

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

                        <div class="brokers-inner-image" >

                            <img src="{{!empty($broker->image )? asset('broker/upload/images/'.$broker->image) : asset('broker/images/profile1.jpg')}}" alt="" style="height: auto !important;">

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

            </div>

            <!-- Brokers-Section -->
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
                        $parsentage = $product->product_deals_sum_qty / $product->unit;
                        } else {
                        $parsentage = 0; // or any fallback value you'd like
                        }

                        @endphp

                        {{-- @if($product->product_deals_sum_qty < $product->unit) --}}

                        <div class="deals-in" onclick="return window.location.href = `{{route('deal-detail',['slug'=>$product->slug,'id'=>base64_encode($product->id)])}}`">

                            <div class="deals-image">

                            @if (round($parsentage * 100) > $compleat_soon)

                            <h4>Completing Soon</h4>

                            @endif

                            @php
                                $file = $product->product_image;
                                $thumb = $product->thumbnail ? $product->thumbnail : null;
                                $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
                                $videoExtensions = ['mp4', 'webm', 'mov', 'avi', 'mkv'];
                            @endphp

                            @if(in_array($extension, $imageExtensions))
                                <img src="{{ asset('broker/upload/images/' . $file) }}" alt="">
                            @elseif(in_array($extension, $videoExtensions))
                            {{-- <img src="{{ asset('broker/upload/video_thumbnails/' . $thumb) }}" alt="" style="max-width: 100%;"> --}}
                                <video controls style="max-width: 100%;height: 100%;  width:100%;">
                                    <source src="{{ asset('broker/upload/videos/' . $file) }}" type="video/{{ $extension }}">
                                    Your browser does not support the video tag.
                                </video>
                            @else
                                <p>Unsupported file type</p>
                            @endif


                            {{-- <img src="{{asset('broker/upload/images/'.$product->product_image)}}" alt=""> --}}

                            <!-- <img src="frontend/images/deals/1.jpg" alt=""> -->

                            </div>

                            <div class="deals-contant" style="height: 230px;">

                            {{-- @php

                            $stars_total = $product->broker ? $product->broker->ratings->sum('broker_rating') : 0;

                            $rattingaverage = $product->broker ? (count($product->broker->ratings) != 0 ? round($stars_total/count($product->broker->ratings),1) : 0) : 0 ;

                            @endphp

                            <ul>

                                <ul>

                                @for($i=1;$i<=$rattingaverage;$i++) <li><img src="frontend/images/star-rating.png" alt=""></li>

                                    @endfor

                                </ul>

                            </ul> --}}

                            <h1 style="min-height:44px;">{{ Str::limit($product->product_name, 40) }}</h1>
                          
                            <!-- <h4>{{$product->selling_price_usd}}</h4> -->
                             <h2>
                           {{-- {{!empty($product->category)?$product->category->category_name:''}} --}}
                            </h2>  

                              @if(!empty($product->broker_country))
                                    <div style="margin-top:2px; ">
                                    {{-- Broker Country: {{ $item->broker_country->name }}   &nbsp; --}}
                                        {{-- Broker Country: {{ $item->broker_country->id }} - {{ $item->broker_country->name }} --}}
                                        <img src="https://flagcdn.com/48x36/{{ strtolower($product->broker_country->shortname) }}.png"
                                            alt="{{ $product->broker_country->name }}" style="display:block; margin:0 auto; height:36px; width:48px;">
                                    </div>
                                    @endif
                            <div style="margin-top:13px;">        
                            @php
                           
                            $toCurrency = Session()->all();
                            $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";

                            if (!empty($d)) {
                            if ($d !== "USD") {
                            $apiData = ExchangeRateHelper::getRateFromUSD($d);

                            if (isset($apiData['conversion_rate'])) {
                            $exchangeRate = (float) $apiData['conversion_rate'];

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
                            if($product->product_deals_sum_qty == null){
                                $product->product_deals_sum_qty = 0;
                            }
                            @endphp
                             </div>
                            <a id="popular_deal" href="{{route('deal-detail',['slug'=>$product->product_name,'id'=>base64_encode($product->id)])}}">Join the Deal</a>

                            {{-- <h3>{{$product->product_deals_sum_qty}}/{{$product->unit}} commited</h3>

                            <div class="deal-range-wrap">

                                <meter id="disk_d" value="{{$parsentage}}">{{$parsentage * 100}}%</meter>

                                <span>{{round($parsentage * 100)}}%</span>

                            </div> --}}

                            </div>

                        </div>

                        {{-- @endif --}}

                        @empty

                        @endforelse


                    </div>

                    </div>

                    <div class="col-lg-12">

                    {{-- <div class="bestseller-btn"><a href="{{route('getExploreDeals')}}">Explore More Deals</a></div> --}}

                    </div>

                </div>

                </div>

            </div>

            <!-- New-Deals-Section -->
          {{-- @endif --}}
        </div>

      </div>

    </div>

    <!-- Page-Section -->

  </main>
  @include('frontend.include.footer')
  <!-- ================================ -->

  <!--========= page script ============-->

  <!-- ================================ -->
  <script>
    handelChange = (e) => {

      $('#short_text').html(e);

      filter(e)

    }
  </script>

  <script type='text/javascript'>
    $('#country-search').keyup(function() {

      var value = $(this).val().toLowerCase();

      $('.country-value').each(function() {

        var lcval = $(this).text().toLowerCase();

        if (lcval.indexOf(value) > -1) {

          $(this).show();

        } else {

          $(this).hide();

        }

      });

    });
  </script>
  <script type='text/javascript'>
    $('#offered-country-search').keyup(function() {

      var value = $(this).val().toLowerCase();

      $('.offered-country-name').each(function() {

        var lcval = $(this).text().toLowerCase();

        if (lcval.indexOf(value) > -1) {

          $(this).show();

        } else {

          $(this).hide();

        }

      });

    });
  </script>
  <script>
    function filter(e) { // source code and offercoubntry dono ek hi function me chalega dono ka alaga alag checkbox get kr parameter bana kr parameter url mai daal denge

      let country_names = [];

      let offer_country_names = [];

      let req_url1 = [];

      let req_url2 = [];

      let req_url3 = [];

      let chkId0 = '';

      let chkId1 = '';

      let chkId2 = '';

      let payment_type = [];

      $("input[name='payment_type']:checked").each(function() {

        chkId0 = $(this).val();

        payment_type.push(chkId0);

      });
      $("input[name='country']:checked").each(function() {

        chkId1 = $(this).val();

        country_names.push(chkId1);

      });



      $("input[name='offered_country_value']:checked").each(function() {

        chkId2 = $(this).val();

        offer_country_names.push(chkId2);

      });

      //============source country ===========

      if (country_names.length > 0)

      {
        country_names.map((item, index) => {
          req_url1.push('country[]=' + item);
        })
      }
      //============offer country ===========

      if (offer_country_names.length > 0)

      {

        offer_country_names.map((item, index) => {

          req_url2.push('offered_country_value[]=' + item);

        })

      }
      //===========paymment type filter============

      //===========paymment type filter============

      if (payment_type.length > 0)

      {

        payment_type.map((item, index) => {

          req_url3.push('payment_type[]=' + item);

        })

      }
      //new url parameter==================

      let newurlarray = req_url1.concat(req_url2).concat(req_url3);

      let new_url = '';



      let url = window.location.href;

      let explode_value = url.split("?");

      // console.log(explode_value.length)

      if (explode_value.length > 1) { // ? this persent in url

        if (newurlarray.length > 0) { //

          newurlarray.map((item, index) => {

            new_url += '&' + item;

          })

        }

      } else { // ? this not persent in url

        newurlarray?.map((item, index) => {

          if (new_url == '') {

            new_url += '?' + item;

          } else {

            new_url += '&' + item;

          }

        })

      }
      let short_filter = '';

      let s_filter = '';

      if (e != undefined) {
        if (new_url == '') {

          if (explode_value.length > 1) {

            new_url += '&' + `fillter=${e}`;

          } else {
            new_url += '?' + `fillter=${e}`;

          }

        } else {

          new_url += '&' + `fillter=${e}`;

        }

      }
      if (new_url == '') {

        if (explode_value.length > 1) {

          is_filter = '&is_filter=1'

        } else {

          is_filter = '?is_filter=1'

        }

      } else {

        is_filter = '&is_filter=1'

      }
      $.ajax({
        // cache: false,
        url: window.location.href + new_url + is_filter, //${btoa(user_id)}
        type: 'get',
        dataType: 'json',
        processData: false,
        contentType: false,
        success: function(res) {
          // console.log('res', res);


          if (res.status == 200) {
            localStorage.setItem('ExploreDealList', JSON.stringify(res.data));
            let ongoing_list = '';

             if (res.data.data.length === 0) {
                $('#explore_deal_list').html('<div class="no-data-msg">No deals found.</div>');
       
                return;
                }

            if(res.data.data.length > 4){
                $('#pageination').show();
                $('#pageination1').show();
            }else{
                $('#pageination').hide();
                $('#pageination1').hide();
            }
            res.data.data?.map((item, index) => {

                // console.log("item", item.product_deals_sum_qty);
                if(item.product_deals_sum_qty == null){
                    item.product_deals_sum_qty = 0;
                }

            //   if (item.product_deals_sum_qty < item.unit) {




                // console.log(item.broker.ratings)
                var total = 0;
                var total_count = 0;
                $.each(item.broker.ratings, function(index, element) {
                  total += element.broker_rating;
                  total_count++;
                });

                console.log(total, total_count);

                var average = Math.round(total / total_count);

                var images = '';

                for (i = 0; i < average; i++) {
                  images += "<img src='{{asset('frontend/images/star-rating.png')}}' height='20' width='20'>";
                }

                let compleat_soon = 0;

                if (Math.round((item.product_deals_sum_qty / item.unit) * 100) > 60) {

                  compleat_soon = 1;

                }
                let is_close_deal = 0;
                if (item.product_deals_sum_qty >= item.unit) {
                  is_close_deal = 1;
                }
                const file = item.product_image;
                const fileExtension = file && typeof file === 'string' ? file.split('.').pop().toLowerCase() : null;
                const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
                const videoExtensions = ['mp4', 'webm', 'mov', 'avi', 'mkv'];
                ongoing_list += `
                      <div class="deals-in" onclick="return window.location.href = /'deal-detail/${item.slug}/${(item.id)}">
                      <div class="deals-image">
                          ${compleat_soon==1 ? '<h4>Completing Soon</h4>' :''}
                        `;
                        if (imageExtensions.includes(fileExtension)) {
                            ongoing_list += `<img src="${base_url}broker/upload/images/${file}" alt="" style="max-width: 100%;">`;
                        } else if (videoExtensions.includes(fileExtension)) {
                            ongoing_list += `
                                {{-- <img src="${base_url}broker/upload/video_thumbnails/${item.thumbnail}" alt="" style="max-width: 100%;"> --}}
                                <video controls style="max-width: 100%;height: 100%;">
                                    <source src="${base_url}broker/upload/videos/${file}" type="video/${fileExtension}">
                                    Your browser does not support the video tag.
                                </video>
                            `;
                        } else {
                            ongoing_list += `<p>Unsupported file type.</p>`;
                        }

                        // <img src="${base_url}broker/upload/images/${item.product_image}" alt="">
                    ongoing_list += `</div>

                      <div class="deals-contant 2">

                          <ul>
                          ` + images + `
                          </ul>

                          <h1 title="${item.product_name}">${item.product_name.substring(0, 30)}...</h1>

                          <h2>${item?.category?.category_name}</h2>

                          
                          <p>
                              ${charancysymbol.trim() ? charancysymbol : '$'}
                            
                              ${charancysymbol.trim() && charancysymbol.toUpperCase() === item.currency.toUpperCase()
                                ? item.selling_price.toFixed(2)
                                : (item.selling_price_usd * (exchangevalue || 1)).toFixed(2)}
                          </p>

                          

                          <a href="/deal-detail/${item.slug}/${btoa(item.id)}" class="${is_close_deal ==0 ? '' : 'bg-secondary text-white'}">${is_close_deal ==0 ? 'Join the Deal' : 'Deal Closed'}</a>

                          <h3>${item.product_deals_sum_qty}/${item.unit} commited</h3>

                          <div class="deal-range-wrap">

                          <meter id="disk_d" value="${item.product_deals_sum_qty / item.unit}">${(item.product_deals_sum_qty / item.unit)*100}%</meter>

                          <span>${Math.round((item.product_deals_sum_qty / item.unit)*100)}%</span>

                          </div>

                      </div>

                      </div>`;

            //   }

            })



            $('#explore_deal_list').html(ongoing_list);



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
    }

    $('#new_deal').on('click', function(e) {
        $('.loading').show();
    });
    $('#explore-deal').on('click', function(e) {
        $('.loading').show();
    });
    $('#popular_deal').on('click', function(e) {
        $('.loading').show();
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
</style>


</body>



</html>
