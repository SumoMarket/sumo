<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http: //www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    @include('broker.include.head')
    <title>Deals</title>
<script>
    let stripeKey = "{{ config('services.stripe.mode') }}";
    let stripeMode = "{{ env('STRIPE_MODE') }}";
    let stripeMode = "{{ env('STRIPE_WEBHOOK_SECRET') }}";
    //alert(stripeMode);
  //console.log('App mode',stripeKey );
</script>
</head>

<body>
    <div class="loading" style="display:none;"></div>

    <style>
        /* ==============scaliton css============================================ */
        .filed_area {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: space-between;
        }

        .container {
            height: 100vh;
            display: flex;
            flex-flow: wrap row;
            justify-content: center;
            align-items: center;
        }

        .box {
            /* max-width: 300px; */
            width: 100%;
            /* padding: 0 15px; */
        }

        .skeleton {
            padding: 15px;
            width: 100%;
            background: #fff;
            margin-bottom: 20px;
            border-radius: 5px;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 3px 4px 0 rgba(0, 0, 0, .14), 0 3px 3px -2px rgba(0, 0, 0, .2), 0 1px 8px 0 rgba(0, 0, 0, .12);
        }

        .skeleton .square {
            height: 80px;
            border-radius: 5px;
            background: rgba(130, 130, 130, 0.2);
            background: -webkit-gradient(linear, left top, right top, color-stop(8%, rgba(130, 130, 130, 0.2)), color-stop(18%, rgba(130, 130, 130, 0.3)), color-stop(33%, rgba(130, 130, 130, 0.2)));
            background: linear-gradient(to right, rgba(130, 130, 130, 0.2) 8%, rgba(130, 130, 130, 0.3) 18%, rgba(130, 130, 130, 0.2) 33%);
            background-size: 800px 100px;
            animation: wave-squares 2s infinite ease-out;
        }

        .skeleton .line {
            height: 12px;
            margin-bottom: 6px;
            border-radius: 2px;
            background: rgba(130, 130, 130, 0.2);
            background: -webkit-gradient(linear, left top, right top, color-stop(8%, rgba(130, 130, 130, 0.2)), color-stop(18%, rgba(130, 130, 130, 0.3)), color-stop(33%, rgba(130, 130, 130, 0.2)));
            background: linear-gradient(to right, rgba(130, 130, 130, 0.2) 8%, rgba(130, 130, 130, 0.3) 18%, rgba(130, 130, 130, 0.2) 33%);
            background-size: 800px 100px;
            animation: wave-lines 2s infinite ease-out;
        }

        .skeleton-right {
            flex: 1;
        }

        .skeleton-left {
            flex: 2;
            padding-right: 15px;
        }

        .flex1 {
            flex: 1;
        }

        .flex2 {
            flex: 10;
        }

        .skeleton .line:last-child {
            margin-bottom: 0;
        }

        .h8 {
            height: 8px !important;
        }

        .h10 {
            height: 10px !important;
        }

        .h12 {
            height: 12px !important;
        }

        .h15 {
            height: 15px !important;
        }

        .h17 {
            height: 17px !important;
        }

        .h20 {
            height: 20px !important;
        }

        .h25 {
            height: 25px !important;
        }

        .w25 {
            width: 25% !important
        }

        .w40 {
            width: 40% !important;
        }

        .w50 {
            width: 50% !important
        }

        .w75 {
            width: 75% !important
        }

        .m10 {
            margin-bottom: 10px !important;
        }

        .circle {
            border-radius: 50% !important;
            height: 80px !important;
            width: 80px;
        }

        @keyframes wave-lines {
            0% {
                background-position: -468px 0;
            }

            100% {
                background-position: 468px 0;
            }
        }

        @keyframes wave-squares {
            0% {
                background-position: -468px 0;
            }

            100% {
                background-position: 468px 0;
            }
        }

        .hiide {
            display: none;
        }


        /* ==============scaliton css end============================================ */


        .image-preview {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 10px;
        }

        .image-preview img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 5px;
            border: 1px solid #ddd;
        }

        
         /* info box color */
        .bi-info-circle-fill {
        color: #A9A9A9; /* Light grey color */
        }





    </style>
    
    <script>
    let stripeKey = "{{ config('services.stripe.mode') }}";
    let stripeMode = "{{ env('STRIPE_MODE') }}";
    let stripeMode = "{{ env('STRIPE_WEBHOOK_SECRET') }}";
    //alert(stripeMode);
  //console.log('App mode',stripeKey );
