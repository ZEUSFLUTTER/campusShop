<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { Package, Plus, Edit2, Trash2, Clock, CheckCircle, XCircle, Eye } from 'lucide-vue-next';

const props = defineProps({
    listings: Array,
});

const getStatusInfo = (status) => {
    switch (status) {
        case 'en attente':
            return { label: 'En attente', color: 'bg-amber-100 text-amber-700 border-amber-200', icon: Clock };
        case 'publiée':
            return { label: 'Publiée', color: 'bg-green-100 text-green-700 border-green-200', icon: CheckCircle };
        case 'rejetée':
            return { label: 'Rejetée', color: 'bg-red-100 text-red-700 border-red-200', icon: XCircle };
        default:
            return { label: status, color: 'bg-slate-100 text-slate-700 border-slate-200', icon: Package };
    }
};

const deleteListing = (id) => {
    if (confirm("Êtes-vous sûr de vouloir supprimer cette annonce ? Cette action est irréversible.")) {
        router.delete(route('listings.destroy', id));
    }
};

const formatDate = (date) => {
    return new Intl.DateTimeFormat('fr-FR', { day: '2-digit', month: '2-digit', year: 'numeric' }).format(new Date(date));
};
</script>

<template>
    <Head title="Mes Annonces" />

    <AuthenticatedLayout>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div v-if="listings.length === 0" class="mt-12 text-center py-20 bg-white rounded-3xl border-2 border-indigo-600 shadow-[0_0_20px_rgba(76,29,149,0.1)]">
                    <div class="p-6 bg-white rounded-full inline-block mb-4 border-2 border-indigo-100">
                        <Package class="h-16 w-16 text-indigo-600" />
                    </div>
                    <h3 class="text-xl font-black text-black tracking-tight">Vous n'avez pas encore d'annonces</h3>
                    <p class="text-black font-bold mt-2">Commencez à vendre vos articles en créant votre première annonce.</p>
                    <Link :href="route('listings.create')" class="inline-block mt-8 text-indigo-600 font-black hover:underline">
                        Créer une annonce maintenant →
                    </Link>
                </div>

                <div v-else class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 lg:gap-8">
                    <div 
                        v-for="listing in listings" 
                        :key="listing.id"
                        class="bg-white rounded-3xl border-2 border-indigo-600 overflow-hidden shadow-[0_0_10px_rgba(76,29,149,0.1)] hover:shadow-[0_0_20px_rgba(76,29,149,0.2)] transition duration-300 relative flex flex-col"
                    >
                        <!-- Image Container -->
                        <div class="relative aspect-square bg-slate-100 dark:bg-slate-900 shrink-0">
                            <img 
                                v-if="listing.photos && listing.photos.length > 0"
                                :src="listing.photos[0].path" 
                                class="w-full h-full object-cover"
                            />
                            <div v-else class="w-full h-full flex items-center justify-center text-slate-300">
                                <Package class="h-12 w-12" />
                            </div>

                            <!-- Status Badge -->
                            <div class="absolute top-4 left-4">
                                <span :class="[getStatusInfo(listing.status).color, 'px-3 py-1.5 rounded-full text-xs font-black uppercase border shadow-sm flex items-center gap-1']">
                                    <component :is="getStatusInfo(listing.status).icon" class="h-3 w-3" />
                                    {{ getStatusInfo(listing.status).label }}
                                </span>
                            </div>
                            
                            <!-- Views Counter overlay -->
                            <div class="absolute bottom-4 right-4 bg-black/50 backdrop-blur-md text-white px-3 py-1 rounded-lg text-xs font-bold flex items-center gap-1">
                                <Eye class="h-3 w-3" />
                                {{ listing.views_count }} vues
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-6 flex-grow flex flex-col">
                            <h3 class="text-sm font-black text-black mb-2 line-clamp-1">
                                {{ listing.title }}
                            </h3>
                            <p class="text-lg font-black text-indigo-600 mb-4">
                                {{ listing.price ? new Intl.NumberFormat('fr-FR', { maximumFractionDigits: 0 }).format(listing.price) + ' FCFA' : 'Gratuit' }}
                            </p>
                            
                            <div class="mt-auto pt-6 border-t border-slate-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                                <div class="text-xs text-black font-bold">
                                    Cree le {{ formatDate(listing.created_at) }}
                                </div>
                                
                                <div class="flex items-center gap-2">
                                    <Link 
                                        :href="route('listings.edit', listing.id)"
                                        class="p-2 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-100 transition"
                                        title="Modifier"
                                    >
                                        <Edit2 class="h-4 w-4" />
                                    </Link>
                                    <button 
                                        @click="deleteListing(listing.id)"
                                        class="p-2 bg-red-50 text-red-600 rounded-xl hover:bg-red-100 transition"
                                        title="Supprimer"
                                    >
                                        <Trash2 class="h-4 w-4" />
                                    </button>
                                    <Link 
                                        :href="route('listings.show', listing.id)"
                                        class="p-2 bg-slate-100 text-slate-600 rounded-xl hover:bg-slate-200 transition"
                                        title="Voir l'annonce"
                                    >
                                        <Eye class="h-4 w-4" />
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
