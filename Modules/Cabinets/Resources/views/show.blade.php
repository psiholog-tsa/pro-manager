@extends('adminlte::page')

@section('title', 'Detalii Cabinet')

@section('content_header')
    <h1>
        <i class="fas fa-building"></i> {{ $cabinet->name }}
        <small class="text-muted">Detalii Cabinet</small>
    </h1>
@stop

@section('content')
    <div class="row">
        {{-- Informații Cabinet --}}
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle"></i> Informații Cabinet
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('cabinets.edit', $cabinet) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-edit"></i> Editează
                        </a>
                        <a href="{{ route('cabinets.index') }}" class="btn btn-default btn-sm">
                            <i class="fas fa-arrow-left"></i> Înapoi
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-sm">
                                <tr>
                                    <th width="40%">ID Cabinet:</th>
                                    <td><span class="badge badge-info">{{ $cabinet->id }}</span></td>
                                </tr>
                                <tr>
                                    <th>Nume Cabinet:</th>
                                    <td><strong>{{ $cabinet->name }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Status:</th>
                                    <td>
                                        <span class="badge badge-{{ $cabinet->status === 'active' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($cabinet->status) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>CUI:</th>
                                    <td>{{ $cabinet->issuer_tax_id ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Nr. Reg. Com.:</th>
                                    <td>{{ $cabinet->issuer_reg_code ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-sm">
                                <tr>
                                    <th width="40%">Emitent:</th>
                                    <td>{{ $cabinet->issuer_name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Email:</th>
                                    <td>
                                        @if($cabinet->issuer_email)
                                            <a href="mailto:{{ $cabinet->issuer_email }}">{{ $cabinet->issuer_email }}</a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Telefon:</th>
                                    <td>
                                        @if($cabinet->issuer_phone)
                                            <a href="tel:{{ $cabinet->issuer_phone }}">{{ $cabinet->issuer_phone }}</a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>IBAN:</th>
                                    <td>{{ $cabinet->issuer_iban ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Bancă:</th>
                                    <td>{{ $cabinet->issuer_bank ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if($cabinet->issuer_address)
                        <div class="mt-3">
                            <strong>Adresă:</strong><br>
                            {{ $cabinet->issuer_address }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Statistici Rapide --}}
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar"></i> Statistici
                    </h3>
                </div>
                <div class="card-body">
                    <div class="info-box bg-info">
                        <span class="info-box-icon"><i class="fas fa-users"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Utilizatori</span>
                            <span class="info-box-number">{{ $cabinet->users->count() }}</span>
                        </div>
                    </div>

                    @if($cabinet->default_aviz_series)
                        <p><strong>Serie Avize:</strong> {{ $cabinet->default_aviz_series }}</p>
                    @endif
                    @if($cabinet->default_stamp_series)
                        <p><strong>Serie Timbre:</strong> {{ $cabinet->default_stamp_series }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Utilizatori --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-users"></i> Utilizatori Cabinet
                    </h3>
                </div>
                <div class="card-body">
                    @if($cabinet->users->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nume</th>
                                        <th>Email</th>
                                        <th>Rol</th>
                                        <th>Data Înregistrării</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($cabinet->users as $user)
                                        <tr>
                                            <td>{{ $user->id }}</td>
                                            <td>
                                                <strong>{{ $user->name }}</strong>
                                            </td>
                                            <td>
                                                <a href="mailto:{{ $user->email }}">{{ $user->email }}</a>
                                            </td>
                                            <td>
                                                @if($user->roles->isNotEmpty())
                                                    @foreach($user->roles as $role)
                                                        <span class="badge badge-{{ $role->name === 'Owner' ? 'primary' : ($role->name === 'Psiholog' ? 'info' : 'secondary') }}">
                                                            {{ $role->name }}
                                                        </span>
                                                    @endforeach
                                                @else
                                                    <span class="text-muted">Fără rol</span>
                                                @endif
                                            </td>
                                            <td>
                                                <small class="text-muted">{{ $user->created_at->format('d.m.Y H:i') }}</small>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center text-muted">
                            <i class="fas fa-users fa-3x mb-3"></i>
                            <p>Nu există utilizatori înregistrați în acest cabinet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@stop
