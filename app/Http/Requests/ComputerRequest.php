<?php

namespace App\Http\Requests;

use App\Models\Computer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ComputerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $computer = $this->route('computer');
        $computerId = $computer instanceof Computer ? $computer->getKey() : $computer;

        return [
            'category_id' => 'required|exists:categories,id',
            'computer_brand' => ['required', 'string', 'max:100'],
            'computer_model' => ['required', 'string', 'max:100'],
            'barcode' => [
                'required',
                'string',
                'max:255',
                Rule::unique('computers', 'barcode')->ignore($computerId, 'id_computer'),
            ],
            'computer_price' => ['required', 'numeric', 'min:0'],
            'computer_ram_size' => ['required', 'integer', 'min:1', 'max:256'],
            'computer_is_laptop' => ['required', 'boolean'],
        ];
    }
}