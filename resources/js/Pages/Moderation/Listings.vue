<script setup>
import ModeratorLayout from '@/Layouts/ModeratorLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { 
    Search, 
    Trash2, 
    Eye, 
    Archive, 
    AlertTriangle, 
    Package, 
    CheckCircle, 
    XCircle,
    MoreHorizontal
} from 'lucide-vue-next';
import { ref } from 'vue';

const props = defineProps({
    listings: Array,
});

const search = ref('');

const formatPrice = (listing) => {
    if (listing.type === 'don') return '🎁 Gratuit';
    if (listing.type === 'echange') return '🔄 Troc';
    return listing.price ? new Intl.NumberFormat('fr-FR', { maximumFractionDigits: 0 }).format(listing.price) + ' FCFA' : '0 FCFA';
};

const deleteListing = (id) => {
    if (confirm('Supprimer définitivement cette annonce ?')) {
        router.delete(route('moderation.listings.delete', id), { preserveScroll: true });
    }
};

const approveListing = (id) => {
    router.post(route('moderation.listings.approve', id), {}, { preserveScroll: true });
};

const rejectListing = (id) => {
    const reason = prompt('Raison du rejet (obligatoire) :');
    if (reason) {
        router.post(route('moderation.listings.reject', id), { reason }, { preserveScroll: true });
    }
};

const suspendListing = (id) => {
    if (confirm('Suspendre cette annonce ?')) {
        router.post(route('moderation.listings.suspend', id), {}, { preserveScroll: true });
    }
};

const getStatusStyles = (status) => {
    switch(status) {
        case 'publie': return 'bg-green-50 text-green-700 border-green-100';
        case 'en_attente': return 'bg-amber-50 text-amber-700 border-amber-100';
        case 'rejete': return 'bg-red-50 text-red-700 border-red-100';
        case 'archive': return 'bg-slate-50 text-slate-700 border-slate-100';
        default: return 'bg-slate-50 text-slate-700 border-slate-100';
    }
};
</script>

<template>
    <Head title="Gestion des Annonces" />

    <ModeratorLayout>
        <template #title>Gestion des Annonces</template>
        <template #subtitle>Supervision de l'ensemble du catalogue</template>

        <div class="space-y-8">
            <!-- Search Bar -->
            <div class="bg-white p-6 rounded-[2.5rem] border border-slate-100 shadow-sm">
                <div class="relative max-w-xl">
                    <Search class="absolute left-5 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-400" />
                    <input 
                        v-model="search"
                        type="text" 
                        placeholder="Rechercher par titre, ID ou auteur..."
                        class="w-full pl-14 pr-6 py-4 bg-slate-50 border-transparent rounded-2xl focus:bg-white focus:ring-4 focus:ring-violet-500/10 focus:border-violet-900 transition-all font-bold text-sm"
                    />
                </div>
            </div>

            <!-- Listings Container -->
            <div class="bg-white rounded-[3rem] border border-slate-100 shadow-sm overflow-hidden">
                <div v-if="listings.length === 0" class="py-32 text-center">
                    <div class="p-8 bg-slate-50 rounded-full inline-block mb-6">
                        <Package class="h-12 w-12 text-slate-200" />
                    </div>
                    <h4 class="text-xl font-black text-black uppercase tracking-tighter">Catalogue Vide</h4>
                    <p class="text-slate-500 text-sm font-bold">Aucune annonce ne correspond à votre recherche.</p>
                </div>

                <table v-else class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-100">
                            <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Détails de l'annonce</th>
                            <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Vendeur</th>
                            <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Statut</th>
                            <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <tr v-for="listing in listings" :key="listing.id" class="hover:bg-slate-50/30 transition-colors group">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-5">
                                    <div class="relative h-16 w-16 shrink-0 rounded-2xl overflow-hidden bg-slate-50 border border-slate-100">
                                        <img 
                                            v-if="listing.photos?.length"
                                            :src="listing.photos[0].path"
                                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                        />
                                        <Package v-else class="h-full w-full p-4 text-slate-200" />
                                    </div>
                                    <div>
                                        <h4 class="font-black text-black tracking-tight leading-tight group-hover:text-violet-900 transition-colors">{{ listing.title }}</h4>
                                        <div class="flex items-center gap-3 mt-1.5">
                                            <span class="text-[10px] font-black text-violet-900 uppercase tracking-widest">{{ formatPrice(listing) }}</span>
                                            <span class="text-[10px] font-bold text-slate-400">ID: {{ listing.id }}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-3">
                                    <div class="h-9 w-9 rounded-xl bg-slate-50 flex items-center justify-center font-black text-xs text-slate-400 border border-slate-100">
                                        {{ listing.user.pseudo[0] }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-black text-black leading-none">{{ listing.user.pseudo }}</p>
                                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">{{ listing.user.filiere }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6 text-center">
                                <span :class="['px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest border', getStatusStyles(listing.status)]">
                                    {{ listing.status.replace('_', ' ') }}
                                </span>
                            </td>
                            <td class="px-8 py-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <template v-if="listing.status === 'en_attente'">
                                        <button @click="approveListing(listing.id)" class="p-3 bg-green-50 text-green-600 rounded-xl hover:bg-green-600 hover:text-white transition-all active:scale-90" title="Approuver">
                                            <CheckCircle class="h-4 w-4" />
                                        </button>
                                        <button @click="rejectListing(listing.id)" class="p-3 bg-red-50 text-red-600 rounded-xl hover:bg-red-600 hover:text-white transition-all active:scale-90" title="Rejeter">
                                            <XCircle class="h-4 w-4" />
                                        </button>
                                    </template>
                                    
                                    <Link :href="route('listings.show', listing.id)" class="p-3 bg-slate-50 text-slate-400 rounded-xl hover:bg-violet-900 hover:text-white transition-all active:scale-90" title="Voir l'annonce">
                                        <Eye class="h-4 w-4" />
                                    </Link>
                                    
                                    <button v-if="listing.status !== 'archive'" @click="suspendListing(listing.id)" class="p-3 bg-slate-50 text-slate-400 rounded-xl hover:bg-amber-500 hover:text-white transition-all active:scale-90" title="Suspendre">
                                        <Archive class="h-4 w-4" />
                                    </button>
                                    
                                    <button @click="deleteListing(listing.id)" class="p-3 bg-slate-50 text-slate-400 rounded-xl hover:bg-red-600 hover:text-white transition-all active:scale-90" title="Supprimer définitivement">
                                        <Trash2 class="h-4 w-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </ModeratorLayout>
</template>
