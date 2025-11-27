@extends('user.layouts.app')
@section('metas')
<title>Deals</title>
@endsection

@section('containt')

<style>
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



    /* ==============scaliton css end============================================ */
</style>



<main>



    <div class="broker-wrap deals-wrap">



        <div class="deals-inner">



            <div class="deals-inner-search">



                <form action="">



                    <label for="">



                        <input type="text" id="search_data" placeholder="Search your Deals">

                        <img src="images/search.png" alt="">

                    </label>



                    <!-- <a href="javascript:void(0);" data-toggle="modal" data-target="#create-deal">Create Deal</a> -->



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

                <table class="table-responsive" id="ongoing_deals">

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



                <table class="table-responsive" id="compleated_deals">

                </table>



            </div>



        </div>



    </div>



</main>

<!-- conform======================== -->

<div class="modal fade" id="deal_reject_pop" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content clearfix">
            <div class="modal-heading">
                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="logout-in">
                    <img src="images/info.png" alt="">
                    <p>Are you sure you want Cancel Deal?</p>
                    <form id="deal_reject_form">
                        <input type="hidden" name="order_item_id" id="order_item_id">
                        <a type="button" class="logout-in-btn" data-dismiss="modal" aria-label="Close">Cancel</a>
                        <!-- <a href="{{route('user.logout')}}"class="logout-in-btn logout-in-btn-red">Logout</a> -->
                        <button type="submit" class="logout-in-btn logout-in-btn-red">Yes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- conform======================== -->






<script>
    $(document).ready(function() {



        // toastr.success('sdfgfdgfd');



        $('.loading').hide()



    })
</script>







