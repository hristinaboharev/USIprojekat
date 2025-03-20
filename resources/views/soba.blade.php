@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="text-center mb-4">Lista Soba</h1>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Cena</th>
                <th>Tip Sobe</th>
                <th>Opcije</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($soba as $s)
            <tr>
                <td>{{ $s->SobaId }}</td>
                <td>{{ $s->Cena }}</td>
                <td>{{ $s->tipSobe->TipSobe }}</td> <!-- Ispisivanje naziva tipa sobe -->
                <td>
                    <!-- Dugme za izmenu -->
                    <a href="{{ route('soba.edit', $s->SobaId) }}" class="btn btn-warning btn-sm">Izmeni</a>

                    <!-- Dugme za brisanje -->
                    <form action="{{ route('soba.delete', $s->SobaId) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Da li ste sigurni da želite da obrišete sobu?')">Obriši</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
