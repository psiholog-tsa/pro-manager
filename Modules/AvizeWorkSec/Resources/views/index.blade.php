@extends('adminlte::page')

@section('title', 'Avize PMO/SN | Pro-Manager')

@section('content_header')
    <h1>
        <i class="fas fa-briefcase"></i> Avize PMO/SN
    </h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="card-title">Lista Avize PMO/SN</h3>
                <div class="btn-group" role="group">
                    @if(auth()->user()->hasRole(['Owner', 'Psiholog']))
                        <a href="{{ route('avizeworksec.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Adaugă Aviz
                        </a>
                    @endif
                    
                    <a href="{{ route('avizeworksec.export.pdf') }}" class="btn btn-danger btn-sm" title="Export PDF">
                        <i class="fas fa-file-pdf"></i> PDF
                    </a>
                    <a href="{{ route('avizeworksec.export.excel') }}" class="btn btn-success btn-sm" title="Export Excel">
                        <i class="fas fa-file-excel"></i> Excel
                    </a>
                </div>
            </div>
        </div>
        
        <div class="card-body">
            <!-- Filtre -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <form method="GET" action="{{ route('avizeworksec.index') }}" class="d-flex">
                        <input type="text" name="search" class="form-control" placeholder="Caută după angajat, companie, serie..." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-outline-secondary ml-2">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-control" onchange="this.form.submit()">
                        <option value="">Toate statusurile</option>
                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Ciornă</option>
                        <option value="issued" {{ request('status') == 'issued' ? 'selected' : '' }}>Emis</option>
                        <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expirat</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Anulat</option>
                    </select>
                </div>
            </div>

            @if($avize->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Serie/Nr.</th>
                                <th>Angajat</th>
                                <th>Companie</th>
                                <th>Data Emiterii</th>
                                <th>Valabil Până</th>
                                <th>Status</th>
                                <th>Creat de</th>
                                <th>Acțiuni</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($avize as $aviz)
                                <tr>
                                    <td>{{ $aviz->id }}</td>
                                    <td>
                                        <strong>{{ $aviz->series }}/{{ $aviz->number }}</strong>
                                    </td>
                                    <td>
                                        <div>{{ $aviz->employee_name }}</div>
                                        <small class="text-muted">{{ $aviz->employee_position }}</small>
                                    </td>
                                    <td>
                                        <div>{{ $aviz->company_name }}</div>
                                        <small class="text-muted">{{ $aviz->company_cui }}</small>
                                    </td>
                                    <td>{{ $aviz->issue_date->format('d.m.Y') }}</td>
                                    <td>
                                        @if($aviz->valid_until)
                                            {{ $aviz->valid_until->format('d.m.Y') }}
                                            @if($aviz->isExpired())
                                                <span class="badge badge-warning">Expirat</span>
                                            @endif
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $aviz->status_badge_class }}">
                                            {{ $aviz->status_label }}
                                        </span>
                                    </td>
                                    <td>{{ $aviz->creator->name ?? '-' }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('avizeworksec.show', $aviz) }}" class="btn btn-info btn-sm" title="Vezi">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if(auth()->user()->can('update', $aviz))
                                                <a href="{{ route('avizeworksec.edit', $aviz) }}" class="btn btn-warning btn-sm" title="Editează">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            @endif
                                            @if(auth()->user()->can('delete', $aviz))
                                                <form method="POST" action="{{ route('avizeworksec.destroy', $aviz) }}" style="display: inline;" onsubmit="return confirm('Sigur vrei să ștergi acest aviz?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" title="Șterge">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Paginare -->
                <div class="d-flex justify-content-center">
                    {{ $avize->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-briefcase fa-3x text-muted mb-3"></i>
                    <h4>Nu există avize PMO/SN</h4>
                    <p class="text-muted">Începe prin a crea primul aviz PMO sau SN.</p>
                    @if(auth()->user()->hasRole(['Owner', 'Psiholog']))
                        <a href="{{ route('avizeworksec.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Adaugă Primul Aviz
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>
@stop
