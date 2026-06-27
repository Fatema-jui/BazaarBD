<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WebSellerController extends Controller
{
    public function sellerRegistration(){
        return view ('Frontend.Seller_Registration.seller_registration');
    }
}
