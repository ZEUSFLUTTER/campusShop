<script setup>
import { Link } from '@inertiajs/vue3';
import {
    LayoutDashboard,
    Package,
    Users,
    AlertTriangle,
    Settings,
    LogOut,
    ShieldCheck,
    Calendar
} from 'lucide-vue-next';
</script>

<template>
    <div class="flex h-screen bg-slate-50 text-black font-['Outfit',_sans-serif]">
        <!-- Sidebar -->
        <aside class="w-72 bg-white border-r-2 border-indigo-600 flex flex-col shadow-[0_0_20px_rgba(76,29,149,0.1)]">
            <!-- Brand -->
            <div class="p-8">
                <div class="flex items-center gap-3">
                    <div class="h-12 w-12 rounded-2xl bg-indigo-600 flex items-center justify-center text-white shadow-lg shadow-indigo-600/20">
                        <ShieldCheck class="h-6 w-6" />
                    </div>
                    <div>
                        <h1 class="text-xl font-black text-black tracking-tighter uppercase">Campus<span class="text-indigo-600 text-sm">Shop</span></h1>
                        <p class="text-[10px] font-black text-indigo-600 uppercase tracking-[0.2em] -mt-1">Console Modération</p>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 overflow-y-auto px-4 space-y-1">
                <div class="px-4 mb-4">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Menu Principal</p>
                </div>

                <Link
                    :href="route('moderation.dashboard')"
                    :class="[
                        'flex items-center gap-3 px-4 py-3.5 rounded-2xl font-bold text-sm transition-all duration-300',
                        route().current('moderation.dashboard')
                            ? 'bg-indigo-600 text-white shadow-xl shadow-indigo-600/20 active:scale-95'
                            : 'text-black hover:bg-indigo-600 hover:text-white group'
                    ]"
                >
                    <LayoutDashboard :class="['h-5 w-5', route().current('moderation.dashboard') ? 'text-white' : 'text-black group-hover:text-white']" />
                    Tableau de bord
                </Link>

                <Link
                    :href="route('moderation.listings')"
                    :class="[
                        'flex items-center gap-3 px-4 py-3.5 rounded-2xl font-bold text-sm transition-all duration-300',
                        route().current('moderation.listings')
                            ? 'bg-indigo-600 text-white shadow-xl shadow-indigo-600/20 active:scale-95'
                            : 'text-black hover:bg-indigo-600 hover:text-white group'
                    ]"
                >
                    <Package :class="['h-5 w-5', route().current('moderation.listings') ? 'text-white' : 'text-black group-hover:text-white']" />
                    Annonces
                </Link>

                <Link
                    :href="route('moderation.users')"
                    :class="[
                        'flex items-center gap-3 px-4 py-3.5 rounded-2xl font-bold text-sm transition-all duration-300',
                        route().current('moderation.users')
                            ? 'bg-indigo-600 text-white shadow-xl shadow-indigo-600/20 active:scale-95'
                            : 'text-black hover:bg-indigo-600 hover:text-white group'
                    ]"
                >
                    <Users :class="['h-5 w-5', route().current('moderation.users') ? 'text-white' : 'text-black group-hover:text-white']" />
                    Membres
                </Link>

                <Link
                    :href="route('moderation.reports')"
                    :class="[
                        'flex items-center gap-3 px-4 py-3.5 rounded-2xl font-bold text-sm transition-all duration-300',
                        route().current('moderation.reports')
                            ? 'bg-indigo-600 text-white shadow-xl shadow-indigo-600/20 active:scale-95'
                            : 'text-black hover:bg-indigo-600 hover:text-white group'
                    ]"
                >
                    <AlertTriangle :class="['h-5 w-5', route().current('moderation.reports') ? 'text-white' : 'text-black group-hover:text-white']" />
                    Signalements
                </Link>

                <Link
                    :href="route('moderation.settings')"
                    :class="[
                        'flex items-center gap-3 px-4 py-3.5 rounded-2xl font-bold text-sm transition-all duration-300',
                        route().current('moderation.settings')
                            ? 'bg-indigo-600 text-white shadow-xl shadow-indigo-600/20 active:scale-95'
                            : 'text-black hover:bg-indigo-600 hover:text-white group'
                    ]"
                >
                    <Settings :class="['h-5 w-5', route().current('moderation.settings') ? 'text-white' : 'text-black group-hover:text-white']" />
                    Paramètres
                </Link>
            </nav>

            <!-- Profile Footer -->
            <div class="p-6 border-t-2 border-indigo-100">
                <div class="flex items-center gap-3 mb-6">
                    <div class="h-10 w-10 rounded-xl bg-indigo-600 flex items-center justify-center text-white font-black uppercase text-sm">
                        {{ $page.props.auth.user.pseudo?.[0] || '?' }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-black text-black truncate">{{ $page.props.auth.user.pseudo }}</p>
                        <p class="text-[10px] font-bold text-black uppercase tracking-widest truncate">{{ $page.props.auth.user.email }}</p>
                    </div>
                </div>
                <Link
                    :href="route('logout')"
                    method="post"
                    as="button"
                    class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-black text-xs uppercase tracking-widest transition-all active:scale-95"
                >
                    <LogOut class="h-4 w-4" />
                    Déconnexion
                </Link>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-auto bg-slate-50">
            <!-- Header Bar -->
            <header class="bg-white border-b-2 border-indigo-600 px-10 py-8 sticky top-0 z-40 backdrop-blur-md bg-white/80 shadow-[0_0_20px_rgba(76,29,149,0.1)]">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-black text-black uppercase tracking-tighter">
                            <slot name="title">Dashboard</slot>
                        </h1>
                        <p class="text-slate-500 text-sm font-bold mt-1">
                            <slot name="subtitle">Bienvenue dans votre console d'administration</slot>
                        </p>
                    </div>
                    <div class="flex items-center gap-3 bg-indigo-50 px-4 py-2 rounded-xl text-xs font-black text-indigo-600 uppercase tracking-widest border-2 border-indigo-100">
                        <Calendar class="h-4 w-4 text-indigo-600" />
                        {{ new Date().toLocaleDateString('fr-FR', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }) }}
                    </div>
                </div>
            </header>

            <!-- View Content -->
            <div class="p-10">
                <slot />
            </div>
        </main>
    </div>
</template>
