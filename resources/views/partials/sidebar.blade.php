<aside class="w-64 bg-gray-900 text-white p-5 flex flex-col">
    <h2 class="text-xl font-bold mb-6">IMB SYSTEM</h2>

    <ul class="space-y-2 flex-1">

        <li>
            <a href="{{ route('dashboard') }}"
               class="block px-3 py-2 rounded hover:bg-gray-700">
                Dashboard
            </a>
        </li>

        {{-- SUPER ADMIN --}}
        @if(auth()->user()->role === 'super_admin')
            <li>
                <a href="{{ route('super_admin.dashboard') }}"
                   class="block px-3 py-2 rounded hover:bg-gray-700">
                    Super Admin Panel
                </a>
            </li>

            <li>
                <a href="{{ route('users.index') }}"
                   class="block px-3 py-2 rounded hover:bg-gray-700">
                    Manajemen User
                </a>
            </li>

            <li>
                <a href="#"
                   class="block px-3 py-2 rounded hover:bg-gray-700 opacity-60 cursor-not-allowed">
                    Master Tarif (soon)
                </a>
            </li>
        @endif

        {{-- ADMIN --}}
        @if(auth()->user()->role === 'admin')
            <li>
                <a href="{{ route('admin.dashboard') }}"
                   class="block px-3 py-2 rounded hover:bg-gray-700">
                    Admin Panel
                </a>
            </li>

            <li>
                <a href="#"
                   class="block px-3 py-2 rounded hover:bg-gray-700 opacity-60 cursor-not-allowed">
                    Verifikasi IMB (soon)
                </a>
            </li>
        @endif

        {{-- USER --}}
        @if(auth()->user()->role === 'user')
            <li>
                <a href="{{ route('user.dashboard') }}"
                   class="block px-3 py-2 rounded hover:bg-gray-700">
                    User Panel
                </a>
            </li>

            <li>
                <a href="#"
                   class="block px-3 py-2 rounded hover:bg-gray-700 opacity-60 cursor-not-allowed">
                    Ajukan IMB (soon)
                </a>
            </li>

            <li>
                <a href="#"
                   class="block px-3 py-2 rounded hover:bg-gray-700 opacity-60 cursor-not-allowed">
                    Status Pengajuan (soon)
                </a>
            </li>
        @endif
    </ul>

    {{-- LOGOUT --}}
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="w-full bg-red-600 hover:bg-red-700 px-3 py-2 rounded">
            Logout
        </button>
    </form>
</aside>
