@extends('layouts.user')

@section('titre')
  Mon Profil | El-Papiro
@endsection

@section('main')
  <main class="py-4 py-lg-5">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-12 col-lg-8">

          @if (session('status') === 'profile-updated')
            <div class="alert alert-success">
              Informations mises à jour avec succès.
            </div>
          @endif

          <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
              <h5 class="mb-0">Informations personnelles</h5>
            </div>
            <div class="card-body">
              <form method="POST" action="{{ route('profile.update') }}" novalidate>
                @csrf
                @method('patch')

                <div class="mb-3">
                  <label for="name" class="form-label">Nom complet</label>
                  <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required autocomplete="name">
                  @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="mb-3">
                  <label for="email" class="form-label">Email</label>
                  <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required autocomplete="username">
                  @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="mb-3">
                  <label for="phone" class="form-label">Téléphone</label>
                  <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}" autocomplete="tel">
                  @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="d-flex gap-2">
                  <button type="submit" class="btn btn-primary" style="background-color:#C70039;border-color:#C70039">Enregistrer</button>
                  <a href="{{ route('user.index') }}" class="btn btn-outline-secondary">Annuler</a>
                </div>
              </form>
            </div>
          </div>

        </div>
      </div>
    </div>
  </main>
@endsection