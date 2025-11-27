l

<input type="hidden" id="base_url" value="{{config('app.base_url')}}">


de
    <section id="sidebar">
    <div class="loading" style="display:none;"></div>
     <a href="{{ url('/') }}" class="brand">
      {{-- <a href="{{ config('app.url') }}" class="brand"> --}}

        <img src="{{asset('broker/images/sumo-logo.png')}}" alt="" id="sumo-logo">

      </a>

      <ul class="side-menu">

        <li class="{{  Request::is('brokers/profile')?'active':''; }}">

          <p>Profile</p>

          <a href="{{route('broker_profile')}}">

            <img src="{{asset('broker/images/menu-icons/1.png')}}" alt="">

            <span class="text">Profile</span>

          </a>

        </li>

        <li class="{{  Request::is('brokers/kyc')?'active':''; }}">

          <p>Broker Verification</p>

          <a href="{{route('broker_varification')}}">

            <img src="{{asset('broker/images/menu-icons/2.png')}}" alt="">

            <span class="text">Broker Verification <img src="{{asset('broker/images/verified.png')}}" alt=""></span>

          </a>

        </li>

        <li class="{{  Request::is('brokers/deals')?'active':''; }}" id="brokerdeal">

          <p>Deals</p>

          <a href="{{route('broker_deals')}}">

            <img src="{{asset('broker/images/menu-icons/3.png')}}" alt="">

            <span class="text">Deals</span>

          </a>

        </li>

        <li  class="{{  Request::is('brokers/payment_method')?'active':''; }}">

          <p> Payment Method</p>

          <a href="{{route('payment_method')}}">

            <img src="{{asset('broker/images/menu-icons/4.png')}}" alt="">

            <span class="text"> Payment Method</span>

          </a>

        </li>

        <li class="{{  Request::is('brokers/transaction')?'active':''; }}">

          <p>Transactions</p>

          <a href="{{route('broker.transaction')}}">

            <img src="{{asset('broker/images/menu-icons/4.png')}}" alt="">

            <span class="text">Transactions</span>

          </a>

        </li>
        <!-- <li class="{{  Request::is('brokers/orders')?'active':''; }}">

          <p>Transactions</p>

          <a href="{{route('broker.orders')}}">

            <img src="{{asset('broker/images/menu-icons/4.png')}}" alt="">

            <span class="text">Orders</span>

          </a>

        </li> -->

        <li>

          <p>Logout</p>

          <!-- <a href="{{route('broker-logout')}}">

            <img src="{{asset('broker/images/menu-icons/5.png')}}" alt="">

            <span class="text">Logout</span>

          </a> -->
          <a href="javascript:void(0)" data-toggle="modal" data-target="#logout" data-dismiss="modal">
          <img src="{{asset('user/images/menu-icons/5.png')}}" alt="">
          <span class="text">Logout</span>
          </a>

        </li>

      </ul>

    </section>
<script>
    $('#sumo-logo').on('click', function(e) {
        $('.loading').show();
    });
</script>
<style>

section#content{
        margin-top: -25px !important;
    }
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
