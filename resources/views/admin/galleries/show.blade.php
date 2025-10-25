@extends('layouts.app')

@section('title', 'Detail Galeri')

@section('content')
<div class="px-4 sm:px-6 lg:px-8">
    <div class="mb-6 flex items-center">
        <a href="{{ route('admin.galeri.index') }}" class="text-primary hover:text-secondary mr-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
        </a>
        <h1 class="text-3xl font-bold text-gray-900">{{ $gallery->title }}</h1>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        @if($gallery->caption)
            <p class="text-gray-700 mb-4">{{ $gallery->caption }}</p>
        @endif

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            @forelse($gallery->photos as $photo)
                <div>
                    <img src="{{ asset('storage/' . $photo->file_path) }}" alt="{{ $gallery->title }}" class="w-full h-40 object-cover rounded-lg">
                </div>
            @empty
                <p class="text-sm text-gray-500">Belum ada foto.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection


