<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLoanStatusRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'status' => 'required|in:approved,rejected,borrowed,returned',
            'alasan' => 'required_if:status,rejected|nullable|string|max:255',
            'return_condition' => 'nullable|in:baik,rusak,hilang|prohibits:baik,rusak,hilang',
            'baik' => 'nullable|integer|min:0',
            'rusak' => 'nullable|integer|min:0',
            'hilang' => 'nullable|integer|min:0',
        ];
    }
}
