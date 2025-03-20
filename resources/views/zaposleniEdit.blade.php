@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="text-center mb-4">Izmeni Zaposlenog</h1>

    <form action="{{ route('zaposleni.update', $zaposleni->ZaposleniId) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="Ime" class="form-label">Ime</label>
            <input type="text" class="form-control" id="Ime" name="Ime" value="{{ $zaposleni->Ime }}" required>
        </div>

        <div class="mb-3">
            <label for="Prezime" class="form-label">Prezime</label>
            <input type="text" class="form-control" id="Prezime" name="Prezime" value="{{ $zaposleni->Prezime }}" required>
        </div>

        <div class="mb-3">
            <label for="pozicija" class="form-label">Pozicija</label>
            <select class="form-select" id="pozicija" name="pozicija_id" required>
                @foreach ($pozicije as $pozicija)
                    <option value="{{ $pozicija->PozicijaId }}" {{ $zaposleni->pozicija_id == $pozicija->PozicijaId ? 'selected' : '' }}>
                        {{ $pozicija->NazivPozicije }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Sačuvaj izmenu</button>

        <!-- Dugme za otkazivanje (preusmeravanje na listu zaposlenih) -->
        <a href="{{ route('zaposleni') }}" class="btn btn-secondary">Otkazi</a>
    </form>
</div>
@endsection
