<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { 
    CheckCircle, 
    XCircle, 
    AlertTriangle, 
    Eye, 
    ShieldCheck, 
    Clock, 
    Trash2, 
    CheckSquare,
    Search,
    ChevronRight,
    ArrowUpRight
} from 'lucide-vue-next';

const props = defineProps({
    pending_listings: Array,
    pending_reports: Array,
});

const activeTab = ref('listings');
const showRejectModal = ref(false);
const showUserModal = ref(false);
const selectedListing = ref(null);
const selectedUser = ref(null);
const rejectionReason = ref('');

const approveForm = useForm({});
const resolveForm = useForm({ status: 'traité', notes: '' });
const suspendForm = useForm({
    duration: '24h',
    reason: '',
});

const openRejectModal = (listing) => {
    selectedListing.value = listing;
    showRejectModal.value = true;
};

const openUserModal = (user) => {
    selectedUser.value = user;
    showUserModal.value = true;
};

const approve = (id) => {
    approveForm.post(route('moderation.listings.approve', id), {
        preserveScroll: true,
    });
};

const submitReject = () => {
    if (!rejectionReason.value || !selectedListing.value) return;
    
    router.post(route('moderation.listings.reject', selectedListing.value.id), { 
        reason: rejectionReason.value 
    }, {
        onSuccess: () => {
            showRejectModal.value = false;
            rejectionReason.value = '';
            selectedListing.value = null;
        },
        preserveScroll: true,
    });
};

const submitSuspend = () => {
    if (!suspendForm.reason || !selectedUser.value) return;
    
    suspendForm.post(route('moderation.users.suspend', selectedUser.value.id), {
        onSuccess: () => {
            showUserModal.value = false;
            suspendForm.reset();
            selectedUser.value = null;
        },
        preserveScroll: true,
    });
};


const resolve = (id) => {
    const notes = prompt("Notes de modération (optionnel) :");
    if (notes !== null) {
        router.post(route('moderation.reports.resolve', id), { status: 'traité', notes });
    }
};

const formatDate = (date) => {
    return new Intl.DateTimeFormat('fr-FR', { day: '2-digit', month: '2-digit', hour: '2-digit', minute: '2-digit' }).format(new Date(date));
};
</script>

