@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="text-center mb-4">Izmeni rezervaciju</h1>

    <form action="{{ route('rezervacija.update', $rezervacija->RezervacijaId) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Prikazuj RezervacijaId kao samo za čitanje -->
        <div class="form-group row">
            <label for="RezervacijaId" class="col-sm-2 col-form-label">Rezervacija ID</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" id="RezervacijaId" name="RezervacijaId" value="{{ $rezervacija->RezervacijaId }}" readonly>
            </div>
        </div>

        {{-- <!-- Polje za gost_id --}}
        <div class="form-group row">
            <label for="gost_id" class="col-sm-2 col-form-label">Gost</label>
            <div class="col-sm-10">
                <!-- Prikazivanje imena i prezimena u readonly input polju -->
                <input type="text" class="form-control" id="gost_id" name="gost_id" value="{{ $gost->Ime }} {{ $gost->Prezime }}" readonly>
                
                <!-- Skriveno polje za gost_id, koji se šalje u formi -->
                <input type="hidden" name="gost_id" value="{{ $gost->GostId }}">
            </div>
        </div>
            
        
        
        

        <!-- Polje za soba_id kao dropdown -->
        <div class="form-group row">
            <label for="soba_id" class="col-sm-2 col-form-label">Soba</label>
            <div class="col-sm-10">
                <select class="form-control" id="soba_id" name="soba_id" required>
                    @foreach($sobe as $soba)
                        <option value="{{ $soba->SobaId }}">
                            {{ $soba->SobaId }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        

        <!-- Polje za zaposleni_id kao dropdown -->
        <div class="form-group row">
            <label for="zaposleni_id" class="col-sm-2 col-form-label">Zaposleni</label>
            <div class="col-sm-10">
                <select class="form-control" id="zaposleni_id" name="zaposleni_id" required>
                    @foreach($zaposleni as $z)
                        <option value="{{ $z->ZaposleniId }}" @selected($rezervacija->zaposleni_id == $z->ZaposleniId)>
                            {{ $z->Ime }} {{ $z->Prezime }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>


        <!-- Polje za datum prijave -->
        <div class="form-group row">
            <label for="DatumPrijave" class="col-sm-2 col-form-label">Datum prijave</label>
            <div class="col-sm-10">
                <input type="datetime-local" class="form-control" id="DatumPrijave" name="DatumPrijave" value="{{ $rezervacija->DatumPrijave }}" required>
            </div>
        </div>

        <!-- Polje za datum odjave -->
        <div class="form-group row">
            <label for="DatumOdjave" class="col-sm-2 col-form-label">Datum odjave</label>
            <div class="col-sm-10">
                <input type="datetime-local" class="form-control" id="DatumOdjave" name="DatumOdjave" value="{{ $rezervacija->DatumOdjave }}" required>
            </div>
        </div>

        <!-- Polje za status -->
        <div class="form-group row">
            <label for="Status" class="col-sm-2 col-form-label">Status</label>
            <div class="col-sm-10">
                <select class="form-control" id="Status" name="Status" required>
                    <option value="1" {{ $rezervacija->Status == 1 ? 'selected' : '' }}>Potvrđeno</option>
                    <option value="0" {{ $rezervacija->Status == 0 ? 'selected' : '' }}>Na čekanju</option>
                    <option value="2" {{ $rezervacija->Status == 2 ? 'selected' : '' }}>Otkazano</option>
                </select>
            </div>
        </div>


        <br>
        <!-- Dugme za potvrdu izmene -->
        <div class="form-group row">
            <div class="col-sm-10 offset-sm-2">
                <button type="submit" class="btn btn-success btn-sm">Izmeni</button>
            </div>
        </div>
    </form>
</div>
@endsection
