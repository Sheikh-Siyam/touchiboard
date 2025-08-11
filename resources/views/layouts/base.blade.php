<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="RzUWfgUROIgnrJkHeh1mAyUPcvmZHxstrKJs9cxt">
    <title>@yield('title')</title>
    <!-- App favicon -->

    <link rel="shortcut icon" href="images/1741852763-black.webp" alt="Super Ecommerce Favicon">
    <meta name="author" content="Super Ecommerce">
    <link rel="canonical" href="">
    <meta name="app-url" content="">
    <meta name="robots" content="index, follow">
    <meta name="description" content="">
    <meta name="keywords" content="">


    <!-- Twitter Card data -->
    <meta name="twitter:card" content="product">
    <meta name="twitter:site" content="Digital Interactive Smart Board">
    <meta name="twitter:title" content="Digital Interactive Smart Board">
    <meta name="twitter:description" content="<p>Desktop</p>">
    <meta name="twitter:creator" content="gomobd.com">
    <meta property="og:url" content="https://www.touchiboard.com/category/digital-interactive-smart-board">
    <meta name="twitter:image"
        content="https://www.touchiboard.com/public/uploads/category/1744711365-interactive-smart-board.webp">

    <!-- Open Graph data -->
    <meta property="og:title" content="">
    <meta property="og:type" content="website">
    <meta property="og:url" content="">
    <meta property="og:image" content="images/1741852762-touchiboard-opanig-logo-balck.webp">
    <meta property="og:description" content="">

    <link rel="stylesheet" href="{{ asset('assets/') }}/css/owl.carousel.min.css">
    <link rel="stylesheet" href="{{ asset('assets/') }}/css/owl.theme.default.min.css">
    <link href="{{ asset('assets/') }}/css/animate.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/') }}/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('assets/') }}/css/animate_1.css">
    <link rel="stylesheet" href="{{ asset('assets/') }}/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/') }}/css/owl.carousel.min.css">
    <link rel="stylesheet" href="{{ asset('assets/') }}/css/owl.theme.default.min.css">
    <link rel="stylesheet" href="{{ asset('assets/') }}/css/mobile-menu.css">
    <link rel="stylesheet" href="{{ asset('assets/') }}/css/select2.min.css">
     <link rel="stylesheet" href="{{asset('assets/')}}/css/jquery-ui.css">
    <!-- toastr css -->
    <link rel="stylesheet" href="{{ asset('assets/') }}/css/toastr.min.css">

    <link rel="stylesheet" href="{{ asset('assets/') }}/css/wsit-menu.css">
    <link rel="stylesheet" href="{{ asset('assets/') }}/css/style.css">
    <link rel="stylesheet" href="{{ asset('assets/') }}/css/responsive.css">
    <link rel="stylesheet" href="{{ asset('assets/') }}/css/main.css">

    <meta name="facebook-domain-verification" content="38f1w8335btoklo88dyfl63ba3st2e">
    <meta name="google-site-verification" content="MvN64CyVltseJZk3aGCwqtCXFIKtINhXA2d180kPq48">
</head>

<body class="gotop">
    <!-- Preloader -->
    <div id="preloader">
        <img src="images/1741852762-touchiboard-opanig-logo-balck.webp" alt="logo" class="img-fluid mb-3"
            width="350">
        <div class="dots">
            <i></i>
            <i></i>
            <i></i>
        </div>
    </div>
    @include('layouts.menu')


    {{-- Main contents will go here --}}
    <div id="content">
        @yield('content')
    </div>
    {{-- Main contents will go here --}}
    @include('layouts.footer')
    {{-- WhatApp float icon starts here --}}
    <a href="https://wa.me/8801712707200?text=Hello, I would like to inquire about..." target="_blank"
        class="whatsapp-float">
        <i class="fa-brands fa-whatsapp"></i>
    </a>
    {{-- WhatApp float icon ends here --}}

    {{-- scroll to top button starts here --}}
    <div class="scrolltop">
        <div class="scroll">
            <i class="fa fa-angle-up"></i>
        </div>
    </div>
    {{-- scroll to top button ends here --}}

    {{-- this codes connected with sidebar section --}}
    <div id="custom-modal"></div>
    <div id="page-overlay"></div>
    <div id="loading">
        <div class="custom-loader"></div>
    </div>
    {{-- this codes connected with sidebar section --}}


    {{-- Js starts from here --}}
