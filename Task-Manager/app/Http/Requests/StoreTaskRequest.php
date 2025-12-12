<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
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
           'title'=>'required|string ',
           'description'=>'required_if:priority,2|string ',
           'priority'=>'required '
        ];
    }
    public function messages()
    {
        return [
            'between'=>'you excceded the faculty values',
            'required'=>'the field must be entered '
        ];
    }
}
