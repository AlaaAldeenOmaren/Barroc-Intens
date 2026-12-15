<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TicketUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'product_id' => ['nullable', 'exists:products,id'],
            'type' => ['required', 'in:breakdown,periodic_maintenance'],
            'priority' => ['required', 'in:low,normal,high'],
            'status' => ['required', 'in:new,scheduled,completed'],
            'scheduled_at' => ['nullable', 'date', 'required_if:status,scheduled'],
            'description' => ['required', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'Dit veld is verplicht.',
            'required_if' => 'Vul een datum in voor een ingeplande storing.',
            'max' => 'Maximaal :max tekens.',
            'date' => 'Vul een geldige datum in.',
            'in' => 'Deze keuze bestaat niet.',
            'exists' => 'Deze keuze bestaat niet.',
        ];
    }
}
