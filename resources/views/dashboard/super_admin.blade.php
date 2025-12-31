@extends('layouts.app')

@section('title', 'Super Admin Dashboard')

@section('content')
<h1 class="text-2xl font-bold mb-4">Super Admin Dashboard</h1>

<div class="grid grid-cols-3 gap-4">
    <div class="bg-white p-4 rounded shadow">Total User</div>
    <div class="bg-white p-4 rounded shadow">Total Pengajuan</div>
    <div class="bg-white p-4 rounded shadow">Tarif Aktif</div>
</div>
@endsection
