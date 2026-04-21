<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { Search, Filter, MapPin, Tag, Heart, Eye, ArrowRight, Package, Clock, ChevronDown, Image as ImageIcon } from 'lucide-vue-next';
// Simple debounce function to replace lodash/debounce
const debounce = (fn, wait) => {
    let timer;
    return (...args) => {
        clearTimeout(timer);
        timer = setTimeout(() => fn(...args), wait);
    };
};

const props = defineProps({
    listings: Object,
    filters: Object,
});

const search = ref(props.filters.search || '');
const type = ref(props.filters.type || null);
const filiere = ref(props.filters.filiere || null);

const updateSearch = debounce(() => {
    router.get(route('listings.index'), { 
        search: search.value, 
        type: type.value,
        filiere: filiere.value 
    }, {
        preserveState: true,
        replace: true,
    });
}, 300);

watch([search, type, filiere], () => {
    updateSearch();
});

const getStatusColor = (status) => {
    switch (status) {
        case 'publie': return 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400';
        case 'reserve': return 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400';
        case 'vendu': return 'bg-slate-100 text-slate-700 dark:bg-slate-900/30 dark:text-slate-400';
        default: return 'bg-slate-100 text-slate-700';
    }
};

const formatPrice = (listing) => {
    if (listing.type === 'don') return '🎁 Gratuit';
    if (listing.type === 'echange') return '🔄 Troc';
    return listing.price
        ? new Intl.NumberFormat('fr-FR', { maximumFractionDigits: 0 }).format(listing.price) + ' FCFA'
        : '0 FCFA';
};

const formatRelativeDate = (date) => {
    const now = new Date();
    const d = new Date(date);
    const diffMs = now - d;
    const diffMins = Math.floor(diffMs / 60000);
    const diffHours = Math.floor(diffMins / 60);
    const diffDays = Math.floor(diffHours / 24);
    if (diffMins < 1) return 'À l\'instant';
    if (diffMins < 60) return `Il y a ${diffMins} min`;
    if (diffHours < 24) return `Il y a ${diffHours}h`;
    if (diffDays < 7) return `Il y a ${diffDays}j`;
    return new Intl.DateTimeFormat('fr-FR', { day: '2-digit', month: 'short' }).format(d);
};

const toggleFavorite = (id) => {
    router.post(route('listings.favorite', id), {}, {
        preserveScroll: true
    });
};
</script>

