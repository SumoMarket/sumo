<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, user-scalable=no">
  <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
  <title>Cart | SUMO</title>
  @include('frontend.include.head')
  <!-- CSS -->
</head>

<body>

  <div class="loading-card" style="display: none;"></div>


  <!-- Header-Section -->
  @include('frontend.include.header')
  @include('frontend.include.tost')
  @include('frontend.include.loding')
  <!-- Header-Section -->
  <!-- Main-Section -->
  <main>
    <!-- Market-Place-Section -->
    <form id="getpaymentform" method="post">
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
                <div class="price-procces-heading">
                  <span>4</span>
                  <h1>Summary <br>
                    <p>{{$total_qty}} Item</p>
                  </h1>
                  <a href="{{route('summary-price-details')}}">CHANGE</a>
                </div>
                <div class="price-procces-heading active">
                  <span>5</span>
                  <h1>Payment Options</h1>
                </div>
                <div class="price-procces-inner">
                  <div class="card-wrap">
                    <!-- 1 -->
                    @forelse ($credit_cards as $cards)
                    <div class="add-card">
                      <input type="radio" id="card{{$cards->id}}" class="card_intent" name="card" value="{{$cards->id}}" {{$cards->selected==1 ? 'checked' : '' }}>
                      <a href="javascript:void(0);"><i class="fal fa-times" onclick="card_delete('{{$cards->id}}')"></i></a>
                      <label for="" class="card-inner-top">
                        <input type="text" value="**** **** ****  {{$cards->card_number}}" disabled>
                      </label>
                      <p>CARD HOLDER <span>VALID THRU</span></p>
                      <label for="" class="card-inner-bottom">
                        <input type="text" value="{{$cards->card_holder}}">
                        <input type="text" value="**/**">
                      </label>
                    </div>
                    @empty
                    card not found...!
                    @endforelse
                    {{--<div class="add-card">
									<a href="javascript:void(0);"><i class="fal fa-times"></i></a>
									<label for="" class="card-inner-top">
										<input type="text" value="**** **** ****  4444">
									</label>
									<p>CARD HOLDER <span>VALID THRU</span></p>
									<label for="" class="card-inner-bottom">
										<input type="text" value="Berry Andersony">
										<input type="text" value="02/24">
									</label>
                  <input type="radio" id="card1" name="card" value="1" checked>
								</div>
								<!-- 2 -->
								<div class="add-card">
									<a href="javascript:void(0);"><i class="fal fa-times"></i></a>
									<label for="" class="card-inner-top">
										<input type="text" value="**** **** ****  4444">
									</label>
									<p>CARD HOLDER <span>VALID THRU</span></p>
									<label for="" class="card-inner-bottom">
										<input type="text" value="Berry Andersony">
										<input type="text" value="02/24">
									</label>
                  <input type="radio" id="card2" name="card" value="2">
								</div>
								<!-- 3 -->
								<div class="add-card">
									<a href="javascript:void(0);"><i class="fal fa-times"></i></a>
									<label for="" class="card-inner-top">
										<input type="text" value="**** **** ****  4444">
									</label>
									<p>CARD HOLDER <span>VALID THRU</span></p>
									<label for="" class="card-inner-bottom">
										<input type="text" value="Berry Andersony">
										<input type="text" value="02/24">
									</label>
                  <input type="radio" id="card3" name="card" value="3">
								</div>--}}
                  </div>
                  <!-- <div class="card-payment">
                      <div class="card-inner">
                        <a href="javascript:void(0);"><i class="fal fa-times"></i></a>
                        <img src="frontend/images/card.png" alt="">
                      </div>
                      <div class="card-inner">
                        <a href="javascript:void(0);"><i class="fal fa-times"></i></a>
                        <img src="frontend/images/card.png" alt="">
                      </div>
                      <div class="card-inner">
                        <a href="javascript:void(0);"><i class="fal fa-times"></i></a>
                        <img src="frontend/images/card.png" alt="">
                      </div>
                    </div> -->
                  <div class="card-pay-btn">
                    <a href="javascript:void(0);" data-toggle="modal" data-target="#add-bank">Add Card <i class="fal fa-plus"></i></a>
                    <!-- <a href="javascript:void(0);">Continue</a> -->
                  </div>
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

                        // Retrieve the currency from the session
                        $toCurrency = Session()->all();
                        $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";

                        // If the selected currency is not USD, perform currency conversion
                        if ($d !== "USD" && $d !== "") {
                         $apiData = ExchangeRateHelper::getRateFromUSD($d);

                        // Check if API response contains the conversion rate
                        if (isset($apiData['conversion_rate'])) {
                        $exchangeRate = (float) $apiData['conversion_rate'];
                        // Convert the amount
                        if($d == $data['currency']) {
                        $convertedAmount = $data['total'] ;
                        } else {
                        $convertedAmount = $data['total'] * $exchangeRate;
                        }


                        $pvalue = round($convertedAmount, 2);
                        echo $d . '&nbsp;' . number_format($pvalue, 2);
                        } else {
                        // Handle the case where the conversion rate is not available
                        echo "Error retrieving exchange rate.";
                        }
                        } else {
                        // If the selected currency is USD, display the amount in USD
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

                        if($d == $data['currency']) {
                        $convertedAmount = $data['transport_cost_total'] ; } else {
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

                        if($d == $data['currency']) {
                        $convertedAmount = $data['insurance_cost_total'] ; } else {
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















                    <!--      <tr>
                      <td>Delivery Fee</td>
                      <td>{{$data['delivery'] >=0 ? 'Free' : number_format($data['delivery'],2)}}</td>
                    </tr>
                    <tr>
                      <td>Joing the deal/card check</td>
                      <td>
                        @php
                        // Retrieve the selected currency from session
                        $toCurrency = Session()->all();
                        $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";

                        // If the selected currency is not USD, use the Exchange Rate API for conversion
                        if ($d !== "USD" && $d !== "") {
                        $baseUrl = env('EXCHANGE_RATE_API_BASE');
                        $apiUrl = "{$baseUrl}/pair/USD/{$d}";

                        // Fetch the exchange rate data
                        $apiResponse = file_get_contents($apiUrl);
                        $apiData = json_decode($apiResponse, true);

                        // Check if API response contains the conversion rate
                        if (isset($apiData['conversion_rate'])) {
                        $exchangeRate = (float) $apiData['conversion_rate'];
                        // Calculate the converted amount
                        if($d == $data['currency']) {
                        $convertedAmount = $data['card_check'] ;
                        } else {
                        $convertedAmount = $data['card_check'] * $exchangeRate;
                        }


                        $pvalue = round($convertedAmount, 2);
                        echo $d . '&nbsp;' . number_format($pvalue, 2);
                        } else {
                        // Handle case where exchange rate could not be fetched
                        echo "Error retrieving exchange rate.";
                        }
                        } else {
                        // If the currency is USD, display the amount in USD
                        echo '$' . number_format($data['card_check'], 2);
                        }
                        @endphp

                      </td>
                    </tr> -->
                    <tr>
                      <td>Total</td>
                      <td>
                        @php
                        // Retrieve the selected currency from the session
                        $toCurrency = Session()->all();
                        $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";

                        // If the selected currency is not USD, use the Exchange Rate API to get the conversion rate
                        if ($d !== "USD" && $d !== "") {
                         $apiData = ExchangeRateHelper::getRateFromUSD($d);

                        // Check if the conversion rate exists in the API response
                        if (isset($apiData['conversion_rate'])) {
                        $exchangeRate = (float) $apiData['conversion_rate'];
                        // Calculate the converted amount using the exchange rate
                        if($d == $data['currency']) {
                        $convertedAmount = $data['Gtotal'] ;
                        } else {
                        $convertedAmount = $data['Gtotal'] * $exchangeRate;
                        }


                        $pvalue = round($convertedAmount, 2);

                        // Display the converted amount in the selected currency
                        echo $d . '&nbsp;' . number_format($pvalue, 2);
                        } else {
                        // Handle case where the conversion rate is not available from the API
                        echo "Error retrieving exchange rate.";
                        }
                        } else {
                        // If the currency is USD, display the amount in USD without conversion
                        echo '$' . number_format($data['Gtotal'], 2);
                        }
                        @endphp


                      </td>
                    </tr>
                  </table>
                </div>

                <div class="bill-btn">
                  <input type="radio" id="billed1" name="billed" value="now" checked>
                  <label class="bill-btn-lbl" for="billed1">
                    Broker Paid when Triggered <b>(
                      @php
                      // Retrieve the selected currency from the session
                      $toCurrency = Session()->all();
                      $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";

                      // If the selected currency is not USD, use the Exchange Rate API for conversion
                      if ($d !== "USD" && $d !== "") {
                       $apiData = ExchangeRateHelper::getRateFromUSD($d);

                      // Check if the conversion rate exists in the API response
                      if (isset($apiData['conversion_rate'])) {
                      $exchangeRate = (float) $apiData['conversion_rate'];
                      // Calculate the converted amount using the exchange rate
                      if($d == $data['currency']) {
                      $convertedAmount = $data['bill_now_total'] ;
                      } else {
                      $convertedAmount = $data['bill_now_total'] * $exchangeRate;
                      }

                      $pvalue = round($convertedAmount, 2);

                      // Display the converted amount in the selected currency
                      echo $d . '&nbsp;' . number_format($pvalue, 2);
                      } else {
                      // Handle case where the conversion rate is not available from the API
                      echo "Error retrieving exchange rate.";
                      }
                      } else {
                      // If the currency is USD, display the amount in USD without conversion
                      echo '$' . number_format($data['bill_now_total'], 2);
                      }
                      @endphp


                      )</b>
                  </label>
                  <input type="radio" id="billed2" name="billed" value="latter">
                  <label class="bill-btn-lbl" for="billed2">
                    Broker Paid on Fulfilment <b>(


                      @php
                      // Retrieve the selected currency from the session
                      $toCurrency = Session()->all();
                      $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";

                      // If the selected currency is not USD, use the Exchange Rate API to get the conversion rate
                      if ($d !== "USD" && $d !== "") {
                       $apiData = ExchangeRateHelper::getRateFromUSD($d);

                      // Check if the conversion rate exists in the API response
                      if (isset($apiData['conversion_rate'])) {
                      $exchangeRate = (float) $apiData['conversion_rate'];
                      // Calculate the converted amount using the exchange rate
                      if($d == $data['currency']) { $convertedAmount = $data['bill_later_total'] ;
                      } else {
                      $convertedAmount = $data['bill_later_total'] * $exchangeRate;
                      }


                      $pvalue = round($convertedAmount, 2);

                      // Display the converted amount in the selected currency
                      echo $d . '&nbsp;' . number_format($pvalue, 2);
                      } else {
                      // Handle case where the conversion rate is not available from the API
                      echo "Error retrieving exchange rate.";
                      }
                      } else {
                      // If the currency is USD, display the amount in USD without conversion
                      echo '$' . number_format($data['bill_later_total'], 2);
                      }
                      @endphp

                      )</b>
                  </label>
                </div>

                <div class="price-detail-botm">
                  <a href="javascript:void(0);" data-toggle="modal" data-target="#card-charged-popup" data-dismiss="modal"><u>When will my card be charged?</u></a>
                  <button type="button" onclick="conform_payment()" id="paymentCheckButton">Register Deal</button>
                  <p id="feedbackMessage" style="display:none;">Please wait...</p>

                  <!-- <button type="button" data-toggle="modal"   data-target="#confirm-payment-popup" data-dismiss="modal">Register Deal</button> -->
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Market-Place-Section -->
    </form>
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
                  <h1>Confirm payment</h1>
                  <p>Funds are secured until deal is triggered, when you are charge as defined in the Deal</p>
                  <form action="">
                    <label for="" class="share-detail-lbl-check">
                      <input type="checkbox" required id="accept_terms_and_condition">
                      <p>I have read and agree to the website <a href="{{route('terms-and-conditions')}}" target="_blank"><u>terms and conditions</u></a></p>
                    </label>
                    <!-- <input type="button" value="OK" class="share-detail-btn" data-toggle="modal" data-target="#confirm-payment-suc-popup" data-dismiss="modal"> -->
                    <input type="button" onclick="handelSubmit()" value="OK" class="share-detail-btn">
                    <!-- <input type="button" onclick="handelSubmit()" value="OK" data-toggle="modal" data-target="#confirm-payment-suc-popup" data-dismiss="modal" class="share-detail-btn"> -->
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
  <div class="modal-box">
    <div class="modal fade" id="confirm-payment-popup1" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
      <div class="share-detail-pop">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <!-- <button type="button" class="close bg-transparent text-dark" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button> -->
            <button type="button" class="close bg-transparent text-dark"><span aria-hidden="true" onclick="validation_failed_pop()">×</span></button>
            <div class="modal-body">
              <div class="share-detail-wrap">
                <div class="share-detail-heading">
                  <img src="frontend/images/check.png" alt="">
                  <h1>Confirm Payment card</h1>
                  <p>Funds are secured until deal is triggered, at that time you are charge as defined in the Deal.</p>
                  <form action="" class="card-added-succ">
                    <label for="" class="share-detail-lbl-check">
                      <input type="checkbox" id="accept_terms_and_condition1">
                      <p>I have read and agree to the website <a href="{{route('terms-and-conditions')}}" target="_blank"><u>terms and conditions</u></a></p>
                    </label>
                    <!-- <input type="button" value="OK" class="share-detail-btn" data-toggle="modal" data-target="#confirm-payment-suc-popup" data-dismiss="modal"> -->
                    <input type="button" onclick="successPopOk1()" value="OK" class="share-detail-btn">
                    <span id="processing-text" style="display: none;">Processing...</span>
                    <!-- <input type="button" onclick="handelSubmit()" value="OK" data-toggle="modal" data-target="#confirm-payment-suc-popup" data-dismiss="modal" class="share-detail-btn"> -->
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
            <!-- <button type="button" class="close bg-transparent text-dark" data-dismiss="modal"  aria-label="Close"><span -->
            <button type="button" class="close bg-transparent text-dark" onclick="handelClosed()"><span aria-hidden="true">×</span></button>
            <div class="modal-body">
              <div class="share-detail-wrap">
                <div class="share-detail-heading">
                  <img src="frontend/images/check.png" alt="">
                  <h1>Success</h1>
                  <p>You are committed to this deal successfully.</p>
                  <form action="">
                    <!-- <input type="button" value="OK" class="share-detail-btn" data-toggle="modal" data-target="#rating-popup" data-dismiss="modal"> -->
                    <input type="button" value="OK" class="share-detail-btn" onclick="successPopOk()">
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
  <!-- Confirm-Payment-Suc-Popup -->

  <!-- Confirm-Payment-Suc-Popup -->
  <!-- Rating-Popup -->
  <div class="modal-box">
    <div class="modal fade" id="rating-popup" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
      <div class="share-detail-pop">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <button type="button" class="close bg-transparent text-dark" onclick="rating_window_closed()"><span aria-hidden="true">×</span></button>
            <!-- <button type="button" class="close bg-transparent text-dark" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button> -->
            <div class="modal-body">
              <div class="share-detail-wrap">
                <div class="share-detail-heading">
                  <h1>Rate your Experience on Sumo</h1>
                  <!-- ------------------------------------------------------------ -->
                  <form id="rating_form">
                    <div class="full-stars-example-two">
                      <h4>Honesty and Transparency</h4>
                      <div class="rating-group">
                        <input disabled checked class="rating__input rating__input--none" name="rating1" id="rating1-none" value="0" type="radio">
                        <label aria-label="1 star" class="rating__label" for="rating1-1"><img class="rating__icon rating__icon--star" src="frontend/images/y-star-rating.png"></label>
                        <input class="rating__input" name="rating1" id="rating1-1" value="1" type="radio">
                        <label aria-label="2 stars" class="rating__label" for="rating1-2"><img class="rating__icon rating__icon--star" src="frontend/images/y-star-rating.png"></label>
                        <input class="rating__input" name="rating1" id="rating1-2" value="2" type="radio">
                        <label aria-label="3 stars" class="rating__label" for="rating1-3"><img class="rating__icon rating__icon--star" src="frontend/images/y-star-rating.png"></label>
                        <input class="rating__input" name="rating1" id="rating1-3" value="3" type="radio">
                        <label aria-label="4 stars" class="rating__label" for="rating1-4"><img class="rating__icon rating__icon--star" src="frontend/images/y-star-rating.png"></label>
                        <input class="rating__input" name="rating1" id="rating1-4" value="4" type="radio">
                        <label aria-label="5 stars" class="rating__label" for="rating1-5"><img class="rating__icon rating__icon--star" src="frontend/images/y-star-rating.png"></label>
                        <input class="rating__input" name="rating1" id="rating1-5" value="5" type="radio">
                      </div>
                    </div>
                    <div class="full-stars-example-two">
                      <h4>Seller Communication and Support</h4>
                      <div class="rating-group">
                        <input disabled checked class="rating__input rating__input--none" name="rating2" id="rating2-none" value="0" type="radio">
                        <label aria-label="1 star" class="rating__label" for="rating2-1"><img class="rating__icon rating__icon--star" src="frontend/images/y-star-rating.png"></label>
                        <input class="rating__input" name="rating2" id="rating2-1" value="1" type="radio">
                        <label aria-label="2 stars" class="rating__label" for="rating2-2"><img class="rating__icon rating__icon--star" src="frontend/images/y-star-rating.png"></label>
                        <input class="rating__input" name="rating2" id="rating2-2" value="2" type="radio">
                        <label aria-label="3 stars" class="rating__label" for="rating2-3"><img class="rating__icon rating__icon--star" src="frontend/images/y-star-rating.png"></label>
                        <input class="rating__input" name="rating2" id="rating2-3" value="3" type="radio">
                        <label aria-label="4 stars" class="rating__label" for="rating2-4"><img class="rating__icon rating__icon--star" src="frontend/images/y-star-rating.png"></label>
                        <input class="rating__input" name="rating2" id="rating2-4" value="4" type="radio">
                        <label aria-label="5 stars" class="rating__label" for="rating2-5"><img class="rating__icon rating__icon--star" src="frontend/images/y-star-rating.png"></label>
                        <input class="rating__input" name="rating2" id="rating2-5" value="5" type="radio">
                      </div>
                    </div>
                    <div class="full-stars-example-two">
                      <h4>Accuracy of the deal</h4>
                      <div class="rating-group">
                        <input disabled checked class="rating__input rating__input--none" name="rating3" id="rating3-none" value="0" type="radio">
                        <label aria-label="1 star" class="rating__label" for="rating3-1"><img class="rating__icon rating__icon--star" src="frontend/images/y-star-rating.png"></label>
                        <input class="rating__input" name="rating3" id="rating3-1" value="1" type="radio">
                        <label aria-label="2 stars" class="rating__label" for="rating3-2"><img class="rating__icon rating__icon--star" src="frontend/images/y-star-rating.png"></label>
                        <input class="rating__input" name="rating3" id="rating3-2" value="2" type="radio">
                        <label aria-label="3 stars" class="rating__label" for="rating3-3"><img class="rating__icon rating__icon--star" src="frontend/images/y-star-rating.png"></label>
                        <input class="rating__input" name="rating3" id="rating3-3" value="3" type="radio">
                        <label aria-label="4 stars" class="rating__label" for="rating3-4"><img class="rating__icon rating__icon--star" src="frontend/images/y-star-rating.png"></label>
                        <input class="rating__input" name="rating3" id="rating3-4" value="4" type="radio">
                        <label aria-label="5 stars" class="rating__label" for="rating3-5"><img class="rating__icon rating__icon--star" src="frontend/images/y-star-rating.png"></label>
                        <input class="rating__input" name="rating3" id="rating3-5" value="5" type="radio">
                      </div>
                    </div>
                    <div class="full-stars-example-two">
                      <h4>Overall</h4>
                      <div class="rating-group">
                        <input disabled checked class="rating__input rating__input--none" name="rating4" id="rating4-none" value="0" type="radio">
                        <label aria-label="1 star" class="rating__label" for="rating4-1"><img class="rating__icon rating__icon--star" src="frontend/images/y-star-rating.png"></label>
                        <input class="rating__input" name="rating4" id="rating4-1" value="1" type="radio">
                        <label aria-label="2 stars" class="rating__label" for="rating4-2"><img class="rating__icon rating__icon--star" src="frontend/images/y-star-rating.png"></label>
                        <input class="rating__input" name="rating4" id="rating4-2" value="2" type="radio">
                        <label aria-label="3 stars" class="rating__label" for="rating4-3"><img class="rating__icon rating__icon--star" src="frontend/images/y-star-rating.png"></label>
                        <input class="rating__input" name="rating4" id="rating4-3" value="3" type="radio">
                        <label aria-label="4 stars" class="rating__label" for="rating4-4"><img class="rating__icon rating__icon--star" src="frontend/images/y-star-rating.png"></label>
                        <input class="rating__input" name="rating4" id="rating4-4" value="4" type="radio">
                        <label aria-label="5 stars" class="rating__label" for="rating4-5"><img class="rating__icon rating__icon--star" src="frontend/images/y-star-rating.png"></label>
                        <input class="rating__input" name="rating4" id="rating4-5" value="5" type="radio">
                      </div>
                    </div>
                    <textarea name="rating_description" placeholder="Description"></textarea>
                    <input type="submit" value="Submit" class="share-detail-btn">
                    <!-- <input type="button" value="Submit" class="share-detail-btn" data-toggle="modal" data-target="" data-dismiss="modal"> -->
                  </form>
                  <!-- ------------------------------------------------------------ -->

                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ADD-BANK-POPUP -->
  <div class="modal fade" id="add-bank" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" data-backdrop="static">
    <div class="modal-dialog modal-dialog-edit" role="document">
      <div class="modal-content clearfix">
        <div class="modal-heading">
          <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close" onclick="return window.location.reload();">
            <span aria-hidden="true">×</span>
          </button>
          <h1>Add a Payment Method</h1>
        </div>
        <div class="modal-body">
          <div class="edit-in">
            <form id="new_card_add" method="post">
              @csrf
              <div class="form-bg">
                <label for="">
                  Card Number
                  <input class="edit-in_txt-2" type="text" id="cardnumber" placeholder="xxxx xxxx xxxx 1234" data-inputmask="'mask': '9999 9999 9999 9999'">
                </label>
                <label for="">
                  Card Holder
                  <input class="edit-in_txt-2" type="text" id="card-name" placeholder="Account Holder Name">
                </label>
                <div class="card-input-bottom">
                  <label for="">
                    Exp date
                    <input class="edit-in_txt-2" type="text" id="expirationdate" placeholder="MM/YY" data-inputmask="'mask': '99/99'">
                  </label>
                  <label for="">
                    CVV
                    <input class="edit-in_txt-2" type="password" id="securitycode" placeholder="***" data-inputmask="'mask': '999'">
                  </label>
                </div>
              </div>
              <input class="login-btn edit-in_btn submit-btn1" type="submit" value="Verify Now">
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- ADD-BANK-POPUP -->

  @include('frontend.include.footer')
  <script src="//code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
  <script src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/3/jquery.inputmask.bundle.js"></script>

  <script>
    $(":input").inputmask();

    $("#phone").inputmask({
      "mask": "(999) 999-9999"
    });
  </script>
  <script>
    $(document).ready(function() {
      $('.loading').hide()
    });
    // $(document).ready(function(){
    //   // toastr.success('success');
    //   // $('#cart_counter').html(4);



    //   let list = `<div class="cart-pro">
    //                 <input type="checkbox">
    //                 <div class="cart-pro-in">
    //                   <div class="cart-pro-image">
    //                     <img src="frontend/images/cart/1.jpg" alt="">
    //                   </div>
    //                   <div class="cart-pro-text">
    //                     <div class="delete-btn"><a href="javascript:void(0);"><img src="frontend/images/delete.png" alt=""></a></div>
    //                     <h1>Lorem ipsum dolor sit dolo</h1>
    //                     <p>Lorem ipsum dolor sit amet, conse ctetuer adipiscing elit. Aenean com modo ligula eget dolor.</p>
    //                     <h2>$20.30</h2>
    //                     <h3>250/500 committed</h3>
    //                     <div class="deal-range-wrap">
    //                       <meter id="disk_d" value="0.50">88%</meter>
    //                       <span>50%</span>
    //                     </div>
    //                     <div class="summary-inner-bottom">
    //                       <div class="summary-inner-bottom-number">
    //                         <div class="input-group-button">
    //                           <button type="button" class="button hollow circle" data-quantity="minus" data-field="quantity-1">
    //                           <i class="fal fa-minus"></i>
    //                           </button>
    //                         </div>
    //                         <input class="input-group-field" type="number" id="number_1" name="quantity-1" value="1" min="1">
    //                         <div class="input-group-button">
    //                           <button type="button" class="button hollow circle" onclick="increase(1)" data-quantity="plus" data-field="quantity-1">
    //                           <i class="fal fa-plus"></i>
    //                           </button>
    //                         </div>
    //                       </div>
    //                     </div>
    //                   </div>
    //                 </div>
    //               </div>`;
    //   $('#cart_item_list').html(list);

    // });

    // function increase(e){
    //   $('#number_'+e).val(3);
    // }
  </script>


  <script type="text/javascript" src="https://js.stripe.com/v2/"></script>
  <script>
    $(".submit-btn1").click(function(event) {
      event.preventDefault();
      $('#confirm-payment-popup1').modal('show');
      $('#add-bank').modal('hide');
    });

    function successPopOk1(event) {
     // $('.loading').show();

      // Disable the "OK" button to prevent multiple clicks
      $(".share-detail-btn").prop('disabled', true);

      // Change button text to "Processing..."
      $(".share-detail-btn").val("Processing...");

      let accept_terms = $('#accept_terms_and_condition1').is(':checked');

      if (!accept_terms) {
        if (!toastShown) {
          toastr.error('Please check the terms and conditions', '', {
            onHidden: function() {
              // Reset the flag when the toast is hidden (dismissed)
              toastShown = false;
            }
          });
          toastShown = true; // Ensure the toast is shown only once
        }
        $('.loading').hide();
        $('.share-detail-lbl-check').effect("shake");
        $(".share-detail-btn").prop('disabled', false); // Re-enable button if terms are not accepted
        $(".share-detail-btn").val("OK"); // Revert button text
        return false;
      }

      var cardNumber = $("#cardnumber").val();
      var cardHolder = $("#card-name").val();
      var cardExpDate = $("#expirationdate").val();
      var cardCVV = $("#securitycode").val();

      if (cardNumber == "") {
        alert("Card number is required");
        $("#cardnumber").focus();
        $(".share-detail-btn").prop('disabled', false); // Re-enable button if there's an error
        $(".share-detail-btn").val("OK"); // Revert button text
          $('.loading').hide(); 
      } else if (cardHolder == "") {
        alert("Card holder name is required");
        $("#card-name").focus();
        $(".share-detail-btn").prop('disabled', false);
        $(".share-detail-btn").val("OK");
          $('.loading').hide(); 
      } else if (cardExpDate == "") {
        alert("Card expiry date is required");
        $("#expirationdate").focus();
        $(".share-detail-btn").prop('disabled', false);
        $(".share-detail-btn").val("OK");
          $('.loading').hide(); 
      } else if (cardCVV == "") {
        alert("Card CVV is required");
        $("#securitycode").focus();
        $(".share-detail-btn").prop('disabled', false);
        $(".share-detail-btn").val("OK");
          $('.loading').hide(); 
      } else {
        if (cardHolder != "" && cardNumber != "" && cardExpDate != "" && cardCVV != "") {
          Stripe.setPublishableKey('{{config("app.stripe_publish_key")}}');

          let cardDate = cardExpDate.split('/');

          // Check if expiry date has both month and year
          if (!cardDate[0] || !cardDate[1]) {
            toastr.error("Please enter expiry date in MM/YY format.");
            $(".share-detail-btn").prop('disabled', false);
            $(".share-detail-btn").val("OK");
            $('.loading').hide();
            return false; // stop here
          }

          // Optional: extra validation for month range
          if (parseInt(cardDate[0]) < 1 || parseInt(cardDate[0]) > 12) {
            toastr.error("Expiry month must be between 1 and 12.");
            $(".share-detail-btn").prop('disabled', false);
            $(".share-detail-btn").val("OK");
            $('.loading').hide();
            return false;
          }
          console.log(cardDate);
          Stripe.createToken({
            number: (cardNumber).trim(),
            cvc: (cardCVV).trim(),
            exp_month: cardDate[0].trim(),
            exp_year: cardDate[1].trim()
          }, stripeResponseHandler);
        }
      }

      function stripeResponseHandler(status, response) {
        if (response.error) {
             
           // console.log(response.error.message); 

         // toastr.error([response.error.message]); 
         // $('.loading').hide(); 
        //  $(".share-detail-btn").prop('disabled', false); 
        //  $(".share-detail-btn").val("OK");
         console.log(response.error);
          
          let userMessage = "Something went wrong. Please check your card details.";
          
          if (response.error.param === "exp_month" || response.error.param === "exp_year") {
            userMessage = "Please enter a valid expiry date in MM/YY format.";
          } else {
            
            switch (response.error.code) {
              case "invalid_number":
                userMessage = "The card number you entered is invalid. Please check and try again.";
                break;
              case "invalid_cvc":
                userMessage = "The CVC number is invalid. Please check the 3-digit code.";
                break;
              case "incorrect_cvc":
                userMessage = "The CVV number is incorrect. Please check the 3-digit (or 4-digit for Amex) code and try again.";
                break;
              case "expired_card":
                userMessage = "This card has expired. Please use another card.";
                break;
              case "card_declined":
                userMessage = "Your card was declined. Please try another card.";
                break;
              case "processing_error":
                userMessage = "There was a problem processing your card. Please try again.";
                break;
              default:
                if (response.error.message) {
                  userMessage = response.error.message; 
                }
                break;
            }
          }
          toastr.error(userMessage);
          $('.loading').hide();
          $(".share-detail-btn").prop('disabled', false);
          $(".share-detail-btn").val("OK");
        } 
        
        
        else {
          /* token contains id, last4, and card type */
          var token = response['id'];

          $.ajax({
            url: "{{ url('save-card') }}",
            method: "POST",
            data: {
              token,
              cardHolder,
              cardNumber: cardNumber.substr(cardNumber.length - 4),
              card_company_name: $('.card-company').val()
            },
            dataType: 'JSON',
            success: function(data) {
              $('.loading').hide();
              if (data.success === false) {
                toastr.error(data.message); // show decline error
                $(".share-detail-btn").prop('disabled', false);
                $(".share-detail-btn").val("OK");
              } else {
                location.reload(true);
              }
            },
            error: function(err) {
             $('.loading').hide();
        let msg = "Something went wrong. Please try again.";
        try {
          const parsed = JSON.parse(err.responseText);
          if (parsed.message) {
            msg = parsed.message;
          }
        } catch (e) {}
        toastr.error(msg); // show error in toast instead of alert
        $(".share-detail-btn").prop('disabled', false);
        $(".share-detail-btn").val("OK");
            }
          });
        }
      }

      // Keep the validation logic intact
      if ($(".form-submit-second .cardnumber").val() != "" && $(".form-submit-second .card-name").val() && $(".form-submit-second .expirationdate").val() != "") {
        console.log($(".form-submit-second .cardnumber"));
      } else {
        // handle any additional logic if needed
      }
    }
  </script>

  <script>
    // $("#getpaymentform").submit(function(e){
    //         e.preventDefault();
    //         let formData = new FormData(this);
    //         // console.log(formData));
    //         $.ajax({
    //           // cache: false,
    //           url: base_url+`payment`,
    //           type: 'POST',
    //           dataType: 'json',
    //           data: formData,//form.serialize()
    //           processData: false,
    //           contentType: false,
    //           success: function (res) {
    //             console.log('res',res);
    //           if(res.status == 200)
    //           {
    //             // window.location = '/billing-address-price-details';
    //           }else{
    //             $.each(res.errors, function (field_name,error) {
    //             toastr.error(error);
    //             });
    //           }
    //           },
    //           error: function (result) {
    //             alert(result);
    //           }
    //         });

    //       });

    // This function should be called once for each form submit
    let isProcessing = false; // Global flag to track if submission is in progress
    let toastShown = false; // Flag to track if the toast has been shown

    function handelSubmit(button) {
      // Prevent further submission if the form is already being processed
      if (isProcessing) {
        return;
      }

      // Set the processing flag to true to block further submissions
      isProcessing = true;

      // Disable the button to prevent multiple clicks
      $(button).prop('disabled', true);

      // Check if the terms are accepted
      let accept_terms = $('#accept_terms_and_condition').is(':checked');
      if (!accept_terms) {
        if (!toastShown) {
          toastr.error('Please check the terms and conditions', '', {
            onHidden: function() {
              // Reset the flag when the toast is hidden (dismissed)
              toastShown = false;
            }
          });
          toastShown = true; // Ensure the toast is shown only once
        }
        $(button).prop('disabled', false); // Re-enable the button after error
        isProcessing = false; // Reset the flag
        return false; // Prevent form submission
      }

      // Check if a payment method is selected
      let payment_intent_id = $('input[name=card]:checked', '#getpaymentform').val();
      if (!payment_intent_id) {
        if (!toastShown) {
          toastr.error('Please add a card for payment', '', {
            onHidden: function() {
              // Reset the flag when the toast is hidden (dismissed)
              toastShown = false;
            }
          });
          toastShown = true; // Ensure the toast is shown only once
        }
        $(button).prop('disabled', false); // Re-enable the button after error
        isProcessing = false; // Reset the flag
        return false; // Prevent form submission
      }

      // Reset the toastShown flag once both validations pass
      toastShown = false;

      // Hide the payment popup and show loading indicator
      $('#confirm-payment-popup').modal('hide');
      $('.loading').show();

      // Proceed with AJAX request for payment submission
      $.ajax({
        url: base_url + 'payment', // Define the URL for the payment API
        type: 'POST',
        dataType: 'json',
        data: JSON.stringify({
          payment_intent_id,
          accept_terms
        }), // Send the payment info and terms acceptance in JSON format
        processData: false,
        contentType: "application/json; charset=utf-8",
        success: function(res) {
          $('.loading').hide(); // Hide the loading indicator after the request completes

          if (res.status == 200) {
            // If the payment is successful, show a success message
            toastr.success('Payment Successful');
            $('#confirm-payment-suc-popup').modal('show');
            $('#confirm-payment-popup').modal('hide');
          } else {
            // Handle errors if the response contains any errors
            $('#confirm-payment-popup').modal('hide');
            $.each(res.errors, function(field_name, error) {
              toastr.error(error);
            });
          }

          // Re-enable the button and reset the processing flag after the AJAX request
          $(button).prop('disabled', false);
          isProcessing = false; // Reset flag after the request is complete
        },
        error: function(result) {
          // Handle the error case, if the AJAX request fails
          alert('error');
          $(button).prop('disabled', false); // Re-enable the button after error
          isProcessing = false; // Reset flag after error
        }
      });
    }

    // Reset toastShown flag when the user interacts with the terms checkbox (checked or unchecked)
    $('#accept_terms_and_condition').change(function() {
      // If the user checks or unchecks the box, reset the flag to allow the toast to show again
      toastShown = false;
    });

    // Reset toastShown flag when the user selects or deselects a card for payment
    $('input[name="card"]').change(function() {
      // If the user selects or deselects a card, reset the flag to allow the toast to show again
      toastShown = false;
    });
  </script>
  <script>
    // successPopOk = () => {
    //   $('#confirm-payment-suc-popup').modal('hide');
    //   $('.loading').show();

    //   setTimeout(() => {
    //     $('.loading').show();
    //     window.location.href = '{{route("user.deals")}}';
    //   }, 1000)
    // }

    successPopOk = () => {

      $('#confirm-payment-suc-popup').modal('hide');
      $('.loading').show();
      setTimeout(() => {
        $('.loading').show();
        setTimeout(() => {
          window.location.href = '{{route("user.deals")}}';
        }, 1000); // 1000ms delay before redirect
      }, 500); // 500ms delay before showing the loading popup
    }
  </script>
  <script>
    $("#rating_form").submit(function(e) {
      e.preventDefault();
      let formData = new FormData(this);
      console.log(formData);
      $.ajax({
        // cache: false,
        url: base_url + `user_rating_feedback`,
        type: 'POST',
        dataType: 'json',
        data: formData, //form.serialize()
        processData: false,
        contentType: false,
        success: function(res) {
          console.log('res', res);
          if (res.status == 200) {
            toastr.success('Thank you for your feedback')
            window.location = '/';
            // window.location = '/user/transactions';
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

    });



    function rating_window_closed() {
      $('#rating-popup').modal('hide')
      window.location.href = '/';
    }

    function handelClosed() {
      $('.loading').show();
      $('#confirm-payment-suc-popup').modal('hide')
      // window.location.href = '/user/transactions';
      $('.loading').show();
      window.location.href = '/';
    }
  </script>

  <script>
    function conform_payment() {
      var button = $("button[type='button']"); // Select the button
      var feedbackMessage = $('#feedbackMessage'); // Optional: Add a feedback message (for example, "Please wait...")

      // Disable the button and optionally show a loading message or spinner
      button.prop('disabled', true);
      feedbackMessage.text('Please wait...').show(); // Optional feedback message

      $.ajax({
        url: base_url + `conform_payment_check`,
        type: 'GET',
        dataType: 'json',
        success: function(res) {
          console.log('res', res);

          if ($("input.card_intent:checked").length === 0) {

            toastr.error('Please select a payment card first!');
            return;
          }

          if (res.status == 200) {
            // If the response is successful, show the payment popup
            $('#confirm-payment-popup').modal('show');
          } else if (res.status == 429) {
            // If the status is 429 (lock active), show a message to the user
            toastr.error(res.message || 'Please wait before trying again');
          } else {
            // Handle other cases (e.g., card not added)
            toastr.error('Please Add Payment Card!');
          }
        },
        error: function(result) {
          alert('Error: ' + result);
        },
        complete: function() {
          // Re-enable the button after 10 seconds regardless of the result
          setTimeout(function() {
            button.prop('disabled', false); // Re-enable the button
            feedbackMessage.hide(); // Optionally hide the feedback message
          }, 10000); // Lockout duration for 10 seconds
        }
      });
    }
  </script>
  <script>
    function card_delete(card_id) {

      $('#loader').show();
      $.ajax({
        url: base_url + `card_delete`,
        type: 'POST',
        dataType: 'json',
        data: JSON.stringify({
          card_id
        }),
        processData: false,
        contentType: "application/json; charset=utf-8",
        success: function(res) {

          $('#loader').hide();
          console.log('res', res);

          if (res.status == 200) {

            $('#card' + card_id).closest('.add-card').remove();
            toastr.success('Card deleted successfully');
          } else {

            toastr.error('Failed to delete card');
          }
        },
        error: function(result) {

          $('#loader').hide();

          toastr.error('An error occurred while deleting the card');
        }
      });
    }

    function validation_failed_pop() {
      $('#confirm-payment-popup1').modal('hide');
      $('#add-bank').modal('show');
    }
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