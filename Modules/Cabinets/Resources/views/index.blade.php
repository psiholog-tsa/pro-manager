@extends('adminlte::page')

@section('title', 'Lista Cabinete')

@section('content_header')
    <h1>
        @if(auth()->user()->hasRole('SuperAdmin'))
            Lista Cabinete
        @else
            Cabinetul Meu
        @endif
    </h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                @if(auth()->user()->hasRole('SuperAdmin'))
                    Toate Cabinetele din Platformă
                @else
                    Informații Cabinet
                @endif
            </h3>
            @if(auth()->user()->hasRole('SuperAdmin'))
                <div class="card-tools">
                    <div class="btn-group" role="group">
                        <a href="{{ route('cabinets.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Adaugă Cabinet
                        </a>
                        
                        <a href="{{ route('cabinets.export.pdf') }}" class="btn btn-danger btn-sm" title="Export PDF">
                            <i class="fas fa-file-pdf"></i> PDF
                        </a>
                        <a href="{{ route('cabinets.export.excel') }}" class="btn btn-success btn-sm" title="Export Excel">
                            <i class="fas fa-file-excel"></i> Excel
                        </a>
                    </div>
                </div>
            @endif
        </div>

        <div class="card-body">
            @if(auth()->user()->role === 'superadmin')
                {{-- Căutare live --}}
                @include('components.search-box', [
                    'searchId' => 'cabinets-search',
                    'placeholder' => 'Caută după nume cabinet, CUI, email...',
                    'tableId' => 'cabinets-table-container',
                    'resultsId' => 'cabinets-search-results'
                ])

                {{-- Container pentru tabel cu rezultate --}}
                <div id="cabinets-table-container">
                    @include('cabinets::partials.table', ['cabinets' => $cabinets])
                </div>
            @elseif(auth()->user()->hasRole('SuperAdmin'))
                <!-- Tabel pentru SuperAdmin - toate cabinetele (cod vechi) -->
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nume Cabinet</th>
                                <th>Status</th>
                                <th>CUI</th>
                                <th>Emitent</th>
                                <th>Email</th>
                                <th>Telefon</th>
                                <th>Utilizatori</th>
                                <th>Acțiuni</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($cabinets as $cabinet)
                                <tr>
                                    <td>{{ $cabinet->id }}</td>
                                    <td>
                                        <strong>{{ $cabinet->name }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $cabinet->status === 'active' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($cabinet->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $cabinet->issuer_tax_id ?? 'N/A' }}</td>
                                    <td>{{ $cabinet->issuer_name ?? 'N/A' }}</td>
                                    <td>{{ $cabinet->issuer_email ?? 'N/A' }}</td>
                                    <td>{{ $cabinet->issuer_phone ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge badge-info">
                                            {{ $cabinet->users->count() }} utilizatori
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('cabinet.settings') }}?cabinet_id={{ $cabinet->id }}" 
                                               class="btn btn-sm btn-primary" title="Setări">
                                                <i class="fas fa-cog"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center">Nu există cabinete în sistem.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Paginare pentru SuperAdmin -->
                @if($cabinets instanceof \Illuminate\Pagination\LengthAwarePaginator)
                    <div class="d-flex justify-content-center">
                        {{ $cabinets->links() }}
                    </div>
                @endif
            @else
                <!-- Card pentru Owner/Psiholog - doar cabinetul lor -->
                @if($cabinets->isNotEmpty())
                    @php $cabinet = $cabinets->first(); @endphp
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-info">
                                    <i class="fas fa-building"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Nume Cabinet</span>
                                    <span class="info-box-number">{{ $cabinet->name }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-{{ $cabinet->status === 'active' ? 'success' : 'secondary' }}">
                                    <i class="fas fa-check-circle"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Status</span>
                                    <span class="info-box-number">{{ ucfirst($cabinet->status) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-warning">
                                    <i class="fas fa-id-card"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">CUI</span>
                                    <span class="info-box-number">{{ $cabinet->issuer_tax_id ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-primary">
                                    <i class="fas fa-user-md"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Emitent</span>
                                    <span class="info-box-number">{{ $cabinet->issuer_name ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-success">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Email</span>
                                    <span class="info-box-number">{{ $cabinet->issuer_email ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-danger">
                                    <i class="fas fa-phone"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Telefon</span>
                                    <span class="info-box-number">{{ $cabinet->issuer_phone ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="info-box">
                                <span class="info-box-icon bg-secondary">
                                    <i class="fas fa-map-marker-alt"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Adresă</span>
                                    <span class="info-box-number">{{ $cabinet->issuer_address ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Acțiuni pentru Owner/Psiholog -->
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <div class="btn-group" role="group">
                                <a href="{{ route('cabinet.settings') }}" class="btn btn-primary">
                                    <i class="fas fa-cog"></i> Setări Cabinet
                                </a>
                                <a href="{{ route('cabinet.users') }}" class="btn btn-info">
                                    <i class="fas fa-user-md"></i> Psihologi Cabinet
                                </a>
                                <a href="{{ route('clients.index') }}" class="btn btn-success">
                                    <i class="fas fa-user-friends"></i> Clienți
                                </a>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="alert alert-warning">
                        <h4><i class="icon fa fa-warning"></i> Atenție!</h4>
                        Nu aveți un cabinet asociat. Contactați administratorul sistemului.
                    </div>
                @endif
            @endif
        </div>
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
