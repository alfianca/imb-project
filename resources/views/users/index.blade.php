@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Manajemen User</h2>

    <a href="{{ route('users.create') }}" class="btn btn-primary mb-3">
        + Tambah User
    </a>

    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($users as $user)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ strtoupper($user->role) }}</td>
                <td>
                    {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                </td>
                <td>
                    <form method="POST" action="{{ route('users.toggle', $user) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit">
                            {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
