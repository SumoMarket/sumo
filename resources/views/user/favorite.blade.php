@extends('user.layouts.app')
@section('metas')
<title>Favorite</title>

@endsection
@section('containt')

@php
use Illuminate\Support\Facades\DB;
@endphp
<main>
    <div class="broker-wrap transactions-wrap">
        <div class="profile-inner">
            <h1>Favorites</h1>
        </div>
        <div class="notifications-table favorites-table">
            <div class="table-responsive">
                <table>
                    @forelse ($favorites as $favorite)
                    @if (!empty($favorite->product))
                    <tr>
                        <td>
                            <div class="description-in">
                                <div class="description-in-image">
                                    <i class="fas fa-heart"></i>
                                    <img src="{{asset($favorite->product->product_image ? 'broker/upload/images/'.$favorite->product->product_image : '/images/deals/1.png')}}" alt="">
                                </div>
                                <div class="description-in-text">
                                    <h1>{{ $favorite->product->product_name ?? ''}}</h1>
                                    <p>{{ substr($favorite->product->product_description,0,90) ?? ''}}..</p>
                                    <ul>
                                        @php
                                        $totalsumrating= DB::table('tbl_broker_rating')
                                        ->where('broker_id', $favorite->product->broker_id)->sum('broker_rating');
                                        $totalcountrating= DB::table('tbl_broker_rating')
                                        ->where('broker_id', $favorite->product->broker_id)->count('broker_rating');
                                        if(!empty($totalsumrating && !empty($totalcountrating))){
                                        $rattingaverage=round($totalsumrating/$totalcountrating);
                                        }else{
                                        $rattingaverage="";
                                        }
                                        @endphp
                                        <ul>
                                            @for ($x = 1; $x <=$rattingaverage; $x++) <li><i class="fas fa-star"></i></li>

                                                @endfor
                                        </ul>
                                        <div class="summary-inner-bottom">
                                            <div class="summary-inner-bottom-number">
                                                <div class="input-group-button">
                                                    <button type="button" class="button hollow circle" data-quantity="minus" data-field="quantity">
                                                        <i class="fal fa-minus"></i>
                                                    </button>
                                                </div>
                                                <input class="input-group-field" type="number" id="quantity" name="quantity" value="1" min="1" oninput="set_quantity('{{$favorite->product->id}}}')">
                                                <div class="input-group-button">
                                                    <button type="button" class="button hollow circle" data-quantity="plus" data-field="quantity" onclick="increase_qty('{{$favorite->product->id}}')">
                                                        <i class="fal fa-plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <h3>1 Item</h3>
                            <h3>$ {{ number_format($favorite->product->selling_price_usd ?? 0, 2) }}</h3>
                        </td>
                        <td>
                            <div class="favorites-btn" style="width: 300px;">
                                @if($favorite->product->product_deals_count >= $favorite->product->unit || $favorite->product->expiry_date <= date('Y-m-d')) <a href="javascript:void(0)" style="background:#ccc"> Deal Closed</a>
                                    @else
                                    <a href="javascript:void(0)" onclick="JoinTheDeal('{{base64_encode($favorite->product->id)}}')">Join the Deals</a>
                                    @endif
                                    <a href="javascript:void(0)" onclick="RemoveTheDealFavorite('{{$favorite->product->id}}')">Remove</a>
                            </div>
                        </td>
                    </tr>
                    @endif
                    @empty
                    @endforelse
                </table>
            </div>
        </div>
    </div>
</main>
<script>
    function set_quantity() {
        let qty = $('#quantity').val()
        if (!qty || qty == 0) {
            $('#quantity').val(1)
        }
        $('#cart_counter').html(localStorage.getItem('cart_count'));
    }

    function JoinTheDeal(id) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        let pid = atob(id);
        let qty = $('#quantity').val()
        $.ajax({
            // cache: false,
            url: '{{route("join_the_deal")}}',
            type: 'POST',
            dataType: 'json',
            data: JSON.stringify({
                pid,
                qty
            }), //formData,//form.serialize()
            processData: false,
            contentType: "application/json; charset=utf-8",
            success: function(res) {
                console.log('res', res);
                if (res.status == 200) {
                    window.location.href = '/login-price-details';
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
    RemoveTheDealFavorite = (pid) => {
        $.ajax({
            url: `/remove_to_favorite/${pid}`,
            type: "get",
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.status == 200) {
                    toastr.success(response.msg);
                    setTimeout(location.reload(), 5000);
                }
            }
        });
    }
</script>
<script>
    $(document).ready(function() {});
</script>
<script>
    $(document).ready(function() {
        $('.loading').hide()
    })
</script>



<script>
    function increase_qty(id) {
        // console.log('gggggggggggg');
        let pid = id;
        let qty = $('#quantity').val();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            // cache: false,

            url: '{{route("deal_qty_check")}}',
            type: 'POST',
            dataType: 'json',
            data: JSON.stringify({
                pid,
                qty
            }), //formData,//form.serialize()
            processData: false,
            contentType: "application/json; charset=utf-8",
            success: function(res) {
                console.log('res', res);
                if (res.status == 200) {
                    $('#quantity').val(parseInt(qty) + 1);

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



    function set_quantity(id) {

        // console.log(id);
        let pid = id;
        let qty = $('#quantity').val()


        if (!qty || qty == 0) {
            $('#quantity').val(1)
        }

        $('#cart_counter').html(localStorage.getItem('cart_count'));
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            // cache: false,
            url: '{{route("deal_qty_check")}}',
            type: 'POST',
            dataType: 'json',
            data: JSON.stringify({
                pid,
                qty
            }), //formData,//form.serialize()
            processData: false,
            contentType: "application/json; charset=utf-8",
            success: function(res) {
                console.log('res', res);
                if (res.status == 200) {
                    $('#quantity').val(parseInt(qty));

                } else {
                    $('#quantity').val(1)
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

@endsection