<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class SecureController extends Controller
{
    /**
     * Strona demonstracji bezpiecznych praktyk.
     * ✅ Każda operacja używa mechanizmów ochrony Laravel.
     */
    public function index(Request $request)
    {
        $data = [];

        // ─────────────────────────────────────────────────
        // TEST #1: Ochrona przed SQL Injection
        // ✅ BEZPIECZNE: Eloquent ORM — automatyczna parametryzacja
        // ─────────────────────────────────────────────────
        if ($request->has('do_search')) {
            $search = $request->input('search_safe', '');

            // Eloquent automatycznie parametryzuje zapytanie przez PDO
            // Payload SQL jest traktowany jako zwykły tekst, nie kod SQL
            $data['safeResults'] = User::where('name', 'like', '%' . $search . '%')
                ->select('id', 'name', 'email', 'created_at')
                ->get();
        }

        // ─────────────────────────────────────────────────
        // TEST #2: Ochrona przed XSS
        // ✅ BEZPIECZNE: dane przekazane do {{ }} w Blade
        // ─────────────────────────────────────────────────
        if ($request->has('do_comment')) {
            // Przekazujemy raw input DO WIDOKU — ale w widoku używamy {{ }}
            // Blade automatycznie wywoła htmlspecialchars()
            $data['commentSafe'] = $request->input('safe_comment', '');
        }

        return view('secure.index', $data);
    }

    /**
     * TEST #3: Bezpieczne obliczenie z walidacją + CSRF
     * ✅ BEZPIECZNE: walidacja Laravel odrzuca nieprawidłowe dane
     * ✅ BEZPIECZNE: @csrf w formularzu chroni przed CSRF
     */
    public function calculate(Request $request)
    {
        // Walidacja odrzuci ujemne liczby, zero, tekst zamiast liczby
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1|max:100',
            'price'    => 'required|numeric|min:0.01',
        ]);

        $total = $validated['quantity'] * $validated['price'];

        return redirect()
            ->route('secure.index')
            ->with('calc_result',
                "Ilość: {$validated['quantity']} × Cena: {$validated['price']} zł = " .
                number_format($total, 2, ',', ' ') . " zł ✅"
            );
    }
}
