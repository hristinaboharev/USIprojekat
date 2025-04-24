@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="text-center mb-4" style="color: #303030;">Spisak rezervacija</h1>

    @if($rezervacije->isEmpty())
        <div class="alert alert-warning text-center">Nema dostupnih rezervacija.</div>
    @else


    <div class="text-start mt-4">
        
        <a href="{{ route('rezervacija.create') }}" class="btn btn-success" style="background-color: #ECEFCA; color: #303030; border: 2px solid #ECEFCA;">
            <b>Dodaj novu rezervaciju</b>
        </a>
    </div>
    
    <br>
        <div class="table-responsive" >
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
                        <th>Opcije</th>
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
                                    <span style="background-color: #adf7b6; border: 2px solid #adf7b6; border-radius: 5px; padding: 2px 4px;">Potvrđeno</span>
                                @elseif($rezervacija->Status == 0)
                                    <span style="background-color: #ffee93; border: 2px solid #ffee93; border-radius: 5px; padding: 2px 4px;">Na čekanju</span>
                                @else
                                    <span style="background-color: #ffc09f; border: 2px solid #ffc09f; border-radius: 5px; padding: 2px 5px;">Otkazano</span>
                                @endif
                            </td>
                            <td>
                                <!-- Dugme za izmenu -->
                                <a href="{{ route('rezervacija.edit', $rezervacija->RezervacijaId) }}" class="btn btn-warning btn-sm">Izmeni</a>


                                <!-- Dugme za brisanje -->
                                <form action="{{ route('rezervacija.obrisi', $rezervacija->RezervacijaId) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Da li ste sigurni da želite da obrišete ovu rezervaciju?')">Obriši</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
