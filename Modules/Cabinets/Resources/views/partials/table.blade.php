{{-- Info despre rezultate --}}
<div class="search-results-count mb-2 text-muted">
    @if(request('search'))
        Găsite {{ $cabinets->total() }} rezultate pentru: "<strong>{{ request('search') }}</strong>"
    @else
        Total: {{ $cabinets->total() }} cabinete
    @endif
</div>

{{-- Tabelul cu cabinete --}}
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
                    <td>
                        @if($cabinet->issuer_tax_id)
                            <code>{{ $cabinet->issuer_tax_id }}</code>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                        @if($cabinet->issuer_reg_code)
                            <br><small class="text-muted">{{ $cabinet->issuer_reg_code }}</small>
                        @endif
                    </td>
                    <td>
                        {{ $cabinet->issuer_name ?? '-' }}
                    </td>
                    <td>
                        @if($cabinet->issuer_email)
                            <a href="mailto:{{ $cabinet->issuer_email }}">{{ $cabinet->issuer_email }}</a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        @if($cabinet->issuer_phone)
                            <a href="tel:{{ $cabinet->issuer_phone }}">{{ $cabinet->issuer_phone }}</a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('cabinets.show', $cabinet) }}" 
                               class="btn btn-info" 
                               title="Vezi detalii și utilizatori">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('cabinets.edit', $cabinet) }}" 
                               class="btn btn-default" 
                               title="Editează cabinet">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" 
                                  action="{{ route('cabinets.destroy', $cabinet) }}" 
                                  style="display: inline-block;"
                                  onsubmit="return confirm('Sigur vrei să ștergi cabinetul {{ $cabinet->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="btn btn-danger" 
                                        title="Șterge cabinet">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted">
                        @if(request('search'))
                            <i class="fas fa-search"></i> Nu s-au găsit cabinete pentru căutarea "{{ request('search') }}"
                        @else
                            <i class="fas fa-building"></i> Nu există cabinete înregistrate.
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Paginare --}}
@if($cabinets->hasPages())
    <div class="d-flex justify-content-between align-items-center">
        <div class="text-muted">
            Afișează {{ $cabinets->firstItem() }}-{{ $cabinets->lastItem() }} din {{ $cabinets->total() }} rezultate
        </div>
        <div>
            {{ $cabinets->appends(request()->query())->links() }}
        </div>
    </div>
@endif
