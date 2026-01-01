<aside class="w-64 bg-gray-900 text-white p-5 min-h-screen">
    <h2 class="text-xl font-bold mb-6">IMB SYSTEM</h2>

    <ul class="space-y-2">

        {{-- Dashboard --}}
        <li>
            <a href="{{ route('dashboard') }}"
               class="block px-3 py-2 rounded hover:bg-gray-700 {{ request()->is('dashboard') ? 'bg-gray-800' : '' }}">
                Dashboard
            </a>
        </li>

        {{-- Super Admin --}}
        @if(auth()->user()->role === 'super_admin')
            <li>
                <a href="{{ route('super_admin.dashboard') }}"
                   class="block px-3 py-2 rounded hover:bg-gray-700 {{ request()->is('super-admin') ? 'bg-gray-800' : '' }}">
                   Super Admin Panel
                </a>
            </li>
            <li>
                <a href="{{ route('users.index') }}"
                   class="block px-3 py-2 rounded hover:bg-gray-700 {{ request()->is('users*') ? 'bg-gray-800' : '' }}">
                   Manajemen User
                </a>
            </li>
            <li>
                <a href="#"
                   class="block px-3 py-2 rounded hover:bg-gray-700">
                   Master Tarif
                </a>
            </li>
        @endif

        {{-- Admin --}}
        @if(auth()->user()->role === 'admin')
            <li>
                <a href="{{ route('admin.dashboard') }}"
                   class="block px-3 py-2 rounded hover:bg-gray-700 {{ request()->is('admin') ? 'bg-gray-800' : '' }}">
                   Admin Panel
                </a>
            </li>
            <li>
                <a href="#"
                   class="block px-3 py-2 rounded hover:bg-gray-700">
                   Verifikasi IMB
                </a>
            </li>
        @endif

        {{-- User --}}
        @if(auth()->user()->role === 'user')
            <li>
                <a href="{{ route('user.dashboard') }}"
                   class="block px-3 py-2 rounded hover:bg-gray-700 {{ request()->is('user') ? 'bg-gray-800' : '' }}">
                   User Panel
                </a>
            </li>
            <li>
                <a href="#"
                   class="block px-3 py-2 rounded hover:bg-gray-700">
                   Ajukan IMB
                </a>
            </li>
            <li>
                <a href="#"
                   class="block px-3 py-2 rounded hover:bg-gray-700">
                   Status Pengajuan
                </a>
            </li>
        @endif

        {{-- Logout --}}
        <li class="mt-6">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full bg-red-600 hover:bg-red-700 px-3 py-2 rounded">
                    Logout
                </button>
            </form>
        </li>
    </ul>
</aside>
