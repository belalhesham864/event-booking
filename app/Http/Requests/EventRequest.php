<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EventRequest extends FormRequest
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
        'title'=>'nullable|string|min:2',
        'description'=>'nullable|string|min:10|max:200',
        'location'=>'nullable|string|min:2',
        'location'=>'nullable|string|min:2',
        'date'=>'nullable|date',
        'available_seats'=>'nullable|numeric|min:1',
        'category_id'=>'nullable|numeric|exists:categories,id'

        ];
    }else{
          return [
        'title'=>'required|string|min:2',
        'description'=>'required|string|min:10|max:200',
        'location'=>'required|string|min:2',
        'location'=>'required|string|min:2',
        'date'=>'required|date',
        'available_seats'=>'required|numeric|min:1',
        'category_id'=>'required|numeric|exists:categories,id'

        ];
    }
}

}
