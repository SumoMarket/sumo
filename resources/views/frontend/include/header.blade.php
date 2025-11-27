
@php
$toCurrency= Session()->all();
$d= array_key_exists('currecyname',$toCurrency) ? $toCurrency['currecyname'] : "";

@endphp



<header>
    <div class="loading" style="display:none;"></div>
  <input type="hidden" id="base_url" value="{{config('app.base_url')}}">
  <script>
    const base_url = document.getElementById('base_url').value;
  </script>
  <!-- WEB-HEADER -->
  <!-- Top-Strip -->
  <div class="top-strip">

    <div class="container">

      <div class="row align-items-center">

        <div class="col-lg-12 col-md-12">

          <div class="top-inner">
            <div class="currency-inner">
              <select name="currency" id="dropdown_selector">
                <option value="USD"  {{ $d != "USD" ?  $d : 'selected' }}>USD - United States Dollar</option>
                <option value="AED"  {{ $d != "AED" ?  $d : 'selected' }}>AED - United Arab Emirates Dirham</option>
                <option value="INR"  {{ $d != "INR" ?  $d : 'selected' }}>INR - Indian Rupee</option>
                <option value="AUD"  {{ $d != "AUD" ?  $d : 'selected' }}>AUD - Australian Dollar</option>
                <option value="SGD"  {{ $d != "SGD" ?  $d : 'selected' }}>SGD - Singapore Dollar</option>
                <option value="QAR"  {{ $d != "QAR" ?  $d : 'selected' }}>QAR - Qatari Rial</option>
                <option value="EUR"  {{ $d != "EUR" ?  $d : 'selected' }}>EUR - Euro</option>
                <option value="GBP"  {{ $d != "GBP" ?  $d : 'selected' }}>GBP - British Pound Sterling</option>
                <option value="MYR"  {{ $d != "MYR" ?  $d : 'selected' }}>MYR - Malaysian Ringgit</option>
                <option value="CAD"  {{ $d != "CAD" ?  $d : 'selected' }}>CAD - Canadian Dollar</option>
                <option value="NZD" {{ $d != "NZD" ?  $d : 'selected' }} >NZD - New Zealand Dollar</option>
                <option value="THB" {{ $d != "THB" ?  $d : 'selected' }}>THB - Thai Baht</option>
                <option value="JOD" {{ $d != "JOD" ?  $d : 'selected' }}>JOD - Jordanian Dinar</option>
                <option value="MAD" {{ $d != "MAD" ?  $d : 'selected' }}>MAD - Moroccan Dirham</option>
                <option value="XCD" {{ $d != "XCD" ?  $d : 'selected' }}>XCD -Eastern Caribben Dollar</option>
                <option value="HKD" {{ $d != "HKD" ?  $d : 'selected' }}>HKD - Hong Kong Dollar</option>
                <option value="SGD" {{ $d != "SGD" ?  $d : 'selected' }}>SGD - Singapore Dollar</option>
                <option value="AMD" {{ $d != "AMD" ?  $d : 'selected' }}>AMD - Armenian Dram</option>
                <option value="XAF" {{ $d != "XAF" ?  $d : 'selected' }}>XAF - Central African CFA Franc</option>
                <option value="XPF" {{ $d != "XPF" ?  $d : 'selected' }}>XPF -  CPF Franc</option>
                <option value="CHF" {{ $d != "CHF" ?  $d : 'selected' }}>CHF -  Swiss Franc</option>
                <option value="XOF" {{ $d != "XOF" ?  $d : 'selected' }}>XOF -  West African CFA franc</option>
                <option value="ANG" {{ $d != "ANG" ?  $d : 'selected' }}>ANG -  Netherlands Antillean Guilder</option>
                <option value="DKK" {{ $d != "DKK" ?  $d : 'selected' }}>DKK -  Danish Krone</option>
                <option value="TRY" {{ $d != "TRY" ?  $d : 'selected' }}>TRY -  Turkish Lira</option>
                <option value="MRU" {{ $d != "MRU" ?  $d : 'selected' }}>MRU -  Mauritanian Ouguiya</option>
                <option value="GBP" {{ $d != "GBP" ?  $d : 'selected' }}>GBP -  Sterling</option>
                <option value="SHP" {{ $d != "SHP" ?  $d : 'selected' }}>SHP -  Saint Helena Pound</option>
                <option value="FKP" {{ $d != "FKP" ?  $d : 'selected' }}>FKP -  Falkland Islands Pound</option>
                <option value="ZAR" {{ $d != "ZAR" ?  $d : 'selected' }}>ZAR -  South African Rand</option>
                <option value="RUB" {{ $d != "RUB" ?  $d : 'selected' }}>RUB -  Russian Rouble</option>
                <option value="ILS" {{ $d != "ILS" ?  $d : 'selected' }}>ILS -  Israeli New Shekel</option>
              </select>
            </div>
            <form action="">
              <button type="button" onclick="category_fetch()"> <span id="cat_drop_down_text" style="color:#0A0A0A;">All </span> <i class="fas fa-caret-down"></i></button>
              <div class="search-drop">
                <ul id="category_list">
                </ul>
              </div>
              <label for="">
                <input type="text" placeholder="Search With Products Name..." id="val_search" onkeyup="searchHandel(this)">
                <i class="fal fa-search"></i>
              </label>
              <div class="search-drop-list">

                <ul id="search_list_item">

                </ul>

              </div>

            </form>

            <div class="top-social">

              <ul>

                @if(session('login_id'))

                <li><a href="#" data-toggle="modal" data-target="#logout" data-dismiss="modal">Logout</a></li>

                <li>

                  <a href="{{route('cart')}}"><span id="cart_counter_auth_user">0</span><i class="fal fa-shopping-cart"></i></a>

                </li>

                @else

                <li><a href="javascript:void(0);" class="show-modal" data-toggle="modal" data-target="#sign-in-popup">Sign In</a></li>

                <li>

                  <a href="{{route('cart')}}"><span id="cart_counter">0</span><i class="fal fa-shopping-cart"></i></a>

                </li>

                @endif

              </ul>

            </div>

          </div>

        </div>

      </div>

    </div>

  </div>

  <!-- Top-Strip -->

  <!-- Nav-Strip -->

  <div class="nav-wrap">

    <div class="container">

        <div class="row align-items-center {{ request()->path() === 'broker-pre-registration' ? 'justify-content-center' : 'justify-content-between' }}">

        <div class="nav-in">

          <ul>

            <li><a href="/" id="home"><img src="{{asset('frontend/images/logo_header_one.png')}}" alt=""></a></li>

          </ul>

        </div>
        @if (request()->path() !== 'broker-pre-registration')
            <div class="nav-in">

            <ul>
               
                <li><a href="/why-sumo" id="getExploreDeals">Why Sumo</a></li>
                {{-- <li><a href="/getExploreDeals" id="getExploreDeals">Deals</a></li> --}}

                <li><a href="/how-sumo-works" id="how-sumo-works">How Sumo Works</a></li>

                <li><a href="/faq" id="faq">FAQ</a></li>

                <li><a href="/resources" id="resources">Resources</a></li>

            </ul>

            </div>

            <div class="nav-in">

            <ul>




                {{-- @if(session('login_id')!= null) --}}

                <li><a href="{{route('user.profile')}}" class="get-btn" id="buyer_dashboard">Buyer Dashboard</a></li>
                {{-- @if(session('broker_login_id') == null) --}}
                    {{-- @if(session('broker_login_id') != null) --}}

                    @if(session('login_id')!= null)
                        @if(session('broker_login_id') != null)
                            <li><a href="{{route('broker_profile')}}" class="get-btn" id="broker_dashboard">Broker Dashboard</a></li>
                        @else
                            <li>
                                <a href="javascript:void(0);" class="get-btn" {{-- data-toggle="modal" data-target="#exampleModal" --}} {{-- onclick="sell_sumo_modal(`{{session('login_id')}}`)"  --}}id="broker_sumo_dashboard">Broker Dashboard</a>
                            </li>
                        @endif
                    @else
                        <li><a href="{{route('broker_profile')}}" class="get-btn" id="broker_dashboard">Broker Dashboard</a></li>
                    @endif
                <!-- <li><a href="#" class="get-btn"  data-toggle="modal" data-target="#sign-in-popup">Dashboard</a></li> -->
                {{-- @else

                    @if(session('broker_login_id') != null)

                    <li><a href="{{route('broker_profile')}}" class="get-btn">Broker Dashboard</a></li>

                    @else

                    <li><a href="#" class="get-btn" data-toggle="modal" data-target="#sign-in-popup-broker">Sell on Sumo</a></li>

                    @endif
                @endif --}}

            </ul>

            </div>
        @endif
      </div>

    </div>

  </div>
  <div class="mobile-nav">
    <div class="container">
      <div class="row">
        <div class="col-lg-12 col-md-12">
          <div class="mobile-nav-in">
            <span id="button-menu" class="fal fa-equals"></span>
            <div class="mobile-nav-logo">

              <a href="/">

                <img src="{{asset('frontend/images/logo_sumo.png')}}" alt="">

              </a>

            </div>

          </div>

        </div>

      </div>

    </div>

    <nav class="navegacion">

      <ul class="menu">

        {{-- <li><a href="/getExploreDeals" id="getExploreDeals">Deals</a></li> --}}

        <li><a href="/why-sumo" id="getExploreDeals">Why Sumo</a></li>

        <li><a href="/how-sumo-works">How Sumo Works</a></li>

        <li><a href="/faq">FAQ</a></li>

        <li><a href="/resources">Resources</a></li>

        <li>
        @if(session('login_id')!=null)
          <a href="{{route('user.profile')}}" class="get-btn">Buyer Dashboard</a>
          <a href="{{route('broker_profile')}}" class="get-btn">Broker Dashboard</a>
        @else
          @if(session('broker_login_id')!=null)

            <a href="{{route('broker_profile')}}" class="get-btn">Broker Dashboard</a>

          @else
          <a href="#" class="get-btn" data-toggle="modal" data-target="#sign-in-popup-broker">Sell on Sumo</a>
          @endif

          {{-- <a href="#" class="get-btn" data-toggle="modal" data-target="#sign-in-popup-broker">Sell on Sumo</a> --}}

        @endif



        </li>

      </ul>

    </nav>

  </div>



