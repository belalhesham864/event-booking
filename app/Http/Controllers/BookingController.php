<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingRequest;
use App\Http\Resources\BookingResourse;
use App\Models\Booking;
use App\Models\Event;
use GuzzleHttp\Psr7\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
   public function index(){
    return BookingResourse::collection(Booking::with('user')->paginate(10));
   }
   public function show(Booking $id){
    return new BookingResourse($id);
   }
   public function store(BookingRequest $request){
$data=$request->validated();
$event=Event::findOrFail($data['event_id'])->first();
if(!$event->is_active){
     return response()->json([
        'Message'=>'the event not active ']);
}
if($event->available_seats <=0){
    return response()->json([
        'Message'=>'the event not available_seats'],400);
}
if(Booking::where('event_id',$data['event_id'])->where('user_id',$data['user_id'])->exists()){
    return response()->json([
        'Message'=>'the event is alredy booking '],400);
}
$Booking=Booking::create($data);
$event->decrement('available_seats');
return response()->json([
    'message'=> new BookingResourse($Booking)
],200);
   }
   public function update(BookingRequest $request,Booking $booking){
       $data=$request->validated();
       $booking->update($data);
       return response()->json([
        'message'=>'the data updated successfuly',
    'data'=> new BookingResourse($booking),
       ]);
   }
   public function toggle(Booking $booking){
      $booking->is_active=!$booking->is_active;
      $booking->save();
      return response()->json([
        'message'=>'the  toggle conifrmed successfuly',
    'data'=> new BookingResourse($booking),
       ],200);
   }
   }

