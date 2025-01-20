@extends('layouts.user.main')

@section('title', 'Cek Ketersediaan LAB')

@section('content')

<!-- Cards -->
<div class="row mt-4">
    @foreach ($labors as $labor)
        <div class="col-md-3 mb-4">
            <div class="card h-100 text-center">
                @if ($labor->photo)
                    <img src="{{ asset($labor->photo) }}" alt="{{ $labor->name }}" class="card-img-top">
                @else
                    <div class="no-photo">Tidak ada foto</div>
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $labor->name }}</h5>
                    <p class="card-text">{{ $labor->location }}</p>
                    <a href="{{ route('user.pinjam.show', ['id' => $labor->id]) }}" class="btn btn-info btn-sm">Detail</a>
                </div>
            </div>
        </div>
    @endforeach
</div>

<!-- Load More -->
<div class="text-center mt-4">
    <a href="#" class="btn btn-link">Selengkapnya...</a>
</div>
@endsection
