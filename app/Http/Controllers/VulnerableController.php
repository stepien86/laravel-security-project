<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VulnerableController extends Controller
{
    /**
     * Strona demonstracji podatności.
     * UWAGA: Ten kod zawiera CELOWE podatności — tylko do celów edukacyjnych!
     */
    public function index(Request $request)
    {
        $data = [];

        // ─────────────────────────────────────────────────
        // TEST #1: SQL INJECTION
        // ❌ PODATNE: raw query z konkatenacją stringa
        // ─────────────────────────────────────────────────
        if ($request->has('do_sqli')) {
            $search = $request->input('search_vuln', '');

            try {
                // CELOWO PODATNY KOD — raw query bez parametryzacji
                // Payload: ' OR '1'='1  →  zwróci WSZYSTKICH użytkowników
                $query = "SELECT id, name, email, created_at FROM users WHERE name = '" . $search . "'";
                $data['sqliResults'] = DB::select($query);

            } catch (\Exception $e) {
                // W trybie APP_DEBUG=true błąd SQL ujawnia strukturę bazy!
                $data['sqliError'] = $e->getMessage();
                $data['sqliResults'] = [];
            }
        }

        // ─────────────────────────────────────────────────
        // TEST #2: XSS (Cross-Site Scripting)
        // ❌ PODATNE: dane od użytkownika przekazane do {!! !!}
        // ─────────────────────────────────────────────────
        if ($request->has('do_xss')) {
            // Brak jakiegokolwiek filtrowania — przekazujemy raw input
            // W widoku: {!! $xssRaw !!} — skrypt zostanie wykonany!
            $data['xssRaw'] = $request->input('xss_input', '');
        }

        return view('vulnerable.index', $data);
    }
}
