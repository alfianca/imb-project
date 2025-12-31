@extends('layouts.app')

@section('content')
<h1>Dashboard</h1>

<p>Selamat datang di Sistem IMB.</p>

<p>
    Role kamu: <strong>{{ auth()->user()->role }}</strong>
</p>
@endsection
