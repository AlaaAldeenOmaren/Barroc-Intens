@extends('Finance.layout')

@section('title', 'Dashboard Finance')

@section('finance-content')

    <div class="heading">
        <h1>Dashboard Finance</h1>

        <form method="GET" action="{{ route('finance.home') }}" class="actions">
            <label>
                Periode
                <select name="periode" onchange="this.form.submit()">
                    <option value="Maand" @selected($periode === 'Maand')>Maand</option>
                    <option value="Jaar" @selected($periode === 'Jaar')>Jaar</option>
                </select>
            </label>

            @if ($periode === 'Jaar')
                <label>
                    Jaar
                    <input type="number" name="jaar" value="{{ $jaar }}"
                           min="2000" max="2099" onchange="this.form.submit()">
                </label>
            @else
                <label>
                    Maand
                    <input type="month" name="maand" value="{{ $maand }}"
                           onchange="this.form.submit()">
                </label>
            @endif

            <noscript><button type="submit">Overzicht tonen</button></noscript>
        </form>
    </div>

    {{-- Inkomsten, uitgaven en saldo --}}
    <div class="grid metrics block">
        @foreach ($totalen as $label => $bedrag)
            <section class="card">
                <strong>{{ $label }}</strong>
                <div class="money">
                    € {{ number_format($bedrag / 100, 2, ',', '.') }}
                </div>
            </section>
        @endforeach
    </div>

    <div class="grid two block">
        {{-- Grafiek --}}
        <section class="card stack">
            <h2>Inkomsten en uitgaven</h2>

            <div class="legend">
                <span><i class="dot-dark"></i>Inkomsten</span>
                <span><i class="dot-light"></i>Uitgaven</span>
            </div>

            <div class="finance-chart">
                @foreach ($grafiek as $kolom)
                    <div class="finance-column">
                        <div class="finance-bars">
                            @foreach (['in' => 'Inkomsten', 'uit' => 'Uitgaven'] as $soort => $naam)
                                <span
                                    class="bar-{{ $soort }}"
                                    style="height: {{ round(100 * $kolom[$soort] / max(1, $maximum), 2) }}%"
                                    title="{{ $naam }}: € {{ number_format($kolom[$soort] / 100, 2, ',', '.') }}">
                                </span>
                            @endforeach
                        </div>
                        <small>{{ $kolom['label'] }}</small>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Openstaande facturen --}}
        <section class="card stack">
            <div class="between">
                <h2>Openstaande facturen</h2>
                <span class="badge">{{ $openstaand->count() }}</span>
            </div>

            @forelse ($openstaand->take(3) as $factuur)
                <div class="pair">
                    <a href="{{ route('finance.facturen.show', $factuur['id']) }}">
                        <strong>{{ $factuur['klant'] }}</strong>
                        <small>Vervaldatum {{ $factuur['vervaldag'] }}</small>
                    </a>
                    <span>€ {{ number_format($factuur['bedrag'] / 100, 2, ',', '.') }}</span>
                </div>
            @empty
                <p>Alle facturen zijn betaald.</p>
            @endforelse

            <a class="btn" href="{{ route('finance.facturen') }}">Alle facturen</a>
        </section>
    </div>

    {{-- Bedrijven die Finance nog moet beoordelen --}}
    <section class="card between">
        <div>
            <h2>Bedrijven ter beoordeling</h2>
            <p>{{ $wachtend->implode(', ') ?: 'Geen bedrijven in afwachting.' }}</p>
        </div>

        <a class="btn" href="{{ route('finance.bedrijven') }}">Bedrijven bekijken</a>
    </section>

@endsection
