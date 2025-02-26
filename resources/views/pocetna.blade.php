@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="text-center mb-4">Spisak rezervacija</h1>

    @if($rezervacije->isEmpty())
        <div class="alert alert-warning text-center">Nema dostupnih rezervacija.</div>
    @else
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Gost</th>
                        <th>Soba</th>
                        <th>Zaposleni</th>
                        <th>Datum prijave</th>
                        <th>Datum odjave</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rezervacije as $rezervacija)
                        <tr>
                            <td>{{ $rezervacija->RezervacijaId }}</td>
                            <td>{{ $rezervacija->gost->Ime }} {{ $rezervacija->gost->Prezime }}</td>
                            <td>{{ $rezervacija->soba->SobaId }}</td>
                            <td>{{ $rezervacija->zaposleni->Ime }} {{ $rezervacija->zaposleni->Prezime }}</td>
                            <td>{{ $rezervacija->DatumPrijave }}</td>
                            <td>{{ $rezervacija->DatumOdjave }}</td>
                            <td>
                                @if($rezervacija->Status == 1)
                                    <span class="badge bg-success">Potvrđeno</span>
                                @elseif($rezervacija->Status == 0)
                                    <span class="badge bg-warning">Na čekanju</span>
                                @else
                                    <span class="badge bg-danger">Otkazano</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
