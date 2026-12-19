<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rule = $this->isMethod("PATCH") ? "sometimes|required" : "required";

        return [
            "name" => $rule . "|string|max:100",
            "price" => $rule . "|integer|min:0",
            "stock" => $rule . "|integer|min:0",
        ];
    }
}