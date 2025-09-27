@extends('adminlte::page')

@section('title', 'Detalii Client')

@section('content_header')
    <h1>
        <i class="fas fa-user"></i> {{ $client->first_name }} {{ $client->last_name }}
        <small class="text-muted">Detalii Client</small>
    </h1>
@stop

@section('content')
    <div class="row">
        {{-- Informații Client --}}
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user-circle"></i> Informații Personale
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('clients.edit', $client) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-edit"></i> Editează
                        </a>
                        <a href="{{ route('clients.index') }}" class="btn btn-default btn-sm">
                            <i class="fas fa-arrow-left"></i> Înapoi
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-sm">
                                <tr>
                                    <th width="40%">Nume Complet:</th>
                                    <td><strong>{{ $client->first_name }} {{ $client->last_name }}</strong></td>
                                </tr>
                                <tr>
                                    <th>CNP:</th>
                                    <td><code>{{ $client->masked_cnp }}</code></td>
                                </tr>
                                @if($client->birth_date)
                                <tr>
                                    <th>Data Nașterii:</th>
                                    <td>{{ $client->birth_date->format('d.m.Y') }}</td>
                                </tr>
                                @endif
                                @if($client->id_series && $client->id_number)
                                <tr>
                                    <th>Carte de Identitate:</th>
                                    <td>{{ $client->id_series }} {{ $client->id_number }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-sm">
                                @if($client->phone)
                                <tr>
                                    <th width="40%">Telefon:</th>
                                    <td><a href="tel:{{ $client->phone }}">{{ $client->phone }}</a></td>
                                </tr>
                                @endif
                                @if($client->email)
                                <tr>
                                    <th>Email:</th>
                                    <td><a href="mailto:{{ $client->email }}">{{ $client->email }}</a></td>
                                </tr>
                                @endif
                                @if($client->locality)
                                <tr>
                                    <th>Localitatea:</th>
                                    <td>{{ $client->locality }}</td>
                                </tr>
                                @endif
                                @if($client->county)
                                <tr>
                                    <th>Județul:</th>
                                    <td>{{ $client->county }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    @if($client->street || $client->street_no)
                        <div class="mt-3">
                            <strong>Adresă:</strong><br>
                            {{ trim(($client->street ?? '') . ' ' . ($client->street_no ?? '')) }}
                            @if($client->locality)
                                <br>{{ $client->locality }}
                                @if($client->county), {{ $client->county }}@endif
                            @endif
                        </div>
                    @endif

                    @if($client->registry_no || $client->record_date)
                        <div class="mt-3">
                            <h6><i class="fas fa-clipboard-list"></i> Informații Registru</h6>
                            @if($client->registry_no)
                                <p><strong>Număr Registru:</strong> {{ $client->registry_no }}</p>
                            @endif
                            @if($client->record_date)
                                <p><strong>Data Înregistrării:</strong> {{ $client->record_date->format('d.m.Y') }}</p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Informații Psiholog Responsabil --}}
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user-md"></i> Psiholog Responsabil
                    </h3>
                </div>
                <div class="card-body">
                    @if($client->creator)
                        <div class="info-box bg-success mb-3">
                            <span class="info-box-icon"><i class="fas fa-user-md"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Înregistrat de</span>
                                <span class="info-box-number">{{ $client->creator->name }}</span>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <strong><i class="fas fa-envelope"></i> Email:</strong><br>
                            <a href="mailto:{{ $client->creator->email }}" class="btn btn-outline-primary btn-sm">
                                {{ $client->creator->email }}
                            </a>
                        </div>
                        
                        @if($client->creator->roles->isNotEmpty())
                            <div class="mb-3">
                                <strong><i class="fas fa-user-tag"></i> Rol în Cabinet:</strong><br>
                                @foreach($client->creator->roles as $role)
                                    <span class="badge badge-{{ $role->name === 'Owner' ? 'primary' : 'info' }} badge-lg">
                                        {{ $role->name }}
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        <div class="mb-3">
                            <strong><i class="fas fa-calendar-plus"></i> Data Înregistrării:</strong><br>
                            <span class="text-muted">{{ $client->created_at->format('d.m.Y H:i') }}</span>
                        </div>

                        @if($client->updated_at && $client->updated_at != $client->created_at)
                            <div class="mb-3">
                                <strong><i class="fas fa-calendar-check"></i> Ultima Actualizare:</strong><br>
                                <span class="text-muted">{{ $client->updated_at->format('d.m.Y H:i') }}</span>
                            </div>
                        @endif
                    @else
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            Nu există informații despre psihologul care a înregistrat acest client.
                        </div>
                    @endif
                </div>
            </div>

            {{-- Acțiuni Rapide --}}
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tools"></i> Acțiuni
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('clients.edit', $client) }}" class="btn btn-primary btn-block">
                            <i class="fas fa-edit"></i> Editează Client
                        </a>
                        
                        {{-- Buton pentru creare aviz (dacă modulul este activ) --}}
                        @if(auth()->user()->role !== 'superadmin')
                            <a href="{{ route('avizeworksec.create') }}?client_id={{ $client->id }}" 
                               class="btn btn-success btn-block">
                                <i class="fas fa-file-medical"></i> Creează Aviz PMO/SN
                            </a>
                        @endif
                        
                        <form method="POST" 
                              action="{{ route('clients.destroy', $client) }}" 
                              onsubmit="return confirm('Sigur vrei să ștergi clientul {{ $client->first_name }} {{ $client->last_name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-block">
                                <i class="fas fa-trash"></i> Șterge Client
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
