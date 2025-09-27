{{-- Info despre rezultate --}}
<div class="search-results-count mb-2 text-muted">
    @if(request('search'))
        Găsite {{ $avize->total() }} rezultate pentru: "<strong>{{ request('search') }}</strong>"
    @else
        Total: {{ $avize->total() }} avize
    @endif
</div>

{{-- Tabelul cu avize --}}
<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Număr Aviz</th>
                <th>Data Aviz</th>
                <th>Client</th>
                <th>Specialitatea</th>
                <th>Apt/Inapt</th>
                <th>Psiholog</th>
                <th>Acțiuni</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($avize as $aviz)
                <tr>
                    <td>{{ $aviz->id }}</td>
                    <td>
                        <strong>{{ $aviz->nraviz ?? 'N/A' }}</strong>
                        @if($aviz->nrcontr)
                            <br><small class="text-muted">Contract: {{ $aviz->nrcontr }}</small>
                        @endif
                    </td>
                    <td>
                        @if($aviz->dataaviz)
                            {{ $aviz->dataaviz->format('d.m.Y') }}
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </td>
                    <td>
                        @if($aviz->client)
                            <strong>{{ $aviz->client->first_name }} {{ $aviz->client->last_name }}</strong>
                            <br><small class="text-muted">{{ $aviz->client->masked_cnp }}</small>
                        @else
                            <span class="text-muted">Client nedefinit</span>
                        @endif
                    </td>
                    <td>
                        @if($aviz->specialitatea)
                            <span class="badge badge-info">{{ $aviz->specialitatea_label }}</span>
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </td>
                    <td>
                        @if($aviz->apt_inapt)
                            <span class="badge badge-{{ $aviz->apt_inapt === 'apt' ? 'success' : 'warning' }}">
                                {{ $aviz->apt_inapt_label }}
                            </span>
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </td>
                    <td>
                        @if($aviz->creator)
                            {{ $aviz->creator->name }}
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('avizeworksec.show', $aviz) }}" 
                               class="btn btn-info" 
                               title="Vezi detalii">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('avizeworksec.edit', $aviz) }}" 
                               class="btn btn-default" 
                               title="Editează">
                                <i class="fas fa-edit"></i>
                            </a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted">
                        @if(request('search'))
                            <i class="fas fa-search"></i> Nu s-au găsit avize pentru căutarea "{{ request('search') }}"
                        @else
                            <i class="fas fa-briefcase"></i> Nu există avize înregistrate.
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Paginare --}}
@if($avize->hasPages())
    <div class="d-flex justify-content-between align-items-center">
        <div class="text-muted">
            Afișează {{ $avize->firstItem() }}-{{ $avize->lastItem() }} din {{ $avize->total() }} rezultate
        </div>
        <div>
            {{ $avize->appends(request()->query())->links() }}
        </div>
    </div>
@endif
