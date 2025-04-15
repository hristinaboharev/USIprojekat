@extends('layouts.app')

@section('content')
<div class="container mt-5" style="max-width: 400px;">
    <h3 class="mb-4">Login</h3>
    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="zaposleni_id" class="form-label">Zaposleni ID</label>
            <input type="number" name="zaposleni_id" class="form-control" value="{{ old('zaposleni_id') }}" required autofocus>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Lozinka</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Prijavi se</button>
    </form>
</div>
@endsection
