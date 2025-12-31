<nav class="bg-white shadow px-6 py-4 flex justify-between">
    <span class="font-semibold">Dashboard</span>

    <span class="text-sm text-gray-600">
        {{ auth()->user()->email }} ({{ auth()->user()->role }})
    </span>
</nav>
