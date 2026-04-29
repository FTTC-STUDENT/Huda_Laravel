<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreServiceRequest;
class ServiceController extends Controller
{
    //
    public function form(){
        return view("/service_form");
    }

public function store(StoreServiceRequest $request)
{
    $validated = $request->validated(); // 이미 검증 끝난 데이터

    //ServiceModel::create($validated);
    return redirect()->route('service.result')
        ->with('success', 'success');

}
   
       
public function result(){
    return view ('service_result');
}


}
