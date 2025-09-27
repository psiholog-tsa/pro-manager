<?php

namespace Modules\AvizeWorkSec\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAvizeWorkSecRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'client_id' => 'nullable|exists:clients,id',
            'nrcrt' => 'nullable|integer',
            'nraviz' => 'nullable|string|max:50',
            'nrcontr' => 'nullable|string|max:50',
            'dataaviz' => 'nullable|date',
            'datacontract' => 'nullable|date',
            'invederea' => 'nullable|string',
            'apt_inapt' => 'nullable|string|max:10',
            'alteconcluzii' => 'nullable|string',
            'concluziiapt' => 'nullable|string',
            'concluziiinapt' => 'nullable|string',
            'concluziialte' => 'nullable|string',
            'observatii' => 'nullable|string',
            'recomandari' => 'nullable|string',
            'timbre' => 'nullable|string|max:50',
            'specialitatea' => 'nullable|string|max:100',
            'obiectul_contractului' => 'nullable|string',
            'nota' => 'nullable|string',
            'durata_contractului' => 'nullable|string|max:100',
            'pret_per_sedinta' => 'nullable|numeric|min:0',
            'numar_sedinte' => 'nullable|integer|min:0',
            'clauze_suplimentare' => 'nullable|string',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'client_id.required' => 'Selectați un client.',
            'client_id.exists' => 'Clientul selectat nu există.',
            'nrcrt.integer' => 'Numărul curent trebuie să fie un număr întreg.',
            'nraviz.string' => 'Numărul avizului trebuie să fie un text.',
            'nraviz.max' => 'Numărul avizului nu poate depăși 50 de caractere.',
            'nrcontr.string' => 'Numărul contractului trebuie să fie un text.',
            'nrcontr.max' => 'Numărul contractului nu poate depăși 50 de caractere.',
            'dataaviz.date' => 'Data avizului trebuie să fie o dată validă.',
            'datacontract.date' => 'Data contractului trebuie să fie o dată validă.',
            'apt_inapt.max' => 'Valoarea apt/inapt nu poate depăși 10 caractere.',
            'timbre.max' => 'Timbrele nu pot depăși 50 de caractere.',
            'specialitatea.max' => 'Specialitatea nu poate depăși 100 de caractere.',
            'durata_contractului.max' => 'Durata contractului nu poate depăși 100 de caractere.',
            'pret_per_sedinta.numeric' => 'Prețul per ședință trebuie să fie un număr.',
            'pret_per_sedinta.min' => 'Prețul per ședință nu poate fi negativ.',
            'numar_sedinte.integer' => 'Numărul de ședințe trebuie să fie un număr întreg.',
            'numar_sedinte.min' => 'Numărul de ședințe nu poate fi negativ.',
        ];
    }
}
