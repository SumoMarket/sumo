<span id="hidden_field">

    @csrf



</span>

<label for="">

    <input type="text" name="name" id="delivery_user_name" placeholder="Full Name*" value="{{$delivery_address->full_name}}">

</label>

<label for="">

    <input type="text" name="mobile" id="delivery_user_mobile" placeholder="Mobile Number 12" value="{{$delivery_address->mobile}}">

</label>

<textarea placeholder="Address (Area and Street)*" name="address" id="delivery_user_address" value="{{$delivery_address->address}}"></textarea>

<label for="">

    <input type="text" name="address_1" id="delivery_user_address_1" placeholder="Suite / Apt #" value="{{$delivery_address->suite}}">

</label>

<label for="" class="border-0">

    <!-- <input type="text" name="country" id="country" placeholder="Country*"> -->

    <select name="country" id="country" onchange="getState(this)">

        <option value="">Country*</option>



        @forelse ($countries as $country)

        <option value="{{$country->id}}" {{$delivery_address->country->id == $country->id ?'selected':'' }}> {{$country->name}}</option>

        @empty



        @endforelse

    </select>

</label>

<label for="" class="border-0">

    <select name="state" id="state">

        <option value="">State*</option>



        <!-- <option value="1">California</option>

        <option value="2">Florida</option> -->

    </select>

</label>

<label for="">

    <input type="text" name="city" id="city" placeholder="City*" value="{{$delivery_address->city}}">

</label>

<label for="">

    <input type="text" name="zip_cide" id="zip_code" placeholder="ZIP Code*" value="{{$delivery_address->zip_cide}}">

</label>

<label for="">

    <input type="text" name="address_nick_name" id="address_nick_name" placeholder="Address Nickname" value="{{$delivery_address->address_nick_name}}">

</label>

<input type="submit" onclick="return CheckValidationForQuery()" value="Continue">

<!-- <button type="submit" onclick="return CheckValidationForQuery()" >Continue</button> -->