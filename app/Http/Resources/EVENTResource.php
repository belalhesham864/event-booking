<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Resources\CategoryResource;
use Illuminate\Http\Resources\Json\JsonResource;

class EVENTResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return
        [
            'id'=>"event-$this->id",
            'title'=>$this->title,
            'description'=>$this->description,
            'location'=>$this->location,
            'date'=>Carbon::parse($this->date)->format('Y-m-d'),
            'available_seats'=>$this->available_seats,
            'created_at'=>$this->created_at->diffForHumans(),
            'updated_at'=>$this->updated_at->diffForHumans(),
            'category'=> new CategoryResource($this->category),
        ] ;
    }
}
