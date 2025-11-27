<input type="hidden" id="base_url" value="{{config('app.base_url')}}">

<script>

  const base_url = document.getElementById('base_url').value;

</script>

<section id="sidebar">

	<a href="{{url('banner-management')}}" class="brand">

		<!-- <i class='bx bxs-smile'></i> -->

		<img src="/admin/images/sumo-logo.png" alt="">

		<!-- <span class="text">INaholic</span> -->

	</a>

	<ul class="side-menu">

		<li class="{{  Request::is('banner-management')||Request::is('market-place')?'active':''; }}">

			<a class="dropbtn">

				<img src="/admin/images/menu-icons/icon1.png" alt="">

				<span>Manage Home</span>

				<i class="far fa-angle-down"></i>

			</a>

		</li>

		<div id="myDropdown" class="dropdown-content {{Request::is('banner-management') ||Request::is('market-place') ? 'show':''}}">

			<a href="/banner-management" class="{{ Request::is('banner-management')?'active':''; }}">

				Banner

			</a>

			<a href="/market-place" class="{{ Request::is('market-place')?'active':''; }}">

				Market Place

			</a>

			<div class="clr"></div>

		</div>

		<li class="{{  Request::is('dashboard')?'active':''; }}">

			<a href="/dashboard">

				<img src="/admin/images/menu-icons/icon2.png" alt="">

				<span class="text">Buyer Management</span>

			</a>

		</li>

		<li class="{{  Request::is('broker-management')?'active':''; }}">

			<p>Broker Management</p>

			<a href="/broker-management">

				<img src="/admin/images/menu-icons/icon3.png" alt="">

				<span class="text">Broker Management</span>

			</a>

		</li>

		<li class="{{  Request::is('broker-kyc-detailc') || Request::is('buyer-kyc-detailc')?'active':''; }}">

			<p>KYC Verification</p>

			<a class="dropbtn-2">

				<img src="/admin/images/menu-icons/icon1.png" alt="">

				<span>KYC Verification</span>

				<i class="far fa-angle-down"></i>

			</a>

		</li>

		<div id="myDropdown-2" class="dropdown-content">

			<a href="/broker-kyc-detailc">

				Broker

			</a>

			<!-- <a href="/buyer-kyc-detailc">

				Buyer

			</a> -->

			<div class="clr"></div>

		</div>

		<li class="{{  Request::is('category-management') || Request::is('subcategory-management')?'active':''; }}">

			<p>Categories Mangement</p>

			<a class="dropbtn-3 " >

				<img src="/admin/images/menu-icons/icon4.png" alt="">

				<span>Categories Management</span>

				<i class="far fa-angle-down"></i>

			</a>

		</li>

		<div id="myDropdown-3" class="dropdown-content">

			<a href="/category-management" class="{{  Request::is('category-management')?'active':''; }}">

				Category Managemet

			</a>

			<a href="/subcategory-management" class="{{  Request::is('subcategory-management')?'active':''; }}">

				Sub Category Management

			</a>

			<div class="clr"></div>

		</div>

		<li class="{{Request::is('transaction')?'active':''; }}">

			<p>Transaction Management</p>

			<a href="{{route('admin_transaction')}}"  >

				<img src="/admin/images/menu-icons/icon5.png" alt="">

				<span class="text">Transaction Management</span>

			</a>

		</li>

		<li class="{{Request::is('views-contract')?'active':'';}}">

			<p>Contract Management</p>

			<a href="/views-contract" >

				<img src="/admin/images/menu-icons/icon6.png" alt="">

				<span class="text">Contract Management</span>

			</a>

		</li>

		<li   class="{{Request::is('deal-management')?'active':'';}}">

			<p>Deal Management</p>

			<a href="/deal-management">

				<img src="/admin/images/menu-icons/icon7.png" alt="">

				<span class="text">Deal Management</span>

			</a>

		</li>

		<li class="{{Request::is('report')?'active':'';}}">

			<p>Report Management</p>

			<a href="{{route('admin_report')}}" >

				<img src="/admin/images/menu-icons/icon8.png" alt="">

				<span class="text">Report Management</span>

			</a>

		</li>

		<li class="{{Request::is('resource-management')?'active':'';}}">

			<p>Resource Management</p>

			<a href="/resource-management" >

				<img src="/admin/images/menu-icons/icon9.png" alt="">

				<span class="text">Resource Management</span>

			</a>

		</li>

		<li class="{{Request::is('term-and-condation')?'active':'';}}">

			<p>Terms & Conditions</p>

			<a href="/term-and-condation" >

				<img src="/admin/images/menu-icons/icon10.png" alt="">

				<span class="text">Terms & Conditions</span>

			</a>

		</li>
		<li class="{{Request::is('privicy_policy')?'active':'';}}">

			<p>Privicy & Policy</p>

			<a href="/privicy_policy" >

				<img src="/admin/images/menu-icons/icon10.png" alt="">

				<span class="text">Privacy & Policy</span>

			</a>

		</li>
		<li class="{{Request::is('views-sumo-service')?'active':'';}}">

			<p>Sumo Services</p>

			<a href="/views-sumo-service" >

				<img src="/admin/images/menu-icons/icon11.png" alt="">

				<span class="text">Sumo Services</span>

			</a>

		</li>

		<li  class="{{Request::is('how-sumo-work')?'active':'';}}">

			<p>How Sumo Works</p>

			<a href="/how-sumo-work">

				<img src="/admin/images/menu-icons/icon12.png" alt="">

				<span class="text">How Sumo Works</span>

			</a>

		</li>

		<li class="{{Request::is('faq-category')?'active':'';}}">

			<p>FAQ Category</p>

			<a href="/faq-category" >

				<img src="/admin/images/menu-icons/icon13.png" alt="">

				<span class="text">FAQ Category</span>

			</a>

		</li>

		<li class="{{Request::is('faq-management')?'active':'';}}">

			<p>FAQ Management</p>

			<a href="/faq-management" >

				<img src="/admin/images/menu-icons/icon13.png" alt="">

				<span class="text">FAQ Management</span>

			</a>

		</li>

		<li class="{{Request::is('contact-management')?'active':'';}}">

			<p>Contact Management</p>

			<a href="/contact-management" >

				<img src="/admin/images/menu-icons/icon14.png" alt="">

				<span class="text">Contact Management</span>

			</a>

		</li>

		<li class="{{Request::is('about-management')?'active':'';}}">

			<p>About Management</p>

			<a href="/about-management" >

				<img src="/admin/images/menu-icons/icon15.png" alt="">

				<span class="text">About Management</span>

			</a>

		</li>

	<!--
		<li class="{{Request::is('sumo-rating')?'active':'';}}">

			<p>SUMO Ratings</p>

			<a href="/sumo-rating" >

				<img src="/admin/images/menu-icons/icon17.png" alt="">

				<span class="text">SUMO Ratings</span>

			</a>

		</li> -->

		<li class="{{Request::is('post-management')?'active':'';}}">

			<p>Post Management</p>

			<a href="/post-management" >

				<img src="/admin/images/menu-icons/icon18.png" alt="">

				<span class="text">Post Management</span>

			</a>

		</li>

        <li class="{{Request::is('admin/edit-password')?'active':'';}}">

			<p>Password Management</p>

			<a href="/admin/edit-password" >

				<img src="/admin/images/edit.png" alt="">

				<span class="text">Password Management</span>

			</a>

		</li>



		<li>

			<p>Logout</p>

				<a href="javascript:void();" data-toggle="modal" data-target="#logout-pop">

				<img src="/admin/images/menu-icons/icon16.png" alt="">

				<span class="text">Logout</span>

			</a>

		</li>

	</ul>

</section>





<script>

	$(document).ready(function() {





    $('.dropbtn').click(function() {





        $('#myDropdown').toggleClass('show');





    })





    $('.dropbtn-2').click(function() {





        $('#myDropdown-2').toggleClass('show');





    })





    $('.dropbtn-3').click(function() {





        $('#myDropdown-3').toggleClass('show');





    })





});

</script>
