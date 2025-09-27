<?php

namespace Modules\Cabinets\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Cabinets\Models\Cabinet;
use App\Models\User;
use App\Traits\Exportable;
use App\Exports\CabinetsExport;

class CabinetController extends Controller
{
    use Exportable;
    public function __construct()
    {
        // Middleware-ul auth este deja aplicat în rute
    }

    /**
     * Afișează lista cabinetelor cu căutare și paginare.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        
        // Doar SuperAdmin poate vedea lista de cabinete
        if ($user->role !== 'superadmin') {
            abort(403, 'Nu aveți permisiunea să accesați această pagină.');
        }
        
        $query = Cabinet::with(['users' => function($q) {
            $q->with('roles');
        }]);
        
        // Căutare
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('issuer_name', 'like', "%{$search}%")
                  ->orWhere('issuer_email', 'like', "%{$search}%")
                  ->orWhere('issuer_tax_id', 'like', "%{$search}%")
                  ->orWhere('issuer_reg_code', 'like', "%{$search}%");
            });
        }
        
        $cabinets = $query->orderBy('name')->paginate(15);
        $cabinets->appends($request->query());
        
        // Pentru AJAX, returnează container-ul complet cu ID-ul
        if ($request->ajax()) {
            return '<div id="cabinets-table-container">' . 
                   view('cabinets::partials.table', compact('cabinets'))->render() . 
                   '</div>';
        }
        
        return view('cabinets::index', compact('cabinets'));
    }

    /**
     * Afișează formularul de creare cabinet (doar pentru SuperAdmin).
     */
    public function create()
    {
        $user = auth()->user();
        
        // Doar SuperAdmin poate crea cabinete
        if (!$user->hasRole('SuperAdmin')) {
            abort(403, 'Nu aveți permisiunea să creați cabinete.');
        }

        return view('cabinets::create');
    }

    /**
     * Salvează un cabinet nou (doar pentru SuperAdmin).
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        
        // Doar SuperAdmin poate crea cabinete
        if (!$user->hasRole('SuperAdmin')) {
            abort(403, 'Nu aveți permisiunea să creați cabinete.');
        }

        $data = $request->validate([
            'name' => 'required|string|max:255|unique:cabinets,name',
            'owner_name' => 'required|string|max:255',
            'owner_email' => 'required|string|email|max:255|unique:users,email',
            'owner_password' => 'required|string|min:8|confirmed',
            'issuer_name' => 'nullable|string|max:255',
            'issuer_address' => 'nullable|string',
            'issuer_email' => 'nullable|email|max:255',
            'issuer_phone' => 'nullable|string|max:20',
            'issuer_tax_id' => 'nullable|string|max:50',
            'issuer_reg_code' => 'nullable|string|max:50',
            'issuer_iban' => 'nullable|string|max:50',
            'issuer_bank' => 'nullable|string|max:255',
            'default_aviz_series' => 'nullable|string|max:20',
            'default_stamp_series' => 'nullable|string|max:20',
        ]);

        // Creează cabinetul nou
        $cabinet = Cabinet::create([
            'name' => $data['name'],
            'status' => 'active',
            'issuer_name' => $data['issuer_name'] ?? null,
            'issuer_address' => $data['issuer_address'] ?? null,
            'issuer_email' => $data['issuer_email'] ?? null,
            'issuer_phone' => $data['issuer_phone'] ?? null,
            'issuer_tax_id' => $data['issuer_tax_id'] ?? null,
            'issuer_reg_code' => $data['issuer_reg_code'] ?? null,
            'issuer_iban' => $data['issuer_iban'] ?? null,
            'issuer_bank' => $data['issuer_bank'] ?? null,
            'default_aviz_series' => $data['default_aviz_series'] ?? null,
            'default_stamp_series' => $data['default_stamp_series'] ?? null,
        ]);

        // Creează utilizatorul Owner pentru cabinetul nou
        $owner = \App\Models\User::create([
            'name' => $data['owner_name'],
            'email' => $data['owner_email'],
            'password' => bcrypt($data['owner_password']),
            'cabinet_id' => $cabinet->id,
        ]);

        // Atribuie rolul de Owner
        $owner->assignRole('Owner');

        return redirect()->route('cabinets.index')->with('success', 'Cabinetul "' . $cabinet->name . '" a fost creat cu succes! Owner-ul "' . $owner->name . '" a fost adăugat.');
    }

    /**
     * Afișează detaliile unui cabinet (doar pentru SuperAdmin).
     */
    public function show(Cabinet $cabinet)
    {
        $user = auth()->user();
        
        if ($user->role !== 'superadmin') {
            abort(403, 'Nu aveți permisiunea să vedeți acest cabinet.');
        }

        $cabinet->load(['users' => function($q) {
            $q->with('roles');
        }]);

        return view('cabinets::show', compact('cabinet'));
    }

