<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { Heart, MapPin, Tag, Clock, ArrowLeft, Image as ImageIcon } from 'lucide-vue-next';

const props = defineProps({
    listings: Array,
});

const formatPrice = (listing) => {
    if (listing.type === 'don') return '🎁 Gratuit';
    if (listing.type === 'echange') return '🔄 Troc';
    return listing.price
        ? new Intl.NumberFormat('fr-FR', { maximumFractionDigits: 0 }).format(listing.price) + ' FCFA'
        : '0 FCFA';
};

const toggleFavorite = (id) => {
    router.post(route('listings.favorite', id), {}, {
        preserveScroll: true
    });
};

const getStatusColor = (status) => {
    switch (status) {
        case 'publie': return 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400';
        case 'reserve': return 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400';
        case 'vendu': return 'bg-slate-100 text-slate-700 dark:bg-slate-900/30 dark:text-slate-400';
        default: return 'bg-slate-100 text-slate-700';
    }
};
</script>

<template>
    <Head title="Mes Favoris" />

    <AuthenticatedLayout>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div v-if="listings.length === 0" class="mt-12 text-center py-24 bg-white rounded-[3rem] border-2 border-indigo-600 shadow-[0_0_20px_rgba(76,29,149,0.1)]">
                    <div class="p-8 bg-white rounded-full inline-block mb-6 border-2 border-indigo-100">
                        <Heart class="h-16 w-16 text-indigo-600" />
                    </div>
                    <h3 class="text-2xl font-black text-black uppercase tracking-tighter">Coup de foudre manquant</h3>
                    <p class="mt-2 text-black font-bold max-w-md mx-auto">Vous n'avez pas encore ajouté d'annonces à vos favoris. Parcourez le campus pour trouver des pépites !</p>
                    <Link :href="route('listings.index')" class="mt-8 inline-block px-8 py-4 bg-indigo-600 text-white font-black rounded-2xl shadow-[0_0_15px_rgba(76,29,149,0.3)] hover:bg-indigo-700 transition">
                        Explorer les annonces
                    </Link>
                </div>

                <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                    <div v-for="listing in listings" :key="listing.id" class="group bg-white dark:bg-slate-800 rounded-[2.5rem] overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 border border-slate-100 dark:border-slate-700 flex flex-col relative">
                        
                        <!-- Photo / Status Overlay -->
                        <div class="relative aspect-[4/5] overflow-hidden bg-slate-100 dark:bg-slate-900">
                            <img 
                                v-if="listing.photos && listing.photos.length > 0"
                                :src="listing.photos[0].path" 
                                class="object-cover w-full h-full group-hover:scale-110 transition-transform duration-700 ease-out"
                            />
                            <div v-else class="w-full h-full flex flex-col items-center justify-center text-slate-300 gap-2">
                                <ImageIcon class="h-16 w-16 opacity-30" />
                                <span class="text-[10px] font-bold uppercase tracking-widest opacity-50">Pas d'image</span>
                            </div>

                            <!-- Overlays for Reserved / Sold -->
                            <div v-if="listing.status === 'reserve'" class="absolute inset-0 bg-amber-500/60 backdrop-blur-[2px] flex items-center justify-center">
                                <span class="px-6 py-2 bg-white text-amber-600 font-black rounded-full shadow-2xl text-sm uppercase tracking-tighter rotate-12">RÉSERVÉ</span>
                            </div>
                            <div v-if="listing.status === 'vendu'" class="absolute inset-0 bg-slate-600/60 backdrop-blur-[2px] flex items-center justify-center">
                                <span class="px-6 py-2 bg-white text-slate-600 font-black rounded-full shadow-2xl text-sm uppercase tracking-tighter rotate-12">VENDU</span>
                            </div>
                            
                            <!-- Badges -->
                            <div class="absolute top-4 left-4 flex flex-col gap-2">
                                <span class="px-3 py-1 bg-white/90 dark:bg-slate-800/90 backdrop-blur-md rounded-xl text-[10px] font-black text-indigo-600 shadow-sm uppercase tracking-widest">
                                    {{ listing.type }}
                                </span>
                            </div>
                            
                            <!-- Unfavorite Button -->
                            <div class="absolute top-4 right-4">
                                <button 
                                    @click.prevent="toggleFavorite(listing.id)"
                                    class="p-3 rounded-2xl bg-white/90 dark:bg-slate-800/90 backdrop-blur-md shadow-lg transition-all duration-300 hover:scale-110 active:scale-95 text-red-500"
                                >
                                    <Heart class="h-5 w-5" fill="currentColor" />
                                </button>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-6 flex-grow flex flex-col">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-[11px] font-black uppercase tracking-widest text-slate-400">
                                    {{ listing.user.filiere }}
                                </span>
                                <span class="text-xl font-black text-indigo-600 dark:text-indigo-400">
                                    {{ formatPrice(listing) }}
                                </span>
                            </div>
                            
                            <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100 line-clamp-2 mb-4 group-hover:text-indigo-600 transition-colors leading-tight">
                                <Link :href="route('listings.show', listing.id)">
                                    {{ listing.title }}
                                </Link>
                            </h3>
                            
                            <div class="mt-auto pt-5 border-t border-slate-50 dark:border-slate-700/50 flex items-center justify-between gap-2 overflow-hidden">
                                <div class="flex items-center gap-2 group/user cursor-pointer">
                                    <div class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-xs font-black text-indigo-500 uppercase flex-shrink-0">
                                        {{ listing.user.pseudo[0] }}
                                    </div>
                                    <span class="text-xs font-bold text-slate-600 dark:text-slate-400 truncate">{{ listing.user.pseudo }}</span>
                                </div>
                                <div class="flex items-center gap-1.5 text-[10px] font-bold text-slate-400 uppercase tracking-tighter flex-shrink-0">
                                    <Clock class="h-3 w-3" />
                                    <span>Favori</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
