@extends('user.layouts.app')
@section('metas')
    <title>Delivery Address</title>
@endsection
@section('containt')

<main>

    <div class="broker-wrap transactions-wrap">

        <div class="profile-inner">

            <h1>Delivery Addresses</h1>

        </div>

        <div class="add-address-btn">
            <a href="javascript:void(0);" data-toggle="modal" data-target="#delivery-address" data-dismiss="modal"><i class="fal fa-plus-circle"></i> ADD A NEW ADDRESS</a>
        </div>

        <div class="address-table">

            <table>

                <!-- 1 -->

                @forelse ($delivery_address as $address)

                <tr>

                    <td>

                        <div class="description-in">

                            <div class="description-in-text">

                                <h2>{{$address->address_nick_name}}</h2>

                                <h1>{{$address->full_name}}</h1>

                                <p>{{$address->mobile}}</p>

                                <p>{{$address->address}}</p>

                            </div>

                        </div>

                    </td>

                    <td>

                        <div class="address-right">

                            <h1><img src="images/dot.png" alt=""></h1>
                            <!-- <a href="javascript:void(0);" class="edit-addressss" data-toggle="modal" id="{{$address->id}}" data-target="#delivery-addresss" data-dismiss="modal"> Edit</a> -->

                            <div class="edit-box">

                                <ul>

                                    <!-- <li><a href="{{--routte('user.edit_address',['id'=>$address->id])--}}">Edit</a></li> -->

                                    <li>
                                    <a href="javascript:void(0);" class="edit-addressss" data-toggle="modal" id="{{$address->id}}" data-target="#delivery-addresss" data-dismiss="modal"> Edit</a>

                                    </li>
                                    <li><a href="{{route('user.deliver_add_delete',['id'=>$address->id])}}" onclick="return conform('Are You Sure...!')">Delete</a></li>

                                </ul>

                            </div>

                        </div>

                    </td>

                </tr>

                @empty



                @endforelse


                {{--

                <tr>

                    <td>

                        <div class="description-in">

                            <div class="description-in-text">

                                <h2>Home</h2>

                                <h1>Monica Galler</h1>

                                <p>+1 (XXX) XXX-XXXX</p>

                                <p>495 Grove Street,Apartment #20,New York, NY 10014</p>

                            </div>

                        </div>

                    </td>

                    <td>

                        <div class="address-right">

                            <h1><img src="images/dot.png" alt=""></h1>

                            <div class="edit-box">

                                <ul>

                                    <li><a href="#">Edit</a></li>

                                    <li><a href="#">Delete</a></li>

                                </ul>

                            </div>

                        </div>

                    </td>

                </tr>

                <!-- 1 -->

                <tr>

                    <td>

                        <div class="description-in">

                            <div class="description-in-text">

                                <h2>Home</h2>

                                <h1>Monica Galler</h1>

                                <p>+1 (XXX) XXX-XXXX</p>

                                <p>495 Grove Street,Apartment #20,New York, NY 10014</p>

                            </div>

                        </div>

                    </td>

                    <td>

                        <div class="address-right">

                            <h1><img src="images/dot.png" alt=""></h1>

                            <div class="edit-box">

                                <ul>

                                    <li><a href="#">Edit</a></li>

                                    <li><a href="#">Delete</a></li>

                                </ul>

                            </div>

                        </div>

                    </td>

                </tr>

                <!-- 1 -->

                <tr>

                    <td>

                        <div class="description-in">

                            <div class="description-in-text">

                                <h2>Home</h2>

                                <h1>Monica Galler</h1>

                                <p>+1 (XXX) XXX-XXXX</p>

                                <p>495 Grove Street,Apartment #20,New York, NY 10014</p>

                            </div>

                        </div>

                    </td>

                    <td>

                        <div class="address-right">

                            <h1><img src="images/dot.png" alt=""></h1>

                            <div class="edit-box">

                                <ul>

                                    <li><a href="#">Edit</a></li>

                                    <li><a href="#">Delete</a></li>

                                </ul>

                            </div>

                        </div>

                    </td>

                </tr>

                <!-- 1 -->

                <tr>

                    <td>

                        <div class="description-in">

                            <div class="description-in-text">

                                <h2>Home</h2>

                                <h1>Monica Galler</h1>

                                <p>+1 (XXX) XXX-XXXX</p>

                                <p>495 Grove Street,Apartment #20,New York, NY 10014</p>

                            </div>

                        </div>

                    </td>

                    <td>

                        <div class="address-right">

                            <h1><img src="images/dot.png" alt=""></h1>

                            <div class="edit-box">

                                <ul>

                                    <li><a href="#">Edit</a></li>

                                    <li><a href="#">Delete</a></li>

                                </ul>

                            </div>

                        </div>

                    </td>

                </tr>

                <!-- 1 -->

                <tr>

                    <td>

                        <div class="description-in">

                            <div class="description-in-text">

                                <h2>Home</h2>

                                <h1>Monica Galler</h1>

                                <p>+1 (XXX) XXX-XXXX</p>

                                <p>495 Grove Street,Apartment #20,New York, NY 10014</p>

                            </div>

                        </div>

                    </td>

                    <td>

                        <div class="address-right">

                            <h1><img src="images/dot.png" alt=""></h1>

                            <div class="edit-box">

                                <ul>

                                    <li><a href="#">Edit</a></li>

                                    <li><a href="#">Delete</a></li>

                                </ul>

                            </div>

                        </div>

                    </td>

                </tr>--}}



            </table>

        </div>

    </div>

