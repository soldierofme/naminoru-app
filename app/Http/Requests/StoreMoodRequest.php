<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMoodRequest extends FormRequest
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
            'mood_code' => 'required|integer|between:1,5',
            'family_member_id' => 'required|exists:family_members,id',
        ];
    }
    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'mood_code.required' => '気分コードは必須です。',
            'mood_code.integer' => '気分コードは整数でなければなりません。',
            'mood_code.between' => '気分コードは1から5の間でなければなりません。',
            'family_member_id.required' => '家族メンバーIDは必須です。',
            'family_member_id.exists' => '指定された家族メンバーIDは存在しません。',
        ];
    }
}
