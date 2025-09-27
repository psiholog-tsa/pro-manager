{{-- Info despre rezultate --}}
<div class="search-results-count mb-2 text-muted">
    @if(request('search'))
        Găsite {{ $clients->total() }} rezultate pentru: "<strong>{{ request('search') }}</strong>"
    @else
        Total: {{ $clients->total() }} clienți
    @endif
</div>

{{-- Tabelul cu clienți --}}
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Nume Complet</th>
            <th>CNP</th>
            <th>Telefon</th>
            <th>Email</th>
            <th>Localitate</th>
            @if(auth()->user()->role === 'superadmin')
                <th>Cabinet</th>
                <th>Psiholog</th>
            @endif
            <th>Acțiuni</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($clients as $client)
            <tr>
                <td>
                    <strong>{{ $client->first_name }} {{ $client->last_name }}</strong>
                    @if($client->birth_date)
                        <br><small class="text-muted">{{ $client->birth_date->format('d.m.Y') }}</small>
                    @endif
                </td>
                <td>
                    <code>{{ $client->masked_cnp }}</code>
                </td>
                <td>
                    @if($client->phone)
                        <a href="tel:{{ $client->phone }}">{{ $client->phone }}</a>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>
                    @if($client->email)
                        <a href="mailto:{{ $client->email }}">{{ $client->email }}</a>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>
                    {{ $client->locality }}
                    @if($client->county)
                        <br><small class="text-muted">{{ $client->county }}</small>
                    @endif
                </td>
                @if(auth()->user()->role === 'superadmin')
                    <td>
                        @if($client->cabinet)
                            <span class="badge badge-info">{{ $client->cabinet->name }}</span>
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </td>
                    <td>
                        @if($client->creator)
                            {{ $client->creator->name }}
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </td>
                @endif
                <td>
                    <div class="btn-group btn-group-sm">
                        <a href="{{ route('clients.show', $client) }}" 
                           class="btn btn-info" 
                           title="Vezi detalii și psiholog">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('clients.edit', $client) }}" 
                           class="btn btn-default" 
                           title="Editează">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form method="POST" 
                              action="{{ route('clients.destroy', $client) }}" 
                              style="display: inline-block;"
                              onsubmit="return confirm('Sigur vrei să ștergi clientul {{ $client->first_name }} {{ $client->last_name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="btn btn-danger" 
                                    title="Șterge client">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="{{ auth()->user()->role === 'superadmin' ? '8' : '6' }}" class="text-center text-muted">
                    @if(request('search'))
                        <i class="fas fa-search"></i> Nu s-au găsit rezultate pentru căutarea "{{ request('search') }}"
                    @else
                        <i class="fas fa-users"></i> Nu există clienți înregistrați.
                    @endif
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

{{-- Paginare --}}
@if($clients->hasPages())
    <div class="d-flex justify-content-between align-items-center">
        <div class="text-muted">
            Afișează {{ $clients->firstItem() }}-{{ $clients->lastItem() }} din {{ $clients->total() }} rezultate
        </div>
        <div>
            {{ $clients->appends(request()->query())->links() }}
        </div>
    </div>
@endif
