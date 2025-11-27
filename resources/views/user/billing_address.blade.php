@extends('user.layouts.app')

@section('metas')
    <title>Billing Address</title>
@endsection
@section('containt')


<main>


    <div class="broker-wrap transactions-wrap">


        <div class="profile-inner">


            <h1>Billing Addresses</h1>


        </div>


        @if(empty($checkout_billing_address))


        <div class="add-address-btn">


            <a href="javascript:void(0);" data-toggle="modal" data-target="#delivery-address-add" data-dismiss="modal"><i class="fal fa-plus-circle"></i> ADD A NEW ADDRESS</a>


        </div>


        @endif


        <div class="address-table">


            <table>


                <!-- 1 -->


                @if(!empty($checkout_billing_address))


                <tr>


                    <td>


                        <div class="description-in">


                            <div class="description-in-text">


                                <h2>{{$checkout_billing_address->address_nick_name}}</h2>


                                <h1>{{$checkout_billing_address->full_name}}</h1>


                                <p>{{$checkout_billing_address->mobile}}</p>


                                <p>{{$checkout_billing_address->address}}</p>


                            </div>


                        </div>


                    </td>


                    <td>


                        <div class="address-right">


                            <h1><img src="images/dot.png" alt=""></h1>


                            <div class="edit-box">


                                <ul>


                                <li><a href="javascript:void(0);" onclick="$('#delivery-address').modal('show')">Edit</a></li>


                                    <li><a href="{{route('user.billing_add_delete',['id'=>$checkout_billing_address->id])}}" onclick="return conform('Are You Sure...!')">Delete</a></li>


                                </ul>


                            </div>


                        </div>


                    </td>


                </tr>


                @endif


                {{--<!-- 1 -->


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





@if(!empty($checkout_billing_address))


    <div class="modal fade add-address" id="delivery-address" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">


        <div class="modal-dialog modal-dialog-edit" role="document">


            <div class="modal-content clearfix">


                <div class="modal-heading">


                    <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close">


                    <span aria-hidden="true">×</span>


                    </button>


                    <h1>Update Billing Address</h1>


                </div>

              
                <div class="modal-body">


                    <div class="edit-in">


                        <form id="billing_address_form">@csrf


                            <input class="edit-in_txt-2 w-49" type="text" placeholder="Full Name" name="name" id="billing_user_name" value="{{$checkout_billing_address->full_name ?? ''}}">


                            <input class="edit-in_txt-2 w-49" type="text" placeholder="Mobile Number"  name="mobile" id="billing_user_mobile"  value="{{$checkout_billing_address->mobile ?? ''}}">


                            <input class="edit-in_txt-2" type="text" placeholder="Address (Area & Street)"  name="address" id="billing_user_address" value="{{$checkout_billing_address->address ?? ''}}">


                            <input class="edit-in_txt-2 w-49" type="text" placeholder="Suit / Apt #" name="address_1" id="billing_user_address_1" value="{{$checkout_billing_address->suite ?? ''}}">


                            <!-- <input type="hidden" name="id" value="{{base64_encode($checkout_billing_address->id)}}"> -->


                            <!-- <input class="edit-in_txt-2 w-49" type="text" placeholder="Country"> -->


                            <select class="edit-in_txt-2 w-49"  name="country" id="country" onchange="getState(this)">


                                <option value="">Country*</option>

                            
                                @forelse ($countries as $country)


                                    <option value="{{$country->id}}" {{!empty($checkout_billing_address->country) && $checkout_billing_address->country->id == $country->id ? 'selected':'' }}> {{$country->name}}</option>


                                @empty

                                @endforelse


                            </select>


                            <!-- <input class="edit-in_txt-2 w-49" type="text" placeholder="State"> -->


                            <select  class="edit-in_txt-2 w-49" name="state" id="state">


                                <!-- <option value="" >State*</option> -->





                                <option value="{{ !empty($checkout_billing_address->state)? !empty($checkout_billing_address->state->id):''}}" selected>{{ !empty($checkout_billing_address->state)?  $checkout_billing_address->state->name:''}}</option>


                                


                                <!-- <option value="1">California</option>


                                <option value="2">Florida</option> -->


                            </select>


                            <input class="edit-in_txt-2 w-49" type="text" placeholder="City"  name="city" id="city" value="{{$checkout_billing_address->city ?? ''}}">


                            <input class="edit-in_txt-2 w-49" type="text" placeholder="Zip Code"  name="zip_cide" id="zip_code" value="{{$checkout_billing_address->zip_cide ?? ''}}">


                            <input class="edit-in_txt-2 w-49" type="text" placeholder="Address Nickname"  name="address_nick_name" id="address_nick_name" value="{{$checkout_billing_address->address_nick_name ?? ''}}">


                            <textarea class="edit-in-textarea" name="billing_note" placeholder="Billing Notes">{{ $checkout_billing_address->billing_note ?? ''}}</textarea>


                            <input class="login-btn edit-in_btn" type="submit" onclick="return CheckValidationForQuery()"  value="Submit">


                        </form>


                    </div>


                </div>


            </div>


        </div>


    </div>


    @else


    


    <div class="modal fade add-address" id="delivery-address-add" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">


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


                    <form id="billing_address_form">@csrf


                            <input class="edit-in_txt-2 w-49" type="text" placeholder="Full Name" name="name" id="billing_user_name" >


                            <input class="edit-in_txt-2 w-49" type="text" placeholder="Mobile Number"  name="mobile" id="billing_user_mobile"  >


                            <input class="edit-in_txt-2" type="text" placeholder="Address (Area & Street)"  name="address" id="billing_user_address" >


                            <input class="edit-in_txt-2 w-49" type="text" placeholder="Suit / Apt #" name="address_1" id="billing_user_address_1" >


                           


                            <!-- <input class="edit-in_txt-2 w-49" type="text" placeholder="Country"> -->


                            <select class="edit-in_txt-2 w-49"  name="country" id="country" onchange="getState(this)">


                                <option value="" selected disabled>Country*</option>


                                @forelse ($countries as $country)


                                    <option value="{{$country->id}}" > {{$country->name}}</option>


                                @empty


                                


                                @endforelse


                            </select>


                            <!-- <input class="edit-in_txt-2 w-49" type="text" placeholder="State"> -->


                            <select  class="edit-in_txt-2 w-49" name="state" id="state">


                                <option value="" >State*</option>


                                <!-- <option value="1">California</option>


                                <option value="2">Florida</option> -->


                            </select>


                            <input class="edit-in_txt-2 w-49" type="text" placeholder="City"  name="city" id="city">


                            <input class="edit-in_txt-2 w-49" type="text" placeholder="Zip Code"  name="zip_cide" id="zip_code" >


                            <input class="edit-in_txt-2 w-49" type="text" placeholder="Address Nickname"  name="address_nick_name" id="address_nick_name" >


                            <textarea class="edit-in-textarea" name="billing_note" placeholder="Billing Notes"></textarea>


                            <input class="login-btn edit-in_btn" type="submit" onclick="return CheckValidationForQuery()"  value="Submit">


                        </form>


                    </div>


                </div>


            </div>


        </div>


    </div>


    @endif








<script>


    $(document).ready(function(){


        // toastr.success('sdfgfdgfd');


        $('.loading').hide()


    })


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


            success: function (res) {


              console.log('res',res);


              var option = '<option value="">State*</option>'


            if(res.status == 200)


            {


              res.data.map((item, index)=>{


                option +=`<option value="${item.id}">${item.name}</value>`;


              });


              $('#state').html(option);





              


            }else{


              $.each(res.errors, function (field_name,error) {


              toastr.error(error);


              });


            }


            },


            error: function (result) {


              alert(result);


            }


          });











    }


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


					}


					else {


						return true;


					}


				};





			function CheckQueryName() {


					let name = document.getElementById('billing_user_name').value;


					var reg = /^[A-z ]+$/


            if (name == "") {


                return "Enter the Name!<br/>";


            }


            else if (reg.test(name)) {


                return "";


            }


            else {


                return "Please Enter the valid Name with Character !<br/>";


            }


				}


			function CheckQuerymobile() {


					let name = document.getElementById('billing_user_mobile').value;


          var reg = /^[0-9]*$/


          if (name == "") {


              return "Enter the Mobile No.!<br/>";


          }


          else if (reg.test(name)) {


              return "";


          }


          else {


              return "Please Enter the valid Mobile number!\n";


          }


				}


			function CheckQueryAddress() {


					let name = document.getElementById('billing_user_address').value;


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





        $("#billing_address_form").submit(function(e){


          e.preventDefault();


          let formData = new FormData(this);


          // console.log(formData));


          $.ajax({


            // cache: false,


            url:'{{route("storeUserBillingAddress")}}',


            type: 'POST',


            dataType: 'json',


            data: formData,//form.serialize()


            processData: false,


            contentType: false,


            success: function (res) {


              console.log('res',res);


            if(res.status == 200)


            {


            toastr.success('success..!')


            $('#delivery-address').modal('hide');


            setTimeout(location.reload(),2000) ;


            }else{


              $.each(res.errors, function (field_name,error) {


              toastr.error(error);


              });


            }


            },


            error: function (result) {


              alert(result);


            }


          });





        });





</script>

















@endsection