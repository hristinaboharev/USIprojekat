@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="text-center mb-4" style="color: #303030;">Lista zaposlenih</h1>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Ime</th>
                <th>Prezime</th>
                <th>Pozicija</th>
                <th>Opcije</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($zaposleni as $z)
            <tr>
                <td>{{ $z->ZaposleniId }}</td>
                <td>{{ $z->Ime }}</td>
                <td>{{ $z->Prezime }}</td>
                <td>{{ $z->pozicija->NazivPozicije }}</td> <!-- Ispisivanje samo naziva pozicije -->
                <td>
                    <!-- Dugme za izmenu -->
                    <a href="{{ route('zaposleni.edit', $z->ZaposleniId) }}" class="btn btn-warning btn-sm">Izmeni</a>


                    <!-- Dugme za brisanje -->
                    <form action="{{ route('zaposleni.obrisi', $z->ZaposleniId) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Da li ste sigurni da želite da obrišete zaposlenog?')">Obriši</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
