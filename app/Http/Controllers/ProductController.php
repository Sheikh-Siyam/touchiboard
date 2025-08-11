<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    function allProducts(){
        return view('all-products');
    }

    function singleProduct(){
        return view('single-product');
    }
}
