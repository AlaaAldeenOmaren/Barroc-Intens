<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class QuoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'company_id' => ['required', 'exists:companies,id'],
            'product_id' => ['required', Rule::exists('products', 'id')->where('type', 'machine')],
            'quantity' => ['required', 'integer', 'min:1', 'max:999'],
            'bean_product_id' => ['required', Rule::exists('products', 'id')->where('type', 'bean')],
            'maintenance_contract' => ['boolean'],
            'maintenance_visits_per_year' => [Rule::requiredIf($this->boolean('maintenance_contract')), 'nullable', Rule::in([3, 5])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'Dit veld is verplicht.',
            'exists' => 'Kies een geldige optie.',
            'quantity.integer' => 'Vul een aantal in.',
            'quantity.min' => 'Minstens 1 machine.',
            'quantity.max' => 'Maximaal 999 machines.',
            'maintenance_visits_per_year.in' => 'Kies 3 of 5 keer per jaar.',
        ];
    }
}
