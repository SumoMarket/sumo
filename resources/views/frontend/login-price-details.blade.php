<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, user-scalable=no">
  <title>Cart | SUMO</title>
  @include('frontend.include.head')

</head>

<body>

  <!-- Header-Section -->

  @include('frontend.include.header')

  <!-- Header-Section -->

  <!-- Main-Section -->

  <main>

    <!-- Market-Place-Section -->

    <div class="price-wrapper">
      <div class="container">
        <div class="row">

          <div class="col-lg-8 col-md-6">

            <div class="price-procces">
              <div class="price-procces-heading active">

                <span>1</span>

                <h1>Login or Signup</h1>
              </div>

              <div class="price-procces-inner">
                <div class="pay-login">
                  <form id="user_login">

                    @csrf

                    <input type="text" placeholder="Enter Email" id="user_email_login">
                    <input type="password" placeholder="Password" id="user_password_login">

                    <a href="javascript:void(0);" data-toggle="modal" data-target="#forgot-popup" data-dismiss="modal">Forgot Password?</a>
                    <input type="submit" value="Login">

                  </form>
                  <a href="javascript:void(0);" data-toggle="modal" data-target="#sign-up-popup" data-dismiss="modal" class="pay-login-btn">Not a Member? Join here</a>

                </div>
              </div>

              <div class="price-procces-heading">

                <span>2</span>

                <h1>Delivery Address</h1>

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
              <h2></h2>
              <div class="table-responsive">
                <table>

                  <tr>

                    <td>Deals</td>

                    <td>
                      @php

                      $toCurrency = Session()->all();
                      $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";
                      if ($d !== "") {
                      if ($d !== "USD") {
                      $apiData = ExchangeRateHelper::getRateFromUSD($d);

                      // Extract exchange rate from the API response
                      if (isset($apiData['conversion_rate'])) {
                      $exchangeRate = (float) $apiData['conversion_rate'];
                      if($d == $product->currency ){
                      $convertedAmount = $data['total'];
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
                      } else {
                      echo '$' . number_format($data['total'], 2);
                      }
                      @endphp

                    </td>

                  </tr>

                  <!--    <tr>

                    <td>Delivery Fee</td>

                    <td>{{$data['delivery_fee'] == 0 ?'Free': number_format($data['delivery_fee'],2)}}</td>

                  </tr>

                  <tr>

                    <td>Joing the deal/card check</td>

                    <td>

                      @php
                      $toCurrency = Session()->all();
                      $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";
                      if ($d !== "") {
                      if ($d !== "USD") {

                      $baseUrl = env('EXCHANGE_RATE_API_BASE');
                      $apiUrl = "{$baseUrl}/pair/USD/{$d}";
                      $apiResponse = file_get_contents($apiUrl);
                      $apiData = json_decode($apiResponse, true);

                      // Extract exchange rate from the API response
                      if (isset($apiData['conversion_rate'])) {
                      $exchangeRate = (float) $apiData['conversion_rate'];
                      $convertedAmount = $data['card_check'] * $exchangeRate;
                      $pvalue = round($convertedAmount, 2);
                      echo $d . '&nbsp' . number_format($pvalue, 2);
                      } else {
                      echo "Error retrieving exchange rate.";
                      }
                      } else {
                      echo '$' . number_format($data['card_check'], 2);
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
                      if ($d !== "") {
                      if ($d !== "USD") {

                      $apiData = ExchangeRateHelper::getRateFromUSD($d);

                      // Check if the response contains the conversion rate
                      if (isset($apiData['conversion_rate'])) {
                      $exchangeRate = (float) $apiData['conversion_rate'];
                      if($d == $product->currency ){
                      $convertedAmount = $data['grand_total'];
                      } else {
                      $convertedAmount = $data['grand_total'] * $exchangeRate;
                      }

                      $pvalue = round($convertedAmount, 2);
                      echo $d . '&nbsp' . number_format($pvalue, 2);
                      } else {
                      echo "Error: Unable to fetch exchange rate.";
                      }
                      } else {
                      echo '$' . number_format($data['grand_total'], 2);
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



                <label>Broker Paid when Triggered <b>(

                    @php

                    $toCurrency = Session()->all();
                    $d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";
                    if ($d !== "") {
                    if ($d !== "USD") {
                    $apiData = ExchangeRateHelper::getRateFromUSD($d);

                    // Check if the response contains the conversion rate
                    if (isset($apiData['conversion_rate'])) {
                    $exchangeRate = (float) $apiData['conversion_rate'];
                    if($d == $product->currency){
                    $convertedAmount = $data['bill_now_total'] ;
                    } else {
                    $convertedAmount = $data['bill_now_total'] * $exchangeRate;
                    }


                    $pvalue = round($convertedAmount, 2);
                    echo $d . '&nbsp' . number_format($pvalue, 2);
                    } else {
                    echo "Error: Unable to fetch exchange rate.";
                    }
                    } else {
                    echo '$' . number_format($data['bill_now_total'], 2);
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
                    if ($d !== "") {
                    if ($d !== "USD") {
                    $apiData = ExchangeRateHelper::getRateFromUSD($d);

                    // Check if the response contains the conversion rate
                    if (isset($apiData['conversion_rate'])) {
                    $exchangeRate = (float) $apiData['conversion_rate'];
                    if($d == $product->currency){
                    $convertedAmount = $data['bill_later_total'] ;
                    } else {
                    $convertedAmount = $data['bill_later_total'] * $exchangeRate;
                    }


                    $pvalue = round($convertedAmount, 2);
                    echo $d . '&nbsp' . number_format($pvalue, 2);
                    } else {
                    echo "Error: Unable to fetch exchange rate.";
                    }
                    } else {
                    echo '$' . number_format($data['bill_later_total'], 2);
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


  @include('frontend.include.footer')



  <script>
    $(document).ready(function() {



      // toastr.success('success');



      // $('#cart_counter').html(4);



      // console.log('jkjk','{{auth_user()}}');



      // return false;



      // if('{{auth_user()}}')



      // {



      //   window.location = '/delivery-address-price-details';



      // }















      let list = ` <div class="cart-pro">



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
    $('#user_login').on('submit', function(e) {
      e.preventDefault();
      let user_email = $("#user_email_login").val();
      let password = $("#user_password_login").val();
      let _token = $("input[name=_token]").val();

      $.ajax({

        url: base_url + "user_login",
        type: "POST",

        data: {
          email: user_email,
          user_password: password,
          _token: _token
        },
        success: function(response) {
          if (response.status == 200) {
            window.location = '/delivery-address-price-details';
            // location.reload();

          } else {

            // document.getElementById("msgshow").innerHTML = "Email And Mobile are Wrong?";

            toastr.error('Email And Mobile are Wrong?');

          }

        }

      });

    });
  </script>

</body>

</html>