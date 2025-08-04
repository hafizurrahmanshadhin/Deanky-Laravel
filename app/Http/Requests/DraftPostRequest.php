<?php

namespace App\Http\Requests;

use App\Helpers\Helper;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class DraftPostRequest extends FormRequest {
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
        return [
            'platform'            => 'required|array',
            'platform.*'          => 'in:facebook,instagram,tiktok,youtube',
            'scheduling_date'     => 'required|date',
            'title'               => 'required|string|max:255',
            'place'               => 'nullable|string|max:255',
            'link_to_chain_store' => 'nullable|url',
            'post_type'           => 'required|in:post,reel,story',
            'bulk_media_ids'      => 'nullable|array',
            'bulk_media_ids.*'    => 'exists:bulk_media,id',
            'draft_post_video'    => 'nullable|array',
            'draft_post_video.*'  => 'integer|exists:draft_post_video_types,id',
        ];
    }

    /**
     * Handle a failed validation attempt.
     *
     * @param Validator $validator
     * @return void
     *
     * @throws HttpResponseException
     */
    protected function failedValidation(Validator $validator): void {
        throw new HttpResponseException(
            Helper::jsonResponse(false, 'Validation Failed', 422, ['errors' => $validator->errors()])
        );
    }
}
