<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventRequest;
use App\Http\Resources\EVENTResource;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(){
     return EVENTResource::collection(Event::with('category')->paginate(10));
    }
    public function show(Event $id){
        return new EVENTResource($id);
    }
    public function store(EventRequest $request){
        $valdited=$request->validated();
        $Event=  Event::create($valdited);
        return new EVENTResource($Event);
    }
    public function update(EventRequest $request, Event $Event){

  $data=$request->validated();
  $Event->update($data);
  return new EVENTResource($Event);
    }
    public function deleted(Event $Event){
        $Event->delete();
        return response()->json([
            'message'=>'the Event deleted successfuly'],200);
    }
public function toggle(Event $Event){
    $Event->is_active=!$Event->is_active;
    $Event->save();
    return new EVENTResource($Event);
}
}