<template>
    <Head title="Fil d'actualité" />

    <AuthenticatedLayout>
        <div class="py-8 md:py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Search & Filters Bar -->
                    <div class="bg-white p-8 rounded-3xl border-2 border-indigo-600 shadow-[0_0_20px_rgba(76,29,149,0.1)]">
                        <div class="flex flex-col lg:flex-row gap-6 items-stretch">
                            <div class="flex-grow relative group">
                                <Search class="absolute left-5 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-400 group-focus-within:text-indigo-500 transition-colors" />
                                <input 
                                    v-model="search"
                                    type="text" 
                                    placeholder="Recherche un produit..."
                                    class="w-full pl-14 pr-4 py-4 bg-white border-2 border-slate-200 rounded-2xl focus:ring-0 focus:border-indigo-600 transition-all font-bold text-black text-base placeholder:text-slate-400"
                                />
                            </div>
                            
                            <div class="flex flex-col sm:flex-row gap-4">
                                <div class="relative flex-1 sm:flex-initial">
                                    <select 
                                        v-model="type"
                                        class="w-full bg-white border-2 border-slate-200 rounded-2xl px-4 py-4 text-sm font-bold text-black focus:ring-0 focus:border-indigo-600 transition-all cursor-pointer appearance-none"
                                    >
                                        <option :value="null">📦 Tous les types</option>
                                        <option value="vente">💰 Vente</option>
                                        <option value="don">🎁 Don</option>
                                        <option value="echange">🔄 Troc</option>
                                    </select>
                                    <ChevronDown class="absolute right-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400 pointer-events-none" />
                                </div>

                                <div class="relative flex-1 sm:flex-initial">
                                    <select 
                                        v-model="filiere"
                                        class="w-full bg-white border-2 border-slate-200 rounded-2xl px-4 py-4 text-sm font-bold text-black focus:ring-0 focus:border-indigo-600 transition-all cursor-pointer appearance-none"
                                    >
                                        <option :value="null">🎓 Toutes filières</option>
                                        <option value="L1">L1</option>
                                        <option value="L2">L2</option>
                                        <option value="GLSI">GLSI</option>
                                        <option value="ASR">ASR</option>
                                    </select>
                                    <ChevronDown class="absolute right-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400 pointer-events-none" />
                                </div>
                            </div>
                        </div>
                    </div>

                <!-- Empty State -->
                <div v-if="listings.data.length === 0" class="mt-12 text-center py-16 bg-white rounded-2xl border-2 border-indigo-600 shadow-[0_0_20px_rgba(76,29,149,0.1)]">
                    <div class="p-6 bg-white rounded-full inline-block mb-4 border-2 border-indigo-100">
                        <Search class="h-12 w-12 text-indigo-600" />
                    </div>
                    <h3 class="text-xl font-black text-black uppercase tracking-tight">Aucun résultat</h3>
                    <p class="mt-2 text-black font-bold max-w-md mx-auto text-sm">Essayez d'élargir votre recherche ou de changer de filière.</p>
                </div>

                <!-- Listings Grid -->
                <div v-else class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 sm:gap-6">
                    <div v-for="listing in listings.data" :key="listing.id" class="group bg-white rounded-2xl overflow-hidden border-2 border-indigo-600 shadow-[0_0_10px_rgba(76,29,149,0.1)] hover:shadow-[0_0_15px_rgba(76,29,149,0.2)] transition-all duration-300 flex flex-col hover:-translate-y-1">
                        
                        <!-- Photo / Status Overlay -->
                        <div class="relative aspect-[3/4] overflow-hidden bg-slate-100 dark:bg-slate-900">
                            <img 
                                v-if="listing.photos && listing.photos.length > 0"
                                :src="listing.photos[0].path" 
                                class="object-cover w-full h-full group-hover:scale-105 transition-transform duration-500"
                            />
                            <div v-else class="w-full h-full flex flex-col items-center justify-center text-slate-300 gap-2">
                                <ImageIcon class="h-14 w-14 opacity-25" />
                                <span class="text-xs font-semibold uppercase tracking-wider opacity-40">Sans image</span>
                            </div>

                            <!-- Overlays for Reserved / Sold -->
                            <div v-if="listing.status === 'reserve'" class="absolute inset-0 bg-amber-500/50 backdrop-blur-sm flex items-center justify-center">
                                <span class="px-4 py-2 bg-white text-amber-600 font-bold rounded-full shadow-lg text-xs uppercase tracking-wide">Réservé</span>
                            </div>
                            <div v-if="listing.status === 'vendu'" class="absolute inset-0 bg-slate-600/50 backdrop-blur-sm flex items-center justify-center">
                                <span class="px-4 py-2 bg-white text-slate-600 font-bold rounded-full shadow-lg text-xs uppercase tracking-wide">Vendu</span>
                            </div>
                            
                            <!-- Info Badge -->
                            <div class="absolute top-3 left-3">
                                <span class="inline-block px-2.5 py-1 bg-indigo-600 text-white rounded-lg text-[10px] font-bold uppercase tracking-wider shadow-md">
                                    {{ listing.type }}
                                </span>
                            </div>
                            
                            <!-- Heart Button -->
                            <div class="absolute top-3 right-3">
                                <button 
                                    @click.prevent="toggleFavorite(listing.id)"
                                    class="p-2.5 rounded-xl bg-white/95 dark:bg-slate-800/95 backdrop-blur-sm shadow-md transition-all duration-200 hover:scale-110 active:scale-95 hover:shadow-lg"
                                    :class="listing.is_favorited ? 'text-red-500' : 'text-slate-400 hover:text-red-500'"
                                >
                                    <Heart class="h-4 w-4" :fill="listing.is_favorited ? 'currentColor' : 'none'" />
                                </button>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-4 flex-grow flex flex-col">
                            <div class="flex items-start justify-between gap-2 mb-2">
                                <span class="text-[10px] font-black uppercase tracking-widest text-black">
                                    {{ listing.user.filiere }}
                                </span>
                                <span class="text-base font-bold text-indigo-600 dark:text-indigo-400 flex-shrink-0">
                                    {{ formatPrice(listing) }}
                                </span>
                            </div>
                            
                            <h3 class="text-sm font-black text-black line-clamp-2 mb-3">
                                <Link :href="route('listings.show', listing.id)" class="hover:text-indigo-600 transition-colors">
                                    {{ listing.title }}
                                </Link>
                            </h3>
                            
                            <div class="mt-auto pt-3 border-t border-slate-100 dark:border-slate-700/50">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <div class="w-7 h-7 rounded-full bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center text-[10px] font-bold text-indigo-600 dark:text-indigo-400 flex-shrink-0 uppercase">
                                            {{ listing.user.pseudo[0] }}
                                        </div>
                                        <span class="text-xs font-black text-black truncate">{{ listing.user.pseudo }}</span>
                                    </div>
                                    <span class="text-[10px] font-bold text-slate-500 flex-shrink-0 whitespace-nowrap">{{ formatRelativeDate(listing.created_at) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Custom Pagination -->
                <div v-if="listings.links.length > 3" class="mt-12 flex justify-center">
                    <nav class="flex items-center gap-2 bg-white p-4 rounded-xl border-2 border-indigo-600">
                        <template v-for="(link, k) in listings.links" :key="k">
                            <Link
                                v-if="link.url"
                                :href="link.url"
                                v-html="link.label"
                                :class="[
                                    'h-10 px-4 flex items-center justify-center rounded-lg text-sm font-semibold transition-all duration-200',
                                    link.active 
                                        ? 'bg-indigo-600 text-white shadow-md' 
                                        : 'bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300 hover:bg-indigo-100 dark:hover:bg-indigo-900/30 hover:text-indigo-600'
                                ]"
                            />
                            <span
                                v-else
                                v-html="link.label"
                                class="h-10 px-4 flex items-center justify-center rounded-lg text-sm font-semibold text-slate-300 dark:text-slate-600 cursor-not-allowed"
                            />
                        </template>
                    </nav>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