</main>



<div class="modal fade add-address" id="delivery-address" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">

    <div class="modal-dialog modal-dialog-edit" role="document">

        <div class="modal-content clearfix">

            <div class="modal-heading">

                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

                    <span aria-hidden="true">×</span>

                </button>

                <h1>Add New Delivery Address</h1>

            </div>

            <div class="modal-body">

                <div class="edit-in">

                    <form id="address_create_form">

                        @csrf

                        <input class="edit-in_txt-2 w-49" type="text" name="name" id="delivery_user_name" placeholder="Full Name">

                        <input class="edit-in_txt-2 w-49" type="text" name="mobile" id="delivery_user_mobile" placeholder="Mobile Number">

                        <input class="edit-in_txt-2" type="text" name="address" id="delivery_user_address" placeholder="Address (Area & Street)">

                        <input class="edit-in_txt-2 w-49" type="text" name="address_1" id="delivery_user_address_1" placeholder="Suit / Apt #">

                        <!-- <input class="edit-in_txt-2 w-49" type="text"  placeholder="Country"> -->

                        <select class="edit-in_txt-2 w-49" name="country" id="country" onchange="getState(this)">

                            <option value="">Country*</option>



                            @forelse ($countries as $country)

                            <option value="{{$country->id}}"> {{$country->name}}</option>

                            @empty



                            @endforelse

                        </select>

                        <!-- <input class="edit-in_txt-2 w-49" type="text" placeholder="State"> -->

                        <select class="edit-in_txt-2 w-49" name="state" id="state">

                            <option value="">State*</option>



                            <!-- <option value="1">California</option>

                                <option value="2">Florida</option> -->

                        </select>

                        <input class="edit-in_txt-2 w-49" type="text" name="city" id="city" placeholder="City*">

                        <input class="edit-in_txt-2 w-49" type="text" name="zip_cide" id="zip_code" placeholder="Zip Code*">

                        <input class="edit-in_txt-2 w-49" type="text" name="address_nick_name" id="address_nick_name" placeholder="Address Nickname">

                        <textarea class="edit-in-textarea" name="billing_note" placeholder="Billing Notes"></textarea>

                        <input class="login-btn edit-in_btn" type="submit" onclick="return CheckValidationForQuery()" value="Submit">

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>



<div class="modal fade add-address" id="edi_delivery-address" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">

    <div class="modal-dialog modal-dialog-edit" role="document">

        <div class="modal-content clearfix">

            <div class="modal-heading">

                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

                    <span aria-hidden="true">×</span>

                </button>

                <h1>Add New Billing Address</h1>

            </div>

            <div class="modal-body">

                <div class="edit-in">

                    <form>

                        <input class="edit-in_txt-2 w-49" type="text" placeholder="Full Name">

                        <input class="edit-in_txt-2 w-49" type="text" placeholder="Mobile Number">

                        <input class="edit-in_txt-2" type="text" placeholder="Address (Area & Street)">

                        <input class="edit-in_txt-2 w-49" type="text" placeholder="Suit / Apt #">

                        <input class="edit-in_txt-2 w-49" type="text" placeholder="Country">

                        <input class="edit-in_txt-2 w-49" type="text" placeholder="State">

                        <input class="edit-in_txt-2 w-49" type="text" placeholder="City">

                        <input class="edit-in_txt-2 w-49" type="text" placeholder="Zip Code">

                        <input class="edit-in_txt-2 w-49" type="text" placeholder="Address Nickname">

                        <textarea class="edit-in-textarea" placeholder="Billing Notes"></textarea>

                        <input class="login-btn edit-in_btn" type="submit" value="Submit">

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- start editaddress -->