<template>
    <Head title="Espace Modération" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-indigo-600 rounded-2xl shadow-lg shadow-indigo-500/20 text-white">
                        <ShieldCheck class="h-8 w-8" />
                    </div>
                    <div>
                        <h2 class="font-black text-3xl text-slate-800 dark:text-white uppercase tracking-tighter">
                            Console <span class="text-indigo-600">Modération</span>
                        </h2>
                        <p class="text-slate-500 text-sm font-bold">Sécurisez et entretenez la communauté CampusShop.</p>
                    </div>
                </div>
            </div>
        </template>

        <div class="py-12 bg-slate-50/50 dark:bg-slate-950/50 min-h-screen">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Dashboard Stats/Tabs -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
                    <button 
                        @click="activeTab = 'listings'"
                        :class="[
                            'p-8 rounded-[2.5rem] border-4 transition-all duration-300 flex flex-col items-start gap-4 text-left group',
                            activeTab === 'listings' 
                                ? 'bg-white dark:bg-slate-800 border-indigo-600 shadow-2xl shadow-indigo-500/10' 
                                : 'bg-white/50 dark:bg-slate-900 border-transparent hover:border-indigo-100 dark:hover:border-indigo-900'
                        ]"
                    >
                        <div :class="['p-4 rounded-2xl transition-colors', activeTab === 'listings' ? 'bg-indigo-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-400 group-hover:text-indigo-500']">
                            <Clock class="h-6 w-6" />
                        </div>
                        <div>
                            <span class="text-4xl font-black text-slate-900 dark:text-white tracking-tighter">{{ pending_listings.length }}</span>
                            <p :class="['font-black uppercase text-[11px] tracking-widest mt-1', activeTab === 'listings' ? 'text-indigo-600' : 'text-slate-400']">Annonces en attente</p>
                        </div>
                    </button>

                    <button 
                        @click="activeTab = 'reports'"
                        :class="[
                            'p-8 rounded-[2.5rem] border-4 transition-all duration-300 flex flex-col items-start gap-4 text-left group',
                            activeTab === 'reports' 
                                ? 'bg-white dark:bg-slate-800 border-amber-500 shadow-2xl shadow-amber-500/10' 
                                : 'bg-white/50 dark:bg-slate-900 border-transparent hover:border-amber-100 dark:hover:border-amber-900'
                        ]"
                    >
                        <div :class="['p-4 rounded-2xl transition-colors', activeTab === 'reports' ? 'bg-amber-500 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-400 group-hover:text-amber-500']">
                            <AlertTriangle class="h-6 w-6" />
                        </div>
                        <div>
                            <span class="text-4xl font-black text-slate-900 dark:text-white tracking-tighter">{{ pending_reports.length }}</span>
                            <p :class="['font-black uppercase text-[11px] tracking-widest mt-1', activeTab === 'reports' ? 'text-amber-600' : 'text-slate-400']">Signalements actifs</p>
                        </div>
                    </button>
                </div>

                <!-- Listings Queue -->
                <div v-if="activeTab === 'listings'" class="grid grid-cols-1 gap-8">
                    <div v-if="pending_listings.length === 0" class="text-center py-24 bg-white dark:bg-slate-800 rounded-[3rem] border-4 border-dashed border-slate-100 dark:border-slate-700">
                        <div class="p-8 bg-green-50 dark:bg-green-900/20 rounded-full inline-block mb-6 shadow-inner">
                            <CheckCircle class="h-16 w-16 text-green-500" />
                        </div>
                        <h3 class="text-2xl font-black text-slate-900 dark:text-white uppercase tracking-tighter">Tout est calme ici</h3>
                        <p class="mt-2 text-slate-500 font-medium">Félicitations, vous avez traité toutes les annonces !</p>
                    </div>

                    <div 
                        v-for="listing in pending_listings" 
                        :key="listing.id"
                        class="bg-white dark:bg-slate-800 rounded-[3rem] overflow-hidden border border-slate-200 dark:border-slate-700 shadow-xl flex flex-col lg:flex-row transition-all duration-300 hover:shadow-2xl hover:border-indigo-300"
                    >
                        <!-- Thumbnail -->
                        <div class="w-full lg:w-80 aspect-video lg:aspect-square bg-slate-100 dark:bg-slate-900 shrink-0 relative overflow-hidden">
                            <img 
                                v-if="listing.photos && listing.photos.length > 0"
                                :src="listing.photos[0].path" 
                                class="w-full h-full object-cover"
                            />
                            <div v-else class="w-full h-full flex items-center justify-center text-slate-400">
                                <Search class="h-16 w-16 opacity-10" />
                            </div>
                            <!-- Badge Type -->
                            <div class="absolute top-6 left-6">
                                <span class="px-3 py-1 bg-white/90 dark:bg-slate-800/90 backdrop-blur-md rounded-xl text-[10px] font-black text-indigo-600 uppercase tracking-widest shadow-sm">
                                    {{ listing.type }}
                                </span>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-10 flex-grow flex flex-col">
                            <div class="flex items-center justify-between mb-6">
                                <div @click="openUserModal(listing.user)" class="flex items-center gap-3 group cursor-pointer hover:opacity-80 transition-opacity">
                                    <div class="h-10 w-10 rounded-xl bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-sm font-black text-indigo-600 uppercase">
                                        {{ listing.user.pseudo[0] }}
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-black text-slate-800 dark:text-white tracking-tight flex items-center gap-2">
                                            {{ listing.user.pseudo }}
                                            <UserCircle class="h-3 w-3 text-slate-400 group-hover:text-indigo-500" />
                                        </h4>
                                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ listing.user.filiere }}</p>
                                    </div>
                                </div>
                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] flex items-center gap-2">
                                    <Clock class="h-3 w-3" />
                                    Posté le {{ formatDate(listing.created_at) }}
                                </span>
                            </div>

                            <div class="flex-grow space-y-4">
                                <h3 class="text-2xl font-black text-slate-900 dark:text-white tracking-tighter">{{ listing.title }}</h3>
                                <div class="p-6 bg-slate-50 dark:bg-slate-900 rounded-[2rem] border border-slate-100 dark:border-slate-800">
                                    <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed line-clamp-4">
                                        {{ listing.description }}
                                    </p>
                                </div>
                                <div v-if="listing.price" class="text-2xl font-black text-indigo-600">{{ listing.price }} €</div>
                            </div>

                            <div class="mt-8 pt-8 border-t border-slate-50 dark:border-slate-700 flex flex-wrap items-center justify-between gap-4">
                                <Link :href="route('listings.show', listing.id)" class="text-xs font-black text-slate-400 hover:text-indigo-600 uppercase tracking-widest flex items-center gap-2 transition-colors">
                                    <ArrowUpRight class="h-4 w-4" />
                                    Voir l'annonce complète
                                </Link>

                                <div class="flex gap-4">
                                    <button 
                                        @click="openRejectModal(listing)"
                                        class="px-8 py-4 bg-red-50 text-red-600 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-red-100 transition shadow-lg shadow-red-500/5 active:scale-95"
                                    >
                                        Rejeter
                                    </button>
                                    <button 
                                        @click="approve(listing.id)"
                                        class="px-8 py-4 bg-green-500 text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-green-600 transition shadow-xl shadow-green-500/20 active:scale-95 flex items-center gap-2"
                                    >
                                        <CheckCircle class="h-4 w-4" />
                                        Approuver
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Reports List -->
                <div v-if="activeTab === 'reports'" class="grid grid-cols-1 gap-6">
                    <div v-if="pending_reports.length === 0" class="text-center py-24 bg-white dark:bg-slate-800 rounded-[3rem] border-4 border-dashed border-slate-100 dark:border-slate-700">
                        <div class="p-8 bg-slate-50 dark:bg-slate-900 rounded-full inline-block mb-6 shadow-inner">
                            <ShieldCheck class="h-16 w-16 text-slate-300" />
                        </div>
                        <h3 class="text-2xl font-black text-slate-900 dark:text-white uppercase tracking-tighter">Campus sécurisé</h3>
                        <p class="mt-2 text-slate-500 font-medium">Tous les signalements ont été consciencieusement traités.</p>
                    </div>

                    <div 
                        v-for="report in pending_reports" 
                        :key="report.id"
                        class="bg-white dark:bg-slate-800 p-8 rounded-[2.5rem] border border-slate-200 dark:border-slate-700 shadow-xl flex flex-col md:flex-row items-start gap-8 transition-all hover:border-amber-300"
                    >
                        <div class="p-5 bg-amber-50 dark:bg-amber-900/20 text-amber-500 rounded-[2rem] shrink-0 shadow-lg shadow-amber-500/10">
                            <AlertTriangle class="h-8 w-8" />
                        </div>
                        
                        <div class="flex-grow">
                            <div class="flex items-center justify-between mb-4">
                                <h4 class="text-xl font-black text-slate-900 dark:text-white tracking-tight">Signalement sur : <span class="text-indigo-600">{{ report.listing.title }}</span></h4>
                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ formatDate(report.created_at) }}</span>
                            </div>
                            <div class="p-6 bg-slate-50 dark:bg-slate-950 rounded-3xl border-2 border-dashed border-amber-100 dark:border-amber-900/40 italic text-slate-600 dark:text-slate-400 leading-relaxed font-medium">
                                "{{ report.reason }}"
                            </div>
                            <div class="mt-8 flex items-center justify-between">
                                <div @click="openUserModal(report.reporter)" class="flex items-center gap-2 cursor-pointer group hover:opacity-80 transition-all">
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Par :</span>
                                    <span class="text-xs font-black text-slate-700 dark:text-slate-300 uppercase underline decoration-indigo-200">{{ report.reporter.pseudo }}</span>
                                    <UserCircle class="h-3 w-3 text-slate-300 group-hover:text-indigo-500" />
                                </div>
                                <div class="flex gap-4">
                                   <Link :href="route('listings.show', report.listing_id)" class="px-6 py-3 text-xs font-bold text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 rounded-xl transition-all uppercase tracking-widest">
                                        Voir l'objet
                                   </Link>
                                   <button 
                                        @click="resolve(report.id)" 
                                        class="px-6 py-3 bg-indigo-600 text-white text-xs font-bold rounded-xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-500/20 uppercase tracking-widest"
                                    >
                                        Marquer comme résolu
                                   </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rejection Modal -->
        <div v-if="showRejectModal" class="fixed inset-0 z-50 flex items-center justify-center p-6 bg-slate-950/80 backdrop-blur-xl">
            <div class="bg-white dark:bg-slate-800 w-full max-w-lg rounded-[3rem] shadow-2xl overflow-hidden border border-slate-200 dark:border-slate-700">
                <div class="p-10 border-b border-slate-100 dark:border-slate-700 flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="p-3 bg-red-100 dark:bg-red-900/30 text-red-600 rounded-2xl">
                            <Trash2 class="h-6 w-6" />
                        </div>
                        <h3 class="text-xl font-black text-slate-900 dark:text-white uppercase tracking-tighter">
                            Refuser l'annonce
                        </h3>
                    </div>
                    <button @click="showRejectModal = false" class="p-2 rounded-xl hover:bg-slate-100 transition-colors">
                        <XCircle class="h-6 w-6 text-slate-400" />
                    </button>
                </div>
                <div class="p-10">
                    <p class="text-sm font-bold text-slate-500 mb-6 leading-relaxed uppercase tracking-tight">
                        L'utilisateur recevra une notification avec votre motif. Soyez précis pour l'aider à corriger son annonce.
                    </p>
                    <textarea 
                        v-model="rejectionReason"
                        class="w-full bg-slate-50 dark:bg-slate-900 border-2 border-slate-100 dark:border-slate-700 rounded-3xl p-6 text-lg focus:ring-4 focus:ring-red-500/10 focus:border-red-500 min-h-[160px] transition-all"
                        placeholder="Ex: Photos floues, contenu inapproprié, prix irréaliste..."
                        required
                    ></textarea>
                    <div class="mt-10 flex gap-4">
                        <button 
                            @click="showRejectModal = false"
                            class="flex-1 py-5 rounded-2xl font-black text-slate-600 dark:text-slate-400 hover:bg-slate-50 transition-all uppercase text-xs tracking-widest"
                        >
                            Annuler
                        </button>
                        <button 
                            @click="submitReject"
                            :disabled="!rejectionReason"
                            class="flex-1 py-5 bg-red-600 hover:bg-red-700 text-white rounded-2xl font-black transition-all shadow-xl shadow-red-500/30 uppercase text-xs tracking-widest disabled:opacity-50 active:scale-[0.98]"
                        >
                            Confirmer le rejet
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Suspension Modal -->
        <div v-if="showUserModal" class="fixed inset-0 z-50 flex items-center justify-center p-6 bg-slate-950/80 backdrop-blur-xl">
            <div class="bg-white dark:bg-slate-800 w-full max-lg rounded-[3rem] shadow-2xl overflow-hidden border border-slate-200 dark:border-slate-700">
                <div class="p-10 border-b border-slate-100 dark:border-slate-700 flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="p-3 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 rounded-2xl">
                            <UserCircle class="h-6 w-6" />
                        </div>
                        <h3 class="text-xl font-black text-slate-900 dark:text-white uppercase tracking-tighter">
                            Gérer le membre : {{ selectedUser?.pseudo }}
                        </h3>
                    </div>
                    <button @click="showUserModal = false" class="p-2 rounded-xl hover:bg-slate-100 transition-colors">
                        <XCircle class="h-6 w-6 text-slate-400" />
                    </button>
                </div>
                <div class="p-10">
                    <form @submit.prevent="submitSuspend" class="space-y-8">
                        <div>
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3">Durée de l'exclusion</label>
                            <div class="grid grid-cols-3 sm:grid-cols-5 gap-3">
                                <button 
                                    v-for="d in ['24h', '48h', '7j', '30j', 'perma']" 
                                    :key="d"
                                    type="button"
                                    @click="suspendForm.duration = d"
                                    :class="['py-3 rounded-xl text-[10px] font-black uppercase transition-all', suspendForm.duration === d ? 'bg-indigo-600 text-white shadow-lg' : 'bg-slate-50 dark:bg-slate-900 text-slate-400 hover:bg-slate-100']"
                                >
                                    {{ d }}
                                </button>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-3">Motif de la sanction</label>
                            <textarea 
                                v-model="suspendForm.reason"
                                class="w-full bg-slate-50 dark:bg-slate-900 border-2 border-slate-100 dark:border-slate-700 rounded-3xl p-6 text-sm focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 min-h-[120px] transition-all"
                                placeholder="..."
                                required
                            ></textarea>
                        </div>

                        <div class="pt-6 flex gap-4">
                            <button 
                                type="button"
                                @click="showUserModal = false"
                                class="flex-1 py-5 rounded-2xl font-black text-slate-600 dark:text-slate-400 hover:bg-slate-50 transition-all uppercase text-[10px] tracking-widest"
                            >
                                Annuler
                            </button>
                            <button 
                                type="submit"
                                :disabled="suspendForm.processing || !suspendForm.reason"
                                class="flex-1 py-5 bg-slate-900 dark:bg-white dark:text-slate-900 text-white rounded-2xl font-black transition-all shadow-xl uppercase text-[10px] tracking-widest disabled:opacity-50 active:scale-[0.98]"
                            >
                                {{ suspendForm.processing ? 'Chargement...' : 'Appliquer la sanction' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
