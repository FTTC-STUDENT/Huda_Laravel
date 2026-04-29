<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    public function index(Request $request)
    {
    //    echo $request->step . "<br>";
    //    echo $request->name . "<br>";

       echo $request->input("step") ."<br>";
       echo $request->has("step") ."<br>";
        echo $request->ip(). "<br>";
         echo $request->useragent
         
         (). "<br>";

       if( $request->has("step") ){
        echo "step is exists" . "<br>";
       }
       print_r ($request->all()) . "<br>";

         return 'Shipment form page';
    }
   
    

    public function form(Request $request)
    {
        return 'Shipment form page';
    } 

    public function update(Request $request)
    {
        return 'Shipment update page';
    }
    
    public function delete(Request $request)
    {
        return 'Shipment delete page';
    }
}