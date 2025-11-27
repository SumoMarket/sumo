<input type="hidden" id="base_url" value="{{config('app.base_url')}}">
        <section id="sidebar">

		{{-- <a href="{{route('home')}}" class="brand"> --}}
            <a href="{{ url('/') }}" class="brand">

				<img src="images/sumo-logo.png" alt="" id="sumo-logo">

			</a>

			<ul class="side-menu">

				<li class="{{ Request::is('user/profile')?'active':''}}" >

					<a href="{{route('user.profile')}}">

						<img src="images/menu-icons/1.png" alt="">

						<span class="text">Profile</span>

					</a>

				</li>

				<li class="side-menu-dropdown-btn {{ Request::is('user/delivery-address')||Request::is('user/billing-address')?'active':''}}" >

					<a href="javascript:void(0);">

						<img src="images/menu-icons/6.png" alt="">

						<span class="text">Address Management</span>

						<i class="far fa-angle-down"></i>

					</a>

				</li>

				<div class="side-menu-dropdown {{ Request::is('user/delivery-address')||Request::is('user/billing-address')?'show':''}}">

					<h1><a href="{{route('user.delivery_address')}}" id="delivery_address">Delivery Address Management</a></h1>

					<h1><a href="{{route('user.billing_address')}}" id="billing_address">Billing Address Management</a></h1>

				</div>

				<!-- <li class="{{ Request::is('user/verification')?'active':''}}">

					<a href="{{route('user.verification')}}">

						<img src="images/menu-icons/2.png" alt="">

						<span class="text">Verification Process</span>

					</a>

				</li> -->

				<li class="{{ Request::is('user/deals')?'active':''}}">

					<a href="{{route('user.deals')}}">

						<img src="images/menu-icons/3.png" alt="">

						<span class="text">Deals</span>

					</a>

				</li>

				<li class="{{ Request::is('user/interests')?'active':''}}">

					<a href="{{route('user.interests')}}">

						<img src="images/menu-icons/7.png" alt="">

						<span class="text">Interests</span>

					</a>

				</li>

				<li class="{{ Request::is('user/payment-method')?'active':''}}">

					<a href="{{route('user.payment_method')}}">

						<img src="images/menu-icons/4.png" alt="">

						<span class="text"> Payment Method</span>

					</a>

				</li>

				<li class="{{ Request::is('user/transactions')?'active':''}}">
					<a href="{{route('user.transactions')}}">
						<img src="images/menu-icons/4.png" alt="">
						<span class="text">Transactions</span>
					</a>
				</li>




				<!-- <li class="{{ Request::is('user/orders')?'active':''}}">
					<a href="{{route('user.orders')}}">
						<img src="images/menu-icons/4.png" alt="">
						<span class="text">Orders</span>
					</a>

				</li> -->

				<li>

					<a href="javascript:void(0)" data-toggle="modal" data-target="#logout" data-dismiss="modal">

						<img src="images/menu-icons/5.png" alt="">

						<span class="text">Logout</span>

					</a>

				</li>

			</ul>

		</section>
        <script>
            $('#sumo-logo').on('click', function(e) {
                $('.loading').show();
            });
            $('#billing_address').on('click', function(e) {
                $('.loading').show();
            });
            $('#delivery_address').on('click', function(e) {
                $('.loading').show();
            });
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

