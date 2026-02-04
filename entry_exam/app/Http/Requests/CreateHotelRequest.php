<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateHotelRequest extends FormRequest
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
            'hotel_name' => 'required|string|max:255',
            'prefecture_id' => 'required|integer|exists:prefectures,prefecture_id',
            'file_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }

    /**
     * Return validation messages.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'hotel_name.required' => 'ホテル名は必須項目です。',
            'hotel_name.string' => 'ホテル名は文字列である必要があります。',
            'hotel_name.max' => 'ホテル名は255文字以内で入力してください。',
            'prefecture_id.required' => '都道府県IDは必須項目です。',
            'prefecture_id.integer' => '都道府県IDは整数である必要があります。',
            'prefecture_id.exists' => '選択された都道府県IDは存在しません。',
            'file_path.image' => 'ファイルは画像である必要があります。',
            'file_path.mimes' => 'ファイル形式は jpeg, png, jpg, gif である必要があります。',
            'file_path.max' => 'ファイルサイズは2MB以下である必要があります。',
        ];
    }
}
