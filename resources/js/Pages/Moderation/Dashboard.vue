<script setup>
import ModeratorLayout from '@/Layouts/ModeratorLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { 
    Users, 
    Package, 
    AlertCircle, 
    CheckCircle, 
    Eye, 
    AlertTriangle, 
    Trash2, 
    XCircle, 
    Shield, 
    TrendingUp,
    Clock,
    ArrowUpRight
} from 'lucide-vue-next';

const props = defineProps({
    stats: Object,
    pending_listings: Array,
    recent_activities: Array,
});

const formatNumber = (num) => {
    return new Intl.NumberFormat('fr-FR').format(num);
};

const formatPrice = (listing) => {
    if (listing.type === 'don') return '🎁 Gratuit';
    if (listing.type === 'echange') return '🔄 Troc';
    return listing.price ? new Intl.NumberFormat('fr-FR', { maximumFractionDigits: 0 }).format(listing.price) + ' FCFA' : '0 FCFA';
};

const approveListing = (id) => {
    router.post(route('moderation.listings.approve', id), {}, {
        preserveScroll: true
    });
};

const rejectListing = (id) => {
    const reason = prompt('Raison du rejet (obligatoire) :');
    if (reason) {
        router.post(route('moderation.listings.reject', id), { reason }, {
            preserveScroll: true
        });
    }
};

const deleteListing = (id) => {
    if (confirm('Supprimer définitivement cette annonce ?')) {
        router.delete(route('moderation.listings.delete', id), {
            preserveScroll: true
        });
    }
};

const formatDate = (dateString) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR') + ' à ' + date.toLocaleTimeString('fr-FR', {hour: '2-digit', minute:'2-digit'});
};
</script>

