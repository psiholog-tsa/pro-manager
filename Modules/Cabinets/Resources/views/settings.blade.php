@extends('adminlte::page')

@section('title', 'Setări Cabinet')

@section('content_header')
    <h1>Setări Cabinet: {{ $cabinet->name }}</h1>
@stop

@section('content')
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Informații Cabinet</h3>
        </div>

        <form action="{{ route('cabinet.update-settings') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name">Numele Cabinetului</label>
                            @if(auth()->user()->hasRole('SuperAdmin'))
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                       value="{{ old('name', $cabinet->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @else
                                <input type="text" class="form-control" value="{{ $cabinet->name }}" readonly>
                                <small class="form-text text-muted">Numele cabinetului nu poate fi modificat.</small>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="status">Status</label>
                            <input type="text" class="form-control" value="{{ ucfirst($cabinet->status) }}" readonly>
                        </div>
                    </div>
                </div>

                <hr>
                <h5>Informații Emitent (pentru documente)</h5>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="issuer_name">Numele Emitentului *</label>
                            <input type="text" name="issuer_name" class="form-control @error('issuer_name') is-invalid @enderror" 
                                   value="{{ old('issuer_name', $cabinet->issuer_name) }}" required>
                            @error('issuer_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="issuer_email">Email</label>
                            <input type="email" name="issuer_email" class="form-control @error('issuer_email') is-invalid @enderror" 
                                   value="{{ old('issuer_email', $cabinet->issuer_email) }}">
                            @error('issuer_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="issuer_phone">Telefon</label>
                            <input type="text" name="issuer_phone" class="form-control @error('issuer_phone') is-invalid @enderror" 
                                   value="{{ old('issuer_phone', $cabinet->issuer_phone) }}">
                            @error('issuer_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="issuer_tax_id">CUI</label>
                            @if(auth()->user()->hasRole('SuperAdmin'))
                                <input type="text" name="issuer_tax_id" class="form-control @error('issuer_tax_id') is-invalid @enderror" 
                                       value="{{ old('issuer_tax_id', $cabinet->issuer_tax_id) }}" required>
                                @error('issuer_tax_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @else
                                <input type="text" class="form-control" value="{{ $cabinet->issuer_tax_id }}" readonly>
                                <small class="form-text text-muted">CUI-ul nu poate fi modificat.</small>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="issuer_address">Adresa</label>
                    <textarea name="issuer_address" class="form-control @error('issuer_address') is-invalid @enderror" 
                              rows="3">{{ old('issuer_address', $cabinet->issuer_address) }}</textarea>
                    @error('issuer_address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="issuer_reg_code">Nr. Reg. Com.</label>
                            <input type="text" name="issuer_reg_code" class="form-control @error('issuer_reg_code') is-invalid @enderror" 
                                   value="{{ old('issuer_reg_code', $cabinet->issuer_reg_code) }}">
                            @error('issuer_reg_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="issuer_iban">IBAN</label>
                            <input type="text" name="issuer_iban" class="form-control @error('issuer_iban') is-invalid @enderror" 
                                   value="{{ old('issuer_iban', $cabinet->issuer_iban) }}">
                            @error('issuer_iban')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="issuer_bank">Banca</label>
                    <input type="text" name="issuer_bank" class="form-control @error('issuer_bank') is-invalid @enderror" 
                           value="{{ old('issuer_bank', $cabinet->issuer_bank) }}">
                    @error('issuer_bank')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr>
                <h5>Setări Documente</h5>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="default_aviz_series">Seria Implicită Avize</label>
                            <input type="text" name="default_aviz_series" class="form-control @error('default_aviz_series') is-invalid @enderror" 
                                   value="{{ old('default_aviz_series', $cabinet->default_aviz_series) }}">
                            @error('default_aviz_series')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="default_stamp_series">Seria Implicită Timbre</label>
                            <input type="text" name="default_stamp_series" class="form-control @error('default_stamp_series') is-invalid @enderror" 
                                   value="{{ old('default_stamp_series', $cabinet->default_stamp_series) }}">
                            @error('default_stamp_series')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Actualizează Setările</button>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">Înapoi la Dashboard</a>
            </div>
        </form>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
@stop
