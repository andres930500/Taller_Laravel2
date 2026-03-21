<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ComputerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'computer_brand' => ['required', 'string', 'max:100'],
            'computer_model' => ['required', 'string', 'max:100'],
            'computer_price' => ['required', 'numeric', 'min:0'],
            'computer_ram_size' => ['required', 'integer', 'min:1', 'max:256'],
            'computer_is_laptop' => ['required', 'boolean'],
        ];
    }
}