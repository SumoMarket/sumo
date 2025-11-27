<nav>
            <i class='bx bx-menu'><i class="fal fa-bars"></i></i>
            <div class="admin-icon">
                @if(count($notification1) > 0)
                <a href="{{route('broker.notification')}}"><img src="{{asset('broker/images/notification.png')}}" alt=""></a>
                @else
                <a href="{{route('broker.notification')}}"><img src="{{asset('user/images/notification-2.png')}}" alt=""></a>
                @endif
            </div>
        </nav>