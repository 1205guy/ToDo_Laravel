<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        // 誰でもこのバリデーションを使えるように true にする
        // (特定のユーザーに制限したい場合はここにロジックを書けます)
        return true; 
    }

    public function rules(): array
    {
        return [
            'title'        => 'required|string|max:255',
            'description'  => 'required|string', 
            'is_completed' => 'nullable|boolean',
        ];
    }
}
