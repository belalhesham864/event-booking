<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
       if($this->user()->role=='admin'){
        return true;
       }
       return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        if($this->isMethod('put')){
   return [
           'event_id'=>'nullable|numeric|exists:events,id',
           'user_id'=>'nullable|numeric|exists:users,id', 
        ];
        }else{
   return [
           'event_id'=>'required|numeric|exists:events,id',
           'user_id'=>'required|numeric|exists:users,id', 


        ];
        }
     
    }
}
