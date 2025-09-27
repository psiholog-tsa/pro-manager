<?php

namespace Modules\Clients\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Helpers\CnpValidator;
use Modules\Clients\Models\Client;

class UpdateClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Se va verifica permisiunea 'patients.update_own' sau 'patients.update_all'
        return auth()->check();
    }

    public function rules(): array
    {
        $user = auth()->user();
        $cabinetId = $user->cabinet_id;
        $clientId = $this->route('client'); // ID-ul clientului care se editează
        
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'cnp' => [
                'nullable',
                'string',
                'size:13',
                'regex:/^[0-9]{13}$/',
                function ($attribute, $value, $fail) use ($cabinetId, $clientId) {
                    if ($value) {
                        // Validează CNP-ul
                        $validation = CnpValidator::validate($value);
                        if (!$validation['valid']) {
                            $fail('CNP invalid: ' . implode(', ', $validation['errors']));
                            return;
                        }
                        
                        // Verifică dacă CNP-ul există deja în cabinetul curent (excluzând clientul curent)
                        $existingClient = Client::where('cabinet_id', $cabinetId)
                            ->where('id', '!=', $clientId)
                            ->get()
                            ->filter(function ($client) use ($value) {
                                return $client->cnp === $value;
                            })
                            ->first();
                            
                        if ($existingClient) {
                            $fail('Un client cu acest CNP există deja în cabinetul curent.');
                        }
                    }
                },
            ],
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

    public function messages(): array
    {
        return [
            'cnp.size' => 'CNP-ul trebuie să conțină exact 13 cifre.',
            'cnp.regex' => 'CNP-ul poate conține doar cifre.',
        ];
    }

    /**
     * Pregătește datele pentru validare
     */
    public function prepareForValidation(): void
    {
        // Curăță CNP-ul (elimină spațiile și caracterele non-digitale)
        if ($this->cnp) {
            $this->merge([
                'cnp' => preg_replace('/[^0-9]/', '', $this->cnp)
            ]);
        }
    }
}
