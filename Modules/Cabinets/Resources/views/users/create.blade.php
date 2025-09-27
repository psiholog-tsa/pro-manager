@extends('adminlte::page')

@section('title', 'Adaugă Psiholog')

@section('content_header')
    <h1>Adaugă Psiholog Nou</h1>
@stop

@section('content')
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Informații Psiholog</h3>
        </div>

        <form action="{{ route('cabinet.users.store') }}" method="POST">
            @csrf
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name">Numele Complet *</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="email">Adresa Email *</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="password">Parola *</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                                   required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="password_confirmation">Confirmă Parola *</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>
                </div>

                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <strong>Notă:</strong> Psihologul va fi adăugat automat la cabinetul dumneavoastră și va primi rolul de "Psiholog".
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Adaugă Psiholog</button>
                <a href="{{ route('cabinet.users') }}" class="btn btn-secondary">Anulează</a>
            </div>
        </form>
    </div>
@stop
