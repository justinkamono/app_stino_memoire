<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Illuminate\Support\Facades\Auth;

class MovementRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'article_id' => 'required|exists:articles,id',
            'quantity' => 'required|integer|min:0',
            'movement_type' => 'required|in:entree,sortie',
            'transaction_date' => 'nullable|date',
            'production_tonnage' => 'nullable|numeric|min:0',
            'reference_jde' => 'nullable|string|max:255',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('quantity')) {
            $this->merge([
                'quantity' => abs((int) $this->input('quantity')),
            ]);
        }

        if (!$this->filled('transaction_date')) {
            $this->merge([
                'transaction_date' => now()->toDateTimeString(),
            ]);
        }
    }
}
