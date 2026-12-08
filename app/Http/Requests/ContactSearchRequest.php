<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactSearchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $input = [];

        foreach (['keyword', 'gender', 'category_id', 'date', 'per_page'] as $field) {
            if ($this->has($field) && $this->input($field) === '') {
                $input[$field] = null;
            }
        }

        if ($this->has('gender') && (string) $this->input('gender') === '0') {
            $input['gender'] = null;
        }

        if (! empty($input)) {
            $this->merge($input);
        }
    }

    public function rules(): array
    {
        return [
            'keyword' => ['nullable', 'string', 'max:255'],
            'gender' => ['nullable', 'integer', 'in:1,2,3'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'date' => ['nullable', 'date'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'keyword.string' => '検索キーワードは文字列で入力してください。',
            'keyword.max' => '検索キーワードは255文字以内で入力してください。',
            'gender.integer' => '性別の指定が不正です。',
            'gender.in' => '性別の選択値が不正です。',
            'category_id.integer' => 'お問い合わせの種類の指定が不正です。',
            'category_id.exists' => '選択されたお問い合わせの種類が存在しません。',
            'date.date' => '日付の形式が正しくありません。',
            'per_page.integer' => '表示件数は整数で指定してください。',
            'per_page.min' => '表示件数は1件以上で指定してください。',
            'per_page.max' => '表示件数は100件以下で指定してください。',
        ];
    }
}
