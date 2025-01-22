@extends('layouts.user.tail')

@section('title', 'Cek Ketersediaan LAB')

@section('content')
<div class="bg-white">
  <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
    <h2 class="text-2xl font-bold tracking-tight text-gray-900">Cek Ketersediaan LAB</h2>

    <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4 xl:gap-x-8">
      @foreach ($labors as $labor)
        <div class="group relative">
          @if ($labor->photo)
            <img src="{{ asset($labor->photo) }}" alt="{{ $labor->name }}" class="aspect-square w-full rounded-md bg-gray-200 object-cover group-hover:opacity-75 lg:aspect-auto lg:h-80">
          @else
            <div class="aspect-square w-full rounded-md bg-gray-200 flex items-center justify-center text-gray-500 lg:aspect-auto lg:h-80">
              Tidak ada foto
            </div>
          @endif

          <div class="mt-4 flex justify-between">
            <div>
              <h3 class="text-sm text-gray-700">
                <a href="{{ route('user.pinjam.show', ['id' => $labor->id]) }}">
                  <span aria-hidden="true" class="absolute inset-0"></span>
                  {{ $labor->name }}
                </a>
              </h3>
              <p class="mt-1 text-sm text-gray-500">{{ $labor->location }}</p>
            </div>
            <a href="{{ route('user.pinjam.show', ['id' => $labor->id]) }}" class="text-sm font-medium text-indigo-600">Detail</a>
          </div>
        </div>
      @endforeach
    </div>

    
  </div>
</div>
@endsection
