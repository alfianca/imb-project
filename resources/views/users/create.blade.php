@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah User</h2>

    <form method="POST" action="{{ route('users.store') }}">
        @csrf

        <div>
            <label>Nama</label><br>
            <input type="text" name="name" required>
        </div><br>

        <div>
            <label>Email</label><br>
            <input type="email" name="email" required>
        </div><br>

        <div>
            <label>Password</label><br>
            <input type="password" name="password" required>
        </div><br>

        <div>
            <label>Role</label><br>
            <select name="role" required>
                <option value="admin">Admin</option>
                <option value="user">User</option>
            </select>
        </div><br>

        <button type="submit">Simpan</button>
    </form>
</div>
@endsection
