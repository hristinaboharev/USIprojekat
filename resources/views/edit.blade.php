@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="text-center mb-4">Izmeni rezervaciju</h1>

    <form action="{{ route('rezervacija.update', $rezervacija->RezervacijaId) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- ID Sobe -->
        <div class="mb-3">
            <label for="soba_id" class="form-label">Soba ID</label>
            <input type="text" class="form-control" id="soba_id" name="soba_id" value="{{ $rezervacija->soba_id }}" readonly>
        </div>
        <!-- Cena -->
        <div class="mb-3">
            <label for="Cena" class="form-label">Cena</label>
            <input type="text" class="form-control" id="Cena" name="Cena" value="{{ $cenaSobe }}" required>
        </div>

        <!-- Tip Sobe -->
        <div class="mb-3">
            <label for="tip_sobe_id" class="form-label">Tip Sobe</label>
            <select class="form-select" id="tip_sobe_id" name="tip_sobe_id" required>
                @foreach ($tipsobe as $tip)
                    <option value="{{ $tip->TipSobeId }}" 
                            @selected($rezervacija->tip_sobe_id == $tip->TipSobeId)>{{ $tip->TipSobe }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Gost -->
        <div class="mb-3">
            <label for="gost_id" class="form-label">Gost</label>
            <select class="form-select" id="gost_id" name="gost_id" required>
                @foreach ($gosti as $gost) <!-- Pretpostavljam da je ovo lista gostiju -->
                    <option value="{{ $gost->GostId }}" 
                            @selected($rezervacija->gost_id == $gost->GostId)>{{ $gost->Ime }} {{ $gost->Prezime }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Zaposleni -->
        <div class="mb-3">
            <label for="zaposleni_id" class="form-label">Zaposleni</label>
            <select class="form-select" id="zaposleni_id" name="zaposleni_id" required>
                @foreach ($zaposleni as $z)
                    <option value="{{ $z->ZaposleniId }}" 
                            @selected($rezervacija->zaposleni_id == $z->ZaposleniId)>{{ $z->Ime }} {{ $z->Prezime }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Datum prijave -->
        <div class="mb-3">
            <label for="DatumPrijave" class="form-label">Datum prijave</label>
            <input type="datetime-local" class="form-control" id="DatumPrijave" name="DatumPrijave" value="{{ $rezervacija->DatumPrijave }}" required>
        </div>

        <!-- Datum odjave -->
        <div class="mb-3">
            <label for="DatumOdjave" class="form-label">Datum odjave</label>
            <input type="datetime-local" class="form-control" id="DatumOdjave" name="DatumOdjave" value="{{ $rezervacija->DatumOdjave }}" required>
        </div>

        <!-- Status -->
        <div class="mb-3">
            <label for="Status" class="form-label">Status</label>
            <select class="form-select" id="Status" name="Status" required>
                <option value="0" @selected($rezervacija->Status == 0)>Kreirana</option>
                <option value="-1" @selected($rezervacija->Status == -1)>Odbijena</option>
                <option value="1" @selected($rezervacija->Status == 1)>Prihvaćena</option>
            </select>
        </div>


        <button type="submit" class="btn btn-primary">Sačuvaj izmenu</button>

        <!-- Dugme za otkazivanje -->
        <a href="{{ route('pocetna') }}" class="btn btn-secondary">Otkazi</a>
    </form>
</div>
@endsection
