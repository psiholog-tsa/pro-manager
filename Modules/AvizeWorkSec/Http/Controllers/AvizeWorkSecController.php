<?php

namespace Modules\AvizeWorkSec\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\AvizeWorkSec\Models\AvizeWorkSec;
use Modules\AvizeWorkSec\Http\Requests\StoreAvizeWorkSecRequest;
use Modules\AvizeWorkSec\Http\Requests\UpdateAvizeWorkSecRequest;
use Modules\Clients\Models\Client;
use Modules\Cabinets\Models\Cabinet;
use App\Traits\Exportable;
use App\Exports\AvizeWorkSecExport;

class AvizeWorkSecController extends Controller
{
    use Exportable;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = AvizeWorkSec::with(['client', 'creator', 'cabinet']);

        // Filtrare pe cabinet - doar Owner și Psiholog au acces
        if (!$user->hasRole(['Owner', 'Psiholog'])) {
            abort(403, 'Nu aveți permisiunea să accesați avizele PMO/SN.');
        }
        
        $query->where('cabinet_id', $user->cabinet_id);

        // Filtrare pe creator pentru Psiholog
        if ($user->hasRole('Psiholog')) {
            $query->where('created_by', $user->id);
        }

        // Căutare
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nraviz', 'like', "%{$search}%")
                  ->orWhere('nrcontr', 'like', "%{$search}%")
                  ->orWhere('specialitatea', 'like', "%{$search}%");
            });
        }

        // Filtrare pe specialitate
        if ($request->filled('specialitatea')) {
            $query->where('specialitatea', $request->specialitatea);
        }

        $avize = $query->orderBy('dataaviz', 'desc')->paginate(15);
        $avize->appends($request->query());

        // Pentru AJAX, returnează container-ul complet cu ID-ul
        if ($request->ajax()) {
            return '<div id="avize-table-container">' . 
                   view('avizeworksec::partials.table', compact('avize'))->render() . 
                   '</div>';
        }

        return view('avizeworksec::index', compact('avize'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = auth()->user();
        
        // Doar Owner și Psiholog au acces
        if (!$user->hasRole(['Owner', 'Psiholog'])) {
            abort(403, 'Nu aveți permisiunea să creați avize PMO/SN.');
        }
        
        $clientsQuery = Client::query();
        $clientsQuery->where('cabinet_id', $user->cabinet_id);

        $clients = $clientsQuery->orderBy('last_name')->get();
        
        return view('avizeworksec::create', compact('clients'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAvizeWorkSecRequest $request)
    {
        $user = auth()->user();
        $data = $request->validated();

        // Setează cabinet_id și created_by din utilizatorul autentificat
        $data['cabinet_id'] = $user->cabinet_id;
        $data['created_by'] = $user->id;

        // Generează numărul avizului
        $aviz = new AvizeWorkSec($data);
        $aviz->generateNumber();
        $aviz->save();

        return redirect()->route('avizeworksec.index')
            ->with('success', 'Avizul PMO/SN a fost creat cu succes!');
    }

    /**
     * Display the specified resource.
     */
    public function show(AvizeWorkSec $avize)
    {
        $this->authorize('view', $avize);
        
        $aviz = $avize->load(['client', 'creator', 'cabinet']);
        
        return view('avizeworksec::show', compact('aviz'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AvizeWorkSec $avize)
    {
        $this->authorize('update', $avize);
        
        $user = auth()->user();
        
        // Doar Owner și Psiholog au acces
        if (!$user->hasRole(['Owner', 'Psiholog'])) {
            abort(403, 'Nu aveți permisiunea să editați avize PMO/SN.');
        }
        
        $clientsQuery = Client::query();
        $clientsQuery->where('cabinet_id', $user->cabinet_id);

        $clients = $clientsQuery->orderBy('last_name')->get();
        
        return view('avizeworksec::edit', compact('aviz', 'clients'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAvizeWorkSecRequest $request, AvizeWorkSec $avize)
    {
        $this->authorize('update', $avize);
        
        $data = $request->validated();
        $avize->update($data);

        return redirect()->route('avizeworksec.index')
            ->with('success', 'Avizul PMO/SN a fost actualizat cu succes!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AvizeWorkSec $avize)
    {
        $this->authorize('delete', $avize);
        
        $avize->delete();

        return redirect()->route('avizeworksec.index')
            ->with('success', 'Avizul PMO/SN a fost șters cu succes!');
    }

    /**
     * Export avize to PDF
     */
    public function exportPdf(Request $request)
    {
        $user = auth()->user();
        $query = AvizeWorkSec::query()->with(['client', 'creator', 'cabinet']);
        
        // Doar Owner și Psiholog au acces
        if (!$user->hasRole(['Owner', 'Psiholog'])) {
            abort(403, 'Nu aveți permisiunea să exportați avize PMO/SN.');
        }
        
        $query->where('cabinet_id', $user->cabinet_id);
        
        if ($user->hasRole('Psiholog')) {
            $query->where('created_by', $user->id);
        }
        
        $avize = $query->orderBy('issue_date', 'desc')->get();
        
        $filename = 'Raport_Avize_PMO_SN';
        $title = 'Raport Avize PMO/SN';
        
        $title .= ' - ' . ($user->cabinet->name ?? 'Cabinet');
        
        return $this->exportToPdf($avize, $filename, 'exports.avize-work-sec-pdf', $title);
    }

    /**
     * Export avize to Excel
     */
    public function exportExcel(Request $request)
    {
        $user = auth()->user();
        $query = AvizeWorkSec::query()->with(['client', 'creator', 'cabinet']);
        
        // Doar Owner și Psiholog au acces
        if (!$user->hasRole(['Owner', 'Psiholog'])) {
            abort(403, 'Nu aveți permisiunea să exportați avize PMO/SN.');
        }
        
        $query->where('cabinet_id', $user->cabinet_id);
        
        if ($user->hasRole('Psiholog')) {
            $query->where('created_by', $user->id);
        }
        
        $avize = $query->orderBy('issue_date', 'desc')->get();
        
        $filename = 'Raport_Avize_PMO_SN';
        
        return $this->exportToExcel($avize, $filename, AvizeWorkSecExport::class);
    }
}
