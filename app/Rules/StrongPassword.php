<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class StrongPassword implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $value = (string) $value;

        if (strlen($value) < 8) {
            $fail('密码长度至少 8 位');
            return;
        }

        if (!preg_match('/[A-Z]/', $value)) {
            $fail('密码必须包含至少一个大写字母');
            return;
        }

        if (!preg_match('/[a-z]/', $value)) {
            $fail('密码必须包含至少一个小写字母');
            return;
        }

        if (!preg_match('/[0-9]/', $value)) {
            $fail('密码必须包含至少一个数字');
            return;
        }
    }
}