<div class="modal fade add-address" id="delivery-addresss" tabindex="-1" role="dialog" aria-labelledby="myModalLabell">

    <div class="modal-dialog modal-dialog-edit" role="document">

        <div class="modal-content clearfix">

            <div class="modal-heading">

                <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">

                    <span aria-hidden="true">×</span>

                </button>

                <h1>Update Delivery Address</h1>

            </div>

            <div class="modal-body">
                <div class="edit-in">
                    <form action="{{url('user/update_delivery_address')}}" method="post">
                        @csrf
                        <input class="edit-in_txt-2 w-49" type="text" name="name" id="delivery_user_name_value" placeholder="Full Name">
                        <input class="edit-in_txt-2 w-49" type="text" name="mobile" id="delivery_user_mobile_value" placeholder="Mobile Number">
                        <input class="edit-in_txt-2" type="text" name="address" id="delivery_user_address_value" placeholder="Address (Area & Street)">
                        <input class="edit-in_txt-2 w-49" type="text" name="address_1" id="delivery_user_address_value_suite" placeholder="Suit / Apt #">
                        <!-- <input class="edit-in_txt-2 w-49" type="text"  placeholder="Country"> -->
                        <input type="hidden" id="address_id" name="id">
                        <select class="edit-in_txt-2 w-49" name="country" id="country_id" onchange="getStatedata(this)">
                            <option value="">Country*</option>
                            @forelse ($countries as $country)
                            <option value="{{$country->id}}"> {{$country->name}}</option>
                            @empty
                            @endforelse

                        </select>
                        <!-- <input class="edit-in_txt-2 w-49" type="text" placeholder="State"> -->
                        <select class="edit-in_txt-2 w-49" name="state" id="state_id">
                            <option value="">State*</option>
                            <!-- <option value="1">California</option>
                            <option value="2">Florida</option> -->
                        </select>
                        <input class="edit-in_txt-2 w-49" type="text" name="city" id="city_value" placeholder="City*">
                        <input class="edit-in_txt-2 w-49" type="text" name="zip_cide" id="zip_code_value" placeholder="Zip Code*">
                        <input class="edit-in_txt-2 w-49" type="text" name="address_nick_name" id="address_nick_name_value" placeholder="Address Nickname">
                        <textarea class="edit-in-textarea" name="billing_note" id="billing_note_value" placeholder="Billing Notes"></textarea>
                        <input class="login-btn edit-in_btn" type="submit"  value="Submit">

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- end dit address -->




<script>
    $(document).ready(function() {

        // toastr.success('sdfgfdgfd');

        $('.loading').hide()

    })
</script>

<script>
    $('#address_create_form').submit(function(e) {

        e.preventDefault();

        console.log('sdfhsgdh');

    })
</script>