<template>
    <Head title="Tableau de bord" />

    <ModeratorLayout>
        <template #title>Vue d'ensemble</template>
        <template #subtitle>Statistiques et actions prioritaires</template>

        <div class="space-y-12">
            <!-- Key Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Total Users -->
                <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-xl transition-all group">
                    <div class="flex items-start justify-between mb-8">
                        <div class="p-4 rounded-2xl bg-slate-50 text-slate-400 group-hover:bg-violet-900 group-hover:text-white transition-colors">
                            <Users class="h-6 w-6" />
                        </div>
                        <span class="text-[10px] font-black text-green-600 bg-green-50 px-3 py-1 rounded-full uppercase tracking-widest">Actif</span>
                    </div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none">Membres Totaux</p>
                    <h3 class="text-4xl font-black text-black tracking-tighter mt-2">{{ formatNumber(stats.total_users) }}</h3>
                    <div class="flex items-center gap-2 mt-4">
                        <div class="h-1 w-full bg-slate-50 rounded-full overflow-hidden">
                            <div class="h-full bg-violet-900" :style="{ width: (stats.active_users / stats.total_users * 100) + '%' }"></div>
                        </div>
                        <span class="text-[10px] font-bold text-slate-500 whitespace-nowrap">{{ stats.active_users }} actifs</span>
                    </div>
                </div>

                <!-- Published Listings -->
                <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-xl transition-all group">
                    <div class="flex items-start justify-between mb-8">
                        <div class="p-4 rounded-2xl bg-slate-50 text-slate-400 group-hover:bg-violet-900 group-hover:text-white transition-colors">
                            <Package class="h-6 w-6" />
                        </div>
                        <span class="text-[10px] font-black text-blue-600 bg-blue-50 px-3 py-1 rounded-full uppercase tracking-widest">En ligne</span>
                    </div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none">Annonces Publiées</p>
                    <h3 class="text-4xl font-black text-black tracking-tighter mt-2">{{ formatNumber(stats.published_listings) }}</h3>
                    <div class="mt-4 flex items-center gap-1.5 text-[10px] font-bold text-slate-500">
                        <Clock class="h-3.5 w-3.5 text-violet-900" />
                        {{ stats.pending_listings }} en attente de modération
                    </div>
                </div>

                <!-- Pending Reports -->
                <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-xl transition-all group">
                    <div class="flex items-start justify-between mb-8">
                        <div class="p-4 rounded-2xl bg-slate-50 text-slate-400 group-hover:bg-violet-900 group-hover:text-white transition-colors">
                            <AlertCircle class="h-6 w-6" />
                        </div>
                        <span v-if="stats.pending_reports > 0" class="text-[10px] font-black text-red-600 bg-red-50 px-3 py-1 rounded-full uppercase tracking-widest animate-pulse">Urgent</span>
                    </div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none">Signalements</p>
                    <h3 class="text-4xl font-black text-black tracking-tighter mt-2">{{ formatNumber(stats.pending_reports) }}</h3>
                    <p class="text-xs text-slate-500 font-bold mt-4 italic">À traiter prioritairement</p>
                </div>

                <!-- Suspended Users -->
                <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-xl transition-all group">
                    <div class="flex items-start justify-between mb-8">
                        <div class="p-4 rounded-2xl bg-slate-50 text-slate-400 group-hover:bg-violet-900 group-hover:text-white transition-colors">
                            <Shield class="h-6 w-6" />
                        </div>
                    </div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none">Membres Suspendus</p>
                    <h3 class="text-4xl font-black text-black tracking-tighter mt-2">{{ formatNumber(stats.suspended_users) }}</h3>
                    <p class="text-xs text-slate-500 font-bold mt-4 italic">Exclusions temporaires</p>
                </div>
            </div>

            <!-- Main Sections -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                <!-- Pending Listings Queue -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="flex items-center justify-between px-4">
                        <div class="flex items-center gap-3">
                            <Clock class="h-5 w-5 text-violet-900" />
                            <h3 class="text-lg font-black text-black uppercase tracking-tighter text-black">Aperçu File d'attente</h3>
                        </div>
                        <Link :href="route('moderation.listings')" class="text-xs font-black text-slate-400 hover:text-violet-900 uppercase tracking-widest flex items-center gap-2 transition-all group">
                            Voir toute la file
                            <ArrowUpRight class="h-4 w-4 transform group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform" />
                        </Link>
                    </div>
                    
                    <div class="bg-white rounded-[3rem] border border-slate-100 shadow-sm overflow-hidden">
                        <div v-if="!pending_listings || pending_listings.length === 0" class="py-24 text-center">
                            <div class="p-6 bg-slate-50 rounded-full inline-block mb-4">
                                <CheckCircle class="h-10 w-10 text-slate-300" />
                            </div>
                            <h4 class="text-xl font-black text-black uppercase tracking-tighter">Tout est à jour</h4>
                            <p class="text-slate-500 text-sm font-bold">Aucune annonce n'attend votre validation.</p>
                        </div>

                        <div v-else class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-slate-50/50 border-b border-slate-100">
                                        <th class="py-6 px-8 text-[10px] font-black text-slate-400 uppercase tracking-widest">Annonce</th>
                                        <th class="py-6 px-8 text-[10px] font-black text-slate-400 uppercase tracking-widest">Utilisateur</th>
                                        <th class="py-6 px-8 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    <tr v-for="listing in pending_listings" :key="listing.id" class="hover:bg-slate-50/30 transition-colors group">
                                        <td class="py-6 px-8">
                                            <div class="flex items-center gap-5">
                                                <div class="relative h-14 w-14 shrink-0 rounded-2xl overflow-hidden bg-slate-50">
                                                    <img v-if="listing.photos?.length" :src="listing.photos[0].path" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" />
                                                    <Package v-else class="h-full w-full p-4 text-slate-200" />
                                                </div>
                                                <div>
                                                    <p class="font-black text-black tracking-tight leading-tight line-clamp-1">{{ listing.title }}</p>
                                                    <p class="text-[10px] font-black text-violet-900 uppercase tracking-widest mt-1">{{ formatPrice(listing) }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-6 px-8">
                                            <div class="flex items-center gap-3">
                                                <div class="h-8 w-8 rounded-lg bg-slate-50 flex items-center justify-center font-black text-xs text-slate-400">
                                                    {{ listing.user?.pseudo?.[0] }}
                                                </div>
                                                <p class="text-xs font-black text-slate-700">{{ listing.user?.pseudo }}</p>
                                            </div>
                                        </td>
                                        <td class="py-6 px-8">
                                            <div class="flex items-center justify-end gap-3">
                                                <button @click="approveListing(listing.id)" class="p-3 bg-green-50 text-green-600 rounded-xl hover:bg-green-600 hover:text-white transition-all active:scale-90" title="Approuver">
                                                    <CheckCircle class="h-4 w-4" />
                                                </button>
                                                <button @click="rejectListing(listing.id)" class="p-3 bg-red-50 text-red-600 rounded-xl hover:bg-red-600 hover:text-white transition-all active:scale-90" title="Rejeter">
                                                    <XCircle class="h-4 w-4" />
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity Feed -->
                <div class="space-y-6">
                    <div class="flex items-center gap-3 px-2">
                        <TrendingUp class="h-5 w-5 text-violet-900" />
                        <h3 class="text-lg font-black text-black uppercase tracking-tighter">Historique Récent</h3>
                    </div>

                    <div class="bg-white p-8 rounded-[3rem] border border-slate-100 shadow-sm">
                        <div v-if="!recent_activities || recent_activities.length === 0" class="py-12 text-center text-slate-400">
                            <Shield class="h-10 w-10 mx-auto mb-4 opacity-10" />
                            <p class="text-sm font-bold uppercase tracking-widest">Aucune activité</p>
                        </div>
                        
                        <div v-else class="space-y-8 relative before:absolute before:left-[19px] before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-50">
                            <div v-for="log in recent_activities" :key="log.id" class="relative pl-12">
                                <div class="absolute left-0 top-1 h-10 w-10 rounded-xl bg-white border-4 border-slate-50 flex items-center justify-center z-10 shadow-sm">
                                    <ShieldCheck class="h-4 w-4 text-violet-900" />
                                </div>
                                <div class="space-y-1">
                                    <div class="flex items-center justify-between">
                                        <p class="text-xs font-black text-black uppercase tracking-tighter">{{ log.action }}</p>
                                        <span class="text-[9px] font-bold text-slate-400 uppercase">{{ formatDate(log.created_at) }}</span>
                                    </div>
                                    <p class="text-xs text-slate-500 leading-relaxed font-bold">
                                        Par <span class="text-black">{{ log.moderator?.pseudo }}</span> sur #{{ log.listing_id || 'un objet' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </ModeratorLayout>
</template>