</script>
    <!-- SIDEBAR -->
    @include('broker.include.sidebar')
    @include('broker.include.tost')

    <section id="content">
        <!-- NAVBAR -->
        <nav>
            <i class='bx bx-menu'><i class="fal fa-bars"></i></i>
            <div class="admin-icon">
                <img src="images/notification.png" alt="">
            </div>
        </nav>

        <!-- NAVBAR -->
        <!-- MAIN -->
        <main>
            <div class="broker-wrap deals-wrap">
                <div class="deals-inner">
                    <div class="deals-inner-search">
                        <form action="">
                            <label for="">
                                <input type="text" id="search_data" placeholder="Search your Deals">
                                <img src="images/search.png" alt="">
                            </label>
                            <a href="javascript:void(0);" data-toggle="modal" data-target="#create-deal" id="createDeal">Create Deal</a>
                        </form>
                    </div>

                    <div class="deals-inner-heading">
                        <h1>Ongoing Deals</h1>
                        <div class="deals-inner-filter">
                            <span>Filter by :</span>
                            <h2>
                                Payment Type <i class="fas fa-caret-down"></i>
                                <div class="deals-inner-filter-list">
                                    <ul>
                                        <li><a href="#">Triggered </a></li>
                                        <li><a href="#">Completion</a></li>
                                    </ul>
                                </div>
                            </h2>
                        </div>
                    </div>
                    <div class="deals-inner-pro">
                        <div id="skeleton_html" style="display:none;">
                            <div class="box">
                                <div class="skeleton">
                                    <div class="skeleton-left flex1">
                                        <div class="square"></div>
                                    </div>
                                    <div class="skeleton-right flex2">
                                        <div class="line h17 w40 m10"></div>
                                        <div class="line"></div>
                                        <div class="line h8 w50"></div>
                                        <div class="line  w75"></div>
                                    </div>
                                </div>
                                <div class="skeleton">
                                    <div class="skeleton-left flex1">
                                        <div class="square"></div>
                                    </div>
                                    <div class="skeleton-right flex2">
                                        <div class="line h17 w40 m10"></div>
                                        <div class="line"></div>
                                        <div class="line h8 w50"></div>
                                        <div class="line  w75"></div>
                                    </div>
                                </div>
                                <div class="skeleton">
                                    <div class="skeleton-left flex1">
                                        <div class="square"></div>
                                    </div>
                                    <div class="skeleton-right flex2">
                                        <div class="line h17 w40 m10"></div>
                                        <div class="line"></div>
                                        <div class="line h8 w50"></div>
                                        <div class="line  w75"></div>
                                    </div>
                                </div>
                                <div class="skeleton">
                                    <div class="skeleton-left flex1">
                                        <div class="square"></div>
                                    </div>
                                    <div class="skeleton-right flex2">
                                        <div class="line h17 w40 m10"></div>
                                        <div class="line"></div>
                                        <div class="line h8 w50"></div>
                                        <div class="line  w75"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <table class="table-responsive" id="on_going_deals">

                        </table>
                    </div>
                    <div class="deals-inner-heading">
                        <h1>Completed Deals</h1>
                        <div class="deals-inner-filter">
                            <span>Filter by :</span>
                            <h2>
                                Payment Type <i class="fas fa-caret-down"></i>
                                <div class="deals-inner-filter-list">
                                    <ul>
                                        <li><a href="#">Triggered </a></li>
                                        <li><a href="#">Completion</a></li>
                                    </ul>
                                </div>
                            </h2>
                        </div>
                    </div>
                    <div class="deals-inner-pro">
                        <div id="skeleton_html_1" style="display:none;">
                            <div class="box">
                                <div class="skeleton">
                                    <div class="skeleton-left flex1">
                                        <div class="square"></div>
                                    </div>
                                    <div class="skeleton-right flex2">
                                        <div class="line h17 w40 m10"></div>
                                        <div class="line"></div>
                                        <div class="line h8 w50"></div>
                                        <div class="line  w75"></div>
                                    </div>
                                </div>
                                <div class="skeleton">
                                    <div class="skeleton-left flex1">
                                        <div class="square"></div>
                                    </div>
                                    <div class="skeleton-right flex2">
                                        <div class="line h17 w40 m10"></div>
                                        <div class="line"></div>
                                        <div class="line h8 w50"></div>
                                        <div class="line  w75"></div>
                                    </div>
                                </div>
                                <div class="skeleton">
                                    <div class="skeleton-left flex1">
                                        <div class="square"></div>
                                    </div>
                                    <div class="skeleton-right flex2">
                                        <div class="line h17 w40 m10"></div>
                                        <div class="line"></div>
                                        <div class="line h8 w50"></div>
                                        <div class="line  w75"></div>
                                    </div>
                                </div>
                                <div class="skeleton">
                                    <div class="skeleton-left flex1">
                                        <div class="square"></div>
                                    </div>
                                    <div class="skeleton-right flex2">
                                        <div class="line h17 w40 m10"></div>
                                        <div class="line"></div>
                                        <div class="line h8 w50"></div>
                                        <div class="line  w75"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <table class="table-responsive" id="completed_deals">
                        </table>
                    </div>
                </div>
            </div>
        </main>
        <!-- MAIN -->
    </section>
    <!-- CONTENT -->
    <!-- LOGOUT-POPUP -->
    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content clearfix">
                <div class="modal-body">
                    <div class="logout-in">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h1>Logout</h1>
                        <p>Do you want to Logout?</p>
                        <form>
                            <a href="dashboard-login.html" class="logout-in-btn logout-in-btn-red">Confirm</a>
                            <a href="" type="button" class="logout-in-btn" data-dismiss="modal" aria-label="Close">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- LOGOUT-POPUP -->
    <!-- status change delivery  -->
    <div class="modal fade" id="myStatusModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content clearfix">
                <div class="modal-body">
                    <div class="logout-in">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h1 style="text-transform: capitalize"><span id="status_title"></span> Status</h1>
                        <p>Are You Sure Want to Change?</p>
                        <form id="status_change_form">
                            <input type="hidden" name="order_item_id" id="order_item_id">
                            <input type="hidden" name="parcel_status_value" id="parcel_status_value">
                            <!-- <a href="dashboard-login.html" class="logout-in-btn logout-in-btn-red">Confirm</a> -->
                            <button type="submit" class="logout-in-btn logout-in-btn-red">Confirm</button>
                            <a href="" type="button" class="logout-in-btn" data-dismiss="modal" aria-label="Close">Cancel</a>
                            <!-- <a href="" onclick="closeMyStatusModal()">Cancel</a> -->
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- status change delivery  -->
    <!-- CREATE-DEAL-POPUP -->
    <div class="modal fade brokerdealpopup" id="create-deal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog modal-dialog-edit" role="document">
            <div class="modal-content clearfix">
                <div class="modal-heading">
                    <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                    <h1>Create Deal</h1>
                </div>
                <div class="modal-body">
                    <div class="edit-in">
                        <form id="dealForm" method="post" enctype="multipart/form-data">
                            @csrf

                            <span class="info-container">
                                <span class="info-icon-top leftinfobox" onclick="toggleInfoBox(this)" data-info='Select one photo as your main image to grab attention. Always use an image, not a video, for the main display. Max 2MB per image. Good images make a huge difference in sales. Tip: WhatsApp images to yourself to reduce file size easily.'> 
                                   <i class="bi bi-info-circle-fill"></i> </span>
                                <label class="edit-in_txt-2 add-more-plan" for="product_imgage">
                                Product Images (multiple) Image Size(277px X 277px)
                                <img src="{{asset('broker/images/upload.png')}}" alt="">
                                <input type="hidden" name="deleted_images" class="deleted-images">


                                <input type="file" name="product_image[]" class="update_product_image" id="product_image" title="Upload Attachment" multiple accept="image/*,video/*">
                                <!-- <input type="file" value="" class="edit-in_txt-4" id="product_imgage" style="height: 40px; display: none;" title="Upload Attachment"> -->
                            </label>
                            </span>
                            <input type="hidden" name="main_image" id="main_image">
                            <div id="imagePreview" class="image-preview"></div>
                           <span class="info-container">
                            <span class="info-icon-top leftinfobox" onclick="toggleInfoBox(this)" data-info='Think about what makes someone want to look further. Example: "Brand X Mountain Bike, Carbon Fibre Frame, 29-inch Wheels"'> 
                            <i class="bi bi-info-circle-fill"></i></span>
                            <input class="edit-in_txt-2" type="text" id="product_name" name="product_name" placeholder="Product Name">
                            </span>

                             <span class="info-container">
                             <span class="info-icon-top leftinfobox"  onclick="toggleInfoBox(this)" data-info='<a href="https://www.FerrariCappuccinoKing47.com" target="_blank">www.FerrariCappuccinoKing47.com</a> 
                                Key things people want to know about the product. Keep under 5 lines - save specific details for the section lower on the page.<br>
                                Example: "Ferrari Cappuccino King 47 - Built-in bean grinder, one-touch brewing for quick coffee, programmable timer, adjustable brew strength and cup size, built-in reusable filter, compact modern design, auto shut-off and energy-efficient. See "'>  
                                    <i class="bi bi-info-circle-fill"></i> </span>
                                        <textarea class="edit-in-textarea" id="product_description" name="product_description" placeholder="Product Description"></textarea>
                            </span>

                            
                           
                       

                            <span class="info-container w-49" >
                            <span class="info-icon-top" style="margin-left:-20px;" onclick="toggleInfoBox(this)" data-info="Standard market price competitors charge for the same or similar product. Shows buyers real value of your offer. Don't exaggerate - if you do, buyers won't believe other things you say. It's all about community."> 
                                <i class="bi bi-info-circle-fill"></i> </span>
                           
                            <input class="edit-in_txt-2 " id="typcal_price" name="typcal_price" type="text" placeholder="Typical Price" onkeypress="return isNumberKeyTypical(event)">
                            </span>
                            <span class="info-container w-49">
                            <input class="edit-in_txt-2" id="selling_price" name="selling_price" type="text" placeholder="Selling Price" oninput="validatePriceInput(this)">
                            <span class="info-icon-top mr-20"  onclick="toggleInfoBox(this)" data-info="Your Sumo offer price. Lower prices sell much quicker - better to complete 10 small-profit deals than 1 that drags on. Lower prices build loyalty and word-of-mouth. Many products let you make 10% profit even at half market price. If you wouldn't share the bargain with friends, it's probably not a good deal."> 
                               <i class="bi bi-info-circle-fill"></i> </span>
                            </span>
                                <span class="info-container">

                             <span class="info-icon-top leftinfobox" onclick="toggleInfoBox(this)" data-info='Controls how your payment divides between deal activation and fulfillment. Example: 60/40 split = you get 60% when deal triggers, 40% after delivery. ("Triggered" = when Sumo charges buyers once enough join to get wholesale deal - they&apos;re locked in. Before this, they can withdraw without penalty.) <br><br> Larger upfront amount = better cash flow (you get paid when triggered). Smaller upfront amount = more buyer trust. Buyers see your split, so it signals your confidence and credibility. Some buyers prefer you get 0% until they have their product. With friends/family, they might be fine with you getting all money upfront. Maybe you need money upfront to buy inventory - your call. It&apos;s about building trust.'>  
                            <i class="bi bi-info-circle-fill"></i> </span>
                           <label class="edit-in_txt-2 p-0 w-45 overflow-hidden" style="justify-content: flex-start; padding-left: 10px !important; gap: 10px; cursor: pointer;">
                                <input type="checkbox" class="split_pay" id="split_pay" name="split_pay" onchange="split_payment(this)"> Split Payment
                            </label>
                            </span>
                            <span class="info-container w-49">
                            <span class="info-icon-top" style="margin-left:-20px;" onclick="toggleInfoBox(this)" data-info="Choose your selling currency, usually your country's currency.">  
                            <i class="bi bi-info-circle-fill"></i> </span>
                            
                            <label class="edit-in_txt-2 p-0 w-45 overflow-hidden">
                                <select name="currency" id="dropdown_selector">
                                    <option value="" selected disabled>--Select Currency--</option>


                                    <option value="AED">AED - United Arab Emirates Dirham</option>
                                    <option value="AMD">AMD - Armenian Dram</option>
                                    <option value="ANG">ANG - Netherlands Antillean Guilder</option>
                                    <option value="AUD">AUD - Australian Dollar</option>
                                    <option value="CAD">CAD - Canadian Dollar</option>
                                    <option value="CHF">CHF - Swiss Franc</option>
                                    <option value="DKK">DKK - Danish Krone</option>
                                    <option value="EUR">EUR - Euro</option>
                                    <option value="FKP">FKP - Falkland Islands Pound</option>
                                    <option value="GBP">GBP - British Pound Sterling</option>
                                    <option value="HKD">HKD - Hong Kong Dollar</option>
                                    <option value="ILS">ILS - Israeli New Shekel</option>
                                    <option value="INR">INR - Indian Rupee</option>
                                    <option value="JOD">JOD - Jordanian Dinar</option>
                                    <option value="MAD">MAD - Moroccan Dirham</option>
                                    <option value="MRU">MRU - Mauritanian Ouguiya</option>
                                    <option value="MYR">MYR - Malaysian Ringgit</option>
                                    <option value="NZD">NZD - New Zealand Dollar</option>
                                    <option value="QAR">QAR - Qatari Rial</option>
                                    <option value="RUB">RUB - Russian Rouble</option>
                                    <option value="SHP">SHP - Saint Helena Pound</option>
                                    <option value="SGD">SGD - Singapore Dollar</option>
                                    <option value="THB">THB - Thai Baht</option>
                                    <option value="TRY">TRY - Turkish Lira</option>
                                    <option value="USD">USD - United States Dollar</option>
                                    <option value="XAF">XAF - Central African CFA Franc</option>
                                    <option value="XCD">XCD - Eastern Caribbean Dollar</option>
                                    <option value="XOF">XOF - West African CFA Franc</option>
                                    <option value="XPF">XPF - CFP Franc</option>
                                    <option value="ZAR">ZAR - South African Rand</option>

                                </select>
                            </label>
                             
                            </span>

                            <span class="info-container w-49">

                             <input class="edit-in_txt-2" id="expiry_date" name="expiry_date" type="date" min="{{date('Y-m-d')}}" placeholder="Expiration Date">
                            <span class="info-icon-top mr-20" onclick="toggleInfoBox(this)" data-info="When deal gets deleted if not triggered. Two reasons:<br/>
                                1.  Wholesale quote won't be valid forever - check with supplier <br/>
                                2.  Creates urgency to close the deal "> 
                                <i class="bi bi-info-circle-fill"></i></span>
                            </span>
                            <select name="billed_now_price" class="edit-in_txt-2 p-0 w-49 overflow-hidden billed_now_price" id="billed_now_pricee" onchange="bill_type_handel(this)" style="display: none; outline: none; padding: 0 10px !important;">
                                <option value="" selected>--Bill Now --</option>
                                @for ($i =0 ; $i <= 95; $i+=5 ) <option value="{{$i}}">{{$i}}%</option>@endfor

                            </select>

                            <!-- <input class="edit-in_txt-2 w-49" name="billed_now_price" type="text" placeholder="Billed on Execution Price"> -->
                            <!-- <input class="edit-in_txt-2 w-49" name="billed_later_price" type="text" placeholder="Billed on Fulfilment Price"> -->
                             <span class="info-container">
                                <span class="info-icon-top" style="margin-left:-20px;" onclick="toggleInfoBox(this)" data-info="Total units that must sell to trigger the deal. (&quot;Triggered&quot; = when Sumo charges buyers once enough join - they're locked in. Before this, they can withdraw without penalty.) "> 
                                    <i class="bi bi-info-circle-fill"></i></span>
                            <input class="edit-in_txt-2 " id="unit" name="unit" type="text" placeholder="Number of Units">
                            </span>

                            <input class="edit-in_txt-2 w-49 " id="bill_on_exicution" type="text" placeholder="Bill  when Triggered" readonly style="display: none;">
                            <input class="edit-in_txt-2 w-49 " id="bill_on_delivery" type="text" placeholder="Broker Paid on Fulfilment" readonly style="display: none;">
                            <input type="hidden" name="bill_on_tigger" id="bill_on_tigger" value="">
                            <input type="hidden" name="bill_on_fulfilment" id="bill_on_fulfilment" value="">

                            <span class="info-container w-49">
                            <span class="info-icon-top" style="margin-left:-20px" onclick="toggleInfoBox(this)" data-info="Correct category helps buyers find your product in searches. Choose the category you'd go to if buying. " > 
                                <i class="bi bi-info-circle-fill"></i> </span>

                           
                            <label class="edit-in_txt-2 p-0 overflow-hidden">
                                <select name="category" id="category">
                                    <option value="" selected disabled>--Select Category--</option>
                                    @forelse ($categories as $category)
                                    <option value="{{$category->id}}" disabled>{{$category->category_name}}</option>
                                    @forelse ($category->subcategory as $subcategory)
                                    <option value="{{$subcategory->cat_id.','.$subcategory->id}}">&nbsp;&nbsp;{{$subcategory->subcategory_name}}</option>
                                    @empty
                                    @endforelse
                                    @empty
                                    @endforelse
                                </select>
                            </label>
                            </span>


                          
                            <!-- <label class="edit-in_txt-2 p-0 w-49 overflow-hidden">
                                    <select   name="payment_type" id="payment_type">
                                        <option value="" selected >--Payment type--</option>
                                        <option value="0">Execution</option>
                                        <option value="1">Delivery</option>

                                    </select>

                                </label> -->
                            <!-- <input class="edit-in_txt-2 w-49" id="shipping_address" name="product_detail[]" type="text" placeholder="Shipping Area"> -->
                            <span class="info-container w-49">
                            
                            <label class="edit-in_txt-2 p-0 overflow-hidden">
                                <select name="country" id="country">
                                    <option value="" selected>--Select Country--</option>
                                    @foreach($country as $countryname)
                                    <option value="{{$countryname->id}}">{{$countryname->name}}</option>
                                    @endforeach

                                </select>

                            </label>
                            <span class="info-icon-top mr-20"  onclick="toggleInfoBox(this)" data-info="Country you're selling from"> 
                               <i class="bi bi-info-circle-fill"></i> </span>
                            </span>

                            <span class="info-container">
                            <span class="info-container">
                                <span class="info-icon-top" style="margin-left:-20px;" onclick="toggleInfoBox(this)" data-info='Countries/regions you can sell and ship to. More than one country not recommended - easier to make separate deals per country. If selling to other countries, consider transport, insurance options per country, currency fluctuations, additional import duties, and how your selling price will be received in that country.'  >
                                 <i class="bi bi-info-circle-fill"></i>   </span>
                            
                            <label class="edit-in_txt-2 p-0 border-0">
                                <select name="country_Offered[]" multiple class="countrySelect">
                                    @foreach($country as $countryname)
                                    <option value="{{$countryname->id}}">{{$countryname->name}}</option>
                                    @endforeach
                                </select>
                            </label>
                           
                            </span>

                            <!-- <textarea class="edit-in-textarea" id="payment_terms" name="payment_terms" placeholder="Payment terms"></textarea> -->
                            <span class="info-container">
                                <span class="info-icon-top" style="margin-left:-20px;" onclick="toggleInfoBox(this)" data-info=" whether you accept returns/refunds and clearly explain terms. Don't try to sound 'nice' to where it's not obvious what you mean - be direct. Sumo is about being honest. If no refunds, just say so. If it's factory refund, say 'factory says this and that; contact them directly' or whatever your terms are. <br/> Check supplier's refund/returns policy and transport charges. Build cost of returns into your price if offering this. Examples: 'Yes - We offer full refund if product is faulty.' 'No refunds - buying as group from this factory for first time, super low price because I created this deal for free, no profit, we're all taking small risk."> 
                                    <i class="bi bi-info-circle-fill"></i> </span>
                                <div class="edit-in_txt-2 p-0">
                                <h4>Return & Refund <img src="{{asset('broker/images/dropdown.png')}}" alt=""></h4>
                                <div class="refund-dropdown">
                                    <ul>
                                        <li><input type="checkbox" checked class="yes-value" id="yyes" value="yes">Yes</li>
                                        <li><input type="checkbox" class="no-value" id="nno" value="no">No</li>
                                        <li><textarea class="edit-in-textarea edit-in-textarea-drop active mb-0" id="description" name="description" placeholder="Description"></textarea></li>
                                    </ul>
                                </div>
                            </div>
                            </span>
                            <span class="info-container">
                            <span class="info-icon-top" style="margin-left:-20px;" onclick="toggleInfoBox(this)" data-info="Share warranty details for buyer confidence and peace of mind. Your supplier should offer same or better terms to you than what you offer buyers. Be clear and direct about what you're offering. Better to say you don't know or say nothing than promise something you can't fulfill."> 
                               <i class="bi bi-info-circle-fill"></i> </span>
                                    <textarea class="edit-in-textarea" placeholder="Warranty Terms" id="warranty_terms" name="warranty_terms"></textarea>
                            </span>
                            <span class="info-container">
                            <span class="info-icon-top" style="margin-left:-20px;" onclick="toggleInfoBox(this)" data-info="This tells all about the deal, not the product. Once buyer chooses your product, they need practical details of getting it - not more selling points. <br/>
                                What buyers want to know: Can I pick up at your house? What times work? Where do I go? Can I collect later if away?<br/>
                                Tell buyers your rules clearly. Maybe only Saturday pickups, packaging choices, extra help you'll provide. Be upfront about limitations and risks - like basic packaging might cause scratches, but they can pay extra for better protection. Maybe tell buyers this manufacturer takes 4 weeks rather than 2 but quality is better; maybe you're not making money on this deal so everyone's taking a chance on quality.<br/>
                                The point: Set clear expectations about what you will/won't do, what you know/don't know, so buyers know exactly what they're getting into before committing.<br/>">
                                                                
                               <i class="bi bi-info-circle-fill"></i> </span>
                            <textarea class="edit-in-textarea" placeholder="An IMPORTANT field: Describe deal details, collection location, times, dates, and collection deadlines etc. Delivery details: Packaging, delivery type. Issue resolution and non-responsibility issues etc. Inform buyers to manage expectations, avoid repetitive info. Product knowledge, deal limitations, and risks etc." id="additional_info" name="additional_info"></textarea>
                            </span>
                            <h3>Product Details</h3>
                            <div class="filed_area w-100" id="filed_area_add" >
                                <span class="info-container w-49">
                                <span class="info-icon-top" style="margin-left:-20px;" onclick="toggleInfoBox(this)" data-info="All details like size, weight, materials, etc., plus links to other sites. Helpful to show what it costs on other websites, YouTube videos about the product, or manufacturer's website. You can add more fields/blocks - no need to keep to three."> 
                                    <i class="bi bi-info-circle-fill"></i> </span>
                                <input class="edit-in_txt-2 mb-0 product_detail_add" type="text" id="product_detail_add_1" name="product_detail[]" placeholder="Detail- 1">
                                </span>


                                <input class="edit-in_txt-2 w-49 mb-0 product_detail_add" type="text" id="product_detail_add_2" name="product_detail[]" placeholder="Detail- 2">

                                {{-- <input class="edit-in_txt-2 w-49 mb-0 product_detail_add" type="text" id="product_detail_add_3" name="product_detail[]" placeholder="Detail- 3"> --}}
                            </div>
                            <div class="edit-in_txt-2 w-100 p-0 overflow-hidden border-0 mb-5 mt-3">
                                <input class="login-btn edit-in_btn ml-0" type="button" onclick="addMoreAdd()" value="Add More +">
                            </div>

                            <div class="filed_area w-100" id="filed_area_add">

                                <span><b>Note:</b> Add your transport and collection options below. Note that if you also offer collection in your country, please write "Collected from Broker" in the fields below and set the price to zero.</span>
                            </div>


                            <div id="transportFormContainer">
                                <!-- Initial transport cost entry -->
                                <fieldset id="fieldset_1" class="fieldset fieldset_1 transportui ">
                                    <legend class="legend">Transport Cost / Collection details for country 1</legend>
                                    
                                    <div class="row">

                                        <div class="form-group" class="cust_trans_sel">
                                                 <span class="info-container" style="width:99% !important; margin-bottom: 0px !important;">
                                                <span class="info-icon-top" style="margin-left:-20px;" onclick="toggleInfoBox(this)" data-info='Which country this transport option applies to. Depending on your country, you may need to find out local transport and delivery costs. You can offer to deliver yourself or for buyers to collect, but this may put some buyers off. Meeting buyers in person is great for building relationships for future dealings.'> 
                                                   <i class="bi bi-info-circle-fill"></i> </span>
                                                <select class="edit-in_txt-2 country_transport" name="countries[1]" id="country_1">
                                                    <option value="" disabled>Select Country</option>
                                                </select>
                                            </span>

                                            <input type="hidden" name="country_transport_name[1]" class="country_transport_name">
                                        </div>

                                        <div class="form-group" class="cust_title_trans">
                                            <span class="info-container" style="display:flex; margin-bottom: 0px !important;">
                                            <input class="edit-in_txt-2 w-47" type="text" name="transport_title[1]" id="title_1" placeholder="Type" style="margin-right: 2px;">
                                            
                                        <span class="info-icon-top" style="margin-right: -20px; " onclick="toggleInfoBox(this)" data-info='Name of transport option. Examples: DHL Overnight, PostNet 3-Day National, Buyer collecting in Central London. Multiple types per country allowed - add more by pressing "Add More." Check local transport and delivery costs for your country.'> 
                                           <i class="bi bi-info-circle-fill"></i> </span>
                                        </span>
                                        </div>
                                    </div>


                                    <div class="row">
                                        <div class="form-group">
                                            <span class="info-container" >
                                            <span class="info-icon-top" style="margin-left:-20px;" onclick="toggleInfoBox(this)" data-info='Fuller explanation of transport option so buyers can choose. Things like: How long, how far, what insurance included. Example: "DHL Overnight" - service delivered nationwide before 6 PM if collected previous day by 1 PM, includes insurance.'> 
                                               <i class="bi bi-info-circle-fill"></i> </span>
                                            <textarea name="transport_description[1]" id="description_1" placeholder="Description"></textarea>
                                        </span>
                                        </div>
                                        <div class="form-group">
                                             <span class="info-container" style="display:flex;">
                                            <input class="edit-in_txt-2 cost-input" type="text"  name="transport_cost[1]" id="cost_1" placeholder="Cost" style="margin-right: 2px;">
                                            <span class="info-icon-top" style="margin-right: -20px;" onclick="toggleInfoBox(this)" data-info='Cost of this transport option only. Check local transport and delivery costs for your country.'> 
                                            <i class="bi bi-info-circle-fill"></i> </span>
                                        </span>
                                        </div>
                                    </div>
                                    <div class="button-group">
                                        <button type="button" class="remove-btn" onclick="removeField(1)" id="removeBtn_1" disabled>Remove</button>
                                    </div>
                                </fieldset>
                            </div>




                            <div id="insuranceFormContainer">
                                <!-- Initial transport cost entry -->
                                <fieldset id="fieldset_ins_1" class="fieldset_ins fieldset_ins_1 transportui">
                                    <legend class="legend">Insurance Cost details for Country 1</legend>
                                    <div class="row">
                                        <div class="form-group" style="margin-bottom:0px !important;">
                                         <span class="info-container" syle="margin-bottom: 0px !important;">
                                            <span class="info-icon-top" style="margin-left:-20px;" onclick="toggleInfoBox(this)" data-info='Which country this insurance option applies to. Check local insurance costs - generally postal service or courier will have options.'> 
                                           <i class="bi bi-info-circle-fill"></i> </span>
                                               

                                            <select class="edit-in_txt-2 country_insurance" name="countries_ins[1]" id="country_ins_1">
                                                <option value="" disabled>Select Country</option>
                                            </select>
                                        </span>

                                            <input type="hidden" name="country_insurance_name[1]" class="country_insurance_name">
                                        </div>
                                        <div class="form-group">
                                              <span class="info-container" style="display:flex;margin-bottom: 0px !important;">
                                            <input class="edit-in_txt-2 " type="text" name="insurance_title[1]" id="insurance_title_1" placeholder="Type" style="margin-right:2px !important;">
                                             <span class="info-icon-top" style="margin-right: -20px; display:flex" onclick="toggleInfoBox(this)" data-info='Name of insurance option. Example: Basic Insurance, Standard FedEx. Multiple types per country allowed - add more by pressing "Add More."'> 
                                            <i class="bi bi-info-circle-fill"></i> </span>
                                        </span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group">
                                            <span class="info-container">
                                            <span class="info-icon-top" style="margin-left:-20px;" onclick="toggleInfoBox(this)" data-info='Details about insurance coverage. Examples: "Basic Insurance" - covers up to $1,000 for losses. "Standard FedEx" - covers up to $1,000 for damages and losses in transit if items in original packaging.'> 
                                               <i class="bi bi-info-circle-fill"></i> </span>
                                               
                                            <textarea name="insurance_description[1]" id="insurance_description_1" placeholder="Description" class="insurance_custom"></textarea>
                                        </span>
                                        </div>
                                        <div class="form-group">
                                              <span class="info-container" style="display:flex;">
                                            <input class="edit-in_txt-2 cost-input"  type="text"  name="insurance_cost[1]" id="insurance_cost_1" placeholder="Cost" style="margin-right:2px !important;">
                                            <span class="info-icon-top" style="margin-right: -20px; display:flex" onclick="toggleInfoBox(this)" data-info= 'Cost of this insurance option only.'> 
                                            <i class="bi bi-info-circle-fill"></i> </span>
                                        </span>
                                        </div>
                                    </div>
                                    <div class="button-group">
                                        <button type="button" class="remove-btn" onclick="insuranceremoveField(1)" id="insurance_removeBtn_1" disabled>Remove</button>
                                    </div>
                                </fieldset>
                            </div>


                            <input class="login-btn edit-in_btn m-auto" type="submit" onclick="return CheckValidationForQuery()" value="Submit" id="submit-data">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- EDIT-DEAL-POPUP -->

    <div class="modal fade brokerdealpopup" id="edit-deal-popup" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog modal-dialog-edit" role="document">
            <div class="modal-content clearfix">
                <div class="modal-heading">
                    <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close" id="close-popup">
                        <span aria-hidden="true">×</span>
                    </button>
                    <h1>Edit Deal</h1>
                </div>
                <div class="modal-body">
                    <div class="edit-in">
                        <form id="dealForm1" method="post" enctype="multipart/form-data">
                            <input type="hidden" id="dealid" name="dealid" value="">
                            <input type="hidden" name="deleted_images" class="deleted-images">

                            @csrf
                             <span class="info-container">
                                <span class="info-icon-top leftinfobox editinfo" onclick="toggleInfoBox(this)" data-info='Select one photo as your main image to grab attention. Always use an image, not a video, for the main display. Max 2MB per image. Good images make a huge difference in sales. Tip: WhatsApp images to yourself to reduce file size easily.'> 
                                   <i class="bi bi-info-circle-fill"></i> </span>
                            <label for="product_image" style="width:100% !important;text-align: left; display: block;">
                                Update Images
                                <label class="edit-in_txt-2 add-more-plan" for="product_imgage">
                                    Update Images (multiple) Image Size(277px X 277px)
                                    <img src="{{asset('broker/images/upload.png')}}" alt="">
                                    <input type="file" name="product_image[]" class="update_product_image" id="product_image" title="Upload Attachment" multiple accept="image/*,video/*">
                                </label>
                            </label>
                            </span>

                            <input type="hidden" name="main_image" id="update_main_image">
                            <div id="imagePreviewUpadate" class="image-preview"></div>
                             <span class="info-container">
                            <span class="info-icon-top leftinfobox" style="margin-top:4px;" onclick="toggleInfoBox_edit(this)" data-info='Think about what makes someone want to look further. Example: "Brand X Mountain Bike, Carbon Fibre Frame, 29-inch Wheels"'> 
                            <i class="bi bi-info-circle-fill"></i></span>
                            <label for="product_namee" style="width:100% !important;text-align: left; display: block;">
                                Product Name:
                                <input class="edit-in_txt-2" type="text" id="product_namee" name="product_name" placeholder="Product Name">
                            </label>
                            </span>

                             <span class="info-container">
                             <span class="info-icon-top leftinfobox" style="margin-top:4px;"  onclick="toggleInfoBox(this)" data-info='<a href="https://www.FerrariCappuccinoKing47.com" target="_blank">www.FerrariCappuccinoKing47.com</a> 
                                Key things people want to know about the product. Keep under 5 lines - save specific details for the section lower on the page.<br>
                                Example: "Ferrari Cappuccino King 47 - Built-in bean grinder, one-touch brewing for quick coffee, programmable timer, adjustable brew strength and cup size, built-in reusable filter, compact modern design, auto shut-off and energy-efficient. See "'>  
                                    <i class="bi bi-info-circle-fill"></i> </span>
                            <label for="product_descriptionn" style="width:100% !important;text-align: left; display: block;">
                                Product Description:
                                <textarea class="edit-in-textarea" id="product_descriptionn" name="product_description" placeholder="Product Description"></textarea>
                            </label>
                            </span>
                            <span class="info-container w-49" >
                            <span class="info-icon-top" style="margin-left:-20px;" onclick="toggleInfoBox(this)" data-info="Standard market price competitors charge for the same or similar product. Shows buyers real value of your offer. Don't exaggerate - if you do, buyers won't believe other things you say. It's all about community."> 
                                <i class="bi bi-info-circle-fill"></i> </span>
                            <label for="typcal_pricee" style="width:100% !important;text-align: left; display: block;">
                                Typical Price:
                                <input class="edit-in_txt-2" style="margin-top:5px;" id="typcal_pricee" name="typcal_price" type="text" placeholder="Typical Price" onkeypress="return isNumberKeyTypical(event)">
                            </label>
                            </span>

                             <span class="info-container w-49">
                            <label for="typcal_pricee" style="width:100% !important;text-align: left; display: block;">
                                Selling Price:
                                <input class="edit-in_txt-2" style="margin-top:5px;" id="selling_pricee" name="selling_price" type="text" placeholder="Selling Price" oninput="validatePriceInput(this)">
                            </label>
                             <span class="info-icon-top" style="margin-right: -20px;" onclick="toggleInfoBox(this)" data-info="Your Sumo offer price. Lower prices sell much quicker - better to complete 10 small-profit deals than 1 that drags on. Lower prices build loyalty and word-of-mouth. Many products let you make 10% profit even at half market price. If you wouldn't share the bargain with friends, it's probably not a good deal."> 
                               <i class="bi bi-info-circle-fill"></i> </span>
                            </span>
                            
                            <span class="info-container">
                            <span style="margin-top:4px;" class="info-icon-top leftinfobox" onclick="toggleInfoBox(this)" data-info='Controls how your payment divides between deal activation and fulfillment. Example: 60/40 split = you get 60% when deal triggers, 40% after delivery. ("Triggered" = when Sumo charges buyers once enough join to get wholesale deal - they&apos;re locked in. Before this, they can withdraw without penalty.) <br><br> Larger upfront amount = better cash flow (you get paid when triggered). Smaller upfront amount = more buyer trust. Buyers see your split, so it signals your confidence and credibility. Some buyers prefer you get 0% until they have their product. With friends/family, they might be fine with you getting all money upfront. Maybe you need money upfront to buy inventory - your call. It&apos;s about building trust.'>  
                             <i class="bi bi-info-circle-fill"></i> </span>
                            
                            <label for="split_payy" style="text-align: left; display: block;">
                                Split Payment:
                                <label class="edit-in_txt-2 p-0  overflow-hidden" style="justify-content: flex-start; padding-left: 10px !important; gap: 10px; cursor: pointer;">
                                    <input type="checkbox" class="split_pay" id="split_payy" name="split_pay" onchange="split_payment_e(this)"> Split Payment
                                </label>
                            </label>
                            </span>

                            <span class="info-container w-49">
                            <span class="info-icon-top" style="margin-left:-20px;" onclick="toggleInfoBox(this)" data-info="Choose your selling currency, usually your country's currency.">  
                            <i class="bi bi-info-circle-fill"></i> </span>
                            <label for="dropdown_selectorr" style="width:100% !important;text-align: left; display: block;">
                                Currency:
                                <label class="edit-in_txt-2 p-0 overflow-hidden">
                                    <select name="currency" id="dropdown_selectorr">
                                        <option value="" selected disabled>--Select Currency--</option>


                                        <option value="AED">AED - United Arab Emirates Dirham</option>
                                    <option value="AMD">AMD - Armenian Dram</option>
                                    <option value="ANG">ANG - Netherlands Antillean Guilder</option>
                                    <option value="AUD">AUD - Australian Dollar</option>
                                    <option value="CAD">CAD - Canadian Dollar</option>
                                    <option value="CHF">CHF - Swiss Franc</option>
                                    <option value="DKK">DKK - Danish Krone</option>
                                    <option value="EUR">EUR - Euro</option>
                                    <option value="FKP">FKP - Falkland Islands Pound</option>
                                    <option value="GBP">GBP - British Pound Sterling</option>
                                    <option value="HKD">HKD - Hong Kong Dollar</option>
                                    <option value="ILS">ILS - Israeli New Shekel</option>
                                    <option value="INR">INR - Indian Rupee</option>
                                    <option value="JOD">JOD - Jordanian Dinar</option>
                                    <option value="MAD">MAD - Moroccan Dirham</option>
                                    <option value="MRU">MRU - Mauritanian Ouguiya</option>
                                    <option value="MYR">MYR - Malaysian Ringgit</option>
                                    <option value="NZD">NZD - New Zealand Dollar</option>
                                    <option value="QAR">QAR - Qatari Rial</option>
                                    <option value="RUB">RUB - Russian Rouble</option>
                                    <option value="SHP">SHP - Saint Helena Pound</option>
                                    <option value="SGD">SGD - Singapore Dollar</option>
                                    <option value="THB">THB - Thai Baht</option>
                                    <option value="TRY">TRY - Turkish Lira</option>
                                    <option value="USD">USD - United States Dollar</option>
                                    <option value="XAF">XAF - Central African CFA Franc</option>
                                    <option value="XCD">XCD - Eastern Caribbean Dollar</option>
                                    <option value="XOF">XOF - West African CFA Franc</option>
                                    <option value="XPF">XPF - CFP Franc</option>
                                    <option value="ZAR">ZAR - South African Rand</option>

                                    </select>
                                </label>
                            </label>
                             </span>
                            
                            <span class="info-container w-49">
                             <label for="expiry_date" style="width:100% !important;text-align: left; display: block;">
                                Expiration Date:
                                <input class="edit-in_txt-2" id="expiry_datee" name="expiry_date" type="date" min="{{date('Y-m-d')}}" placeholder="Expiration Date" style="margin-top:5px;">
                            </label>
                             <span class="info-icon-top" style="margin-right: -20px;" onclick="toggleInfoBox(this)" data-info="When deal gets deleted if not triggered. Two reasons:<br/>
                                1.  Wholesale quote won't be valid forever - check with supplier <br/>
                                2.  Creates urgency to close the deal "> 
                                <i class="bi bi-info-circle-fill"></i></span>
                            </span>

                          

                            <select data-split-payment="0" name="billed_now_price" class="edit-in_txt-2 p-0 w-49 overflow-hidden billed_now_price" id="billed_now_price" onchange="bill_type_handel_e(this)" style="display: none; outline: none; padding: 0 10px !important;">
                                <option value="">--Bill Now --</option>
                                @for ($i =0 ; $i <= 95; $i+=5 ) <option value="{{$i}}">{{$i}}%</option>@endfor

                            </select>
                             <span class="info-container">
                                <span class="info-icon-top" style="margin-left:-20px;margin-top: 5px;" onclick="toggleInfoBox(this)" data-info="Total units that must sell to trigger the deal. (&quot;Triggered&quot; = when Sumo charges buyers once enough join - they're locked in. Before this, they can withdraw without penalty.) "> 
                                    <i class="bi bi-info-circle-fill"></i></span>
                            <label for="unit" style="text-align: left; display: block;">
                                Number of Unit:
                                <input class="edit-in_txt-2" id="unitt" name="unit" type="text" placeholder="Number of Unit" style="margin-top:5px;">
                            </label>
                            </span>

                            <input class="edit-in_txt-2 w-49 " id="bill_on_exicutionn" type="text" placeholder="Bill  when Triggered" readonly style="display: none;">



                            <input class="edit-in_txt-2 " id="bill_on_deliveryy" type="text" placeholder="Broker Paid on Fulfilment" readonly style="display: none;">

                            <input type="hidden" name="bill_on_tigger" id="bill_on_tiggerr" value="">

                            <input type="hidden" name="bill_on_fulfilment" id="bill_on_fulfilmentt" value="">

                             <span class="info-container w-49">
                            <span class="info-icon-top" style="margin-left:-20px" onclick="toggleInfoBox(this)" data-info="Correct category helps buyers find your product in searches. Choose the category you'd go to if buying. " > 
                                <i class="bi bi-info-circle-fill"></i> </span>

                            <label for="category" style="width:100% !important;text-align: left; display: block;">
                                Category:
                                <label class="edit-in_txt-2 p-0 overflow-hidden" style="margin-top:5px;">
                                    <select name="category" id="categoryy">
                                        <option value="" selected disabled>--Select Category--</option>
                                        @forelse ($categories as $category)
                                        <option value="{{$category->id}}" disabled>{{$category->category_name}}</option>
                                        @forelse ($category->subcategory as $subcategory)
                                        <option value="{{$subcategory->cat_id.','.$subcategory->id}}">&nbsp;&nbsp;{{$subcategory->subcategory_name}}</option>
                                        @empty
                                        @endforelse
                                        @empty
                                        @endforelse
                                    </select>
                                </label>
                            </label>
                            </span>

                            <label for="country" style="width:49% !important;text-align: left; display: block;">
                                Country:
                                <label class="edit-in_txt-2 p-0 overflow-hidden" style="margin-top:5px;">
                                    <select name="country" id="countryy">
                                        <option value="" selected>--Select Country--</option>
                                        @foreach($country as $countryname)
                                        <option value="{{$countryname->id}}">{{$countryname->name}}</option>
                                        @endforeach

                                    </select>

                                </label>
                            </label>
                            <span class="info-container">
                                <span class="info-icon-top" style="margin-left:-20px;margin-top:4px;" onclick="toggleInfoBox(this)" data-info='Countries/regions you can sell and ship to. More than one country not recommended - easier to make separate deals per country. If selling to other countries, consider transport, insurance options per country, currency fluctuations, additional import duties, and how your selling price will be received in that country.'  >
                                 <i class="bi bi-info-circle-fill"></i>   </span>
                            <label for="country_Offered" style="width:100% !important;text-align: left; display: block;">
                                Shipping Area:
                                <label class="edit-in_txt-2 p-0 border-0" style="margin-top:5px;">
                                    <select name="country_Offered[]" multiple class="countrySelect">
                                        @foreach($country as $countryname)
                                        <option value="{{$countryname->id}}">{{$countryname->name}}</option>
                                        @endforeach
                                    </select>
                                </label>
                            </label>
                            </span>
                            <!-- <textarea class="edit-in-textarea" id="payment_terms" name="payment_terms" placeholder="Payment terms"></textarea> -->
                             <span class="info-container">
                                <span class="info-icon-top" style="margin-left:-20px;margin-top:4px;" onclick="toggleInfoBox(this)" data-info="whether you accept returns/refunds and clearly explain terms. Don't try to sound 'nice' to where it's not obvious what you mean - be direct. Sumo is about being honest. If no refunds, just say so. If it's factory refund, say 'factory says this and that; contact them directly' or whatever your terms are. <br/> Check supplier's refund/returns policy and transport charges. Build cost of returns into your price if offering this. Examples: 'Yes - We offer full refund if product is faulty.' 'No refunds - buying as group from this factory for first time, super low price because I created this deal for free, no profit, we're all taking small risk."> 
                                    <i class="bi bi-info-circle-fill"></i> </span>
                            <label for="return-refund" style="width:100% !important;text-align: left; display: block;">
                                Return & Refund:

                                <div class="edit-in_txt-2 p-0" style="margin-top:5px;">

                                    <h4>Return & Refund <img src="{{asset('broker/images/dropdown.png')}}" alt=""></h4>
                                    <div class="refund-dropdown">
                                        <ul>
                                            <li><input type="checkbox" class="yes-value" id="yes" value="yes">Yes</li>
                                            <li><input type="checkbox" class="no-value" id="no" value="no">No</li>
                                            <li><textarea class="edit-in-textarea edit-in-textarea-drop active mb-0" id="descriptionn" name="description" placeholder="Description"></textarea></li>
                                        </ul>
                                    </div>
                                </div>
                            </label>
                            </span>

                            <span class="info-container">
                            <span class="info-icon-top" style="margin-left:-20px;margin-top:4px;" onclick="toggleInfoBox(this)" data-info="Share warranty details for buyer confidence and peace of mind. Your supplier should offer same or better terms to you than what you offer buyers. Be clear and direct about what you're offering. Better to say you don't know or say nothing than promise something you can't fulfill."> 
                               <i class="bi bi-info-circle-fill"></i> </span>
                            <label for="warranty_termss" style="width:100% !important;text-align: left; display: block;">Warranty Terms:
                                <textarea style="margin-top:5px;" class="edit-in-textarea" placeholder="Warranty Terms" id="warranty_termss" name="warranty_terms"></textarea>
                            </label>
                            </span> 
                            <span class="info-container">
                            <span class="info-icon-top" style="margin-left:-20px; margin-top:4px;" onclick="toggleInfoBox(this)" data-info="This tells all about the deal, not the product. Once buyer chooses your product, they need practical details of getting it - not more selling points. <br/>
                                What buyers want to know: Can I pick up at your house? What times work? Where do I go? Can I collect later if away?<br/>
                                Tell buyers your rules clearly. Maybe only Saturday pickups, packaging choices, extra help you'll provide. Be upfront about limitations and risks - like basic packaging might cause scratches, but they can pay extra for better protection. Maybe tell buyers this manufacturer takes 4 weeks rather than 2 but quality is better; maybe you're not making money on this deal so everyone's taking a chance on quality.<br/>
                                The point: Set clear expectations about what you will/won't do, what you know/don't know, so buyers know exactly what they're getting into before committing.<br/>">
                                                                
                               <i class="bi bi-info-circle-fill"></i> </span>
                            <label for="additional_info" style="width:100% !important;text-align: left; display: block;">Additional Info:
                                <textarea style="margin-top:5px;" class="edit-in-textarea" placeholder="An IMPORTANT field: Describe deal details, collection location, times, dates, and collection deadlines etc. Delivery details: Packaging, delivery type. Issue resolution and non-responsibility issues etc. Inform buyers to manage expectations, avoid repetitive info. Product knowledge, deal limitations, and risks etc." id="additional_infoo" name="additional_info"></textarea>
                            </label>
                            </span>
                            
                            <h3>Product Details</h3>
                            <div class="filed_area w-100" id="filed_area">
                                
                                <div class="info-container w-49">
                                <span class="info-icon-top" style="margin-left:-20px; margin-top-20px;" onclick="toggleInfoBox(this)" data-info="All details like size, weight, materials, etc., plus links to other sites. Helpful to show what it costs on other websites, YouTube videos about the product, or manufacturer's website. You can add more fields/blocks - no need to keep to three."> 
                                    <i class="bi bi-info-circle-fill"></i> </span>
                                <input class="edit-in_txt-2 w-49 mb-0 product_detail product_detail_1" type="text" id="product_detail_1" name="product_detail[]" placeholder="Detail- 1">
                                </div>
                                <input class="edit-in_txt-2 w-49 mb-0 product_detail product_detail_2" type="text" id="product_detail_2" name="product_detail[]" placeholder="Detail- 2">
                                <input class="edit-in_txt-2 w-49 mb-0 product_detail product_detail_3" type="text" id="product_detail_3" name="product_detail[]" placeholder="Detail- 3">
                            </div>
                            <div class="edit-in_txt-2 w-100 p-0 overflow-hidden border-0 mb-5 mt-3">
                                <input class="login-btn edit-in_btn ml-0" type="button" onclick="addMore()" value="Add More +">
                            </div>

                            <div id="edittransportFormContainer">
                                <!-- Initial transport cost entry -->
                                <fieldset id="editfieldset_1" class="editfieldset editfieldset_1 transportui">
                                    <legend class="legend">Transport Cost / Collection details for country 1</legend>
                                    <div class="row">
                                        <div class="form-group">
                                             <span class="info-container" style="width:99% !important; margin-bottom: 0px !important;">
                                                <span class="info-icon-top" style="margin-left:-20px;" onclick="toggleInfoBox(this)" data-info='Which country this transport option applies to. Depending on your country, you may need to find out local transport and delivery costs. You can offer to deliver yourself or for buyers to collect, but this may put some buyers off. Meeting buyers in person is great for building relationships for future dealings.'> 
                                                   <i class="bi bi-info-circle-fill"></i> </span>
                                            <select class="edit-in_txt-2 editcountry_transport" name="countries[1]" id="editcountry_1">
                                                <option value="" disabled>Select Country</option>
                                            </select>
                                        </span>
                                            <input type="hidden" name="country_transport_name[1]" class="editcountry_transport_name">
                                        </div>
                                        <div class="form-group">
                                            <span class="info-container" style="display:flex; margin-bottom: 0px !important;">
                                            <input class="edit-in_txt-2 " type="text" name="transport_title[1]" id="edittitle_1" placeholder="Title">
                                             <span class="info-icon-top" style="margin-right: -20px; " onclick="toggleInfoBox(this)" data-info='Name of transport option. Examples: DHL Overnight, PostNet 3-Day National, Buyer collecting in Central London. Multiple types per country allowed - add more by pressing "Add More." Check local transport and delivery costs for your country.'> 
                                            <i class="bi bi-info-circle-fill"></i> </span>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group">
                                             <span class="info-container" >
                                            <span class="info-icon-top" style="margin-left:-20px;" onclick="toggleInfoBox(this)" data-info='Fuller explanation of transport option so buyers can choose. Things like: How long, how far, what insurance included. Example: "DHL Overnight" - service delivered nationwide before 6 PM if collected previous day by 1 PM, includes insurance.'> 
                                               <i class="bi bi-info-circle-fill"></i> </span>
                                            <textarea name="transport_description[1]" id="editdescription_1" placeholder="Description"></textarea>
                                            </span>
                                        </div>
                                        <div class="form-group">
                                         <span class="info-container" style="display:flex;">
                                            <input class="edit-in_txt-2 cost-input" type="text"  name="transport_cost[1]" id="editcost_1" placeholder="Cost">
                                         <span class="info-icon-top" style="margin-right: -20px;" onclick="toggleInfoBox(this)" data-info='Cost of this transport option only. Check local transport and delivery costs for your country.'> 
                                            <i class="bi bi-info-circle-fill"></i> </span>
                                        </span>
                                        </div>
                                    </div>
                                    <div class="button-group">
                                        <button type="button" class="editremove-btn" onclick="editremoveField(1)" id="editremoveBtn_1" disabled>Remove</button>
                                    </div>
                                </fieldset>
                            </div>


                            <div id="editinsuranceFormContainer">
                                <!-- Initial insurance cost entry -->
                                <fieldset id="editfieldset_ins_1" class="editfieldset_ins editfieldset_ins_1 transportui">
                                    <legend class="legend">Insurance Cost details for country 1</legend>
                                    <div class="row">
                                        <div class="form-group">
                                        <span class="info-container" syle="margin-bottom: 0px !important;">
                                            <span class="info-icon-top" style="margin-left:-20px;" onclick="toggleInfoBox(this)" data-info='Which country this insurance option applies to. Check local insurance costs - generally postal service or courier will have options.'> 
                                           <i class="bi bi-info-circle-fill"></i> </span>
                                            <select class="edit-in_txt-2 editcountry_insurance" name="countries_ins[1]" id="editcountry_ins_1">
                                                <option value="" disabled>Select Country</option>
                                            </select>
                                        </span>

                                            <input type="hidden" name="country_insurance_name[1]" class="editcountry_insurance_name">
                                        </div>
                                        <div class="form-group">
                                          <span class="info-container" style="display:flex;margin-bottom: 0px !important;">
                                            <input class="edit-in_txt-2" type="text" name="insurance_title[1]" id="editinsurance_title_1" placeholder="Title">
                                          <span class="info-icon-top" style="margin-right: -20px; display:flex" onclick="toggleInfoBox(this)" data-info='Name of insurance option. Example: Basic Insurance, Standard FedEx. Multiple types per country allowed - add more by pressing "Add More."'> 
                                            <i class="bi bi-info-circle-fill"></i> </span>
                                        </span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group">
                                        <span class="info-container">
                                            <span class="info-icon-top" style="margin-left:-20px;" onclick="toggleInfoBox(this)" data-info='Details about insurance coverage. Examples: "Basic Insurance" - covers up to $1,000 for losses. "Standard FedEx" - covers up to $1,000 for damages and losses in transit if items in original packaging.'> 
                                               <i class="bi bi-info-circle-fill"></i> </span>
                                            <textarea name="insurance_description[1]" id="editinsurance_description_1" placeholder="Description"></textarea>
                                        </span>
                                        </div>
                                        <div class="form-group">
                                         <span class="info-container" style="display:flex;">
                                            <input class="edit-in_txt-2 cost-input" type="text" type="text" name="insurance_cost[1]" id="editinsurance_cost_1" placeholder="Cost">
                                         <span class="info-icon-top" style="margin-right: -20px; display:flex" onclick="toggleInfoBox(this)" data-info= 'Cost of this insurance option only.'> 
                                            <i class="bi bi-info-circle-fill"></i> </span>
                                        </span>
                                        </div>
                                    </div>
                                    <div class="button-group">
                                        <button type="button" class="editremove-btn" onclick="editinsuranceremoveField(1)" id="editinsurance_removeBtn_1" disabled>Remove</button>
                                    </div>
                                </fieldset>
                            </div>





                            <input class="login-btn edit-in_btn m-auto" type="submit" onclick="return CheckValidationupdateForQuery()" value="Submit" id="submit-updated-data">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    
