<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProfileRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    function store(StoreProfileRequest $request )
    {
        $v=$request->validated();
        $v['user_id']=Auth::user()->id;
        if($request->hasFile('image'))
            {
               $path=$request->file('image')->store('photo','public');
               $v['image']=$path;
            }
        $profile=Profile::create($v);
        return response()->json($profile,201);
    }

    function update(UpdateProfileRequest $request)
    {
        //1
       $pro= Profile::where('user_id',Auth::user()->id)->firstOrFail();
       $pro->update($request->validated());
       //2
    //     $user= User::findOrfail($id);
    //    $pro=$user->profile;
    //    $pro->update($request->validated());
       return response()->json($pro,200);
    }
}
