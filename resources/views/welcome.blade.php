<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'TicketFlow') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-950 text-slate-50 antialiased">
        <div class="relative isolate overflow-hidden">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(56,189,248,0.28),_transparent_32%),radial-gradient(circle_at_bottom_right,_rgba(249,115,22,0.22),_transparent_28%)]"></div>
            <div class="relative mx-auto flex min-h-screen max-w-7xl flex-col px-6 py-10 lg:px-8">
                <header class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white text-sm font-black text-slate-900">TF</div>
                        <div>
                            <div class="text-lg font-semibold">TicketFlow</div>
                            <div class="text-sm text-slate-300">Support tickets with clear ownership</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('login') }}" class="rounded-full border border-white/15 px-4 py-2 text-sm font-medium text-white transition hover:border-white/30 hover:bg-white/5">Log in</a>
                        <a href="{{ route('register') }}" class="rounded-full bg-sky-400 px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-sky-300">Create account</a>
                    </div>
                </header>

                <main class="grid flex-1 items-center gap-16 py-16 lg:grid-cols-[1.1fr_.9fr]">
                    <div>
                        <div class="inline-flex rounded-full border border-white/15 bg-white/5 px-4 py-1 text-xs font-semibold uppercase tracking-[0.24em] text-sky-200">
                            Customer support made operational
                        </div>
                        <h1 class="mt-6 max-w-3xl text-5xl font-semibold tracking-tight text-white sm:text-6xl">
                            Route every support issue from intake to resolution without losing context.
                        </h1>
                        <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-300">
                            TicketFlow gives customers a clean self-service portal and equips agents with assignment, replies, attachment handling, notifications, and role-based control in one Laravel workspace.
                        </p>

                        <div class="mt-10 flex flex-wrap gap-4">
                            <a href="{{ route('register') }}" class="rounded-full bg-orange-400 px-6 py-3 text-sm font-semibold text-slate-950 transition hover:bg-orange-300">
                                Start as customer
                            </a>
                            <a href="{{ route('login') }}" class="rounded-full border border-white/15 px-6 py-3 text-sm font-semibold text-white transition hover:border-white/30 hover:bg-white/5">
                                Sign in
                            </a>
                        </div>
                    </div>

                    <div class="rounded-[2rem] border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/40 backdrop-blur">
                        <div class="rounded-[1.5rem] bg-slate-900/80 p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="text-sm font-semibold text-white">Queue overview</div>
                                    <div class="text-sm text-slate-400">Realtime at-a-glance status</div>
                                </div>
                                <span class="rounded-full bg-emerald-400/15 px-3 py-1 text-xs font-semibold text-emerald-200">Healthy</span>
                            </div>

                            <div class="mt-8 grid gap-4">
                                <div class="rounded-2xl bg-white/5 p-4">
                                    <div class="text-xs uppercase tracking-[0.24em] text-slate-400">Open</div>
                                    <div class="mt-2 text-3xl font-semibold text-white">18</div>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="rounded-2xl bg-white/5 p-4">
                                        <div class="text-xs uppercase tracking-[0.24em] text-slate-400">In Progress</div>
                                        <div class="mt-2 text-2xl font-semibold text-white">9</div>
                                    </div>
                                    <div class="rounded-2xl bg-white/5 p-4">
                                        <div class="text-xs uppercase tracking-[0.24em] text-slate-400">Closed</div>
                                        <div class="mt-2 text-2xl font-semibold text-white">124</div>
                                    </div>
                                </div>
                                <div class="rounded-2xl border border-sky-400/20 bg-sky-400/10 p-4 text-sm text-sky-100">
                                    Priority alerts, queued emails, and database notifications keep the whole support loop responsive.
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>