    /**
     * Afișează formularul de editare cabinet (doar pentru SuperAdmin).
     */
    public function edit(Cabinet $cabinet)
    {
        $user = auth()->user();
        
        if ($user->role !== 'superadmin') {
            abort(403, 'Nu aveți permisiunea să editați acest cabinet.');
        }

        return view('cabinets::edit', compact('cabinet'));
    }

    /**
     * Actualizează un cabinet (doar pentru SuperAdmin).
     */
    public function update(Request $request, Cabinet $cabinet)
    {
        $user = auth()->user();
        
        if ($user->role !== 'superadmin') {
            abort(403, 'Nu aveți permisiunea să actualizați acest cabinet.');
        }

        $data = $request->validate([
            'name' => 'required|string|max:255|unique:cabinets,name,' . $cabinet->id,
            'status' => 'required|in:active,inactive',
            'issuer_name' => 'nullable|string|max:255',
            'issuer_address' => 'nullable|string',
            'issuer_email' => 'nullable|email|max:255',
            'issuer_phone' => 'nullable|string|max:20',
            'issuer_tax_id' => 'nullable|string|max:50',
            'issuer_reg_code' => 'nullable|string|max:50',
            'issuer_iban' => 'nullable|string|max:50',
            'issuer_bank' => 'nullable|string|max:255',
            'default_aviz_series' => 'nullable|string|max:20',
            'default_stamp_series' => 'nullable|string|max:20',
        ]);

        $cabinet->update($data);

        return redirect()->route('cabinets.index')->with('success', 'Cabinetul "' . $cabinet->name . '" a fost actualizat cu succes!');
    }

    /**
     * Șterge un cabinet (doar pentru SuperAdmin).
     */
    public function destroy(Cabinet $cabinet)
    {
        $user = auth()->user();
        
        if ($user->role !== 'superadmin') {
            abort(403, 'Nu aveți permisiunea să ștergeți acest cabinet.');
        }

        $cabinetName = $cabinet->name;
        $cabinet->delete();

        return redirect()->route('cabinets.index')->with('success', 'Cabinetul "' . $cabinetName . '" a fost șters cu succes!');
    }

    /**
     * Afișează setările cabinetului utilizatorului autentificat.
     */
    public function settings()
    {
        $user = auth()->user();
        
        // SuperAdmin poate vedea orice cabinet, alții doar cabinetul lor
        if ($user->hasRole('SuperAdmin')) {
            $cabinet = Cabinet::first(); // Pentru demo, primul cabinet
        } else {
            $cabinet = $user->cabinet;
        }

        if (!$cabinet) {
            abort(404, 'Cabinetul nu a fost găsit.');
        }

        return view('cabinets::settings', compact('cabinet'));
    }

