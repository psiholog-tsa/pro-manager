<?php

namespace Modules\Clients\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Clients\Http\Requests\StoreClientRequest;
use Modules\Clients\Http\Requests\UpdateClientRequest;
use Modules\Clients\Models\Client;
use App\Traits\Exportable;
use App\Exports\ClientsExport;

class ClientController extends Controller
{
    use Exportable;
    public function __construct()
    {
        // Vom adauga middleware de permisiuni in pasii urmatori
    }

    /**
     * Afiseaza lista clientilor.
     */
    public function index()
    {
        // Filtrează clienții după cabinet_id al utilizatorului autentificat
        $user = auth()->user();
        $query = Client::query();
        
        // SuperAdmin poate vedea toți clienții, alții doar din cabinetul lor
        if (!$user->hasRole('SuperAdmin')) {
            $query->where('cabinet_id', $user->cabinet_id);
        }
        
        // Pentru SuperAdmin, încarcă relațiile pentru afișare
        if ($user->hasRole('SuperAdmin')) {
            $query->with(['cabinet', 'creator']);
        }
        
        $clients = $query->orderBy('last_name')->paginate(20);
        return view('clients::index', compact('clients'));
    }

    /**
     * Afiseaza formularul de creare.
     */
    public function create()
    {
        return view('clients::create');
    }

    /**
     * Salveaza un client nou.
     */
    public function store(StoreClientRequest $request)
    {
        $user = auth()->user();
        $data = $request->validated();
        
        // Clienții se atribuie cabinetului utilizatorului autentificat
        $data['cabinet_id'] = $user->cabinet_id;
        
        // Clienții se atribuie psihologului care îi introduce (created_by)
        $data['created_by'] = $user->id;

        Client::create($data);

        return redirect()->route('clients.index')->with('success', 'Clientul a fost înregistrat cu succes!');
    }

    /**
     * Afiseaza formularul de editare.
     */
    public function edit(Client $client)
    {
        $user = auth()->user();
        
        // Verifică accesul la client
        if (!$user->hasRole('SuperAdmin') && $client->cabinet_id !== $user->cabinet_id) {
            abort(403, 'Nu aveți acces la acest client.');
        }
        
        return view('clients::edit', compact('client'));
    }

    /**
     * Actualizeaza clientul.
     */
    public function update(UpdateClientRequest $request, Client $client)
    {
        $user = auth()->user();
        
        // Verifică accesul la client
        if (!$user->hasRole('SuperAdmin') && $client->cabinet_id !== $user->cabinet_id) {
            abort(403, 'Nu aveți acces la acest client.');
        }
        
        $client->update($request->validated());
        return redirect()->route('clients.index')->with('success', 'Datele clientului au fost actualizate!');
    }

    /**
     * Sterge clientul.
     */
    public function destroy(Client $client)
    {
        $user = auth()->user();
        
        // Verifică accesul la client
        if (!$user->hasRole('SuperAdmin') && $client->cabinet_id !== $user->cabinet_id) {
            abort(403, 'Nu aveți acces la acest client.');
        }
        
        $client->delete();
        return redirect()->route('clients.index')->with('success', 'Clientul a fost șters (soft deleted)!');
    }

    /**
     * Export clients to PDF
     */
    public function exportPdf(Request $request)
    {
        $user = auth()->user();
        $query = Client::query()->with(['cabinet', 'creator']);
        
        if (!$user->hasRole('SuperAdmin')) {
            $query->where('cabinet_id', $user->cabinet_id);
        }
        
        $clients = $query->orderBy('last_name')->get();
        
        $filename = 'Raport_Clienti';
        $title = 'Raport Clienți';
        
        if ($user->hasRole('SuperAdmin')) {
            $title .= ' - Toate Cabinetele';
        } else {
            $title .= ' - ' . ($user->cabinet->name ?? 'Cabinet');
        }
        
        return $this->exportToPdf($clients, $filename, 'exports.clients-pdf', $title);
    }

    /**
     * Export clients to Excel
     */
    public function exportExcel(Request $request)
    {
        $user = auth()->user();
        $query = Client::query()->with(['cabinet', 'creator']);
        
        if (!$user->hasRole('SuperAdmin')) {
            $query->where('cabinet_id', $user->cabinet_id);
        }
        
        $clients = $query->orderBy('last_name')->get();
        
        $filename = 'Raport_Clienti';
        
        return $this->exportToExcel($clients, $filename, ClientsExport::class);
    }

    /**
     * Verifică CNP-ul în timp real
     */
    public function checkCnp(Request $request)
    {
        $request->validate([
            'cnp' => 'required|string|size:13',
            'client_id' => 'nullable|integer' // Pentru editare - exclude clientul curent
        ]);

        $user = auth()->user();
        $cabinetId = $user->cabinet_id;
        $cnp = $request->cnp;
        $clientId = $request->client_id; // Pentru editare

        // Verifică dacă CNP-ul există deja în cabinetul curent
        $query = Client::where('cabinet_id', $cabinetId);
        
        // Pentru editare, exclude clientul curent
        if ($clientId) {
            $query->where('id', '!=', $clientId);
        }

        $existingClient = $query->get()
            ->filter(function ($client) use ($cnp) {
                return $client->cnp === $cnp;
            })
            ->first();

        if ($existingClient) {
            return response()->json([
                'exists' => true,
                'message' => 'Un client cu acest CNP există deja în cabinetul curent.',
                'client_name' => $existingClient->first_name . ' ' . $existingClient->last_name
            ], 200);
        }

        return response()->json([
            'exists' => false,
            'message' => 'CNP disponibil pentru acest cabinet.'
        ], 200);
    }
}
