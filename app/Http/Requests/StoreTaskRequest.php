<?php

namespace App\Http\Requests;

use App\Helpers\Helper;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class StoreTaskRequest extends FormRequest {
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
            'draft_post_id'       => 'nullable|exists:draft_posts,id',
            'task_name'           => 'required|string|max:255',
            'task_status'         => 'required|in:todo,inprocess,complete',
            'start_date'          => 'required|date',
            'end_date'            => 'required|date|after_or_equal:start_date',
            'priority'            => 'required|in:urgent,high,normal,low',
            'comment'             => 'required|string',
            'user_id'             => 'required|exists:users,id',

            //! DraftPost fields are nullable
            'platform'            => 'nullable|array',
            'platform.*'          => 'in:facebook,instagram,tiktok,youtube',
            'scheduling_date'     => 'nullable|date',
            'place'               => 'nullable|string|max:255',
            'link_to_chain_store' => 'nullable|url',
            'post_type'           => 'nullable|in:post,reel,story',
            'bulk_media_ids'      => 'nullable|array',
            'bulk_media_ids.*'    => 'exists:bulk_media,id',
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
