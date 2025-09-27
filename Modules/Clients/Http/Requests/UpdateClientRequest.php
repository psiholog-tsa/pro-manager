<?php

namespace Modules\Clients\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Se va verifica permisiunea 'patients.update_own' sau 'patients.update_all'
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'cnp' => 'nullable|string|max:13',
            'birth_date' => 'nullable|date',
            'id_series' => 'nullable|string|max:10',
            'id_number' => 'nullable|string|max:20',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'street' => 'nullable|string|max:255',
            'street_no' => 'nullable|string|max:10',
            'locality' => 'nullable|string|max:255',
            'county' => 'nullable|string|max:255',
            'registry_no' => 'nullable|string|max:50',
            'record_date' => 'nullable|date',
        ];
    }
}
