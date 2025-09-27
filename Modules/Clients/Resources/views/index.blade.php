@extends('adminlte::page')

@section('title', 'Lista Clienți')

@section('content_header')
    <h1>Lista Clienți</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="card-title">Lista Clienți</h3>
                <div class="btn-group" role="group">
                    @if(auth()->user()->hasRole(['Owner', 'SuperAdmin']))
                        <a href="{{ route('clients.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Adaugă Client
                        </a>
                    @endif
                    
                    <a href="{{ route('clients.export.pdf') }}" class="btn btn-danger btn-sm" title="Export PDF">
                        <i class="fas fa-file-pdf"></i> PDF
                    </a>
                    <a href="{{ route('clients.export.excel') }}" class="btn btn-success btn-sm" title="Export Excel">
                        <i class="fas fa-file-excel"></i> Excel
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            {{-- Căutare live --}}
            @include('components.search-box', [
                'searchId' => 'clients-search',
                'placeholder' => 'Caută după nume, telefon, email, localitate...',
                'tableId' => 'clients-table-container',
                'resultsId' => 'clients-search-results'
            ])

            {{-- Container pentru tabel cu rezultate --}}
            <div id="clients-table-container">
                @include('clients::partials.table', ['clients' => $clients])
            </div>
        </div>
    </div>
@stop
