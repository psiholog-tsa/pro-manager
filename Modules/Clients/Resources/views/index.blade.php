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

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Nume Complet</th>
                        <th>CNP</th>
                        <th>Telefon</th>
                        <th>Email</th>
                        <th>Localitate</th>
                        @if(auth()->user()->hasRole('SuperAdmin'))
                            <th>Cabinet</th>
                            <th>Psiholog</th>
                        @endif
                        <th>Acțiuni</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($clients as $client)
                        <tr>
                            <td>{{ $client->first_name }} {{ $client->last_name }}</td>
                            <td>{{ $client->masked_cnp }}</td>
                            <td>{{ $client->phone }}</td>
                            <td>{{ $client->email }}</td>
                            <td>{{ $client->locality }}</td>
                            @if(auth()->user()->hasRole('SuperAdmin'))
                                <td>
                                    <span class="badge badge-info">{{ $client->cabinet->name ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    {{ $client->creator->name ?? 'N/A' }}
                                </td>
                            @endif
                            <td>
                                <a href="{{ route('clients.edit', $client) }}" class="btn btn-xs btn-default"><i class="fas fa-edit"></i> Edit</a>
                                {{-- Formular stergere va fi adaugat mai tarziu --}}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->hasRole('SuperAdmin') ? '8' : '6' }}" class="text-center">Nu există clienți înregistrați.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $clients->links() }}
        </div>
    </div>
@stop
