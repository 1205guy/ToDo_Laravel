<?php

namespace App\Http\Requests;

class PutTaskRequest extends TaskRequest
{
    public function authorize(): bool
    {
        return true; // 誰でも
    }

    // 更新の時だけ'sometimes'を追加し、バリデーションを実行
    public function rules(): array
    {
        // 親のTaskRequestのルールをオーバーライド
        $rules = parent::rules();

        foreach ($rules as $key => $rule) {
            $rules[$key] = 'sometimes|'.$rule;
        }

        return $rules;
    }
}
