@extends('adminlte::page')

@section('title', 'Adaugă Cabinet Nou')

@section('content_header')
    <h1>Adaugă Cabinet Nou</h1>
@stop

@section('content')
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Informații Cabinet și Owner</h3>
        </div>

        <form action="{{ route('cabinets.store') }}" method="POST">
            @csrf
            <div class="card-body">
                <!-- Informații Cabinet -->
                <h5 class="mb-3">
                    <i class="fas fa-building"></i> Informații Cabinet
                </h5>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name">Numele Cabinetului *</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Informații Owner -->
                <hr>
                <h5 class="mb-3">
                    <i class="fas fa-user-shield"></i> Informații Owner
                </h5>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="owner_name">Numele Owner-ului *</label>
                            <input type="text" name="owner_name" class="form-control @error('owner_name') is-invalid @enderror" 
                                   value="{{ old('owner_name') }}" required>
                            @error('owner_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="owner_email">Email Owner *</label>
                            <input type="email" name="owner_email" class="form-control @error('owner_email') is-invalid @enderror" 
                                   value="{{ old('owner_email') }}" required>
                            @error('owner_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="owner_password">Parola Owner *</label>
                            <input type="password" name="owner_password" class="form-control @error('owner_password') is-invalid @enderror" 
                                   required>
                            @error('owner_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="owner_password_confirmation">Confirmă Parola *</label>
                            <input type="password" name="owner_password_confirmation" class="form-control" required>
                        </div>
                    </div>
                </div>

                <!-- Informații Emitent (opțional) -->
                <hr>
                <h5 class="mb-3">
                    <i class="fas fa-file-medical"></i> Informații Emitent (opțional)
                </h5>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="issuer_name">Numele Emitentului</label>
                            <input type="text" name="issuer_name" class="form-control @error('issuer_name') is-invalid @enderror" 
                                   value="{{ old('issuer_name') }}">
                            @error('issuer_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="issuer_email">Email Emitent</label>
                            <input type="email" name="issuer_email" class="form-control @error('issuer_email') is-invalid @enderror" 
                                   value="{{ old('issuer_email') }}">
                            @error('issuer_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="issuer_phone">Telefon Emitent</label>
                            <input type="text" name="issuer_phone" class="form-control @error('issuer_phone') is-invalid @enderror" 
                                   value="{{ old('issuer_phone') }}">
                            @error('issuer_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="issuer_tax_id">CUI</label>
                            <input type="text" name="issuer_tax_id" class="form-control @error('issuer_tax_id') is-invalid @enderror" 
                                   value="{{ old('issuer_tax_id') }}">
                            @error('issuer_tax_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="issuer_address">Adresa Emitentului</label>
                    <textarea name="issuer_address" class="form-control @error('issuer_address') is-invalid @enderror" 
                              rows="3">{{ old('issuer_address') }}</textarea>
                    @error('issuer_address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="issuer_reg_code">Nr. Reg. Com.</label>
                            <input type="text" name="issuer_reg_code" class="form-control @error('issuer_reg_code') is-invalid @enderror" 
                                   value="{{ old('issuer_reg_code') }}">
                            @error('issuer_reg_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="issuer_iban">IBAN</label>
                            <input type="text" name="issuer_iban" class="form-control @error('issuer_iban') is-invalid @enderror" 
                                   value="{{ old('issuer_iban') }}">
                            @error('issuer_iban')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="issuer_bank">Banca</label>
                    <input type="text" name="issuer_bank" class="form-control @error('issuer_bank') is-invalid @enderror" 
                           value="{{ old('issuer_bank') }}">
                    @error('issuer_bank')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Setări Documente (opțional) -->
                <hr>
                <h5 class="mb-3">
                    <i class="fas fa-cog"></i> Setări Documente (opțional)
                </h5>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="default_aviz_series">Seria Implicită Avize</label>
                            <input type="text" name="default_aviz_series" class="form-control @error('default_aviz_series') is-invalid @enderror" 
                                   value="{{ old('default_aviz_series') }}">
                            @error('default_aviz_series')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="default_stamp_series">Seria Implicită Timbre</label>
                            <input type="text" name="default_stamp_series" class="form-control @error('default_stamp_series') is-invalid @enderror" 
                                   value="{{ old('default_stamp_series') }}">
                            @error('default_stamp_series')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <strong>Notă:</strong> Owner-ul va fi creat automat și va primi rolul de "Owner" pentru acest cabinet. El va putea apoi adăuga psihologi și clienți în cabinetul său.
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Creează Cabinet
                </button>
                <a href="{{ route('cabinets.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Înapoi la Lista Cabinete
                </a>
            </div>
        </form>
    </div>
@stop
