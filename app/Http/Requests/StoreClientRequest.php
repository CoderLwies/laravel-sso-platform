<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'redirect_uri' => 'required|url',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => '请输入子系统名称',
            'redirect_uri.required' => '请输入回调地址',
            'redirect_uri.url' => '回调地址格式不正确',
        ];
    }
}