</header>


<script>

    $(document).on('click', function(event) {
        if (!$(event.target).closest('#val_search, .search-drop-list').length) {
            $('.search-drop-list').css('display', 'none');
        }
    });

    // $(document).ready(function () {
    //     $('#val_search').on('blur', function () {
    //         $('#search_list_item').empty();
    //         $('.search-drop-list').css('display', 'none');
    //     });
    // });
  function searchHandel(e) {

    let text = e.value
    let category = $('#cat_drop_down_text').text();


    if (text.length >= 3) {

      $.ajax({

        url: "/productsearch",

        type: "POST",

        dataType: 'json',

        data: JSON.stringify({

          text: text,

          category: category

        }),

        processData: false,

        contentType: "application/json; charset=utf-8",

        success: function(response) {

          if (response.status == 200) {

            let list = '';

            if (response.data.length > 0) {



              response.data.map((item, index) => {



                list += `

                   <li>

                     <a href="/deal-detail/${item.slug}/${btoa(item.id)}" class="ser">

                       <img src="${item.product_image ?  '/broker/upload/images/'+item.product_image :'frontend/images/deals/2.jpg'}" alt="">

                       <div class="search-drop-list-right">

                         <h1>${item.product_name}</h1>

                         <p>$${item.selling_price}</p>

                       </div>

                     </a>

                   </li>



             `;

              });

              $('.search-drop-list').css('display', 'block')

              $('#search_list_item').html(list);

            } else {

              list += `

              <li>

                     <a href="#" class="ser">

                       <div class="search-drop-list-right">

                         <p style="color:red">search result not found</p>

                       </div>

                     </a>

                   </li>



             `;

              $('#search_list_item').html(list);

              $('.search-drop-list').css('display', 'block')

            }



          } else {

            toastr.error('Some thing went wrong');

          }

        }

      });
    } else {
      $('#search_list_item').empty();

      $('.search-drop-list').css('display', 'none')

    }
  }
