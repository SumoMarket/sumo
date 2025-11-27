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
              <div class="price-procces-heading active">
                <span>2</span>
                <h1>Delivery Address</h1>
              </div>
              <div class="price-procces-inner">
                <div class="select-address">
                  <h1 id="select_address">Select Address<img src="images/drop-icon.png" alt=""></h1>
                  <div class="select-address-list">
                    <a href="javascript:void(0);" onclick="handelChangeAddressReset()">Select Address</a>
                    @forelse ($user_addresses as $user_address)
                    @if(!empty($user_address->state))

                    <a href="javascript:void(0);"
                      onclick="handelChangeAddress('{{$user_address->address_nick_name ?? $user_address->city.','.$user_address->state->name}}', 
                                '{{$user_address->id}}')"
                      data-iso2="{{$user_address->iso2}}"
                      data-phone-code="{{$user_address->phone_code}}">
                      {{$user_address->address_nick_name ?? $user_address->city.','.$user_address->state->name}}...
                    </a>
                    @endif
                    @empty

                    @endforelse

                  </div>
                </div>
                </br>
                <div class="add-Address">


                  <form id="delivery_address" method="post">



                    @csrf
                    <input type="hidden" id="delivery_add_id" name="address_id">
                    <input type="hidden" name="iso2" id="iso2">
                    <input type="hidden" name="phone_code" id="phone_code">
                    <span id="hidden_field" style="margin-left:-9px;">

                    </span>
                    <label for="">
                      <input type="text" name="name" id="delivery_user_name" placeholder="Full Name*">
                    </label>
                    <label for="">
                      <input type="text" name="mobile" id="delivery_user_mobile" placeholder="Mobile Number">
                    </label>
                    <textarea placeholder="Address (Area and Street)*" name="address" id="delivery_user_address"></textarea>
                    <label for="">
                      <input type="text" name="address_1" id="delivery_user_address_1" placeholder="Suite / Apt #">
                    </label>
                    <label for="" class="border-0">
                      <!-- <input type="text" name="country" id="country" placeholder="Country*"> -->
                      <select name="country" id="country" onchange="getState(this)">
                        <option value="">Country*</option>

                        @forelse ($countries as $country)
                        <option value="{{$country->id}}"> {{$country->name}}</option>
                        @empty

                        @endforelse
                      </select>
                    </label>
                    <label for="" class="border-0">
                      <select name="state" id="state">
                        <option value="">State*</option>

                        <!-- <option value="1">California</option>
                            <option value="2">Florida</option> -->
                      </select>
                    </label>
                    <label for="">
                      <input type="text" name="city" id="city" placeholder="City*">
                    </label>
                    <label for="">
                      <input type="text" name="zip_cide" id="zip_code" placeholder="ZIP Code*">
                    </label>
                    <label for="">
                      <input type="text" name="address_nick_name" id="address_nick_name" placeholder="Address Nickname">
                    </label>
                    <input type="submit" onclick="return CheckValidationForQuery()" value="Continue">


                  </form>






                </div>
                <div id="form-error" style="color: red; margin-bottom: 10px;" class="mt-4"></div>
              </div>
              <div class="price-procces-heading">
                <span>3</span>
                <h1> Billing address</h1>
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

                      $toCurrency = Session()->all();
                      $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";
                      if ($d !== "USD" && $d !== "") {
                      $apiData = ExchangeRateHelper::getRateFromUSD($d);

                      if (isset($apiData['conversion_rate'])) {
                      $exchangeRate = (float) $apiData['conversion_rate'];

                      if( $d == $product->currency ) {
                      $convertedAmount = $data['total'] ;
                      } else {
                      $convertedAmount = $data['total'] * $exchangeRate;
                      }

                      $pvalue = round($convertedAmount, 2);
                      echo $d . '&nbsp' . number_format($pvalue, 2);
                      } else {
                      echo "Error retrieving exchange rate.";
                      }
                      } else {
                      echo '$' . number_format($data['total'], 2);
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
                      $convertedAmount = $data['grand_total'] ; } else {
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
                    $convertedAmount = $data['bill_now_total'];
                    } else { $convertedAmount = $data['bill_now_total'] * $exchangeRate; }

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
                    } else { $convertedAmount = $data['bill_later_total'] * $exchangeRate; }


                    $pvalue = round($convertedAmount, 2);
                    echo $d . '&nbsp' . number_format($pvalue, 2);
                    } else {
                    echo "Error retrieving exchange rate.";
                    }
                    } else {
                    echo '$' . number_format($data['bill_later_total'], 2);
                    }
                    @endphp

                    )
                  </b></label>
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
                      <h4>Lorem Ipsum</h4>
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
                      <h4>Lorem Ipsum</h4>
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

      if (msg != "") {
        toastr.error(msg);
        return false;
      } else {
        return true;
      }
    };

    function CheckQueryName() {
      let name = document.getElementById('delivery_user_name').value;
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
      let name = document.getElementById('delivery_user_mobile').value;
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
      let name = document.getElementById('delivery_user_address').value;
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

    $("#delivery_address").submit(function(e) {
      e.preventDefault();
      let formData = new FormData(this);
      // console.log(formData));
      $.ajax({
        // cache: false,
        url: base_url + `storeUserAddress`,
        type: 'POST',
        dataType: 'json',
        data: formData, //form.serialize()
        processData: false,
        contentType: false,
        success: function(res) {
          console.log('res', res);
          if (res.status == 200) {
            window.location = '/billing-address-price-details';
          } else {
            $.each(res.errors, function(field_name, error) {
              toastr.error(error);
            });
          }
        },
        error: function(xhr) {
          // Clear previous error
          $('#form-error').html('');

          if (xhr.responseJSON && xhr.responseJSON.error) {
            const errorMsg = xhr.responseJSON.error;
            toastr.error(errorMsg); // Show toaster message
            $('#form-error').html(errorMsg); // Show in div
          } else {
            const fallbackMsg = "An unexpected error occurred.";
            toastr.error(fallbackMsg);
            $('#form-error').html(fallbackMsg);
          }
        }
      });

    });
  </script>
  <script>
    function handelChangeAddress(e, id) {
      // Hide the address list and update the selected address display
      $('.select-address-list').css('display', 'none');
      $('#select_address').html(e + '...');
      $('#hidden_field').html(`<input type="hidden" name="address_id" value="${id}">`);

      // Clear existing address fields
      $('#delivery_user_name').val('');
      $('#delivery_user_mobile').val('');
      $('#delivery_user_address').val('');
      $('#delivery_user_address_1').val('');
      $('#country').val('');
      $('#state').val('');
      $('#city').val('');
      $('#zip_code').val('');
      $('#address_nick_name').val('');
      $('#delivery_add_id').val('');

      // Fetch the selected address details from the server
      $.ajax({
        url: base_url + `user/get-delivery-address/${id}`,
        type: 'get',
        dataType: 'json',
        success: function(res) {
          let data = res.data;

          // Populate the address fields with the retrieved data
          $('#delivery_user_name').val(data['delivery_address'].full_name);
          $('#delivery_user_mobile').val(data['delivery_address'].mobile);
          $('#delivery_user_address').val(data['delivery_address'].address);
          $('#delivery_user_address_1').val(data['delivery_address'].suite);
          $('#city').val(data['delivery_address'].city);
          $('#zip_code').val(data['delivery_address'].zip_cide);
          $('#address_nick_name').val(data['delivery_address'].address_nick_name);
          $('#delivery_add_id').val(data['delivery_address'].id);

          // Populate the country dropdown
          let country_option = '<option value="">Country*</option>';
          data['countries'].forEach((item) => {
            country_option += `<option value="${item.id}" ${item.id == data['delivery_address'].country_id ? 'selected' : ''}>${item.name}</option>`;
          });
          $('#country').html(country_option);

          // Populate the state dropdown
          $('#state').html(`<option value="${data['delivery_address'].state_id}" selected>${data['delivery_address'].state.name}</option>`);

          // Initialize or update the intl-tel-input plugin with the retrieved country code
          const telInput = $("#delivery_user_mobile");
          const iso2 = data['delivery_address'].iso2; // Assuming 'iso2' is part of the response

          if (!telInput.intlTelInput("getSelectedCountryData").iso2) {
            // Initialize the plugin if not already initialized
            telInput.intlTelInput({
              initialCountry: iso2,
              separateDialCode: true,
              utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.9/js/utils.js"
            });
          } else {
            // Update the selected country if the plugin is already initialized
            telInput.intlTelInput("setCountry", iso2);
          }
        },
        error: function(result) {
          alert(JSON.stringify(result));
        }
      });
    }



    handelChangeAddressReset = () => {
      $('.select-address-list').css('display', 'none');
      $('#select_address').html('Select Address');
      //  address filed reset and hidden files remove
      $('#delivery_user_name').val('');
      $('#delivery_user_mobile').val('');
      $('#delivery_user_address').val('');
      $('#delivery_user_address_1').val('');
      $('#country').val('');
      $('#state').empty('');
      $('#city').val('');
      $('#zip_code').val('');
      $('#address_nick_name').val('');
      $('#delivery_add_id').val('');
      // $('#country').val('').change();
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

  <link href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.9/css/intlTelInput.css" rel="stylesheet" media="screen">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.9/js/intlTelInput.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.9/js/intlTelInput.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.9/js/utils.js"></script>

  <!-- mobile_number_flag -->
  <script>
    $(document).ready(function() {
      var telInput = $("#delivery_user_mobile"),
        errorMsg = $("#error-msg"),
        validMsg = $("#valid-msg");

      // Reusable function to initialize intlTelInput
      function initializeIntlTelInput(initialCountry) {
        telInput.intlTelInput({
          allowExtensions: true,
          formatOnDisplay: true,
          autoFormat: true,
          autoHideDialCode: true,
          autoPlaceholder: true,
          defaultCountry: initialCountry,
          ipinfoToken: "yolo",
          nationalMode: false,
          numberType: "MOBILE",
          preferredCountries: ['sa', 'ae', 'qa', 'om', 'bh', 'kw', 'ma'],
          preventInvalidNumbers: true,
          separateDialCode: true,
          initialCountry: initialCountry,
          geoIpLookup: function(callback) {
            $.get("https://ipinfo.io", function() {}, "jsonp").always(function(resp) {
              var countryCode = resp && resp.country ? resp.country : "";
              callback(countryCode);
            });
          },
          utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.9/js/utils.js",
        });
      }

      // Initialize with desired default country
      initializeIntlTelInput("ae"); // Change "ae" to "in" if needed

      // Reset function
      function reset() {
        telInput.removeClass("error");
        errorMsg.addClass("hide");
        validMsg.addClass("hide");
      }

      // Validate on blur
      telInput.blur(function() {
        reset();
        if ($.trim(telInput.val())) {
          if (telInput.intlTelInput("isValidNumber")) {
            validMsg.removeClass("hide");
          } else {
            telInput.addClass("error");
            errorMsg.removeClass("hide");
          }
        }
      });

      // Reset on keyup / change
      telInput.on("keyup change", reset);
    });
  </script>

  <script>
    var telInput = $("#delivery_user_mobile"),
      errorMsg = $("#error-msg"),
      validMsg = $("#valid-msg");

    // Initialize plugin
    telInput.intlTelInput({
      allowExtensions: true,
      formatOnDisplay: true,
      autoFormat: true,
      autoHideDialCode: true,
      autoPlaceholder: true,
      defaultCountry: "ae",
      ipinfoToken: "yolo",
      nationalMode: false,
      numberType: "MOBILE",
      preferredCountries: ['sa', 'ae', 'qa', 'om', 'bh', 'kw', 'ma'],
      preventInvalidNumbers: true,
      separateDialCode: true,
      initialCountry: "ae",
      geoIpLookup: function(callback) {
        $.get("https://ipinfo.io", function() {}, "jsonp").always(function(resp) {
          var countryCode = (resp && resp.country) ? resp.country : "";
          callback(countryCode);
        });
      },
      utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.9/js/utils.js"
    });

    // Function to update hidden fields
    function updateHiddenFields() {
      // Get the current selected country data
      var countryData = telInput.intlTelInput("getSelectedCountryData");
      if (countryData) {
        // Set the hidden fields
        $("#iso2").val(countryData.iso2); // Country ISO2 code
        $("#phone_code").val(countryData.dialCode); // Phone dial code
      }
    }

    // Update hidden fields on initialization
    updateHiddenFields();

    // Update hidden fields when the country changes
    telInput.on("countrychange", function() {
      updateHiddenFields();
    });

    // Reset validation messages
    var reset = function() {
      telInput.removeClass("error");
      errorMsg.addClass("hide");
      validMsg.addClass("hide");
    };

    // Validate on blur
    telInput.blur(function() {
      reset();
      if ($.trim(telInput.val())) {
        if (telInput.intlTelInput("isValidNumber")) {
          validMsg.removeClass("hide");
        } else {
          telInput.addClass("error");
          errorMsg.removeClass("hide");
        }
      }
    });

    // Reset validation on keyup/change
    telInput.on("keyup change", reset);
  </script>

</body>

</html>