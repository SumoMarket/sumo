<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    @php
    $file = $product->product_image;
    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
    $videoExtensions = ['mp4', 'webm', 'mov', 'avi', 'mkv'];
    @endphp
    @if(in_array($extension, $imageExtensions))
    <meta property="og:image" content="{{ asset('broker/upload/images/' . $file) }}" />
    <meta name="twitter:image" content="{{ asset('broker/upload/images/' . $file) }}" />
    @elseif(in_array($extension, $videoExtensions))
    <meta property="og:video" content="{{ asset('broker/upload/videos/' . $file) }}" />
    @endif
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, user-scalable=no">
    <title>Deal Detail | SUMO</title>
    <link rel="icon" type="image/png" href="{{asset('frontend/images/favi-icon.png')}}">
    @include('frontend.include.head')
    @include('frontend.include.tost')

    @php
    $pid=$product->id;
    $broker_id=$product->broker_id;
    @endphp
    <!-- CSS -->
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
                    <div class="col-lg-4 col-md-6">
                        <div class="single-product">
                            <div class="product-image">
                                <div class="product-image-main">
                                    <div class="product-detail-heart">
                                        <form action="">
                                            <input type="checkbox" name="favorite" id="favorite" {{$product->favorite ? 'checked':''}} onclick="add_to_favorite('{{$product->id}}')">
                                            <label for="favorite">
                                                <i class="far fa-heart"></i>
                                                <i class="fas fa-heart"></i>
                                            </label>
                                        </form>
                                    </div>
                                    <div id="main-media" style="height: -webkit-fill-available;">
                                        @php
                                        $file = $product->product_image;
                                        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                        $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
                                        $videoExtensions = ['mp4', 'webm', 'mov', 'avi', 'mkv'];
                                        @endphp
                                        @if(in_array($extension, $imageExtensions))
                                        <img src="{{ asset('broker/upload/images/' . $file) }}" alt="" id="product-main-image">
                                        @elseif(in_array($extension, $videoExtensions))
                                        <video autoplay muted loop controls id="product-main-image" style="max-width: 100%;height: 100%; width:100%;">
                                            <source src="{{ asset('broker/upload/videos/' . $file) }}" type="video/{{ $extension }}">
                                            Your browser does not support the video tag.
                                        </video>
                                        @else
                                        <p>Unsupported file type</p>
                                        @endif
                                        {{-- <img src="{{asset('broker/upload/images/'.$product->product_image)}}" alt="" id="product-main-image"> --}}
                                        {{-- <!-- <img src="{{asset('frontend/images/single-product/1.jpg')}}" alt="" id="product-main-image"> --> --}}
                                    </div>
                                </div>
                                {{-- <div id="pro-slider" class="product-image-slider owl-carousel">

                                    @forelse ($product->product_images as $images)
                                    @php
                                    $file = $images->image;
                                    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                    $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
                                    $videoExtensions = ['mp4', 'webm', 'mov', 'avi', 'mkv'];
                                    @endphp

                                    @if(in_array($extension, $imageExtensions))
                                    <img src="{{ asset('broker/upload/images/' . $file) }}" alt="" class="image-list" data-id="{{ $images->id }}" data-product-id="{{ $product->id }}" data-type="image" data-extension="{{$extension}}">
                                    @elseif(in_array($extension, $videoExtensions))
                                  
                                    <video autoplay muted loop class="image-list" style="max-width: 100%;" data-id="{{ $images->id }}" data-product-id="{{ $product->id }}" data-type="video" data-video="{{ asset('broker/upload/videos/' . $file) }}" data-extension="{{$extension}}">
                                        <source src="{{ asset('broker/upload/videos/' . $file) }}" type="video/{{ $extension }}">
                                        Your browser does not support the video tag.
                                    </video>
                                    @else
                                    <p>Unsupported file type</p>
                                    @endif
                                    @empty
                                    <p>No media found</p>
                                    @endforelse
                                </div> --}}


                                <div id="pro-slider" class="product-image-slider owl-carousel">
                                    @forelse ($product->product_images as $images)
                                        @php
                                            $file = $images->image;
                                            $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                            $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
                                            $videoExtensions = ['mp4', 'webm', 'mov', 'avi', 'mkv'];
                                        @endphp

                                        @if(in_array($extension, $imageExtensions))
                                            <!-- Fancybox for Images -->
                                            <a data-fancybox="gallery" href="{{ asset('broker/upload/images/' . $file) }}">
                                                <img src="{{ asset('broker/upload/images/' . $file) }}" 
                                                    alt="" 
                                                    class="image-list"
                                                    data-id="{{ $images->id }}" 
                                                    data-product-id="{{ $product->id }}" 
                                                    data-type="image" 
                                                    data-extension="{{ $extension }}">
                                            </a>
                                        @elseif(in_array($extension, $videoExtensions))
                                            <!-- Fancybox for Videos -->
                                            <a data-fancybox="gallery" 
                                            href="{{ asset('broker/upload/videos/' . $file) }}" 
                                            data-type="video">
                                                 <video autoplay muted loop 
                                                    class="image-list" 
                                                    style="max-width: 100%;" 
                                                    data-id="{{ $images->id }}" 
                                                    data-product-id="{{ $product->id }}" 
                                                    data-type="video" 
                                                    data-video="{{ asset('broker/upload/videos/' . $file) }}" 
                                                    data-extension="{{ $extension }}">
                                                    <source src="{{ asset('broker/upload/videos/' . $file) }}" type="video/{{ $extension }}">
                                                    Your browser does not support the video tag.
                                                </video>
                                            </a>
                                        @else
                                            <p>Unsupported file type</p>
                                        @endif
                                    @empty
                                        <p>No media found</p>
                                    @endforelse
                                </div>


                            </div>
                        </div>
                        <div class="pro-deal-btn">
                            <span>Quantity: </span>
                            <div class="summary-inner-bottom-number">
                                <div class="input-group-button">
                                    <button type="button" class="button hollow circle" onclick="decrease_qty('{{base64_encode($product->id)}}')">
                                        <!-- <button type="button" class="button hollow circle" data-quantity="minus" data-field="quantity" onclick="increase_qty('{{base64_encode($product->id)}}')"> -->
                                        <i class="fal fa-minus"></i>
                                    </button>
                                </div>
                                <input class="input-group-field" type="number" id="quantity" name="quantity" value="1" min="1" oninput="set_quantity('{{base64_encode($product->id)}}')">
                                <div class="input-group-button">
                                    <button type="button" class="button hollow circle" onclick="increase_qty('{{base64_encode($product->id)}}')">
                                        <!-- <button type="button" class="button hollow circle" data-quantity="plus" data-field="quantity" onchange="decrease_qty('{{base64_encode($product->id)}}')"> -->
                                        <i class="fal fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                            @if($product->product_deals_count >= $product->unit || $product->expiry_date < date('Y-m-d')) <a href="javascript:void(0)" style="background:#ccc"> Deal Closed</a>
                                <a href="javascript:void(0)" style="background:#ccc"><img src="{{asset('frontend/images/cart.png')}}" alt=""></a>
                                @else
                                <a href="javascript:void(0)" onclick="JoinTheDeal('{{base64_encode($product->id)}}')">Join the Deal</a>


                                <a href="javascript:void(0)" onclick="add_to_cart('{{$product->id}}')"><img src="{{asset('frontend/images/cart.png')}}" alt=""></a>
                                @endif
                        </div>
                        <div class="price-detail-botm product-deal">
                            <p>Free Cancellation, No questions asked!</p>
                            <a href="javascript:void(0);" data-toggle="modal" data-target="#card-charged-popup" data-dismiss="modal"><u>When will my card be charged?</u></a>
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-6">
                        <!-- DETAIL -->
                        <div class="deal-detail-right">
                            <div class="deal-detail-bread">
                                <ul>
                                    <li><a href="/">Home</a></li>
                                    <li><a href="/getExploreDeals">Deal</a></li>
                                    <li><a href="/getExploreDeals?cat_id={{!empty($product->category)?$product->category->category_name:''}}">{{!empty($product->category)?$product->category->category_name:''}}</a></li>
                                    <li><a href="/getExploreDeals?cat_id={{!empty($product->category)?$product->category->category_name:''}}&subcat_id={{!empty($product->subcategory)?$product->subcategory->subcategory_name:''}}">{{!empty($product->subcategory)?$product->subcategory->subcategory_name:''}}</a></li>
                                </ul>
                                <div class="deal-detail-bread-btn">
                                    <!-- <a href="javascript:void(0);" onclick="check_login()"><span>!</span>Report</a> -->
                                    @if (auth_user())
                                    <a href="javascript:void(0);" data-toggle="modal" data-target="#report-popup" data-dismiss="modal"><span>!</span>Report</a>
                                    @endif
                                </div>
                            </div>
                            <div class="deal-detail-right-heading">

                                <h1>{{$product->product_name ??''}}</h1>
                                <p>{{$product->product_description ??''}}</p>
                                <!-- <p>{{$product->currency ??''}}</p>-->
                            </div>
                            <div class="deal-detail-right-text">
                                <div class="deal-detail-right-text-inner">
                                    @php
                                    $toCurrency = Session()->all();
                                    $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";

                                    if ($d !== "") {
                                    if ($d !== "USD") {
                                    $apiData = ExchangeRateHelper::getRateFromUSD($d);
                                    if ($apiData) {


                                    // Check if the response contains the conversion rate
                                    if (isset($apiData['conversion_rate'])) {
                                    $exchangeRate = (float) $apiData['conversion_rate'];
                                    if($product->currency == $d){
                                    $convertedAmount = $product->selling_price ;
                                    }
                                    else{
                                    $convertedAmount = $product->selling_price_usd * $exchangeRate;
                                    }
                                    $pvalue = round($convertedAmount, 2);

                                    echo "<h2>$d " . number_format($pvalue, 2) . "<span>! <div>Price varies with exchange rate on charge</div></span></h2>";
                                    } else {
                                    echo "<p>Error: Could not retrieve exchange rate.</p>";
                                    }
                                    } else {
                                    echo "<p>Error: Unable to connect to the API.</p>";
                                    }
                                    } else {
                                    echo "<h2>$ " . number_format($product->selling_price_usd, 2) . "<span>! <div>Price varies with exchange rate on charge</div></span></h2>";
                                    }
                                    } else {
                                    echo "<h2>$ " . number_format($product->selling_price_usd, 2) . "<span>! <div>Price varies with exchange rate on charge</div></span></h2>";
                                    }
                                    @endphp


                                    <p><b>Typical Price:</b>
                                        @php
                                        $toCurrency = Session()->all();
                                        $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";

                                        if ($d !== "") {
                                        if ($d !== "USD") {

                                        $apiData = ExchangeRateHelper::getRateFromUSD($d);

                                        if ($apiData) {


                                        if (isset($apiData['conversion_rate'])) {
                                        $exhangeRate = (float) $apiData['conversion_rate']; // Get the exchange rate
                                        if($product->currency == $d){
                                        $convertedAmount = $product->typcal_price ;
                                        } else { $convertedAmount = $product->typical_price_usd * $exhangeRate; }

                                        $pvalue = round($convertedAmount, 2);

                                        echo $d . '&nbsp;' . number_format($pvalue, 2);
                                        } else {
                                        // Handle case when conversion rate is not found
                                        echo "
                                        <p>Error: Could not retrieve exchange rate.</p>";
                                        }
                                        } else {
                                        // Handle case when the API request fails
                                        echo "<p>Error: Unable to connect to the exchange rate API.</p>";
                                        }
                                        } else {
                                        // Display the price in USD
                                        echo '$' . number_format($product->typical_price_usd, 2);
                                        }
                                        } else {
                                        // Default case when no currency is set
                                        echo '$' . number_format($product->typical_price_usd, 2);
                                        }
                                        @endphp

                                    </p>
                                    <p><b>You Save:</b>
                                        @php
                                        if($product->currency == $d){ $savemony = $product->typcal_price - $product->selling_price; }
                                        else { $savemony = $product->typical_price_usd - $product->selling_price_usd; }


                                        $toCurrency = Session()->all();
                                        $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";

                                        if ($d !== "") {
                                        if ($d !== "USD") {

                                        $apiData = ExchangeRateHelper::getRateFromUSD($d);

                                        if ($apiData) {


                                        // Check if the conversion rate exists in the response
                                        if (isset($apiData['conversion_rate'])) {
                                        $exhangeRate = (float) $apiData['conversion_rate'];
                                        if($product->currency == $d){
                                        $convertedAmount = $savemony;
                                        } else{
                                        $convertedAmount = $savemony * $exhangeRate;
                                        }


                                        $pvalue = round($convertedAmount, 2);
                                        echo $d . '&nbsp;' . number_format($pvalue, 2) . '/unit';
                                        } else {
                                        // Handle case when conversion rate is not found
                                        echo "
                                        <p>Error: Could not retrieve exchange rate.</p>";
                                        }
                                        } else {
                                        // Handle case when the API request fails
                                        echo "<p>Error: Unable to connect to the exchange rate API.</p>";
                                        }
                                        } else {
                                        // Display the price in USD
                                        echo '$' . number_format($savemony, 2) . '/unit';
                                        }
                                        } else {
                                        // Default case when no currency is set
                                        echo '$' . number_format($savemony, 2) . '/unit';
                                        }
                                        @endphp

                                    </p>
                                    <p>

                                        <a href="javascript:void(0);" data-toggle="modal" data-target="#transport-popup" data-dismiss="modal">Transport & Insurance</a>
                                    </p>
                                    <div class="share-icons">
                                        <p><b>Share:</b></p>


                                        <ul>
                                            <li><a href="#" onclick="CopyText()"><img src="{{asset('frontend/images/share-icons/1.png')}}" alt=""></a></li>
                                            <li><a href="javascript:void(0)" data-social="linkedin" data-text="From Page Bottom Share Section"><img src="{{asset('frontend/images/share-icons/2.png')}}" alt=""></a></li>
                                            <li><a href="javascript:void(0)" data-social="facebook" data-text="From Page Bottom Share Section"><img src="{{asset('frontend/images/share-icons/3.png')}}" alt=""></a></li>
                                            <li><a href="javascript:void(0)" data-social="email" data-text="From Page Bottom Share Section"><img src="{{asset('frontend/images/share-icons/4.png')}}" alt=""></a></li>
                                            <li><a href="javascript:void(0)" data-social="whatsapp" data-text="From Page Bottom Share Section"><img src="{{asset('frontend/images/share-icons/5.png')}}" alt=""></a></li>
                                            <!-- <li><a href="javascript:void(0)" data-social="instagram" data-text="From Page Bottom Share Section"><img src="{{asset('frontend/images/share-icons/6.png')}}" alt=""></a></li> -->
                                            <li><a href="javascript:void(0)" data-social="twitter" data-text="From Page Bottom Share Section"><img src="{{asset('frontend/images/share-icons/7.png')}}" alt=""></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="deal-detail-right-text-inner">
                                    <p><b>Start Date:</b> {{date_format(date_create($product->created_at),"M d, Y")}}</p>
                                    <p><b>Expiration Date:</b> {{dayLeft($product->expiry_date) < 0 ?'expired': dayLeft ($product->expiry_date) .' days left'}}

                                        ({{date('d-m-Y', strtotime($product->expiry_date))}})
                                    </p>
                                    <p><b>Items required to execute the deal:</b> {{$product->unit - $product->product_deals_count}}</p>
                                    <div class="deals-contant">



                                        <h3><span class="purchesUnit">{{$product->product_deals_count}}</span>/<span class="productUnit">{{$product->unit}}</span> commited</h3>


                                        @php
                                        $parsentage = ($product->product_deals_count / $product->unit)
                                        @endphp
                                        <div class="deal-range-wrap">
                                            <meter id="disk_d" value="{{$parsentage}}">{{$parsentage * 100}}%</meter>
                                            <span>{{round($parsentage * 100)}}%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- DETAIL -->
                        <!-- Broker-Details -->
                        <div class="deal-detail-right-in-blu">
                            <div class="heading-in text-left">
                                <h3>Broker Details</h3>
                            </div>
                            <div class="broker-details-wrapper">
                                <div class="broker-profile-image">
                                    @if(!empty($product->brokerwithdeal))
                                    <img src="{{!empty($product->brokerwithdeal->image) ? asset('broker/upload/images/'.$product->brokerwithdeal->image): asset('broker/images/profile1.jpg')}}" alt="">
                                    @endif
                                    <!-- <img src="{{asset('frontend/images/broker-profile.jpg')}}" alt=""> -->
                                </div>
                                <div class="broker-profile-text">
                                    @php
                                    $stars_total = $product->broker ? $product->broker->ratings->sum('broker_rating') : 0;
                                    $rattingaverage = $product->broker ? (count($product->broker->ratings) != 0 ? round($stars_total/count($product->broker->ratings),1) : 0) : 0 ;
                                    @endphp
                                    <p><span>{{$rattingaverage}}<img src="{{asset('frontend/images/star-rating.png')}}" alt=""> by My Ratings (mR)</span> {{count($product->broker->ratings)}} Ratings </p>
                                    @if($product->brokerwithdeal->sumo_varifyed)
                                    <div class="verified-in">
                                        <h2>SUMO</h2>
                                        <h3>Verified <img src="{{asset('frontend/images/verified.png')}}" alt=""></h3>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            <div class="broker-details-list">
                                @if($product->brokerwithdeal->broker_name) <p><b>Sold by:</b> {{$product->brokerwithdeal->broker_name ?? ''}} </p> @endif
                                <p><b>Deals Completed:</b> {{count($deals_compleated)}}</p>
                                @if(!empty($product->broker_country)) <p><b>Country:</b> {{!empty($product->broker_country) ? $product->broker_country->name : ''}}</p> @endif
                                @if(!empty($product->brokerwithdeal->created_at)) <p><b>Joining Date:</b> {{date('d/m/Y',strtotime($product->brokerwithdeal->created_at))}}</p> @endif
                                <p><b>Live Commerce Deal:</b> {{$broker_live_deal}}</p>
                                @if(!empty($product->brokerwithdeal->doc_varify_date)) <p><b>KYC Verification Date:</b>{{ $product->brokerwithdeal->doc_varify_date ? date('d/m/Y',strtotime($product->brokerwithdeal->doc_varify_date)):''}}</p> @endif
                            </div>
                            <hr>
                            <div class="broker-details-list">
                                @if(!empty($product->brokerwithdeal->phone_checked)) <p><b>Phone Number:</b> {{$product->brokerwithdeal->phone ?? ''}}</p> @endif
                                @if(!empty($product->brokerwithdeal->date_of_birthday_checked)) <p><b>Date of Birth :</b> {{str_replace(' ','/',$product->brokerwithdeal->date_of_birthday)}}</p> @endif

                                @if(!empty($product->brokerwithdeal->school_details_checked)) <p><b>School Details :</b> {{$product->brokerwithdeal->school_details ?? ''}}</p> @endif

                                @if(!empty($product->brokerwithdeal->broker_address_checked)) <p><b>Address:</b> {{$product->brokerwithdeal->broker_address ?? ''}} </p> @endif

                                @if(!empty($product->brokerwithdeal->work_details_checked)) <p><b>Work Details:</b> {{$product->brokerwithdeal->work_details ?? ''}}</p> @endif

                                @if ($product->brokerwithdeal->is_doc_veifyed)
                                <p><b>I.D. Document:</b> <span>Verified <i class="fas fa-check-circle"></i></span> </p>
                                @else
                                <p><b>I.D. Document:</b> <span class="text-danger">Pending </span> </p>

                                @endif
                            </div>
                            <div class="broker-details-social">
                                <form action="">
                                    @if (!empty($product->brokerwithdeal->social_1))
                                    <label for="" onclick="window.open('https://www.instagram.com/{{$product->brokerwithdeal->social_1}}','_blank');">
                                        <span>
                                            <img src="{{asset('frontend/images/share-icons/6.png')}}" alt="">
                                        </span>
                                        <input type="text" value="{{$product->brokerwithdeal->social_1}}" readonly>
                                    </label>
                                    @endif
                                    @if (!empty($product->brokerwithdeal->social_2))
                                    <label for="" onclick="window.open('https://www.facebook.com/{{$product->brokerwithdeal->social_2}}','_blank');">
                                        <span>
                                            <img src="{{asset('frontend/images/share-icons/3.png')}}" alt="">
                                        </span>
                                        <input type="text" value="{{$product->brokerwithdeal->social_2}}" readonly>
                                    </label>
                                    @endif
                                    @if (!empty($product->brokerwithdeal->social_3))
                                    <label for="" onclick="window.open('https://x.com/{{$product->brokerwithdeal->social_3}}','_blank');">
                                        <span>
                                            <img src="{{asset('frontend/images/share-icons/7.png')}}" alt="">
                                        </span>
                                        <input type="text" value="{{$product->brokerwithdeal->social_3}}" readonly>
                                    </label>
                                    @endif
                                    @if (!empty($product->brokerwithdeal->social_4))
                                    <label for="" onclick="window.open('https://linkedin.com/in/{{$product->brokerwithdeal->social_4}}','_blank');">
                                        <span>
                                            <img src="{{asset('frontend/images/share-icons/2.png')}}" alt="">
                                        </span>
                                        <input type="text" value="{{$product->brokerwithdeal->social_4}}" readonly>
                                    </label>
                                    @endif
                                </form>
                            </div>
                        </div>
                        <!-- Broker-Details -->
                        <!-- About-Deal -->
                        <div class="deal-detail-right-in-blu">
                            <div class="heading-in text-left">
                                <h3>Terms for paying Broker</h3>
                            </div>
                            <div class="broker-details-list without-dots">
                                <p><b><span><i class="fas fa-check-circle"></i></span> Given to Broker when triggered:</b>

                                    @php
                                    $toCurrency = Session()->all();
                                    $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";

                                    if ($d !== "") {
                                    if ($d !== "USD") {
                                    // Use the Exchange Rate API to fetch the conversion rate
                                    $apiData = ExchangeRateHelper::getRateFromUSD($d);

                                    if (isset($apiData['conversion_rate'])) {
                                    $exhangeRate = (float) $apiData['conversion_rate'];
                                    if($product->currency == $d){
                                    $convertedAmount = $product->billed_now_price;
                                    } else {
                                    $convertedAmount = $product->billed_now_price_usd * $exhangeRate;
                                    }
                                    $pvalue = round($convertedAmount, 2);
                                    echo $d . '&nbsp' . number_format($pvalue, 2) . '';
                                    } else {
                                    // Handle case when exchange rate is not found
                                    echo "
                                    <p>Error: Could not retrieve exchange rate.</p>";
                                    }
                                    } else {
                                    echo '$' . number_format($product->billed_now_price_usd, 2);
                                    }
                                    } else {
                                    echo '$' . number_format($product->billed_now_price_usd, 2);
                                    }
                                    @endphp

                                </p>
                                <p><b><span><i class="fas fa-check-circle"></i></span> Given to Broker on fulfilment:</b>
                                    @php
                                    $toCurrency = Session()->all();
                                    $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";

                                    if ($d !== "") {
                                    if ($d !== "USD") {

                                    $apiData = ExchangeRateHelper::getRateFromUSD($d);

                                    if (isset($apiData['conversion_rate'])) {
                                    $exhangeRate = (float) $apiData['conversion_rate'];
                                    if($product->currency == $d){
                                    $convertedAmount = $product->billed_later_price;
                                    } else {
                                    $convertedAmount = $product->billed_later_price_usd * $exhangeRate;
                                    }

                                    $pvalue = round($convertedAmount, 2);
                                    echo $d . '&nbsp' . number_format($pvalue, 2);
                                    } else {
                                    // Handle case when exchange rate is not found
                                    echo "
                                    <p>Error: Could not retrieve exchange rate.</p>";
                                    }
                                    } else {
                                    echo '$' . number_format($product->billed_later_price_usd, 2);
                                    }
                                    } else {
                                    echo '$' . number_format($product->billed_later_price_usd, 2);
                                    }
                                    @endphp


                                </p>

                                <!-- <p><b><span><i class="fas fa-check-circle"></i></span> When broker receive the money:</b> Lorem Ipsum</p> -->

                                <p><b><span><i class="fas fa-check-circle"></i></span> Category:</b> {{!empty($product->category)?$product->category->category_name:''}}</p>
                                <p><b><span><i class="fas fa-check-circle"></i></span> Status:</b>{{$product->product_deals_count >= $product->unit || $product->expiry_date < date('Y-m-d') ? 'Deal Closed':'Deal Open'}} </p>


                                <p><b><span><i class="fas fa-check-circle"></i></span> Number Required:</b> {{$product->unit - $product->product_deals_count}}</p>
                                <p>
                                    @if(count($product->offer_country) > 0)
                                    <b><span><i class="fas fa-check-circle"></i></span> Shipping Area:</b>
                                    @forelse ($product->offer_country as $offer_country)
                                    {{$offer_country->country->name}},
                                    @empty
                                    @endforelse
                                    @endif
                                </p>
                            </div>
                            @if (!empty($product->payment_terms))
                            <div class="broker-details-list without-dots without-list mt-2">
                                <p>
                                    <b><span><i class="fas fa-check-circle"></i></span> Payment Terms:</b>
                                    {{$product->payment_terms ?? ''}}
                                </p>
                            </div>
                            @endif
                            @if (!empty($product->warranty_terms))
                            <div class="broker-details-list without-dots without-list mt-2">
                                <p class="mb-0">
                                    <b><span><i class="fas fa-check-circle"></i></span> Return, Refund:</b>
                                    {{$product->description ?? 'No'}}
                                </p>
                                <p class="mb-0">
                                    <b><span><i class="fas fa-check-circle"></i></span> Warranty Terms:</b>
                                    {{$product->warranty_terms ?? ''}}
                                </p>
                            </div>
                            @endif

                            @if (!empty($product->additional_info))
                            <div class="broker-details-list without-dots without-list mt-2">
                                <p>
                                    <b><span><i class="fas fa-check-circle"></i></span>Additional Info:</b>
                                    {{$product->additional_info ?? ''}}
                                </p>
                            </div>
                            @endif
                        </div>
                        <!-- About-Deal -->
                        <!-- Product-Details -->
                        <div class="deal-detail-right-in-blu">
                            <div class="heading-in text-left">
                                <h3>Product Details</h3>
                            </div>
                            <div class="broker-details-list without-list-2 mt-2">
                                @forelse ($product->product_detail as $product_detail)
                                @if (!empty($product_detail->details))
                                <p>{{ $product_detail->details }}</p>
                                @endif
                                @empty
                                <p>not found..</p>
                                @endforelse
                            </div>
                        </div>
                        <!-- Product-Details -->
                        <!-- Forum-and-Questions -->

                        <div class="deal-detail-right-in-blu">
                            <div class="heading-in text-left">
                                <h3>Forum and Questions</h3>
                            </div>
                            <!-- 1 -->
                            @forelse ($getfourmChat as $item)


                            <div class="broker-details-comment">
                                <div class="broker-details-comment-profile">
                                    <div class="broker-details-comment-profile-img">
                                        <img src="{{asset(!empty($item->user->profile_image)?'/broker/upload/images/'.$item->user->profile_image :'user/images/profile.png')}}" alt="">
                                    </div>
                                    <div class="broker-details-comment-profile-text">
                                        <h1>{{$item->user->first_name ?? '--'}}<br>
                                            <span>{{date('M d', strtotime($item->created_at))}}</span>
                                        </h1>
                                    </div>
                                </div>
                                <b>{{$item->post_title ?? ''}}</b>

                                <div class="broker-details-comment-uploaded-image">

                                    @if(!empty($item->image))
                                    <img src="{{asset(!empty($item->image)?'broker/upload/images/'.$item->image : 'user/images/profile.png')}}" class="img-fluid" alt="">
                                    @endif
                                </div>
                                <p>{{$item->post_description ?? ''}}</p>
                                <div class="broker-details-comment-btn">
                                    {{-- <a href="javascript:void(0);" style="cursor: auto;"><img src="{{asset('frontend/images/upvote.png')}}" alt="">{{$item->like_count ?? 0}}</a>
                                    <a href="javascript:void(0);" style="cursor: auto;"><img src="{{asset('frontend/images/downvote.png')}}" alt="">{{$item->dislike_count ?? 0}}</a>
                                    <a href="javascript:void(0);" style="cursor: auto;"><img src="{{asset('frontend/images/comment.png')}}" alt=""></a> --}}
                                </div>
                            </div>
                            @empty

                            @endforelse
                            <!-- 2 -->
                            <div class="bestseller-btn justify-content-start"><a href="{{route('forum',['id'=>base64_encode($product->id)])}}">{{count($getfourmChat) > 0 ? 'View More':'Create Post' }}</a></div>
                            <!-- BUTTON -->
                        </div>
                        <!-- Forum-and-Questions -->
                    </div>
                    @php
                    $hasValidDeal = false;
                    foreach ($similer_deals as $deal) {
                    if ($deal->product_deals_count < $deal->unit) {
                        $hasValidDeal = true;
                        break;
                        }
                        }
                        @endphp

                        @if ($hasValidDeal)
                        <div class="col-lg-12">
                            <div class="heading-in text-left">
                                <h3>Similar Deals</h3>
                            </div>
                        </div>
                        @endif




                        @forelse ($similer_deals as $similar_product)
                        @php
                        $parsentage = ($similar_product->unit != 0) ? ($similar_product->product_deals_count / $similar_product->unit) : 0;
                        @endphp
                        @if($similar_product->product_deals_count < $similar_product->unit)

                            <div class="col-lg-3 col-md-6">
                                <div class="deals-in" onclick="return window.location.href = `{{ route('deal-detail', ['slug' => $similar_product->slug, 'id' => base64_encode($similar_product->id)]) }}`">
                                    <div class="deals-image">
                                        @if (round($parsentage * 100) > $compleat_soon)
                                        <h4>Completing Soon</h4>
                                        @endif

                                        @php
                                        $file = $similar_product->product_image;
                                        $thumb = $similar_product->thumbnail ? $similar_product->thumbnail : null;
                                        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                        $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
                                        $videoExtensions = ['mp4', 'webm', 'mov', 'avi', 'mkv'];
                                        @endphp

                                        @if(in_array($extension, $imageExtensions))
                                        <img src="{{!empty($similar_product->product_image) ? asset('broker/upload/images/'.$similar_product->product_image): asset('frontend/images/deals/2.jpg')}}" alt="">
                                        @elseif(in_array($extension, $videoExtensions))
                                        {{-- <img src="{{ asset('broker/upload/video_thumbnails/' . $thumb) }}" alt="" style="max-width: 100%;"> --}}
                                        <video controls style="max-width: 100%;height: 100%; width:100%">
                                            <source src="{{ asset('broker/upload/videos/' . $file) }}" type="video/{{ $extension }}">
                                            Your browser does not support the video tag.
                                        </video>
                                        @else
                                        <p>Unsupported file type</p>
                                        @endif
                                        {{-- <img src="{{asset( !empty($similar_product->product_image) ? 'broker/upload/images/'.$similar_product->product_image:'frontend/images/deals/2.jpg')}}" alt=""> --}}

                                    </div>
                                    <div class="deals-contant">
                                        @php
                                        $stars_total = $similar_product->broker ? $similar_product->broker->ratings->sum('broker_rating') : 0;
                                        $rattingaverage = $similar_product->broker ? (count($similar_product->broker->ratings) != 0 ? round($stars_total / count($similar_product->broker->ratings), 1) : 0) : 0;
                                        @endphp
                                        <ul>
                                            @for ($i = 1; $i <= $rattingaverage; $i++) <li><img src="{{ asset('frontend/images/star-rating.png') }}" alt=""></li>
                                                @endfor
                                        </ul>
                                        <h1 title="{{ $similar_product->product_name }}">{{ substr($similar_product->product_name, 0, 45) }}..</h1>
                                        <h2>{{ $similar_product->category->category_name }}</h2>

                                        @php
                                        $toCurrency = Session()->all();
                                        $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";

                                        if ($d !== "") {
                                        if ($d !== "USD") {
                                        $apiData = ExchangeRateHelper::getRateFromUSD($d);

                                        if (isset($apiData['conversion_rate'])) {
                                        $exhangeRate = (float) $apiData['conversion_rate'];
                                        $convertedAmount = $similar_product->selling_price_usd * $exhangeRate;
                                        $pvalue = round($convertedAmount, 2);
                                        echo "<p>$d " . number_format($pvalue, 2) . "</p>";
                                        } else {
                                        echo "<p>Error: Could not retrieve exchange rate.</p>";
                                        }
                                        } else {
                                        echo "<p>$ " . number_format($similar_product->selling_price_usd , 2) . "</p>";
                                        }
                                        } else {
                                        echo "<p>$ " . number_format($similar_product->selling_price_usd , 2) . "</p>";
                                        }
                                        @endphp

                                        <a href="{{ route('deal-detail', ['slug' => $similar_product->product_name, 'id' => base64_encode($similar_product->id)]) }}">Join the Deal</a>
                                        <h3>{{ $similar_product->product_deals_count }}/{{ $similar_product->unit }} commited</h3>

                                        <div class="deal-range-wrap">
                                            <meter id="disk_d" value="{{ $parsentage }}">{{ $parsentage * 100 }}%</meter>
                                            <span>{{ round($parsentage * 100) }}%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                            @empty
                            @endforelse

                </div>
            </div>
        </div>
        <!-- Page-Section -->
    </main>

    <!-- Main-Section -->

    @include('frontend.include.footer')


    <!-- Report-Popup -->
    <div class="modal-box">
        <div class="modal fade" id="report-popup" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
            <div class="share-detail-pop">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <button type="button" class="close bg-transparent text-dark" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                        <div class="modal-body">
                            <div class="share-detail-wrap">
                                <div class="share-detail-heading">
                                    <!-- <img src="images/check.png" alt=""> -->
                                    <h1>Report</h1>
                                </div>
                                <form id="report_this_deal" method="post" class="share-detail-form">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{$pid}}">
                                    <input type="hidden" name="broker_id" value="{{$broker_id}}">
                                    <textarea placeholder="Write Reason to Report" id="reasion" name="reasion" class="share-detail-textarea"></textarea>
                                    <input type="submit" value="Submit" class="share-detail-btn">
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <!-- Transport-Popup -->
    <div class="modal-box">
        <div class="modal fade" id="transport-popup" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
            <div class="share-detail-pop">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <button type="button" class="close bg-transparent text-dark" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                        <div class="modal-body">
                            <div class="share-detail-wrap">
                                <div class="share-detail-heading">

                                    <h1>Transport & Insurance</h1>



                                    {{-- Transport Details --}}
                                    @if($product->productTransports && $product->productTransports->count())
                                    <h4 class="mb-3">Transport Details</h4>
                                    <div class="mb-4">
                                        @php

                                        $toCurrency = session()->all();
                                        $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";
                                        $exchangeRate = 1;

                                        if ($d !== "" && $d !== "USD") {
                                        $apiData = ExchangeRateHelper::getRateFromUSD($d);
                                        if ($apiData) {

                                        if (isset($apiData['conversion_rate'])) {
                                        $exchangeRate = (float) $apiData['conversion_rate'];
                                        }
                                        }
                                        }
                                        @endphp

                                        @foreach($product->productTransports as $index => $transport)
                                        <div class="mb-3 p-3 border rounded bg-light">
                                            <h5 class="mb-2">#{{ $index + 1 }}</h5>

                                            <div><strong>Country:</strong> {{ $transport->country_name }}</div>
                                            <div><strong>Type:</strong> {{ $transport->transport_title }}</div>



                                            <div>
                                                <strong>Cost:</strong>
                                                @php
                                                $convertedCost = null;

                                                if ($d === $product->currency) {

                                                $convertedCost = $transport->transport_cost;
                                                } elseif ($d === 'USD') {

                                                $convertedCost = $transport_costs_usd[$index]['transport_cost_usd'] ?? null;
                                                } else {

                                                $usdCost = $transport_costs_usd[$index]['transport_cost_usd'] ?? null;
                                                if ($usdCost !== null) {
                                                $convertedCost = round($usdCost * $exchangeRate, 2);
                                                }
                                                }
                                                @endphp
                                                {{ $convertedCost !== null ? number_format($convertedCost, 2) . ' ' . $d : 'N/A' }}
                                            </div>

                                            <div><strong>Description:</strong> {{ $transport->transport_description }}</div>
                                        </div>
                                        @endforeach





                                    </div>
                                    @else
                                    <p>No transport data available.</p>
                                    @endif


                                    {{-- Insurance Details --}}
                                    @if($product->productInsurances && $product->productInsurances->count())
                                    <h4 class="mb-3 mt-5">Insurance Details</h4>
                                    <div class="mb-4">
                                        @foreach($product->productInsurances as $index => $insurance)
                                        <div class="mb-3 p-3 border rounded bg-light">
                                            <h5 class="mb-2">#{{ $index + 1 }}</h5>
                                            <div><strong>Country:</strong> {{ $insurance->country_name }}</div>
                                            <div><strong>Type:</strong> {{ $insurance->insurance_title }}</div>
                                            <div>
                                                <strong>Cost:</strong>
                                                @php
                                                $convertedCost = null;

                                                if ($d === $product->currency) {

                                                $convertedCost = $insurance->insurance_cost;
                                                } elseif ($d === 'USD') {

                                                $insurance_usd = collect($insurance_costs_usd)->firstWhere('id', $insurance->id);
                                                if ($insurance_usd && $insurance_usd['insurance_cost_usd'] !== null) {
                                                $convertedCost = $insurance_usd['insurance_cost_usd'];
                                                }
                                                } else {

                                                $insurance_usd = collect($insurance_costs_usd)->firstWhere('id', $insurance->id);
                                                if ($insurance_usd && $insurance_usd['insurance_cost_usd'] !== null) {
                                                $convertedCost = round($insurance_usd['insurance_cost_usd'] * $exchangeRate, 2);
                                                }
                                                }
                                                @endphp

                                                {{ $convertedCost !== null ? number_format($convertedCost, 2) . ' ' . $d : '-' }}
                                            </div>
                                            <div><strong>Description:</strong> {{ $insurance->insurance_description }}</div>
                                        </div>
                                        @endforeach
                                    </div>
                                    @else
                                    <p>No insurance data available.</p>
                                    @endif




                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Report-Popup -->

