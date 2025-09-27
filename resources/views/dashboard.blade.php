@extends('adminlte::page')

{{-- 1. Titlul paginii (apare în tab-ul browser-ului) --}}
@section('title', 'Dashboard | Pro-Manager')

{{-- 2. Antetul paginii (apare deasupra conținutului principal) --}}
@section('content_header')
    <h1>
        @if(auth()->user()->hasRole('SuperAdmin'))
            <i class="fas fa-tachometer-alt"></i> Dashboard SuperAdmin
        @elseif(auth()->user()->hasRole('Owner'))
            <i class="fas fa-building"></i> Dashboard Owner - {{ $stats['cabinet_name'] ?? 'Cabinet' }}
        @elseif(auth()->user()->hasRole('Psiholog'))
            <i class="fas fa-user-md"></i> Dashboard Psiholog - {{ $stats['cabinet_name'] ?? 'Cabinet' }}
        @else
            <i class="fas fa-tachometer-alt"></i> Dashboard
        @endif
    </h1>
@stop

{{-- 3. Conținutul principal al paginii --}}
@section('content')
    @if(auth()->user()->hasRole('SuperAdmin'))
        <!-- Statistici SuperAdmin -->
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ $stats['total_cabinets'] }}</h3>
                        <p>Total Cabinete</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <a href="{{ route('cabinets.index') }}" class="small-box-footer">
                        Vezi detalii <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ $stats['total_clients'] }}</h3>
                        <p>Total Clienți</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-user-friends"></i>
                    </div>
                    <a href="{{ route('clients.index') }}" class="small-box-footer">
                        Vezi detalii <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{ $stats['total_users'] }}</h3>
                        <p>Total Utilizatori</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <a href="#" class="small-box-footer">
                        Vezi detalii <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3>{{ $stats['active_cabinets'] }}</h3>
                        <p>Cabinete Active</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <a href="{{ route('cabinets.index') }}" class="small-box-footer">
                        Vezi detalii <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-primary">
                    <div class="inner">
                        <h3>{{ $stats['total_owners'] }}</h3>
                        <p>Total Owner-i</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <a href="#" class="small-box-footer">
                        Vezi detalii <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-secondary">
                    <div class="inner">
                        <h3>{{ $stats['total_psihologi'] }}</h3>
                        <p>Total Psihologi</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <a href="#" class="small-box-footer">
                        Vezi detalii <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-dark">
                    <div class="inner">
                        <h3>{{ $stats['recent_clients'] }}</h3>
                        <p>Clienți Noi (7 zile)</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <a href="{{ route('clients.index') }}" class="small-box-footer">
                        Vezi detalii <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-gradient-success">
                    <div class="inner">
                        <h3>{{ number_format($stats['total_revenue'], 0, ',', '.') }} RON</h3>
                        <p>Venit Total</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-euro-sign"></i>
                    </div>
                    <a href="#" class="small-box-footer">
                        Vezi detalii <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
        </div>

    @elseif(auth()->user()->hasRole('Owner'))
        <!-- Statistici Owner -->
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ $stats['total_clients'] }}</h3>
                        <p>Total Clienți Cabinet</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-user-friends"></i>
                    </div>
                    <a href="{{ route('clients.index') }}" class="small-box-footer">
                        Vezi detalii <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ $stats['total_psihologi'] }}</h3>
                        <p>Psihologi Cabinet</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <a href="{{ route('cabinet.users') }}" class="small-box-footer">
                        Vezi detalii <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{ $stats['clients_this_month'] }}</h3>
                        <p>Clienți Luna Aceasta</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <a href="{{ route('clients.index') }}" class="small-box-footer">
                        Vezi detalii <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3>{{ $stats['recent_clients'] }}</h3>
                        <p>Clienți Noi (7 zile)</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <a href="{{ route('clients.index') }}" class="small-box-footer">
                        Vezi detalii <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-primary">
                    <div class="inner">
                        <h3>{{ $stats['active_psihologi'] }}</h3>
                        <p>Psihologi Activi</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <a href="{{ route('cabinet.users') }}" class="small-box-footer">
                        Vezi detalii <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-secondary">
                    <div class="inner">
                        <h3>{{ number_format($stats['cabinet_revenue'], 0, ',', '.') }} RON</h3>
                        <p>Venit Cabinet</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-euro-sign"></i>
                    </div>
                    <a href="#" class="small-box-footer">
                        Vezi detalii <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-dark">
                    <div class="inner">
                        <h3>{{ number_format($stats['pending_payments'], 0, ',', '.') }} RON</h3>
                        <p>De Încasat</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <a href="#" class="small-box-footer">
                        Vezi detalii <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-gradient-info">
                    <div class="inner">
                        <h3>{{ $cabinet->name }}</h3>
                        <p>Cabinetul Meu</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <a href="{{ route('cabinet.settings') }}" class="small-box-footer">
                        Vezi detalii <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
        </div>

    @elseif(auth()->user()->hasRole('Psiholog'))
        <!-- Statistici Psiholog -->
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ $stats['my_clients'] }}</h3>
                        <p>Clienții Mei</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-user-friends"></i>
                    </div>
                    <a href="{{ route('clients.index') }}" class="small-box-footer">
                        Vezi detalii <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ $stats['clients_this_month'] }}</h3>
                        <p>Clienți Luna Aceasta</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <a href="{{ route('clients.index') }}" class="small-box-footer">
                        Vezi detalii <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{ $stats['recent_clients'] }}</h3>
                        <p>Clienți Noi (7 zile)</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <a href="{{ route('clients.index') }}" class="small-box-footer">
                        Vezi detalii <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3>{{ number_format($stats['my_revenue'], 0, ',', '.') }} RON</h3>
                        <p>Venitul Meu</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-euro-sign"></i>
                    </div>
                    <a href="#" class="small-box-footer">
                        Vezi detalii <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-primary">
                    <div class="inner">
                        <h3>{{ $stats['pending_sessions'] }}</h3>
                        <p>Sesiuni Pending</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <a href="#" class="small-box-footer">
                        Vezi detalii <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-secondary">
                    <div class="inner">
                        <h3>{{ $stats['total_sessions'] }}</h3>
                        <p>Total Sesiuni</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <a href="#" class="small-box-footer">
                        Vezi detalii <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-dark">
                    <div class="inner">
                        <h3>{{ $stats['average_rating'] }}/5</h3>
                        <p>Rating Mediu</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <a href="#" class="small-box-footer">
                        Vezi detalii <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-gradient-success">
                    <div class="inner">
                        <h3>{{ $stats['cabinet_name'] }}</h3>
                        <p>Cabinetul Meu</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <a href="{{ route('cabinet.settings') }}" class="small-box-footer">
                        Vezi detalii <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
        </div>

    @else
        <!-- Dashboard default -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center">
                        <h3>{{ $stats['message'] }}</h3>
                        <p class="text-muted">Contactați administratorul pentru a vă atribui un rol.</p>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Informații suplimentare -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle"></i> Informații Rapide
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Utilizator:</strong> {{ auth()->user()->name }}</p>
                            <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
                            <p><strong>Rol:</strong> 
                                @if(auth()->user()->hasRole('SuperAdmin'))
                                    <span class="badge badge-danger">SuperAdmin</span>
                                @elseif(auth()->user()->hasRole('Owner'))
                                    <span class="badge badge-warning">Owner</span>
                                @elseif(auth()->user()->hasRole('Psiholog'))
                                    <span class="badge badge-info">Psiholog</span>
                                @else
                                    <span class="badge badge-secondary">Utilizator</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            @if(isset($cabinet))
                                <p><strong>Cabinet:</strong> {{ $cabinet->name }}</p>
                                <p><strong>Status:</strong> 
                                    <span class="badge badge-{{ $cabinet->status === 'active' ? 'success' : 'warning' }}">
                                        {{ ucfirst($cabinet->status) }}
                                    </span>
                                </p>
                            @endif
                            <p><strong>Ultima autentificare:</strong> {{ auth()->user()->updated_at->format('d.m.Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

{{-- 4. Secțiuni opționale (pentru scripturi și stiluri suplimentare) --}}

@section('css')
    {{-- Aici poți adăuga link-uri către CSS-ul tău personalizat --}}
    {{-- <link rel="stylesheet" href="/css/custom_styles.css"> --}}
@stop

@section('js')
    <script>
        console.log('AdminLTE Layout aplicat cu succes.');
    </script>
@stop