<!-- Mobile/Tablet Only Popup -->
<div class="modal fade" id="brokerDealPopup" tabindex="-1" aria-labelledby="brokerDealLabel" aria-hidden="true">
  <div class="modal-dialog modal-xxl">
    <div class="modal-content border-0 shadow-lg rounded-4 position-relative mx-auto" style="max-width: 95%;">
      
      <!-- Header -->
      <div class="modal-header border-0 justify-content-center pb-0">
        <h4 class="modal-title fw-bold text-center" id="brokerDealLabel">
          Better Experience on Desktop 💻
        </h4>
        <button type="button" class="btn-close position-absolute end-0 top-0 m-3 custom-close"
                data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Body -->
      <div class="modal-body text-center py-5 px-4">
        <p class="lead text-muted mb-5 px-2 fs-5 fw-medium">
          For the Better experience, please create your deal from a desktop screen.
        </p>
        <button id="closePopupBtn" type="button" class="btn px-5 py-3 fs-5 rounded-pill custom-btn">
          Got it
        </button>
      </div>

    </div>
  </div>
</div>

    <!-- JS -->
    @include('broker.include.footerjs')

    <script src="/broker/js/jquery.multiselect.js"></script>
    <link href="/broker/css/jquery.multiselect.css" rel="stylesheet" type="text/css" />


<script>
$(document).ready(function () {
    $(document).on('click', '.country_transport', function () {
        var $select = $(this);
        var optionsCount = $select.find('option').length;

        // Check if dropdown has no options or only default disabled one
        if (optionsCount <= 1) {
            toastr.error('Please select shipping country first.');
        }
    });
    
     $(document).on('click', '.country_insurance', function () {
        var $select = $(this);
        var optionsCount = $select.find('option').length;

        if (optionsCount <= 1) {
            toastr.error('Please select shipping country first.');
        }
    });
    
     $(document).on('click', '.editcountry_transport', function () {
        var $select = $(this);
        var optionsCount = $select.find('option').length;

        if (optionsCount <= 1) {
            toastr.error('Please select shipping country first.');
        }
    });
    
     $(document).on('click', '.editcountry_insurance', function () {
        var $select = $(this);
        var optionsCount = $select.find('option').length;

        if (optionsCount <= 1) {
            toastr.error('Please select shipping country first.');
        }
    });
    
    
});
</script>

    <!-- Styles -->
<style>

  #brokerDealLabel {
    color: #055f83 !important;
  }

  .custom-btn {
    background-color: #055f83 !important;
    border: 2px solid #055f83 !important;
    color: #fff !important;
    font-weight: 600;
    transition: all 0.3s ease-in-out;
  }

  .custom-btn:hover,
  .custom-btn:focus {
    background-color: #044e69 !important;
    border-color: #044e69 !important;
    color: #fff !important;
  }

  /* Close icon tint (Bootstrap 5 uses an SVG filter) */
  .custom-close {
    filter: invert(26%) sepia(54%) saturate(1421%) hue-rotate(164deg) brightness(94%) contrast(101%);
    opacity: 0.9;
    transition: all 0.3s ease;
  }

  .custom-close:hover {
    opacity: 1;
    transform: scale(1.05);
  }
  
  #brokerDealPopup * {
    background-image: none !important;
  }

 
  .modal-dialog {
    margin-top: 8vh !important; 
    margin-bottom: auto !important;
    display: flex;
    justify-content: center;
    align-items: flex-start !important; 
  }


  .modal.show .modal-dialog {
    transform: translateY(0) !important;
  }

  
  #brokerDealPopup .modal-content {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    overflow: hidden;
    min-height: 375px; /* ~1.5x taller */
  }

 
  #brokerDealPopup .modal-body {
    padding-top: 3rem;
    padding-bottom: 3rem;
  }

  
  #brokerDealPopup .modal-title {
    font-size: 1.7rem;
  }

  #brokerDealPopup p.lead {
    font-size: 1.25rem;
    line-height: 1.8;
  }

  #brokerDealPopup .btn-close {
    filter: invert(0.5) brightness(2);
  }


  .modal-backdrop.show {
    opacity: 0.7 !important;
  }

  @media (min-width: 768px) {
    #brokerDealPopup .modal-content {
      max-width: 600px;
    }
  }

  @media (min-width: 1400px) {
    .modal-xxl {
      max-width: 1200px;
    }
  }
</style>


<script>
  window.addEventListener('load', function () {
    // Only show on /brokers/deals
    if (window.location.pathname !== '/brokers/deals' &&
        window.location.href !== 'https://sumo.market/brokers/deals') return;
    
    if (window.innerWidth >= 1024) return;
    
    const checkLoader = setInterval(() => {
      const loader = document.querySelector('.loading');
      const isVisible = loader && window.getComputedStyle(loader).display !== 'none' && loader.offsetParent !== null;

      if (!isVisible) {
        clearInterval(checkLoader);

        const el = document.getElementById('brokerDealPopup');
        if (!el) return;
        
        if (window.bootstrap && typeof bootstrap.Modal === 'function') {
          const modalInstance = new bootstrap.Modal(el, {
            backdrop: true, 
            keyboard: true
          });
          modalInstance.show();
          
          document.getElementById('closePopupBtn').addEventListener('click', function() {
            modalInstance.hide();
          });
        }

        // Bootstrap 4 fallback
        else if (typeof $ !== 'undefined' && $.fn && $.fn.modal) {
          $('#brokerDealPopup').modal({
            backdrop: true,
            keyboard: true,
            show: true
          });

          $('#closePopupBtn').on('click', function() {
            $('#brokerDealPopup').modal('hide');
          });
        }
      }
    }, 300);
  });
