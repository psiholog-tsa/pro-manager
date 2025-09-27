@extends('adminlte::page')

@section('title', 'Editează Aviz PMO/SN | Pro-Manager')

@section('content_header')
    <h1>
        <i class="fas fa-edit"></i> Editează Aviz PMO/SN
    </h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                Aviz {{ $aviz->series }}/{{ $aviz->number }} - {{ $aviz->employee_name }}
            </h3>
        </div>
        
        <form action="{{ route('avizeworksec.update', $aviz) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
                <div class="row">
                    <!-- Informații de bază -->
                    <div class="col-md-6">
                        <h5 class="text-primary mb-3">
                            <i class="fas fa-info-circle"></i> Informații de Bază
                        </h5>
                        
                        <div class="form-group">
                            <label for="client_id">Client <span class="text-danger">*</span></label>
                            <select name="client_id" id="client_id" class="form-control @error('client_id') is-invalid @enderror" required>
                                <option value="">Selectează clientul</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}" {{ old('client_id', $aviz->client_id) == $client->id ? 'selected' : '' }}>
                                        {{ $client->last_name }} {{ $client->first_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('client_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="issue_date">Data Emiterii <span class="text-danger">*</span></label>
                                    <input type="date" name="issue_date" id="issue_date" 
                                           class="form-control @error('issue_date') is-invalid @enderror" 
                                           value="{{ old('issue_date', $aviz->issue_date->format('Y-m-d')) }}" required>
                                    @error('issue_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="valid_until">Valabil Până</label>
                                    <input type="date" name="valid_until" id="valid_until" 
                                           class="form-control @error('valid_until') is-invalid @enderror" 
                                           value="{{ old('valid_until', $aviz->valid_until ? $aviz->valid_until->format('Y-m-d') : '') }}">
                                    @error('valid_until')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="status">Status <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                <option value="draft" {{ old('status', $aviz->status) == 'draft' ? 'selected' : '' }}>Ciornă</option>
                                <option value="issued" {{ old('status', $aviz->status) == 'issued' ? 'selected' : '' }}>Emis</option>
                                <option value="expired" {{ old('status', $aviz->status) == 'expired' ? 'selected' : '' }}>Expirat</option>
                                <option value="cancelled" {{ old('status', $aviz->status) == 'cancelled' ? 'selected' : '' }}>Anulat</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Informații angajat -->
                    <div class="col-md-6">
                        <h5 class="text-success mb-3">
                            <i class="fas fa-user"></i> Informații Angajat
                        </h5>
                        
                        <div class="form-group">
                            <label for="employee_name">Nume Angajat <span class="text-danger">*</span></label>
                            <input type="text" name="employee_name" id="employee_name" 
                                   class="form-control @error('employee_name') is-invalid @enderror" 
                                   value="{{ old('employee_name', $aviz->employee_name) }}" required>
                            @error('employee_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="employee_position">Funcția <span class="text-danger">*</span></label>
                            <input type="text" name="employee_position" id="employee_position" 
                                   class="form-control @error('employee_position') is-invalid @enderror" 
                                   value="{{ old('employee_position', $aviz->employee_position) }}" required>
                            @error('employee_position')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="employee_department">Departament</label>
                            <input type="text" name="employee_department" id="employee_department" 
                                   class="form-control @error('employee_department') is-invalid @enderror" 
                                   value="{{ old('employee_department', $aviz->employee_department) }}">
                            @error('employee_department')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="employee_cnp">CNP</label>
                            <input type="text" name="employee_cnp" id="employee_cnp" 
                                   class="form-control @error('employee_cnp') is-invalid @enderror" 
                                   value="{{ old('employee_cnp', $aviz->employee_cnp) }}" maxlength="13">
                            @error('employee_cnp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <!-- Informații companie -->
                    <div class="col-md-6">
                        <h5 class="text-warning mb-3">
                            <i class="fas fa-building"></i> Informații Companie
                        </h5>
                        
                        <div class="form-group">
                            <label for="company_name">Nume Companie <span class="text-danger">*</span></label>
                            <input type="text" name="company_name" id="company_name" 
                                   class="form-control @error('company_name') is-invalid @enderror" 
                                   value="{{ old('company_name', $aviz->company_name) }}" required>
                            @error('company_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="company_address">Adresa Companie <span class="text-danger">*</span></label>
                            <textarea name="company_address" id="company_address" rows="3" 
                                      class="form-control @error('company_address') is-invalid @enderror" required>{{ old('company_address', $aviz->company_address) }}</textarea>
                            @error('company_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="company_cui">CUI <span class="text-danger">*</span></label>
                            <input type="text" name="company_cui" id="company_cui" 
                                   class="form-control @error('company_cui') is-invalid @enderror" 
                                   value="{{ old('company_cui', $aviz->company_cui) }}" required>
                            @error('company_cui')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="company_contact_person">Persoană de Contact</label>
                                    <input type="text" name="company_contact_person" id="company_contact_person" 
                                           class="form-control @error('company_contact_person') is-invalid @enderror" 
                                           value="{{ old('company_contact_person', $aviz->company_contact_person) }}">
                                    @error('company_contact_person')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="company_phone">Telefon</label>
                                    <input type="text" name="company_phone" id="company_phone" 
                                           class="form-control @error('company_phone') is-invalid @enderror" 
                                           value="{{ old('company_phone', $aviz->company_phone) }}">
                                    @error('company_phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="company_email">Email</label>
                            <input type="email" name="company_email" id="company_email" 
                                   class="form-control @error('company_email') is-invalid @enderror" 
                                   value="{{ old('company_email', $aviz->company_email) }}">
                            @error('company_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Informații psiholog -->
                    <div class="col-md-6">
                        <h5 class="text-info mb-3">
                            <i class="fas fa-user-md"></i> Informații Psiholog
                        </h5>
                        
                        <div class="form-group">
                            <label for="psychologist_name">Nume Psiholog <span class="text-danger">*</span></label>
                            <input type="text" name="psychologist_name" id="psychologist_name" 
                                   class="form-control @error('psychologist_name') is-invalid @enderror" 
                                   value="{{ old('psychologist_name', $aviz->psychologist_name) }}" required>
                            @error('psychologist_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="psychologist_license_number">Număr Licență</label>
                            <input type="text" name="psychologist_license_number" id="psychologist_license_number" 
                                   class="form-control @error('psychologist_license_number') is-invalid @enderror" 
                                   value="{{ old('psychologist_license_number', $aviz->psychologist_license_number) }}">
                            @error('psychologist_license_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="psychologist_signature_date">Data Semnăturii <span class="text-danger">*</span></label>
                            <input type="date" name="psychologist_signature_date" id="psychologist_signature_date" 
                                   class="form-control @error('psychologist_signature_date') is-invalid @enderror" 
                                   value="{{ old('psychologist_signature_date', $aviz->psychologist_signature_date->format('Y-m-d')) }}" required>
                            @error('psychologist_signature_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <!-- Rezultate evaluare -->
                    <div class="col-12">
                        <h5 class="text-dark mb-3">
                            <i class="fas fa-clipboard-check"></i> Rezultate Evaluare
                        </h5>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="evaluation_results">Rezultate Evaluare</label>
                                    <textarea name="evaluation_results" id="evaluation_results" rows="4" 
                                              class="form-control @error('evaluation_results') is-invalid @enderror">{{ old('evaluation_results', $aviz->evaluation_results) }}</textarea>
                                    @error('evaluation_results')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="recommendations">Recomandări</label>
                                    <textarea name="recommendations" id="recommendations" rows="4" 
                                              class="form-control @error('recommendations') is-invalid @enderror">{{ old('recommendations', $aviz->recommendations) }}</textarea>
                                    @error('recommendations')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="restrictions">Restricții</label>
                                    <textarea name="restrictions" id="restrictions" rows="4" 
                                              class="form-control @error('restrictions') is-invalid @enderror">{{ old('restrictions', $aviz->restrictions) }}</textarea>
                                    @error('restrictions')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="observations">Observații</label>
                                    <textarea name="observations" id="observations" rows="4" 
                                              class="form-control @error('observations') is-invalid @enderror">{{ old('observations', $aviz->observations) }}</textarea>
                                    @error('observations')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <div class="d-flex justify-content-between">
                    <a href="{{ route('avizeworksec.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Înapoi
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Actualizează Aviz
                    </button>
                </div>
            </div>
        </form>
    </div>
@stop
