{{-- Componenta reutilizabilă pentru căutare live --}}
<div class="card-tools mb-3">
    <div class="input-group input-group-sm" style="width: 300px;">
        <input type="text" 
               id="{{ $searchId ?? 'search-input' }}" 
               name="search" 
               class="form-control float-right" 
               placeholder="{{ $placeholder ?? 'Caută...' }}" 
               value="{{ request('search') }}"
               autocomplete="off">
        <div class="input-group-append">
            <button type="button" class="btn btn-default">
                <i class="fas fa-search"></i>
            </button>
        </div>
    </div>
    <div id="{{ $resultsId ?? 'search-results' }}" class="search-results-info mt-2 text-muted">
        {{-- Info despre rezultate --}}
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('{{ $searchId ?? "search-input" }}');
    const resultsContainer = document.getElementById('{{ $resultsId ?? "search-results" }}');
    const tableContainer = document.getElementById('{{ $tableId ?? "table-container" }}');
    let searchTimeout;

    if (searchInput && tableContainer) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const query = this.value.trim();
            
            // Debounce - așteaptă 300ms după ultima tastare
            searchTimeout = setTimeout(function() {
                performSearch(query);
            }, 300);
        });
    }

    function performSearch(query) {
        console.log('Performing search for:', query);
        
        // Afișează indicator de loading
        if (resultsContainer) {
            resultsContainer.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Caută...';
        }

        // Construiește URL-ul cu parametrii existenți
        const url = new URL(window.location.href);
        if (query) {
            url.searchParams.set('search', query);
        } else {
            url.searchParams.delete('search');
        }
        url.searchParams.delete('page'); // Reset la prima pagină
        
        console.log('Fetching URL:', url.toString());

        // Fetch cu AJAX
        fetch(url.toString(), {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html',
                'Content-Type': 'application/json'
            }
        })
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.text();
        })
        .then(html => {
            console.log('Response HTML length:', html.length);
            
            // Extrage doar conținutul tabelului din răspuns
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const newTableContainer = doc.getElementById('{{ $tableId ?? "table-container" }}');
            
            console.log('Found table container:', !!newTableContainer);
            
            if (newTableContainer && tableContainer) {
                tableContainer.innerHTML = newTableContainer.innerHTML;
                
                // Actualizează info rezultate
                if (resultsContainer) {
                    const totalResults = doc.querySelector('.search-results-count');
                    if (totalResults) {
                        resultsContainer.innerHTML = totalResults.innerHTML;
                    } else {
                        resultsContainer.innerHTML = query ? `Rezultate pentru: "${query}"` : '';
                    }
                }

                // Actualizează URL-ul fără refresh
                window.history.pushState({}, '', url.toString());
                
                // Re-inițializează event listeners pentru paginare
                initializePaginationLinks();
            } else {
                console.error('Table container not found in response');
            }
        })
        .catch(error => {
            console.error('Eroare căutare:', error);
            if (resultsContainer) {
                resultsContainer.innerHTML = '<span class="text-danger">Eroare la căutare</span>';
            }
        });
    }

    function initializePaginationLinks() {
        // Adaugă event listeners pentru linkurile de paginare
        const paginationLinks = tableContainer.querySelectorAll('.pagination a');
        paginationLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const url = this.href;
                
                fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html'
                    }
                })
                .then(response => response.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newTableContainer = doc.getElementById('{{ $tableId ?? "table-container" }}');
                    
                    if (newTableContainer && tableContainer) {
                        tableContainer.innerHTML = newTableContainer.innerHTML;
                        window.history.pushState({}, '', url);
                        initializePaginationLinks(); // Re-inițializează pentru noile linkuri
                    }
                });
            });
        });
    }

    // Inițializează la încărcare
    initializePaginationLinks();
});
</script>