<script>
    function CheckValidationForQuery() {

        // debugger;

        var msg = "";

        msg += CheckQueryName();

        msg += CheckQuerymobile();

        msg += CheckQueryAddress();

        msg += CheckQueryCountry();

        msg += CheckQueryState();

        msg += CheckQueryCity();

        msg += CheckQueryZipCode();

        msg += CheckQueryAddressNikName();

        // msg += CheckQueryPaymentTerms();

        // msg += CheckQueryDescription();

        // msg += CheckQueryAdditionalInfo();



        if (msg != "") {

            toastr.error(msg);

            return false;

        } else {

            return true;

        }

    };



    function CheckQueryName() {

        let name = document.getElementById('delivery_user_name').value;

        var reg = /^[A-z ]+$/

        if (name == "") {

            return "Enter the Name!<br/>";

        } else if (reg.test(name)) {

            return "";

        } else {

            return "Please Enter the valid Name with Character !<br/>";

        }

    }

    function CheckQuerymobile() {

        let name = document.getElementById('delivery_user_mobile').value;

        var reg = /^[0-9]*$/

        if (name == "") {

            return "Enter the Mobile No.!<br/>";

        } else if (reg.test(name)) {

            return "";

        } else {

            return "Please Enter the valid Mobile number!\n";

        }

    }

    function CheckQueryAddress() {

        let name = document.getElementById('delivery_user_address').value;

        if (name == "") {

            return "Enter the Address!<br/>";

        }

        // else if (reg.test(name)) {

        //     return "";

        // }
        else {

            return "";

        }

    }

    function CheckQueryCountry() {

        let name = document.getElementById('country').value;

        if (name == "") {

            return "Select the country!<br/>";

        }

        // else if (reg.test(name)) {

        //     return "";

        // }
        else {

            return "";

        }

    }

    function CheckQueryState() {

        let name = document.getElementById('state').value;

        if (name == "") {

            return "Select the state!<br/>";

        }

        // else if (reg.test(name)) {

        //     return "";

        // }
        else {

            return "";

        }

    }

    function CheckQueryCity() {

        let name = document.getElementById('city').value;

        if (name == "") {

            return "Enter the City!<br/>";

        }

        // else if (reg.test(name)) {

        //     return "";

        // }
        else {

            return "";

        }

    }

    function CheckQueryZipCode() {

        let name = document.getElementById('zip_code').value;

        if (name == "") {

            return "Enter the Zip Code!<br/>";

        }

        // else if (reg.test(name)) {

        //     return "";

        // }
        else {

            return "";

        }

    }

    function CheckQueryAddressNikName() {

        let name = document.getElementById('address_nick_name').value;

        if (name == "") {

            return "Enter the Address NickName!<br/>";

        }

        // else if (reg.test(name)) {

        //     return "";

        // }
        else {

            return "";

        }

    }



    $("#address_create_form").submit(function(e) {

        e.preventDefault();

        let formData = new FormData(this);

        // console.log(formData));

        $.ajax({

            // cache: false,

            url: '{{route("storeUserAddress")}}',

            type: 'POST',

            dataType: 'json',

            data: formData, //form.serialize()

            processData: false,

            contentType: false,

            success: function(res) {

                console.log('res', res);

                if (res.status == 200)

                {

                    //   window.location = '/billing-address-price-details';

                    toastr.success('success..!')

                    $('#delivery-address').modal('hide');

                    setTimeout(location.reload(), 2000);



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



    });
</script>

<script>
    function getState(e)

    {

        let country_id = e.value;



        $.ajax({

            // cache: false,

            url: `/getState/${country_id}`,

            type: 'get',

            dataType: 'json',

            // data: fd,//form.serialize()

            processData: false,

            contentType: false,

            success: function(res) {

                console.log('res', res);

                var option = '<option value="">State*</option>'

                if (res.status == 200)

                {
                    res.data.map((item, index) => {
                        option += `<option value="${item.id}">${item.name}</value>`;
                    });
                    $('#state').html(option);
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
    function getStatedata(e)

    {

        let country_id = e.value;



        $.ajax({

            // cache: false,

            url: `/getState/${country_id}`,

            type: 'get',

            dataType: 'json',

            // data: fd,//form.serialize()
            processData: false,
            contentType: false,
            success: function(res) {
                console.log('res', res);
                var option = '<option value="">State*</option>'
                if (res.status == 200)

                {
                    res.data.map((item, index) => {
                        option += `<option value="${item.id}">${item.name}</value>`;
                    });
                    $('#state_id').html(option);
                } else {
                   // $('#state_id').html(option);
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
    $('.edit-addressss').click(function() {
        var id = $(this).attr('id');
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: 'POST',
            url: "/user/edit_address_data",
            data: {
                id: id
            },
            dataType: "json",
            success: function(response) {
                if (response) {
                    $('#address_id').val(response.id);
                    $('#delivery_user_name_value').val(response.full_name);
                    $('#delivery_user_mobile_value').val(response.mobile);
                    $('#delivery_user_address_value').val(response.address);
                    $('#country_id').val(response.country_id);
                    $('#delivery_user_address_value_suite').val(response.suite);
                    $('#state_id').val(response.state.name);
                    $('#zip_code_value').val(response.zip_cide);
                    $('#city_value').val(response.city);
                    $('#address_nick_name_value').val(response.address_nick_name);
                    $('#billing_note_value').val(response.billing_note);
                    $('#state_id').append(`<option value="${response.state.id}" selected>${response.state.name}</option>`);
              
                } else {
                    console.log('Error')
                }

            }
        });

    });
</script>










@endsection