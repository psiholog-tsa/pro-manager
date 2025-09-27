@extends('adminlte::page')

@section('title', 'Adaugă Client')

@section('content_header')
    <h1>Adaugă Client Nou</h1>
@stop

@section('content')
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Date Personale</h3>
        </div>

        <form action="{{ route('clients.store') }}" method="POST">
            @csrf
            <div class="card-body">
                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="first_name">Prenume *</label>
                        <input type="text" name="first_name" class="form-control" value="{{ old('first_name') }}" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="last_name">Nume *</label>
                        <input type="text" name="last_name" class="form-control" value="{{ old('last_name') }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-md-4">
                        <label for="cnp">CNP</label>
                        <input type="text" name="cnp" id="cnp" class="form-control" value="{{ old('cnp') }}" maxlength="13" placeholder="Introduceți CNP-ul (13 cifre)">
                        <small class="form-text text-muted" id="cnp-help"></small>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="email">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="phone">Telefon</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-md-4">
                        <label for="birth_date">Data nașterii</label>
                        <input type="date" name="birth_date" id="birth_date" class="form-control" value="{{ old('birth_date') }}">
                        <small class="form-text text-muted">Se completează automat din CNP</small>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="id_series">Seria CI</label>
                        <input type="text" name="id_series" class="form-control" value="{{ old('id_series') }}">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="id_number">Numărul CI</label>
                        <input type="text" name="id_number" class="form-control" value="{{ old('id_number') }}">
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="locality">Localitatea</label>
                        <input type="text" name="locality" class="form-control" value="{{ old('locality') }}">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="county">Județul</label>
                        <input type="text" name="county" class="form-control" value="{{ old('county') }}">
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-md-8">
                        <label for="street">Strada</label>
                        <input type="text" name="street" class="form-control" value="{{ old('street') }}">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="street_no">Numărul</label>
                        <input type="text" name="street_no" class="form-control" value="{{ old('street_no') }}">
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="registry_no">Numărul de înregistrare</label>
                        <input type="text" name="registry_no" class="form-control" value="{{ old('registry_no') }}">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="record_date">Data înregistrării</label>
                        <input type="date" name="record_date" class="form-control" value="{{ old('record_date', now()->format('Y-m-d')) }}">
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Înregistrează Clientul</button>
            </div>
        </form>
    </div>
