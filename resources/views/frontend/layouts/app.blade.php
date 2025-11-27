@php
    $toCurrency = Session()->all();
@endphp
<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, user-scalable=no">
    <title>Home | SUMO</title>
    @include('frontend.include.head')
    <!-- CSS -->
</head>

<body>
    <div class="loading" style="display:none;"></div>
    <!-- Header-Section -->
    @include('frontend.include.header')
    @include('frontend.include.tost')
    <section id="content">
        @yield('content')
    </section>
    <footer>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <div class="footer-wrap">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-md-12 footer-inner-wrap">
                        <div class="footer-inner">
                            <div class="footer-logo"><a href="/"><img
                                        src="{{ asset('frontend/images/footer-logo.png') }}" alt=""></a></div>
                            <p>We are from a time when wisdom and responsible choices were celebrated, fostering a sense
                                of accomplishment and pride in our joint endeavours. Our community upholds the virtues
                                of foresight, maturity, and thoughtful decision-making. <br> <br>
                                As we collaborate to plan for our needs, we achieve substantial savings that enable us
                                to invest in meaningful experiences, everlasting memories, and valuable assets.
                                Together, we're crafting a future built on intelligent choices and shared success,
                                echoing the values of days gone by.
                            </p>
                        </div>
                        <div class="footer-inner">
                            <h1>Quick Links</h1>
                            <p><a href="/">Home</a></p>
                            <p><a href="/about-us">About</a></p>
                            <p><a href="/getExploreDeals">Deals</a></p>
                            <p><a href="/how-sumo-works">How Sumo Works</a></p>
                            <p><a href="/contact-us">Contact Us</a></p>
                            <p><a href="/faq">FAQ</a></p>
                        </div>
                        <div class="footer-inner">
                            <h1>Legal</h1>
                            <p><a href="/terms-and-conditions">Terms And Conditions</a></p>
                            <p><a href="/privacy-and-policy">Privacy Policy</a></p>
                            <p><a href="/sumo-service">Sumo Services</a></p>
                            <p><a href="/contract">Contract</a></p>
                        </div>
                        <div class="footer-inner">
                            <h1>Connect With Us</h1>
                            <p><a target="_blank" href="https://www.instagram.com/sumo.market.official/"><i
                                        class="fab fa-instagram footer-icons"></i> Instagram</a></p>
                            <p><a target="_blank" href="https://www.facebook.com/Sumo.Market.Official"><i
                                        class="fab fa-facebook footer-icons"></i> Facebook</a></p>
                            <p><a target="_blank" href="https://x.com/Sumo_Market"><i class="fab fa-brands fa-x-twitter footer-icons"></i>X (Twitter)</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-wrap-bottom">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-12 col-md-12">
                        <div class="footer-inner w-100">
                            <p>Copyright &copy; {{ date('Y') }} | All Rights Reserved</p>
                            <p>Powered by: <a href="https://thegatewaycorp.com/" target="_blank">The Gateway Corp.</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <script src="{{ asset('dist/toast/toastr.js') }}" type="text/javascript"></script>
    <style>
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
    </style>
</body>

</html>
