@extends('adminlte::page')

@section('title', 'Vezi Aviz PMO/SN | Pro-Manager')

@section('content_header')
    <h1>
        <i class="fas fa-eye"></i> Aviz PMO/SN
        <span class="badge {{ $aviz->status_badge_class }} ml-2">{{ $aviz->status_label }}</span>
    </h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        Aviz {{ $aviz->series }}/{{ $aviz->number }} - {{ $aviz->employee_name }}
                    </h3>
                </div>
                
                <div class="card-body">
                    <div class="row">
                        <!-- Informații de bază -->
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-info-circle"></i> Informații de Bază
                            </h5>
                            
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Client:</strong></td>
                                    <td>{{ $aviz->client->last_name }} {{ $aviz->client->first_name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Data Emiterii:</strong></td>
                                    <td>{{ $aviz->issue_date->format('d.m.Y') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Valabil Până:</strong></td>
                                    <td>
                                        @if($aviz->valid_until)
                                            {{ $aviz->valid_until->format('d.m.Y') }}
                                            @if($aviz->isExpired())
                                                <span class="badge badge-warning ml-2">Expirat</span>
                                            @endif
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td><span class="badge {{ $aviz->status_badge_class }}">{{ $aviz->status_label }}</span></td>
                                </tr>
                            </table>
                        </div>

                        <!-- Informații angajat -->
                        <div class="col-md-6">
                            <h5 class="text-success mb-3">
                                <i class="fas fa-user"></i> Informații Angajat
                            </h5>
                            
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Nume:</strong></td>
                                    <td>{{ $aviz->employee_name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Funcția:</strong></td>
                                    <td>{{ $aviz->employee_position }}</td>
                                </tr>
                                @if($aviz->employee_department)
                                    <tr>
                                        <td><strong>Departament:</strong></td>
                                        <td>{{ $aviz->employee_department }}</td>
                                    </tr>
                                @endif
                                @if($aviz->employee_cnp)
                                    <tr>
                                        <td><strong>CNP:</strong></td>
                                        <td>{{ $aviz->masked_employee_cnp }}</td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <!-- Informații companie -->
                        <div class="col-md-6">
                            <h5 class="text-warning mb-3">
                                <i class="fas fa-building"></i> Informații Companie
                            </h5>
                            
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Nume:</strong></td>
                                    <td>{{ $aviz->company_name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Adresa:</strong></td>
                                    <td>{{ $aviz->company_address }}</td>
                                </tr>
                                <tr>
                                    <td><strong>CUI:</strong></td>
                                    <td>{{ $aviz->company_cui }}</td>
                                </tr>
                                @if($aviz->company_contact_person)
                                    <tr>
                                        <td><strong>Persoană Contact:</strong></td>
                                        <td>{{ $aviz->company_contact_person }}</td>
                                    </tr>
                                @endif
                                @if($aviz->company_phone)
                                    <tr>
                                        <td><strong>Telefon:</strong></td>
                                        <td>{{ $aviz->company_phone }}</td>
                                    </tr>
                                @endif
                                @if($aviz->company_email)
                                    <tr>
                                        <td><strong>Email:</strong></td>
                                        <td>{{ $aviz->company_email }}</td>
                                    </tr>
                                @endif
                            </table>
                        </div>

                        <!-- Informații psiholog -->
                        <div class="col-md-6">
                            <h5 class="text-info mb-3">
                                <i class="fas fa-user-md"></i> Informații Psiholog
                            </h5>
                            
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Nume:</strong></td>
                                    <td>{{ $aviz->psychologist_name }}</td>
                                </tr>
                                @if($aviz->psychologist_license_number)
                                    <tr>
                                        <td><strong>Licență:</strong></td>
                                        <td>{{ $aviz->psychologist_license_number }}</td>
                                    </tr>
                                @endif
                                <tr>
                                    <td><strong>Data Semnăturii:</strong></td>
                                    <td>{{ $aviz->psychologist_signature_date->format('d.m.Y') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <hr>

                    <!-- Rezultate evaluare -->
                    <div class="row">
                        <div class="col-12">
                            <h5 class="text-dark mb-3">
                                <i class="fas fa-clipboard-check"></i> Rezultate Evaluare
                            </h5>
                            
                            <div class="row">
                                @if($aviz->evaluation_results)
                                    <div class="col-md-6">
                                        <div class="card bg-light">
                                            <div class="card-header">
                                                <h6 class="card-title mb-0">Rezultate Evaluare</h6>
                                            </div>
                                            <div class="card-body">
                                                <p class="mb-0">{{ $aviz->evaluation_results }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                
                                @if($aviz->recommendations)
                                    <div class="col-md-6">
                                        <div class="card bg-light">
                                            <div class="card-header">
                                                <h6 class="card-title mb-0">Recomandări</h6>
                                            </div>
                                            <div class="card-body">
                                                <p class="mb-0">{{ $aviz->recommendations }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="row mt-3">
                                @if($aviz->restrictions)
                                    <div class="col-md-6">
                                        <div class="card bg-light">
                                            <div class="card-header">
                                                <h6 class="card-title mb-0">Restricții</h6>
                                            </div>
                                            <div class="card-body">
                                                <p class="mb-0">{{ $aviz->restrictions }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                
                                @if($aviz->observations)
                                    <div class="col-md-6">
                                        <div class="card bg-light">
                                            <div class="card-header">
                                                <h6 class="card-title mb-0">Observații</h6>
                                            </div>
                                            <div class="card-body">
                                                <p class="mb-0">{{ $aviz->observations }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Informații suplimentare -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle"></i> Informații Suplimentare
                    </h3>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>Creat de:</strong></td>
                            <td>{{ $aviz->creator->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Cabinet:</strong></td>
                            <td>{{ $aviz->cabinet->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Data Creării:</strong></td>
                            <td>{{ $aviz->created_at->format('d.m.Y H:i') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Ultima Actualizare:</strong></td>
                            <td>{{ $aviz->updated_at->format('d.m.Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Acțiuni -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-cogs"></i> Acțiuni
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @if(auth()->user()->can('update', $aviz))
                            <a href="{{ route('avizeworksec.edit', $aviz) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Editează Aviz
                            </a>
                        @endif
                        
                        <a href="{{ route('avizeworksec.export.pdf') }}?id={{ $aviz->id }}" class="btn btn-danger">
                            <i class="fas fa-file-pdf"></i> Export PDF
                        </a>
                        
                        <a href="{{ route('avizeworksec.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Înapoi la Listă
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
