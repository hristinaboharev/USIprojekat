@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="text-center mb-4">Lista Zaposlenih</h1>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Ime</th>
                <th>Prezime</th>
                <th>Pozicija</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($zaposleni as $z)
            <tr>
                <td>{{ $z->ZaposleniId }}</td>
                <td>{{ $z->Ime }}</td>
                <td>{{ $z->Prezime }}</td>
                <td>{{ $z->pozicija->NazivPozicije }}</td> <!-- Ispisivanje samo naziva pozicije -->
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