@stack('js')
    <script src="{{asset('assets/')}}/js/jquery-3.6.3.min.js"></script>
    <script src="{{asset('assets/')}}/js/bootstrap.min.js"></script>
    <script src="{{asset('assets/')}}/js/owl.carousel.min.js"></script>
    <script src="{{asset('assets/')}}/js/mobile-menu.js"></script>
    <script src="{{asset('assets/')}}/js/wsit-menu.js"></script>
    <script src="{{asset('assets/')}}/js/mobile-menu-init.js"></script>
    <script src="{{asset('assets/')}}/js/wow.min.js"></script>
    <script>
        new WOW().init();
    </script>
    <link rel="stylesheet" href="css/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <!-- feather icon -->
    <script src="{{asset('assets/')}}/js/feather.min.js"></script>
    <script>
        feather.replace();
    </script>
    <script src="{{asset('assets/')}}/js/toastr.min.js"></script>
    <script type="text/javascript"></script>
    <script src="{{asset('assets/')}}/js/owl.carousel.min.js"></script>
    <script src="{{asset('assets/')}}/js/jquery.syotimer.min.js"></script>
<script>
        $("#price-range").click(function() {
            $(".price-submit").submit();
        })
        $(".form-attribute").on('change click', function() {
            $(".attribute-submit").submit();
        })
        $(".sort").change(function() {
            $(".sort-form").submit();
        })
        $(".form-checkbox").change(function() {
            $(".subcategory-submit").submit();
        })
    </script>
    <script>
        $(function() {
            $("#price-range").slider({
                step: 5,
                range: true,
                min: 150000,
                max: 550000,
                values: [
                    150000,
                    550000
                ],
                slide: function(event, ui) {
                    $("#min_price").val(ui.values[0]);
                    $("#max_price").val(ui.values[1]);
                }
            });
            $("#min_price").val(150000);
            $("#max_price").val(550000);
            $("#priceRange").val($("#price-range").slider("values", 0) + " - " + $("#price-range").slider("values",
                1));

            $("#mobile-price-range").slider({
                step: 5,
                range: true,
                min: 150000,
                max: 550000,
                values: [
                    150000,
                    550000
                ],
                slide: function(event, ui) {
                    $("#min_price").val(ui.values[0]);
                    $("#max_price").val(ui.values[1]);
                }
            });
            $("#min_price").val(150000);
            $("#max_price").val(550000);
            $("#priceRange").val($("#price-range").slider("values", 0) + " - " + $("#price-range").slider("values",
                1));

        });
    </script>
    <script>
        $(document).ready(function() {
            $(".main_slider").owlCarousel({
                items: 1,
                loop: true,
                dots: false,
                autoplay: true,
                nav: true,
                autoplayHoverPause: true,
                margin: 0,
                mouseDrag: true,
                smartSpeed: 8000,
                autoplayTimeout: 3000,
                animateOut: "fadeOutRight",
                animateIn: "slideInLeft",

                navText: ["<i class='fa-solid fa-angle-left'></i>",
                    "<i class='fa-solid fa-angle-right'></i>"
                ],
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $(".hotdeals-slider").owlCarousel({
                margin: 15,
                loop: true,
                dots: false,
                autoplay: true,
                autoplayTimeout: 6000,
                autoplayHoverPause: true,
                responsiveClass: true,
                responsive: {
                    0: {
                        items: 3,
                        nav: true,
                    },
                    600: {
                        items: 3,
                        nav: false,
                    },
                    1000: {
                        items: 6,
                        nav: true,
                        loop: false,
                    },
                },
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $(".category-slider").owlCarousel({
                margin: 15,
                loop: true,
                dots: false,
                autoplay: true,
                autoplayTimeout: 6000,
                autoplayHoverPause: true,
                responsiveClass: true,
                responsive: {
                    0: {
                        items: 5,
                        nav: true,
                    },
                    600: {
                        items: 3,
                        nav: false,
                    },
                    1000: {
                        items: 8,
                        nav: true,
                        loop: false,
                    },
                },
            });

            $(".product_slider").owlCarousel({
                margin: 15,
                items: 6,
                loop: true,
                dots: false,
                autoplay: true,
                autoplayTimeout: 6000,
                autoplayHoverPause: true,
                responsiveClass: true,
                responsive: {
                    0: {
                        items: 2,
                        nav: false,
                    },
                    600: {
                        items: 5,
                        nav: false,
                    },
                    1000: {
                        items: 6,
                        nav: false,
                    },
                },
            });

            $(".flash_sale_slider").owlCarousel({
                margin: 8,
                items: 6,
                loop: true,
                dots: false,
                autoplay: true,
                autoplayTimeout: 6000,
                autoplayHoverPause: true,
                responsiveClass: true,
                responsive: {
                    0: {
                        items: 3,
                        nav: false,
                    },
                    600: {
                        items: 6,
                        nav: false,
                    },
                    1000: {
                        items: 7,
                        nav: false,
                    },
                },
            });

            $(".category-sliger").owlCarousel({
                margin: 8,
                items: 6,
                loop: true,
                dots: false,
                autoplay: true,
                autoplayTimeout: 6000,
                autoplayHoverPause: true,
                responsiveClass: true,
                responsive: {
                    0: {
                        items: 3,
                        nav: false,
                    },
                    600: {
                        items: 6,
                        nav: false,
                    },
                    1000: {
                        items: 7,
                        nav: false,
                    },
                },
            });
            $(".customer-review").owlCarousel({
                margin: 8,
                items: 6,
                loop: true,
                dots: false,
                autoplay: true,
                autoplayTimeout: 6000,
                autoplayHoverPause: true,
                responsiveClass: true,
                responsive: {
                    0: {
                        items: 2,
                        nav: false,
                    },
                    600: {
                        items: 3,
                        nav: false,
                    },
                    1000: {
                        items: 5,
                        nav: false,
                    },
                },
            });
        });
    </script>

    <script>
        $("#simple_timer").syotimer({
            date: new Date("2024-11-10T23:59:59"), // November is month 10 (0-indexed)
            layout: "hms", // Hours, minutes, seconds
            doubleNumbers: false, // No leading zeros
            effectType: "opacity", // Opacity effect when changing numbers
            periodUnit: "d", // Period unit set to days
            periodic: false // Countdown only, no reset
        });
        $("#flash_sale_timer").syotimer({
            date: new Date("2024-11-09T23:59:59"), // Use the date from your Laravel model
            layout: "hms", // Hours, minutes, seconds
            doubleNumbers: false, // No leading zeros
            effectType: "opacity", // Opacity effect when changing numbers
            periodUnit: "d", // Period unit set to days
            periodic: false, // Countdown only, no reset
        });
    </script>
    <script>
        window.dataLayer = window.dataLayer || [];

        // Track Homepage View
        window.dataLayer.push({
            event: "page_view",
            ecommerce: {
                page_type: "homepage",
                page_title: document.title,
                page_url: window.location.href
            }
        });
    </script>

    <script>
        $(".quick_view").on("click", function() {
            var id = $(this).data("id");
            $("#loading").show();
            if (id) {
                $.ajax({
                    type: "GET",
                    data: {
                        id: id
                    },
                    url: "https://www.touchiboard.com/quick-view",
                    success: function(data) {
                        if (data) {
                            $("#custom-modal").html(data);
                            $("#custom-modal").show();
                            $("#loading").hide();
                            $("#page-overlay").show();
                        }
                    },
                });
            }
        });
    </script>
    <!-- quick view end -->
    <!-- cart js start -->
    <script>
        $(".addcartbutton").on("click", function() {
            var id = $(this).data("id");
            var qty = 1;
            if (id) {
                $.ajax({
                    cache: "false",
                    type: "GET",
                    url: "https://www.touchiboard.com/add-to-cart/" + id + "/" + qty,
                    dataType: "json",
                    success: function(data) {
                        if (data) {
                            // Fire `add_to_cart` event for Google Tag Manager
                            window.dataLayer = window.dataLayer || [];
                            dataLayer.push({
                                'event': 'add_to_cart'
                            });
                            toastr.success('Success', 'Product add to cart successfully');
                            return cart_count() + mobile_cart();
                        }
                    },
                });
            }
        });
        $(".cart_store").on("click", function() {
            var id = $(this).data("id");
            var qty = $(this).parent().find("input").val();
            if (id) {
                $.ajax({
                    type: "GET",
                    data: {
                        id: id,
                        qty: qty ? qty : 1
                    },
                    url: "https://www.touchiboard.com/cart/store",
                    success: function(data) {
                        if (data) {
                            // Fire `add_to_cart` event for Google Tag Manager
                            window.dataLayer = window.dataLayer || [];
                            dataLayer.push({
                                'event': 'add_to_cart'
                            });
                            toastr.success('Success', 'Product add to cart succfully');
                            return cart_count() + mobile_cart();
                        }
                    },
                });
            }
        });

        $(".cart_remove").on("click", function() {
            var id = $(this).data("id");
            if (id) {
                $.ajax({
                    type: "GET",
                    data: {
                        id: id
                    },
                    url: "https://www.touchiboard.com/cart/remove",
                    success: function(data) {
                        if (data) {
                            $(".cartlist").html(data);
                            return cart_count() + mobile_cart() + cart_summary();
                        }
                    },
                });
            }
        });

        $(".cart_increment").on("click", function() {
            var id = $(this).data("id");
            if (id) {
                $.ajax({
                    type: "GET",
                    data: {
                        id: id
                    },
                    url: "https://www.touchiboard.com/cart/increment",
                    success: function(data) {
                        if (data) {
                            $(".cartlist").html(data);
                            return cart_count() + mobile_cart();
                        }
                    },
                });
            }
        });

        $(".cart_decrement").on("click", function() {
            var id = $(this).data("id");
            if (id) {
                $.ajax({
                    type: "GET",
                    data: {
                        id: id
                    },
                    url: "https://www.touchiboard.com/cart/decrement",
                    success: function(data) {
                        if (data) {
                            $(".cartlist").html(data);
                            return cart_count() + mobile_cart();
                        }
                    },
                });
            }
        });

        function cart_count() {
            $.ajax({
                type: "GET",
                url: "https://www.touchiboard.com/cart/count",
                success: function(data) {
                    if (data) {
                        $("#cart-qty").html(data);
                    } else {
                        $("#cart-qty").empty();
                    }
                },
            });
        }

        function mobile_cart() {
            $.ajax({
                type: "GET",
                url: "https://www.touchiboard.com/mobilecart/count",
                success: function(data) {
                    if (data) {
                        $(".mobilecart-qty").html(data);
                    } else {
                        $(".mobilecart-qty").empty();
                    }
                },
            });
        }

        function cart_summary() {
            $.ajax({
                type: "GET",
                url: "https://www.touchiboard.com/shipping-charge",
                dataType: "html",
                success: function(response) {
                    $(".cart-summary").html(response);
                },
            });
        }
    </script>
    <!-- cart js end -->
    <script>
        $(".search_click").on("keyup change", function() {
            var keyword = $(".search_keyword").val();
            $.ajax({
                type: "GET",
                data: {
                    keyword: keyword
                },
                url: "https://www.touchiboard.com/livesearch",
                success: function(products) {
                    if (products) {
                        $(".search_result").html(products);
                    } else {
                        $(".search_result").empty();
                    }
                },
            });
        });
        $(".msearch_click").on("keyup change", function() {
            var keyword = $(".msearch_keyword").val();
            $.ajax({
                type: "GET",
                data: {
                    keyword: keyword
                },
                url: "https://www.touchiboard.com/livesearch",
                success: function(products) {
                    if (products) {
                        $("#loading").hide();
                        $(".search_result").html(products);
                    } else {
                        $(".search_result").empty();
                    }
                },
            });
        });
    </script>
    <!-- search js start -->
    <script></script>
    <script></script>
    <script>
        $(".district").on("change", function() {
            var id = $(this).val();
            $.ajax({
                type: "GET",
                data: {
                    id: id
                },
                url: "https://www.touchiboard.com/districts",
                success: function(res) {
                    if (res) {
                        $(".area").empty();
                        $(".area").append('<option value="">Select..</option>');
                        $.each(res, function(key, value) {
                            $(".area").append('<option value="' + key + '" >' + value +
                                "</option>");
                        });
                    } else {
                        $(".area").empty();
                    }
                },
            });
        });
    </script>
    <script>
        $(".toggle").on("click", function() {
            $("#page-overlay").show();
            $(".mobile-menu").addClass("active");
        });

        $("#page-overlay").on("click", function() {
            $("#page-overlay").hide();
            $(".mobile-menu").removeClass("active");
            $(".feature-products").removeClass("active");
        });

        $(".mobile-menu-close").on("click", function() {
            $("#page-overlay").hide();
            $(".mobile-menu").removeClass("active");
        });

        $(".mobile-filter-toggle").on("click", function() {
            $("#page-overlay").show();
            $(".feature-products").addClass("active");
        });
    </script>
    <script>
        $(document).ready(function() {
            $(".parent-category").each(function() {
                const menuCatToggle = $(this).find(".menu-category-toggle");
                const secondNav = $(this).find(".second-nav");

                menuCatToggle.on("click", function() {
                    menuCatToggle.toggleClass("active");
                    secondNav.slideToggle("fast");
                    $(this).closest(".parent-category").toggleClass("active");
                });
            });
            $(".parent-subcategory").each(function() {
                const menuSubcatToggle = $(this).find(".menu-subcategory-toggle");
                const thirdNav = $(this).find(".third-nav");

                menuSubcatToggle.on("click", function() {
                    menuSubcatToggle.toggleClass("active");
                    thirdNav.slideToggle("fast");
                    $(this).closest(".parent-subcategory").toggleClass("active");
                });
            });
        });
    </script>

    <script>
        var menu = new MmenuLight(document.querySelector("#menu"), "all");

        var navigator = menu.navigation({
            selectedClass: "Selected",
            slidingSubmenus: true,
            // theme: 'dark',
            title: "ক্যাটাগরি",
        });

        var drawer = menu.offcanvas({
            // position: 'left'
        });

        //  Open the menu.
        document.querySelector('a[href="#menu"]').addEventListener("click", (evnt) => {
            evnt.preventDefault();
            drawer.open();
        });
    </script>

    <script>
        // document.addEventListener("DOMContentLoaded", function () {
        //     window.addEventListener("scroll", function () {
        //         if (window.scrollY > 200) {
        //             document.getElementById("navbar_top").classList.add("fixed-top");
        //         } else {
        //             document.getElementById("navbar_top").classList.remove("fixed-top");
        //             document.body.style.paddingTop = "0";
        //         }
        //     });
        // });
        /*=== Main Menu Fixed === */
        // document.addEventListener("DOMContentLoaded", function () {
        //     window.addEventListener("scroll", function () {
        //         if (window.scrollY > 0) {
        //             document.getElementById("m_navbar_top").classList.add("fixed-top");
        //             // add padding top to show content behind navbar
        //             navbar_height = document.querySelector(".navbar").offsetHeight;
        //             document.body.style.paddingTop = navbar_height + "px";
        //         } else {
        //             document.getElementById("m_navbar_top").classList.remove("fixed-top");
        //             // remove padding top from body
        //             document.body.style.paddingTop = "0";
        //         }
        //     });
        // });
        /*=== Main Menu Fixed === */

        $(window).scroll(function() {
            if ($(this).scrollTop() > 50) {
                $(".scrolltop:hidden").stop(true, true).fadeIn();
            } else {
                $(".scrolltop").stop(true, true).fadeOut();
            }
        });
        $(function() {
            $(".scroll").click(function() {
                $("html,body").animate({
                    scrollTop: $(".gotop").offset().top
                }, "1000");
                return false;
            });
        });
    </script>
    <script>
        $(".filter_btn").click(function() {
            $(".filter_sidebar").addClass('active');
            $("body").css("overflow-y", "hidden");
        })
        $(".filter_close").click(function() {
            $(".filter_sidebar").removeClass('active');
            $("body").css("overflow-y", "auto");
        })
    </script>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-K29C9BKJ" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    <script>
        // Hide preloader when the page is fully loaded
        window.addEventListener("load", function() {
            document.getElementById("preloader").style.display = "none";
        });
    </script>



</body>

</html>
