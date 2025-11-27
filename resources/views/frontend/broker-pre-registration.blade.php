@extends('frontend.layouts.app')
@section('content')
    <div class="container">
        <div class="mt-5 mb-5">
            <h2>Broker Pre-Registration</h2>
            <div class="card" style="padding: 35px;">
                <div class="row">
                    <div class="text-center col-6">
                        <img src="broker/images/SUMO_Insta_FB-Post 4.png" alt="Broker Pre-Registration Image" class="img-fluid">
                        <p class="mt-2">*Terms and conditions apply. Delivery only within Dubai.</p>
                    </div>
                    <div class="col-6">
                        <form action="{{ url('/broker-pre-registration') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label">Name *</label>
                                <input type="text" name="name" class="form-control" {{-- required --}}>
                            </div>
                            <div class="mb-3">
                                <label for="surname" class="form-label">Surname *</label>
                                <input type="text" name="surname" class="form-control" {{-- required --}}>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" name="email" class="form-control" {{-- required --}}>
                            </div>
                            <div class="mb-3">
                                <label for="cellphone" class="form-label">Cellphone *</label>
                                <input type="text" name="cellphone" class="form-control" {{-- required --}}>
                            </div>
                            <div class="mb-3">
                                <label for="products_services" class="form-label">Proposed Type of Products / Services *</label>
                                <textarea name="products_services" class="form-control" {{-- required --}}></textarea>
                            </div>
                            <div class="form-check mb-3">
                                <input type="checkbox" name="notify" value="0" class="form-check-input">
                                <label class="form-check-label">I want to be notified about the next Broker School</label>
                            </div>
                            <button type="submit" class="btn btn-primary" id="submit-data">Submit</button>
                        </form>
                    </div>
                </div>
                <div class="mt-4 text-center">
                    Follow us on Instagram:
                    <p><a href="https://www.instagram.com/sumo.market.official/" target="_blank" class=""><i class="fab fa-instagram" style="font-size: 30px; color: #055f83;"></i></a></p>
                </div>
            </div>
        </div>
    </div>
    <script>
        $('#submit-data').on('click', function() {
            $('.loading').show();
		});
    </script>
@endsection
