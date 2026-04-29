<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TruckKind;
use Illuminate\Support\Facades\DB;


class TruckKindController extends Controller
{
    //
    public function store(Request $request)
    {
        // $truck_kind = new TruckKind();
        // $truck_kind->name = 'Pickup truck';
        // $truck_kind->seq = 1;
        // $truck_kind->description = 'A pickup truck is a type of light-duty truck that combines the comfort of a passenger car with the cargo capacity of a truck. It features a cabin for the driver at the front and an open cargo area, known as a truck bed, at the rear.';
        // $truck_kind->save(); 

        // TruckKind::create([
        //         'name' => 'Tank truck',
        //         'seq' => 2,
        //         'description' => 'A pickup truck is a type of light-duty truck that combines the comfort of a passenger car with the cargo capacity of a truck. It features a cabin for the driver at the front and an open cargo area, known as a truck bed, at the rear.'
        //     ]);
        // return 'stored';
        
      DB::table('truck_kinds')->insert(['name'=>'Box truck', 'seq'=>3, 'description'=>'']);
       return 'stored';

       
    }

}