<!--owlCarousel  video play issue resolved-->
    <script>
    $(document).on('click', '.image-list', function () {
    var type = $(this).data('type');
    var mediaBox = $('#main-media');
    mediaBox.empty(); 

    if (type === 'image') {
        var src = $(this).attr('src');
        mediaBox.html('<img src="' + src + '" alt="" id="product-main-image">');
    } else if (type === 'video') {
        var videoSrc = $(this).data('video');
        mediaBox.html(
            '<video controls autoplay style="max-width:100%; width:100%;">' +
                '<source src="' + videoSrc + '" type="video/mp4">' +
                'Your browser does not support the video tag.' +
            '</video>'
        );
    }
});

    </script>

    <script>
        // $(document).ready(function () {
        //     let mainImage = $("#product-main-image");
        //     let images = $(".image-list");
        //     images.on("click", function () {
        //         let newSrc = $(this).attr("src");
        //         let imageId = $(this).data("id");
        //         let productId = $(this).data("product-id");
        // // console.log("productId, imageId", productId, imageId);
        //         // Update the main image
        //         mainImage.attr("src", newSrc);
        //         // Send AJAX request to update the product image in the database
        //         updateProductImage(productId, imageId);
        //     });
        // });
        function updateProductImage(productId, imageId) {
            $.ajax({
                url: "/update-product-image"
                , type: "POST"
                , data: {
                    product_id: productId
                    , image_id: imageId
                    , _token: $('meta[name="csrf-token"]').attr("content") // CSRF token for Laravel
                }
                , success: function(response) {
                    if (response.success) {
                        console.log("Product image updated successfully");
                    } else {
                        console.error("Failed to update product image");
                    }
                }
                , error: function(xhr, status, error) {
                    console.error("AJAX Error:", error);
                }
            });
        }

        var userqty;
        add_to_cart = async (e) => {

            var productUnit = $('.productUnit').text();
            var purchesUnit = $('.purchesUnit').text();

            let qty = $("input[name='quantity']").val();

            let get_cart_items = JSON.parse(localStorage.getItem('cart_items'));



            console.log('get_cart_items', get_cart_items)
            let data = [];
            if (get_cart_items) {
                data = get_cart_items;
                console.log('check1', data);
                let upd_obj = data.findIndex((obj => obj.product_id == e)); //finding same product_id
                console.log('unit', '{{$product->unit}}');
                console.log('product_deals_count', '{{$product->product_deals_count}}');
                // console.log('value',value.qty);
                // console.log('qty',qty);
                console.log('qty--', parseInt('{{$product->unit}}') - (parseInt('{{$product->product_deals_count}}')));
                // console.log('qty++',parseInt(value.qty) + parseInt(qty));
                for (var key in data) { //update qty already exist product in localstorage
                    console.log('data22', data)
                    var value = data[key];
                    if (value.product_id == e && ((parseInt(value.qty) + parseInt(purchesUnit)) > parseInt(productUnit))) {
                        // console.log(value.qty+parseInt('{{$product->product_deals_count}}'));
                        // console.log(parseInt('{{$product->unit}}'));
                        toastr.error('Sorry! you reached maximum limit for this product!');
                        return 0;
                    }
                    console.log('user', 111);
                    //check cart qty using ajax ===================
                    let product_id = value.product_id;
                    if ('{{$user_id}}') {
                        $.ajax({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                            , url: "/cardQtyCheckWithLocal"
                            , type: "POST"
                            , data: {
                                product_id
                            }
                            , dataType: 'json',
                            // processData: false,
                            // contentType: false,
                            success: function(response) {
                                if (response.status == 200) {
                                    console.log(response.data.qty);
                                    userqty = response.data.qty;
                                    // if ((parseInt('{{$product->unit}}') > userqty)) {
                                    //   toastr.error('Sorry! you reached maximum limit for this product!222');
                                    //   return 0;
                                    // }
                                } else {
                                    toastr.error('Email And Mobile are Wrong?');
                                }
                            }
                        });
                    }
                    if (value.product_id == e && (parseInt(productUnit) - (parseInt(purchesUnit)) < parseInt(value.qty) + parseInt(qty))) {
                        toastr.error('Sorry! you reached maximum limit for this product!222rrr');
                        return 0;
                    }
                    // console.log('***********************');
                    // console.log(value.qty+parseInt('{{$product->product_deals_count}}'));
                    //   console.log(parseInt('{{$product->unit}}'));
                    //   console.log('***********************');
                }
                // console.log('sd', data);
                // console.log('e', e);
                // console.log('upd_obj', upd_obj);
                if (upd_obj != -1) {
                    // console.log('dffdg', data);
                    //  var cartData = localStorage.getItem('cart_items');
                    // console.log('count_deal', '{{$product->product_deals_count}}');
                    // console.log('unit', '{{$product->unit}}');
                    data[upd_obj].qty = parseInt(data[upd_obj].qty) + parseInt(qty);
                    console.log('loeksh'.data);
                    // var abc = JSON.stringify(data);
                    // console.log('loeksh'+abc);
                    // alert(e);
                    if (data[upd_obj].qty > 10000000) {
                        toastr.error('Sorry! you reached maximum limit for this productt!');
                        return 0;
                    } else {
                        localStorage.removeItem('cart_items');
                        localStorage.setItem('cart_items', JSON.stringify(data));
                    }
                } else {
                    data.push({
                        'product_id': e
                        , 'qty': qty
                    });
                }
            } else {
                var userqty;
                if ('{{$user_id}}') {
                    await $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                        , async: true
                        , url: "/cardQtyCheckWithLocal"
                        , type: "POST"
                        , data: {
                            product_id: e
                        }
                        , dataType: 'json',
                        // processData: false,
                        // contentType: false,
                        success: async function(response) {
                            if (response.status == 200) {
                                console.log(response.data.qty);
                                userqty = response.data.qty ? ? 0;
                                console.log('***************', response.data.qty)
                                console.log('*********dd******', userqty)

                                // if ((parseInt('{{$product->unit}}') > userqty)) {
                                //   toastr.error('Sorry! you reached maximum limit for this product!222');
                                //   return 0;
                                // }

                            } else {
                                toastr.error('Email And Mobile are Wrong?');
                            }
                        }
                    });
                }
                console.log('check2', data);
                console.log('check2********************', userqty);

                console.log('ddd', '{{$product->unit}}')

                if (parseInt(productUnit) < (parseInt(qty) + (userqty ? parseInt(userqty) : 0))) {
                    toastr.error('Sorry! you reached maximum limit for this product!');
                    return 0;


                }

                data.push({
                    'product_id': e
                    , 'qty': parseInt(qty) + (userqty ? parseInt(userqty) : 0)
                });
            }
            //cart count code =======================================
            localStorage.setItem('cart_items', JSON.stringify(data));
            let cart_counter = 0;
            if (data.length > 0) {
                data.map((item, ind) => {
                    cart_counter = (parseInt(cart_counter) + parseInt(item.qty));
                })
            }
            localStorage.setItem('cart_count', cart_counter);
            $('#cart_counter').html(localStorage.getItem('cart_count') ? ? 0);
            if ('{{$user_id}}') {
                // let server_cart = cart_count_appdate();
                var server_cart = 0;
                $.ajax({
                    url: "/login_user_cart_count"
                    , type: "get",

                    processData: false
                    , contentType: false
                    , success: function(response) {
                        if (response.status == 200) {
                            console.log('response.cart_count', response.cart_count);
                            server_cart = response.cart_count;
                            // $('#cart_counter_auth_user').html(response.cart_count);
                        }
                    }
                });
                console.log('server_cart', server_cart);
                let local_cart = localStorage.getItem('cart_count') ? ? 0;
                console.log(local_cart);

                let cart_count = (parseInt(server_cart) + parseInt(local_cart));
                // if ((parseInt('{{$product->unit}}') > userqty)) {
                //   toastr.error('Sorry! you reached maximum limit for this product!222');
                //   return 0;
                // }
                console.log('cart_count', cart_count);
                $('#cart_counter_auth_user').html(cart_count);


            }
            //cart count code =======================================

            // $('#cart_counter_auth_user').html( localStorage.getItem('cart_count') ?? 0);


            // console.log(data);
            toastr.success('Cart Item Added');
            // setTimeout(location.reload(), 3000);
        }

    </script>

    <script>
        add_to_favorite = (pid) => {


            console.log(pid);
            let user = '{{$user_id}}';
            if (!user) { //offline cart save
                // console.log('offile')
                $('#favorite').prop('checked', false)
                $('#sign-in-popup').modal('show');
                return false;
            } else { //online cart save
                // console.log('online')

                let check = $('#favorite').is(':checked');
                if (check) {
                    $.ajax({
                        url: `/add_to_favorite/${pid}`
                        , type: "get"
                        , processData: false
                        , contentType: false
                        , success: function(response) {
                            if (response.status == 200) {
                                toastr.success(response.msg);
                                $('#favorite').prop('checked', true)
                            }
                        }
                    });

                } else {
                    $.ajax({
                        url: `/remove_to_favorite/${pid}`
                        , type: "get"
                        , processData: false
                        , contentType: false
                        , success: function(response) {
                            if (response.status == 200) {
                                toastr.success(response.msg);
                                $('#favorite').prop('checked', false)
                            }
                        }
                    });
                }

            }


        }

    </script>

    <script>
        $('#report_this_deal').on('submit', function(e) {
            e.preventDefault();
            if ($('#reasion').val() == '') {
                toastr.error('Reasion Required')
                return false
            }
            let forData = new FormData(this);

            $.ajax({
                url: "/repot_this_deal"
                , type: "POST"
                , data: forData
                , processData: false
                , contentType: false
                , success: function(response) {
                    if (response.status == 200) {
                        toastr.success(response.success)
                        setTimeout(window.location.reload(), 3000);

                    } else {
                        toastr.error('Email And Mobile are Wrong?');
                    }
                }
            });
        });

    </script>

    <script>
        function CopyText() {
            let url = window.location.href;
            console.log('ghah', url);

            navigator.clipboard.writeText(url);
            toastr.success('copied');
        }

    </script>
    <script>
        function set_quantity(id) {


            // console.log(id);
            let pid = atob(id);
            let qty = $('#quantity').val()
            if (!qty || qty == 0) {
                $('#quantity').val(1)
            }

            $('#cart_counter').html(localStorage.getItem('cart_count'));

            $.ajax({
                // cache: false,
                // url: '{{route("deal_qty_check")}}',

                url: '{{route("deal_qty_check_input")}}'
                , type: 'POST'
                , dataType: 'json'
                , data: JSON.stringify({
                    pid
                    , qty
                }), //formData,//form.serialize()
                processData: false
                , contentType: "application/json; charset=utf-8"
                , success: function(res) {
                    console.log('res', res);
                    if (res.status == 200) {
                        $('#quantity').val(parseInt(qty));

                    } else {
                        $('#quantity').val(1)
                        $.each(res.errors, function(field_name, error) {
                            toastr.error(error);
                        });
                    }
                }
                , error: function(result) {
                    alert(result);
                }
            });



        }

        function increase_qty(id) {
            // console.log('gggggggggggg');
            let pid = atob(id);
            let qty = $('#quantity').val();



            $.ajax({
                // cache: false,
                url: '{{route("deal_qty_check")}}'
                , type: 'POST'
                , dataType: 'json'
                , data: JSON.stringify({
                    pid
                    , qty
                }), //formData,//form.serialize()
                processData: false
                , contentType: "application/json; charset=utf-8"
                , success: function(res) {
                    console.log('res', res);
                    if (res.status == 200) {
                        $('#quantity').val(parseInt(qty) + 1);

                    } else {
                        $.each(res.errors, function(field_name, error) {
                            toastr.error(error);
                        });
                    }
                }
                , error: function(result) {
                    alert(result);
                }
            });
        }

        function decrease_qty(id) {
            // let pid = atob(id);
            let qty = $('#quantity').val();
            // if (qty > 1) {
            //   $.ajax({
            //     // cache: false,
            //     url: '{{route("deal_qty_check")}}',
            //     type: 'POST',
            //     dataType: 'json',
            //     data: JSON.stringify({
            //       pid,
            //       qty
            //     }), //formData,//form.serialize()
            //     processData: false,
            //     contentType: "application/json; charset=utf-8",
            //     success: function(res) {
            //       console.log('res', res);
            //       if (res.status == 200) {
            if (qty > 1) {
                $('#quantity').val(parseInt(qty) - 1);
            }

            //     } else {
            //       $.each(res.errors, function(field_name, error) {
            //         toastr.error(error);
            //       });


            //     }
            //   },
            //   error: function(result) {

            //     alert(result);
            //   }
            // });
            // }

        }

        function JoinTheDeal(id) {
            let pid = atob(id);
            let qty = $('#quantity').val()
            $.ajax({
                // cache: false,
                url: '{{route("join_the_deal")}}'
                , type: 'POST'
                , dataType: 'json'
                , data: JSON.stringify({
                    pid
                    , qty
                }), //formData,//form.serialize()
                processData: false
                , contentType: "application/json; charset=utf-8"
                , success: function(res) {
                    console.log('res', res);
                    if (res.status == 200) {
                        // toastr.success('success')
                        // window.location = '/billing-address-price-details';
                        // $('#confirm-payment-suc-popup').modal('show');
                        // $('#confirm-payment-popup').modal('hide');
                        // setTimeout(()=>location.reload(), 3000)

                        window.location.href = '/login-price-details';
                    } else {
                        // $('#confirm-payment-popup').modal('hide')
                        $.each(res.errors, function(field_name, error) {
                            toastr.error(error);
                        });
                    }
                }
                , error: function(result) {
                    alert(result);
                }
            });

        }

    </script>

    <script>
        function cart_count_appdate() {
            $.ajax({
                url: "/login_user_cart_count"
                , type: "get",

                processData: false
                , contentType: false
                , success: function(response) {
                    if (response.status == 200) {
                        console.log('response.cart_count', response.cart_count);
                        return response.cart_count;
                        // $('#cart_counter_auth_user').html(response.cart_count);
                    } else {
                        return 0;
                    }
                }
            });
        }

    </script>
</body>

</html>
