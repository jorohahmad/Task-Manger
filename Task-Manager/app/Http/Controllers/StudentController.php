<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    function register(Request $request)
   {
      $request->validate([
         'name' => 'required|string',
         'password' => 'required|string|min:8|confirmed'
      ]);
      $user = Student::create([
         'name' => $request->name,
         'password' => Hash::make($request->password)
      ]);
      // Mail::to($user->email)->send(new WelcomMail($user));
      return response()->json([
         'message' => 'user Registered successfully',
         'user' => $user
      ], 201);
   }
   function login(Request $request)
   {
      $request->validate([
         'name'=>'required',
         'password' => 'required'
      ]);
      $user=Student::where('name',$request->name)->firstOrFail();
      if(! $user || !Hash::check($request->password,$user->password))
         return response()->json([
      'message'=>'login not successful'
         ],401);
         $token=$user->createToken('auth-token')->plainTextToken;

               return response()->json([
         'message' => 'user login successfully',
         'user' => $user,
         'Token'=>$token
      ], 200);
   }
}
