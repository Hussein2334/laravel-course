<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\View;
use App\Models\Car;

use Illuminate\Http\Request;

class HomeController extends Controller
{


    public function index(){
       //delete
    //    $car = Car::find(1);
    //    $car->delete();
    Car::destroy([2,3]);
        return view('home.index');

    }
}