</script>

<script>
  function category_fetch()
  {
    let category_list = ` <li><a href="javascript:void(0)" onclick="selecte_category('All')">All Categories</a></li>`;
    $.ajax({

      // cache: false,

      url: '/getCategory',

      type: 'get',

      dataType: 'json',

      // data: JSON.stringify({text}),

      processData: false,

      contentType: "application/json; charset=utf-8",

      success: function(res) {

        console.log('res', res);

        if (res.status == 200)

        {
          res.data.map((item, index) => {

            category_list += `<li><a href="javascript:void(0)" onclick="selecte_category('${item.category_name}')">${item.category_name}</a></li>`;

          })

          $('#category_list').html(category_list);

        } else {

          $.each(res.errors, function(field_name, error) {

            toastr.error(error);

          });

        }

      },

      error: function(result) {

        console.log(JSON.stringify(result));

      }

    });



  }



  function selecte_category(name) {



    console.log(name)

    $('#cat_drop_down_text').html(name);

    $('.search-drop').css('display', 'none');

  }
</script>

<!-- LOGOUT-POPUP -->

<div class="modal fade" id="logout" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">

  <div class="modal-dialog" role="document">

    <div class="modal-content clearfix">

      <div class="modal-heading">

        <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

          <span aria-hidden="true">×</span>

        </button>

      </div>

      <div class="modal-body">

        <div class="logout-in">

          <img src="{{url('user/images/logout.png')}}" alt="">

          <p>Are you sure you want to logout?</p>

          <form>

            <a type="button" class="logout-in-btn" data-dismiss="modal" aria-label="Close">Cancel</a>

            <a href="{{route('user.logout')}}" class="logout-in-btn logout-in-btn-red">Logout</a>

          </form>

        </div>

      </div>

    </div>

  </div>