<script>
    $(document).ready(() => {
        $('#skeleton_html').show();
        $('#skeleton_html_1').show();
        $.ajax({
            // cache: false,
            url: '{{route("user.getAllDeal")}}',
            type: 'get',
            // contentType: 'application/json;charset=utf=8',
            dataType: 'json',
            //data: fd,//form.serialize()
            processData: false,
            contentType: false,
            success: function(res) {
                // console.log('responce1234', res);
                if (res.status == 200) {
                    $('#skeleton_html').hide();
                    $('#skeleton_html_1').hide();
                    let ongoingdeals = '';
                    res.data['user_ongoing_deal']?.map((item, index) => {
                        const file = item.product.product_image;
                        const fileExtension = file && typeof file === 'string' ? file.split('.').pop().toLowerCase() : null;
                        const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
                        const videoExtensions = ['mp4', 'webm', 'mov', 'avi', 'mkv'];
                        console.log('ongoging', item);
                        var pname = item.product_name;
                        var res = pname.replace(/[ ]+/g, "-");
                        var convertid = btoa(item.product.id);
                        ongoingdeals += `
                    <tr class="deal-data-value">
                        <td>
                            <div class="deals-inner-product">
                                <div class="deals-inner-product-img">`;
                        if (imageExtensions.includes(fileExtension)) {
                            ongoingdeals += `<img src="{{asset('broker/upload/images/${file}')}}" alt="">`;
                        } else if (videoExtensions.includes(fileExtension)) {
                            ongoingdeals += `
                                <!-- <img src="{{asset('/broker/upload/video_thumbnails/${item.product.thumbnail}')}}" alt="" style="max-width: 100%;"> -->
                                <video controls style="max-width: 100%;height: 100%;">
                                    <source src="/broker/upload/videos/${file}" type="video/${fileExtension}">
                                    Your browser does not support the video tag.
                                </video>
                                `;
                        } else {
                            ongoingdeals += `<p>Unsupported file type</p>`;
                        }
                        // <img src="{{asset('broker/upload/video_thumbnails/${item.product.thumbnail}')}}" alt="">
                        ongoingdeals += `</div>
                                <div class="deals-inner-product-txt">
                                    <a href="/deal-detail/${res}/${convertid}">
                                        <h2 >${item.product_name}</h2>
                                        <p >Expires  on ${date_formate(item.product.expiry_date)}</p>
                                        <div class="deal-range-wrap">
                                            <meter id="disk_d" value="${(item.product.product_deals_count / item.product.unit)}">${Math.round((item.product.product_deals_count / item.product.unit)*100)}%</meter>
                                            <span>${Math.round((item.product.product_deals_count / item.product.unit)*100)}%</span>

                                        </div>
                                    </a>
                                </div>
                            </div>
                        </td>
                        <td><h3>${item.qty} Item</h3><h3>${!item.currency_symbol||item.currency_symbol=='USD'?'$':item.currency_symbol} ${item.selling_price}/unit
                            <br>
                                ${item.transport_cost
                                ? `<span>Transport Cost : ${item.currency_symbol ?? ''} ${parseFloat(item.transport_cost).toFixed(2)}</span>`
                                : ''}

                                <br>
                                ${item.insurance_cost
                                ? `<span>Insurance Cost : ${item.currency_symbol ?? ''} ${parseFloat(item.insurance_cost).toFixed(2)}</span>`
                                : ''}


                            </h3>  </td>
                        <td><h4>Payment Type : Triggered </h4> <h4>Card Ending : ${item.card_last4??''}</h4> <button onclick="cancel_the_deal(${item.id})">Cancel Deal</button></td>
                    </tr>`;
                    });
                    $('#ongoing_deals').html(ongoingdeals);
                    let compeated = '';
                    res.data['user_compleated_deal']?.map((item, index) => {
                        console.log("item::::::-", item);
                        const file = item.product_image;
                        const fileExtension = file && typeof file === 'string' ? file.split('.').pop().toLowerCase() : null;
                        const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
                        const videoExtensions = ['mp4', 'webm', 'mov', 'avi', 'mkv'];
                        // console.log('comp12345', item);
                        var pname = item.product_name;
                        var res = pname.replace(/[ ]+/g, "-");

                        if (!item.product) {
                            console.error(`Error: item.product is null for item at index ${index}`, item);
                            return; // Skip this iteration
                        }
                        var convertid = btoa(item.product.id);
                        compeated += `
                    <tr class="deal-data-value">
                        <td>
                            <div class="deals-inner-product">
                                <div class="deals-inner-product-img">`;

                        if (imageExtensions.includes(fileExtension)) {
                            compeated += `<img src="/broker/upload/images/${file}" alt="">`;
                        } else if (videoExtensions.includes(fileExtension)) {
                            compeated += `
                                <!-- <img src="{{asset('broker/upload/video_thumbnails/${item.product.thumbnail}')}}" alt=""> -->
                                <video controls style="max-width: 100%;height: 100%;">
                                    <source src="{{asset('broker/upload/videos/${file}')}}" type="video/${fileExtension}">
                                    Your browser does not support the video tag.
                                </video>
                                `;
                        } else {
                            compeated += `<p>Unsupported file type</p>`;
                        }

                        // <img src="{{asset('broker/upload/images/${item.product_image}')}}" alt="">
                        compeated += `</div>
                                <div class="deals-inner-product-txt">
                                    <a href="/deal-detail/${res}/${convertid}">

                                        <h2>${item.product_name}</h2>
                                        <p>${Math.round((item.product.product_deals_count / item.product.unit)*100)==100?'Triggered on '+date_formate(item.triggered_date):'Expires on '+date_formate(item.product.expiry_date)}</p>
                                        <div class="deal-range-wrap">
                                        <meter id="disk_d" value="${(item.product.product_deals_count / item.product.unit)}">${Math.round((item.product.product_deals_count / item.product.unit)*100)}%</meter>
                                            <span>${Math.round((item.product.product_deals_count / item.product.unit)*100)}%</span>

                                        </div>
                                    </a>
                                </div>
                            </div>
                        </td>
                        <td><h3>${item.qty} Item</h3><h3>${!item.currency_symbol||item.currency_symbol=='USD'?'$':item.currency_symbol} ${item.selling_price}/unit
                            <br>
                                ${item.transport_cost
                                ? `<span>Transport Cost : ${item.currency_symbol ?? ''} ${parseFloat(item.transport_cost).toFixed(2)}</span>`
                                : ''}

                                <br>
                                ${item.insurance_cost
                                ? `<span>Insurance Cost : ${item.currency_symbol ?? ''} ${parseFloat(item.insurance_cost).toFixed(2)}</span>`
                                : ''}

                        </h3></td>
                        <td><h4>
                                        Payment Type : Triggered  <br>`;
                        // item.is_paid == 1 ?
                        //     compeated += `<a href="javascript:void(0);" data-toggle="modal"class="ratting-form" id="${item.broker_id}" data-target="#rating-popup"  data-dismiss="modal">
                        //                         Rate this Deal
                        //                         <ul>
                        //                             <li ><i class="far fa-star"></i></li>
                        //                             <li ><i class="far fa-star "></i></li>
                        //                             <li ><i class="far fa-star "></i></li>
                        //                             <li ><i class="far fa-star "></i></li>
                        //                             <li ><i class="far fa-star "></i></li>
                        //                         </ul>
                        //                     </a>`

                        //     :
                        //     ''

                        if (item.is_paid == 1) {
                            if (item.broker && item.broker.ratings.length > 0) {
                                // Display broker's existing ratings as stars
                                compeated += `<p class="mb-0"><a href="javascript:void(0);" data-toggle="modal" class="ratting-form"  id="${item.broker_id}" data-target="#rating-popup" data-dismiss="modal" style="color: #055f83; text-decoration: underline !important;">
                                                Rate broker</a> <br>
                                                <b>Broker Ratings:</b> <ul class="rating-stars" style="display: flex; list-style: none;">`;

                                //     compeated += `<li><i class="fas fa-star"></i> ${item.broker.ratings[i].broker_rating}</li>`; // Display each rating
                                // }

                                item.broker.ratings.forEach(rating => {
                                    let authUserId = '{{auth_user()->id}}';
                                    let ratingUserId = rating.user_id;
                                    if (authUserId == ratingUserId) {
                                        for (let i = 0; i < rating.broker_rating; i++) {
                                            compeated += `<li style="list-style: none"><i class="fas fa-star"></i></li>`;
                                        }
                                        for (let i = 0; i < 5 - rating.broker_rating; i++) {
                                            compeated += `<li style="list-style: none"><i class="far fa-star"></i></li>`;
                                        }
                                    }
                                });

                                compeated += `</ul></p>`;
                            } else {
                                // If no rating exists, allow user to rate
                                compeated += `<p class="mb-0"><a href="javascript:void(0);" data-toggle="modal" class="ratting-form" id="${item.broker_id}" data-target="#rating-popup" data-dismiss="modal" style="color: #055f83; text-decoration: underline !important;">Rate broker</a>
                                                <ul class="rating-stars" style="display: flex; list-style: none;">
                                                    <li><i class="far fa-star"></i></li>
                                                    <li><i class="far fa-star"></i></li>
                                                    <li><i class="far fa-star"></i></li>
                                                    <li><i class="far fa-star"></i></li>
                                                    <li><i class="far fa-star"></i></li>
                                                </ul></p>`;
                            }
                        }

                        compeated += `</h4>
                                        <p class="mb-1"><b>Delivery Status:</b>
                                        `
                        if (item.parcel_status == 'delivered') {
                            compeated += `<a href="${'/broker/upload/images/'+item.delivery_invoice}" target="_blank" title="click to show delivery invoice" class="badge badge-secondary"> ${item.parcel_status}</a>`;
                        } else {
                            compeated += ` ${item.parcel_status}`;
                        }
                        compeated += `
                                         </p>
                                        <p class="mb-0"><b>Tracking No:</b> ${item.tracking_no??'--'}</p>
                                        </td>
                                        </td>

                    </tr>`;
                    });
                    $('#compleated_deals').html(compeated);
                    // toastr.success('success');
                } else {
                    $.each(res.errors, function(field_name, error) {
                        toastr.error(error);
                        // $(document).find('[name='+field_name+']').after('<span class="text-strong text-danger">' +error+ '</span>')

                    });
                }
            },
            error: function(result) {
                alert(result);
            }
        });
    })
