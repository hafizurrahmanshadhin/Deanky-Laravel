<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class BusinessInformationRequest extends FormRequest {
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array {
        // return [
        //     'question' => 'required|string|max:255',
        //     'type'     => 'required|in:text,textarea',
        //     'answer'   => 'nullable|string',
        // ];

        return [
            'data'            => 'required|array|min:1',
            'data.*.question' => 'required|string|max:255',
            'data.*.answer'   => 'nullable|string',
            'data.*.type'     => 'required|in:text,textarea',
        ];
    }
}
