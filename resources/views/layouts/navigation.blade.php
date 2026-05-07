<nav x-data="{ open: false }" class="relative z-50 border-b border-slate-200/80 bg-white/85 backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 justify-between">
            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-900 text-sm font-bold tracking-wide text-white shadow-lg shadow-slate-300/50">
                        TF
                    </div>
                    <div>
                        <div class="text-sm font-semibold text-slate-900">TicketFlow</div>
                        <div class="text-xs text-slate-500">{{ ucfirst(Auth::user()->getRoleNames()->first() ?? 'user') }} workspace</div>
                    </div>
                </a>

                <div class="hidden items-center gap-6 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard') || request()->routeIs('tickets.index')">
                        Tickets
                    </x-nav-link>

                    @can('create', App\Models\Ticket::class)
                        <x-nav-link :href="route('tickets.create')" :active="request()->routeIs('tickets.create')">
                            New Ticket
                        </x-nav-link>
                    @endcan
                </div>
            </div>

            <div class="hidden items-center gap-4 sm:flex">
                <!-- Notifications Dropdown -->
                <x-dropdown align="right" width="72">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-3 py-2 text-sm font-medium text-slate-600 shadow-sm transition hover:border-slate-300 hover:text-slate-800">
                            {{ Auth::user()->unreadNotifications()->count() }} notifications
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="max-h-56 overflow-y-auto px-2 py-2">
                            @forelse (Auth::user()->notifications()->latest()->take(4)->get() as $notification)
                                <a href="{{ isset($notification->data['ticket_id']) ? route('tickets.show', $notification->data['ticket_id']) : route('dashboard') }}" class="block rounded-xl px-3 py-2 text-sm text-slate-600 transition hover:bg-slate-50">
                                    <div class="font-medium text-slate-800">{{ $notification->data['message'] ?? 'Notification' }}</div>
                                    <div class="mt-1 text-xs text-slate-500">{{ $notification->created_at->diffForHumans() }}</div>
                                </a>
                            @empty
                                <div class="px-3 py-2 text-sm text-slate-500 text-center">No notifications yet.</div>
                            @endforelse
                        </div>
                    </x-slot>
                </x-dropdown>

                <!-- Profile Dropdown -->
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-3 rounded-full border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-600 shadow-sm transition hover:border-slate-300 hover:text-slate-800">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-sky-100 text-xs font-bold text-sky-700">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </span>
                            <span>{{ Auth::user()->name }}</span>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="border-b border-slate-100 px-4 py-3">
                            <div class="text-sm font-semibold text-slate-900">{{ Auth::user()->email }}</div>
                            <div class="mt-1 text-xs text-slate-500">{{ ucfirst(Auth::user()->getRoleNames()->first() ?? 'user') }}</div>
                        </div>

                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center rounded-md p-2 text-slate-500 transition hover:bg-slate-100 hover:text-slate-700">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{ 'block': open, 'hidden': ! open }" class="hidden border-t border-slate-200 bg-white sm:hidden">
        <div class="space-y-1 px-4 py-3">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard') || request()->routeIs('tickets.index')">
                Tickets
            </x-responsive-nav-link>

            @can('create', App\Models\Ticket::class)
                <x-responsive-nav-link :href="route('tickets.create')" :active="request()->routeIs('tickets.create')">
                    New Ticket
                </x-responsive-nav-link>
            @endcan
        </div>

        <div class="border-t border-slate-200 px-4 py-4">
            <div class="text-base font-semibold text-slate-800">{{ Auth::user()->name }}</div>
            <div class="text-sm text-slate-500">{{ Auth::user()->email }}</div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    Profile
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                        Log Out
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
