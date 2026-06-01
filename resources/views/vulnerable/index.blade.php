@extends('layouts.app')
@section('title', 'Strona Podatna')

@section('content')

    @php $breadcrumbs = ['Strona Podatna' => '#']; @endphp

    <div class="page-header">
        <h1>Strona Podatna <span class="badge badge-danger" style="font-size:0.75rem; vertical-align:middle">PODATNA</span>
        </h1>
        <p>Celowo wprowadzone podatnosci — wylacznie do celow edukacyjnych i demonstracyjnych</p>
    </div>

    <div class="alert alert-danger">
        <strong>UWAGA:</strong> Ten kod zawiera <strong>celowe podatnosci</strong> na SQL Injection, XSS i brak walidacji.
        Kazdy formularz ponizej ma wyswietlony podatny kod zrodlowy.
        Testuj podane payloady i obserwuj wyniki!
    </div>

    {{-- SEKCJA 1: SQL INJECTION --}}
    <div class="card" style="border-top: 4px solid #dc2626;">
        <div class="card-header">
            <h2>Test 1 — SQL Injection</h2>
            <span class="badge badge-danger">OWASP A03</span>
        </div>
        <div class="card-body">

            <p style="color:#6b7280; font-size:0.9rem; margin-bottom:1rem;">
                Wyszukiwanie uzytkownikow przez <strong>raw query bez parametryzacji</strong>.
                Wstrzyknij SQL Injection do pola ponizej.
            </p>

            <div class="code-block" style="margin-bottom:1.25rem; font-size:0.82rem;">
                // PODATNY KOD (VulnerableController.php)
                $query   = "SELECT * FROM users WHERE name = '" . $search . "'";
                $results = DB::select($query);
            </div>

            <div
                style="background:#fff8f0; border:1px solid #fed7aa; border-radius:8px; padding:1rem; margin-bottom:1.25rem;">
                <p style="font-size:0.85rem; font-weight:600; color:#c2410c; margin-bottom:0.5rem;">Payloady do
                    przetestowania:</p>
                <div style="display:flex; flex-direction:column; gap:0.4rem;">
                    <div
                        style="font-family:'Courier New',monospace; font-size:0.83rem; background:#1a1a2e; color:#ff4757; padding:0.35rem 0.75rem; border-radius:5px;">
                        ' OR '1'='1
                    </div>
                    <div
                        style="font-family:'Courier New',monospace; font-size:0.83rem; background:#1a1a2e; color:#ff4757; padding:0.35rem 0.75rem; border-radius:5px;">
                        ' OR 1=1--
                    </div>
                    <div
                        style="font-family:'Courier New',monospace; font-size:0.83rem; background:#1a1a2e; color:#ff4757; padding:0.35rem 0.75rem; border-radius:5px;">
                        admin'--
                    </div>
                </div>
            </div>

            <form method="GET" action="{{ route('vulnerable.index') }}">
                <div class="form-group">
                    <label>Szukaj uzytkownika (PODATNE wyszukiwanie):</label>
                    <div style="display:flex; gap:0.75rem;">
                        <input type="text" name="search_vuln" class="form-control" style="border-color:#dc2626; flex:1;"
                            placeholder="Wpisz nazwe lub wklej payload SQL..." value="{{ request('search_vuln') }}">
                        <button type="submit" class="btn btn-danger" name="do_sqli" value="1">
                            Szukaj (PODATNIE)
                        </button>
                    </div>
                </div>
            </form>

            @if (request('do_sqli') && isset($sqliResults))
                <div style="margin-top:1rem;">
                    <div class="alert alert-danger" style="margin-bottom:0.75rem;">
                        <strong>Wynik zapytania (podatne):</strong>
                        Wykonane zapytanie:
                        <code style="background:rgba(0,0,0,0.1); padding:0.1rem 0.4rem; border-radius:3px;">
                            SELECT * FROM users WHERE name = '{{ request('search_vuln') }}'
                        </code>
                    </div>
                    @if (count($sqliResults) > 0)
                        <div class="alert alert-danger">
                            <strong>ATAK UDANY — zwrocono {{ count($sqliResults) }} rekordow!</strong>
                            @if (count($sqliResults) > 1)
                                SQL Injection zadzialal — wyciekly WSZYSTKIE rekordy z tabeli users!
                            @endif
                        </div>
                        <table class="results-table" style="border:1px solid #fca5a5; border-radius:8px; overflow:hidden;">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Imie</th>
                                    <th>Email</th>
                                    <th>Utworzony</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($sqliResults as $user)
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
                        <div class="alert alert-warning">Brak wynikow dla podanego zapytania.</div>
                    @endif
                </div>
            @endif

            @if (isset($sqliError))
                <div class="alert alert-danger" style="margin-top:1rem;">
                    <strong>Blad SQL (w trybie debug ujawnia strukture bazy!):</strong><br>
                    <code>{{ $sqliError }}</code>
                </div>
            @endif

        </div>
    </div>

    {{-- SEKCJA 2: XSS --}}
    <div class="card" style="border-top: 4px solid #dc2626;">
        <div class="card-header">
            <h2>Test 2 — Cross-Site Scripting (XSS)</h2>
            <span class="badge badge-danger">OWASP A03</span>
        </div>
        <div class="card-body">

            <p style="color:#6b7280; font-size:0.9rem; margin-bottom:1rem;">
                Komentarz wyswietlany przez <strong>&#123;!! !!&#125;</strong> — bez escapowania HTML.
                Wstrzykniety skrypt zostanie <strong>wykonany przez przegladarke</strong>.
            </p>

            <div class="code-block" style="margin-bottom:1.25rem; font-size:0.82rem;">
                // PODATNE — raw HTML, XSS mozliwy:
                &#123;!! $xssRaw !!&#125;

                // BEZPIECZNE — auto-escape:
                &#123;&#123; $xssRaw &#125;&#125;
            </div>

            <div
                style="background:#fff8f0; border:1px solid #fed7aa; border-radius:8px; padding:1rem; margin-bottom:1.25rem;">
                <p style="font-size:0.85rem; font-weight:600; color:#c2410c; margin-bottom:0.5rem;">Payloady XSS do
                    przetestowania:</p>
                <div style="display:flex; flex-direction:column; gap:0.4rem;">
                    <div
                        style="font-family:'Courier New',monospace; font-size:0.82rem; background:#1a1a2e; color:#ff4757; padding:0.35rem 0.75rem; border-radius:5px;">
                        &lt;script&gt;alert('XSS dziala!')&lt;/script&gt;
                    </div>
                    <div
                        style="font-family:'Courier New',monospace; font-size:0.82rem; background:#1a1a2e; color:#ff4757; padding:0.35rem 0.75rem; border-radius:5px;">
                        &lt;img src=x onerror="alert('Cookie: '+document.cookie)"&gt;
                    </div>
                    <div
                        style="font-family:'Courier New',monospace; font-size:0.82rem; background:#1a1a2e; color:#ff4757; padding:0.35rem 0.75rem; border-radius:5px;">
                        &lt;b style="color:red"&gt;To jest wstrzykniety HTML!&lt;/b&gt;
                    </div>
                </div>
            </div>

            <form method="GET" action="{{ route('vulnerable.index') }}">
                <div class="form-group">
                    <label>Wpisz komentarz (PODATNE — uzywa raw HTML):</label>
                    <textarea name="xss_input" class="form-control" style="border-color:#dc2626;" rows="3"
                        placeholder="Wklej payload XSS...">{{ request('xss_input') }}</textarea>
                </div>
                <button type="submit" class="btn btn-danger" name="do_xss" value="1">
                    Wyslij komentarz (PODATNIE)
                </button>
            </form>

            @if (request('do_xss') && isset($xssRaw))
                <div style="margin-top:1.25rem;">

                    <div style="margin-bottom:0.5rem;">
                        <span style="font-size:0.85rem; font-weight:600; color:#dc2626;">
                            Wyswietlone PODATNIE przez &#123;!! !!&#125;:
                        </span>
                    </div>
                    <div
                        style="background:#fff0f0; border:2px dashed #dc2626; border-radius:8px; padding:1rem; min-height:3rem;">
                        {!! $xssRaw !!}
                    </div>

                    <div style="margin-top:0.75rem; margin-bottom:0.5rem;">
                        <span style="font-size:0.85rem; font-weight:600; color:#16a34a;">
                            Wyswietlone BEZPIECZNIE przez &#123;&#123; &#125;&#125;:
                        </span>
                    </div>
                    <div
                        style="background:#f0fff4; border:2px dashed #16a34a; border-radius:8px; padding:1rem; min-height:3rem; font-family:'Courier New',monospace; font-size:0.85rem;">
                        {{ $xssRaw }}
                    </div>

                </div>
            @endif

        </div>
    </div>

    {{-- SEKCJA 3: BRAK WALIDACJI --}}
    <div class="card" style="border-top: 4px solid #dc2626;">
        <div class="card-header">
            <h2>Test 3 — Brak walidacji danych</h2>
            <span class="badge badge-warning">OWASP A04</span>
        </div>
        <div class="card-body">

            <p style="color:#6b7280; font-size:0.9rem; margin-bottom:1rem;">
                Formularz bez walidacji — mozesz wpisac ujemna ilosc, 0 zl lub tekst zamiast liczby.
            </p>

            <div class="code-block" style="margin-bottom:1.25rem; font-size:0.82rem;">
                // PODATNY KOD — brak walidacji
                $quantity = $request->input('quantity'); // moze byc -100!
                $price = $request->input('price'); // moze byc 0 lub tekst!
                $total = $quantity * $price; // ujemna kwota = darmowy produkt!
            </div>

            <form method="GET" action="{{ route('vulnerable.index') }}">
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                    <div class="form-group">
                        <label>Ilosc (wpisz ujemna!):</label>
                        <input type="text" name="qty" class="form-control" style="border-color:#dc2626;"
                            placeholder="-100" value="{{ request('qty') }}">
                    </div>
                    <div class="form-group">
                        <label>Cena za sztuke (zl):</label>
                        <input type="text" name="price" class="form-control" style="border-color:#dc2626;"
                            placeholder="49.99" value="{{ request('price') }}">
                    </div>
                </div>
                <button type="submit" class="btn btn-danger" name="do_noval" value="1">
                    Oblicz (bez walidacji)
                </button>
            </form>

            @if (request('do_noval'))
                @php
                    $qty = request('qty');
                    $price = request('price');
                    $total = $qty * $price;
                @endphp
                <div style="margin-top:1rem;">
                    <div class="alert {{ $total < 0 ? 'alert-danger' : 'alert-warning' }}">
                        <strong>Wynik:</strong>
                        Ilosc: <code>{{ $qty }}</code> x
                        Cena: <code>{{ $price }} zl</code> =
                        <strong style="font-size:1.1rem; color:{{ $total < 0 ? '#dc2626' : '#d97706' }}">
                            {{ $total }} zl
                        </strong>
                        @if ($total < 0)
                            <br><strong>UWAGA: Ujemna kwota! W prawdziwej aplikacji = darmowy produkt lub atak!</strong>
                        @elseif($qty == 0)
                            <br>Ilosc 0 — brak walidacji przepuszcza zamowienie zerowe
                        @endif
                    </div>
                </div>
            @endif

        </div>
    </div>

    <div class="alert alert-info">
        <strong>Nastepny krok:</strong>
        Porownaj te same funkcje zaimplementowane bezpiecznie na
        <a href="{{ route('secure.index') }}" style="color:#1d4ed8; font-weight:600;">Stronie Bezpiecznej</a>.
    </div>

@endsection
