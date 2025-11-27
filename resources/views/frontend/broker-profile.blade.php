<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>

    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, user-scalable=no">

    <title>Broker’s Profile | SUMO</title>



    <!-- CSS -->

    @include('frontend.include.head')

</head>

<body>

    <!-- Header-Section -->

    <header>

        <!-- WEB-HEADER -->

        <!-- Top-Strip -->

        <div class="top-strip">

            <div class="container">

                <div class="row align-items-center">

                    <div class="col-lg-12 col-md-12">

                        <div class="top-inner justify-content-start">

                            <div class="top-inner-back">

                                <a href="{{route('home')}}"><i class="fal fa-long-arrow-left"></i></a>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- Top-Strip -->

    </header>

    <!-- Header-Section -->

    <!-- Main-Section -->

    <main>

        <!-- Page-Section -->

        <div class="broker-profile-pg-wrap">

            <div class="container">

                <div class="row">

                    <div class="col-lg-12 col-md-12">

                        <div class="heading-in">

                            <h5>Broker’s Profile</h5>

                        </div>

                    </div>

                    <div class="col-lg-3 col-md-3">

                        <div class="broker-profile">

                            <div class="broker-profile-image">

                                <img src="{{!empty($broker->image)?asset('broker/upload/images/'.$broker->image):asset('broker/images/profile1.jpg')}}" alt="">

                                <!-- <img src="images/broker-profile.jpg" alt=""> -->

                            </div>

                        </div>

                    </div>

                    <div class="col-lg-9 col-md-9">

                        <div class="broker-profile broker-profile-bg">

                            <h1>Professional Details:</h1>

                            <div class="broker-profile-text">
                                @php
                                $stars_total = $broker->ratings ? $broker->ratings->sum('broker_rating') : 0;
                                $rattingaverage = $broker->ratings ? (count($broker->ratings) != 0 ? round($stars_total/count($broker->ratings),1) : 0) : 0 ;
                                @endphp

                                <p><span>{{$rattingaverage}} <img src="/frontend/images/star-rating.png" alt=""></span> {{count($broker->ratings)}} Ratings </p>

                                <div class="verified-in">

                                    @if ($broker->sumo_varifyed == 1)

                                    <h2>SUMO</h2>

                                    <h3>Verified <img src="/frontend/images/verified.png" alt=""></h3>

                                    @endif

                                </div>

                            </div>

                            <div class="broker-profile-table table-responsive">
                                <table>
                                    @if (!empty($broker->broker_name))
                                    <tr>
                                        <td>Broker Name :</td>
                                        <td>{{$broker->broker_name}}</td>
                                    </tr>
                                    @endif
                                    @if (!empty($broker->company_name))
                                    <tr>
                                        <td>Company Name : </td>
                                        <td>{{$broker->company_name}} </td>
                                    </tr>
                                    @endif
                                    @if (!empty($broker->email))
                                    <tr>
                                        <td>Email :</td>
                                        <td>{{$broker->email}} </td>
                                    </tr>
                                    @endif
                                    @if (!empty($broker->broker_address_checked))
                                    <tr>
                                        <td>Address :</td>
                                        <td>{{$broker->broker_address}} </td>
                                    </tr>
                                    @endif
                                    @if (!empty($broker->website))
                                    <tr>
                                        <td>Website :</td>
                                        <td>{{$broker->website}}</td>
                                    </tr>
                                    @endif
                                    @if (!empty($broker->created_at))
                                    <tr>
                                        <td>Date of Joining :</td>
                                        <td>{{date('d/m/Y',strtotime($broker->created_at))}}</td>
                                    </tr>
                                    @endif
                                    @if (!empty($broker->doc_varify_date))
                                    <tr>
                                        <td>KYC Verification Date :</td>
                                        <td>{{date('d/m/Y',strtotime($broker->doc_varify_date ))}}</td>
                                    </tr>
                                    @endif

                                    <!-- <tr>
                    <td>Deals Completed :</td>
                    <td>11</td>
                  </tr>
                  <tr>
                    <td>Live Commerce Deal :</td>
                    <td>10</td>
                  </tr> -->
                                    <tr>
                                        <td>Document :</td>
                                        @if ($broker->is_doc_veifyed == 1)
                                        <td class="verified">Verified</td>
                                        @else
                                        <td class="text-danger">Pending</td>
                                        @endif

                                    </tr>
                                    <tr>

                                        @if (!empty($broker->phone_checked))
                                        <td>Phone Number :</td>
                                        <td>{{$broker->phone}}</td>
                                        @endif


                                    </tr>

                                    @if (!empty($broker->date_of_birthday))
                                    <tr>
                                        @if (!empty($broker->date_of_birthday_checked))
                                        <td>Date of Birth :</td>
                                        <td>{{str_replace('-','/',$broker->date_of_birthday)}}</td>
                                        @endif

                                    </tr>
                                    @endif
                                    @if (!empty($broker->work_details))
                                    <tr>
                                        @if (!empty($broker->work_details_checked))
                                        <td>Work Details :</td>
                                        <td>{{$broker->work_details}}</td>
                                        @endif

                                    </tr>
                                    @endif
                                    @if (!empty($broker->school_details))
                                    <tr>
                                        @if (!empty($broker->school_details_checked))
                                        <td>School Details :</td>
                                        <td>{{$broker->school_details}}</td>
                                        @endif
                                    </tr>
                                    @endif

                                    <tr>
                                        @if (!empty($broker->social_1)|| !empty($broker->social_2)|| !empty($broker->social_3)|| !empty($broker->social_4))
                                        <td>Social :</td>
                                        @endif
                                        <td>
                                            <form action="">
                                                @if (!empty($broker->social_1))
                                                <label for="">
                                                    <a href="{{'https://www.instagram.com/'.$broker->social_1}}" target="_blank" rel="noopener noreferrer"> <img src="/frontend/images/social-icons/7.png" alt=""></a>
                                                    <input type="text" value="{{$broker->social_1}}" disabled>
                                                </label>
                                                @endif
                                                @if (!empty($broker->social_2))
                                                <label for="">
                                                    <a href="{{'https://www.facebook.com/'.$broker->social_2}}" target="_blank" rel="noopener noreferrer"> <img src="/frontend/images/social-icons/8.png" alt=""></a>
                                                    <input type="text" value="{{$broker->social_2}}" disabled>
                                                </label>
                                                @endif
                                                @if (!empty($broker->social_3))
                                                <label for="">
                                                    <a href="{{'https://twitter.com/'.$broker->social_3}}" target="_blank" rel="noopener noreferrer">
                                                        <img src="/frontend/images/social-icons/9.png" alt=""></a>
                                                    <input type="text" value="{{$broker->social_3}}" disabled>
                                                </label>
                                                @endif
                                                @if (!empty($broker->social_4))
                                                <label for="">
                                                    <a href="{{'https://www.linkedin.com/'.$broker->social_4}}" target="_blank" rel="noopener noreferrer"> <img src="/frontend/images/social-icons/10.png" alt=""></a>
                                                    <input type="text" value="{{$broker->social_4}}" disabled>
                                                </label>
                                                @endif
                                            </form>
                                        </td>
                                    </tr>
                                </table>
                            </div>

                        </div>

                    </div>

                    @if (count($broker->AllDeal))

                    <div class="col-lg-12">

                        <div class="heading-in text-left">

                            <h3>Ongoing Deals</h3>

                        </div>

                    </div>

                    @endif

                    @forelse ($broker->AllDeal as $product)

                    @php

                    $parsentage = ($product->product_deals_count / $product->unit);



                    @endphp
                    @continue(round($parsentage * 100) == 100)

                    <div class="col-lg-3 col-md-6" id="">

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

                                {{-- <img src="{{asset( !empty($product->product_image) ? 'broker/upload/images/'.$product->product_image:'frontend/images/deals/2.jpg')}}" alt=""> --}}

                            </div>

                            <div class="deals-contant" style="height:270px; padding: 10px 20px !important;">


                                {{-- @php

                                $stars_total = $product->broker ? $product->broker->ratings->sum('broker_rating') : 0;

                                $rattingaverage = $product->broker ? (count($product->broker->ratings) != 0 ? round($stars_total/count($product->broker->ratings),1) : 0) : 0 ;

                                @endphp

                                <ul style="margin-bottom:3px !important;">

                                    <ul>

                                        @for($i=1;$i<=$rattingaverage;$i++) <li><img src="{{asset('frontend/images/star-rating.png')}}" alt=""></li>

                                            @endfor

                                    </ul>

                                </ul> --}}

                                <h1 title="{{$product->product_name}}" style="min-height:44px;margin-top:5px;">{{ substr($product->product_name,0,45)}}..</h1>

                                  <img src="https://flagcdn.com/48x36/{{ strtolower($product->broker_country->shortname) }}.png"
                                    alt="{{ $product->broker_country->name }}"
                                    style="display:block; margin:10px auto; height:36px; width:48px;">

                                {{-- <h2>{{$product->category->category_name}}</h2> --}}

                                <!--  <p>Original Price ({{ $product->currency }}): ₹{{ $product->selling_price }}</p> -->

                                @if($product->selling_price_usd !== null)
                                <p>USD Price: ${{ $product->selling_price_usd }}</p>
                                @else
                                <p>USD Price: Not Available</p>
                                @endif

                                <a href="{{route('deal-detail',['slug'=>$product->product_name,'id'=>base64_encode($product->id)])}}">Join the Deal</a>

                                <h3>{{$product->product_deals_count}}/{{$product->unit}} commited</h3>



                                <div class="deal-range-wrap">

                                    <meter id="disk_d" value="{{$parsentage}}">{{$parsentage * 100}}%</meter>

                                    <span>{{round($parsentage * 100)}}%</span>

                                </div>

                            </div>

                        </div>

                    </div>

                    @empty



                    @endforelse



                </div>

            </div>

        </div>

        <!-- Page-Section -->

    </main>

    <!-- Main-Section -->

    <!-- Footer-Section -->

    @include('frontend.include.footer')

</body>

</html>
