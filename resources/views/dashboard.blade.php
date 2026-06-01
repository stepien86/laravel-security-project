@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')

    <div class="page-header">
        <h1>👋 Witaj, {{ Auth::user()->name }}!</h1>
        <p>Panel demonstracyjny mechanizmów bezpieczeństwa frameworka Laravel</p>
    </div>

    {{-- INFO BANNER --}}
    <div class="alert alert-info">
        <strong>🎓 Cel projektu:</strong>
        Ta aplikacja demonstruje różnicę między <strong>kodem podatnym na ataki</strong>
        a <strong>kodem zabezpieczonym</strong> w frameworku Laravel.
        Każda strona zawiera interaktywne formularze — możesz testować payloady i obserwować wyniki.
    </div>

    {{-- DWIE KARTY --}}
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">

        {{-- KARTA: STRONA PODATNA --}}
        <div class="card" style="border-top: 4px solid #dc2626;">
            <div class="card-header">
                <span style="font-size:1.4rem">☠️</span>
                <h2>Strona Podatna</h2>
                <span class="badge badge-danger">NIEBEZPIECZNA</span>
            </div>
            <div class="card-body">
                <p style="color:#6b7280; font-size:0.9rem; margin-bottom:1rem; line-height:1.5">
                    Demonstracja podatności celowo wprowadzonych do kodu. Możesz przetestować
                    ataki i zobaczyć jak działają w praktyce.
                </p>

                <div style="display:flex; flex-direction:column; gap:0.5rem; margin-bottom:1.2rem;">
                    <div style="display:flex; align-items:center; gap:0.5rem; font-size:0.88rem;">
                        <span style="color:#dc2626; font-size:1rem">✗</span>
                        <span>SQL Injection — raw query bez parametryzacji</span>
                    </div>
                    <div style="display:flex; align-items:center; gap:0.5rem; font-size:0.88rem;">
                        <span style="color:#dc2626; font-size:1rem">✗</span>
                        <span>XSS — wyświetlanie HTML bez escapowania (&#123;!! !!&#125;)</span>
                    </div>
                    <div style="display:flex; align-items:center; gap:0.5rem; font-size:0.88rem;">
                        <span style="color:#dc2626; font-size:1rem">✗</span>
                        <span>Brak walidacji danych wejściowych</span>
                    </div>
                    <div style="display:flex; align-items:center; gap:0.5rem; font-size:0.88rem;">
                        <span style="color:#dc2626; font-size:1rem">✗</span>
                        <span>Mass Assignment — brak $fillable</span>
                    </div>
                </div>

                <a href="{{ route('vulnerable.index') }}" class="btn btn-danger"
                    style="display:inline-block; text-decoration:none;">
                    Przejdź do strony podatnej →
                </a>
            </div>
        </div>

        {{-- KARTA: STRONA BEZPIECZNA --}}
        <div class="card" style="border-top: 4px solid #16a34a;">
            <div class="card-header">
                <span style="font-size:1.4rem">🛡️</span>
                <h2>Strona Bezpieczna</h2>
                <span class="badge badge-success">ZABEZPIECZONA</span>
            </div>
            <div class="card-body">
                <p style="color:#6b7280; font-size:0.9rem; margin-bottom:1rem; line-height:1.5">
                    Ten sam zestaw funkcji — ale zaimplementowany z zastosowaniem
                    najlepszych praktyk bezpieczeństwa Laravel.
                </p>

                <div style="display:flex; flex-direction:column; gap:0.5rem; margin-bottom:1.2rem;">
                    <div style="display:flex; align-items:center; gap:0.5rem; font-size:0.88rem;">
                        <span style="color:#16a34a; font-size:1rem">✓</span>
                        <span>Eloquent ORM — automatyczna parametryzacja SQL</span>
                    </div>
                    <div style="display:flex; align-items:center; gap:0.5rem; font-size:0.88rem;">
                        <span style="color:#16a34a; font-size:1rem">✓</span>
                        <span>Blade &#123;&#123; &#125;&#125; — auto-escape XSS</span>
                    </div>
                    <div style="display:flex; align-items:center; gap:0.5rem; font-size:0.88rem;">
                        <span style="color:#16a34a; font-size:1rem">✓</span>
                        <span>Walidacja + sanityzacja danych wejściowych</span>
                    </div>
                    <div style="display:flex; align-items:center; gap:0.5rem; font-size:0.88rem;">
                        <span style="color:#16a34a; font-size:1rem">✓</span>
                        <span>CSRF token + $fillable w modelu</span>
                    </div>
                </div>

                <a href="{{ route('secure.index') }}" class="btn btn-success"
                    style="display:inline-block; text-decoration:none;">
                    Przejdź do strony bezpiecznej →
                </a>
            </div>
        </div>

    </div>

    {{-- OWASP TOP 10 MINI TABLE --}}
    <div class="card">
        <div class="card-header">
            <span style="font-size:1.2rem">📋</span>
            <h2>OWASP Top 10 — pokrycie w tej demonstracji</h2>
        </div>
        <div class="card-body" style="padding: 0;">
            <table class="results-table">
                <thead>
                    <tr>
                        <th>Zagrożenie</th>
                        <th>Mechanizm Laravel</th>
                        <th>Demo</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>A03 — SQL Injection</strong></td>
                        <td>Eloquent ORM / Query Builder</td>
                        <td>Strona podatna #1</td>
                        <td><span class="badge badge-success">Zademonstrowane</span></td>
                    </tr>
                    <tr>
                        <td><strong>A03 — XSS</strong></td>
                        <span>Blade &#123;&#123; &#125;&#125; — auto-escape XSS</span>
                        <td>Strona podatna #2</td>
                        <td><span class="badge badge-success">Zademonstrowane</span></td>
                    </tr>
                    <tr>
                        <td><strong>A01 — Broken Access Control</strong></td>
                        <td>Middleware auth + Gates</td>
                        <td>Ten panel (tylko po loginie)</td>
                        <td><span class="badge badge-success">Zademonstrowane</span></td>
                    </tr>
                    <tr>
                        <td><strong>A04 — Mass Assignment</strong></td>
                        <td>$fillable / $guarded</td>
                        <td>Strona bezpieczna #3</td>
                        <td><span class="badge badge-success">Zademonstrowane</span></td>
                    </tr>
                    <tr>
                        <td><strong>A07 — Auth Failures</strong></td>
                        <td>Laravel Breeze + throttle</td>
                        <td>Formularz logowania</td>
                        <td><span class="badge badge-info">Wbudowane</span></td>
                    </tr>
                    <tr>
                        <td><strong>A02 — Cryptographic Failures</strong></td>
                        <td>bcrypt / AES-256-CBC</td>
                        <td>Hasła w bazie danych</td>
                        <td><span class="badge badge-info">Wbudowane</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- INSTRUKCJA --}}
    <div class="alert alert-warning">
        <strong>⚠️ Tylko do celów edukacyjnych!</strong>
        Podatności na stronie "Podatnej" są celowo wprowadzone. Testuj wyłącznie lokalnie.
        Nigdy nie wdrażaj podatnego kodu na serwerze produkcyjnym.
    </div>

@endsection
