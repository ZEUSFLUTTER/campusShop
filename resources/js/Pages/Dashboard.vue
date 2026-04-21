<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { LayoutDashboard, ShoppingBag, Heart, MessageSquare, ArrowRight, Zap, TrendingUp, Bell, CheckCircle, ShieldCheck } from 'lucide-vue-next';
import { onMounted } from 'vue';

const page = usePage();

onMounted(() => {
    if (page.props.auth?.user?.role === 'moderateur') {
        router.visit(route('moderation.dashboard'));
    }
});

const props = defineProps({
    stats: Object,
});
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <!-- STUDENT HEADER -->
        <template #header>
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <h2 class="font-black text-3xl text-slate-800 dark:text-white uppercase tracking-tighter">
                        Salut, <span class="text-indigo-600">{{ $page.props.auth.user.pseudo }}</span> 👋
                    </h2>
                    <p class="text-slate-500 text-sm font-medium">Content de te revoir sur ton espace CampusShop.</p>
                </div>
                
                <div class="flex items-center gap-4">
                    <Link :href="route('listings.create')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-2xl text-sm font-bold shadow-lg shadow-indigo-500/20 transition-all active:scale-95 flex items-center gap-2">
                        <Zap class="h-4 w-4" />
                        Vendre un objet
                    </Link>
                </div>
            </div>
        </template>

        <!-- STUDENT DASHBOARD -->
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Stats Overview -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                    <div class="bg-white dark:bg-slate-800 p-8 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-xl relative overflow-hidden group">
                        <div class="absolute top-0 right-0 p-6 opacity-10 group-hover:scale-110 transition duration-500">
                            <ShoppingBag class="h-20 w-20 text-indigo-600" />
                        </div>
                        <div class="relative z-10">
                            <p class="text-sm font-black text-slate-400 uppercase tracking-widest mb-1">Mes Annonces</p>
                            <h3 class="text-5xl font-black text-slate-900 dark:text-white">{{ stats.listings_count }}</h3>
                            <Link :href="route('listings.my')" class="mt-4 flex items-center gap-1 text-xs font-bold text-indigo-600 hover:underline">
                                Gérer mes ventes <ArrowRight class="h-3 w-3" />
                            </Link>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-slate-800 p-8 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-xl relative overflow-hidden group">
                        <div class="absolute top-0 right-0 p-6 opacity-10 group-hover:scale-110 transition duration-500">
                            <Heart class="h-20 w-20 text-red-500" />
                        </div>
                        <div class="relative z-10">
                            <p class="text-sm font-black text-slate-400 uppercase tracking-widest mb-1">Favoris</p>
                            <h3 class="text-5xl font-black text-slate-900 dark:text-white">{{ stats.favorites_count }}</h3>
                            <Link :href="route('favorites.index')" class="mt-4 flex items-center gap-1 text-xs font-bold text-red-500 hover:underline">
                                Voir mes coups de cœur <ArrowRight class="h-3 w-3" />
                            </Link>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-slate-800 p-8 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-xl relative overflow-hidden group">
                        <div class="absolute top-0 right-0 p-6 opacity-10 group-hover:scale-110 transition duration-500">
                            <MessageSquare class="h-20 w-20 text-amber-500" />
                        </div>
                        <div class="relative z-10">
                            <p class="text-sm font-black text-slate-400 uppercase tracking-widest mb-1">Messages non lus</p>
                            <h3 class="text-5xl font-black text-slate-900 dark:text-white">{{ stats.messages_count }}</h3>
                            <Link :href="route('conversations.index')" class="mt-4 flex items-center gap-1 text-xs font-bold text-amber-500 hover:underline">
                                Ouvrir la messagerie <ArrowRight class="h-3 w-3" />
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions / Active Work Section -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div class="bg-slate-900 rounded-3xl p-8 text-white relative overflow-hidden shadow-2xl">
                        <div class="relative z-10">
                            <div class="bg-indigo-600 h-12 w-12 rounded-2xl flex items-center justify-center mb-6">
                                <TrendingUp class="h-6 w-6" />
                            </div>
                            <h3 class="text-2xl font-black mb-2">Boostez vos ventes</h3>
                            <p class="text-slate-400 mb-8 leading-relaxed max-w-sm">
                                Prenez de belles photos, détaillez vos descriptions et répondez rapidement aux messages pour vendre plus vite.
                            </p>
                            <Link :href="route('listings.index')" class="inline-flex items-center gap-2 bg-white text-slate-900 px-6 py-3 rounded-2xl font-bold hover:bg-indigo-50 transition">
                                Parcourir le feed
                                <ArrowRight class="h-4 w-4" />
                            </Link>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-slate-800 p-8 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-xl">
                        <div class="flex items-center justify-between mb-8">
                            <h3 class="text-xl font-black text-slate-900 dark:text-white flex items-center gap-2">
                                <Bell class="h-5 w-5 text-indigo-600" />
                                Activité Récente
                            </h3>
                        </div>
                        
                        <div class="space-y-6">
                            <div class="flex items-center gap-4 p-4 rounded-2xl bg-slate-50 dark:bg-slate-900/50 border border-slate-100 dark:border-slate-700">
                                <div class="h-10 w-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center">
                                    <CheckCircle class="h-5 w-5" />
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-800 dark:text-white">Bienvenue sur CampusShop !</p>
                                    <p class="text-xs text-slate-500">Votre profil est maintenant configuré et prêt à l'emploi.</p>
                                </div>
                            </div>
                            <!-- Placeholder for more activity -->
                            <p class="text-center text-xs text-slate-400 italic py-4">Pas de nouvelles notifications.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
