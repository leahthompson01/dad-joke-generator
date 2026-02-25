<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVoteRequest extends FormRequest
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
            'joke_id' => ['required', 'exists:jokes,id'],
            'session_id' => ['required', 'string'],
            'current_joke1_id' => ['required', 'exists:jokes,id'],
            'current_joke2_id' => ['required', 'exists:jokes,id'],
        ];
    }
}
