<?php

use App\Mail\mailgunmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('sendemail',function(){
Mail::to('belalhesham616@gmail.com')->send(new mailgunmail('hi my name is belal'));
return 'email has send suucesss';
});