<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TicketNoteRequest extends FormRequest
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
            'note' => ['required', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'Schrijf eerst een notitie.',
            'max' => 'Maximaal :max tekens.',
        ];
    }
}
