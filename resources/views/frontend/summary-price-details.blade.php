<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>

  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, user-scalable=no">

  <title>Cart | SUMO</title>
  @include('frontend.include.head')

  <!-- CSS -->

</head>

<body>

  <!-- Header-Section -->

  @include('frontend.include.header')

  @include('frontend.include.tost')

  @include('frontend.include.loding')

  <!-- Header-Section -->

  <!-- Main-Section -->

  <main>

    <!-- Market-Place-Section -->

    <div class="price-wrapper">

      <div class="container">

        <div class="row">

          <div class="col-lg-8 col-md-6">

            <div class="price-procces">

              <div class="price-procces-heading">

                <span>1</span>

                <h1>Login or Signup <br>
                  <p>{{auth_user()->email}}</p>
                </h1>

                <a href="{{route('change-login')}}">CHANGE</a>

              </div>

              <div class="price-procces-heading">

                <span>2</span>

                <h1>Delivery Address <br>
                  <p>{{$checkout_address->city ?? ''}}, {{$checkout_address->state->name ?? ''}},{{$checkout_address->country->name ?? ''}}</p>
                  <p>Suit/Apt # {{$checkout_address->suite ?? ''}}</p>
                </h1>

                <a href="{{route('delivery-address-price-details')}}">CHANGE</a>

              </div>

              <div class="price-procces-heading">

                <span>3</span>

                <h1>Billing Address <br>
                  <p>{{$checkout_bill_address->city ?? ''}}, {{$checkout_bill_address->state->name ?? ''}},{{$checkout_bill_address->country->name ?? ''}}</p>
                  <p>Suit/Apt # {{$checkout_bill_address->suite ?? ''}}</p>
                </h1>

                <a href="{{route('billing-address-price-details')}}">CHANGE</a>

              </div>

              <div class="price-procces-heading active">

                <span>4</span>

                <h1>Summary</h1>

              </div>

              <div class="price-procces-inner">




                @forelse ($new_checkout as $item)

                @php

                $parsentage = ($item->product_deals_count / $item->product->unit)

                @endphp

                <div class="summary-inner mb-3">

                  <div class="summary-inner-pro">

                    <div class="summary-inner-image">
                      @php
                      $file = $item->product->product_image;
                      $thumbnail = $item->product->thumbnail;
                      $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                      $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
                      $videoExtensions = ['mp4', 'webm', 'mov', 'avi', 'mkv'];
                      @endphp

                      @if(in_array($extension, $imageExtensions))
                      <img src="{{ asset('/broker/upload/images/' . $file) }}" alt="">
                      @elseif(in_array($extension, $videoExtensions))
                      {{-- <img src="{{ asset('/broker/upload/video_thumbnails/' . $thumbnail) }}" alt=""> --}}
                      <video controls style="max-width: 100%;">
                        <source src="{{ asset('/broker/upload/videos/' . $file) }}" type="video/{{ $extension }}">
                        Your browser does not support the video tag.
                      </video>
                      @else
                      <p>Unsupported file type</p>
                      @endif
                    </div>

                    <div class="summary-inner-text">

                      <h1>{{$item->product->product_name ??''}}</h1>

                      <p>{{$item->product->category->category_name ?? ''}}</p>

                      <h2>

                        @php

                        $toCurrency = Session()->all();
                        $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";
                        if ($d !== "USD" && $d !== "") {
                        $apiData = ExchangeRateHelper::getRateFromUSD($d);

                        // Extract the exchange rate from the API response
                        if (isset($apiData['conversion_rate'])) {
                        $exhangeRate = (float) $apiData['conversion_rate'];
                        if($d == $item->product->currency){
                        $convertedAmount = $item->product->selling_price;

                        } else {
                        $convertedAmount = $item->product->selling_price_usd * $exhangeRate;

                        }

                        $pvalue = round($convertedAmount, 2);
                        echo $d . '&nbsp' . number_format($pvalue, 2);
                        } else {
                        echo "Error: Unable to fetch exchange rate.";
                        }
                        } else {
                        echo '$' . number_format($item->product->selling_price_usd, 2);
                        }
                        @endphp


                      </h2>

                      <h3>
                        {{$item->product_deals_count}}/{{$item->product->unit}}
                        commited
                      </h3>

                      <div class="deal-range-wrap">

                        <meter id="disk_d" value="{{$parsentage}}">{{$parsentage * 100}}%</meter>

                        <span>{{round($parsentage * 100)}}%</span>

                      </div>

                    </div>

                    <div class="summary-inner-bottom">

                      <div class="summary-inner-bottom-number">

                        <div class="input-group-button">

                          <button type="button" class="button hollow circle" onclick="decrease('{{$item->id}}')" data-field="quantity">

                            <i class="fal fa-minus"></i>

                          </button>

                        </div>

                        <input class="input-group-field" type="number" id="number_{{$item->id}}" onchange="handelChange('{{$item->id}}')" name="quantity" value="{{$item->qty}}" min="1">

                        <div class="input-group-button">

                          <button type="button" class="button hollow circle" onclick="increase('{{$item->id}}')" data-field="quantity">

                            <i class="fal fa-plus"></i>

                          </button>

                        </div>

                      </div>

                      <a href="javascript:void(0);" onclick="handelRemove('{{$item->id}}')">Remove</a>

                    </div>

                  </div>

                </div>

                @empty



                @endforelse

                <div class="transport">
                  @foreach ($new_checkout as $checkout)
                  @php
                  $validTransports = $checkout->product->transports->filter(function($transport) {
                  return $transport->transport_title || $transport->transport_description;
                  });
                  @endphp
                  @if($validTransports->count() > 0)
                  <div class="product-summary">
                    <h5>Select Transport:</h5>

                    @php
                    //dd($checkout);
                    $toCurrency = Session()->all();
                    $userCurrency = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";
                    $exchangeRate = 1;

                    if ($userCurrency !== "USD" && $userCurrency != "") {
                     $apiData = ExchangeRateHelper::getRateFromUSD($d);
                    if (isset($apiData['conversion_rate'])) {
                    $exchangeRate = (float) $apiData['conversion_rate'];
                    }
                    }
                    @endphp

                    <form onsubmit="return false;">
                      <table class="table table-bordered">
                        <thead>
                          <tr>
                            <th>Select</th>
                            <th>Transport Title</th>
                            <th>Cost</th>
                            <th>Description</th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach ($checkout->product->transports as $index => $transport)
                          @php

                          $convertedTransportCost = ($userCurrency == $checkout->product->currency)
                          ? $transport->transport_cost
                          : ($transport->transport_cost_usd ?? 0) * $exchangeRate;

                          $currencyLabel = $userCurrency ? $userCurrency : 'USD';
                          @endphp

                          @php
                          $selected_transport_id = $selected_transport_id ?? null;
                          @endphp
                          <tr>
                            <td class="text-center align-middle">
                              <div class="d-flex justify-content-center align-items-center">
                                <input
                                  class="form-check-input transport-radio"
                                  type="radio"
                                  name="transport_option_{{ $checkout->product->id }}"
                                  id="transport_{{ $checkout->product->id }}_{{ $index }}"
                                  value="{{ $transport->id }}"
                                  data-cost="{{ number_format($convertedTransportCost, 2, '.', '') }}"
                                  @if($transport->id == $selected_transport_id) checked @endif>
                                <label class="form-check-label d-none" for="transport_{{ $checkout->product->id }}_{{ $index }}">
                                  <strong>{{ $transport->transport_title }}</strong>
                                </label>
                              </div>
                            </td>

                            <td>
                              <strong>{{ $transport->transport_title }}</strong>
                            </td>
                            <td>{{ $currencyLabel }} {{ number_format($convertedTransportCost, 2) }}</td>
                            <td><em>{{ $transport->transport_description }}</em></td>
                          </tr>
                          @endforeach
                        </tbody>
                      </table>
                    </form>
                  </div>
                  @endif
                  @endforeach


                  @php
                  $hasAnyValidTransport = false;
                  foreach ($new_checkout as $checkoutItem) {
                  $valid = $checkoutItem->product->transports->filter(function($transport) {
                  return $transport->transport_title || $transport->transport_description;
                  });
                  if ($valid->count() > 0) {
                  $hasAnyValidTransport = true;
                  break;
                  }
                  }
                  @endphp

                  @if ($hasAnyValidTransport)
                  <button type="button" class="btn mt-2 remove-transport" style="background: #055f83; color: white;box-shadow: 5px 5px 20px -10px #000000bf;font-size: 16px;font-weight: 700;padding: 8px 60px;">Remove Transport</button>
                  @endif

                </div>









                @forelse ($new_checkout as $item)

                <h5 class="finaltotal" style="display:none">
                  Final Total :

                  @php

                  $toCurrency = Session()->all();
                  $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";
                  if ($d !== "USD" && $d !== "") {
                   $apiData = ExchangeRateHelper::getRateFromUSD($d);

                  // Extract the exchange rate from the API response
                  if (isset($apiData['conversion_rate'])) {
                  $exhangeRate = (float) $apiData['conversion_rate'];
                  if($d == $item->product->currency){
                  $convertedAmount = $item->product->selling_price;

                  } else {
                  $convertedAmount = $item->product->selling_price_usd * $exhangeRate;

                  }

                  $pvalue = round($convertedAmount, 2);
                  echo $d . '&nbsp;<span id="finalTotal"></span>';
                  } else {
                  echo "Error: Unable to fetch exchange rate.";
                  }
                  } else {
                  echo '$<span id="finalTotal">' . number_format($item->product->selling_price_usd, 2) . '</span>';

                  }
                  @endphp


                </h5>

                @empty
                <p>No transport & Insurance options selected.</p>
                @endforelse



                </br>
                <div class="insurance">
                  @php
                  $validInsurances = $checkout->product->insurances->filter(function($insurance) {
                  return $insurance->insurance_title || $insurance->insurance_cost || $insurance->insurance_description;
                  });
                  @endphp

                  @if($validInsurances->count() > 0)
                  <div class="product-summary insurance">
                    <br>
                    <h5>Select Insurance:</h5>

                    @php
                    $toCurrency = Session()->all();
                    $userCurrency = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";
                    $exchangeRate = 1;

                    if ($userCurrency !== "USD" && $userCurrency != "") {
                    $apiData = ExchangeRateHelper::getRateFromUSD($d);
                    if (isset($apiData['conversion_rate'])) {
                    $exchangeRate = (float) $apiData['conversion_rate'];
                    }
                    }
                    @endphp

                    <form onsubmit="return false;">
                      <table class="table table-bordered">
                        <thead>
                          <tr>
                            <th>Select</th>
                            <th>Insurance Title</th>
                            <th>Cost</th>
                            <th>Description</th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach ($validInsurances as $index => $insurance)
                          @php
                          $convertedInsuranceCost = ($userCurrency == $checkout->product->currency)
                          ? $insurance->insurance_cost
                          : ($insurance->insurance_cost_usd ?? 0) * $exchangeRate;

                          $currencyLabel = $userCurrency ? $userCurrency : 'USD';
                          $selected_insurance_id = $selected_insurance_id ?? null;
                          @endphp

                          <tr>
                            <td class="text-center align-middle">
                              <div class="d-flex justify-content-center align-items-center">
                                <input
                                  class="form-check-input insurance-radio"
                                  type="radio"
                                  name="insurance_option_{{ $checkout->product->id }}"
                                  id="insurance_{{ $checkout->product->id }}_{{ $index }}"
                                  value="{{ $insurance->id }}"
                                  data-cost="{{ number_format($convertedInsuranceCost, 2, '.', '') }}"
                                  @if($insurance->id == $selected_insurance_id) checked @endif>
                                <label class="form-check-label d-none" for="insurance_{{ $checkout->product->id }}_{{ $index }}">
                                  <strong>{{ $insurance->insurance_title }}</strong>
                                </label>
                              </div>
                            </td>

                            <td><strong>{{ $insurance->insurance_title }}</strong></td>
                            <td>{{ $currencyLabel }} {{ number_format($convertedInsuranceCost, 2) }}</td>
                            <td><em>{{ $insurance->insurance_description }}</em></td>
                          </tr>
                          @endforeach
                        </tbody>
                      </table>
                    </form>
                  </div>
                  <button type="button" class="btn mt-2 remove-insurance" style="background: #055f83; color: white;box-shadow: 5px 5px 20px -10px #000000bf;font-size: 16px;font-weight: 700;padding: 8px 60px;">Remove Insurance</button>
                  @endif

                </div>







                <div class="summary-inner-note">

                  <h1>NOTE : Terms and conditions</h1>

                  <p>The order is placed when the deal requirement are met. If you change your mind for any reason at all before that you will not be changed for the deal. For full details refer to the Deal terms and conditions and Sumo terms and condtions</p>

                  <a href="{{route('checkout-payment-details')}}" id="continueBtn">Continue</a>

                </div>

              </div>

              <div class="price-procces-heading">

                <span>5</span>

                <h1>Payment Options</h1>

              </div>

            </div>

          </div>

          <div class="col-lg-4 col-md-6">

            <div class="price-detail">

              <h1>Price Details</h1>

              <div class="table-responsive">

                <table>

                  <tr>

                    <td>Deals</td>

                    <td>

                      @php

                      $toCurrency = Session()->all();
                      $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";
                      if ($d !== "USD" && $d !== "") {
                      $apiData = ExchangeRateHelper::getRateFromUSD($d);

                      // Extract the exchange rate from the API response
                      if (isset($apiData['conversion_rate'])) {
                      $exhangeRate = (float) $apiData['conversion_rate'];
                      if($d == $item->product->currency){
                      $convertedAmount = $data['total'] ; } else{
                      $convertedAmount = $data['total'] * $exhangeRate;
                      }


                      $pvalue = round($convertedAmount, 2);
                      echo $d . '&nbsp' . number_format($pvalue, 2);
                      } else {
                      echo "Error: Unable to fetch exchange rate.";
                      }
                      } else {
                      echo '$' . number_format($data['total'], 2);
                      }
                      @endphp


                    </td>

                  </tr>

                  <tr>
                    <td>Transport Cost</td>
                    <td>
                      @php

                      $toCurrency = Session()->all();
                      $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";
                      if ($d !== "USD" && $d !== "") {
                       $apiData = ExchangeRateHelper::getRateFromUSD($d);

                      if (isset($apiData['conversion_rate'])) {
                      $exhangeRate = (float) $apiData['conversion_rate'];


                      if ($d == $item->product->currency) {
                      $convertedAmount = $data['transport_cost_total'] ;
                      } else {
                      $convertedAmount = $data['transport_cost_total'] * $exhangeRate;
                      }


                      $pvalue = round($convertedAmount, 2);
                      echo $d . '&nbsp' . number_format($pvalue, 2);
                      } else {
                      echo "Error: Unable to fetch exchange rate.";
                      }
                      } else {
                      echo '$' . number_format($data['transport_cost_total'], 2);
                      }
                      @endphp
                    </td>
                  </tr>


                  <tr>
                    <td>Insurance Cost</td>
                    <td>
                      @php
                      $toCurrency = Session()->all();
                      $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";
                      if ($d !== "USD" && $d !== "") {
                       $apiData = ExchangeRateHelper::getRateFromUSD($d);

                      if (isset($apiData['conversion_rate'])) {
                      $exhangeRate = (float) $apiData['conversion_rate'];

                      if ($d == $item->product->currency) {
                      $convertedAmount = $data['insurance_cost_total'];
                      } else {
                      $convertedAmount = $data['insurance_cost_total'] * $exhangeRate;
                      }

                      $pvalue = round($convertedAmount, 2);
                      echo $d . '&nbsp' . number_format($pvalue, 2);
                      } else {
                      echo "Error: Unable to fetch exchange rate.";
                      }
                      } else {
                      echo '$' . number_format($data['insurance_cost_total'], 2);
                      }
                      @endphp
                    </td>
                  </tr>




                  <!--   <tr>

                    <td>Delivery Fee</td>

                    <td>{{$data['delivery'] >=0 ? 'Free' : number_format($data['delivery'],2)}}</td>

                  </tr>

                  <tr>

                    <td>Joing the deal/card check</td>

                    <td>
                      @php
                      $toCurrency = Session()->all();
                      $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";
                      if ($d !== "USD" && $d !== "") {
                      $baseUrl = env('EXCHANGE_RATE_API_BASE');
                      $apiUrl = "{$baseUrl}/pair/USD/{$d}";
                      $apiResponse = file_get_contents($apiUrl);
                      $apiData = json_decode($apiResponse, true);

                      // Extract the exchange rate from the API response
                      if (isset($apiData['conversion_rate'])) {
                      $exhangeRate = (float) $apiData['conversion_rate'];
                      if($d == $item->product->currency){
                      $convertedAmount = $data['card_check'] ; }
                      else {
                      $convertedAmount = $data['card_check'] * $exhangeRate;
                      }

                      $pvalue = round($convertedAmount, 2);
                      echo $d . '&nbsp' . number_format($pvalue, 2);
                      } else {
                      echo "Error: Unable to fetch exchange rate.";
                      }
                      } else {
                      echo '$' . number_format($data['card_check'], 2);
                      }
                      @endphp

                    </td>

                  </tr> -->

                  <tr>

                    <td>Total</td>

                    <td>

                      @php
                      $toCurrency = Session()->all();
                      $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";
                      if ($d !== "USD" && $d !== "") {
                       $apiData = ExchangeRateHelper::getRateFromUSD($d);

                      // Extract the exchange rate from the API response
                      if (isset($apiData['conversion_rate'])) {
                      $exhangeRate = (float) $apiData['conversion_rate'];
                      if($d == $item->product->currency){
                      $convertedAmount = $data['Gtotal'] ; } else {
                      $convertedAmount = $data['Gtotal'] * $exhangeRate;
                      }

                      $pvalue = round($convertedAmount, 2);
                      echo $d . '&nbsp' . number_format($pvalue, 2);
                      } else {
                      echo "Error: Unable to fetch exchange rate.";
                      }
                      } else {
                      echo '$' . number_format($data['Gtotal'], 2);
                      }
                      @endphp



                    </td>

                  </tr>

                </table>

              </div>

              <div class="bill-btn">

                <label>Broker Paid when Triggered <b>(


                    @php
                    $toCurrency = Session()->all();
                    $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";
                    if ($d !== "USD" && $d !== "") {
                     $apiData = ExchangeRateHelper::getRateFromUSD($d);

                    if (isset($apiData['conversion_rate'])) {
                    $exhangeRate = (float) $apiData['conversion_rate'];
                    if($d == $item->product->currency){
                    $convertedAmount = $data['bill_now_total'] ; } else {
                    $convertedAmount = $data['bill_now_total'] * $exhangeRate;
                    }

                    $pvalue = round($convertedAmount, 2);
                    echo $d . '&nbsp' . number_format($pvalue, 2);
                    } else {
                    echo "Error: Unable to fetch exchange rate.";
                    }
                    } else {
                    echo '$' . number_format($data['bill_now_total'], 2);
                    }
                    @endphp


                    )</b></label>

                <label>Broker Paid on Fulfilment <b>(

                    @php
                    $toCurrency = Session()->all();
                    $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";
                    if ($d !== "USD" && $d !== "") {
                     $apiData = ExchangeRateHelper::getRateFromUSD($d);

                    if (isset($apiData['conversion_rate'])) {
                    $exhangeRate = (float) $apiData['conversion_rate'];
                    if($d == $item->product->currency){
                    $convertedAmount = $data['bill_later_total'] ; } else {
                    $convertedAmount = $data['bill_later_total'] * $exhangeRate;
                    }
                    $pvalue = round($convertedAmount, 2);
                    echo $d . '&nbsp' . number_format($pvalue, 2);
                    } else {
                    echo "Error: Unable to fetch exchange rate.";
                    }
                    } else {
                    echo '$' . number_format($data['bill_later_total'], 2);
                    }
                    @endphp


                    )</b></label>

              </div>


              <div class="price-detail-botm">

                <a href="javascript:void(0);" data-toggle="modal" data-target="#card-charged-popup" data-dismiss="modal"><u>When will my card be charged?</u></a>

                <button type="button" disabled>Register Deal</button>

                <!-- <button type="button" data-toggle="modal" data-target="#confirm-payment-popup" data-dismiss="modal">Register Deal</button> -->

              </div>

            </div>

          </div>

        </div>

      </div>

    </div>

    <!-- Market-Place-Section -->

  </main>

  <!-- Main-Section -->

  <!-- Footer-Section -->



  <!-- Footer-Section -->



  </div>

  </div>



  <!-- Card-Charged-Popup -->

  <div class="modal-box">

    <div class="modal fade" id="card-charged-popup" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">

      <div class="share-detail-pop">

        <div class="modal-dialog" role="document">

          <div class="modal-content">

            <button type="button" class="close bg-transparent text-dark" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>

            <div class="modal-body">

              <div class="share-detail-wrap">

                <div class="share-detail-heading">

                  <!-- <img src="images/check.png" alt=""> -->

                  <h1>When will my card be charged?</h1>
                  <p>Upon registering your interest we will Verify the credit available on your card. The product charge will only be applied after enough buyers join the deal. The specific amounts given to the Broker when the deal is triggered are stipulated on the product's advent page, ranging from 0% to 100% at triggered*, with the remainder paid upon fulfillment*.</p>
                  <p class="mb-1"><b>Refer to T&C and contract for exact details:</b></p>
                  <p class="mb-1"><b>•</b> Triggered: Minimum sales reached to start the deal.</p>
                  <p><b>•</b> Fulfillment: Deal terms in the advert have been fulfiled</p>

                </div>

              </div>

            </div>

          </div>

        </div>

      </div>

    </div>

  </div>

  <!-- Card-Charged-Popup -->

  <!-- Confirm-Payment-Popup -->

  <div class="modal-box">

    <div class="modal fade" id="confirm-payment-popup" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">

      <div class="share-detail-pop">

        <div class="modal-dialog" role="document">

          <div class="modal-content">

            <button type="button" class="close bg-transparent text-dark" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>

            <div class="modal-body">

              <div class="share-detail-wrap">

                <div class="share-detail-heading">

                  <img src="frontend/images/check.png" alt="">

                  <h1>Confirm Payment</h1>

                  <p>We will take your card on file, hold credit limit when deal is fully committed and transact your card.</p>

                  <form action="">

                    <label for="" class="share-detail-lbl-check">

                      <input type="checkbox">

                      <p>I have read and agree to the website <a href="terms-and-conditions.html"><u>terms and conditions</u></a></p>

                    </label>

                    <input type="button" value="OK" class="share-detail-btn" data-toggle="modal" data-target="#confirm-payment-suc-popup" data-dismiss="modal">

                  </form>

                </div>

              </div>

            </div>

          </div>

        </div>

      </div>

    </div>

  </div>

  <!-- Confirm-Payment-Popup -->

  <!-- Confirm-Payment-Suc-Popup -->

  <div class="modal-box">

    <div class="modal fade" id="confirm-payment-suc-popup" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">

      <div class="share-detail-pop">

        <div class="modal-dialog" role="document">

          <div class="modal-content">

            <button type="button" class="close bg-transparent text-dark" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>

            <div class="modal-body">

              <div class="share-detail-wrap">

                <div class="share-detail-heading">

                  <img src="images/check.png" alt="">

                  <h1>Success</h1>

                  <p>You are committed to this deal successfully.</p>

                  <form action="">

                    <input type="button" value="OK" class="share-detail-btn" data-toggle="modal" data-target="#rating-popup" data-dismiss="modal">

                  </form>

                </div>

              </div>

            </div>

          </div>

        </div>

      </div>

    </div>

  </div>

  <!-- Confirm-Payment-Suc-Popup -->

  <!-- Rating-Popup -->

  <div class="modal-box">

    <div class="modal fade" id="rating-popup" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">

      <div class="share-detail-pop">

        <div class="modal-dialog" role="document">

          <div class="modal-content">

            <button type="button" class="close bg-transparent text-dark" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>

            <div class="modal-body">

              <div class="share-detail-wrap">

                <div class="share-detail-heading">

                  <h1>Rate your Experience on Sumo</h1>

                  <form action="">

                    <div class="full-stars-example-two">

                      <h4>Lorem Ipsum</h4>

                      <div class="rating-group">

                        <input disabled checked class="rating__input rating__input--none" name="rating1" id="rating1-none" value="0" type="radio">

                        <label aria-label="1 star" class="rating__label" for="rating1-1"><img class="rating__icon rating__icon--star" src="images/y-star-rating.png"></label>

                        <input class="rating__input" name="rating1" id="rating1-1" value="1" type="radio">

                        <label aria-label="2 stars" class="rating__label" for="rating1-2"><img class="rating__icon rating__icon--star" src="images/y-star-rating.png"></label>

                        <input class="rating__input" name="rating1" id="rating1-2" value="2" type="radio">

                        <label aria-label="3 stars" class="rating__label" for="rating1-3"><img class="rating__icon rating__icon--star" src="images/y-star-rating.png"></label>

                        <input class="rating__input" name="rating1" id="rating1-3" value="3" type="radio">

                        <label aria-label="4 stars" class="rating__label" for="rating1-4"><img class="rating__icon rating__icon--star" src="images/y-star-rating.png"></label>

                        <input class="rating__input" name="rating1" id="rating1-4" value="4" type="radio">

                        <label aria-label="5 stars" class="rating__label" for="rating1-5"><img class="rating__icon rating__icon--star" src="images/y-star-rating.png"></label>

                        <input class="rating__input" name="rating1" id="rating1-5" value="5" type="radio">

                      </div>

                    </div>

                    <div class="full-stars-example-two">

                      <h4>Lorem Ipsum</h4>

                      <div class="rating-group">

                        <input disabled checked class="rating__input rating__input--none" name="rating2" id="rating2-none" value="0" type="radio">

                        <label aria-label="1 star" class="rating__label" for="rating2-1"><img class="rating__icon rating__icon--star" src="images/y-star-rating.png"></label>

                        <input class="rating__input" name="rating2" id="rating2-1" value="1" type="radio">

                        <label aria-label="2 stars" class="rating__label" for="rating2-2"><img class="rating__icon rating__icon--star" src="images/y-star-rating.png"></label>

                        <input class="rating__input" name="rating2" id="rating2-2" value="2" type="radio">

                        <label aria-label="3 stars" class="rating__label" for="rating2-3"><img class="rating__icon rating__icon--star" src="images/y-star-rating.png"></label>

                        <input class="rating__input" name="rating2" id="rating2-3" value="3" type="radio">

                        <label aria-label="4 stars" class="rating__label" for="rating2-4"><img class="rating__icon rating__icon--star" src="images/y-star-rating.png"></label>

                        <input class="rating__input" name="rating2" id="rating2-4" value="4" type="radio">

                        <label aria-label="5 stars" class="rating__label" for="rating2-5"><img class="rating__icon rating__icon--star" src="images/y-star-rating.png"></label>

                        <input class="rating__input" name="rating2" id="rating2-5" value="5" type="radio">

                      </div>

                    </div>

                    <div class="full-stars-example-two">

                      <h4>Lorem Ipsum</h4>

                      <div class="rating-group">

                        <input disabled checked class="rating__input rating__input--none" name="rating3" id="rating3-none" value="0" type="radio">

                        <label aria-label="1 star" class="rating__label" for="rating3-1"><img class="rating__icon rating__icon--star" src="images/y-star-rating.png"></label>

                        <input class="rating__input" name="rating3" id="rating3-1" value="1" type="radio">

                        <label aria-label="2 stars" class="rating__label" for="rating3-2"><img class="rating__icon rating__icon--star" src="images/y-star-rating.png"></label>

                        <input class="rating__input" name="rating3" id="rating3-2" value="2" type="radio">

                        <label aria-label="3 stars" class="rating__label" for="rating3-3"><img class="rating__icon rating__icon--star" src="images/y-star-rating.png"></label>

                        <input class="rating__input" name="rating3" id="rating3-3" value="3" type="radio">

                        <label aria-label="4 stars" class="rating__label" for="rating3-4"><img class="rating__icon rating__icon--star" src="images/y-star-rating.png"></label>

                        <input class="rating__input" name="rating3" id="rating3-4" value="4" type="radio">

                        <label aria-label="5 stars" class="rating__label" for="rating3-5"><img class="rating__icon rating__icon--star" src="images/y-star-rating.png"></label>

                        <input class="rating__input" name="rating3" id="rating3-5" value="5" type="radio">

                      </div>

                    </div>

                    <div class="full-stars-example-two">

                      <h4>Lorem Ipsum</h4>

                      <div class="rating-group">

                        <input disabled checked class="rating__input rating__input--none" name="rating4" id="rating4-none" value="0" type="radio">

                        <label aria-label="1 star" class="rating__label" for="rating4-1"><img class="rating__icon rating__icon--star" src="images/y-star-rating.png"></label>

                        <input class="rating__input" name="rating4" id="rating4-1" value="1" type="radio">

                        <label aria-label="2 stars" class="rating__label" for="rating4-2"><img class="rating__icon rating__icon--star" src="images/y-star-rating.png"></label>

                        <input class="rating__input" name="rating4" id="rating4-2" value="2" type="radio">

                        <label aria-label="3 stars" class="rating__label" for="rating4-3"><img class="rating__icon rating__icon--star" src="images/y-star-rating.png"></label>

                        <input class="rating__input" name="rating4" id="rating4-3" value="3" type="radio">

                        <label aria-label="4 stars" class="rating__label" for="rating4-4"><img class="rating__icon rating__icon--star" src="images/y-star-rating.png"></label>

                        <input class="rating__input" name="rating4" id="rating4-4" value="4" type="radio">

                        <label aria-label="5 stars" class="rating__label" for="rating4-5"><img class="rating__icon rating__icon--star" src="images/y-star-rating.png"></label>

                        <input class="rating__input" name="rating4" id="rating4-5" value="5" type="radio">

                      </div>

                    </div>

                    <textarea placeholder="Description"></textarea>

                    <input type="button" value="Submit" class="share-detail-btn" data-toggle="modal" data-target="" data-dismiss="modal">

                  </form>

                </div>

              </div>

            </div>

          </div>

        </div>

      </div>

    </div>

  </div>

  <!-- Confirmation Modal -->
  <!-- Confirmation Modal -->
  <div class="modal fade" id="confirmInsuranceOnlyModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-dialog custom-top-centered" style="max-width: 50vw;">
      <div class="modal-content">

        <!-- Modal Header with warning background -->
        <div class="modal-header bg-warning">
          <h5 class="modal-title" id="confirmModalLabel">Confirmation Required</h5>
          <button type="button" class="btn-close custom-close-btn" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>

        <!-- Modal Body -->
        <div class="modal-body">
          You have selected insurance without selecting a transport option. Do you agree to continue?
        </div>

        <!-- Modal Footer -->
        <div class="modal-footer">
          <a href="{{ route('checkout-payment-details') }}" class="btn btn-primary" id="confirmAgreeBtn" style="background: #055f83;">
            Yes, Agree and Continue
          </a>
        </div>

      </div>
    </div>
  </div>



  @include('frontend.include.footer')
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const continueBtn = document.getElementById('continueBtn');
      const confirmAgreeBtn = document.getElementById('confirmAgreeBtn');
      const insuranceRadios = document.querySelectorAll('.insurance-radio');

      // Create a persistent modal instance once
      const confirmModalEl = document.getElementById('confirmInsuranceOnlyModal');
      const confirmModal = new bootstrap.Modal(confirmModalEl);

      // Show modal
      function showConfirmationModal() {
        confirmModal.show();
      }

      // Check and show modal if required on reload
      const transportSelected = document.querySelector('.transport-radio:checked');
      const insuranceSelected = document.querySelector('.insurance-radio:checked');
      const shouldShowPopup = localStorage.getItem('showInsurancePopup') === '1';

      if (shouldShowPopup) {
        if (insuranceSelected && !transportSelected) {
          showConfirmationModal();
        }
        localStorage.removeItem('showInsurancePopup');
      }

      // Handle Continue button click
      if (continueBtn) {
        continueBtn.addEventListener('click', function(e) {
          e.preventDefault();

          const transportSelected = document.querySelector('.transport-radio:checked');
          const insuranceSelected = document.querySelector('.insurance-radio:checked');

          if (!transportSelected && insuranceSelected) {
            showConfirmationModal();
          } else {
            window.location.href = continueBtn.href;
          }
        });
      }

      // Handle change on insurance selection
      insuranceRadios.forEach(function(radio) {
        radio.addEventListener('change', function() {
          const transportSelected = document.querySelector('.transport-radio:checked');

          // Save popup flag and reload (popup will auto-show after reload)
          if (!transportSelected) {
            localStorage.setItem('showInsurancePopup', '1');
          }
        });
      });
    });
  </script>





  <script>
    $(document).ready(() => {

      $('.loading').hide();

    })

    function increase(e) {

      let qty = $('#number_' + e).val();

      let newqty = parseInt(qty) + 1;

      $('#number_' + e).val(newqty);

      $('.loading').show();



      // ===========================================================================

      $.ajax({

        // cache: false,

        url: base_url + `CartItemQty/${e}/${newqty}`,

        type: 'get',

        dataType: 'json',

        // data: fd,//form.serialize()

        processData: false,

        contentType: false,

        success: function(res) {

          console.log('res', res);

          // $('.loading').hide();

          if (res.status == 200)

          {

            location.reload();

          } else {

            $.each(res.errors, function(field_name, error) {

              toastr.error(error);

            });
            setTimeout(() => {
              window.location.reload()
            }, 3000)

          }

        },

        error: function(result) {

          alert(result);

        }

      });

      // ===========================================================================





    }

    function decrease(e) {

      let qty = $('#number_' + e).val();

      if (qty >= 2) {

        let newqty = parseInt(qty) - 1;

        $('#number_' + e).val(newqty);

        $('.loading').show();



        // ===========================================================================

        $.ajax({

          // cache: false,

          url: base_url + `CartItemQty/${e}/${newqty}`,

          type: 'get',

          dataType: 'json',

          // data: fd,//form.serialize()

          processData: false,

          contentType: false,

          success: function(res) {

            console.log('res', res);

            // $('.loading').hide();

            if (res.status == 200)

            {

              location.reload();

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

    }



    function handelChange(e) {

      let qty = $('#number_' + e).val();

      if (qty <= 0) {

        $('#number_' + e).val(1);

        qty = 1;

      }

      if (qty >= 1)

      {

        $('.loading').show();

        // ===========================================================================

        $.ajax({

          // cache: false,

          url: base_url + `CartItemQty/${e}/${qty}`,

          type: 'get',

          dataType: 'json',

          // data: fd,//form.serialize()

          processData: false,

          contentType: false,

          success: function(res) {

            console.log('res', res);

            // $('.loading').hide();

            if (res.status == 200)

            {

              location.reload();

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

    }

    function handelRemove(e) {

      let qty = $('#number_' + e).val();

      $('.loading').show();

      // ===========================================================================

      $.ajax({

        // cache: false,

        url: base_url + `CartItemRemove/${e}`,

        type: 'get',

        dataType: 'json',

        // data: fd,//form.serialize()

        processData: false,

        contentType: false,

        success: function(res) {

          console.log('res', res);

          // $('.loading').hide();

          if (res.status == 200)

          {

            toastr.success('card item removed');

            location.reload();

          } else {

            $.each(res.errors, function(field_name, error) {

              toastr.error(error);

              $('.loading').hide();

            });

          }

        },

        error: function(result) {

          alert(result);

        }

      });



    }
  </script>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const finalTotalElement = document.getElementById('finalTotal');
      let baseTotal = parseFloat(finalTotalElement.dataset.baseTotal || 0);
      let selectedTransportCosts = {};
      let selectedTransportData = {};

      function showLoader() {
        $('.loading').show();
      }

      function hideLoader() {
        $('.loading').hide();
      }

      function updateFinalTotal() {
        let totalTransportCost = Object.values(selectedTransportCosts).reduce((sum, val) => sum + val, 0);
        let updatedTotal = baseTotal + totalTransportCost;
        finalTotalElement.textContent = updatedTotal.toFixed(2);
      }

      function updateTransportInDatabase(transportId, transportTitle, transportCost) {
        $.ajax({
          url: "{{ route('update-transport-total') }}",
          type: "POST",
          data: {
            _token: "{{ csrf_token() }}",
            transport_id: transportId,
            transport_title: transportTitle,
            transport_cost: transportCost
          },
          success: function(response) {
            console.log("Transport data updated successfully");
            location.reload();
          },
          error: function(xhr, status, error) {
            console.error("Error updating transport data: ", error);
          }
        });
      }

      function removeTransportFromDatabase() {
        $.ajax({
          url: "{{ route('remove-transport') }}",
          type: "POST",
          data: {
            _token: "{{ csrf_token() }}",
            transport_id: "{{ $selected_transport_id }}"
          },
          success: function(response) {
            console.log("Transport removed successfully");
            location.reload();
          },
          error: function(xhr, status, error) {
            console.error("Error removing transport data: ", error);
            hideLoader();
          }
        });
      }

      document.querySelector('.transport').addEventListener('change', function(e) {
        if (e.target && e.target.classList.contains('transport-radio')) {
          $('.loading').show(); // Show loader immediately

          setTimeout(function() {
            const radio = e.target;
            const productId = radio.name.split('_')[2];
            const transportCost = parseFloat(radio.dataset.cost || 0);
            const transportId = radio.value;
            const transportTitle = radio.nextElementSibling.querySelector('strong').textContent;

            selectedTransportCosts[productId] = transportCost;
            selectedTransportData[productId] = {
              transportId,
              transportTitle,
              transportCost
            };

            updateFinalTotal();
            updateTransportInDatabase(transportId, transportTitle, transportCost);
          }, 0); // Defer execution so loader can render first
        }
      });


      const removeBtn = document.querySelector('.remove-transport');
      if (removeBtn) {
        removeBtn.addEventListener('click', function() {
          showLoader();
          document.querySelectorAll('.transport-radio:checked').forEach(r => r.checked = false);
          selectedTransportCosts = {};
          updateFinalTotal();
          removeTransportFromDatabase();
        });
      }
    });
  </script>



  <script>
    document.addEventListener('DOMContentLoaded', function() {
      let selectedInsuranceCost = 0;

      function showinsuranceLoader() {
        $('.loading').show();
      }

      function hideinsuranceLoader() {
        $('.loading').hide();
      }

      function updateInsuranceInDatabase(insuranceId, insuranceTitle, insuranceCost) {
        $.ajax({
          url: "{{ route('update-insurance-total') }}", // Create this endpoint like `update-transport-total`
          type: "POST",
          data: {
            _token: "{{ csrf_token() }}",
            insurance_id: insuranceId,
            insurance_title: insuranceTitle,
            insurance_cost: insuranceCost
          },
          success: function(response) {
            console.log("Insurance data updated successfully");
            location.reload();
          },
          error: function(xhr, status, error) {
            console.error("Error updating insurance data: ", error);
            hideinsuranceLoader();
          }
        });
      }

      function removeInsuranceFromDatabase() {
        $.ajax({
          url: "{{ route('remove-insurance') }}",
          type: "POST",
          data: {
            _token: "{{ csrf_token() }}",
            insurance_id: "{{ $selected_insurance_id }}"
          },
          success: function(response) {
            console.log("Insurance removed successfully");
            localStorage.setItem('showInsurancePopup', '1');
            window.location.reload();
          },
          error: function(xhr, status, error) {
            console.error("Error removing insurance data: ", error);
          }
        });
      }

      document.querySelector('.insurance').addEventListener('change', function(e) {
        if (e.target && e.target.classList.contains('insurance-radio')) {
          $('.loading').show();
          const radio = e.target;
          const insuranceCost = parseFloat(radio.dataset.cost || 0);
          const insuranceId = radio.value;
          const insuranceTitle = radio.nextElementSibling.querySelector('strong').textContent;

          selectedInsuranceCost = insuranceCost;
          updateInsuranceInDatabase(insuranceId, insuranceTitle, insuranceCost);
        }
      });

      const removeBtn = document.querySelector('.remove-insurance');
      if (removeBtn) {
        removeBtn.addEventListener('click', function() {
          showinsuranceLoader();
          document.querySelectorAll('.insurance-radio:checked').forEach(r => r.checked = false);
          removeInsuranceFromDatabase();
        });
      }
    });
  </script>



  <style>
    .custom-top-centered {
      margin: 2rem auto;
    }

    .custom-close-btn {
      background: transparent;
      border: none;
      font-size: 1.5rem;
      font-weight: bold;
      color: #000;
      position: absolute;
      top: 10px;
      right: 15px;
      z-index: 1051;
      cursor: pointer;
    }

    .custom-close-btn:hover {
      color: #055f83;
      /* Bootstrap red for hover */
    }

    @media (max-width: 768px) {
      .custom-top-centered {
        max-width: 90vw !important;

      }
    }
  </style>

</body>

</html>