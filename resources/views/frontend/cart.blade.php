<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

@php
$toCurrency = Session()->all();
$d = array_key_exists('currecyname', $toCurrency) ? $toCurrency['currecyname'] : "";

if ($d !== "") {
if ($d !== "USD") {
$apiData = ExchangeRateHelper::getRateFromUSD($d);

// Extract exchange rate if available
if (isset($apiData['conversion_rate'])) {
$exhangeRate = (float) $apiData['conversion_rate'];
} else {
$exhangeRate = ""; // Default to empty if API doesn't return expected data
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
  var currencyName = "{{ $d }}";
</script>

<script>
  let charancysymbol = "<?php echo $d; ?>";
  let exchangevalue = "<?php echo $exhangeRate; ?>";
</script>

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

  @if (!auth_user())

  <script>
    $(document).ready(() => {
      $('#cartpopup').click(function(e) {
        e.preventDefault();
        $('#sign-in-popup').modal('show');
      });
    });
  </script>

  @endif

  <main>

    <!-- Market-Place-Section -->

    @if (!auth_user())

    <div class="cart-wrapper">

      <div class="container">

        <form action="{{route('checkout')}}" method="post">

          @csrf

          <div class="row">

            <div class="col-lg-12">

              <div class="heading-in">

                <h5>Cart</h5>

              </div>

            </div>

            <div class="col-lg-12" id="cart_item_list">
              <h4 style="text-align: center;" id="cartpopup"><a href="">Please login </a>in order to complete the checkout / deal registration process.</h4>
              </br></br>
              </br>
              </br>


            </div>

            <div class="col-lg-4 col-md-6" style="display:none">

              <div class="price-detail">

                <h1>Price Details</h1>

                <div class="table-responsive">

                  <table>

                    <tr>

                      <td>Deals</td>

                      <td id="total">$00.00</td>

                    </tr>

                    <!-- <tr>

                      <td>Delivery Fee</td>

                      <td id="delivary">Free</td>

                    </tr>

                    <tr>

                      <td>Joing the deal/card check</td>

                      <td id="card_check">$0.00</td>

                    </tr> -->

                    <tr>

                      <td>Total</td>

                      <td id="grand_total">$00.00</td>

                    </tr>

                  </table>

                </div>

                <div class="bill-btn">

                  <label href="javascript:void(0);">Billed when Triggered <b id="billed_now">($0.00)</b></label>

                  <label href="javascript:void(0);">Billed on Fulfilment <b id="billed_later">($0.00)</b></label>

                </div>

                <div class="price-detail-botm">

                  <a href="javascript:void(0);" data-toggle="modal" data-target="#card-charged-popup" data-dismiss="modal"><u>When will my card be charged?</u></a>

                  <button type="submit" id="register" disabled>Register Deal</button>

                </div>

              </div>

            </div>



          </div>

        </form>

      </div>

    </div>

    @else

    <div class="cart-wrapper">

      <div class="container">

        <form action="{{route('checkout')}}" method="post">

          @csrf

          <div class="row">

            <div class="col-lg-12">

              <div class="heading-in">

                <h5>Cart</h5>

              </div>

            </div>

            <div class="col-lg-8 col-md-6" id="cart_item_list">
            </div>

            <div class="col-lg-4 col-md-6">

              <div class="price-detail">

                <h1>Price Details</h1>

                <div class="table-responsive">

                  <table>

                    <tr>
                      @php
                      @endphp
                      <td>Deals</td>

                      <td id="total">
                        ${{--$data['total']--}}
                      </td>

                    </tr>

                    <!-- <tr>

                      <td>Delivery Fee</td>

                      <td id="delivary">{{--$data['delivery_fee'] == 0? 'Free':'$'.$data['delivery_fee']--}}</td>

                    </tr>

                    <tr>

                      <td>Joing the deal/card check</td>

                      <td id="card_check">${{--$data['card_check']--}}</td>

                    </tr> -->

                    <tr>

                      <td>Total</td>

                      <td id="grand_total">${{-- $data['grand_total'] --}}</td>

                    </tr>

                  </table>

                </div>

                <div class="bill-btn">

                  <label href="javascript:void(0);">Billed when Triggered <b id="billed_now">(${{-- $data['grand_total'] --}})</b></label>

                  <label href="javascript:void(0);">Billed on Fulfilment <b id="billed_later">($0)</b></label>

                </div>

                <div class="price-detail-botm">

                  <a href="javascript:void(0);" data-toggle="modal" data-target="#card-charged-popup" data-dismiss="modal"><u>When will my card be charged?</u></a>

                  <button type="submit" id="register" disabled>Register Deal</button>

                </div>

              </div>

            </div>
          </div>

        </form>

      </div>

    </div>

    @endif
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
                  <p>Upon registering your interest, a nominal $1 test charge will be conducted on your card. The product charge will only be applied after enough buyers join the deal. The specific amounts at Triggered and fulfillment are stipulated on the product's advent page, ranging from 0% to 100% at completion*, with the remainder paid upon fulfillment*.</p>
                  <p class="mb-1"><b>Refer to T&C and contract for exact details:</b></p>
                  <p class="mb-1"><b>•</b> Completion: Minimum sales reached to start the deal.</p>
                  <p><b>•</b> Fulfillment: Product considered delivered.</p>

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
      RefreshMethod()
    });




    function RefreshMethod() {



      $('#total').html('$00.00');

      $('#delivary').html('Free');

      $('#card_check').html('$00.00');

      $('#grand_total').html('$00.00');

      $('#billed_now').html('($00.00)');

      $('#billed_later').html('($00.00)');

      $('#register').prop('disabled', true);

      $('.loading').hide()

      $.ajaxSetup({

        headers: {

          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

        }

      });

      let cart_item = [];

      cart_item = localStorage.getItem("cart_items");

      // when user not login==================================



      if ('{{!auth_user()}}') {

        if (cart_item.length > 0) {







          $.ajax({

            headers: {

              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

            },

            // cache: false,

            url: base_url + `getCartItems`,

            type: 'post',

            dataType: 'json',

            data: JSON.stringify({
              cart_item
            }),

            processData: false,
            contentType: "application/json; charset=utf-8",
            success: function(res) {
              console.log('res', res);
              $('.loading').hide();
              if (res.status == 200 && res.login == 'no') {

                let cart_list = '';
                // console.log('responce',JSON.parse(localStorage.getItem('ExploreDealList')));
                res.data ? res.data.map((item, index) => {

                    if (item.product_deals_count != item.unit) {

                      cart_list += `            

                <div class="cart-pro">

                  <input type="checkbox" name="items[]" value="${item.id}"  checked>

                  <div class="cart-pro-in">

                    <div class="cart-pro-image">

                      <img src="/broker/upload/images/${item.product_image}" alt="">

                    </div>

                    <div class="cart-pro-text">

                      <div class="delete-btn"><a href="javascript:void(0);" onclick="cart_delete(${item.id})"><img src="frontend/images/delete.png" alt=""></a></div>

                      <h1>${item.product_name}</h1>

                      <p>${item.description}</p>

                      <h2>$ 
                    
                      ${item.selling_price.toFixed(2)}
                      
                      </h2>

                      <h3 >${item.product_deals_count}/${item.unit} committed</h3>

                      <div class="deal-range-wrap">

                    
                   
                      <meter id="disk_d" value="${(item.product_deals_count / item.unit)}">${Math.round((item.product_deals_count / item.unit)*100)}%</meter>

                        <span>${Math.round((item.product_deals_count / item.unit)*100)}%</span>

                      </div>

                      <div class="summary-inner-bottom">

                        <div class="summary-inner-bottom-number">

                          <div class="input-group-button">

                            <button type="button" class="button hollow circle" onclick="decrease(${item.id})" data-quantity="minus" data-field="quantity-1">

                            <i class="fal fa-minus"></i>

                            </button>

                          </div>

                          <input class="input-group-field" type="number" id="number_${item.id}" name="quantity[]" onchange="handelChange(${item.id},${item.product.unit},${item.product.product_deals_count})" value="${item.qty}" min="1">

                          <div class="input-group-button">

                            <button type="button" class="button hollow circle" onclick="increase(${item.id},${item.product.unit},${item.product.product_deals_count})" data-quantity="plus" data-field="quantity-1">
                        
                            <i class="fal fa-plus"></i>

                            </button>

                          </div>

                        </div>

                      </div>

                    </div>

                  </div>

                </div>`;
                    }
                  }) :

                  cart_list += `	

                <tr>

                  <td>

                    <p>data not found...!</p>

                  </td>

                </tr>`;

                ;

                $('#cart_item_list').html(cart_list);



                console.log('res', res);




                $('#total').html(exchangevalue != "" ? currencyy + ' ' + (Math.round(exchangevalue * res.total_data.total * 100) / 100).toFixed(2) :
                  "$ " + res.total_data.total);

                $('#delivary').html(res.total_data.delivery_fee <= 0 ? 'Free' : res.total_data.delivery_fee);

                $('#card_check').html('$' + res.total_data.card_check);

                $('#grand_total').html('$' + res.total_data.grand_total);

                $('#billed_now').html(`($${res.total_data.bill_now_total})`);

                $('#billed_later').html(`($${res.total_data.bill_later_total ? res.total_data.bill_later_total : res.total_data.grand_total })`);

                $('#register').prop('disabled', false);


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



        } else {

          $('.loading').hide()

          let cart_list = `	

                <tr>

                  <td>

                    <p>data not found...!</p>

                  </td>

                </tr>`;

          ;

          $('#cart_item_list').html(cart_list);

        }

      } else {

        // when user login==================================



        $.ajax({

          // cache: false,

          url: base_url + `getCartItems`,

          type: 'post',

          dataType: 'json',

          data: JSON.stringify({
            cart_item
          }),

          processData: false,

          contentType: "application/json; charset=utf-8",

          success: function(res) {

            console.log('res', res);

            $('.loading').hide()

            if (res.status == 200 && res.login == 'yes')

            {
              localStorage.removeItem('cart_items');

              localStorage.removeItem('cart_count');

              let cart_list = '';

              if (res.data.length) {


                res.data.map((item, index) => {

                  console.log(exchangevalue);
                  if (item.product.product_deals_count != item.product.unit) {
                    cart_list += `            

                  <div class="cart-pro">

                    <input type="checkbox" name="items[]" value="${item.id}" class="select_item" onchange="selectCart()" checked>

                    <div class="cart-pro-in">

                      <div class="cart-pro-image">

                        <img src="/broker/upload/images/${item.product.product_image}" alt="">

                      </div>

                      <div class="cart-pro-text">

                        <div class="delete-btn"><a href="javascript:void(0);" onclick="cart_delete(${item.id})"><img src="frontend/images/delete.png" alt=""></a></div>

                        <h1>${item.product.product_name}</h1>

                        <p>${item.product.product_description}</p>

                        <h2>
                          ${charancysymbol.trim() ? charancysymbol : '$'} 
                           ${
                              currencyName == item.product.currency 
                              ? (charancysymbol.trim() 
                                  ? (item.product.selling_price).toFixed(2) 
                                  : item.product.selling_price.toFixed(2)
                                ) 
                              : (charancysymbol.trim() 
                                  ? (Math.round(exchangevalue * item.product.selling_price_usd * 100) / 100).toFixed(2) 
                                  : item.product.selling_price_usd.toFixed(2)
                                )
                          }
                        </h2>

                        <h3>${item.product.product_deals_count}/${item.product.unit} committed</h3>

                        <div class="deal-range-wrap">

                        <meter id="disk_d" value="${(item.product.product_deals_count / item.product.unit)}">${Math.round((item.product.product_deals_count / item.product.unit)*100)}%</meter>

                         <span>${Math.round((item.product.product_deals_count / item.product.unit)*100)}%</span>

                        </div>

                        <div class="summary-inner-bottom">

                          <div class="summary-inner-bottom-number">

                            <div class="input-group-button">

                              <button type="button" class="button hollow circle" onclick="decrease(${item.id})" data-quantity="minus" data-field="quantity-1">

                              <i class="fal fa-minus"></i>

                              </button>

                            </div>

                            <input class="input-group-field" type="number" id="number_${item.id}" name="quantity[]" onchange="handelChange(${item.id},${item.product.unit},${item.product.product_deals_count})" value="${item.qty ?? 1}" min="1">

                            <div class="input-group-button">

                              <button type="button" class="button hollow circle"  onclick="increase(${item.id},${item.product.unit},${item.product.product_deals_count})" data-quantity="plus" data-field="quantity-1">

                              <i class="fal fa-plus"></i>

                              </button>

                            </div>

                          </div>

                        </div>

                      </div>

                    </div>

                  </div>`;
                  }
                });

              } else {



                let cart_list = `	

                <tr>

                  <td>

                    <p>data not found...!</p>

                  </td>

                </tr>`;

                ;

              }

              $('#cart_item_list').html(cart_list);

              console.log('cart_list--.', res.total_data.bill_later_total);
              let currencyy = charancysymbol.trim();
              let totalamount = exchangevalue * res.total_data.total;
              let card_checkk = exchangevalue * res.total_data.card_check;
              let totaldataaa = exchangevalue * res.total_data.grand_total;
              let billNoww = exchangevalue * res.total_data.bill_now_total;
              let billedLaterr = exchangevalue * res.total_data.bill_later_total;


              // $('#total').html(

              //   exchangevalue != "" ? currencyy + ' ' + (Math.round(totalamount * 100) / 100).toFixed(2) :
              //   "$ " + res.total_data.total
              // );
              $('#total').html(
                currencyName != res.data[0].product.currency ?
                (exchangevalue != "" ?
                  `${currencyy} ${(Math.round(totalamount * 100) / 100).toFixed(2)}` :
                  `$ ${(Math.round(res.total_data.total * 100) / 100).toFixed(2)}`
                ) :
                currencyy + ' ' + res.total_data.total
              );


              $('#delivary').html(res.total_data.delivery_fee <= 0 ? 'Free' : res.total_data.delivery_fee);

              $('#card_check').html(

                exchangevalue != "" ? currencyy + ' ' + (Math.round(card_checkk * 100) / 100).toFixed(2) :
                "$ " + res.total_data.card_check);


              $('#grand_total').html(
                currencyName != res.data[0].product.currency ?
                (exchangevalue != "" ?
                  `${currencyy} ${(Math.round(totaldataaa * 100) / 100).toFixed(2)}` :
                  `$ ${(Math.round(res.total_data.grand_total * 100) / 100).toFixed(2)}`
                ) :
                currencyy + ' ' + res.total_data.grand_total
              );

              $('#billed_now').html(
                currencyName != res.data[0].product.currency ?
                (exchangevalue != "" ?
                  `${currencyy} ${(Math.round(billNoww * 100) / 100).toFixed(2)}` :
                  `$ ${(Math.round(res.total_data.bill_now_total * 100) / 100).toFixed(2)}`
                ) :
                currencyy + ' ' + res.total_data.bill_now_total
              );

              $('#billed_later').html(
                currencyName != res.data[0].product.currency ?
                (exchangevalue != "" ?
                  `${currencyy} ${(Math.round(billedLaterr * 100) / 100).toFixed(2)}` :
                  `$ ${(Math.round(res.total_data.bill_later_total * 100) / 100).toFixed(2)}`
                ) :
                currencyy + ' ' + res.total_data.bill_later_total
              );


              $('#register').prop('disabled', false);
              $.ajax({

                url: "/login_user_cart_count",

                type: "get",

                processData: false,

                contentType: false,

                success: function(response) {

                  if (response.status == 200) {
                    $('#cart_counter_auth_user').html(response.cart_count);

                  } else {

                    toastr.error('Email And Mobile are Wrong?');

                  }

                }

              });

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



      cart_count_update();

    }





    function cart_update(id, qty = 1) {

      let user = '{{$user_id}}';

      if (user) {



        let user_id = '{{$user_id}}';

        $.ajax({

          // cache: false,

          url: '{{route("cart_update")}}',

          type: 'POST',

          dataType: 'json',

          data: JSON.stringify({
            id,
            qty
          }),

          processData: false,

          contentType: "application/json; charset=utf-8",

          success: function(res) {

            console.log('res', res);

            if (res.status == 200)

            {

              toastr.success('success..!')

              // $('#delivery-address').modal('hide');

              // setTimeout(location.reload(),2000) ;

              // RefreshMethod()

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



      } else {



        // local storage card update ==============



        // add_to_cart = (id,qty)=>

        //   {

        console.log(id);

        // let qty = $("input[name='quantity']").val();

        let get_cart_items = JSON.parse(localStorage.getItem('cart_items'));

        let data = [];

        if (get_cart_items)

        {

          console.log('get_cart_items')

          data = get_cart_items;

          let upd_obj = data.findIndex((obj => obj.product_id == id));

          if (upd_obj != -1) {

            data[upd_obj].qty = parseInt(qty);

            localStorage.removeItem('cart_items');

            localStorage.setItem('cart_items', JSON.stringify(data));



          } else {

            data.push({
              'product_id': e,
              'qty': qty
            });

          }



        } else {

          data.push({
            'product_id': e,
            'qty': qty
          });

        }

        localStorage.setItem('cart_items', JSON.stringify(data));



        toastr.success('Cart Item Added');

        // setTimeout(location.reload(), 3000);

        // }



      }

      RefreshMethod();

    }

    function cart_delete(id) {

      let user_id = '{{$user_id}}';

      if (user_id) {



        $.ajax({

          // cache: false,

          url: '{{route("cart_delete")}}',

          type: 'POST',

          dataType: 'json',

          data: JSON.stringify({
            id
          }),

          processData: false,

          contentType: "application/json; charset=utf-8",

          success: function(res) {

            if (res.status == 200)

            {

              toastr.success('success..!')

              location.reload()



              // $('#delivery-address').modal('hide');

              // setTimeout(location.reload(),2000) ;

              RefreshMethod()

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



      } else {

        let get_cart_items = JSON.parse(localStorage.getItem('cart_items'));

        let data = [];

        if (get_cart_items)

        {

          console.log('get_cart_items')

          data = get_cart_items;

          let upd_obj = data.findIndex((obj => obj.product_id == id));

          console.log('upd_obj', upd_obj);

          if (upd_obj != -1) {

            data = data.splice(upd_obj + 1, 1);

            localStorage.removeItem('cart_items');

            localStorage.setItem('cart_items', JSON.stringify(data));

            // location.reload();

            RefreshMethod()

          }

          // else{

          //   data.push({'product_id':e,'qty':qty});

          // }

        } else {

          data.push({
            'product_id': e,
            'qty': qty
          });

        }

        localStorage.setItem('cart_items', JSON.stringify(data));



        toastr.success('Cart Item Added');



      }

    }



    function cart_count_update() {



      let data = [];

      data = JSON.parse(localStorage.getItem('cart_items'));

      // console.log('data',data);

      let cart_counter = 0;



      if (data != null) {

        data.map((item, ind) => {

          console.log('item', item);

          cart_counter = (parseInt(cart_counter) + parseInt(item.qty));

        })

      }



      console.log('cart_counter', cart_counter);

      localStorage.setItem('cart_count', cart_counter);

      $('#cart_counter').html(localStorage.getItem('cart_count') ?? 0);



    }





    function increase(e, unit, deal) {

      let qty = $('#number_' + e).val();
      let rr = $('#fname').val();





      let newqty = parseInt(qty) + 1;

      if (deal + newqty > unit) {
        toastr.error('Sorry! you reached maximum limit for this product!');
        return 0;
      }

      cart_update(e, newqty);

      $('#number_' + e).val(newqty);



      if ('{{$user_id}}') {

        location.reload()

      } else {

        cart_count_update();

      }

    }



    function decrease(e) {

      let qty = $('#number_' + e).val();

      if (qty >= 2) {

        let newqty = parseInt(qty) - 1;

        cart_update(e, newqty)

        $('#number_' + e).val(newqty);

      }

      if ('{{$user_id}}') {

        location.reload()

      } else {

        cart_count_update();

      }





    }



    function handelChange(e, unit, deal) {
      // console.log(unit,deal);

      //  console.log('e',e,);
      //console.log('unit',unit,);
      var qty = $('#number_' + e).val();

      //console.log('qty', qty)
      //console.log(parseInt(deal) + parseInt(qty))


      if (parseInt(deal) + parseInt(qty) > unit) {
        toastr.error('Sorry! you reached maximum limit for this product!');
        $('#number_' + e).val(1)
        return 0;
      }

      if (qty <= 0 || qty == '') {

        $('#number_' + e).val(1);

        qty = 1;

      }



      cart_update(e, qty)

      let data = JSON.parse(localStorage.getItem('cart_items'));

      let cart_counter = 0;

      if ('{{$user_id}}') {

        location.reload()

      } else {

        cart_count_update();

      }

    }
  </script>



  <script>
    function selectCart() {

      //  let chek =  $('.select_item :checked').val();

      let cart_ids = [];

      $("input[name='items[]']:checked").each(function() {

        // console.log($(this).val());

        cart_ids.push($(this).val());

      });

      if (cart_ids.length > 0) {

        console.log(cart_ids.length);

        let formData = new FormData()

        formData.append('id', cart_ids)

        $.ajax({

          headers: {

            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

          },

          type: 'POST',

          url: '{{route("getCartSelectItemsTotal")}}',

          data: {

            id: formData

          },

          dataType: "json",

          processData: false,

          contentType: false,

          success: function(response) {

            if (response) {



            } else {

              console.log('Error')

            }

          }

        });

        //               $.ajaxSetup({

        //                 headers: {

        //                           'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

        //                       }

        //                   });

        // // =======================================================================

        //               $.ajax({



        //               // cache: false,

        //               url: '{{route("getCartSelectItemsTotal")}}',

        //               type: 'post',

        //               dataType: 'json',

        //               data:2,//JSON.stringify({cart_ids}),

        //               // processData: false,

        //               contentType: "application/json; charset=utf-8",

        //               // contentType: false,

        //               success: function (res) {

        //                 console.log('res',res);

        //                 // $('.loading').hide()

        //             if(res.status == 200 && res.login == 'yes')

        //             {

        //               console.log('fsdjfghsh');



        //               // =======================================================================



        //             }else{

        //               console.log('ffffffff');

        //             }

        //             },

        //             error: function (result) {

        //               // alert(JSON.stringify(result));

        //               console.log(result);

        //             }



        //           });





      }

    }
  </script>



</body>

</html>