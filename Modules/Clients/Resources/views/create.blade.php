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
                        <input type="text" name="cnp" class="form-control" value="{{ old('cnp') }}">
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
                        <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date') }}">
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
