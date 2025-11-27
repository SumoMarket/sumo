<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
  <head>
    <meta http-equiv="Content-Type"content="text/html; charset=utf-8"/>
    <meta name="viewport"content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, user-scalable=no">
    <title>How Sumo Works | SUMO</title>
    @include('frontend.include.head')

  </head>


  <body>
    <!-- Header-Section -->
    @include('frontend/include.header')
    <!-- Header-Section -->
    <!-- Main-Section -->
    <main>


      <!-- Page-Section -->


      <div class="terms-page how-sumo-works">


        <div class="container">


          <div class="row justify-content-center">


            <div class="col-lg-12">


              <div class="heading-in">


                <h2><b>{{$data->title??''}}</b></h2>


                {!!'<pre style="text-align: left; line-height: 28px;">'.$data->description.'</pre>' ?? ''!!}
        

              </div>


            </div>


            <div class="col-lg-12">


              <div class="terms-in">


                <h2 class="text-center">For Buyers</h2>

              </div>
            </div>
            <div class="col-lg-12">

              <div class="steps-inner">

                @forelse ($buyer as $key=>$b)
                <div class="step-box">
                  <h1>{{$b->title??''}}</h1>
                  <div class="step-img"><img src="{{asset(!empty($b->image)?'admin/banner-image/'.$b->image:'frontend/images/steps/'.$key.'.png')}}" alt=""></div>
                  <p>{{$b->description??''}}</p>
                </div>
                @empty
                @endforelse

              </div>


            </div>


            <div class="col-lg-12">


              <div class="terms-in">


                <h2 class="text-center">For Brokers</h2>


              </div>


            </div>


            <div class="col-lg-12">


              <div class="steps-inner">


              @forelse ($broker as $key=>$b)


                <div class="step-box">


                  <h1>{{$b->title??''}}</h1>


                  <div class="step-img"><img src="{{asset(!empty($b->image)?'admin/banner-image/'.$b->image:'frontend/images/steps/'.$key.'.png')}}" alt=""></div>


                  <p>{{$b->description??''}}</p>


                </div>


                @empty


                  


                @endforelse


                <!-- <div class="step-box">


                  <h1>Step 1</h1>


                  <div class="step-img"><img src="frontend/images/steps/5.png" alt=""></div>


                  <p>Register yourself as a Broker</p>


                </div>


                <div class="step-box">


                  <h1>Step 2</h1>


                  <div class="step-img"><img src="frontend/images/steps/6.png" alt=""></div>


                  <p>Create Deal</p>


                </div>


                <div class="step-box">


                  <h1>Step 3</h1>


                  <div class="step-img"><img src="frontend/images/steps/7.png" alt=""></div>


                  <p>Receive Payment</p>


                </div>


                <div class="step-box">


                  <h1>Step 4</h1>


                  <div class="step-img"><img src="frontend/images/steps/8.png" alt=""></div>


                  <p>Product Delivery</p>


                </div> -->


              </div>


            </div>


          </div>


        </div>


      </div>


      <!-- Page-Section -->


    </main>


    <!-- Main-Section -->


    <!-- Footer-Section -->


 


    <!-- Footer-Section -->


    @include('frontend/include.footer')


  </body>


</html>