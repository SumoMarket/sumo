            @php

			$user = auth_user();

			$notification= DB::table('tbl_user_notifications')->where('user_id', $user->id)->where('is_read', 0)->get();



			@endphp

			

			<nav>

            	<i class='bx bx-menu'><i class="fal fa-bars"></i></i>
            	<div class="seller-in">
            		@if (session('broker_login_id'))
					<a class="admin-icon-btn" href="{{route('broker_profile')}}">
						<!-- <img src="images/menu-icons/4.png" alt=""> -->
						<img src="images/seller-icon.png" alt="">
						<span class="text">Broker Dashboard</span>
					</a>
				@else
					
					<a href="javascript:void(0);" data-toggle="modal" data-target="#exampleModal" onclick="sell_sumo_modal(`{{session('login_id')}}`)">
						<!-- <img src="images/menu-icons/4.png" alt=""> -->
						<img src="images/seller-icon.png" alt="">
						<span class="text" >Sell on Sumo</span>
					</a>
					
				 @endif
            	</div>
            	<div class="admin-icon">

            		<a href="{{route('user.favorite')}}"><img src="images/favorite.png" alt=""></a>





            		@if(count($notification) > 0)



            		<a href="{{route('user.notification')}}"><img src="{{asset('broker/images/notification.png')}}" alt=""></a>



            		@else

            		<a href="{{route('user.notification')}}"><img src="{{asset('user/images/notification-2.png')}}" alt=""></a>



            		@endif

            	</div>

            </nav>