@extends('layouts.base')
@section('title', '')
@section('content')
    <section class="product-section">
        <div class="container">
            <div class="sorting-section">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="category-breadcrumb d-flex align-items-center">
                            <a href="https://www.touchiboard.com">Home</a>
                            <span>/</span>
                            <strong>Digital Interactive Smart Board</strong>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="showing-data">
                                    <span>Showing 1-5 of
                                        5 Results</span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="filter_sort">
                                    <div class="filter_btn">
                                        <i class="fa fa-list-ul"></i>
                                    </div>
                                    <div class="page-sort">
                                        <form action="" class="sort-form">
                                            <select name="sort" class="form-control form-select sort">
                                                <option value="1">Product: Latest</option>
                                                <option value="2">Product: Oldest</option>
                                                <option value="3">Price: High To Low</option>
                                                <option value="4">Price: Low To High</option>
                                                <option value="5">Name: A-Z</option>
                                                <option value="6">Name: Z-A</option>
                                            </select>
                                            <input type="hidden" name="min_price" value="">
                                            <input type="hidden" name="max_price" value="">
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">

                <div class="col-sm-3 filter_sidebar">
                    <div class="filter_close"><i class="fa fa-long-arrow-left"></i> Filter</div>
                    <form action="" class="attribute-submit">
                        <div class="sidebar_item wraper__item">
                            <div class="accordion" id="category_sidebar">
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseCat" aria-expanded="true" aria-controls="collapseOne">
                                            Digital Interactive Smart Board
                                        </button>
                                    </h2>
                                    <div id="collapseCat" class="accordion-collapse collapse show"
                                        data-bs-parent="#category_sidebar">
                                        <div class="accordion-body cust_according_body">
                                            <ul>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--sidebar item end-->
                        <div class="sidebar_item wraper__item">
                            <div class="accordion" id="price_sidebar">
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapsePrice" aria-expanded="true"
                                            aria-controls="collapseOne">
                                            Price
                                        </button>
                                    </h2>
                                    <div id="collapsePrice" class="accordion-collapse collapse show"
                                        data-bs-parent="#price_sidebar">
                                        <div class="accordion-body cust_according_body">
                                            <div class="category-filter-box category__wraper" id="categoryFilterBox">
                                                <div class="category-filter-item">
                                                    <div class="filter-body">
                                                        <div class="slider-box">
                                                            <div class="filter-price-inputs">
                                                                <p class="min-price">৳<input type="text" name="min_price"
                                                                        id="min_price" readonly="">
                                                                </p>
                                                                <p class="max-price">৳<input type="text" name="max_price"
                                                                        id="max_price" readonly="">
                                                                </p>
                                                            </div>
                                                            <div id="price-range"
                                                                class="slider form-attribute ui-slider ui-slider-horizontal ui-widget ui-widget-content ui-corner-all">
                                                                <div class="ui-slider-range ui-widget-header ui-corner-all"
                                                                    style="left: 0%; width: 100%;"></div><span
                                                                    class="ui-slider-handle ui-state-default ui-corner-all"
                                                                    tabindex="0" style="left: 0%;"></span><span
                                                                    class="ui-slider-handle ui-state-default ui-corner-all"
                                                                    tabindex="0" style="left: 100%;"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--sidebar item end-->
                        <div class="sidebar_item wraper__item">
                            <div class="accordion" id="filter_sidebar">
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseFilter" aria-expanded="true"
                                            aria-controls="collapseOne">
                                            Filter
                                        </button>
                                    </h2>
                                    <div id="collapseFilter" class="accordion-collapse collapse show"
                                        data-bs-parent="#filter_sidebar">
                                        <div class="accordion-body cust_according_body">
                                            <div class="filter-body">
                                                <ul class="space-y-3">
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--sidebar item end-->
                    </form>
                </div>
                <div class="col-sm-9">
                    <div class="category-product main_product_inner">
                        <div class="product_item wist_item">
                            <div class="product_item_inner">
                                <!--$soldShow-->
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

                                <!---->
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
                        <div class="product_item wist_item">
                            <div class="product_item_inner">
                                <!--$soldShow-->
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

                                <!---->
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
                        <div class="product_item wist_item">
                            <div class="product_item_inner">
                                <!--$soldShow-->
                                <div class="sale-badge">
                                    <div class="sale-badge-inner">
                                        <div class="sale-badge-box">
                                            <span class="sale-badge-text">
                                                <p> 90%</p>
                                                Off
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!---->
                                <div class="pro_img">
                                    <a
                                        href="https://www.touchiboard.com/product/75-inch-digital-interactive-smart-board-201">
                                        <img src="{{ asset('assets/') }}/images/1744881042-75-digital-smart-board-02.png"
                                            alt="75 Inch Digital Interactive Smart Board">
                                    </a>

                                </div>
                                <div class="pro_des">
                                    <div class="pro_name">
                                        <a
                                            href="https://www.touchiboard.com/product/75-inch-digital-interactive-smart-board-201">75
                                            Inch Digital Interactive Smart Board</a>
                                    </div>
                                    <div class="pro_price">
                                        <p>
                                            <del>৳ 2600000</del>
                                            ৳ 250000
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="pro_btn">

                                <form action="https://www.touchiboard.com/cart/store" method="POST">
                                    <input type="hidden" name="_token"
                                        value="9uhbbBPLZIDNNU8Jv1KC0mI60k99P92f0QDbONtU"> <input type="hidden"
                                        name="id" value="185">
                                    <input type="hidden" name="qty" value="1">
                                    <button type="submit">Order Now</button>
                                </form>
                            </div>

                        </div>
                        <div class="product_item wist_item">
                            <div class="product_item_inner">
                                <!--$soldShow-->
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

                                <!---->
                                <div class="pro_img">
                                    <a
                                        href="https://www.touchiboard.com/product/65-inch-digital-interactive-smart-board-201">
                                        <img src="{{ asset('assets/') }}/images/1744882002-65-inch-digital-smart-board-02.png"
                                            alt="65 Inch Digital Interactive Smart Board">
                                    </a>

                                </div>
                                <div class="pro_des">
                                    <div class="pro_name">
                                        <a
                                            href="https://www.touchiboard.com/product/65-inch-digital-interactive-smart-board-201">65
                                            Inch Digital Interactive Smart Board</a>
                                    </div>
                                    <div class="pro_price">
                                        <p>
                                            <del>৳ 210000</del>
                                            ৳ 200000
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="pro_btn">

                                <form action="https://www.touchiboard.com/cart/store" method="POST">
                                    <input type="hidden" name="_token"
                                        value="9uhbbBPLZIDNNU8Jv1KC0mI60k99P92f0QDbONtU"> <input type="hidden"
                                        name="id" value="184">
                                    <input type="hidden" name="qty" value="1">
                                    <button type="submit">Order Now</button>
                                </form>
                            </div>

                        </div>
                        <div class="product_item wist_item">
                            <div class="product_item_inner">
                                <!--$soldShow-->
                                <div class="sale-badge">
                                    <div class="sale-badge-inner">
                                        <div class="sale-badge-box">
                                            <span class="sale-badge-text">
                                                <p> 6%</p>
                                                Off
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!---->
                                <div class="pro_img">
                                    <a
                                        href="https://www.touchiboard.com/product/55-inch-digital-interactive-smart-board-201">
                                        <img src="{{ asset('assets/') }}/images/1744882391-55-inch-digital-interactive-smart-board.png"
                                            alt="55 Inch Digital Interactive Smart Board">
                                    </a>
                                    <div class="stock-out-overlay">STOCK OUT</div>

                                </div>
                                <div class="pro_des">
                                    <div class="pro_name">
                                        <a
                                            href="https://www.touchiboard.com/product/55-inch-digital-interactive-smart-board-201">55
                                            Inch Digital Interactive Smart Board</a>
                                    </div>
                                    <div class="pro_price">
                                        <p>
                                            <del>৳ 160000</del>
                                            ৳ 150000
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="pro_btn">

                                <div class="cart_btn order_button">
                                    <a href="https://www.touchiboard.com/product/55-inch-digital-interactive-smart-board-201"
                                        class="addcartbutton">Order Now</a>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="custom_paginate">


                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="homeproduct">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="meta_des">
                        <p>Desktop</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