@stop

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const cnpInput = document.getElementById('cnp');
    const birthDateInput = document.getElementById('birth_date');
    const cnpHelp = document.getElementById('cnp-help');
    
    // Permite doar cifre în câmpul CNP
    cnpInput.addEventListener('input', function(e) {
        // Elimină caracterele non-digitale
        this.value = this.value.replace(/[^0-9]/g, '');
        
        // Limitează la 13 caractere
        if (this.value.length > 13) {
            this.value = this.value.substring(0, 13);
        }
        
        // Validează și completează data nașterii
        validateAndFillBirthDate();
    });
    
    function validateAndFillBirthDate() {
        const cnp = cnpInput.value;
        cnpHelp.textContent = '';
        cnpInput.classList.remove('is-invalid', 'is-valid');
        
        if (cnp.length === 13) {
            // Validează CNP-ul și extrage data nașterii
            const validation = validateCNP(cnp);
            
            if (validation.valid) {
                birthDateInput.value = validation.birthDate;
                cnpHelp.textContent = 'CNP valid: ' + validation.sexInfo;
                cnpHelp.className = 'form-text text-success';
                cnpInput.classList.add('is-valid');
                
                // Verifică în baza de date dacă CNP-ul există deja
                checkCnpInDatabase(cnp);
            } else {
                cnpHelp.textContent = 'CNP invalid: ' + validation.errors.join(', ');
                cnpHelp.className = 'form-text text-danger';
                cnpInput.classList.add('is-invalid');
                birthDateInput.value = '';
            }
        } else if (cnp.length > 0) {
            cnpHelp.textContent = 'CNP incomplet (necesar: 13 cifre)';
            cnpHelp.className = 'form-text text-warning';
        }
    }
    
    function checkCnpInDatabase(cnp) {
        // Adaugă loading indicator
        cnpHelp.textContent = 'Verifică CNP-ul în baza de date...';
        cnpHelp.className = 'form-text text-info';
        
        // Face request AJAX pentru verificarea CNP-ului
        fetch('{{ route("clients.check-cnp") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                cnp: cnp
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.exists) {
                // CNP-ul există deja
                cnpHelp.textContent = '⚠️ ' + data.message + ' (Client: ' + data.client_name + ')';
                cnpHelp.className = 'form-text text-danger';
                cnpInput.classList.remove('is-valid');
                cnpInput.classList.add('is-invalid');
                
                // Arată alerta
                showCnpAlert(data.message, data.client_name);
            } else {
                // CNP-ul este disponibil
                cnpHelp.textContent = '✅ CNP valid și disponibil pentru acest cabinet';
                cnpHelp.className = 'form-text text-success';
                cnpInput.classList.remove('is-invalid');
                cnpInput.classList.add('is-valid');
            }
        })
        .catch(error => {
            console.error('Eroare la verificarea CNP-ului:', error);
            cnpHelp.textContent = 'CNP valid, dar nu s-a putut verifica unicitatea';
            cnpHelp.className = 'form-text text-warning';
        });
    }
    
    function showCnpAlert(message, clientName) {
        // Creează și afișează alerta
        const alertHtml = `
            <div class="alert alert-warning alert-dismissible fade show" role="alert" style="margin-top: 10px;">
                <strong>CNP deja existent!</strong><br>
                ${message}<br>
                <strong>Client existent:</strong> ${clientName}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        `;
        
        // Elimină alerta anterioară dacă există
        const existingAlert = document.querySelector('.alert-warning');
        if (existingAlert) {
            existingAlert.remove();
        }
        
        // Adaugă alerta nouă după câmpul CNP
        cnpInput.parentNode.insertAdjacentHTML('afterend', alertHtml);
        
        // Auto-dismiss după 10 secunde
        setTimeout(() => {
            const alert = document.querySelector('.alert-warning');
            if (alert) {
                alert.remove();
            }
        }, 10000);
    }
    
    function validateCNP(cnp) {
        // Verifică lungimea
        if (cnp.length !== 13 || !/^[0-9]{13}$/.test(cnp)) {
            return {
                valid: false,
                errors: ['CNP-ul trebuie să conțină exact 13 cifre'],
                birthDate: null,
                sexInfo: ''
            };
        }
        
        // Extrage componentele
        const sex = cnp[0];
        const year = parseInt(cnp.substring(1, 3));
        const month = parseInt(cnp.substring(3, 5));
        const day = parseInt(cnp.substring(5, 7));
        const county = parseInt(cnp.substring(7, 9));
        const control = parseInt(cnp[12]);
        
        const errors = [];
        
        // Verifică sexul
        if (!['1', '2', '3', '4', '5', '6', '7', '8'].includes(sex)) {
            errors.push('Prima cifră invalidă');
        }
        
        // Verifică luna
        if (month < 1 || month > 12) {
            errors.push('Luna invalidă');
        }
        
        // Verifică ziua
        if (day < 1 || day > 31) {
            errors.push('Ziua invalidă');
        }
        
        // Verifică județul
        if (county < 1 || county > 52) {
            errors.push('Județul invalid');
        }
        
        // Determină anul complet
        let fullYear;
        if (['1', '2', '3', '4'].includes(sex)) {
            fullYear = 1900 + year;
        } else if (['5', '6', '7', '8'].includes(sex)) {
            fullYear = 2000 + year;
        }
        
        // Verifică dacă data este validă
        const date = new Date(fullYear, month - 1, day);
        if (date.getFullYear() !== fullYear || date.getMonth() !== month - 1 || date.getDate() !== day) {
            errors.push('Data invalidă');
        }
        
        // Verifică cifra de control
        if (!validateControlDigit(cnp)) {
            errors.push('Cifra de control invalidă');
        }
        
        if (errors.length > 0) {
            return {
                valid: false,
                errors: errors,
                birthDate: null,
                sexInfo: ''
            };
        }
        
        // Formatează data nașterii
        const birthDate = fullYear + '-' + 
                         month.toString().padStart(2, '0') + '-' + 
                         day.toString().padStart(2, '0');
        
        // Determină informația despre sex
        const sexInfo = {
            '1': 'Bărbat născut între 1900-1999',
            '2': 'Femeie născută între 1900-1999',
            '3': 'Bărbat născut între 1800-1899',
            '4': 'Femeie născută între 1800-1899',
            '5': 'Bărbat născut între 2000-2099',
            '6': 'Femeie născută între 2000-2099',
            '7': 'Rezident străin bărbat',
            '8': 'Rezident străin femeie'
        }[sex] || 'Necunoscut';
        
        return {
            valid: true,
            errors: [],
            birthDate: birthDate,
            sexInfo: sexInfo
        };
    }
    
    function validateControlDigit(cnp) {
        const weights = [2, 7, 9, 1, 4, 6, 3, 5, 8, 2, 7, 9];
        let sum = 0;
        
        for (let i = 0; i < 12; i++) {
            sum += parseInt(cnp[i]) * weights[i];
        }
        
        const remainder = sum % 11;
        // Algoritmul corect pentru cifra de control CNP românesc
        const controlDigit = remainder < 10 ? remainder : 1;
        
        return controlDigit === parseInt(cnp[12]);
    }
    
    // Validează la încărcarea paginii dacă există deja un CNP
    if (cnpInput.value) {
        validateAndFillBirthDate();
    }
});
</script>
@endpush
