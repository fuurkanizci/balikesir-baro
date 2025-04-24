<?php

namespace App\Http\Controllers;
use App\Models\Banner;
use App\Models\AboutUs;
use App\Models\Category;
use App\Models\CompanyData;
use App\Models\Event;
use App\Models\Feature;
use App\Models\Product;
use App\Models\TodaysSpecial;
use App\Models\SocialMedia;
use App\Models\ContactNumber;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){

        $aboutUs = AboutUs::query()->first();
        $banners = Banner::query()->get();
        $features = Feature::query()->get();
        $todaysSpecials = TodaysSpecial::query()->get();
        $categories = Category::query()->get();
        $products = Product::query()->get();
        $events = Event::query()->get();
        $companyDatas = CompanyData::query()->get();
        $socialMedias = SocialMedia::query()->get();
        $contactNumber = ContactNumber::query()->first();
        return view('home', [
            'aboutUs' => $aboutUs,
            'banners' => $banners,
            'features' => $features,
            'todaysSpecials' => $todaysSpecials,
            'categories' => $categories,
            'products' => $products,
            'events' => $events,
            'companyDatas' => $companyDatas,
            'socialMedias' => $socialMedias,
            'contactNumber' => $contactNumber,

        ]);
    }
    public function deneme(){
        return view('deneme');
    }

}
