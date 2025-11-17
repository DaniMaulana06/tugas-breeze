@extends('layouts.app')
@section('content')
<div class="container mt-5">
    <h1>Admin Dashboard</h1>
    <p>Selamat Datang di Halaman Admin, {{ Auth::user()->name }}</p>
    <a href="{{ route('logout') }}" onclick="event.preventDefault();
    document.getElementById('logout-form').submit();">
        Logout
    </a>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>
</div>
@endsection