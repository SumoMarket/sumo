<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">



<html xmlns="http://www.w3.org/1999/xhtml">



<head>



  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />



  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, user-scalable=no">



  <title>Payment's Login | SUMO</title>



  <!-- <link rel="icon" type="image/png" href="images/favi-icon.png">



    <link href="css/bootstrap.min.css" rel="stylesheet" type="text/css" />



    <link href="css/bootstrap-theme.min.css" rel="stylesheet" type="text/css" />



    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.15.4/css/all.css">



    <link href="css/animation.css" rel="stylesheet" type="text/css">



    <link href="css/custom.css" rel="stylesheet" type="text/css" />



    <link href="css/style.css" rel="stylesheet" type="text/css" />



    <link href="fonts/stylesheet.css" rel="stylesheet" type="text/css" />



    <link href="css/responsive.css" rel="stylesheet" type="text/css" />



    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">



    <link rel="stylesheet"



      href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css"> -->







  @include('frontend.include.head')



  <!-- CSS -->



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



                  <form action="delivery-address-price-details.html" method="GET">



                    <input type="text" placeholder="Enter Email">



                    <input type="password" placeholder="Password">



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



              <div class="table-responsive">



                <table>



                  <tr>



                    <td>Deals (1)</td>



                    <td>$500.00</td>



                  </tr>



                 <!--  <tr>



                    <td>Delivery Fee</td>



                    <td>Free</td>



                  </tr>



                  <tr>



                    <td>Joing the deal/card check</td>



                    <td>$1</td>



                  </tr>
 -->


                  <tr>



                    <td>Total</td>



                    <td>$549.00</td>



                  </tr>



                </table>



              </div>



              <div class="bill-btn">



                <a href="javascript:void(0);">Billed on when Triggered <b>($0)</b></a>



                <a href="javascript:void(0);">Billed on Fulfilment <b>($500)</b></a>



              </div>



              <div class="price-detail-botm">



                <a href="javascript:void(0);" data-toggle="modal" data-target="#card-charged-popup" data-dismiss="modal"><u>When will my card be charged?</u></a>



                <button type="button" data-toggle="modal" data-target="#confirm-payment-popup" data-dismiss="modal">Register Deal</button>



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







  <!-- Reset-Password-Suc-Popup -->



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



                  <p>Upon registering your interest, a nominal $1 test charge will be conducted on your card. The product charge will only be applied after enough buyers join the deal. The specific amounts at execution and fulfillment are stipulated on the product's advent page, ranging from 0% to 100% at execution*, with the remainder paid upon fulfillment*.</p>
                  <p class="mb-1"><b>Refer to T&C and contract for exact details:</b></p>
                  <p class="mb-1"><b>•</b> Execution: Minimum sales reached to start the deal.</p>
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



                  <img src="images/check.png" alt="">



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



</body>



</html>