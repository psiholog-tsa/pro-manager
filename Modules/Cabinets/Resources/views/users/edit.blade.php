@extends('adminlte::page')

@section('title', 'Editează Psiholog')

@section('content_header')
    <h1>Editează Psiholog: {{ $user->name }}</h1>
@stop

@section('content')
    <div class="card card-warning">
        <div class="card-header">
            <h3 class="card-title">Informații Psiholog</h3>
        </div>

        <form action="{{ route('cabinet.users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name">Numele Complet *</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="email">Adresa Email *</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="password">Parola Nouă (lasați gol pentru a nu schimba)</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="password_confirmation">Confirmă Parola Nouă</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                    </div>
                </div>

                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <strong>Informații:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Data creării: {{ $user->created_at->format('d.m.Y H:i') }}</li>
                        <li>Ultima actualizare: {{ $user->updated_at->format('d.m.Y H:i') }}</li>
                        <li>Status: {{ $user->email_verified_at ? 'Email verificat' : 'Email neverificat' }}</li>
                    </ul>
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-warning">Actualizează Psiholog</button>
                <a href="{{ route('cabinet.users') }}" class="btn btn-secondary">Anulează</a>
            </div>
        </form>
    </div>
@stop
