@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="text-center mb-4">Izmeni Sobu</h1>

    <form action="{{ route('soba.update', $soba->SobaId) }}" method="POST">
        @csrf
        @method('PUT')


        <div class="mb-3">
            <label for="SobaId" class="form-label">SobaId</label>
            <input type="text" class="form-control" id="SobaId" name="SobaId" value="{{ $soba->SobaId }}" readonly>
        </div>
        
        <div class="mb-3">
            <label for="Cena" class="form-label">Cena</label>
            <input type="text" class="form-control" id="Cena" name="Cena" value="{{ $soba->Cena }}" required>
        </div>

        <div class="mb-3">
            <label for="tip_sobe" class="form-label">Tip Sobe</label>
            <select class="form-select" id="tip_sobe" name="tip_sobe_id" required>
                @foreach ($tipsobe as $tip)
                    <option value="{{ $tip->PozicijaId }}" {{ $soba->tip_sobe_id == $tip->PozicijaId ? 'selected' : '' }}>
                        {{ $tip->TipSobe }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Sačuvaj izmenu</button>

        <!-- Dugme za otkazivanje (preusmeravanje na listu soba) -->
        <a href="{{ route('sobe') }}" class="btn btn-secondary">Otkazi</a>
    </form>
</div>
@endsection
