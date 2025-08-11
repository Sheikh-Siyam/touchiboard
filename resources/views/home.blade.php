@extends('layouts.base')
@section('title', 'Popular Products - Touch iBoard')

@section('content')
    <section class="slider-section m-0 bg-light">
        <div class="container">
            <div class="row g-0">

                <div class="col-md-3 hidetosm d-none">
                    <div class="sidebar-menu">
                        <ul class="hideshow">
                            <li>
                                <a href="https://www.touchiboard.com/category/digital-interactive-smart-board">
                                    <img src="{{ asset('assets/') }}/images/1744711365-interactive-smart-board.webp"
                                        alt="">
                                    Digital Interactive Smart Board
                                    <i class="fa-solid fa-chevron-right"></i>
                                </a>
                                <ul class="sidebar-submenu">
                                </ul>
                            </li>
                            <li>
                                <a href="https://www.touchiboard.com/category/ops">
                                    <img src="{{ asset('assets/') }}/images/1744712368-ops-mini-pc.webp" alt="">
                                    OPS
                                    <i class="fa-solid fa-chevron-right"></i>
                                </a>
                                <ul class="sidebar-submenu">
                                </ul>
                            </li>
                            <li>
                                <a href="https://www.touchiboard.com/category/video-conferencing-ptz-camera">
                                    <img src="{{ asset('assets/') }}/images/1744715693-video-conferencing-ptz-camera.webp"
                                        alt="">
                                    Video Conferencing PTZ Camera
                                    <i class="fa-solid fa-chevron-right"></i>
                                </a>
                                <ul class="sidebar-submenu">
                                </ul>
                            </li>
                            <li>
                                <a href="https://www.touchiboard.com/category/smart-board-stand-%28trolly%29">
                                    <img src="{{ asset('assets/') }}/images/1744715325-digital-smart-board-stand-%28trolly%29.webp"
                                        alt="">
                                    Smart Board Stand (Trolly)
                                    <i class="fa-solid fa-chevron-right"></i>
                                </a>
                                <ul class="sidebar-submenu">
                                </ul>
                            </li>
                            <li>
                                <a href="https://www.touchiboard.com/category/advertising-display">
                                    <img src="{{ asset('assets/') }}/images/1744711596-advertising-display.webp"
                                        alt="">
                                    Advertising Display
                                    <i class="fa-solid fa-chevron-right"></i>
                                </a>
                                <ul class="sidebar-submenu">
                                </ul>
                            </li>
                            <li>
                                <a href="https://www.touchiboard.com/category/flip-smartboard">
                                    <img src="{{ asset('assets/') }}/images/1741850649-flip-smartboard.webp" alt="">
                                    Flip Smartboard
                                    <i class="fa-solid fa-chevron-right"></i>
                                </a>
                                <ul class="sidebar-submenu">
                                </ul>
                            </li>
                            <li>
                                <a href="https://www.touchiboard.com/category/more">
                                    <img src="{{ asset('assets/') }}/images/1744884238-more.webp" alt="">
                                    More
                                    <i class="fa-solid fa-chevron-right"></i>
                                </a>
                                <ul class="sidebar-submenu">
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="home-slider-container">
                        <div class="main_slider owl-carousel">
                            <div class="slider-item">
                                <img src="{{ asset('assets/') }}/images/174298407801.png" alt="">

                            </div>
                            <!-- slider item -->
                            <div class="slider-item">
                                <img src="{{ asset('assets/') }}/images/174298419202.png" alt="">

                            </div>
                            <!-- slider item -->
                            <div class="slider-item">
                                <img src="{{ asset('assets/') }}/images/174298414803.png" alt="">

                            </div>
                            <!-- slider item -->
                            <div class="slider-item">
                                <img src="{{ asset('assets/') }}/images/1743008011FB_IMG_1742838528958.jpg" alt="">

                            </div>
                            <!-- slider item -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- slider end -->
    <section class="homeproduct">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="sec_title">
                        <h3 class="section-title-header">
                            <div class="timer_inner">
                                <div class="">
                                    <span class="section-title-name"> Top Categories </span>
                                </div>
                            </div>
                        </h3>
                    </div>
                </div>

                <div class="col-sm-12">
                    <div class="category-sliger owl-carousel">
                        <div>
                            <div class="text-center ">
                                <a href="https://www.touchiboard.com/category/digital-interactive-smart-board">
                                    <img class=""
                                        src="{{ asset('assets/') }}/images/1744711365-interactive-smart-board.webp"
                                        alt=""
                                        style="border: 2px solid #F74B00; border-radius: 5%; width: 100%; height: auto;">
                                </a>
                            </div>
                            <div class="text-center">
                                <a href="https://www.touchiboard.com/category/digital-interactive-smart-board">
                                    <div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        Digital Interactive Smart Board
                                    </div>

                                </a>
                            </div>
                        </div>
                        <div>
                            <div class="text-center ">
                                <a href="https://www.touchiboard.com/category/ops">
                                    <img class="" src="{{ asset('assets/') }}/images/1744712368-ops-mini-pc.webp"
                                        alt=""
                                        style="border: 2px solid #F74B00; border-radius: 5%; width: 100%; height: auto;">
                                </a>
                            </div>
                            <div class="text-center">
                                <a href="https://www.touchiboard.com/category/ops">
                                    <div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        OPS
                                    </div>

                                </a>
                            </div>
                        </div>
                        <div>
                            <div class="text-center ">
                                <a href="https://www.touchiboard.com/category/video-conferencing-ptz-camera">
                                    <img class=""
                                        src="{{ asset('assets/') }}/images/1744715693-video-conferencing-ptz-camera.webp"
                                        alt=""
                                        style="border: 2px solid #F74B00; border-radius: 5%; width: 100%; height: auto;">
                                </a>
                            </div>
                            <div class="text-center">
                                <a href="https://www.touchiboard.com/category/video-conferencing-ptz-camera">
                                    <div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        Video Conferencing PTZ Camera
                                    </div>

                                </a>
                            </div>
                        </div>
                        <div>
                            <div class="text-center ">
                                <a href="https://www.touchiboard.com/category/smart-board-stand-%28trolly%29">
                                    <img class=""
                                        src="{{ asset('assets/') }}/images/1744715325-digital-smart-board-stand-%28trolly%29.webp"
                                        alt=""
                                        style="border: 2px solid #F74B00; border-radius: 5%; width: 100%; height: auto;">
                                </a>
                            </div>
                            <div class="text-center">
                                <a href="https://www.touchiboard.com/category/smart-board-stand-%28trolly%29">
                                    <div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        Smart Board Stand (Trolly)
                                    </div>

                                </a>
                            </div>
                        </div>
                        <div>
                            <div class="text-center ">
                                <a href="https://www.touchiboard.com/category/advertising-display">
                                    <img class=""
                                        src="{{ asset('assets/') }}/images/1744711596-advertising-display.webp"
                                        alt=""
                                        style="border: 2px solid #F74B00; border-radius: 5%; width: 100%; height: auto;">
                                </a>
                            </div>
                            <div class="text-center">
                                <a href="https://www.touchiboard.com/category/advertising-display">
                                    <div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        Advertising Display
                                    </div>

                                </a>
                            </div>
                        </div>
                        <div>
                            <div class="text-center ">
                                <a href="https://www.touchiboard.com/category/flip-smartboard">
                                    <img class=""
                                        src="{{ asset('assets/') }}/images/1741850649-flip-smartboard.webp"
                                        alt=""
                                        style="border: 2px solid #F74B00; border-radius: 5%; width: 100%; height: auto;">
                                </a>
                            </div>
                            <div class="text-center">
                                <a href="https://www.touchiboard.com/category/flip-smartboard">
                                    <div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        Flip Smartboard
                                    </div>

                                </a>
                            </div>
                        </div>
                        <div>
                            <div class="text-center ">
                                <a href="https://www.touchiboard.com/category/more">
                                    <img class="" src="{{ asset('assets/') }}/images/1744884238-more.webp"
                                        alt=""
                                        style="border: 2px solid #F74B00; border-radius: 5%; width: 100%; height: auto;">
                                </a>
                            </div>
                            <div class="text-center">
                                <a href="https://www.touchiboard.com/category/more">
                                    <div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        More
                                    </div>

                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!--//Flash sales-->
    <!--//hot deals-->
    <section class="homeproduct">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="sec_title">
                        <h3 class="section-title-header">
                            <div class="timer_inner">
                                <div class="">
                                    <span class="section-title-name">All Products</span>
                                </div>
                            </div>
                        </h3>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="category-product main_product_inner">
                        <div class="product_item wist_item">
                            <div class="product_item_inner">
                                <div class="sale-badge">
                                    <div class="sale-badge-inner">
                                        <div class="sale-badge-box">
                                            <span class="sale-badge-text">
                                                <p> 8%</p>
                                                Off
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="pro_img">
                                    <a href="https://www.touchiboard.com/product/ops-pc-201">
                                        <img src="{{ asset('assets/') }}/images/1744712425-ops-mini-pc.png"
                                            alt="OPS/PC">
                                    </a>
                                </div>
                                <div class="pro_des">
                                    <div class="pro_name">
                                        <a href="https://www.touchiboard.com/product/ops-pc-201">OPS/PC</a>
                                    </div>
                                    <div class="pro_price">
                                        <p>
                                            <del>৳ 65000</del>
                                            ৳ 60000
                                        </p>
                                    </div>
                                </div>
                            </div>


                            <div class="pro_btn">

                                <form action="https://www.touchiboard.com/cart/store" method="POST">
                                    <input type="hidden" name="_token"
                                        value="RzUWfgUROIgnrJkHeh1mAyUPcvmZHxstrKJs9cxt"> <input type="hidden"
                                        name="id" value="201">
                                    <input type="hidden" name="qty" value="1">
                                    <button type="submit">Order Now</button>
                                </form>
                            </div>

                        </div>
                        <div class="product_item wist_item">
                            <div class="product_item_inner">
                                <div class="sale-badge">
                                    <div class="sale-badge-inner">
                                        <div class="sale-badge-box">
                                            <span class="sale-badge-text">
                                                <p> 5%</p>
                                                Off
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="pro_img">
                                    <a
                                        href="https://www.touchiboard.com/product/86-inch-digital-interactive-smart-board-201">
                                        <img src="{{ asset('assets/') }}/images/1744881367-86-digital-smart-board-02.png"
                                            alt="86 Inch Digital Interactive Smart Board">
                                    </a>
                                </div>
                                <div class="pro_des">
                                    <div class="pro_name">
                                        <a
                                            href="https://www.touchiboard.com/product/86-inch-digital-interactive-smart-board-201">86
                                            Inch Digital Interactive Smart Board</a>
                                    </div>
                                    <div class="pro_price">
                                        <p>
                                            <del>৳ 370000</del>
                                            ৳ 350000
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="pro_btn">

                                <div class="cart_btn order_button">
                                    <a href="https://www.touchiboard.com/product/86-inch-digital-interactive-smart-board-201"
                                        class="addcartbutton">Order Now</a>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>

                <div class="col-sm-12">
                    <div class="show_more_btn">
                        <a href="{{route('all_products')}}" class="view_more_btn">View
                            More</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="homeproduct">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="sec_title">
                        <h3 class="section-title-header">
                            <span class="section-title-name">Digital Interactive Smart Board</span>

                        </h3>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="product_sliders">
                        <div class="product_item wist_item">
                            <div class="product_item_inner">
                                <div class="sale-badge">
                                    <div class="sale-badge-inner">
                                        <div class="sale-badge-box">
                                            <span class="sale-badge-text">
                                                <p> 0%</p>
                                                Off
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="pro_img">
                                    <a
                                        href="https://www.touchiboard.com/product/98-inch-digital-interactive-smart-board-201">
                                        <img src="{{ asset('assets/') }}/images/1744715252-98-inch-digital-smart-board-02.png"
                                            alt="98 Inch Digital Interactive Smart Board">
                                    </a>
                                </div>
                                <div class="pro_des">
                                    <div class="pro_name">
                                        <a
                                            href="https://www.touchiboard.com/product/98-inch-digital-interactive-smart-board-201">98
                                            Inch Digital Interactive Smart Board</a>
                                    </div>
                                    <div class="pro_price">
                                        <p>
                                            <del>৳ 550000</del>

                                            ৳ 550000

                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="pro_btn">

                                <div class="cart_btn order_button">
                                    <a href="https://www.touchiboard.com/product/98-inch-digital-interactive-smart-board-201"
                                        class="addcartbutton">Order Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="show_more_btn">
                        <a href="https://www.touchiboard.com/category/digital-interactive-smart-board"
                            class="view_more_btn">View More</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
