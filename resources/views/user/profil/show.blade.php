@extends('layouts.user.main')

@section('title', 'Profil Saya')

@section('content')
<div class="profile-container">
    <h1>Profil Saya</h1>
    <div class="profile-row">
        <div>
            <strong>Nama Lengkap</strong>
            <span>{{ $user->name }}</span>
        </div>
    </div>
    <div class="profile-row">
        <div>
            <strong>Email</strong>
            <span>{{ $user->email }}</span>
        </div>
    </div>
    <div class="profile-row">
        <div>
            <strong>Dibuat Pada</strong>
            <span>{{ $user->created_at->format('d M Y') }}</span>
        </div>
    </div>
</div>
@endsection
