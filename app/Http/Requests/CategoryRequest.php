<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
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
        if($this->isMethod('post')){

            return [
                'name'=>"required|string|max:50"
            ];
        }else{
            return [
                'name'=>"string|nullable|max:50"
            ];

        }
    }
    public function messages()
    {
        return[
        'name.required'=>'your must enter category name',
        ];
}
}