</script>







    <style>
        .login-btn {
            background: #055f83 !important;

        }

        div#transportFormContainer {
            width: 100%;
        }

        div#insuranceFormContainer {
            width: 100%;
        }

        div#edittransportFormContainer {
            width: 100%;
        }

        div#editinsuranceFormContainer {
            width: 100%;
        }

        .transportui {
            margin-bottom: 15px;
            padding: 15px;
            border-radius: 5px;
            /* border: 1px solid #ddd; */
        }

        .legend {

            font-weight: 600;
            text-align: left;
            /* Align legend to the left
            padding-bottom: 5px; */
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #9A9A9A;
            color: #737373;
            font-size: 13px;

        }

        .form-group textarea {
            resize: vertical;
            height: 40px;
        }

        .row {
            display: flex;
            gap: 10px;
        }

        .row .form-group {
            flex: 1;
        }

        .button-group {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .button-group button {
            padding: 10px 20px;
            background: #055f83;
            color: #fff !important;
            font-size: 16px;
            border: none;
            display: flex;
            text-align: center;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border-radius: 20px;
        }

        .button-group button:hover {
            background-color: #055f83;
        }

        .button-group button:disabled {
            background-color: #ccc;
            cursor: not-allowed;
        }
    </style>

    <!-- Add More Transport fields Functionality -->
    <script>
        function getNextAvailableId() {
            let existingIds = [];
            $(".fieldset").each(function() {
                let id = parseInt($(this).attr("id").split("_")[1]);
                existingIds.push(id);
            });

            existingIds.sort(function(a, b) {
                return a - b;
            });

            // Find the first missing number
            let nextId = 1;
            for (let i = 0; i < existingIds.length; i++) {
                if (existingIds[i] !== nextId) {
                    break;
                }
                nextId++;
            }
            return nextId;
        }


        let nextId = 2;

        function reindexFields() {
            $(".fieldset").each(function(index) {
                let newId = index + 1;
                $(this).attr("id", "fieldset_" + newId);
                $(this).attr("class", "fieldset fieldset_" + newId + " transportui");
                $(this).find(".legend").text("Transport Cost / Collection details for country " + newId);

                $(this).find(".country_transport").attr("name", "countries[" + newId + "]").attr("id", "country_" + newId);
                $(this).find(".country_transport_name").attr("name", "country_transport_name[" + newId + "]");
                $(this).find(".country_transport_id").attr("name", "transport_country_id[" + newId + "]");
                $(this).find("input[name^='transport_title']").attr("name", "transport_title[" + newId + "]").attr("id", "title_" + newId);
                $(this).find("textarea[name^='transport_description']").attr("name", "transport_description[" + newId + "]").attr("id", "description_" + newId);
                $(this).find("input[name^='transport_cost']").attr("name", "transport_cost[" + newId + "]").attr("id", "cost_" + newId);

                $(this).find(".remove-btn").attr("onclick", "removeField(" + newId + ")");
            });
        }


        function updateSelectBoxes() {
            let selectedOptions = [];

            $(".ms-options > ul > li.selected > label input[type='checkbox']:checked").each(function() {
                let countryId = $(this).val();
                let countryName = $(this).closest("label").text().trim();

                selectedOptions.push({
                    id: countryId,
                    name: countryName
                });
            });

            $(".country_transport").each(function() {
                let $selectBox = $(this);
                let currentSelected = $selectBox.val();

                $selectBox.empty();
                $selectBox.append('<option value="" selected disabled>Select Country</option>');
               


                selectedOptions.forEach(function(item) {
                    let isSelected = item.id === currentSelected ? 'selected' : '';
                    $selectBox.append(`<option value="${item.id}" ${isSelected}>${item.name}</option>`);
                });

                if ($selectBox.val()) {
                    $selectBox.trigger("change");
                }
            });
        }

        function addMoreFields() {
            let newId = $(".fieldset").length + 1;

            let newFieldSet = `
    <fieldset class="fieldset fieldset_${newId} transportui" id="fieldset_${newId}">
        <legend class="legend">Transport Cost / Collection details for country ${newId}</legend>
        <div class="row">
            <div class="form-group">
                <select class="edit-in_txt-2 country_transport" name="countries[${newId}]" id="country_${newId}">
                    <option value="" disabled>Select Country</option>
                </select>
                <input type="hidden" name="country_transport_name[${newId}]" class="country_transport_name">
                <input type="hidden" name="transport_country_id[${newId}]" class="country_transport_id">
            </div>
            <div class="form-group" class="cust_title_ins">
                <input type="text" name="transport_title[${newId}]" id="title_${newId}" placeholder="Enter Title" >
            </div>
        </div>
        <div class="row">
            <div class="form-group">
                <textarea name="transport_description[${newId}]" id="description_${newId}" placeholder="Enter Description" ></textarea>
            </div>
            <div class="form-group" >
                <input type="text" class="edit-in_txt-2 cost-input" name="transport_cost[${newId}]" id="cost_${newId}" placeholder="Enter Cost" >
            </div>
        </div>
        <div class="button-group">
            <button type="button" class="remove-btn" onclick="removeField(${newId})">Remove</button>
        </div>
    </fieldset>`;

            $('#transportFormContainer').append(newFieldSet);
            updateFormButtons();
            updateSelectBoxes();
        }



        function removeField(id) {
            $(".fieldset_" + id).remove();
            reindexFields();
            updateFormButtons();
            updateSelectBoxes();
        }

        function updateFormButtons() {
            $('.add-more-btn').remove();

            if ($('.fieldset').length > 1) {
                $('.fieldset:last .button-group').append(`<button type="button" class="add-more-btn">Add More</button>`);
            } else {
                $('.fieldset .button-group').append(`<button type="button" class="add-more-btn">Add More</button>`);
            }

            $('.remove-btn').prop('disabled', $('.fieldset').length === 1);
        }

        $(document).ready(function() {
            updateFormButtons();
            updateSelectBoxes();

            $(document).on("click", ".add-more-btn", function() {
                addMoreFields();
            });

            $(document).on("change", ".ms-options > ul > li > label input[type='checkbox']", function() {
                updateSelectBoxes();
            });

            $(document).on("change", ".country_transport", function() {
                let selectedOption = $(this).find('option:selected');
                let countryId = selectedOption.val();
                let countryName = selectedOption.text();
                let $fieldset = $(this).closest(".fieldset");
                $fieldset.find(".country_transport_name").val(countryName).trigger('change');
                $fieldset.find(".country_transport_id").val(countryId).trigger('change');
            });

        });
    </script>




    <!-- Edit Functionality -->
    <script>
        let nexId = 2;

        // $(document).on('change', ".ms-options > ul > li > label input[type='checkbox']", function() {
        //  const selectedOptions = [];

        //  $(".ms-options > ul > li > label input[type='checkbox']:checked").each(function() {
        //      const id = $(this).val();
        //      const name = $(this).closest("label").text().trim();
        //      selectedOptions.push({
        //          id,
        //          name
        //      });
        //  });

        //  console.log("Updated selected optionsssss:", selectedOptions);
        // });

        function editupdateSelectBoxes() {
            let editselectedOptions = [];
            console.clear();
            $(".ms-options > ul > li > label input[type='checkbox']:checked").each(function() {
                let editcountryId = $(this).val();
                let editcountryName = $(this).closest("label").text().trim();

                if (!editselectedOptions.some(option => option.id === editcountryId)) {
                    editselectedOptions.push({
                        id: editcountryId,
                        name: editcountryName
                    });

                    console.log(`Selected Checkboxxxxxxxxxx: Value: ${editcountryId}, Label: ${editcountryName}`);
                }
            });

            $(".editcountry_transport").each(function() {
                let $editselectBox = $(this);
                let editcurrentSelected = $editselectBox.val();

                $editselectBox.empty();
                $editselectBox.append('<option value="" disabled selected>Select Country</option>');

                editselectedOptions.forEach(function(item) {
                    let isSelected = item.id === editcurrentSelected ? 'selected' : '';
                    $editselectBox.append(`<option value="${item.id}" ${isSelected}>${item.name}</option>`);
                });

                if ($editselectBox.val()) {
                    $editselectBox.trigger("change");
                }
            });
        }


        function editaddMoreFields() {
            let id = nexId++;

            let editnewFieldSet = `
<fieldset class="editfieldset editfieldset_${id} transportui" id="editfieldset_${id}">
    <legend class="legend">Transport Cost / Collection details for country ${id}</legend>
    <div class="row">
        <div class="form-group">
            <select class="edit-in_txt-2 editcountry_transport" name="countries[${id}]" id="editcountry_${id}" >
                <option value="" disabled>Select Country</option>
            </select>
            <input type="hidden" name="country_transport_name[${id}]" class="editcountry_transport_name">
            <input type="hidden" name="transport_country_id[${id}]" class="editcountry_transport_id">
        </div>
        <div class="form-group">
            <input type="text" name="transport_title[${id}]" id="edittitle_${id}" placeholder="Enter Title" >
        </div>
    </div>
    <div class="row">
        <div class="form-group">
            <textarea name="transport_description[${id}]" id="editdescription_${id}" placeholder="Enter Description" ></textarea>
        </div>
        <div class="form-group">
            <input type="text" class="edit-in_txt-2 cost-input" name="transport_cost[${id}]" id="editcost_${id}" placeholder="Enter Cost" >
        </div>
    </div>
    <div class="button-group">
        <button type="button" class="editremove-btn" onclick="editremoveField(${id})">Remove</button>
    </div>
</fieldset>`;

            $('#edittransportFormContainer').append(editnewFieldSet);
            editupdateFormButtons();
            editupdateSelectBoxes();
        }

        function editremoveField(id) {
            const $allFieldsets = $('.editfieldset');

            if ($allFieldsets.length === 1) {
                // Reset the fields instead of removing
                const $fieldset = $(`.editfieldset_${id}`);

                $fieldset.find('select.editcountry_transport').val('').trigger('change');
                $fieldset.find('input.editcountry_transport_name').val('');
                $fieldset.find('input.editcountry_transport_id').val('');
                $fieldset.find('input[type="text"]').val('');
                $fieldset.find('textarea').val('');
            } else {
                $(`.editfieldset_${id}`).remove();
            }

            editupdateFormButtons();
            editupdateSelectBoxes();
        }


        function editupdateFormButtons() {
            $('.editadd-more-btn').remove();

            let $allFieldsets = $('.editfieldset');
            let isMultiple = $allFieldsets.length > 1;

            $allFieldsets.find('.editremove-btn').prop('disabled', !isMultiple);

            $allFieldsets.last().find('.button-group').append(`
        <button type="button" class="editadd-more-btn">Add More</button>
    `);
        }

        $(document).ready(function() {
            editupdateFormButtons();
            editupdateSelectBoxes();

            $(document).on("click", ".editadd-more-btn", function() {
                editaddMoreFields();
            });

            $(document).on("change", ".ms-options > ul > li > label input[type='checkbox']", function() {
                updateSelectBoxes();
            });

            $(document).on("change", ".ms-options > ul > li > label input[type='checkbox']", function() {
                editupdateSelectBoxes();
            });

            $(document).on("change", ".editcountry_transport", function() {
                let selectedOption = $(this).find('option:selected');
                let countryId = selectedOption.val();
                let countryName = selectedOption.text();
                let $fieldset = $(this).closest("fieldset");

                $fieldset.find(".editcountry_transport_name").val(countryName).trigger('change');
                $fieldset.find(".editcountry_transport_id").val(countryId).trigger('change');
            });
        });

        function populateEditTransportFields(transportData) {
            // Reset counter
            nexId = 1;

            // Clear existing fields
            $('#edittransportFormContainer').empty();

            if (!transportData || transportData.length === 0) {
                // Add first blank field
                editaddMoreFields();

                // Wait for the field to be added to DOM, then populate the select box
                setTimeout(() => {
                    editupdateSelectBoxes();
                }, 100);

                return;
            }

            // Loop through transportData
            transportData.forEach((item, index) => {
                let id = nexId++;

               

                
                  const isFirst = id === 1;
                  // const transportCount = $('#edittransportFormContainer fieldset.editfieldset').length;
                // const isFirst = (transportCount === 0);
                // let id = nextTransportId++;


                    let fieldset = `
                        <fieldset class="editfieldset editfieldset_${id} transportui" id="editfieldset_${id}">
                            <legend class="legend">Transport Cost / Collection details for country ${id}</legend>
                            <div class="row">
                                <div class="form-group">
                                    <span class="info-container" style="width:99% !important; margin-bottom: 0px !important;">
                                        ${isFirst ? `
                                        <span class="info-icon-top" style="margin-left:-20px;" onclick="toggleInfoBox(this)"
                                            data-info="Country — Which country this transport option applies to. Depending on your country, you may need to find out local transport and delivery costs. You can offer to deliver yourself or for buyers to collect, but this may put some buyers off. Meeting buyers in person is great for building relationships for future dealings.">
                                            <i class='bi bi-info-circle-fill'></i>
                                        </span>` : ''}
                                        <select class="edit-in_txt-2 editcountry_transport" name="countries[${id}]" id="editcountry_${id}">
                                            <option value="" disabled selected>Select Country</option>
                                        </select>
                                    </span>
                                    <input type="hidden" name="country_transport_name[${id}]" class="editcountry_transport_name">
                                    <input type="hidden" name="transport_country_id[${id}]" class="editcountry_transport_id">
                                </div>
                                <div class="form-group">
                                    <span class="info-container" style="display:flex; margin-bottom: 0px !important;">
                                        <input type="text" name="transport_title[${id}]" id="edittitle_${id}" placeholder="Title">
                                        ${isFirst ? `
                                        <span class="info-icon-top" style="margin-right: -20px;" onclick="toggleInfoBox(this)"
                                            data-info="Type — Name of transport option. Examples: DHL Overnight, PostNet 3-Day National, Buyer collecting in Central London. Multiple types per country allowed.">
                                            <i class='bi bi-info-circle-fill'></i>
                                        </span>` : ''}
                                    </span>
                                </div>
                            </div>

                            <div class="row">
                                <div class="form-group">
                                    <span class="info-container">
                                        ${isFirst ? `
                                        <span class="info-icon-top" style="margin-left:-20px;" onclick="toggleInfoBox(this)"
                                            data-info="Description — Fuller explanation of transport option so buyers can choose. Example: DHL Overnight - delivered nationwide before 6 PM if collected previous day by 1 PM, includes insurance.">
                                            <i class='bi bi-info-circle-fill'></i>
                                        </span>` : ''}
                                        <textarea name="transport_description[${id}]" id="editdescription_${id}" placeholder="Description"></textarea>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <span class="info-container" style="display:flex;">
                                        <input class="edit-in_txt-2 cost-input" type="text" name="transport_cost[${id}]" id="editcost_${id}" placeholder="Cost">
                                        ${isFirst ? `
                                        <span class="info-icon-top" style="margin-right: -20px;" onclick="toggleInfoBox(this)"
                                            data-info="Cost — Cost of this transport option only. Check local transport and delivery costs for your country.">
                                            <i class='bi bi-info-circle-fill'></i>
                                        </span>` : ''}
                                    </span>
                                </div>
                            </div>
                            <div class="button-group">
                                <button type="button" class="editremove-btn" onclick="editremoveField(${id})">Remove</button>
                            </div>
                        </fieldset>`;

                $('#edittransportFormContainer').append(fieldset);
            });

            editupdateFormButtons();
            editupdateSelectBoxes();

            // Delay dropdown update to ensure checkboxes are rendered and selected
            setTimeout(() => {
                editupdateSelectBoxes();

                // Assign the selected countries after DOM is ready
                transportData.forEach((item, i) => {
                    let id = i + 1;
                    $(`#editcountry_${id}`).val(item.country_id).trigger('change');
                });
            }, 100); // Adjust delay if needed
        }
    </script>


    <!-- Add More Insurance fields Functionality -->
    <script>
        let insnextId = 2;

        function reindexInsFields() {
            $(".fieldset_ins").each(function(index) {
                let newId = index + 1;
                $(this).attr("id", "fieldset_ins_" + newId);
                $(this).attr("class", "fieldset_ins fieldset_ins_" + newId + " transportui");
                $(this).find(".legend").text("Insurance Cost details for country " + newId);

                $(this).find(".country_insurance").attr("name", "countries_ins[" + newId + "]").attr("id", "countries_ins_" + newId);
                $(this).find(".country_insurance_name").attr("name", "country_insurance_name[" + newId + "]");
                $(this).find(".insurance_country_id").attr("name", "insurance_country_id[" + newId + "]");

                $(this).find("input[name^='insurance_title']").attr("name", "insurance_title[" + newId + "]").attr("id", "insurance_title_" + newId);
                $(this).find("textarea[name^='insurance_description']").attr("name", "insurance_description[" + newId + "]").attr("id", "insurance_description_" + newId);
                $(this).find("input[name^='insurance_cost']").attr("name", "insurance_cost[" + newId + "]").attr("id", "insurance_cost_" + newId);

                $(this).find(".remove-btn").attr("onclick", "insuranceremoveField(" + newId + ")");
            });
        }


        function insupdateSelectBoxes() {
            let insselectedOptions = [];

            $(".ms-options > ul > li.selected > label input[type='checkbox']:checked").each(function() {
                let inscountryId = $(this).val();
                let inscountryName = $(this).closest("label").text().trim();

                insselectedOptions.push({
                    id: inscountryId,
                    name: inscountryName
                });
            });

            $(".country_insurance").each(function() {
                let $insselectBox = $(this);
                let currentSelected = $insselectBox.val();

                $insselectBox.empty();
                $insselectBox.append('<option value="" selected disabled>Select Country</option>');

                insselectedOptions.forEach(function(item) {
                    let isinsSelected = item.id === currentSelected ? 'selected' : '';
                    $insselectBox.append(`<option value="${item.id}" ${isinsSelected}>${item.name}</option>`);
                });

                if ($insselectBox.val()) {
                    $insselectBox.trigger("change");
                }
            });
        }

        function addMoreInsFields() {
            let id = insnextId++;

            let newInsFieldSet = `
    <fieldset class="fieldset_ins fieldset_ins_${id} transportui" id="fieldset_ins_${id}">
        <legend class="legend">Insurance Cost details for country ${id}</legend>
        <div class="row">
            <div class="form-group">
                <select class="edit-in_txt-2 country_insurance" name="countries_ins[${id}]" id="countries_ins_${id}" >
                    <option value="" disabled>Select Country</option>
                </select>
                <input type="hidden" name="country_insurance_name[${id}]" class="country_insurance_name">
                <input type="hidden" name="insurance_country_id[${id}]" class="insurance_country_id">
            </div>
            <div class="form-group cust_title_ins">
                <input type="text" name="insurance_title[${id}]" id="insurance_title_${id}" placeholder="Enter Title" >
            </div>
        </div>
        <div class="row">
            <div class="form-group">
                <textarea name="insurance_description[${id}]" id="insurance_description_${id}" placeholder="Enter Description" ></textarea>
            </div>
            <div class="form-group" class="cust_cost_ins">
                <input class="edit-in_txt-2 cost-input"  type="text" name="insurance_cost[${id}]" id="insurance_cost_${id}" placeholder="Enter Cost" >
            </div>
        </div>
        <div class="button-group">
            <button type="button" class="remove-btn" onclick="insuranceremoveField(${id})">Remove</button>
        </div>
    </fieldset>`;

            $('#insuranceFormContainer').append(newInsFieldSet);
            reindexInsFields();
            insupdateFormButtons();
            insupdateSelectBoxes();
        }

        function insuranceremoveField(id) {
            $(".fieldset_ins_" + id).remove();
            reindexInsFields();
            insupdateFormButtons();
            insupdateSelectBoxes();
        }

        function insupdateFormButtons() {
            $('.add-more-btn-i').remove();

            if ($('.fieldset_ins').length > 1) {
                $('.fieldset_ins:last .button-group').append(`<button type="button" class="add-more-btn-i">Add More</button>`);
            } else {
                $('.fieldset_ins .button-group').append(`<button type="button" class="add-more-btn-i">Add More</button>`);
            }

            $('.remove-btn-i').prop('disabled', $('.fieldset_ins').length === 1);
        }

        $(document).ready(function() {
            insupdateFormButtons();
            insupdateSelectBoxes();

            $(document).on("click", ".add-more-btn-i", function() {
                addMoreInsFields();
            });

            $(document).on("change", ".ms-options > ul > li > label input[type='checkbox']", function() {
                insupdateSelectBoxes();
            });

            $(document).on("change", ".country_insurance", function() {
                let selectedOption = $(this).find('option:selected');
                let inscountryId = selectedOption.val();
                let inscountryName = selectedOption.text();
                let $fieldset = $(this).closest(".fieldset_ins");
                $fieldset.find(".country_insurance_name").val(inscountryName).trigger('change');
                $fieldset.find(".insurance_country_id").val(inscountryId).trigger('change');
            });

        });
    </script>









    <script>
        let nextInsuranceId = 2;

        function editupdateInsuranceSelectBoxes() {
            let selectedInsuranceOptions = [];
            $(".ms-options > ul > li > label input[type='checkbox']:checked").each(function() {
                let countryId = $(this).val();
                let countryName = $(this).closest("label").text().trim();

                if (!selectedInsuranceOptions.some(option => option.id === countryId)) {
                    selectedInsuranceOptions.push({
                        id: countryId,
                        name: countryName
                    });
                }
            });

            $(".editcountry_insurance").each(function() {
                let $select = $(this);
                let currentSelected = $select.val();
                $select.empty();
                $select.append('<option value="" selected disabled>Select Country</option>');

                selectedInsuranceOptions.forEach(option => {
                    let isSelected = option.id === currentSelected ? 'selected' : '';
                    $select.append(`<option value="${option.id}" ${isSelected}>${option.name}</option>`);
                });
                if ($select.val()) {
                    $select.trigger("change");
                }
            });
        }

        function editaddMoreInsuranceFields() {
            let id = nextInsuranceId++;

            let fieldset = `
    <fieldset class="editfieldset_ins editfieldset_ins_${id} insuranceui" id="editfieldset_ins_${id}">
        <legend class="legend">Insurance for Country ${id}</legend>
        <div class="row">
            <div class="form-group">
                <select class="edit-in_txt-2 editcountry_insurance" name="insurance_countries[${id}]" id="editinsurance_country_${id}">
                    <option value="" disabled>Select Country</option>
                </select>
                <input type="hidden" name="insurance_country_name[${id}]" class="editcountry_insurance_name">
                <input type="hidden" name="insurance_country_id[${id}]" class="editcountry_insurance_id">
            </div>
            <div class="form-group">
                <input type="text" name="insurance_title[${id}]" id="editinsurance_title_${id}" placeholder="Enter Title">
            </div>
        </div>
        <div class="row">
            <div class="form-group">
                <textarea name="insurance_description[${id}]" id="editinsurance_description_${id}" placeholder="Enter Description"></textarea>
            </div>
            <div class="form-group"  class="cust_cost_ins">
                <input class="edit-in_txt-2 cost-input"  type="text" name="insurance_cost[${id}]" id="editinsurance_cost_${id}" placeholder="Enter Cost">
            </div>
        </div>
        <div class="button-group">
            <button type="button" class="editremove-btn" onclick="editremoveInsuranceField(${id})">Remove</button>
        </div>
    </fieldset>`;

            $('#editinsuranceFormContainer').append(fieldset);
            editupdateInsuranceButtons();
            editupdateInsuranceSelectBoxes();
        }

        function editremoveInsuranceField(id) {
            const $allFieldsets = $('.editfieldset_ins');

            if ($allFieldsets.length === 1) {
                const $fieldset = $(`.editfieldset_ins_${id}`);
                $fieldset.find('select').val('').trigger('change');
                $fieldset.find('input[type="text"], textarea').val('');
                $fieldset.find('.editcountry_insurance_name, .editcountry_insurance_id').val('');
            } else {
                $(`.editfieldset_ins_${id}`).remove();
            }
            editupdateInsuranceButtons();
            editupdateInsuranceSelectBoxes();
        }

        function editupdateInsuranceButtons() {
            $('.editadd-more-insurance-btn').remove();
            let $allFieldsets = $('.editfieldset_ins');
            let isMultiple = $allFieldsets.length > 1;

            $allFieldsets.find('.editremove-btn').prop('disabled', !isMultiple);

            $allFieldsets.last().find('.button-group').append(`<button type="button" class="editadd-more-insurance-btn">Add More</button>`);
        }

        $(document).ready(function() {
            editupdateInsuranceButtons();
            editupdateInsuranceSelectBoxes();

            $(document).on("click", ".editadd-more-insurance-btn", function() {
                editaddMoreInsuranceFields();
            });

            $(document).on("change", ".editcountry_insurance", function() {
                let $selected = $(this).find('option:selected');
                let countryId = $selected.val();
                let countryName = $selected.text();
                let $fieldset = $(this).closest("fieldset");

                $fieldset.find(".editcountry_insurance_name").val(countryName);
                $fieldset.find(".editcountry_insurance_id").val(countryId);
            });
        });

        function populateEditInsuranceFields(insuranceData) {
            nextInsuranceId = 1;
            $('#editinsuranceFormContainer').empty();

            if (!insuranceData || insuranceData.length === 0) {
                editaddMoreInsuranceFields();
                setTimeout(() => {
                    editupdateInsuranceSelectBoxes();
                }, 100);
                return;
            }

            insuranceData.forEach((item, index) => {
              let id = nextInsuranceId++;

                        let hasInfo = (id === 1);
                       // let insuranceCount = $('#editinsuranceFormContainer fieldset.editfieldset_ins').length;
                       // let hasInfo = (insuranceCount === 0);
                       //let id = nextInsuranceId++;




                        let fieldset = `
                        <fieldset class="editfieldset_ins editfieldset_ins_${id} insuranceui" id="editfieldset_ins_${id}">
                            <legend class="legend">Insurance for Country #${id}</legend>
                            <div class="row">
                                <div class="form-group">
                                    ${hasInfo ? `
                                    <span class="info-container" style="margin-bottom: 0px !important;">
                                        <span class="info-icon-top" style="margin-left:-20px;" onclick="toggleInfoBox(this)" data-info='CountryWhich country this insurance option applies to. Check local insurance costs - generally postal service or courier will have options.'> 
                                            <i class="bi bi-info-circle-fill"></i> 
                                        </span>
                                        <select class="edit-in_txt-2 editcountry_insurance" name="insurance_countries[${id}]" id="editinsurance_country_${id}">
                                            <option value="" disabled>Select Country</option>
                                        </select>
                                    </span>
                                    ` : `
                                    <select class="edit-in_txt-2 editcountry_insurance" name="insurance_countries[${id}]" id="editinsurance_country_${id}">
                                        <option value="" disabled>Select Country</option>
                                    </select>
                                    `}
                                    <input type="hidden" name="insurance_country_name[${id}]" class="editcountry_insurance_name" value="${item.country_name}">
                                    <input type="hidden" name="insurance_country_id[${id}]" class="editcountry_insurance_id" value="${item.country_id}">
                                </div>

                                <div class="form-group">
                                    ${hasInfo ? `
                                    <span class="info-container" style="display:flex;margin-bottom: 0px !important;">
                                        <input class="edit-in_txt-2" type="text" name="insurance_title[${id}]" id="editinsurance_title_${id}" placeholder="Title" value="${item.insurance_title}">
                                        <span class="info-icon-top" style="margin-right:-20px; display:flex" onclick="toggleInfoBox(this)" data-info='TypeName of insurance option. Example: Basic Insurance, Standard FedEx. Multiple types per country allowed - add more by pressing "Add More."'> 
                                            <i class="bi bi-info-circle-fill"></i> 
                                        </span>
                                    </span>
                                    ` : `
                                    <input class="edit-in_txt-2" type="text" name="insurance_title[${id}]" id="editinsurance_title_${id}" placeholder="Title" value="${item.insurance_title}">
                                    `}
                                </div>
                            </div>

                            <div class="row">
                                <div class="form-group">
                                    ${hasInfo ? `
                                    <span class="info-container">
                                        <span class="info-icon-top" style="margin-left:-20px;" onclick="toggleInfoBox(this)" data-info='DescriptionDetails about insurance coverage. Examples: "Basic Insurance" - covers up to $1,000 for losses. "Standard FedEx" - covers up to $1,000 for damages and losses in transit if items in original packaging.'> 
                                            <i class="bi bi-info-circle-fill"></i> 
                                        </span>
                                        <textarea name="insurance_description[${id}]" id="editinsurance_description_${id}" placeholder="Description">${item.insurance_description}</textarea>
                                    </span>
                                    ` : `
                                    <textarea name="insurance_description[${id}]" id="editinsurance_description_${id}" placeholder="Description">${item.insurance_description}</textarea>
                                    `}
                                </div>

                                <div class="form-group" class="cust_cost_ins">
                                    ${hasInfo ? `
                                    <span class="info-container" style="display:flex;">
                                        <input class="edit-in_txt-2 cost-input" type="text" name="insurance_cost[${id}]" id="editinsurance_cost_${id}" placeholder="Cost" value="${item.insurance_cost}">
                                        <span class="info-icon-top" style="margin-right:-20px; display:flex" onclick="toggleInfoBox(this)" data-info='CostCost of this insurance option only.'> 
                                            <i class="bi bi-info-circle-fill"></i> 
                                        </span>
                                    </span>
                                    ` : `
                                    <input class="edit-in_txt-2 cost-input" type="text" name="insurance_cost[${id}]" id="editinsurance_cost_${id}" placeholder="Cost" value="${item.insurance_cost}">
                                    `}
                                </div>
                            </div>

                            <div class="button-group">
                                <button type="button" class="editremove-btn" onclick="editremoveInsuranceField(${id})" id="editremoveInsuranceBtn_${id}">Remove</button>
                            </div>
                        </fieldset>`;

                $('#editinsuranceFormContainer').append(fieldset);
            });

            editupdateInsuranceButtons();
            editupdateInsuranceSelectBoxes();

            setTimeout(() => {
                editupdateInsuranceSelectBoxes();
                insuranceData.forEach((item, i) => {
                    let id = i + 1;
                    $(`#editinsurance_country_${id}`).val(item.country_id).trigger('change');
                });
            }, 100);
        }
    </script>





    <script>
        $(document).ready(function () {
   
    $('.loading').removeAttr("style").show();
   
    $(window).on('load', function () {
        $('.loading').fadeOut("slow");
    });
    setTimeout(function () {
        if ($('.loading').is(':visible')) {
            $('.loading').fadeOut("slow");
        }
    }, 5000);
    
    $(document).on('click', '#sidebar a[href]', function (e) {
        if (!$(this).attr("target")) { // ignore links with target="_blank"
            if (!$(this).is('[data-target="#logout"]') && !$(this).attr("target")) {
                $('.loading').removeAttr("style").show();
            }
        }
    });
});

        jQuery('.countrySelect').multiselect({
            columns: 1,
            placeholder: 'Shipping Area',
            search: true
        });
    </script>

    <script>
        function addMore() {
            let inputs = $('.product_detail').length; // Count existing inputs
            let maxInputs = 9;

            if (inputs < maxInputs) { // Allow adding only if limit is not reached
                let newInput = `<input class="edit-in_txt-2 w-49 mb-0 product_detail"
                                    type="text"
                                    id="product_detail_${inputs + 1}"
                                    name="product_detail[]"
                                    placeholder="Detail-${inputs + 1}">`;

                $('#filed_area').append(newInput);
            } else {
                toastr.error('Maximum limit reached'); // Show error when max limit is reached
            }
        }

        function addMoreAdd() {
            let inputs = $('.product_detail_add').length; // Count existing inputs
            let maxInputs = 9;

             let conditionalStyle = '';
        if (inputs + 1 >= 5 && inputs + 1 <= 9) {
            conditionalStyle = 'margin-top: 10px;';
        }

            if (inputs < maxInputs) { // Allow adding only if limit is not reached
                let newInput = `<input class="edit-in_txt-2 w-49 mb-0 product_detail_add"
                                    type="text"
                                    id="product_detail_${inputs + 1}"
                                    name="product_detail[]"
                                    style="${conditionalStyle}"
                                    placeholder="Detail-${inputs + 1}">`;

                $('#filed_area_add').append(newInput);
            } else {
                toastr.error('Maximum limit reached'); // Show error when max limit is reached
            }
        }


        function addMoreCountryOffered() {
            let inputs = $('.CountryOffered').length;
            console.log(inputs);
            if (inputs <= 9) {
                $('.filed_html').append('<input class="edit-in_txt-2 w-49 CountryOffered" type="text" id="country_Offered123" name="country_Offered[]" placeholder="Country-' + (inputs + 1) + '">');
            } else {
                alert('max your limit')
                toastr.error('max your limit');

            }
        }
    </script>




    <script>
        function CheckValidationForQuery() {
            // debugger;
            var msg = "";
            msg += CheckQueryProductName();
            msg += CheckQueryProductDescription();
            msg += CheckQueryTypcalPrice();
            msg += CheckQuerySellingPrice();
            msg += CheckQueryUnit();
            msg += CheckQueryExpiryDate();
            msg += CheckQueryCategory();
            msg += CheckQuerycountry();
            msg += CheckQueryOffered();
            // msg += CheckQueryShippingAddress();
            // msg += CheckQueryPaymentTerms();
            msg += CheckQueryDescription();
            //msg += CheckQueryAdditionalInfo();

            if (msg != "") {
                toastr.error(msg);
                return false;
            } else {
                return true;
            }
        };

        function validatePriceInput(input) {
            input.value = input.value.replace(/[^0-9.]/g, ''); // Allow only numbers and dot
            if ((input.value.match(/\./g) || []).length > 1) { // Prevent multiple dots
                input.value = input.value.substring(0, input.value.lastIndexOf('.'));
            }
        }

        function CheckQueryProductName() {
            let name = document.getElementById('product_name').value;

            // var reg = /^[A-z ]+$/
            if (name == "") {
                return "Enter Product Name! <br/>";
            } else {
                return "";
            }

        }

        function CheckQueryProductDescription() {
            let name = document.getElementById('product_description').text;
            console.log('product_description', name);
            if (name == "") {
                return "Enter Description!<br/>";
            } else {
                return "";
            }
        }

        function CheckQueryTypcalPrice() {
            let name = document.getElementById('typcal_price').value;
            console.log('typcal_price', name);
            if (name == "") {
                return "Enter Typcal Price!<br/>";
            } else {
                return "";
            }
        }

        function CheckQuerySellingPrice() {
            let name = document.getElementById('selling_price').value;
            console.log('selling_price', name);
            if (name === "") {
                return "Enter Selling Price!<br/>";
            } else if (!/^\d+(\.\d{1,2})?$/.test(name)) {
                return "Enter a valid price!";
            } else {
                return "";
            }
        }

        function CheckQueryUnit() {
            let name = document.getElementById('unit').value;
            console.log('unit', name);
            if (name == "") {
                return "Enter Product Unit !<br/>";
            } else {
                return "";
            }
        }

        function CheckQueryExpiryDate() {
            let name = document.getElementById('expiry_date').value;
            console.log('expiry_date', name);
            if (name == "") {
                return "Select Expiry Date!<br/>";
            } else {
                return "";
            }
        }

        function CheckQueryCategory() {
            let name = document.getElementById('category').value;
            console.log('category', name);
            if (name == "") {
                return "Select Category!<br/>";
            } else {
                return "";
            }
        }

        function CheckQueryCategory() {
            let name = document.getElementById('categoryy').value;
            console.log('category', name);
            if (name == "") {
                return "Select Category!<br/>";
            } else {
                return "";
            }
        }

        function CheckQuerycountry() {
            let name = document.getElementById('country').value;
            console.log('category', name);
            if (name == "") {
                return "Select Country!<br/>";
            } else {
                return "";
            }
        }

        function country_Offered() {
            let name = document.getElementById('country_Offered').value;
            console.log('category', name);
            if (name == "") {
                return "Select Country Offered<br/>";
            } else {
                return "";
            }
        }


        function CheckQueryDescription() {
            let cb = document.getElementById('yyes');
            if (cb.checked) {
                let name = document.getElementById('description').value;
                console.log('description', name);
                if (name == "") {
                    return "Enter Description inside Return & Refund !<br/>";
                } else {
                    return "";
                }
            } else {
                return "";
            }
        }

        /*function CheckQueryAdditionalInfo() {
            let name = document.getElementById('additional_info').value;
            console.log('additional_info', name);
            if (name == "") {
                return "Enter Additional Information!<br/>";
            } else {
                return "";
            }
        }*/

        function CheckQueryWarrantyTerms() {
            let name = document.getElementById('warranty_terms').value;
            console.log('warranty_terms', name);
            if (name == "") {
                return "Enter WarrantyTerms!<br/>";
            } else {
                return "";
            }
        }


        function CheckValidationupdateForQuery() {
            // alert('in');
            // debugger;
            var msg = "";
            msg += QueryProductName();
            msg += QueryProductDescription();
            msg += QueryTypcalPrice();
            msg += QuerySellingPrice();
            msg += QueryUnit();
            msg += QueryExpiryDate();
            msg += QueryCategory();
            msg += Querycountry();
            msg += QueryOffered();
            // msg += CheckQueryShippingAddress();
            // msg += CheckQueryPaymentTerms();
            msg += QueryDescription();
            //msg += QueryAdditionalInfo();

            if (msg != "") {
                toastr.error(msg);
                return false;
            } else {
                return true;
            }
        };

        function QueryProductName() {
            let name = document.getElementById('product_namee').value;

            // var reg = /^[A-z ]+$/
            if (name == "") {
                return "Enter Product Name! <br/>";
            } else {
                return "";
            }

        }

        function QueryProductDescription() {
            let name = document.getElementById('product_descriptionn').text;
            console.log('product_descriptionn', name);
            if (name == "") {
                return "Enter Description!<br/>";
            } else {
                return "";
            }
        }

        function QueryTypcalPrice() {
            let name = document.getElementById('typcal_pricee').value;
            console.log('typcal_pricee', name);
            if (name == "") {
                return "Enter Typcal Price!<br/>";
            } else {
                return "";
            }
        }

        function QuerySellingPrice() {
            let name = document.getElementById('selling_pricee').value;
            console.log('selling_pricee', name);

            if (name === "") {
                return "Enter Selling Price!<br/>";
            } else if (!/^\d+(\.\d{1,2})?$/.test(name)) { // Ensures a valid number format
                return "Enter a valid price!";
            } else {
                return "";
            }
        }

        function QueryUnit() {
            let name = document.getElementById('unitt').value;
            console.log('unitt', name);
            if (name == "") {
                return "Enter Product Unit !<br/>";
            } else {
                return "";
            }
        }

        function QueryExpiryDate() {
            let name = document.getElementById('expiry_datee').value;
            console.log('expiry_datee', name);
            if (name == "") {
                return "Select Expiry Date!<br/>";
            } else {
                return "";
            }
        }



        function QueryCategory() {
            let name = document.getElementById('categoryy').value;
            console.log('category', name);
            if (name == "") {
                return "Select Category!<br/>";
            } else {
                return "";
            }
        }

        function Querycountry() {
            let name = document.getElementById('countryy').value;
            console.log('categoryy', name);
            if (name == "") {
                return "Select Country!<br/>";
            } else {
                return "";
            }
        }

        function country_Offered() {
            let name = document.getElementById('country_Offered').value;
            console.log('category', name);
            if (name == "") {
                return "Select Country Offered<br/>";
            } else {
                return "";
            }
        }


        function QueryDescription() {
            let cb = document.getElementById('yes');
            if (cb.checked) {
                let name = document.getElementById('descriptionn').value;
                console.log('descriptionn', name);
                if (name == "") {
                    return "Enter Description inside Return & Refund !<br/>";
                } else {
                    return "";
                }
            } else {
                return "";
            }
        }

        /*function CheckQueryAdditionalInfo() {
            let name = document.getElementById('additional_infoo').value;
            console.log('additional_info', name);
            if (name == "") {
                return "Enter Additional Information!<br/>";
            } else {
                return "";
            }
        }*/

        function CheckQueryWarrantyTerms() {
            let name = document.getElementById('warranty_termss').value;
            console.log('warranty_terms', name);
            if (name == "") {
                return "Enter WarrantyTerms!<br/>";
            } else {
                return "";
            }
        }
    </script>
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $('#dealForm').submit(function(e) {
            e.preventDefault();
            var form = $("#dealForm");
            var fd = new FormData(this);

            $('.loading').show();

            // Append all uploadedFiles (newly selected files)
            uploadedFiles.forEach(file => {
                fd.append('product_image[]', file);
            });

            // Add deleted images
            if (deletedFiles.length > 0) {
                fd.append('deleted_images', deletedFiles.join(','));
            }
            $.ajax({
                // cache: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: base_url + `brokers/deals-create`,
                type: 'post',
                // contentType: 'application/json;charset=utf=8',
                dataType: 'json',
                data: fd, //form.serialize()
                processData: false,
                contentType: false,
                success: function(res) {
                    $('.loading').show();
                    // console.log('responce',res);
                    if (res.status == 200) {
                        //  $('.loading').show();
                        toastr.success('success');
                        setTimeout(location.reload(), 3000);
                    } else {
                        $.each(res.errors, function(field_name, error) {
                            toastr.error(error);
                            $('.loading').hide();
                        });
                    }
                },
                error: function(result) {
                    // alert(result);
                    toastr.error(result);
                    $('.loading').hide();

                }
            });
        })
    </script>


    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const dealItems = document.querySelectorAll(".deal-item");

            dealItems.forEach((dealItem) => {

                const meterElement = dealItem.querySelector(".disk_d");
                const editLink = dealItem.querySelector(".edit-deal-link");
                const deleteLink = dealItem.querySelector(".delete-deal-link");

                if (parseFloat(meterElement.value) > 0) {

                    editLink.style.display = "none";
                    deleteLink.style.display = "none";
                }
            });
        });
    </script>


    <script>
        // onload fetch products==============
        function date_formate(date) {
            var today = new Date(date);
            var month = today.toLocaleString('default', {
                month: 'short'
            });
            var date = today.getDate()
            return month + ' ' + date;
        };
        $(document).ready(function() {
            let user_id = "{{ $broker_id }}";
            $('#skeleton_html').show();
            $('#skeleton_html_1').show();
            $('#on_going_deals').empty();
            $('#completed_deals').empty();
            // localStorage.removeItem("dataList");
            $.ajax({
                // cache: false,
                url: base_url + `brokers/getDeals/${btoa(user_id)}`,
                type: 'get',
                dataType: 'json',
                // data: fd,//form.serialize()
                processData: false,
                contentType: false,
                success: function(res) {
                    console.log('res', res);
                    console.log('deal', res.data);
                    if (res.status == 200) {
                        $('#skeleton_html').hide();
                        $('#skeleton_html_1').hide();
                        console.log('resp', res)
                        // localStorage.setItem('dataList', JSON.stringify(res.data));
                        let ongoing_list = '';
                        let compleated_list = '';



                        // JSON.parse(localStorage.getItem('dataList')) ? JSON.parse(localStorage.getItem('dataList'))
                        res.data['deals_ongoing'] ? res.data['deals_ongoing'].map((item, index) => {
                                const file = item.product_image;
                                const fileExtension = file && typeof file === 'string' ? file.split('.').pop().toLowerCase() : null;
                                const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
                                const videoExtensions = ['mp4', 'webm', 'mov', 'avi', 'mkv'];
                                console.log('ee', item);
                                var pname = item.product_name;

                                var res = pname.replace(/[ ]+/g, "-");
                                var convertid = btoa(item.id);

                                var percent = Math.round((item.product_deals_count / item.unit) * 100);
                                if (percent < 100) {
                                    var deals_ratio = item.product_deals_count / item.unit;
                                    ongoing_list += `
                            <tr  class="deal-data-value">
                                <td>
                                    <div class="deals-inner-product">
                                        <div class="deals-inner-product-img">`;

                                    if (imageExtensions.includes(fileExtension)) {
                                        ongoing_list += `<img src="${base_url}broker/upload/images/${file}" alt="" style="max-width: 100%;">`;
                                    } else if (videoExtensions.includes(fileExtension)) {
                                        ongoing_list += `
                                                    <!-- <img src="${base_url}broker/upload/video_thumbnails/${item.thumbnail}" alt="" style="max-width: 100%;">-->
                                                    <video controls /*poster="${base_url}broker/upload/video_thumbnails/${item.thumbnail}"*/ style="max-width: 100%;height: 100%;">
                                                        <source src="${base_url}broker/upload/videos/${file}" type="video/${fileExtension}">
                                                        Your browser does not support the video tag.
                                                    </video>
                                                `;
                                    } else {
                                        ongoing_list += `<p>Unsupported file type.</p>`;
                                    }

                                    // <img src="${base_url}broker/upload/images/${item.product_image}" alt="">
                                    ongoing_list += `</div>
                                        <div class="deals-inner-product-txt">
                                            <a href="/deal-detail/${res}/${convertid}">
                                                <h2>${item.product_name}</h2>
                                                <p>expires on ${date_formate(item.expiry_date)}</p>
                                                <div class="deal-range-wrap">
                                                    <meter id="disk_d" value="${item.product_deals_count / item.unit}">${item.product_deals_count / item.unit}">${(item.product_deals_count / item.unit)*100}%</meter>
                                                    <span>${Math.round((item.product_deals_count / item.unit)*100)}%</span>
                                                </div>
                                            </a>

                                            ${deals_ratio > 0
                                            ? `<p>You can't edit/delete Deal now as user is registerd to deal.</p>` // Display message when deals_ratio > 0
                                            : `<a href="#" class="edit-deal-link" onclick="editDeal(${item.id})" style="color: blue; text-decoration: none; display:inline;" data-toggle="modal" data-target="#edit-deal-popup">Edit Deal</a>
                                            <a href="#" class="delete-deal-link" onclick="deleteDeal(${item.id})" style="color: red; text-decoration: none;display:inline;">Delete Deal</a>`}
                                        </div>
                                    </div>
                                </td>
                                <td><h3>${item.unit} Item</h3>
                                <h3>${!item.currency||item.currency=='USD'?'$':item.currency} ${item.selling_price}/unit</h3>
                                </td>
                                <td><h4>Payment Type : ${item.payment_type==0?'Triggered ':'Triggered '}</h4> <h4>Card Ending : ${item.card_last4??''}</h4></td>`;
                                    console.log('itm22', item);
                                    item.product_deals ? item.product_deals_with_user?.map((itm, indx) => { //iske loop ki data inster kkaro
                                        const file = item.product_image;
                                        const fileExtension = file && typeof file === 'string' ? file.split('.').pop().toLowerCase() : null;
                                        const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
                                        const videoExtensions = ['mp4', 'webm', 'mov', 'avi', 'mkv'];
                                        //=====================child list start======================================
                                        ongoing_list += `<tr class="deal-data-value" style="background-color: #f2f2f2; margin-left: auto; width: 98%;">
                                                <td>
                                                    <div class="deals-inner-product">
                                                        <div class="deals-inner-product-img">`;

                                        if (imageExtensions.includes(fileExtension)) {
                                            ongoing_list += `<img src="${base_url}broker/upload/images/${file}" alt="" style="max-width: 100%;">`;
                                        } else if (videoExtensions.includes(fileExtension)) {
                                            ongoing_list += `
                                                            <!-- <img src="${base_url}broker/upload/video_thumbnails/${item.thumbnail}" alt="" style="max-width: 100%;">-->
                                                            <video controls /*poster="${base_url}broker/upload/video_thumbnails/${item.thumbnail}"*/ style="max-width: 100%;height: 100%;">
                                                                <source src="${base_url}broker/upload/videos/${file}" type="video/${fileExtension}">
                                                                Your browser does not support the video tag.
                                                            </video>
                                                        `;
                                        } else {
                                            ongoing_list += `<p>Unsupported file type.</p>`;
                                        }

                                        // <img src="${base_url}broker/upload/images/${item.product_image}" alt="">
                                        ongoing_list += `</div>
                                                        <div class="deals-inner-product-txt">
                                                            <a href="/deal-detail/${res}/${convertid}">
                                                            <h2>${item.product_name}</h2>
                                                            <p><b>Buyer:</b> ${itm?.user?.first_name+" "+itm?.user?.last_name}<p> <!--<p>Email:${itm?.user?.email}</p>-->
                                                            <p><b>Order No.:</b> ${itm?.id}</p>
                                                            <!--<p> ${Math.round((item.product_deals_count / item.unit)*100)==100 ?'Triggered':'delivered on'+date_formate(item.created_at)}</p>
                                                            <div class="deal-range-wrap">
                                                                <meter id="disk_d" value="${item.product_deals_count / item.unit}">${(item.product_deals_count / item.unit)*100}%</meter>
                                                                <span>${Math.round((item.product_deals_count / item.unit)*100)}%</span>
                                                            </div>-->
                                                            </a>
                                                        </div>
                                                    </div>
                                                    `
                                        if (itm.billed_now_price > 0) {

                                            ongoing_list += `<p><b>Broker Paid when Triggered</b>:${!itm.currency_symbol||itm.currency_symbol=='USD'?'$':itm.currency_symbol}${(itm.billed_now_price*itm.qty).toFixed(2)} </p>`; //${itm.is_paid_bill_now==1?'<span class="text-success">Paid</span>':'<span class="text-danger">pending</span>'}
                                        }
                                        if (itm.billed_later_price > 0) {
                                            ongoing_list += `<p><b>Broker Paid on Fulfilment</b>:${!itm.currency_symbol||itm.currency_symbol=='USD'?'$':itm.currency_symbol}${(itm.billed_later_price*itm.qty).toFixed(2)} </p>`; //${itm.is_paid==1?'<span class="text-success">Paid<span>':'<span class="text-danger">pending</span>'}
                                        }

                                        ongoing_list += `</td>
                                                <td>
                                                <form id="parcel_status_change_${itm.id}">
                                                <select name="parcel_status" id="parcel_status_${itm.id}" onchange="parcels_status('${itm.id}')">
                                                        <option value='' ${itm.parcel_status=='pending'?'selected':''}>Pending</option>
                                                         <option value='cancel' ${itm.parcel_status=='cancel'?'selected':''}>Cancel</option>
                                                        <!--<option value='dispatch' ${itm.parcel_status=='dispatch'?'selected':''}>Ready</option>
                                                        <option value='delivered' ${itm.parcel_status=='delivered'?'selected':''}>Delivered</option>-->
                                                    </select>
                                                    <div id="button_div_${itm.id}" class="hiide">
                                                        <input type="text" name="tracking_no" id="tracking_no_${itm.id}" placeholder="Tracking Number">
                                                        <button type="button" onclick="dispatch_order('${itm.id}', '${item.id}')">Submit</button>
                                                    </div>
                                                    <div id="button_div_delivered_${itm.id}" class="hiide">
                                                        <input type="file" name="delived_invoice" id="delived_invoice_${itm.id}">
                                                        <button type="button" onclick="delivered_order('${itm.id}')">Submit</button>
                                                    </div>
                                                    <div id="button_div_delivered_${itm.id}" class="hiide">
                                                        <input type="file" name="delivered_invoice" id="delivered_invoice_${itm.id}">
                                                        <button type="button" onclick="delivered_order('${itm.id}')">Submit</button>
                                                    </div>
                                                </form>
                                                <p>${itm.qty} Qty</p><p>Product Price/unit: ${!itm.currency_symbol||itm.currency_symbol=='USD'?'$':itm.currency_symbol}${itm.selling_price}</p>
                                                <p>Transport Cost/unit: ${itm.transport_cost ? `${!itm.currency_symbol || itm.currency_symbol == 'USD' ? '$' : itm.currency_symbol}${itm.transport_cost}` : 'No Transport selected'}</p>
                                                <p>Insurance Cost/unit: ${itm.insurance_cost ? `${!itm.currency_symbol || itm.currency_symbol == 'USD' ? '$' : itm.currency_symbol}${itm.insurance_cost}` : 'No Insurance selected'}</p>


                                                </td>
                                                <td></td>
                                            </tr>`;
                                        //=====================child list end===========================================
                                    }) : "";
                                    ongoing_list += `</tr>`;
                                }
                            }) :

                            ongoing_list += `
                            <tr>
                                <td>
                                    <p>data not found...!</p>
                                </td>
                            </tr>`;
                        // JSON.parse(localStorage.getItem('dataList')) ? JSON.parse(localStorage.getItem('dataList'))
                        res.data['deals_compleated'] ? res.data['deals_compleated'].map((item, index1) => {
                                const file = item.product_image;
                                const fileExtension = file && typeof file === 'string' ? file.split('.').pop().toLowerCase() : null;
                                const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
                                const videoExtensions = ['mp4', 'webm', 'mov', 'avi', 'mkv'];
                                // item1.product_deals ? item.product_deals.map((item, index) => {
                                console.log('item', item);
                                var pname = item.product_name;

                                var res = pname.replace(/[ ]+/g, "-");
                                var convertid = btoa(item.id);
                                // console.log('ee',item);
                                compleated_list += `
                            <tr class="deal-data-value">
                                <td>
                                    <div class="deals-inner-product">
                                        <div class="deals-inner-product-img">`;

                                if (imageExtensions.includes(fileExtension)) {
                                    compleated_list += `<img src="${base_url}broker/upload/images/${file}" alt="" style="max-width: 100%;">`;
                                } else if (videoExtensions.includes(fileExtension)) {
                                    compleated_list += `
                                                    <!-- <img src="${base_url}broker/upload/video_thumbnails/${item.thumbnail}" alt="" style="max-width: 100%;"> -->
                                                    <video controls style="max-width: 100%;height: 100%;">
                                                        <source src="${base_url}broker/upload/videos/${file}" type="video/${fileExtension}">
                                                        Your browser does not support the video tag.
                                                    </video>
                                                `;
                                } else {
                                    compleated_list += `<p>Unsupported file type.</p>`;
                                }

                                // <img src="${base_url}broker/upload/images/${item.product_image}" alt="">
                                compleated_list += `</div>
                                        <div class="deals-inner-product-txt">
                                            <a href="/deal-detail/${res}/${convertid}">
                                                <h2>${item.product_name}</h2>
                                                <p> ${Math.round((item.product_deals_count / item.unit)*100)==100 ?'Triggered':'delivered on'+date_formate(item.created_at)}</p>
                                                <div class="deal-range-wrap">
                                                    <meter id="disk_d" value="${item.product_deals_count / item.unit}">${(item.product_deals_count / item.unit)*100}%</meter>
                                                    <span>${Math.round((item.product_deals_count / item.unit)*100)}%</span>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                <p>${item.unit} Item</p><p>${!item.currency||item.currency=='USD'?'$':item.currency}${item.selling_price}/unit</p>

                                </td>
                                <td><h4><a href="/brokers/user_rating/${item.id}">Rate Buyers</a></h4></td>`;




                                item.product_deals ? item.product_deals_with_user.map((itm, indx) => { //iske loop ki data inster kkaro
                                    console.log('itm', itm);
                                    const file = item.product_image;
                                    const fileExtension = file && typeof file === 'string' ? file.split('.').pop().toLowerCase() : null;
                                    const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
                                    const videoExtensions = ['mp4', 'webm', 'mov', 'avi', 'mkv'];
                                    //=====================child list start======================================
                                    compleated_list += `<tr class="deal-data-value" style="background-color: #f2f2f2; margin-left: auto; width: 98%;">
                                                <td>
                                                    <div class="deals-inner-product">
                                                        <div class="deals-inner-product-img">`;

                                    if (imageExtensions.includes(fileExtension)) {
                                        compleated_list += `<img src="${base_url}broker/upload/images/${file}" alt="" style="max-width: 100%;">`;
                                    } else if (videoExtensions.includes(fileExtension)) {
                                        compleated_list += `
                                                            <!-- <img src="${base_url}broker/upload/video_thumbnails/${item.thumbnail}" alt="" style="max-width: 100%;"> -->
                                                            <video controls style="max-width: 100%;height: 100%;">
                                                                <source src="${base_url}broker/upload/videos/${file}" type="video/${fileExtension}">
                                                                Your browser does not support the video tag.
                                                            </video>
                                                        `;
                                    } else {
                                        compleated_list += `<p>Unsupported file type.</p>`;
                                    }

                                    // <img src="${base_url}broker/upload/images/${item.product_image}" alt="">
                                    compleated_list += `</div>
                                                        <div class="deals-inner-product-txt">
                                                            <a href="/deal-detail/${res}/${convertid}">
                                                            <h2>${item.product_name}</h2>
                                                            <p><b>Buyer:</b> ${(itm?.user?.first_name ? itm.user.first_name : '') + (itm?.user?.last_name ? ' ' + itm.user.last_name : '')}</p>
                                                             <!--<p>Email:${itm?.user?.email}</p>-->
                                                            <p><b>Order No.:</b> ${itm?.id}</p>
                                                            <!--<p> ${Math.round((item.product_deals_count / item.unit)*100)==100 ?'Triggered':'delivered on'+date_formate(item.created_at)}</p>
                                                            <div class="deal-range-wrap">
                                                                <meter id="disk_d" value="${item.product_deals_count / item.unit}">${(item.product_deals_count / item.unit)*100}%</meter>
                                                                <span>${Math.round((item.product_deals_count / item.unit)*100)}%</span>
                                                            </div>-->
                                                            </a>

                                                        </div>
                                                    </div>
                                                    `
                                    if (itm.billed_now_price > 0) {
                                        compleated_list += `<p><b>Broker Paid when Triggered</b>:${!itm.currency_symbol||itm.currency_symbol=='USD'?'$':itm.currency_symbol}${(itm.billed_now_price*itm.qty).toFixed(2)} </p>`; //${itm.is_paid_bill_now==1?'<span class="text-success">Paid</span>':'<span class="text-danger">pending</span>'}
                                    }
                                    if (itm.billed_later_price > 0) {
                                        compleated_list += `<p><b>Broker Paid on Fulfilment</b>:${!itm.currency_symbol||itm.currency_symbol=='USD'?'$':itm.currency_symbol}${(itm.billed_later_price*itm.qty).toFixed(2)} </p>`; // ${itm.is_paid==1?'<span class="text-success">Paid<span>':'<span class="text-danger">pending</span>'}
                                    }

                                    compleated_list += `</td>
                                                <td>
                                                <form id="parcel_status_change_${itm.id}">`;
                                    if (itm.parcel_status == 'delivered') {
                                        compleated_list += `Delivered`;
                                    } else {
                                        compleated_list += `
                                                        <select name="parcel_status" id="parcel_status_${itm.id}" onchange="parcels_status('${itm.id}')">
                                                            <option value='pending' ${itm.parcel_status=='pending'?'selected':''} ${itm.parcel_status == 'delivered' || itm.parcel_status == 'dispatch' ? 'hidden' : ''}>Pending</option>
                                                            <!--<option value='cancel' ${itm.parcel_status=='cancel'?'selected':''}>Cancel</option>-->
                                                            <option value='dispatch' ${itm.parcel_status=='dispatch'?'selected':''} ${itm.parcel_status == 'delivered' || itm.parcel_status == 'dispatch' ? 'hidden' : ''}>${itm.parcel_status == 'dispatch' ? 'Ready for delivery' : 'Ready' }</option>
                                                            <option value='delivered' ${itm.parcel_status=='delivered'?'selected':''}>Deliver</option>
                                                        </select>`;
                                    }
                                    compleated_list += `
                                                    <div id="button_div_${itm.id}" class="hiide">
                                                        <label>
                                                            <input type="radio" name="dispatch_type_${itm.id}" value="collected" onchange="toggleTracking('${itm.id}')" ${itm.transport_cost === 0 ? 'checked' : ''}>
                                                            Ready For collection
                                                        </label><br>
                                                        <label>
                                                            <input type="radio" name="dispatch_type_${itm.id}" value="delivered" onchange="toggleTracking('${itm.id}')" ${itm.transport_cost > 0 ? 'checked' : ''}>
                                                            Ready for dispatch
                                                        </label><br>

                                                        <!-- Collection Address (visible only when collected is selected) -->
                                                        <div id="collection_address_${itm.id}" class="${itm.transport_cost === 0 ? '' : 'hiide'} mb-10">
                                                            <label for="collection_address_input_${itm.id}">Collection Address:-</label><br>
                                                            <textarea name="collection_address" id="collection_address_input_${itm.id}" placeholder="Collection Address" rows="3" cols="40" class="mb-10" style="height: auto; padding: 5px; border: 1px solid #ddd; border-radius: 5px; margin-bottom: 5px;">${itm.collection_address ? itm.collection_address : item.broker.company_address}</textarea><br>
                                                        </div>


                                                        <!-- Tracking + File Upload (visible only when delivered is selected) -->
                                                        <div id="tracking_section_${itm.id}" class="${itm.transport_cost > 0 ? '' : 'hiide'}">
                                                            <input type="text" name="tracking_no" id="tracking_no_${itm.id}" placeholder="Tracking Number"><br>
                                                            <input type="file" name="delived_invoice" id="delived_invoice_${itm.id}"><br>
                                                        </div>

                                                        <div id="tracking_section_${itm.id}" class="${itm.transport_cost > 0 ? '' : 'hiide'}">
                                                            <input type="text" name="tracking_no" id="tracking_no_${itm.id}" placeholder="Tracking Number"><br>
                                                            <input type="file" name="delived_invoice" id="delived_invoice_${itm.id}"><br>
                                                        </div>

                                                        <!-- Submit Button (visible for both cases) -->
                                                        <div id="submit_button_${itm.id}" class="${itm.transport_cost > 0 ||  itm.transport_cost === 0 ? '' : 'hiide'}">
                                                            <button type="button" onclick="dispatch_order('${itm.id}', '${item.id}')">Submit</button>
                                                        </div>
                                                    </div>


                                                    <div id="button_div_delivered_${itm.id}" class="hiide">
                                                        <div style="display: flex; align-items: center; gap: 8px;">
                                                            <input type="file" name="delivered_invoice" id="delivered_invoice_${itm.id}">

                                                            <div class="info-container">
                                                            <i class="fas fa-info-circle info-icon" style="margin-bottom: 12px"></i>
                                                                <div class="tooltip">
                                                                    <strong>Note:</strong> The broker must provide proof of delivery,<br> For Example:-<br>
                                                                    <ul style="margin: 5px 0 0 18px; padding-left: 0;">
                                                                        <li>A screenprint of the waybill</li>
                                                                        <li>A screenshot of user acceptance</li>
                                                                        <li>A picture of the item at the buyer’s house</li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <button type="button" onclick="delivered_order('${itm.id}')">Submit</button>
                                                    </div>
                                                </form>

                                                <p>${itm.qty} Qty</p><p>Product Price/unit: ${!itm.currency_symbol||itm.currency_symbol=='USD'?'$':itm.currency_symbol}${itm.selling_price}</p>
                                                ${
                                                    itm.transport_cost === 0 && itm.transport_id !== null && itm.transport_id !== ''
                                                        ? '<b>Collected from buyer</b>'
                                                        : (itm.transport_cost !== null &&
                                                        itm.transport_cost !== undefined &&
                                                        itm.transport_cost !== '' &&
                                                        itm.transport_cost !== 0)
                                                        ? `<p>Transport Cost/unit: ${
                                                            !itm.currency_symbol || itm.currency_symbol == 'USD'
                                                                ? '$'
                                                                : itm.currency_symbol
                                                            } ${itm.transport_cost}</p>`
                                                        : ''
                                                    }


                                                ${
                                                itm.insurance_cost !== null &&
                                                itm.insurance_cost !== undefined &&
                                                itm.insurance_cost !== '' &&
                                                itm.insurance_cost != 0
                                                    ? `<p>Insurance Cost/unit: ${
                                                        !itm.currency_symbol || itm.currency_symbol == 'USD'
                                                        ? '$'
                                                        : itm.currency_symbol
                                                    }${itm.insurance_cost}</p>`
                                                    : ''
                                                }

                                                </td>
                                                <td>`
                                    if (
                                        (itm.parcel_status === 'dispatch' || itm.parcel_status === 'delivered') &&
                                        itm.delivery_invoice &&
                                        itm.delivery_invoice.trim() !== ''
                                    ) {
                                        compleated_list += `
                                            <label>delivery invoice</label></br></br>
                                            <a href="/broker/upload/images/${itm.delivery_invoice}" target="_blank">
                                            <img src="/broker/upload/images/${itm.delivery_invoice}" alt="delivery_invoice" width="100" height="100">
                                            </a>`;
                                    }



                                    compleated_list += `</td>

                                    <td>`


                                    if (
                                        (itm.parcel_status === 'delivered' || itm.parcel_status === 'dispatch') &&
                                        itm.delivery_invoice &&
                                        itm.delivery_invoice.trim() !== ''
                                    ) {
                                        compleated_list += `<lable>Delivered invoice</lable></br></br><a href="${'/broker/upload/images/'+itm.delivered_invoice}" target="_blank"> <img src="${'/broker/upload/images/'+itm.delivered_invoice}" alt="delivery_invoice" width="100" height="100"></a>`;
                                    }
                                    compleated_list += `</td>
                                            </tr>`;
                                    //=====================child list end===========================================
                                }) : "";

                                compleated_list += `</tr>`;
                            }) :

                            compleated_list += `
                            <tr>
                                <td>
                                    <p>data not found...!</p>
                                </td>
                            </tr>`;;
                        $('#on_going_deals').html(ongoing_list);
                        $('#completed_deals').html(compleated_list);
                        // toastr.success('success');
                    } else {
                        $.each(res.errors, function(field_name, error) {
                            toastr.error(error);
                        });
                    }
                },
                error: function(result) {
                    // alert(result);
                    toastr.error(result);
                }
            });
        });


        function deleteDeal(id) {
            if (confirm('Are you sure you want to delete this deal?')) {
                $.ajax({
                    url: `/deals/${id}`,
                    type: 'DELETE',
                    success: function(res) {
                        alert(res.message);
                        location.reload();
                    },
                    error: function(err) {
                        alert('Failed to delete deal');
                    }
                });
            }
        }

// For create deal validation

function createdealvalidateForm() {
    let isValid = true;
    let errorMessages = [];
    let displayedMessages = new Set();

    const requiredFields = [
        { id: '#product_name', label: 'Product Name' },
        { id: '#product_description', label: 'Product Description' },
        { id: '#dropdown_selector', label: 'Currency' },
        { id: '#typcal_price', label: 'Typical Price' },
        { id: '#selling_price', label: 'Selling Price' },
        { id: '#unit', label: 'Unit' },
        { id: '#expiry_date', label: 'Expiry Date' },
        { id: '#warranty_terms', label: 'Warranty Terms' },
        { id: '#country', label: 'Country' },
        { id: '#additional_info', label: 'AdditionalInfo' },
       
    ];

    // Loop over required fields
    requiredFields.forEach(field => {
        const fieldValue = $(field.id).val();
        if (!fieldValue || fieldValue.trim() === '') {
            isValid = false;
            errorMessages.push(`${field.label} is required.`);
            $(field.id).addClass('is-invalid');
        } else {
            $(field.id).removeClass('is-invalid');
        }
    });

    // Price validation
    const typicalPriceVal = $('#typcal_price').val();
    const sellingPriceVal = $('#selling_price').val();

    const typicalPrice = typicalPriceVal ? parseFloat(typicalPriceVal) : NaN;
    const sellingPrice = sellingPriceVal ? parseFloat(sellingPriceVal) : NaN;

    if (!isNaN(typicalPrice) && !isNaN(sellingPrice)) {
        if (sellingPrice > typicalPrice) {
            isValid = false;
            const message = 'Selling Price should not be greater than Typical Price.';
            if (!displayedMessages.has(message)) {
                errorMessages.push(message);
                displayedMessages.add(message);
            }
            $('#selling_price').addClass('is-invalid');
        } else {
            $('#selling_price').removeClass('is-invalid');
        }
        $('#typcal_price').removeClass('is-invalid');
    } else {
        if (isNaN(typicalPrice)) $('#typcal_price').addClass('is-invalid');
        if (isNaN(sellingPrice)) $('#selling_price').addClass('is-invalid');
    }

    // Return & Refund Validation
    let yesChecked = $('#yyes').is(':checked');
    let noChecked  = $('#nno').is(':checked');
    let $desc      = $('#description');
    let descValue  = $desc.val().trim();

    if (yesChecked) {
        if (descValue === '') {
            isValid = false;
            errorMessages.push("Please enter a description when 'Yes' is selected for Return & Refund.");
            $desc.addClass('is-invalid').focus();
        } else {
            $desc.removeClass('is-invalid');
        }
    }

    if (noChecked) {
        // force clear description when "No" is checked
        if (descValue !== '') {
            $desc.val('');
        }
        $desc.removeClass('is-invalid'); // no error on No
    }


  //  Transport Validation 
$(".fieldset").each(function() {
    let $country = $(this).find(".country_transport");
    let $title   = $(this).find("input[name^='transport_title']");
    let $cost    = $(this).find("input[name^='transport_cost']");
    let $description = $(this).find("textarea[name^='transport_description']");

    let countryVal = $country.val();
    let titleVal   = $title.val().trim();
    let costVal    = $cost.val().trim();
    let descriptionVal = $description.val().trim();

    if (titleVal !== "") {
        // If title filled → country and cost are required
         if (!countryVal || costVal === "" || descriptionVal === "") {
            isValid = false;
            errorMessages.push("For Transport: Country , Description and Cost are required when Title is filled.");
            if (!countryVal) $country.addClass("is-invalid"); else $country.removeClass("is-invalid");
            if (costVal === "") $cost.addClass("is-invalid"); else $cost.removeClass("is-invalid");
            if (descriptionVal === "") $description.addClass("is-invalid"); else $description.removeClass("is-invalid");
        } else {
            $country.removeClass("is-invalid");
            $cost.removeClass("is-invalid");
             $description.removeClass("is-invalid");
        }
        $title.removeClass("is-invalid");
    } else {
        // If title is blank but other fields are filled → error
        //if (costVal) {
         if (costVal || descriptionVal) {
            isValid = false;
            errorMessages.push("For Transport: Title is required if you select Country or add description/Cost.");
            $title.addClass("is-invalid");
        } else {
            $title.removeClass("is-invalid");
            $country.removeClass("is-invalid");
            $cost.removeClass("is-invalid");
             $description.removeClass("is-invalid");
        }
    }
});

// Insurance Validation 
$(".fieldset_ins").each(function() {
    let $country = $(this).find(".country_insurance");
    let $title   = $(this).find("input[name^='insurance_title']");
    let $cost    = $(this).find("input[name^='insurance_cost']");
    let $description = $(this).find("textarea[name^='insurance_description']");

    let countryVal = $country.val();
    let titleVal   = $title.val().trim();
    let costVal    = $cost.val().trim();
    let descriptionVal = $description.val().trim();

    if (titleVal !== "") {
     
        if (!countryVal || costVal === ""  || descriptionVal === "") {
            isValid = false;
            errorMessages.push("For Insurance: Country, Description and Cost are required when Title is filled.");
            if (!countryVal) $country.addClass("is-invalid"); else $country.removeClass("is-invalid");
            if (costVal === "") $cost.addClass("is-invalid"); else $cost.removeClass("is-invalid");
             if (descriptionVal === "") $description.addClass("is-invalid"); else $description.removeClass("is-invalid");
        } else {
            $country.removeClass("is-invalid");
            $cost.removeClass("is-invalid");
             $description.removeClass("is-invalid");
        }
        $title.removeClass("is-invalid");
    } else {
      
       // if (costVal) {
        if (costVal || descriptionVal ) {
            isValid = false;
            errorMessages.push("For Insurance: Title is required if you select Country or add Description/Cost.");
            $title.addClass("is-invalid");
        } else {
            $title.removeClass("is-invalid");
            $country.removeClass("is-invalid");
            $cost.removeClass("is-invalid");
            $description.removeClass("is-invalid");
        }
    }
});

    // Show Toastr errors
    if (!isValid) {
        toastr.clear();
        errorMessages.forEach(function(message) {
            toastr.error(message);
        });
    }

    return isValid;
}



// Allow only digits and one decimal
$(document).on("input", ".cost-input", function() {
    let val = $(this).val();

    // Remove anything except digits and "."
    val = val.replace(/[^0-9.]/g, '');

    // Allow only one decimal point
    let parts = val.split('.');
    if (parts.length > 2) {
        val = parts[0] + '.' + parts.slice(1).join('');
    }

    $(this).val(val);
});

// validate transport cost input field 
$(document).on("blur", ".cost-input", function() {
    let val = parseFloat($(this).val());
    if (!isNaN(val)) {
        $(this).val(val.toFixed(2)); // Always keep 2 decimals
    }
});

// Edit deal Validation

function validateForm() {
    let isValid = true;
    let errorMessages = [];
    let displayedMessages = new Set();

    const requiredFields = [
        { id: '#product_namee', label: 'Product Name' },
        { id: '#product_descriptionn', label: 'Product Description' },
        { id: '#dropdown_selectorr', label: 'Currency' },
        { id: '#typcal_pricee', label: 'Typical Price' },
        { id: '#selling_pricee', label: 'Selling Price' },
        { id: '#unitt', label: 'Unit' },
        { id: '#expiry_datee', label: 'Expiry Date' },
        { id: '#warranty_termss', label: 'Warranty Terms' },
        { id: '#countryy', label: 'Country' },
         { id: '#additional_infoo', label: 'AdditionalInfo' },
        { id: '#dealid', label: 'Deal ID' }
    ];

    // Loop over required fields
    requiredFields.forEach(field => {
        const fieldValue = $(field.id).val();
        if (!fieldValue || fieldValue.trim() === '') {
            isValid = false;
            errorMessages.push(`${field.label} is required.`);
            $(field.id).addClass('is-invalid');
        } else {
            $(field.id).removeClass('is-invalid');
        }
    });

    // Price validation
    const typicalPriceVal = $('#typcal_pricee').val();
    const sellingPriceVal = $('#selling_pricee').val();

    const typicalPrice = typicalPriceVal ? parseFloat(typicalPriceVal) : NaN;
    const sellingPrice = sellingPriceVal ? parseFloat(sellingPriceVal) : NaN;

    if (!isNaN(typicalPrice) && !isNaN(sellingPrice)) {
        if (sellingPrice > typicalPrice) {
            isValid = false;
            const message = 'Selling Price should not be greater than Typical Price.';
            if (!displayedMessages.has(message)) {
                errorMessages.push(message);
                displayedMessages.add(message);
            }
            $('#selling_pricee').addClass('is-invalid');
        } else {
            $('#selling_pricee').removeClass('is-invalid');
        }
        $('#typcal_pricee').removeClass('is-invalid');
    } else {
        if (isNaN(typicalPrice)) $('#typcal_pricee').addClass('is-invalid');
        if (isNaN(sellingPrice)) $('#selling_pricee').addClass('is-invalid');
    }

    // Return & Refund Validation
    let yesChecked = $('#yes').is(':checked');
    let noChecked  = $('#no').is(':checked');
    let $desc      = $('#descriptionn');
    let descValue  = $desc.val().trim();

    if (yesChecked) {
        if (descValue === '') {
            isValid = false;
            errorMessages.push("Please enter a description when 'Yes' is selected for Return & Refund.");
            $desc.addClass('is-invalid').focus();
        } else {
            $desc.removeClass('is-invalid');
        }
    }

    if (noChecked) {
        // force clear description when "No" is checked
        if (descValue !== '') {
            $desc.val('');
        }
        $desc.removeClass('is-invalid'); // no error on No
    }


      // Transport Validation 
$(".editfieldset").each(function() {
    let $country = $(this).find(".editcountry_transport");
    let $title   = $(this).find("input[name^='transport_title']");
    let $cost    = $(this).find("input[name^='transport_cost']");
    

    let countryVal = $country.val();
    let titleVal   = $title.val().trim();
    let costVal    = $cost.val().trim();

    if (titleVal !== "") {
        // If title filled → country and cost are required
        if (!countryVal || costVal === "") {
            isValid = false;
            errorMessages.push("For Transport: Country, Description and Cost are required when Title is filled.");
            if (!countryVal) $country.addClass("is-invalid"); else $country.removeClass("is-invalid");
            if (costVal === "") $cost.addClass("is-invalid"); else $cost.removeClass("is-invalid");
        } else {
            $country.removeClass("is-invalid");
            $cost.removeClass("is-invalid");
        }
        $title.removeClass("is-invalid");
    } else {
        // If title is blank but other fields are filled → error
        if (costVal) {
            isValid = false;
            errorMessages.push("For Transport: Title is required if you select Country or add Description/Cost.");
            $title.addClass("is-invalid");
        } else {
            $title.removeClass("is-invalid");
            $country.removeClass("is-invalid");
            $cost.removeClass("is-invalid");
        }
    }
});

// Insurance Validation
$(".editfieldset_ins").each(function() {
    let $country = $(this).find(".editcountry_insurance");
    let $title   = $(this).find("input[name^='insurance_title']");
    let $cost    = $(this).find("input[name^='insurance_cost']");
    let $description = $(this).find("textarea[name^='insurance_description']");

    let countryVal = $country.val();
    let titleVal   = $title.val().trim();
    let costVal    = $cost.val().trim();
    let descriptionVal = $description.val().trim();

    if (titleVal !== "") {
       
         if (!countryVal || costVal === "" || descriptionVal === "") {
            isValid = false;
            errorMessages.push("For Insurance: Country, Description and Cost are required when Title is filled.");
            if (!countryVal) $country.addClass("is-invalid"); else $country.removeClass("is-invalid");
            if (costVal === "") $cost.addClass("is-invalid"); else $cost.removeClass("is-invalid");
            if (descriptionVal === "") $description.addClass("is-invalid"); else $description.removeClass("is-invalid");
        } else {
            $country.removeClass("is-invalid");
            $cost.removeClass("is-invalid");
            $description.removeClass("is-invalid");
        }
        $title.removeClass("is-invalid");
    } else {
       
       // if (costVal) {
        if (costVal || descriptionVal ) {
            isValid = false;
            errorMessages.push("For Insurance: Title is required if you select Country or add Description/Cost.");
            $title.addClass("is-invalid");
        } else {
            $title.removeClass("is-invalid");
            $country.removeClass("is-invalid");
            $cost.removeClass("is-invalid");
            $description.removeClass("is-invalid");
        }
    }
});

    // Show Toastr errors
    if (!isValid) {
        toastr.clear();
        errorMessages.forEach(function(message) {
            toastr.error(message);
        });
    }

    return isValid;
}



        $('#submit-updated-data').on('click', function(e) {
            if (!validateForm()) {
                e.preventDefault();
            } else {
                $('.loading').show();
                //alert('else workd');
            }
        });

        $('#submit-data').on('click', function(e) {
             if (!createdealvalidateForm()) {
              e.preventDefault();
             } else {
            $('.loading').show();
            //alert('else workd');
             }
        });

        // $("#close-popup").on("click", function () {
        //     $("#dealForm1").hide().html(""); // Hide and clear content
        // });



        $("#createDeal").on("click", function() {
            $(".ms-options > ul > li.selected").removeClass("selected");
            $(".ms-options > ul > li > label input[type='checkbox']").prop("checked", false);
            $(".ms-options > ul > li.selected > label.focused").removeClass("focused");

            $('.billed-label').remove();

            let split_payment = $('#split_pay').is(':checked');
            if (split_payment == false) {
                $('.billed_now_price').css("display", "none");
                $('.bill_on_exicution').css("display", "none");
                $('.bill_on_delivery').css("display", "none");
                // $('#billed_now_price').change(':selected').val(100);
                $('.billed_now_price option[value="100"]').attr("selected", "selected");
                $('.billed_now_price option[value="0"]').attr("selected", null);
                // bill_type_handel(100)

            } else {

                $('.billed_now_price').css("display", "block");
                $('.bill_on_exicution').css("display", "block");
                $('.bill_on_delivery').css("display", "block");
                $('.billed_now_price option[value="100"]').attr("selected", null);
                $('.billed_now_price option[value="0"]').attr("selected", "selected");
                // bill_type_handel(0)
            }

        });



        $('#nno').on('change', function () { 
        $("#description").val(""); 
        
        $(".edit-in_txt-2 h4").text("Return & Refund: No"); 
            });
           $('#description').on('keyup', function () {
            if ($('#yyes').is(':checked')) {
                let desc = $(this).val().trim();
               
                let shortDesc = desc.length > 60 
                    ? desc.substring(0, 60) + "..." 
                    : desc;

                $(".edit-in_txt-2 h4").text(
                    desc !== "" 
                        ? "Return & Refund: Yes - " + shortDesc 
                        : "Return & Refund: Yes"
                );
            }
        });


        // edit deal 
        $(document).on('submit', '#dealForm1', function(e) {
            let $yes = $('#yes');
            let $desc = $('#descriptionn');

            if ($yes.is(':checked') && $desc.val().trim() === '') {
                e.preventDefault();
                alert("Please enter a description when 'Yes' is selected."); 
                $desc.focus();
                return false;
            }
        });

        //edit deal

        $('#no').on('change', function () { 
        $("#descriptionn").val(""); 
        
        $(".edit-in_txt-2 h4").text("Return & Refund: No"); 
        });

        // edit deal
       $('#descriptionn').on('keyup', function () {
        if ($('#yes').is(':checked')) {
            let desc = $(this).val().trim();
           
            let shortDesc = desc.length > 60 
                ? desc.substring(0, 60) + "..." 
                : desc;

            $(".edit-in_txt-2 h4").text(
                desc !== "" 
                    ? "Return & Refund: Yes - " + shortDesc 
                    : "Return & Refund: Yes"
            );
        }
    });

    function editDeal(dealId) {

     function updateCheckboxesBasedOnDescription(trigger) {
    let $yes = $('#yes');
    let $no = $('#no');
    let $desc = $('#descriptionn');
    let $textareaListItem = $desc.closest('li');
    let descriptionValue = $desc.val().trim();
    if ($no.is(':checked')) {
      //  console.log("No selected → clearing description");
        $yes.prop('checked', false);             
        $desc.val('');                          
        descriptionValue = "";                  
        $textareaListItem.removeClass('active'); 

       
        $(".edit-in_txt-2 h4").text("Return & Refund: No");
        return;
    }

    
    if ($yes.is(':checked')) {
        console.log("Yes selected → keeping description");
        $no.prop('checked', false);            
        $textareaListItem.addClass('active');  
       
        descriptionValue = $desc.val().trim();

      
        $(".edit-in_txt-2 h4").text(
            descriptionValue !== "" 
                ? "Return & Refund: Yes - " + descriptionValue 
                : "Return & Refund: Yes"
        );
        return;
    }

    
    descriptionValue = $desc.val().trim();
    if (descriptionValue !== "") {
        $yes.prop('checked', true);
        $no.prop('checked', false);
        $textareaListItem.addClass('active');
         let shortDesc = descriptionValue.length > 60 
        ? descriptionValue.substring(0, 60) + "..." 
        : descriptionValue;

       
        $(".edit-in_txt-2 h4").text("Return & Refund: Yes - " + shortDesc);
    } else {
        $no.prop('checked', true);
        $yes.prop('checked', false);
        $textareaListItem.removeClass('active');

       
        $(".edit-in_txt-2 h4").text("Return & Refund: No");
    }
}

            //console.log(dealId);
            //alert(dealId);

            var dealIdInput = $('#dealid');

            if (dealIdInput.length > 0) {

                dealIdInput.val(dealId);
                //console.log("Deal ID set to: " + dealIdInput.val());
            } else {
                //console.error("Hidden input with id 'dealid' not found.");
            }

            $.ajax({
                url: '/brokers/getDeal/' + dealId,
                method: 'GET',
                success: function(response) {
                    // alert(response.data.billed_now);
                    populateEditTransportFields(response.data.product_transport);
                    populateEditInsuranceFields(response.data.product_insurance);

                    if (response.status === 200) {
                        const file = response.data.product_image;
                        $('#dealid').val(response.data.id);
                        $('#product_namee').val(response.data.product_name);
                        $('#product_descriptionn').val(response.data.product_description);
                        $('#dropdown_selectorr').val(response.data.currency);
                        $('#typcal_pricee').val(response.data.typcal_price);
                        $('#selling_pricee').val(response.data.selling_price);
                        $('#unitt').val(response.data.unit);
                        $('#expiry_datee').val(response.data.expiry_date);
                        $('#descriptionn').val(response.data.description);
                        $('#warranty_termss').val(response.data.warranty_terms);
                        $('#additional_infoo').val(response.data.additional_info);
                        let split_payment = response.data.payment_type == 1;
                        $('#split_payy').prop('checked', split_payment);
                        $('.billed_now_price').val(response.data.billed_now);


                        let targetImage = response.data.product_image;

                        let matchIndex = -1;

                        let images = response.deal_images.map(media => media.image);

                        let imageString = images.join(','); 
                        $('#dealForm1').append(`<input type="hidden" name="existing_images" value="${imageString}">`);

                        $.each(response.deal_images, function(index, media) {
                            // $('#dealForm1').append(`<input type="hidden" name="existing_images[]" value="${media.image}">`);
                            if (media.image === targetImage) {
                                //matchIndex = index;
                                matchIndex = response.deal_images.findIndex(img => img.image === response.data.product_image);
                                return false; 
                            }
                        });

                        existingFiles = [];
                        uploadedFiles = [];
                        deletedFiles = [];

                        if (response.deal_images && response.deal_images.length > 0) {
                            response.deal_images.forEach(media => {
                                existingFiles.push(media.image);
                            });
                        }



                       
                        renderPreview([], $("#imagePreviewUpadate"), "update_main_image", true, matchIndex);

                        let previouslyUploadedMedia = response.deal_images;
                        renderPreview(previouslyUploadedMedia, $("#imagePreviewUpadate"), "update_main_image", true, matchIndex, response);


                        let billedDropdown = $('[data-split-payment]');

                        let billedNowValue = response.data.billed_now;
                        let splitPayment = response.data.payment_type == 1;

                        console.log("Setting data-split-payment:", billedNowValue);
                        console.log("Selecting Dropdown Value:", billedNowValue);
                        console.log("Split Payment:", splitPayment);

                        billedDropdown.attr("data-split-payment", billedNowValue);
                        if (splitPayment) {
                            billedDropdown.css("display", "block");

                            if ($('.billed_now_price').prev('.billed-label').length === 0) {
                                $('.billed_now_price').before('<label for="percentage" class="billed-label" style="width:100% !important; text-align: left; display: block;">Select Split Percentage:</label>');
                            }

                            $('.billed_now_price').css({
                                "display": "block",
                                "margin-right": "10px"
                            });
                        } else {
                            $('.billed_now_price').val(response.data.selling_price);
                            billedDropdown.attr("data-split-payment", response.data.selling_price);
                            billedDropdown.css("display", "none");
                        }

                        let optionExists = billedDropdown.find("option[value='" + billedNowValue + "']").length > 0;

                        if (optionExists) {
                            billedDropdown.val(billedNowValue).trigger("change");
                        } else {
                            console.error("Dropdown does not contain the option with value:", billedNowValue);
                        }

                        setTimeout(function() {
                            updateCheckboxesBasedOnDescription();
                        }, 0);

                        //$('.billed_now_price').val(response.data.billed_now_price);
                        let categoryId = response.data.category_id;
                        let subcategoryId = response.data.subcategory_id;

                        //alert(categoryId);
                        //alert(subcategoryId);
                        // console.log("response.data.product_detail.length", response.data.product_detail);
                        // Populate product details
                        // if (response.data.product_detail && Array.isArray(response.data.product_detail)) {
                        //  response.data.product_detail.forEach((detail, index) => {
                        //         let fieldId = `.product_detail_${index + 1}`;
                        //         console.log("detail:-", fieldId.length);
                        //      if ($(fieldId).length > 0) {
                        //          $(fieldId).val(detail);
                        //      }
                        //  });
                        // }

                        if (response.data.product_detail && Array.isArray(response.data.product_detail) && dealId == response.data.id) {
                            let filedArea = $("#filed_area"); 

                          filedArea.empty();

                        response.data.product_detail.forEach((detail, index) => {
                            let fieldHtml = '';

                            if (index === 0) {
                                // Add info icon + first input
                                fieldHtml = `
                                    <div class="info-container w-49" style="display:flex;align-items:center;gap:5px;">
                                        <span class="info-icon-top" style="margin-left:-20px;margin-top:-20px;cursor:pointer;color:#007bff;"
                                            onclick="toggleInfoBox_edit(this)" 
                                            data-info="All details like size, weight, materials, etc., plus links to other sites. Helpful to show what it costs on other websites, YouTube videos about the product, or manufacturer's website. You can add more fields/blocks - no need to keep to three.">
                                            <i class="bi bi-info-circle-fill"></i>
                                        </span>
                                        <input class="edit-in_txt-2 mb-0 product_detail product_detail_${index + 1}"
                                            type="text" id="product_detail_${index + 1}"
                                            name="product_detail[]" placeholder="Detail-${index + 1}" value="${detail}">
                                    </div>`;
                            } else {
                                // Normal input for other fields
                                fieldHtml = `
                                    <input class="edit-in_txt-2 w-49 mb-0 product_detail product_detail_${index + 1}"
                                        type="text" id="product_detail_${index + 1}"
                                        name="product_detail[]" placeholder="Detail-${index + 1}" value="${detail}">`;
                            }

                            filedArea.append(fieldHtml);
                        });

                        }

                        if (categoryId && subcategoryId) {

                            let combinedValue = categoryId + ',' + subcategoryId;

                            console.log("Setting selected category and subcategory:", combinedValue);

                            if ($("#categoryy option[value='" + combinedValue + "']").length > 0) {

                                $('#categoryy').val(combinedValue).change();
                                console.log("Dropdown value set successfully.");
                            } else {
                                console.error("Dropdown does not contain the option with value:", combinedValue);
                            }
                        } else if (categoryId) {

                            console.log("Setting selected category:", categoryId);

                            if ($("#categoryy option[value='" + categoryId + "']").length > 0) {
                                $('#categoryy').val(categoryId).change();
                                // console.log("Category value set successfully.");
                            } else {
                                // console.error("Dropdown does not contain the option with value:", categoryId);
                            }
                        }

                        let countryId = response.data.country;
                        if (countryId) {
                            console.log("Setting selected country:", countryId);
                            if ($("#countryy option[value='" + countryId + "']").length > 0) {
                                $('#countryy').val(countryId).change();
                                console.log("Country value set successfully.");
                            } else {
                                console.error("Dropdown does not contain the option with value:", countryId);
                            }
                        } else {
                            console.warn("Country ID not found in the response.");
                        }

                        if (response.data.country_Offered && Array.isArray(response.data.country_Offered)) {
                            let countryOffered = response.data.country_Offered;
                            console.log("Setting multiple countries:", countryOffered);

                            countryOffered.forEach(function(countryId) {
                                let optionElement = $(".countrySelect option[value='" + countryId + "']");
                                if (optionElement.length > 0) {
                                    optionElement.prop("selected", true);
                                } else {
                                    console.error("Country with ID", countryId, "not found in the dropdown.");
                                }
                            });


                            $("li").each(function() {
                                let liElement = $(this);
                                let inputElement = liElement.find("input[type='checkbox']");

                                if (inputElement.length > 0) {
                                    let countryId = inputElement.val();

                                    if (countryOffered.includes(countryId)) {
                                        liElement.addClass("selected");
                                        inputElement.prop("checked", true);
                                    } else {
                                        liElement.removeClass("selected");
                                        inputElement.prop("checked", false);
                                    }
                                }
                            });


                            $(".countrySelect").change();
                        } else {
                            console.warn("No countries to select or invalid format for country_Offered.");
                        }

                        $('#edit-deal-popup').on('shown.bs.modal', function() {
                            var dealIdInput = $('#dealid');
                            if (dealIdInput.length > 0 && !dealIdInput.val()) {
                                dealIdInput.val(dealId);
                                //console.log("Deal ID reset to: " + dealIdInput.val());
                            }
                        });



                    } else {
                        alert('Failed to fetch deal details.');
                    }
                },
                error: function() {
                    alert('An error occurred while fetching deal details.');
                }

            });

        }

        $('#dealForm1').on('submit', function(e) {
            e.preventDefault();


            var formData = new FormData(this);
            const dealId = $('#dealid').val();

            if (!dealId) {
                alert('Deal ID is missing!');
                return;
            }
            console.log('Updating deal with ID:', dealId);

            $.ajax({
                url: '/brokers/updateDeal/' + dealId,
                method: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    if (response.success) {

                        $('#edit-deal-popup').modal('hide');

                        location.reload();
                    } else {

                        location.reload();
                        console.error('Update error:', response);
                    }
                },
                error: function(xhr, status, error) {

                    console.error('AJAX Error:', {
                        status: status,
                        error: error,
                        response: xhr.responseText,
                    });
                }
            });
        });
    </script>


    <script>
        $(function() {
            $("#datepicker").datepicker();
        });
        $(function() {
            $("#datepicker-2").datepicker();
        });
    </script>
    <!-- datpicker -->
    <script>
        function bill_type_handel(e) {
            let bill_on_exicution = 0;
            let bill_on_delivery = 0;
            let selling_price = $('#selling_price').val();
            
            if (!selling_price) {

                $('#bill_on_exicution').val('Broker Paid when Triggered: ' + 0);
                $('#bill_on_delivery').val('Broker Paid on Fulfilment: ' + (0));
                $('#bill_on_tigger').val(0);
                $('#bill_on_fulfilment').val(0);
                return false;
            }

            let price = 0;
            price = (parseFloat(selling_price) * parseFloat(e.value ?? 0)) / 100;
            price = !price ? 0 : price;
            $('#bill_on_exicution').val('Bill at Triggered : ' + price.toFixed(2));
            $('#bill_on_delivery').val('Broker Paid on Fulfilment: ' + (selling_price - price).toFixed(2));
            $('#bill_on_tigger').val(price.toFixed(2));
            $('#bill_on_fulfilment').val((selling_price - price).toFixed(2));
        }


        function bill_type_handel_e(e) {
            let bill_on_exicution = 0;
            let bill_on_delivery = 0;
            let selling_price = $('#selling_pricee').val();

            if (!selling_price) {
                toastr.error('Selling price is empty or 0');
                $('#bill_on_exicutionn').val('Broker Paid when Triggered: ' + 0);
                $('#bill_on_deliveryy').val('Broker Paid on Fulfilment: ' + (0));
                $('#bill_on_tiggerr').val(0);
                $('#bill_on_fulfilmentt').val(0);
                return false;
            }


            let selectedValue = $(e).val() || 0;

            let price = (parseFloat(selling_price) * parseFloat(selectedValue)) / 100;
            price = !price ? 0 : price;

            $('#bill_on_exicutionn').val('Bill at Triggered : ' + price.toFixed(2));
            $('#bill_on_deliveryy').val('Broker Paid on Fulfilment: ' + (selling_price - price).toFixed(2));
            $('#bill_on_tiggerr').val(price.toFixed(2));
            $('#bill_on_fulfilmentt').val((selling_price - price).toFixed(2));

            $('.billed_now_price option').removeAttr("selected");
            $('.billed_now_price option[value="' + selectedValue + '"]').attr("selected", "selected");
        }
    </script>

    <script type='text/javascript'>
        $('#search_data').keyup(function() {
            var value = $(this).val().toLowerCase();
            $('.deal-data-value').each(function() {
                var lcval = $(this).text().toLowerCase();
                if (lcval.indexOf(value) > -1) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });

        function isNumberKeyTypical(evt) {
            console.log(evt);
            var charCode = (evt.which) ? evt.which : evt.keyCode;
            if (charCode != 46 && charCode > 31 && (charCode < 48 || charCode > 57)) {
                return false;
            } else {
                var len = $('#typcal_price').val().length;
                var index = $('#typcal_price').val().indexOf('.');
                if (index > 0 && charCode == 46) {
                    return false;
                }
                if (index > 0) {
                    var CharAfterdot = (len + 1) - index;
                    if (CharAfterdot > 3) {
                        return false;
                    }
                }

            }

            return true;
        }

        $(document).on('keyup', '#selling_price', function(evt) {
            let selling_price = $(this).val();

            var charCode = (evt.which) ? evt.which : evt.keyCode;


            if ($("#split_pay").prop('checked') == true) {

                let bill_on_exicution = 0;
                let bill_on_delivery = 0;


                let persent_val = $('.billed_now_price').find(":selected").val();

                console.log('selling_price', selling_price);
                console.log('persent_val', persent_val);

                let price = 0;

                console.log('parseFloat(selling_price)', parseFloat(selling_price));
                console.log('parseFloat(persent_val ?? 0)', parseFloat(persent_val ?? 0));

                price = (parseFloat(selling_price) * parseFloat(persent_val ?? 0)) / 100;
                console.log('price', price);
                price1 = !price ? 0 : price;
                $('#bill_on_exicution').val('Bill at Triggered : ' + price1.toFixed(2));
                $('#bill_on_delivery').val('Broker Paid on Fulfilment: ' + (selling_price - price1).toFixed(2));
            }

            return true;

        })




        $(document).on('keyup', '#selling_pricee', function(evt) {
            let selling_price = $(this).val();

            var charCode = (evt.which) ? evt.which : evt.keyCode;


            if ($("#split_payy").prop('checked') == true) {


                let bill_on_exicution = 0;
                let bill_on_delivery = 0;


                let persent_val = $('.billed_now_price').find(":selected").val();

                console.log('selling_price', selling_price);
                console.log('persent_val', persent_val);

                let price = 0;

                console.log('parseFloat(selling_price)', parseFloat(selling_price));
                console.log('parseFloat(persent_val ?? 0)', parseFloat(persent_val ?? 0));

                price = (parseFloat(selling_price) * parseFloat(persent_val ?? 0)) / 100;
                console.log('price', price);
                price1 = !price ? 0 : price;
                $('#bill_on_exicutionn').val('Bill at Triggered : ' + price1.toFixed(2));
                $('#bill_on_deliveryy').val('Broker Paid on Fulfilment: ' + (selling_price - price1).toFixed(2));
            }

            return true;

        })
    </script>

    <script>
        function toggleTracking(id) {
            const selected = $(`input[name="dispatch_type_${id}"]:checked`).val();

            if (selected === 'delivered') {
                $('#tracking_section_' + id).removeClass('hiide');
                $('#collection_address_' + id).addClass('hiide');
                $('#submit_button_' + id).removeClass('hiide');
            } else if (selected === 'collected') {
                $('#collection_address_' + id).removeClass('hiide');
                $('#tracking_section_' + id).addClass('hiide');
                $('#submit_button_' + id).removeClass('hiide');
            } else {
                $('#tracking_section_' + id).addClass('hiide');
                $('#collection_address_' + id).addClass('hiide');
                $('#submit_button_' + id).addClass('hiide');
            }
        }


        $(document).ready(function() {
            $("input[name^='dispatch_type_']").each(function() {
                const $input = $(this);
                if ($input.is(":checked")) {
                    const id = $input.attr("name").replace("dispatch_type_", "");
                    toggleTracking(id);
                }
            });
        });


        function parcels_status(id) {
            let parcel_status = $('#parcel_status_' + id).val();

            if (parcel_status == 'dispatch') {
                $('#button_div_' + id).removeClass('hiide');
                $('#button_div_delivered_' + id).addClass('hiide');
            } else if (parcel_status == 'delivered') {

                $('#button_div_delivered_' + id).removeClass('hiide');
                $('#button_div_' + id).addClass('hiide');
            } else {
                $('#button_div_' + id).addClass('hiide');
                $('#button_div_delivered_' + id).addClass('hiide');
            }


            if (parcel_status == 'pending' || parcel_status == 'cancel') //|| parcel_status == 'delivered'
            {
                $('#order_item_id').val(id);
                $('#parcel_status_value').val(parcel_status);
                $('#status_title').html(parcel_status);
                $('#myStatusModal').modal('show');
                // console.log('parcel_status');

            } else {
                if (parcel_status == 'delivered') {
                    $('#order_item_id').val('');
                }
                $('#order_item_id').val('');
                $('#parcel_status_value').val('');
            }

            // console.log('parcel_status',parcel_status);
        }

        $('#status_change_form').submit(function(event) {
            event.preventDefault();
            console.log('submit form')
            let formData = new FormData(this);
            $.ajax({
                // cache: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '{{route("broker.status_change_parcel")}}',
                type: 'post',
                dataType: 'json',
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    if (res.status == 200) {
                        // window.location.href = '{{url("admin/start_fresh_template/5")}}';
                        setTimeout(() => location.reload(), 2000)
                    } else {
                        $.each(res.errors, function(field_name, error) {
                            toastr.error(error);
                        });
                    }
                },
                error: function(result) {
                    toastr.error('Something went wrong');
                }
            });


        });

        function dispatch_order(id, itemId) {
            $('.loading').show();

            let parcel_status = $('#parcel_status_' + id).val();
            let collection_address = $('#collection_address_input_' + id).val();
            // let delivery_invoice = $('#delived_invoice_' + id).val();
            let tracking_no = $('#tracking_no_' + id).val();
            let dispatch_type = $(`input[name="dispatch_type_${id}"]:checked`).val();
            let files = $('#delived_invoice_' + id)[0].files;

            let fd = new FormData();

            fd.append('id', id);

            fd.append('deal_id', btoa(itemId));

            fd.append('parcel_status', parcel_status);

            if (files.length > 0) {
                fd.append('delivery_invoice', files[0]);
            }

            if (tracking_no) {
                fd.append('tracking_no', tracking_no);
            }

            // if(delivery_invoice){
            //     fd.append('delivery_invoice', delivery_invoice);
            // }

            if (dispatch_type == 'collected') {
                fd.append('collection_address', collection_address);
            }


            $.ajaxSetup({

                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                // cache: false,
                url: '{{route("broker.dispatch_parcel")}}',
                type: 'POST',
                dataType: 'json',
                data: fd,
                processData: false,
                contentType: false,
                success: function(res) {
                    if (res.status = 200) {
                        setTimeout(() => location.reload(), 2000)
                    } else {
                        $.each(res.errors, function(field_name, error) {
                            toastr.error(error);
                        });
                    }
                },
                error: function(result) {
                    toastr.error(result);
                }
            });




        }

        function delivered_order(id) {
            $('.loading').show();

            // console.log('fhgdfhghf',id);
            // return false;
            // let delived_invoice_ = $('#delived_invoice_'+id).val();

            let fd = new FormData();
            let files = $('#delivered_invoice_' + id)[0].files;
            // console.log("files.length", files.length);
            if (files.length > 0) {
                fd.append('delivered_invoice', files[0]);
            }
            fd.append('id', id);

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                // cache: false,
                url: '{{route("broker.delivered_parcel")}}',
                type: 'post',
                // contentType: 'application/json;charset=utf=8',
                dataType: 'json',
                data: fd, //form.serialize()
                processData: false,
                contentType: false,
                success: function(res) {
                    if (res.status === 200) {
                        setTimeout(() => location.reload(), 2000)
                    } else if (res.status === 201) {
                        $.each(res.errors, function(field_name, errors) {
                            $.each(errors, function(index, error) {
                                toastr.error(error);
                                $('.loading').hide();
                            });
                        });
                    }
                },
                error: function(result) {
                    toastr.error(result);
                }
            });




        }

        function split_payment(e) {
            // console.log('dhd',e.attr('checked'));
            let split_payment = $('#split_pay').is(':checked');
            console.log("split value", split_payment);
            if (split_payment) {
            //toastr.error('selling price empty or 0');
            toastr.error('Please select Split payment %');
            }
            if (split_payment == false) {
                $('.billed_now_price').css("display", "none");
                $('.bill_on_exicution').css("display", "none");
                $('.bill_on_delivery').css("display", "none");
                // $('#billed_now_price').change(':selected').val(100);
                $('.billed_now_price option[value="100"]').attr("selected", "selected");
                $('.billed_now_price option[value="0"]').attr("selected", null);
                bill_type_handel(100)

            } else {

                $('.billed_now_price').css("display", "block");
                $('.bill_on_exicution').css("display", "block");
                $('.bill_on_delivery').css("display", "block");
                $('.billed_now_price option[value="100"]').attr("selected", null);
                $('.billed_now_price option[value="0"]').attr("selected", "selected");
                bill_type_handel(0)
            }


        }


        function split_payment_e(e) {
            let split_payment = $('#split_payy').is(':checked');
            console.log(split_payment);

            if (split_payment == false) {
                $('.billed_now_price').css("display", "none");
                $('.bill_on_exicution').css("display", "none");
                $('.bill_on_delivery').css("display", "none");

                $('.billed_now_price option[value="100"]').attr("selected", "selected");
                $('.billed_now_price option[value="0"]').attr("selected", null);

                bill_type_handel_e(100);


                $('.billed_now_price').prev('.billed-label').remove();
            } else {

                if ($('.billed_now_price').prev('.billed-label').length === 0) {
                    $('.billed_now_price').before('<label for="percentage" class="billed-label" style="width:100% !important; text-align: left; display: block;">Select Split Percentage:</label>');
                }

                $('.billed_now_price').css({
                    "display": "block",
                    "margin-right": "10px"
                });

                $('.bill_on_exicution').css("display", "block");
                $('.bill_on_delivery').css("display", "block");

                $('.billed_now_price option[value="100"]').attr("selected", null);
                $('.billed_now_price option[value="0"]').attr("selected", "selected");

                bill_type_handel_e(0);
            }
        }

        let uploadedFiles = []; 
        let existingFiles = []; 
        let deletedFiles = []; 

        function renderPreview(files = [], previewContainer, hiddenInputId, isFromServer = false, defaultMainImageIndex = 0, serverResponse = null) {
            if (!isFromServer && files.length > 0) {
                // Only push files that are not already present
                for (let newFile of files) {
                    const alreadyExists = uploadedFiles.some(existingFile => {
                        return existingFile.name === newFile.name && existingFile.size === newFile.size;
                    });
                    if (!alreadyExists) {
                        uploadedFiles.push(newFile);
                    }
                }
            }

            previewContainer.html(""); // Clear preview

            let totalFiles = [
                ...existingFiles.map((f, i) => ({
                    file: f,
                    fromServer: true,
                    index: i
                })),
                ...uploadedFiles.map((f, i) => ({
                    file: f,
                    fromServer: false,
                    index: i
                }))
            ];

            totalFiles.forEach((item, index) => {
                let wrapper = $("<div>").addClass("image-wrapper").css({
                    position: "relative",
                    display: "inline-block",
                    margin: "5px",
                    textAlign: "center"
                });

                const renderMedia = (src, isImage, isVideo) => {
                    let media;
                    if (isImage) {
                        media = $("<img>").attr("src", src).addClass("preview-image").css({
                            width: "100px",
                            height: "100px",
                            border: "2px solid transparent"
                        });
                    } else if (isVideo) {
                        media = $("<video>").attr("src", src).attr("controls", true).addClass("preview-video").css({
                            width: "100px",
                            height: "100px",
                            border: "2px solid transparent"
                        });
                    }

                    if (media) {
                        let radioBtn = $("<input>")
                            .attr({
                                type: "radio",
                                name: "main_image_selection",
                                value: src
                            })
                            .addClass("main-image-radio").css({
                                marginTop: "5px"
                            });

                        if (index === defaultMainImageIndex) {
                            radioBtn.prop("checked", true);
                            media.css("border", "2px solid #055f83");
                            $("#" + hiddenInputId).val(index);
                        }

                        radioBtn.on("change", function() {
                            $(".preview-image, .preview-video").css("border", "2px solid transparent");
                            media.css("border", "2px solid #055f83");
                            $("#" + hiddenInputId).val(index);
                        });

                        let deleteBtn = $("<button>").text("X").css({
                            position: "absolute",
                            top: "0",
                            right: "0",
                            background: "#055f83",
                            color: "white",
                            border: "none",
                            cursor: "pointer",
                            width: "20px",
                            height: "20px",
                            borderRadius: "50%",
                            fontSize: "12px"
                        });


                        deleteBtn.on("click", function() {
                            if (item.fromServer) {
                                deletedFiles.push(item.file);
                                existingFiles = existingFiles.filter(f => f !== item.file);

                                if (serverResponse && Array.isArray(serverResponse.deal_images)) {
                                    serverResponse.deal_images = serverResponse.deal_images.filter(img => img.image !== item.file);
                                }
                            } else {
                                uploadedFiles.splice(item.index, 1);
                            }


                            let updatedServerImages = (serverResponse && Array.isArray(serverResponse.deal_images)) ? serverResponse.deal_images : [];


                            renderPreview(updatedServerImages, previewContainer, hiddenInputId, true, defaultMainImageIndex, serverResponse);
                            updateDeletedInput();
                        });


                        wrapper.append(media).append("<br>").append(radioBtn).append(deleteBtn);
                        previewContainer.append(wrapper);
                    }
                };

                if (item.fromServer) {
                    let ext = item.file.split('.').pop().toLowerCase();
                    let isImage = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'].includes(ext);
                    let isVideo = ['mp4', 'webm', 'mov', 'avi', 'mkv'].includes(ext);
                    let src = isImage ? `/broker/upload/images/${item.file}` : `/broker/upload/videos/${item.file}`;
                    renderMedia(src, isImage, isVideo);
                } else {
                    let reader = new FileReader();
                    reader.onload = function(e) {
                        let src = e.target.result;
                        let isImage = item.file.type.startsWith("image/");
                        let isVideo = item.file.type.startsWith("video/");
                        renderMedia(src, isImage, isVideo);
                    };
                    reader.readAsDataURL(item.file);
                }
            });
        }

        function updateDeletedInput() {
            $(".deleted-images").remove(); // Remove old input if any
            if (deletedFiles.length > 0) {
                let hidden = $("<input>")
                    .attr({
                        type: "hidden",
                        name: "deleted_images",
                        class: "deleted-images"
                    })
                    .val(deletedFiles.join(','));
                $("#dealForm1").append(hidden);
            }
        }

        $(document).ready(function() {
            $("#product_image").on("change", function(event) {
                renderPreview(event.target.files, $("#imagePreview"), "main_image");
            });

            $(".update_product_image").on("change", function(event) {
                renderPreview(event.target.files, $("#imagePreviewUpadate"), "update_main_image");
            });
        });





// Create deal infobox
// Existing hover code stays intact
function initHoverInfoBox(icon) {
    const container = icon.parentElement;
    const existingBox = container.querySelector('.info-box-beside');

    // Remove other boxes
    document.querySelectorAll('.info-box-beside').forEach(function(box) {
        if (box !== existingBox) box.remove();
    });

    // Toggle box
    if (existingBox) {
        existingBox.remove();
        return;
    }

    const box = document.createElement('div');
    box.className = 'info-box-beside';
    box.innerHTML = icon.getAttribute('data-info') || '';
    container.appendChild(box);
    box.style.display = 'block';
}

// Hover for desktop
function toggleInfoBox() {
    const icons = document.querySelectorAll('.info-icon-top');

    icons.forEach(icon => {
        // Hover event (desktop)
        icon.addEventListener('mouseenter', function () {
            const container = icon.parentElement;
            document.querySelectorAll('.info-box-beside').forEach(function(box) {
                if (box.parentElement !== container) box.remove();
            });
            if (container.querySelector('.info-box-beside')) return;
            const box = document.createElement('div');
            box.className = 'info-box-beside';
            box.innerHTML = icon.getAttribute('data-info') || '';
            container.appendChild(box);
            box.style.display = 'block';
        });

        icon.addEventListener('mouseleave', function () {
            const container = icon.parentElement;
            const box = container.querySelector('.info-box-beside');
            if (box) {
                setTimeout(() => {
                    if (!container.querySelector('.info-icon-top:hover') &&
                        !container.querySelector('.info-box-beside:hover')) {
                        box.remove();
                    }
                }, 150);
            }
        });

        icon.parentElement.addEventListener('mouseleave', function () {
            const box = icon.parentElement.querySelector('.info-box-beside');
            if (box) box.remove();
        });
    });
}

// Click event for responsive devices
function toggleInfoBoxClick(icon) {
    const isMobile = window.matchMedia("(max-width:1024px)").matches;
    if (!isMobile) return; // Only for responsive

    initHoverInfoBox(icon); // reuse same box creation function
}

// Initialize hover when DOM is ready
document.addEventListener('DOMContentLoaded', toggleInfoBox);

// For edit Deal
// Create deal infobox for edit form
function initHoverInfoBox_edit(icon) {
    const container = icon.parentElement;
    const existingBox = container.querySelector('.info-box-beside');

    // Remove other boxes
    document.querySelectorAll('.info-box-beside').forEach(function(box) {
        if (box !== existingBox) box.remove();
    });

    // Toggle box
    if (existingBox) {
        existingBox.remove();
        return;
    }

    const box = document.createElement('div');
    box.className = 'info-box-beside';
    box.innerHTML = icon.getAttribute('data-info') || '';
    container.appendChild(box);
    box.style.display = 'block';
}

// Hover for desktop (edit form)
function toggleInfoBox_edit() {
    const icons = document.querySelectorAll('.info-icon-top');

    icons.forEach(icon => {
        // Hover event (desktop)
        icon.addEventListener('mouseenter', function () {
            const container = icon.parentElement;
            document.querySelectorAll('.info-box-beside').forEach(function(box) {
                if (box.parentElement !== container) box.remove();
            });
            if (container.querySelector('.info-box-beside')) return;
            const box = document.createElement('div');
            box.className = 'info-box-beside';
            box.innerHTML = icon.getAttribute('data-info') || '';
            container.appendChild(box);
            box.style.display = 'block';
        });

        icon.addEventListener('mouseleave', function () {
            const container = icon.parentElement;
            const box = container.querySelector('.info-box-beside');
            if (box) {
                setTimeout(() => {
                    if (!container.querySelector('.info-icon-top:hover') &&
                        !container.querySelector('.info-box-beside:hover')) {
                        box.remove();
                    }
                }, 150);
            }
        });

        icon.parentElement.addEventListener('mouseleave', function () {
            const box = icon.parentElement.querySelector('.info-box-beside');
            if (box) box.remove();
        });
    });
}

// Click event for responsive devices (edit form)
function toggleInfoBoxClick_edit(icon) {
    const isMobile = window.matchMedia("(max-width:1024px)").matches;
    if (!isMobile) return; // Only for responsive

    initHoverInfoBox_edit(icon); // reuse same box creation function
}

// Initialize hover when DOM is ready
document.addEventListener('DOMContentLoaded', toggleInfoBox_edit);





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

        .info-container {
            position: relative;
            display: inline-block;
            cursor: pointer;
        }

        .info-icon {
            /* color: #007bff; */
            font-size: 18px;
        }

        .tooltip {
            visibility: hidden;
            width: 240px;
            background-color: #333;
            color: #fff;
            text-align: left;
            border-radius: 6px;
            padding: 10px;
            position: absolute;
            z-index: 1;
            top: 130%;
            /* Below the icon */
            left: 50%;
            transform: translateX(-50%);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .info-container:hover .tooltip {
            visibility: visible;
            opacity: 1;
            width: max-content;
        }









.editinfo {
    margin-top: 2.5px !important;
}

.info-container {
    display: inline-block;
    position: relative;
    width: 100%;
    margin-bottom: 10px;
    vertical-align: top;
}


.info-icon-top {
    display: inline-block;
    cursor: pointer;
    font-size: 16px;
    margin-bottom: 4px;
    float: left;
}


span.info-icon-top {
    margin-left: 0;
}


.info-container.w-49 {
    display: inline-flex;         
    align-items: flex-start;
    gap: 6px;                    
    width: 49%;
}

.info-container.w-49 .info-icon-top {
    margin-left: 0;             
    margin-top: 4px;
}

/* Info box beside icon */
.info-box-beside {
    display: none;
    position: absolute;
    bottom: 100%;
    margin-bottom: 6px; 
    left: 14px;                 
    background: #ffffff; 
    border: 1px solid #ccc;
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    padding: 6px 10px;
    border-radius: 6px;
    font-size: 12px;
    line-height: 1.3;
    z-index: 100;
    max-width: 600px;
    white-space: normal;
    word-wrap: break-word;
    transition: all 0.2s ease-in-out;

    /*Scroll if content is big */
    max-height: 150px;
    overflow-y: auto;
}

/* Hover effect */
.info-icon-top:hover {
    color: #0056b3;
}

span.info-icon-top.leftinfobox {
    margin-left: -20px;
    /margin-top:10px;
}

@media(min-width:768px){
    #create-deal .modal-dialog{ width:90% !important;}
    #edit-deal-popup .modal-dialog{ width:90% !important;}
}


span.info-icon-top.mr-20 {
    margin-right: -20px;
}

@media(max-width:767px){
.info-container.w-49, .edit-in_txt-2.w-49 {
    width: 100% !important;
}
.insurance_custom {
    margin-top: 5px;
}
.cust_title_ins {
        margin-top: -10px;
    margin-bottom: 30px;
}


input[id^="title_"] {
    margin-top: -10px !important;
    margin-bottom: 20px !important;
}

input[id^="editinsurance_title_"] {
    margin-top: -10px !important;
    margin-bottom: 20px !important;
}
input[id^="edittitle_"] {
    margin-top: -10px !important;
    margin-bottom: 20px !important;
    margin-left:-2px;
}



.cust_trans_sel{
    margin-bottom: 15px !important; 
}
input[id^="insurance_cost"]:not(#insurance_cost_1) {
    margin-top: 5px !important;
}

#transportFormContainer .row,  #insuranceFormContainer .row { flex-direction: column;}
.info-container.w-49 .info-icon-top,  {
        order: 1;
        margin-right: 0 !important;
        margin-left: -20px;
    }


#create-deal.brokerdealpopup .edit-in_txt-2{order:2; margin-right: 0 !important;
        margin-left: 2px;}

#create-deal.brokerdealpopup .modal-body {
    padding: 1rem 2.5rem;
}
.login-btn{ height:auto; padding: 10px 20px; font-size: 16px;}
#transportFormContainer span.info-icon-top,  #insuranceFormContainer span.info-icon-top {
    margin-left: -20px;
    margin-right: 0 !important;
}
.info-container.w-49 label {
        order: 2;
    }
    
    #editinsuranceFormContainer .row ,  #edittransportFormContainer .row{ flex-direction:column;}
.from-group .info-container input {
        order: 2;}

    #editinsuranceFormContainer .info-container .info-icon-top , #edittransportFormContainer .info-container .info-icon-top  {
        order: 1;
        margin-right: 0 !important;
        margin-left: -20px;
    }
    #editinsuranceFormContainer  .form-group .info-container input , #edittransportFormContainer .form-group .info-container input {
        order: 2;}

span.info-icon-top.mr-20 {
    margin-right: 0;
    margin-left: -20px !important;
}

}


    </style>
</body>

</html>