</div>

<!-- LOGOUT-POPUP -->



<style>
  #logout .modal-dialog {
    max-width: 400px;
    margin: 0rem auto;
    display: flex;
    height: 100%;
    align-items: center;
    justify-content: center;
  }

  #logout .modal-content {
    border-radius: 10px;
  }

  #logout .modal-heading {
    width: 100%;
    clear: both;
    height: auto;
    padding: 0px 0px;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    background: transparent;
  }

  #logout .close-btn {
    position: absolute;
    top: 10px;
    font-size: 35px;
    right: 20px;
    border: none;
    border-radius: 50%;
    width: 30px;
    height: 30px;
    box-shadow: none;
    color: #000;
    margin-left: auto;
    text-shadow: none;
    font-weight: 300;
    opacity: 1;
    line-height: 30px;
    z-index: 9;
  }

  #logout .modal-body {
    padding: 2rem 0rem;
  }

  #logout .logout-in p {
    font-size: 19px;
    color: #000;
    font-weight: 500;
    margin: 20px 0 40px 0;
  }

  .logout-in {
    width: 100%;
    height: 100%;
    text-align: center;
  }

  .logout-in img {
    width: 48px;
  }

  #logout .close-btn span {
    display: block;
    margin-top: -4px;
  }

  .logout-in-btn {
    background: #EFEFEF;
    border: none;
    padding: 10px 40px;
    border-radius: 5px;
    color: #055f83 !important;
    font-size: 15px;
    margin: 0 10px;
    font-weight: 500;
    line-height: normal;
  }

  .logout-in-btn-red {
    background: #055f83;
    color: #fff !important;
  }
</style>
{{-- <script src="jquery-3.6.4.min.js"></script> --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script>
  $(document).on('change', '#dropdown_selector', function() {
    var val = $('#dropdown_selector option:selected').val();
    $.ajax({
      url: "/currency_converter",
      'type': 'GET',
      dataType: 'json',
      'data': {cdata: val},
      success: function(res) {
        if(res){
          location.reload();
        }
      }
    })

  })

$('#broker_dashboard').on('click', function(e) {
    $('.loading').show();
});
$('#buyer_dashboard').on('click', function(e) {
    $('.loading').show();
});
$('#broker_sumo_dashboard').on('click', function(e) {
    $('.loading').show();
});
$('#getExploreDeals').on('click', function(e) {
    $('.loading').show();
});
$('#how-sumo-works').on('click', function(e) {
    $('.loading').show();
});
$('#faq').on('click', function(e) {
    $('.loading').show();
});
$('#resources').on('click', function(e) {
    $('.loading').show();
});
$('#home').on('click', function(e) {
    $('.loading').show();
});

//   $(document).ready(function () {
//     $("#broker_dashboard").on("click", function (e) {
//         e.preventDefault(); // Prevent default anchor action

//         $.ajax({
//             url: "{{ route('broker_profile') }}",
//             type: "GET",
//             dataType: "json",
//             success: function (response) {
//                 if (response.broker_login_id == null) {
//                     toastr.error("You must be logged in to access the Broker Dashboard."); // Show toaster message
//                     window.location.href = document.referrer; // Redirect back to the previous page
//                 } else {
//                     window.location.href = "{{ route('broker_profile') }}"; // Redirect to the broker profile page
//                 }
//             },
//             error: function () {
//                 toastr.error("An error occurred. Please try again later.");
//             }
//         });
//     });
// });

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
