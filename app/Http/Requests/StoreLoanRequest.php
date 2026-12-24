<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLoanRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'item_id' => 'required|integer|exists:items,id',
            'quantity' => 'required|integer|min:1',
            'borrow_date' => 'required|date_format:Y-m-d|after_or_equal:today',
            'due_date' => 'required|date_format:Y-m-d|after_or_equal:borrow_date|before:9999-12-31',
            'user_id' => $this->user()->isAdmin() ? 'nullable|integer|exists:users,id,deleted_at,NULL' : 'exclude',
        ];
    }
}