</script>



<script>
    // onload fetch products==============

    function date_formate(date)



    {

        var today = new Date(date);



        var month = today.toLocaleString('default', {

            month: 'short'

        });



        var date = today.getDate()



        return month + ' ' + date;



    };



    $(document).on('click', '.ratting-form', function() {

        var id = $(this).attr('id');



        $('#iddd').val(id);



    })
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
</script>


<script>
    function cancel_the_deal(order_item_id) {

        $('#deal_reject_pop').modal('show');
        $('#order_item_id').val(order_item_id);

    }

    $('#deal_reject_form').submit(function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        // Show the loader when the user confirms
        $('.loading').show();
        $.ajax({
            // cache: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: '{{route("user.cancel_self_deal")}}',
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
            },
            complete: function() {
                // Hide the loader after request is complete
                $('.loading').hide();
            }
        });



    });


    $(document).on("click", ".ratting-form", function() {
        $("textarea[name='des']").val('');
        $("#rating2-none").prop("checked", true);
        var brokerId = $(this).attr("id");
        console.log("brokerId", brokerId);
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            // cache: false,
            url: '{{route("broker.rating")}}',
            type: 'POST',
            dataType: 'json',
            data: {
                broker_id: brokerId
            },
            success: function(res) {
                // console.log('responce1234', res);
                console.log("rating::-", res.rating_data.broker_rating);
                console.log("description::-", res.rating_data.des);

                var ratingValue = res.rating_data.broker_rating;
                if (ratingValue >= 1 && ratingValue <= 5) {
                    $("#rating2-" + ratingValue).prop("checked", true);
                } else {
                    $("#rating2-none").prop("checked", true);
                }

                $("textarea[name='des']").val(res.rating_data.des);

            },
            error: function(result) {
                alert(result);
            }
        });
    });
</script>



@endsection
