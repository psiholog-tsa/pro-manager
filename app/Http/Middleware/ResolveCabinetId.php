<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveCabinetId
{
    /**
     * Gestionează cererea intrantă, setează ID-ul cabinetului curent în sesiune.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $user = auth()->user();

            // Asigurăm că doar utilizatorii care NU sunt SuperAdmin au scoping aplicat
            // (SuperAdmin are acces la toate datele, confirmat in P2)
            if ($user->hasRole('SuperAdmin')) {
                 // SuperAdmin-ul nu trebuie sa aiba Global Scope aplicat
                 session()->forget('current_cabinet_id');
            } else {
                 // Utilizatorii normali (Owner, Psiholog) sunt legati de un cabinet
                $cabinetId = $user->cabinet_id;

                if ($cabinetId) {
                    // Seteaza ID-ul cabinetului in sesiune. Acest ID este preluat de Traitul BelongsToCabinet.
                    session(['current_cabinet_id' => $cabinetId]);
                } else {
                    // Previne accesul daca utilizatorul nu este SuperAdmin si nu are cabinet
                    // Aici s-ar putea adauga o redirectionare catre o pagina de eroare
                    session()->forget('current_cabinet_id');
                }
            }
        } else {
             // Inlătură ID-ul cabinetului pentru utilizatorii nelogați
             session()->forget('current_cabinet_id');
        }

        return $next($request);
    }
}