    /**
     * Actualizează setările cabinetului.
     */
    public function updateSettings(Request $request)
    {
        $user = auth()->user();
        
        // Doar Owner și SuperAdmin pot actualiza setările cabinetului
        if (!$user->hasRole(['Owner', 'SuperAdmin'])) {
            abort(403, 'Nu aveți permisiunea să actualizați setările cabinetului.');
        }

        // SuperAdmin poate accesa orice cabinet, alții doar cabinetul lor
        if ($user->hasRole('SuperAdmin')) {
            $cabinet = Cabinet::first(); // Pentru demo, primul cabinet
        } else {
            $cabinet = $user->cabinet;
        }

        if (!$cabinet) {
            abort(404, 'Cabinetul nu a fost găsit.');
        }

        // Reguli de validare diferite pentru SuperAdmin vs Owner
        $validationRules = [
            'issuer_name' => 'required|string|max:255',
            'issuer_address' => 'nullable|string',
            'issuer_email' => 'nullable|email|max:255',
            'issuer_phone' => 'nullable|string|max:20',
            'issuer_reg_code' => 'nullable|string|max:50',
            'issuer_iban' => 'nullable|string|max:50',
            'issuer_bank' => 'nullable|string|max:255',
            'default_aviz_series' => 'nullable|string|max:20',
            'default_stamp_series' => 'nullable|string|max:20',
        ];

        // SuperAdmin poate modifica numele și CUI-ul cabinetului
        if ($user->hasRole('SuperAdmin')) {
            $validationRules['name'] = 'required|string|max:255';
            $validationRules['issuer_tax_id'] = 'required|string|max:50';
        } else {
            // Owner nu poate modifica numele și CUI-ul
            $validationRules['issuer_tax_id'] = 'nullable|string|max:50';
        }

        $data = $request->validate($validationRules);

        // Filtrează câmpurile pe care utilizatorul le poate modifica
        $allowedFields = [
            'issuer_name',
            'issuer_address',
            'issuer_email',
            'issuer_phone',
            'issuer_reg_code',
            'issuer_iban',
            'issuer_bank',
            'default_aviz_series',
            'default_stamp_series',
        ];

        // SuperAdmin poate modifica și numele și CUI-ul
        if ($user->hasRole('SuperAdmin')) {
            $allowedFields[] = 'name';
            $allowedFields[] = 'issuer_tax_id';
        } else {
            // Owner nu poate modifica numele și CUI-ul
            $allowedFields[] = 'issuer_tax_id'; // Doar pentru validare, nu se actualizează
        }

        $updateData = array_intersect_key($data, array_flip($allowedFields));
        
        // Elimină issuer_tax_id din updateData pentru Owner
        if (!$user->hasRole('SuperAdmin') && isset($updateData['issuer_tax_id'])) {
            unset($updateData['issuer_tax_id']);
        }

        $cabinet->update($updateData);

        return redirect()->route('cabinet.settings')
            ->with('success', 'Setările cabinetului au fost actualizate cu succes!');
    }

    /**
     * Afișează utilizatorii din cabinet.
     */
    public function users()
    {
        $user = auth()->user();
        
        // Doar Owner și SuperAdmin pot vedea utilizatorii cabinetului
        if (!$user->hasRole(['Owner', 'SuperAdmin'])) {
            abort(403, 'Nu aveți permisiunea să vedeți utilizatorii cabinetului.');
        }

        $cabinet = $user->cabinet;
        if (!$cabinet) {
            abort(404, 'Cabinetul nu a fost găsit.');
        }

        $users = $cabinet->users()->with('roles')->paginate(20);

        return view('cabinets::users', compact('cabinet', 'users'));
    }

    /**
     * Afișează statisticile cabinetului.
     */
    public function statistics()
    {
        $user = auth()->user();
        $cabinet = $user->cabinet;
        
        if (!$cabinet) {
            abort(404, 'Cabinetul nu a fost găsit.');
        }

        $stats = [
            'users_count' => $cabinet->users_count,
            'clients_count' => $cabinet->clients_count,
            'active_users' => $cabinet->users()->whereHas('roles')->count(),
        ];

        return view('cabinets::statistics', compact('cabinet', 'stats'));
    }

    /**
     * Afișează formularul de creare psiholog.
     */
    public function createUser()
    {
        $user = auth()->user();
        
        // Doar Owner și SuperAdmin pot adăuga psihologi
        if (!$user->hasRole(['Owner', 'SuperAdmin'])) {
            abort(403, 'Nu aveți permisiunea să adăugați psihologi.');
        }

        return view('cabinets::users.create');
    }

    /**
     * Salvează un psiholog nou.
     */
    public function storeUser(Request $request)
    {
        $user = auth()->user();
        
        // Doar Owner și SuperAdmin pot adăuga psihologi
        if (!$user->hasRole(['Owner', 'SuperAdmin'])) {
            abort(403, 'Nu aveți permisiunea să adăugați psihologi.');
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $cabinet = $user->cabinet;
        if (!$cabinet) {
            abort(404, 'Cabinetul nu a fost găsit.');
        }

        // Creează utilizatorul nou
        $newUser = \App\Models\User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
            'cabinet_id' => $cabinet->id,
        ]);

        // Atribuie rolul de Psiholog
        $newUser->assignRole('Psiholog');

