<?php

namespace App\Http\Controllers;

use App\Models\User;
use GuzzleHttp\Psr7\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthCotroller extends Controller
{
  public function register(Request $request){
    $valdited=$request->validate([
        'name'=>'required|max:100|string',
        'email'=>'required|email|unique:users,email',
        'password'=>'required|min:8'
    ]);
    $valdited['password']=Hash::make($valdited['password']);
    $user=User::create($valdited);
    return response()->json([
    "message"=>"user created successfully",
    "user"=> $user,
    ],201);
  }
  public function login(Request $request){
    $valdited=$request->validate([
        'email'=>'required|email',
        'password'=>'required'
    ]);
    $user=User::where('email',$valdited['email'])->first();
    if(!$user || !password_verify($valdited['password'],$user['password'])){
 return response()->json(['message'=>'Invaild Credential']);
    }
    $token=$user->createToken($user->email)->plainTextToken;
    
     return response()->json([
    "message"=>"user login successfully",
    "user"=> $user,
    'token'=>$token
    ],201);
  }
  public function logout(Request $request){
    $request->user()->currentAccessToken()->delete();
     return response()->json([
    "message"=>"user logout successfully",
   
    
    ],200);
  }
  public function user(Request $request){
    return response()->json([
        'user'=>$request->user()
    ],200);
  }
  }

