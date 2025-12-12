<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Mail\WelcomMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
   function getProfile()
   {
      $user = Auth::user();
      $profile = $user->profile;
      return response($profile, 200);
   }

   function getUserTasks()
   {
      $user = Auth::user();
      $tasks = $user->tasks;
      return response($tasks, 200);
   }

   function getUser()
   {
      $id=Auth::user()->id;
      $user=User::with('profile')->findOrFail($id);//profile is name of function in User model 
      return new UserResource($user);
   }
   function getUsers()
   {
      $user=User::with('profile')->get();//profile is name of function in User model 
      return  UserResource::collection($user);
   }



   function register(Request $request)
   {
      $request->validate([
         'name' => 'required|string',
         'email' => 'required|email|string|unique:users,email',
         'password' => 'required|string|min:8|confirmed'
      ]);
      $user = User::create([
         'name' => $request->name,
         'email' => $request->email,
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
         'email' => 'required|email',
         'password' => 'required|string'
      ]);
      if(!Auth::attempt($request->only('email','password')))
         return response()->json([
      'message'=>'login not successful'
         ],401);
         $user=User::where('email',$request->email)->firstOrFail();
         $token=$user->createToken('auth-token')->plainTextToken;

               return response()->json([
         'message' => 'user login successfully',
         'user' => $user,
         'Token'=>$token
      ], 200);
   }

   function logout(Request $request)
   {
      $request->user()->currentAccessToken()->delete();
                     return response()->json([
         'message' => 'user logout successfully',
      ], 200);
   }
}
