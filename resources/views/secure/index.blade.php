@extends('layouts.app')
@section('title', 'Strona Bezpieczna')

@section('content')

@php $breadcrumbs = ['🛡️ Strona Bezpieczna' => '#']; @endphp

<div class="page-header">
    <h1>🛡️ Strona Bezpieczna <span class="badge badge-success" style="font-size:0.75rem; vertical-align:middle">ZABEZPIECZONA</span></h1>
    <p>Te same funkcje — zaimplementowane zgodnie z zasadami bezpieczeństwa Laravel</p>
</div>

<div class="alert alert-success">
    <strong>✅ Dobre praktyki:</strong> Każdy formularz na tej stronie używa Eloquent ORM,
    walidacji, tokenów CSRF i auto-escape Blade. Możesz wkleić te same payloady co na
    stronie podatnej — zobaczysz, że ataki nie działają.
</div>

{{-- ══════════════════════════════════════════════════════════════════ --}}
{{-- SEKCJA #1: BEZPIECZNE WYSZUKIWANIE                                --}}
{{-- ══════════════════════════════════════════════════════════════════ --}}
<div class="card" style="border-top: 4px solid #16a34a;">
    <div class="card-header">
        <span style="font-size:1.2rem">🔍</span>
        <h2>Test #1 — Ochrona przed SQL Injection</h2>
        <span class="badge badge-success">CHRONIONY</span>
    </div>
    <div class="card-body">

        <p style="color:#6b7280; font-size:0.9rem; margin-bottom:1rem;">
            Wyszukiwanie przez <strong>Eloquent ORM</strong> — wszystkie zapytania są automatycznie parametryzowane.
            Wklej ten sam payload SQL co na stronie podatnej — nie zadziała.
        </p>

        <div class="code-block" style="margin-bottom:1.25rem; font-size:0.82rem;">
<span class="c-gray">// ✅ BEZPIECZNY KOD (app/Http/Controllers/SecureController.php)</span>
<span class="c-green">$users</span> = <span class="c-blue">User</span>::<span class="c-green">where</span>(<span class="c-yellow">'name'</span>, <span class="c-yellow">'like'</span>, <span class="c-yellow">'%'</span>.<span class="c-blue">$search</span>.<span class="c-yellow">'%'</span>)
              -><span class="c-green">select</span>(<span class="c-yellow">'id'</span>, <span class="c-yellow">'name'</span>, <span class="c-yellow">'email'</span>, <span class="c-yellow">'created_at'</span>)
              -><span class="c-green">get</span>();
<span class="c-gray">// PDO automatycznie binduje parametr — SQL Injection niemożliwy</span>
        </div>

        <form method="GET" action="{{ route('secure.index') }}">
            <div class="form-group">
                <label>Szukaj użytkownika (BEZPIECZNE — Eloquent ORM):</label>
                <div style="display:flex; gap:0.75rem;">
                    <input type="text"
                           name="search_safe"
                           class="form-control"
                           style="border-color:#16a34a; flex:1;"
                           placeholder="Wpisz nazwę lub wklej payload SQL — nie zadziała..."
                           value="{{ request('search_safe') }}">
                    <button type="submit" class="btn btn-success" name="do_search" value="1">
                        Szukaj (BEZPIECZNIE)
                    </button>
                </div>
            </div>
        </form>

        @if(request('do_search') && isset($safeResults))
        <div style="margin-top:1rem;">
            <div class="alert alert-success" style="margin-bottom:0.75rem;">
                <strong>✅ Wykonane zapytanie (Eloquent — parametryzowane):</strong><br>
                <code style="font-size:0.83rem;">
                    SELECT id, name, email, created_at FROM users WHERE name LIKE ?
                    &nbsp;&nbsp;[binding: "%{{ request('search_safe') }}%"]
                </code>
            </div>

            @if(count($safeResults) > 0)
                <table class="results-table" style="border:1px solid #bbf7d0; border-radius:8px; overflow:hidden;">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Imię</th>
                            <th>Email</th>
                            <th>Utworzony</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($safeResults as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->created_at }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="alert alert-info">
                    ✅ Brak wyników — SQL Injection nie przeszedł, payload traktowany jako zwykły tekst.
                </div>
            @endif
        </div>
        @endif

    </div>
</div>

{{-- ══════════════════════════════════════════════════════════════════ --}}
{{-- SEKCJA #2: BEZPIECZNY KOMENTARZ (XSS)                            --}}
{{-- ══════════════════════════════════════════════════════════════════ --}}
<div class="card" style="border-top: 4px solid #16a34a;">
    <div class="card-header">
        <span style="font-size:1.2rem">📝</span>
        <h2>Test #2 — Ochrona przed XSS</h2>
        <span class="badge badge-success">CHRONIONY</span>
    </div>
    <div class="card-body">

        <p style="color:#6b7280; font-size:0.9rem; margin-bottom:1rem;">
            Komentarz wyświetlany przez <strong>&#123;&#123; &#125;&#125;</strong> — Blade automatycznie escapuje HTML.
            Wklej ten sam XSS co na stronie podatnej — zobaczysz go jako tekst, nie wykona się.
        </p>

        <div class="code-block" style="margin-bottom:1.25rem; font-size:0.82rem;">
<span class="c-gray">// ✅ BEZPIECZNE (auto-escape przez htmlspecialchars)</span>
<span class="c-green">&#123;&#123; $commentSafe &#125;&#125;</span>

<span class="c-gray">// Blade zamienia np.:</span>
<span class="c-red">&lt;script&gt;</span>alert(<span class="c-yellow">'XSS'</span>)<span class="c-red">&lt;/script&gt;</span>
<span class="c-gray">// na bezpieczne:</span>
<span class="c-green">&amp;lt;script&amp;gt;</span>alert(<span class="c-yellow">'XSS'</span>)<span class="c-green">&amp;lt;/script&amp;gt;</span>
        </div>

        <form method="GET" action="{{ route('secure.index') }}">
            <div class="form-group">
                <label>Wpisz komentarz (BEZPIECZNE — używa &#123;&#123; &#125;&#125;):</label>
                <textarea name="safe_comment"
                          class="form-control"
                          style="border-color:#16a34a;"
                          rows="3"
                          placeholder="Wklej payload XSS — zostanie wyświetlony jako tekst...">{{ request('safe_comment') }}</textarea>
            </div>
            <button type="submit" class="btn btn-success" name="do_comment" value="1">
                Wyślij komentarz (BEZPIECZNIE)
            </button>
        </form>

        @if(request('do_comment') && isset($commentSafe))
        <div style="margin-top:1.25rem;">
            <div style="margin-bottom:0.5rem;">
                <span style="font-size:0.85rem; font-weight:600; color:#16a34a;">
                    ✅ Wyświetlone BEZPIECZNIE przez &#123;&#123; &#125;&#125;:
                </span>
            </div>
            <div style="background:#f0fff4; border:2px solid #16a34a; border-radius:8px; padding:1rem; min-height:3rem; font-family:'Courier New',monospace; font-size:0.85rem; word-break:break-all;">
                {{ $commentSafe }}
            </div>
            <p style="font-size:0.82rem; color:#6b7280; margin-top:0.5rem;">
                ℹ️ Skrypt nie wykonał się — Blade zamienił &lt; i &gt; na encje HTML.
            </p>
        </div>
        @endif

    </div>
</div>

{{-- ══════════════════════════════════════════════════════════════════ --}}
{{-- SEKCJA #3: BEZPIECZNY FORMULARZ Z WALIDACJĄ + CSRF               --}}
{{-- ══════════════════════════════════════════════════════════════════ --}}
<div class="card" style="border-top: 4px solid #16a34a;">
    <div class="card-header">
        <span style="font-size:1.2rem">✅</span>
        <h2>Test #3 — Walidacja + CSRF Token</h2>
        <span class="badge badge-success">CHRONIONY</span>
    </div>
    <div class="card-body">

        <p style="color:#6b7280; font-size:0.9rem; margin-bottom:1rem;">
            Formularz z <strong>walidacją Laravel</strong> i <strong>tokenem CSRF</strong>.
            Wpisz ujemną ilość lub 0 — walidacja odrzuci żądanie.
        </p>

        <div class="code-block" style="margin-bottom:1.25rem; font-size:0.82rem;">
<span class="c-gray">// ✅ BEZPIECZNY KOD — walidacja</span>
<span class="c-blue">$validated</span> = <span class="c-blue">$request</span>-><span class="c-green">validate</span>([
    <span class="c-yellow">'quantity'</span> => <span class="c-yellow">'required|integer|min:1|max:100'</span>,
    <span class="c-yellow">'price'</span>    => <span class="c-yellow">'required|numeric|min:0.01'</span>,
]);
<span class="c-gray">// Ujemna ilość lub 0 → walidacja zwróci błąd 422</span>
        </div>

        {{-- Sprawdzanie tokenu CSRF w kodzie --}}
        <div style="background:#f0fff4; border:1px solid #bbf7d0; border-radius:8px; padding:0.85rem 1rem; margin-bottom:1.25rem; font-size:0.85rem;">
            <strong style="color:#16a34a;">🔑 Token CSRF tej sesji:</strong><br>
            <code style="font-family:'Courier New',monospace; font-size:0.8rem; color:#374151; word-break:break-all;">
                {{ csrf_token() }}
            </code>
        </div>

        @if($errors->any())
        <div class="alert alert-danger">
            <strong>❌ Błędy walidacji (formularz odrzucony):</strong>
            <ul style="margin-top:0.5rem; padding-left:1.25rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @if(session('calc_result'))
        <div class="alert alert-success">
            <strong>✅ Obliczono pomyślnie (walidacja przeszła):</strong>
            {{ session('calc_result') }}
        </div>
        @endif

        <form method="POST" action="{{ route('secure.calculate') }}">
            @csrf  {{-- ← TOKEN CSRF --}}
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                <div class="form-group">
                    <label>Ilość (min: 1, max: 100):</label>
                    <input type="number"
                           name="quantity"
                           class="form-control {{ $errors->has('quantity') ? 'is-invalid' : '' }}"
                           style="border-color:#16a34a;"
                           placeholder="np. 5"
                           value="{{ old('quantity') }}">
                    @error('quantity')
                        <span style="font-size:0.82rem; color:#dc2626;">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <label>Cena za sztukę (zł, min: 0.01):</label>
                    <input type="number"
                           step="0.01"
                           name="price"
                           class="form-control {{ $errors->has('price') ? 'is-invalid' : '' }}"
                           style="border-color:#16a34a;"
                           placeholder="np. 49.99"
                           value="{{ old('price') }}">
                    @error('price')
                        <span style="font-size:0.82rem; color:#dc2626;">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <button type="submit" class="btn btn-success">
                Oblicz (z walidacją + CSRF)
            </button>
            <span style="font-size:0.82rem; color:#6b7280; margin-left:0.75rem;">
                💡 Spróbuj wpisać -100 lub 0 — walidacja odrzuci formularz
            </span>
        </form>

    </div>
</div>

{{-- ══════════════════════════════════════════════════════════════════ --}}
{{-- SEKCJA #4: PORÓWNANIE SIDE-BY-SIDE                               --}}
{{-- ══════════════════════════════════════════════════════════════════ --}}
<div class="card">
    <div class="card-header">
        <span style="font-size:1.2rem">⚖️</span>
        <h2>Porównanie — Podatny vs Bezpieczny</h2>
        <span class="badge badge-info">PODSUMOWANIE</span>
    </div>
    <div class="card-body" style="padding:0;">
        <table class="results-table">
            <thead>
                <tr>
                    <th>Atak</th>
                    <th style="color:#dc2626;">☠️ Kod podatny</th>
                    <th style="color:#16a34a;">🛡️ Kod bezpieczny</th>
                    <th>Mechanizm ochrony</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>SQL Injection</strong></td>
                    <td style="color:#dc2626; font-family:'Courier New',monospace; font-size:0.82rem;">
                        DB::select("...'".$input."'")
                    </td>
                    <td style="color:#16a34a; font-family:'Courier New',monospace; font-size:0.82rem;">
                        User::where('name', $input)
                    </td>
                    <td><span class="badge badge-success">Eloquent ORM</span></td>
                </tr>
                <tr>
                    <td><strong>XSS</strong></td>
                    <td style="color:#dc2626; font-family:'Courier New',monospace; font-size:0.82rem;">
                        &#123;!! $input !!&#125;
                    </td>
                    <td style="color:#16a34a; font-family:'Courier New',monospace; font-size:0.82rem;">
                        &#123;&#123; $input &#125;&#125;
                    </td>
                    <td><span class="badge badge-success">Blade auto-escape</span></td>
                </tr>
                <tr>
                    <td><strong>CSRF</strong></td>
                    <td style="color:#dc2626; font-family:'Courier New',monospace; font-size:0.82rem;">
                        &lt;form&gt; (brak tokenu)
                    </td>
                    <td style="color:#16a34a; font-family:'Courier New',monospace; font-size:0.82rem;">
                        &lt;form&gt; @csrf
                    </td>
                    <td><span class="badge badge-success">VerifyCsrfToken</span></td>
                </tr>
                <tr>
                    <td><strong>Brak walidacji</strong></td>
                    <td style="color:#dc2626; font-family:'Courier New',monospace; font-size:0.82rem;">
                        $request->input('qty')
                    </td>
                    <td style="color:#16a34a; font-family:'Courier New',monospace; font-size:0.82rem;">
                        $request->validate([...])
                    </td>
                    <td><span class="badge badge-success">FormRequest</span></td>
                </tr>
                <tr>
                    <td><strong>Mass Assignment</strong></td>
                    <td style="color:#dc2626; font-family:'Courier New',monospace; font-size:0.82rem;">
                        Model::create($request->all())
                    </td>
                    <td style="color:#16a34a; font-family:'Courier New',monospace; font-size:0.82rem;">
                        $fillable = ['name',...]
                    </td>
                    <td><span class="badge badge-success">$fillable</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="alert alert-info">
    <strong>⬅️ Wróć do strony podatnej</strong> i wklej te same payloady —
    <a href="{{ route('vulnerable.index') }}" style="color:#1d4ed8; font-weight:600;">☠️ Strona Podatna</a>
    | obserwuj różnicę w zachowaniu aplikacji.
</div>

@endsection