        return redirect()->route('cabinet.users')->with('success', 'Psihologul a fost adăugat cu succes!');
    }

    /**
     * Afișează formularul de editare psiholog.
     */
    public function editUser(\App\Models\User $user)
    {
        $currentUser = auth()->user();
        
        // Doar Owner și SuperAdmin pot edita psihologi
        if (!$currentUser->hasRole(['Owner', 'SuperAdmin'])) {
            abort(403, 'Nu aveți permisiunea să editați psihologi.');
        }

        // Verifică că psihologul aparține cabinetului
        if (!$currentUser->hasRole('SuperAdmin') && $user->cabinet_id !== $currentUser->cabinet_id) {
            abort(403, 'Nu aveți acces la acest psiholog.');
        }

        return view('cabinets::users.edit', compact('user'));
    }

    /**
     * Actualizează un psiholog.
     */
    public function updateUser(Request $request, \App\Models\User $user)
    {
        $currentUser = auth()->user();
        
        // Doar Owner și SuperAdmin pot edita psihologi
        if (!$currentUser->hasRole(['Owner', 'SuperAdmin'])) {
            abort(403, 'Nu aveți permisiunea să editați psihologi.');
        }

        // Verifică că psihologul aparține cabinetului
        if (!$currentUser->hasRole('SuperAdmin') && $user->cabinet_id !== $currentUser->cabinet_id) {
            abort(403, 'Nu aveți acces la acest psiholog.');
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $updateData = [
            'name' => $data['name'],
            'email' => $data['email'],
        ];

        // Actualizează parola doar dacă este furnizată
        if (!empty($data['password'])) {
            $updateData['password'] = bcrypt($data['password']);
        }

        $user->update($updateData);

        return redirect()->route('cabinet.users')->with('success', 'Psihologul a fost actualizat cu succes!');
    }

    /**
     * Șterge un psiholog.
     */
    public function destroyUser(\App\Models\User $user)
    {
        $currentUser = auth()->user();
        
        // Doar Owner și SuperAdmin pot șterge psihologi
        if (!$currentUser->hasRole(['Owner', 'SuperAdmin'])) {
            abort(403, 'Nu aveți permisiunea să ștergeți psihologi.');
        }

        // Verifică că psihologul aparține cabinetului
        if (!$currentUser->hasRole('SuperAdmin') && $user->cabinet_id !== $currentUser->cabinet_id) {
            abort(403, 'Nu aveți acces la acest psiholog.');
        }

        // Nu permite ștergerea propriului utilizator
        if ($user->id === $currentUser->id) {
            return redirect()->route('cabinet.users')->with('error', 'Nu vă puteți șterge propriul cont.');
        }

        $user->delete();

        return redirect()->route('cabinet.users')->with('success', 'Psihologul a fost șters cu succes!');
    }

    /**
     * Afișează profilul utilizatorului.
     */
    public function profile()
    {
        $user = auth()->user();
        return view('cabinets::profile', compact('user'));
    }

    /**
     * Actualizează profilul utilizatorului.
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'current_password' => 'required_with:password|string',
        ]);

        // Verifică parola curentă dacă se schimbă parola
        if (!empty($data['password'])) {
            if (!\Hash::check($data['current_password'], $user->password)) {
                return redirect()->back()->withErrors(['current_password' => 'Parola curentă este incorectă.']);
            }
        }

        $updateData = [
            'name' => $data['name'],
            'email' => $data['email'],
        ];

        // Actualizează parola doar dacă este furnizată
        if (!empty($data['password'])) {
            $updateData['password'] = bcrypt($data['password']);
        }

        $user->update($updateData);

        return redirect()->route('profile')->with('success', 'Profilul a fost actualizat cu succes!');
    }

    /**
     * Export cabinets to PDF
     */
    public function exportPdf(Request $request)
    {
        $user = auth()->user();
        
        // Doar SuperAdmin poate exporta toate cabinetele
        if (!$user->hasRole('SuperAdmin')) {
            abort(403, 'Nu aveți permisiunea să exportați toate cabinetele.');
        }
        
        $cabinets = Cabinet::with(['users' => function($query) {
            $query->with('roles');
        }])->get();
        
        $filename = 'Raport_Cabinete';
        $title = 'Raport Cabinete - Toate Cabinetele';
        
        return $this->exportToPdf($cabinets, $filename, 'exports.cabinets-pdf', $title);
    }

    /**
     * Export cabinets to Excel
     */
    public function exportExcel(Request $request)
    {
        $user = auth()->user();
        
        // Doar SuperAdmin poate exporta toate cabinetele
        if (!$user->hasRole('SuperAdmin')) {
            abort(403, 'Nu aveți permisiunea să exportați toate cabinetele.');
        }
        
        $cabinets = Cabinet::with(['users' => function($query) {
            $query->with('roles');
        }])->get();
        
        $filename = 'Raport_Cabinete';
        
        return $this->exportToExcel($cabinets, $filename, CabinetsExport::class);
    }
}
