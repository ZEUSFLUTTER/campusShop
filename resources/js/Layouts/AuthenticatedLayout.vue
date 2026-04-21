<script setup>
import { ref } from 'vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import { Link } from '@inertiajs/vue3';
import { ShoppingBag, Rss, Package, Heart, MessageSquare, ShieldCheck, Plus, ChevronDown, User, Settings, LogOut, Menu, X } from 'lucide-vue-next';

const showingNavigationDropdown = ref(false);
</script>

<template>
    <div>
        <div class="min-h-screen bg-white text-black">
            <nav class="sticky top-0 z-50 border-b border-indigo-600 bg-white shadow-sm">
                <!-- Primary Navigation Menu -->
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="flex h-16 items-center justify-between">
                        <!-- Logo -->
                        <Link :href="route('listings.index')" class="flex items-center gap-2.5 shrink-0">
                            <div class="bg-indigo-600 p-1.5 rounded-lg shadow-md shadow-indigo-500/30">
                                <ShoppingBag class="text-white h-5 w-5" />
                            </div>
                            <span class="text-xl font-black tracking-tighter text-black">CAMPUSSHOP</span>
                        </Link>

                        <!-- Desktop Navigation Links -->
                        <div class="hidden sm:flex items-center gap-1">
                            <Link
                                v-if="$page.props.auth.user.role !== 'moderateur'"
                                :href="route('listings.index')"
                                :class="['flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold transition-all duration-200', route().current('listings.index') ? 'bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-indigo-600']"
                            >
                                <Rss class="h-4 w-4" />
                                Fil d'actualité
                            </Link>
                            <Link
                                v-if="$page.props.auth.user.role !== 'moderateur'"
                                :href="route('listings.my')"
                                :class="['flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold transition-all duration-200', route().current('listings.my') ? 'bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-indigo-600']"
                            >
                                <Package class="h-4 w-4" />
                                Mes annonces
                            </Link>
                            <Link
                                v-if="$page.props.auth.user.role !== 'moderateur'"
                                :href="route('favorites.index')"
                                :class="['flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold transition-all duration-200', route().current('favorites.index') ? 'bg-red-50 text-red-500 dark:bg-red-900/30 dark:text-red-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-red-500']"
                            >
                                <Heart class="h-4 w-4" />
                                Favoris
                            </Link>
                            <Link
                                v-if="$page.props.auth.user.role !== 'moderateur'"
                                :href="route('conversations.index')"
                                :class="['flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold transition-all duration-200', route().current('conversations.*') ? 'bg-indigo-50 text-indigo-600 dark:bg-indigo-900/30 dark:text-indigo-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-indigo-600']"
                            >
                                <MessageSquare class="h-4 w-4" />
                                Messages
                            </Link>
                            <Link
                                v-if="$page.props.auth.user.role === 'moderateur'"
                                :href="route('moderation.dashboard')"
                                :class="['flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold transition-all duration-200', route().current('moderation.dashboard') ? 'bg-violet-50 text-violet-900 border-b-2 border-violet-900' : 'text-black hover:bg-slate-100 hover:text-violet-900']"
                            >
                                <ShieldCheck class="h-4 w-4" />
                                Tableau de bord
                            </Link>

                            <Link
                                v-if="$page.props.auth.user.role === 'moderateur'"
                                :href="route('moderation.listings')"
                                :class="['flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold transition-all duration-200', route().current('moderation.listings') ? 'bg-violet-50 text-violet-900 border-b-2 border-violet-900' : 'text-black hover:bg-slate-100 hover:text-violet-900']"
                            >
                                <Package class="h-4 w-4" />
                                Annonces
                            </Link>

                            <Link
                                v-if="$page.props.auth.user.role === 'moderateur'"
                                :href="route('moderation.users')"
                                :class="['flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold transition-all duration-200', route().current('moderation.users') ? 'bg-violet-50 text-violet-900 border-b-2 border-violet-900' : 'text-black hover:bg-slate-100 hover:text-violet-900']"
                            >
                                <User class="h-4 w-4" />
                                Membres
                            </Link>

                            <Link
                                v-if="$page.props.auth.user.role === 'moderateur'"
                                :href="route('moderation.reports')"
                                :class="['flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-bold transition-all duration-200', route().current('moderation.reports') ? 'bg-violet-50 text-violet-900 border-b-2 border-violet-900' : 'text-black hover:bg-slate-100 hover:text-violet-900']"
                            >
                                <AlertTriangle class="h-4 w-4" />
                                Signalements
                            </Link>
                        </div>

                        <!-- Right Side Actions -->
                        <div class="hidden sm:flex items-center gap-3">
                            <!-- Post CTA -->
                            <Link 
                                v-if="$page.props.auth.user.role !== 'moderateur'"
                                :href="route('listings.create')"
                                class="flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-bold shadow-lg shadow-indigo-500/25 transition-all active:scale-95"
                            >
                                <Plus class="h-4 w-4" />
                                Poster une annonce
                            </Link>

                            <!-- User Dropdown -->
                            <Dropdown align="right" width="52">
                                <template #trigger>
                                    <button
                                        type="button"
                                        class="flex items-center gap-2.5 pl-3 pr-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm font-bold text-slate-700 dark:text-slate-300 hover:border-indigo-300 dark:hover:border-indigo-700 hover:text-indigo-600 transition-all shadow-sm"
                                    >
                                        <div class="h-7 w-7 rounded-lg bg-indigo-600 flex items-center justify-center text-white text-xs font-black uppercase">
                                            {{ $page.props.auth.user.pseudo[0] }}
                                        </div>
                                        {{ $page.props.auth.user.pseudo }}
                                        <ChevronDown class="h-3.5 w-3.5 text-slate-400" />
                                    </button>
                                </template>

                                <template #content>
                                    <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-700">
                                        <p class="text-xs font-black text-slate-400 uppercase tracking-widest">Mon Compte</p>
                                        <p class="text-sm font-bold text-slate-800 dark:text-white mt-0.5">{{ $page.props.auth.user.pseudo }}</p>
                                    </div>
                                    <DropdownLink :href="route('profile.edit')" class="flex items-center gap-2">
                                        <User class="h-4 w-4 text-slate-400" /> Profil
                                    </DropdownLink>
                                    <DropdownLink :href="route('preferences.edit')" class="flex items-center gap-2">
                                        <Settings class="h-4 w-4 text-slate-400" /> Préférences
                                    </DropdownLink>
                                    <DropdownLink v-if="$page.props.auth.user.role === 'moderateur'" :href="route('moderation.dashboard')" class="flex items-center gap-2">
                                        <ShieldCheck class="h-4 w-4 text-amber-500" /> Console Modération
                                    </DropdownLink>
                                    <div class="border-t border-slate-100 dark:border-slate-700"></div>
                                    <DropdownLink
                                        :href="route('logout')"
                                        method="post"
                                        as="button"
                                        class="flex items-center gap-2 text-red-500 hover:text-red-600"
                                    >
                                        <LogOut class="h-4 w-4" /> Déconnexion
                                    </DropdownLink>
                                </template>
                            </Dropdown>
                        </div>

                        <!-- Mobile Hamburger -->
                        <button
                            @click="showingNavigationDropdown = !showingNavigationDropdown"
                            class="sm:hidden p-2 rounded-xl text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 transition"
                        >
                            <Menu v-if="!showingNavigationDropdown" class="h-6 w-6" />
                            <X v-else class="h-6 w-6" />
                        </button>
                    </div>
                </div>

                <!-- Mobile Navigation Menu -->
                <div
                    v-show="showingNavigationDropdown"
                    class="sm:hidden border-t border-slate-100 dark:border-slate-800 bg-white dark:bg-slate-900"
                >
                    <div class="px-4 pt-4 pb-3 space-y-1">
                        <Link v-if="$page.props.auth.user.role !== 'moderateur'" :href="route('listings.index')" @click="showingNavigationDropdown = false" :class="['flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition', route().current('listings.index') ? 'bg-indigo-50 text-indigo-600' : 'text-slate-600 hover:bg-slate-50']">
                            <Rss class="h-5 w-5" /> Fil d'actualité
                        </Link>
                        <Link v-if="$page.props.auth.user.role !== 'moderateur'" :href="route('listings.my')" @click="showingNavigationDropdown = false" :class="['flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition', route().current('listings.my') ? 'bg-indigo-50 text-indigo-600' : 'text-slate-600 hover:bg-slate-50']">
                            <Package class="h-5 w-5" /> Mes annonces
                        </Link>
                        <Link v-if="$page.props.auth.user.role !== 'moderateur'" :href="route('favorites.index')" @click="showingNavigationDropdown = false" :class="['flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition', route().current('favorites.index') ? 'bg-red-50 text-red-500' : 'text-slate-600 hover:bg-slate-50']">
                            <Heart class="h-5 w-5" /> Favoris
                        </Link>
                        <Link v-if="$page.props.auth.user.role !== 'moderateur'" :href="route('conversations.index')" @click="showingNavigationDropdown = false" :class="['flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition', route().current('conversations.*') ? 'bg-indigo-50 text-indigo-600' : 'text-slate-600 hover:bg-slate-50']">
                            <MessageSquare class="h-5 w-5" /> Messages
                        </Link>
                        <Link v-if="$page.props.auth.user.role !== 'moderateur'" :href="route('listings.create')" @click="showingNavigationDropdown = false" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold bg-indigo-600 text-white mt-2">
                            <Plus class="h-5 w-5" /> Poster une annonce
                        </Link>
                        <Link v-if="$page.props.auth.user.role === 'moderateur'" :href="route('moderation.dashboard')" @click="showingNavigationDropdown = false" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold bg-amber-50 text-amber-600 mt-2">
                            <ShieldCheck class="h-5 w-5" /> Console Modération
                        </Link>
                    </div>

                    <!-- Mobile User Section -->
                    <div class="border-t border-slate-100 dark:border-slate-800 px-4 py-4">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="h-10 w-10 rounded-xl bg-indigo-600 flex items-center justify-center text-white font-black text-sm uppercase">
                                {{ $page.props.auth.user.pseudo[0] }}
                            </div>
                            <div>
                                <p class="font-bold text-slate-900 dark:text-white text-sm">{{ $page.props.auth.user.pseudo }}</p>
                                <p class="text-xs text-slate-500">{{ $page.props.auth.user.email }}</p>
                            </div>
                        </div>
                        <div class="space-y-1">
                            <Link :href="route('profile.edit')" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-bold text-slate-600 hover:bg-slate-50 transition">
                                <User class="h-4 w-4" /> Profil
                            </Link>
                            <Link :href="route('logout')" method="post" as="button" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-bold text-red-500 hover:bg-red-50 transition w-full">
                                <LogOut class="h-4 w-4" /> Déconnexion
                            </Link>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Page Heading -->
            <header
                class="bg-white shadow"
                v-if="$slots.header"
            >
                <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                    <slot name="header" />
                </div>
            </header>

            <!-- Page Content -->
            <main>
                <slot />
            </main>
        </div>
    </div>
</template>
