<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //'user_id'=>'exists:users,id|required',
            'phone'=>'required|string|max:10',
            'address'=>'nullable|string',
            'data_of_birth'=>'nullable|data',
            'pio'=>'nullable|string',
            'image'=>'required|image|mimes:png,jpg,jpeg,gif|max:2048'
        ];
    }
    public function messages()
    {
        return[
            'exists'=>'the Id dont found',
            'max'=>'the max number 10'
        ];
    }
}
