@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Nova rezervacija</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif



    <p class="text-muted">Rezervaciju dodaje: <strong>{{ auth()->user()->Ime }} {{ auth()->user()->Prezime }}</strong></p>


    <form action="{{ route('rezervacija.store') }}" method="POST">
        @csrf

        {{-- Automatski dodeli ulogovanog zaposlenog --}}
        <input type="hidden" name="ZaposleniId" value="{{ auth()->user()->ZaposleniId }}">

        <div class="mb-3">
            <label for="GostId" class="form-label">Gost</label>
            <select name="GostId" class="form-select" required>
                @foreach($gosti as $gost)
                    <option value="{{ $gost->GostId }}">{{ $gost->Ime }} {{ $gost->Prezime }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="SobaId" class="form-label">Soba</label>
            <select name="SobaId" class="form-select" required>
                @foreach($sobe as $soba)
                    <option value="{{ $soba->SobaId }}">Soba {{ $soba->SobaId }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="DatumPrijave" class="form-label">Datum prijave</label>
            <input type="datetime-local" name="DatumPrijave" class="form-control" required>
        </div>
        
        <div class="mb-3">
            <label for="DatumOdjave" class="form-label">Datum odjave</label>
            <input type="datetime-local" name="DatumOdjave" class="form-control" required>
        </div>
        

        {{-- Po defaultu status je "Na čekanju" (0) --}}
        <input type="hidden" name="Status" value="0">


        <button type="submit" class="btn btn-primary">Sačuvaj</button>
        <a href="{{ route('pocetna') }}" class="btn btn-secondary">Nazad</a>
    </form>
</div>
@endsection
