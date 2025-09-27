@extends('adminlte::page')

@section('title', 'Editează Cabinet')

@section('content_header')
    <h1>
        <i class="fas fa-edit"></i> Editează Cabinet
        <small class="text-muted">{{ $cabinet->name }}</small>
    </h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-building"></i> Editează Cabinetul: {{ $cabinet->name }}
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('cabinets.show', $cabinet) }}" class="btn btn-info btn-sm">
                            <i class="fas fa-eye"></i> Vezi Detalii
                        </a>
                        <a href="{{ route('cabinets.index') }}" class="btn btn-default btn-sm">
                            <i class="fas fa-arrow-left"></i> Înapoi
                        </a>
                    </div>
                </div>

                <form method="POST" action="{{ route('cabinets.update', $cabinet) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle"></i> {{ session('success') }}
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <h5><i class="icon fas fa-ban"></i> Erori de validare:</h5>
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="row">
                            {{-- Informații de bază --}}
                            <div class="col-md-6">
                                <h5><i class="fas fa-building"></i> Informații Cabinet</h5>
                                
                                <div class="form-group">
                                    <label for="name">Nume Cabinet <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           id="name" 
                                           name="name" 
                                           value="{{ old('name', $cabinet->name) }}" 
                                           required>
                                    @error('name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="status">Status Cabinet <span class="text-danger">*</span></label>
                                    <select class="form-control @error('status') is-invalid @enderror" 
                                            id="status" 
                                            name="status" 
                                            required>
                                        <option value="active" {{ old('status', $cabinet->status) === 'active' ? 'selected' : '' }}>Activ</option>
                                        <option value="inactive" {{ old('status', $cabinet->status) === 'inactive' ? 'selected' : '' }}>Inactiv</option>
                                    </select>
                                    @error('status')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="issuer_tax_id">CUI</label>
                                    <input type="text" 
                                           class="form-control @error('issuer_tax_id') is-invalid @enderror" 
                                           id="issuer_tax_id" 
                                           name="issuer_tax_id" 
                                           value="{{ old('issuer_tax_id', $cabinet->issuer_tax_id) }}"
                                           placeholder="RO12345678">
                                    @error('issuer_tax_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="issuer_reg_code">Nr. Registru Comerțului</label>
                                    <input type="text" 
                                           class="form-control @error('issuer_reg_code') is-invalid @enderror" 
                                           id="issuer_reg_code" 
                                           name="issuer_reg_code" 
                                           value="{{ old('issuer_reg_code', $cabinet->issuer_reg_code) }}"
                                           placeholder="J40/1234/2023">
                                    @error('issuer_reg_code')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Informații emitent --}}
                            <div class="col-md-6">
                                <h5><i class="fas fa-user-tie"></i> Informații Emitent</h5>
                                
                                <div class="form-group">
                                    <label for="issuer_name">Nume Emitent</label>
                                    <input type="text" 
                                           class="form-control @error('issuer_name') is-invalid @enderror" 
                                           id="issuer_name" 
                                           name="issuer_name" 
                                           value="{{ old('issuer_name', $cabinet->issuer_name) }}"
                                           placeholder="Dr. Nume Prenume - Psiholog">
                                    @error('issuer_name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="issuer_email">Email Emitent</label>
                                    <input type="email" 
                                           class="form-control @error('issuer_email') is-invalid @enderror" 
                                           id="issuer_email" 
                                           name="issuer_email" 
                                           value="{{ old('issuer_email', $cabinet->issuer_email) }}"
                                           placeholder="contact@cabinet.ro">
                                    @error('issuer_email')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="issuer_phone">Telefon Emitent</label>
                                    <input type="text" 
                                           class="form-control @error('issuer_phone') is-invalid @enderror" 
                                           id="issuer_phone" 
                                           name="issuer_phone" 
                                           value="{{ old('issuer_phone', $cabinet->issuer_phone) }}"
                                           placeholder="021.123.4567">
                                    @error('issuer_phone')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="issuer_address">Adresă Emitent</label>
                                    <textarea class="form-control @error('issuer_address') is-invalid @enderror" 
                                              id="issuer_address" 
                                              name="issuer_address" 
                                              rows="3"
                                              placeholder="Strada, Nr., Sector/Oraș, Județ">{{ old('issuer_address', $cabinet->issuer_address) }}</textarea>
                                    @error('issuer_address')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Informații bancare --}}
                        <div class="row">
                            <div class="col-md-6">
                                <h5><i class="fas fa-university"></i> Informații Bancare</h5>
                                
                                <div class="form-group">
                                    <label for="issuer_iban">IBAN</label>
                                    <input type="text" 
                                           class="form-control @error('issuer_iban') is-invalid @enderror" 
                                           id="issuer_iban" 
                                           name="issuer_iban" 
                                           value="{{ old('issuer_iban', $cabinet->issuer_iban) }}"
                                           placeholder="RO49BTRL1234567890123456">
                                    @error('issuer_iban')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="issuer_bank">Bancă</label>
                                    <input type="text" 
                                           class="form-control @error('issuer_bank') is-invalid @enderror" 
                                           id="issuer_bank" 
                                           name="issuer_bank" 
                                           value="{{ old('issuer_bank', $cabinet->issuer_bank) }}"
                                           placeholder="Banca Transilvania">
                                    @error('issuer_bank')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Setări documente --}}
                            <div class="col-md-6">
                                <h5><i class="fas fa-file-alt"></i> Setări Documente</h5>
                                
                                <div class="form-group">
                                    <label for="default_aviz_series">Serie Avize</label>
                                    <input type="text" 
                                           class="form-control @error('default_aviz_series') is-invalid @enderror" 
                                           id="default_aviz_series" 
                                           name="default_aviz_series" 
                                           value="{{ old('default_aviz_series', $cabinet->default_aviz_series) }}"
                                           placeholder="PMO">
                                    @error('default_aviz_series')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="default_stamp_series">Serie Timbre</label>
                                    <input type="text" 
                                           class="form-control @error('default_stamp_series') is-invalid @enderror" 
                                           id="default_stamp_series" 
                                           name="default_stamp_series" 
                                           value="{{ old('default_stamp_series', $cabinet->default_stamp_series) }}"
                                           placeholder="A 2024">
                                    @error('default_stamp_series')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('cabinets.index') }}" class="btn btn-default">
                                <i class="fas fa-arrow-left"></i> Anulează
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Salvează Modificările
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
