@extends('layouts.base')
@section('title', '')
@section('content')
    <section class="chheckout-section">
        <div class="container">
            <div class="row gy-2">
                <div class="col-sm-5 cus-order-2 order-2 order-md-1">
                    <div class="checkout-shipping">
                        <form action="https://www.touchiboard.com/customer/order-save" method="POST" data-parsley-validate="">
                            <input type="hidden" name="_token" value="M98m8bXu4OOLaWYwJQSKt4A3cSZkR9IbIgkZh1vS">
                            <div class="card">
                                <div class="card-header">
                                    <h6>To confirm your order, fill in the details and click the <span
                                            style="color:#fe5200;">"Place Order"</span> button. Or, to order by
                                        phone, click on this number: <a href="tel:+880 1712-707200">+880
                                            1712-707200</a>. </h6>


                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <div class="form-group mb-3">
                                                <label for="name">Enter Your Name *</label>
                                                <input type="text" id="name" class="form-control " name="name"
                                                    value="" required="">
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="form-group mb-3">
                                                <label for="email">Enter Your Email *</label>
                                                <input type="email" id="email" class="form-control " name="email"
                                                    value="" required="">
                                            </div>
                                        </div>

                                        <div class="col-sm-12">
                                            <div class="form-group mb-3">
                                                <label for="phone">Enter Your Phone Number *</label>
                                                <input type="text" minlength="11" id="number" maxlength="11"
                                                    pattern="0[0-9]+"
                                                    title="Please enter numbers only, and the first character must be 0."
                                                    class="form-control " name="phone" value="" required="">
                                            </div>
                                        </div>

                                        <div class="col-sm-12">
                                            <div class="form-group mb-3">
                                                <label for="address">Enter Your Address *</label>
                                                <input type="text" id="address" class="form-control " name="address"
                                                    value="">
                                            </div>
                                        </div>

                                        <div class="col-sm-12 d-none">
                                            <div class="form-group mb-3">
                                                <label for="area">Select Delivery Area </label>
                                                <select id="area" class="form-control " name="area">
                                                    <option value="4">Instant Delivery</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-sm-12">
                                            <div class="radio_payment">
                                                <label id="payment_method">Payment Method</label>
                                                <div class="payment_option"></div>
                                            </div>
                                            <div class="payment-methods">

                                                <div class="form-check p_cash">
                                                    <input class="form-check-input" type="radio" name="payment_method"
                                                        id="inlineRadio1" value="Cash On Delivery" required="">
                                                    <label class="form-check-label" for="inlineRadio1">
                                                        Cash On Delivery
                                                    </label>
                                                </div>


                                                <div class="form-check p_bkash">
                                                    <input class="form-check-input" type="radio" name="payment_method"
                                                        id="inlineRadio2" value="bkash" required="">
                                                    <label class="form-check-label" for="inlineRadio2">
                                                        Bkash
                                                    </label>
                                                </div>
                                                <div class="form-check p_shurjo">
                                                    <input class="form-check-input" type="radio" name="payment_method"
                                                        id="inlineRadio3" value="shurjopay" required="">
                                                    <label class="form-check-label" for="inlineRadio3">
                                                        Shurjopay
                                                    </label>
                                                </div>
                                                <div class="form-check p_shurjo">
                                                    <input class="form-check-input" type="radio" name="payment_method"
                                                        id="inlineRadio4" value="uddoktapay" required=""
                                                        checked="">
                                                    <label class="form-check-label" for="inlineRadio4">
                                                        Uddoktapay
                                                    </label>
                                                </div>
                                                <div class="form-check p_cash">
                                                    <input class="form-check-input" type="radio" name="payment_method"
                                                        id="inlineRadio5" value="sslcommerz" required="">
                                                    <label class="form-check-label" for="inlineRadio5">
                                                        SSLCOMMERZ
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="accept_all"
                                                    id="accept_all" required="">
                                                <label class="form-check-label" for="accept_all">
                                                    I accept the
                                                    <a href="/page/terms-&-conditions" class="text-danger"
                                                        target="_blank">Terms of Service</a>,
                                                    <a href="/page/privacy-policy" class="text-danger"
                                                        target="_blank">Privacy Policy</a>, and
                                                    <a href="/page/refund-policy" class="text-danger"
                                                        target="_blank">Refund Policy</a>.
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-sm-12">

                                            <div class="form-group">
                                                <button class="order_place" type="submit">Place Order</button>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <!-- card end -->




                        </form>
                    </div>
                </div>
                <!-- col end -->
                <div class="col-sm-7 cust-order-1 order-1 order-md-2">
                    <div class="cart_details table-responsive-sm">
                        <div class="card">
                            <div class="card-header">
                                <h5>Order Information</h5>
                            </div>
                            <div class="card-body cartlist">
                                <table class="cart_table table table-bordered table-striped text-center mb-0">
                                    <thead>
                                        <tr>
                                            <th style="width: 20%;">Delete</th>
                                            <th style="width: 40%;">Product</th>
                                            <th style="width: 20%;">Quantity</th>
                                            <th style="width: 20%;">Price</th>
                                        </tr>

                                    </thead>

                                    <tbody>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="3" class="text-end px-4">Total</th>
                                            <td class="px-4">
                                                <span id="net_total"><span class="alinur">৳
                                                    </span><strong>0</strong></span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th colspan="3" class="text-end px-4">Delivery Charge</th>
                                            <td class="px-4">
                                                <span id="cart_shipping_cost"><span class="alinur">৳
                                                    </span><strong>0</strong></span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th colspan="3" class="text-end px-4">Grand Total</th>
                                            <td class="px-4">
                                                <span id="grand_total"><span class="alinur">৳
                                                    </span><strong>0</strong></span>
                                            </td>
                                        </tr>
                                    </tfoot>

                                </table>
                            </div>
                            <div class="card-footer text-danger">

                            </div>
                        </div>
                    </div>
                </div>
                <!-- col end -->
            </div>
        </div>
    </section>
@endsection
