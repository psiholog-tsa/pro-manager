@extends('adminlte::page')

@section('title', 'Psihologi Cabinet')

@section('content_header')
    <h1>Psihologi Cabinet: {{ $cabinet->name }}</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Lista Psihologi</h3>
            @if(auth()->user()->hasRole(['Owner', 'SuperAdmin']))
                <div class="card-tools">
                    <a href="{{ route('cabinet.users.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Adaugă Psiholog
                    </a>
                </div>
            @endif
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Nume</th>
                        <th>Email</th>
                        <th>Roluri</th>
                        <th>Data Creării</th>
                        <th>Status</th>
                        @if(auth()->user()->hasRole(['Owner', 'SuperAdmin']))
                            <th>Acțiuni</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @foreach($user->roles as $role)
                                    <span class="badge badge-primary">{{ $role->name }}</span>
                                @endforeach
                            </td>
                            <td>{{ $user->created_at->format('d.m.Y') }}</td>
                            <td>
                                @if($user->email_verified_at)
                                    <span class="badge badge-success">Verificat</span>
                                @else
                                    <span class="badge badge-warning">Neverificat</span>
                                @endif
                            </td>
                            @if(auth()->user()->hasRole(['Owner', 'SuperAdmin']))
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('cabinet.users.edit', $user) }}" class="btn btn-sm btn-warning" title="Editează">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('cabinet.users.destroy', $user) }}" method="POST" style="display: inline;" onsubmit="return confirm('Sigur doriți să ștergeți acest psiholog?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Șterge">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->hasRole(['Owner', 'SuperAdmin']) ? '6' : '5' }}" class="text-center">Nu există utilizatori în cabinet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $users->links() }}
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="info-box">
                <span class="info-box-icon bg-info"><i class="fas fa-users"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Utilizatori</span>
                    <span class="info-box-number">{{ $cabinet->users_count }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-box">
                <span class="info-box-icon bg-success"><i class="fas fa-user-check"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Utilizatori Activi</span>
                    <span class="info-box-number">{{ $users->where('email_verified_at', '!=', null)->count() }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-box">
                <span class="info-box-icon bg-warning"><i class="fas fa-user-times"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Neverificați</span>
                    <span class="info-box-number">{{ $users->where('email_verified_at', null)->count() }}</span>
                </div>
            </div>
        </div>
    </div>
@stop
