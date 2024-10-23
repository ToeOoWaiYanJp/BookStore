<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>
    @include('User.Shared.header.head-link')
</head>

<body id="top">
    <!-- banner carousel start -->
    <div class="promo-carousel-outer bg-dark bg-opacity-75 py-1 px-2">
        <div class="promo-carousel-container d-inline-block">
            {{-- <div class="promo-slide d-inline-block">
                <div
                    class="promo-slide-inner promo-slide-inner-first bg-black bg-opacity-75 text-light text-center rounded shadow-sm">
                    <p class="text-light text-wrap">
                        Use this promo code to get 50% off
                    </p>
                    <h5 class="text-warning">
                        457GMH
                    </h5>
                </div>
            </div> --}}
            {{-- <div class="promo-slide d-inline-block">
                <div
                    class="promo-slide-inner promo-slide-inner-second bg-black bg-opacity-75 text-light text-center rounded shadow-sm">
                    <p class="text-light text-wrap">
                        Use this promo code to get 50% off
                    </p>
                    <h5 class="text-warning">
                        457GMH
                    </h5>
                </div>
            </div> --}}
        </div>
        <div class="promo-carousel-container d-inline-block">
            {{-- <div class="promo-slide d-inline-block">
                <div
                    class="promo-slide-inner promo-slide-inner-first bg-black bg-opacity-75 text-light text-center rounded shadow-sm">
                    <p class="text-light text-wrap">
                        Use this promo code to get 50% off
                    </p>
                    <h5 class="text-warning">
                        457GMH
                    </h5>
                </div>
            </div> --}}
            {{-- <div class="promo-slide d-inline-block">
                <div
                    class="promo-slide-inner promo-slide-inner-second bg-black bg-opacity-75 text-light text-center rounded shadow-sm">
                    <p class="text-light text-wrap">
                        Use this promo code to get 50% off
                    </p>
                    <h5 class="text-warning">
                        457GMH
                    </h5>
                </div>
            </div> --}}
        </div>
    </div>
    <!-- banner carousel end -->
    
    <!-- header start -->
    @include('User.Shared.header.header')
    <!-- header end -->

    @yield('content')

    <!-- footer section start  -->
    @include('User.Shared.footer.footer')
    <!-- footer section end  -->
</body>
@include('User.Shared.footer.foot-link')
@yield('script')
<script>
    @if (session()->has('error'))
        Toast.fire({
            icon: 'error',
            title: `{{ session()->get('error') }}`
        })
    @endif

    @if (session()->has('success'))
        Toast.fire({
            icon: 'success',
            title: `{{ session()->get('success') }}`
        })
    @endif

    @auth
    $.ajax({
        url: "/notifications/get",
        type: "GET",
        success: function(resp) {
            $("#unseenNotifications").text(resp['unseen']);
            let innerHtml = "";
            if (Object.keys(resp['seen']).length === 0) {
                innerHtml = `<li class="fw-normal px-3 py-1 opacity-50">
                    <a href="javascript:void(0)" style="color:inherit;" class="text-decoration-none">
                        There is no notifications yet.
                        </a>
                        </li>`
            } else {
                for (let i = 0; i < resp['seen'].length; i++) {
                    if (!resp['seen'][i]['seen']) {
                        let link = resp['seen'][i]['url'] ? resp['seen'][i]['url'] : "javascript:void(0)";
                        innerHtml += `  <li class="px-3 py-1 position-relative">
                                    <a href="${link}" class="fw-normal text-decoration-none" style="color: #dee2e6;">
                                        ${resp['seen'][i]['message']}
                                        <span
                                            class="position-absolute top-50 start-0 translate-middle px-2 py-1 bg-danger border border-light rounded-pill">
                                            <span class="visually-hidden">New alerts</span>
                                        </span>
                                    </a>
                                </li>`
                    } else {
                        let link = resp['seen'][i]['url'] ? resp['seen'][i]['url'] : "javascript:void(0)";
                        innerHtml += `  <li class="fw-normal px-3 py-1 opacity-50">
                                    <a href="${link}" style="color:inherit;" class="text-decoration-none">
                                        ${resp['seen'][i]['message']}
                                    </a>
                                </li>
                               `;
                    }
                    if (i !== resp['seen'].length - 1) {
                        innerHtml += ` <li class="fw-normal px-3 py-1">
                                    <hr class="dropdown-divider">
                                </li>`;
                    }
                }
            }
            innerHtml += `  <li class="fw-normal px-3 bg-secondary bg-opacity-75 mt-2 rounded-bottom">
                                <a href="{{ route('user.notifications.index') }}"
                                    class="d-block w-100 text-light text-center py-2 text-decoration-none accordion">
                                    View All Notifications <i class="fa fa-angle-double-right"></i>
                                </a>
                            </li>`;
            $("#notifications").html(innerHtml);

        },
        error: function(e) {
            console.log(e);
        }
    })
    @endauth

    $.ajax({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: "/getBanner",
        type: 'POST',
        success: function(resp) {
            for (const key in resp) {
                if (Object.hasOwnProperty.call(resp, key)) {
                    const value = resp[key];
                    if (key % 2 === 0) {
                        $('.promo-carousel-container').append(`     
                    <div class="promo-slide d-inline-block">
                        <div class="promo-slide-inner promo-slide-inner-first bg-black bg-opacity-75 text-light text-center rounded shadow-sm">
                            <p class="text-light text-wrap">
                                Use this promo code to get ${value.percent_off}% off
                            </p>
                            <h5 class="text-warning">
                                ${value.id}
                            </h5>
                        </div>
                    </div>`);
                    } else {
                        $('.promo-carousel-container').append(`     
                    <div class="promo-slide d-inline-block">
                        <div class="promo-slide-inner promo-slide-inner-second bg-black bg-opacity-75 text-light text-center rounded shadow-sm">
                            <p class="text-light text-wrap">
                                Use this promo code to get ${value.percent_off}% off
                            </p>
                            <h5 class="text-warning">
                                ${value.id}
                            </h5>
                        </div>
                    </div>`);
                    }
                }
            }
        },
        error: function(e) {

        }
    });
</script>

</html>
