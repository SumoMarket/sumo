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
                  <p>{{auth_user()->email ?? ''}}</p>
                </h1>
                <a href="{{route('change-login')}}" onclick="return confirm('Are You Sure!')">CHANGE</a>
              </div>
              <div class="price-procces-heading">
                <span>2</span>
                <h1>Delivery Address <br>
                  <p>
                    @php

                    @endphp

                    {{$checkout_address->city ?? ''}}, {{$checkout_address->state->name ?? ''}},{{$checkout_address->country->name ?? ''}}
                  </p>
                  <p>Suit/Apt # {{$checkout_address->suite ?? ''}}</p>
                </h1>
                <!-- <h1>Delivery Address <br> <p>User name  Address ......</p> <p>Suit/Apt #</p></h1> -->
                <a href="{{route('delivery-address-price-details')}}">CHANGE</a>
              </div>
              <div class="price-procces-heading active">
                <span>3</span>
                <h1> Billing address</h1>
              </div>
              <div class="price-procces-inner">
                <div class="add-Address">
                  <form id="billing_address" method="post">
                    @csrf
                    <span id="hidden_field">

                    </span>
                    <input type="hidden" name="iso2" id="iso2" value="{{$checkout_address->iso2 ?? ''}}">
                    <input type="hidden" name="phone_code" id="phone_code" value="{{$checkout_address->phone_code ?? ''}}">
                    <div class="same-address">
                      <label for="check">
                        <input type="checkbox" id="check" name="check" value="{{$checkout_address->id ??''}}" onclick="same_address()">
                        Same as a Delivery Address
                      </label>
                    </div>
                    <div id="form_inner" style="display:block">
                      <div class="form_inner_wrap">
                        <label for="">
                          <input type="text" name="name" id="billing_user_name" placeholder="Full Name*" value="{{$checkout_address->full_name ?? ''}}">
                        </label>
                        <label for="">
                          <input type="text" name="mobile" id="billing_user_mobile" placeholder="Mobile Number" value="{{$checkout_address->mobile ?? ''}}">
                        </label>
                        <textarea placeholder="Address (Area and Street)*" name="address" id="billing_user_address"> {{$checkout_address->address ?? ''}}</textarea>
                        <label for="">
                          <input type="text" name="address_1" id="billing_user_address_1" placeholder="Suite / Apt #" value="{{$checkout_address->suite ?? ''}}">
                        </label>
                        <label for="">
                          <!-- <input type="text" placeholder="Country*"> -->
                          <select name="country" id="country" onchange="getState(this)">
                            <option value="">Country*</option>

                            @forelse ($countries as $country)
                            <option value="{{$country->id}}" {{!empty($checkout_address) && $checkout_address->country_id == $country->id ? 'selected':''}}> {{$country->name}}</option>
                            @empty

                            @endforelse
                          </select>
                        </label>
                        <label for="" class="border-0">
                          <select name="state" id="state">
                            <option value="">State*</option>
                            @if (!empty($checkout_address) && $checkout_address->state_id )
                            <option value="{{$checkout_address->state_id ?? ''}}" selected>{{$checkout_address->state->name ?? ''}}</option>
                            @endif

                            <!-- <option value="1">California</option>
                              <option value="2">Florida</option> -->
                          </select>
                        </label>
                        <label for="">
                          <input type="text" name="city" id="city" placeholder="City*" value="{{$checkout_address->city ?? ''}}">
                        </label>
                        <label for="">
                          <input type="text" name="zip_cide" id="zip_code" placeholder="ZIP Code*" value="{{$checkout_address->zip_cide ?? ''}}">
                        </label>
                        <label for="">
                          <input type="text" name="address_nick_name" id="address_nick_name" placeholder="Address Nickname" value="{{$checkout_address->address_nick_name ?? ''}}">
                        </label>
                        <!-- <input type="submit" value="Continue"> -->
                      </div>
                    </div>
                    <input type="submit" onclick="return CheckValidationForQuery()" value="Continue">


                  </form>
                  <!-- <div class="select-address">
                        <h1>Select Address <img src="images/drop-icon.png" alt=""></h1>
                        <div class="select-address-list">
                          <a href="javascript:void(0);">Home, Suit no. 23,Ring r...</a>
                          <a href="javascript:void(0);">Work, Keptown building...</a>
                          <a href="javascript:void(0);">D-32, Walk streat road n..</a>
                        </div>
                      </div> -->
                </div>
              </div>
              <div class="price-procces-heading">
                <span>4</span>
                <h1>Summary</h1>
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

                      $toCurrency = session()->all();
                      $d = $toCurrency['currecyname'] ?? "";

                      if ($d && $d !== "USD") {
                      $apiData = ExchangeRateHelper::getRateFromUSD($d); // Fetch from database

                      if ($apiData && isset($apiData['conversion_rate'])) {
                      $exchangeRate = (float) $apiData['conversion_rate'];
                      $convertedAmount = ($d === $product->currency)
                      ? $data['grand_total']
                      : $data['grand_total'] * $exchangeRate;

                      $pvalue = round($convertedAmount, 2);

                      echo $d . '&nbsp;' . number_format($pvalue, 2);
                      } else {
                      echo "Error retrieving exchange rate.";
                      }
                      } else {
                      echo '$' . number_format($data['grand_total'], 2);
                      }
                      @endphp


                    </td>
                  </tr>
                 
                  <tr>
                    <td>Total</td>
                    <td>
                      @php
                      $toCurrency = Session()->all();
                      $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";
                      if ($d !== "USD" && $d !== "") {
                      $apiData = ExchangeRateHelper::getRateFromUSD($d);

                      // Extract exchange rate from the API response
                      if (isset($apiData['conversion_rate'])) {
                      $exchangeRate = (float) $apiData['conversion_rate'];
                      if( $d == $product->currency ) {
                      $convertedAmount = $data['grand_total'] ;
                      } else {
                      $convertedAmount = $data['grand_total'] * $exchangeRate;
                      }

                      $pvalue = round($convertedAmount, 2);
                      echo $d . '&nbsp' . number_format($pvalue, 2);
                      } else {
                      echo "Error retrieving exchange rate.";
                      }
                      } else {
                      echo '$' . number_format($data['grand_total'], 2);
                      }
                      @endphp

                    </td>
                  </tr>
                </table>
              </div>

              <div class="bill-btn">
                <label>Broker Paid when Triggered <b>
                    (
                    @php
                    $toCurrency = Session()->all();
                    $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";
                    if ($d !== "USD" && $d !== "") {
                    $apiData = ExchangeRateHelper::getRateFromUSD($d);

                    // Extract exchange rate from the API response
                    if (isset($apiData['conversion_rate'])) {
                    $exchangeRate = (float) $apiData['conversion_rate'];
                    if( $d == $product->currency ) {
                    $convertedAmount = $data['bill_now_total'] ;
                    } else {
                    $convertedAmount = $data['bill_now_total'] * $exchangeRate;
                    }

                    $pvalue = round($convertedAmount, 2);
                    echo $d . '&nbsp' . number_format($pvalue, 2);
                    } else {
                    echo "Error retrieving exchange rate.";
                    }
                    } else {
                    echo '$' . number_format($data['bill_now_total'], 2);
                    }
                    @endphp

                    )
                  </b></label>
                <label>Broker Paid on Fulfilment <b>(
                    @php
                    $toCurrency = Session()->all();
                    $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";
                    if ($d !== "USD" && $d !== "") {
                    $apiData = ExchangeRateHelper::getRateFromUSD($d);

                    // Extract exchange rate from the API response
                    if (isset($apiData['conversion_rate'])) {
                    $exchangeRate = (float) $apiData['conversion_rate'];
                    if( $d == $product->currency ) {
                    $convertedAmount = $data['bill_later_total'] ;
                    } else {
                    $convertedAmount = $data['bill_later_total'] * $exchangeRate;
                    }
                    $pvalue = round($convertedAmount, 2);
                    echo $d . '&nbsp' . number_format($pvalue, 2);
                    } else {
                    echo "Error retrieving exchange rate.";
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
                  <p>Funds are secured until deal is triggered, at that time you are charge as defined in the Deal</p>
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
                  <form action="" id="rating_form">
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
                      <h4>Seller Communication and Support:</h4>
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

  @include('frontend.include.footer')
  <script>
    $(document).ready(function() {
      // toastr.success('success');
      // $('#cart_counter').html(4);



      let list = `            <div class="cart-pro">
                  <input type="checkbox">
                  <div class="cart-pro-in">
                    <div class="cart-pro-image">
                      <img src="frontend/images/cart/1.jpg" alt="">
                    </div>
                    <div class="cart-pro-text">
                      <div class="delete-btn"><a href="javascript:void(0);"><img src="frontend/images/delete.png" alt=""></a></div>
                      <h1>Lorem ipsum dolor sit dolo</h1>
                      <p>Lorem ipsum dolor sit amet, conse ctetuer adipiscing elit. Aenean com modo ligula eget dolor.</p>
                      <h2>$20.30</h2>
                      <h3>250/500 committed</h3>
                      <div class="deal-range-wrap">
                        <meter id="disk_d" value="0.50">88%</meter>
                        <span>50%</span>
                      </div>
                      <div class="summary-inner-bottom">
                        <div class="summary-inner-bottom-number">
                          <div class="input-group-button">
                            <button type="button" class="button hollow circle" data-quantity="minus" data-field="quantity-1">
                            <i class="fal fa-minus"></i>
                            </button>
                          </div>
                          <input class="input-group-field" type="number" id="number_1" name="quantity-1" value="1" min="1">
                          <div class="input-group-button">
                            <button type="button" class="button hollow circle" onclick="increase(1)" data-quantity="plus" data-field="quantity-1">
                            <i class="fal fa-plus"></i>
                            </button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>`;
      $('#cart_item_list').html(list);

    });

    function increase(e) {
      $('#number_' + e).val(3);
    }
  </script>
  <script>
    function getState(e) {
      let country_id = e.value;

      $.ajax({
        // cache: false,
        url: base_url + `getState/${country_id}`,
        type: 'get',
        dataType: 'json',
        // data: fd,//form.serialize()
        processData: false,
        contentType: false,
        success: function(res) {
          console.log('res', res);
          var option = '<option value="">State*</option>'
          if (res.status == 200) {
            res.data.map((item, index) => {
              option += `<option value="${item.id}">${item.name}</value>`;
            });
            $('#state').html(option);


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
  </script>

  <script>
    function CheckValidationForQuery() {
      // debugger;
      var msg = "";
      msg += CheckQueryName();
      msg += CheckQuerymobile();
      msg += CheckQueryAddress();
      msg += CheckQueryCountry();
      msg += CheckQueryState();
      msg += CheckQueryCity();
      msg += CheckQueryZipCode();
      msg += CheckQueryAddressNikName();
      // msg += CheckQueryPaymentTerms();
      // msg += CheckQueryDescription();
      // msg += CheckQueryAdditionalInfo();
      if (!$('#check').is(":checked")) {
        if (msg != "") {
          toastr.error(msg);
          return false;
        } else {
          return true;
        }
      } else {
        return true;
      }
    };

    function CheckQueryName() {
      let name = document.getElementById('billing_user_name').value;
      var reg = /^[A-z ]+$/
      if (name == "") {
        return "Enter the Name!<br/>";
      } else if (reg.test(name)) {
        return "";
      } else {
        return "Please Enter the valid Name with Character !<br/>";
      }
    }

    function CheckQuerymobile() {
      let name = document.getElementById('billing_user_mobile').value;
      var reg = /^[0-9]*$/
      if (name == "") {
        return "Enter the Mobile No.!<br/>";
      } else if (reg.test(name)) {
        return "";
      } else {
        return "Please Enter the valid Mobile number!\n";
      }
    }

    function CheckQueryAddress() {
      let name = document.getElementById('billing_user_address').value;
      if (name == "") {
        return "Enter the Address!<br/>";
      }
      // else if (reg.test(name)) {
      //     return "";
      // }
      else {
        return "";
      }
    }

    function CheckQueryCountry() {
      let name = document.getElementById('country').value;
      if (name == "") {
        return "Select the country!<br/>";
      }
      // else if (reg.test(name)) {
      //     return "";
      // }
      else {
        return "";
      }
    }

    function CheckQueryState() {
      let name = document.getElementById('state').value;
      if (name == "") {
        return "Select the state!<br/>";
      }
      // else if (reg.test(name)) {
      //     return "";
      // }
      else {
        return "";
      }
    }

    function CheckQueryCity() {
      let name = document.getElementById('city').value;
      if (name == "") {
        return "Enter the City!<br/>";
      }
      // else if (reg.test(name)) {
      //     return "";
      // }
      else {
        return "";
      }
    }

    function CheckQueryZipCode() {
      let name = document.getElementById('zip_code').value;
      if (name == "") {
        return "Enter the Zip Code!<br/>";
      }
      // else if (reg.test(name)) {
      //     return "";
      // }
      else {
        return "";
      }
    }

    function CheckQueryAddressNikName() {
      let name = document.getElementById('address_nick_name').value;
      if (name == "") {
        return "Enter the Address NickName!<br/>";
      }
      // else if (reg.test(name)) {
      //     return "";
      // }
      else {
        return "";
      }
    }

    $("#billing_address").submit(function(e) {
      e.preventDefault();
      let formData = new FormData(this);
      // console.log(formData));
      $.ajax({
        // cache: false,
        url: base_url + `storeUserBillingAddress`,
        type: 'POST',
        dataType: 'json',
        data: formData, //form.serialize()
        processData: false,
        contentType: false,
        success: function(res) {
          console.log('res', res);
          if (res.status == 200) {
            window.location = '/summary-price-details';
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
  </script>

  <script>
    $(document).ready(function() {

      // localStorage.removeItem("ExploreDealList");
      // $.ajax({
      //   // cache: false,
      //   url: base_url+`getCartItems`,
      //   type: 'get',
      //   dataType: 'json',
      //   // data: fd,//form.serialize()
      //   processData: false,
      //   contentType: false,
      //   success: function (res) {
      //     console.log('res',res);
      //   if(res.status == 200)
      //   {
      //     // $('#skeleton_html').hide();
      //     // $('#skeleton_html_1').hide();
      //     // console.log('resp',res)
      //                 // return false;

      //     localStorage.setItem('ExploreDealList',JSON.stringify(res.data));


      //     let ongoing_list = '';

      //     // console.log('responce',JSON.parse(localStorage.getItem('ExploreDealList')));
      //     JSON.parse(localStorage.getItem('ExploreDealList')) ? JSON.parse(localStorage.getItem('ExploreDealList')).map((item,index)=>{
      //       // console.log('ee',item);
      //       ongoing_list += `
      //                     <div class="deals-in">
      //                     <div class="deals-image">
      //                         <h4>Completing Soon</h4>
      //                         <img src="${base_url}broker/upload/images/${item.product_image}" alt="">
      //                     </div>
      //                     <div class="deals-contant">
      //                         <ul>
      //                         <li><img src="{{asset('frontend/images/star-rating.png')}}" alt=""></li>
      //                         <li><img src="{{asset('frontend/images/star-rating.png')}}" alt=""></li>
      //                         <li><img src="{{asset('frontend/images/star-rating.png')}}" alt=""></li>
      //                         <li><img src="{{asset('frontend/images/star-rating.png')}}" alt=""></li>
      //                         <li><img src="{{asset('frontend/images/star-rating.png')}}" alt=""></li>
      //                         </ul>
      //                         <h1 title="${item.product_name}">${item.product_name.substring(0, 30)}...</h1>
      //                         <h2>${item.category.category_name}</h2>
      //                         <p>$${item.selling_price}</p>
      //                         <a href="/deal-detail/${item.slug}/${btoa(item.id)}">Join the Deal</a>
      //                         <h3>450/500 commited</h3>
      //                         <div class="deal-range-wrap">
      //                         <meter id="disk_d" value="0.88">88%</meter>
      //                         <span>50%</span>
      //                         </div>
      //                     </div>
      //                     </div>`;
      //     }):
      //     ongoing_list += `	
      //       <tr>
      //         <td>
      //           <p>data not found...!</p>
      //         </td>

      //       </tr>`;
      //     ;
      //     $('#explore_deal_list').html(ongoing_list);
      //     // $('#completed_deals').html(ongoing_list);
      //     // toastr.success('success');
      //   }else{
      //     $.each(res.errors, function (field_name,error) {
      //     toastr.error(error);
      //     });
      //   }
      //   },
      //   error: function (result) {
      //     alert(result);
      //   }
      // });

    });
  </script>

  <script>
    function same_address() {
      if ($('#check').is(":checked")) {
        $('#form_inner').hide()
      } else {
        $('#form_inner').show()
      }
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
      $('#confirm-payment-suc-popup').modal('hide')
      window.location.href = '/user/transactions';
    }
  </script>
</body>

<link href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.9/css/intlTelInput.css" rel="stylesheet" media="screen">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.9/js/intlTelInput.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.9/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.9/js/utils.js"></script>
<script>
  $(document).ready(function() {
    var telInput = $("#billing_user_mobile");
    var iso2Input = $("#iso2");
    var phoneCodeInput = $("#phone_code");

    // Initialize the intl-tel-input plugin
    telInput.intlTelInput({
      allowExtensions: true,
      formatOnDisplay: true,
      autoFormat: true,
      autoHideDialCode: true,
      autoPlaceholder: true,
      nationalMode: false,
      numberType: "MOBILE",
      preferredCountries: ['sa', 'ae', 'qa', 'om', 'bh', 'kw', 'ma'],
      preventInvalidNumbers: true,
      separateDialCode: true,
      initialCountry: "ae", // Default country set to 'ae' (United Arab Emirates)
      geoIpLookup: function(callback) {
        $.get("https://ipinfo.io", function() {}, "jsonp").always(function(resp) {
          var countryCode = (resp && resp.country) ? resp.country : "";
          callback(countryCode);
        });
      },
      utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.9/js/utils.js"
    });

    // Set the initial country based on the iso2 value from the database
    var dbIso2 = "{{ $checkout_address->iso2 ?? '' }}"; // Replace with your server-side variable
    if (dbIso2) {
      telInput.intlTelInput("setCountry", dbIso2);
    }

    // Function to update hidden inputs
    function updateHiddenInputs() {
      var selectedCountryData = telInput.intlTelInput("getSelectedCountryData");
      iso2Input.val(selectedCountryData.iso2);
      phoneCodeInput.val(selectedCountryData.dialCode);
    }

    // Update hidden inputs on initialization
    updateHiddenInputs();

    // Update hidden inputs when the country selection changes
    telInput.on("countrychange", function() {
      updateHiddenInputs();
    });

    // Reset validation messages
    var reset = function() {
      telInput.removeClass("error");
      $("#error-msg").addClass("hide");
      $("#valid-msg").addClass("hide");
    };

    // Validate on blur
    telInput.blur(function() {
      reset();
      if ($.trim(telInput.val())) {
        if (telInput.intlTelInput("isValidNumber")) {
          $("#valid-msg").removeClass("hide");
        } else {
          telInput.addClass("error");
          $("#error-msg").removeClass("hide");
        }
      }
    });

    // Reset on keyup/change
    telInput.on("keyup change", reset);
  });
</script>

</html>