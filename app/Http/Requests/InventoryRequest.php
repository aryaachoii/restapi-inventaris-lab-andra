<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InventoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rule = $this->isMethod('PATCH') ? 'sometimes|required' : 'required';

        return [
            'name' => $rule . '|string|max:100',
            'condition' => $rule . '|string|in:Baik,Rusak Ringan,Rusak Berat',
            'quantity' => $rule . '|integer|min:0',
        ];
    }
}