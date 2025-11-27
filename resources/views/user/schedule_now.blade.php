@extends('user.layouts.app')
@section('metas')
    <title>Schedule Now</title>
@endsection
@section('containt')
<input type="hidden" id="base_url" value="{{config('app.base_url')}}">
<script>
    const base_url = document.getElementById('base_url').value;
</script>
<!-- ADD-BANK-POPUP -->
<!-- Calendly inline widget begin -->
<!--<div class="calendly-inline-widget" data-url="https://calendly.com/sumobunches/5minutes?month=2023-07" style="min-width:320px;height:500px;"></div>-->
<div class="calendly-inline-widget" data-url="https://calendly.com/sumobunches/5minutes" style="min-width:320px;height:500px;"></div>
<script type="text/javascript" src="https://assets.calendly.com/assets/external/widget.js" async></script>
<!-- Calendly inline widget end -->
<!-- ADD-BANK-POPUP -->
<script>
    $(document).ready(function() {
        // toastr.success('sdfgfdgfd');
        $('.loading').hide()

    })
</script>
<script src="//code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/3/jquery.inputmask.bundle.js"></script>
@endsection