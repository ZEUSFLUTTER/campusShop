<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { ChevronLeft, ChevronRight, MessageSquare, Heart, Flag, MapPin, User, Tag, Eye, X, AlertTriangle, Image as ImageIcon } from 'lucide-vue-next';

const props = defineProps({
    listing: Object,
});

const currentPhotoIndex = ref(0);
const showReportModal = ref(false);
const reportReason = ref('');
const isSubmittingReport = ref(false);

const nextPhoto = () => {
    if (currentPhotoIndex.value < props.listing.photos.length - 1) {
        currentPhotoIndex.value++;
    } else {
        currentPhotoIndex.value = 0;
    }
};

const prevPhoto = () => {
    if (currentPhotoIndex.value > 0) {
        currentPhotoIndex.value--;
    } else {
        currentPhotoIndex.value = props.listing.photos.length - 1;
    }
};

const formatPrice = (listing) => {
    if (listing.type === 'don') return '🎁 Gratuit';
    if (listing.type === 'echange') return '🔄 Troc';
    return listing.price
        ? new Intl.NumberFormat('fr-FR', { maximumFractionDigits: 0 }).format(listing.price) + ' FCFA'
        : '0 FCFA';
};

const toggleFavorite = () => {
    router.post(route('listings.favorite', props.listing.id), {}, {
        preserveScroll: true
    });
};

const submitReport = () => {
    if (!reportReason.value) return;
    
    isSubmittingReport.value = true;
    router.post(route('listings.report', props.listing.id), {
        reason: reportReason.value
    }, {
        onSuccess: () => {
            showReportModal.value = false;
            reportReason.value = '';
        },
        onFinish: () => isSubmittingReport.value = false
    });
};

const startConversation = () => {
    router.post(route('conversations.store'), {
        listing_id: props.listing.id
    });
};
</script>

<template>
    <Head :title="listing.title" />

    <AuthenticatedLayout>
        <div class="py-12 bg-slate-50/50 dark:bg-slate-950/50 min-h-screen">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Top Actions -->
                <div class="mb-10 flex items-center justify-between">
                    <Link :href="route('listings.index')" class="flex items-center gap-3 p-3 px-6 bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:text-indigo-600 transition-all font-black uppercase text-xs tracking-widest">
                        <ChevronLeft class="h-4 w-4" />
                        Retour
                    </Link>
                    
                    <div class="flex items-center gap-4">
                        <button 
                            @click="toggleFavorite"
                            class="p-4 rounded-2xl border bg-white dark:bg-slate-800 transition-all shadow-lg active:scale-95"
                            :class="listing.is_favorited ? 'text-red-500 border-red-100 shadow-red-500/10' : 'text-slate-400 border-slate-200 dark:border-slate-700 hover:text-red-500 hover:border-red-200'"
                        >
                            <Heart class="h-6 w-6" :fill="listing.is_favorited ? 'currentColor' : 'none'" />
                        </button>
                        <button 
                            @click="showReportModal = true"
                            class="p-4 rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-400 hover:text-amber-500 hover:border-amber-200 transition-all shadow-lg active:scale-95"
                        >
                            <Flag class="h-6 w-6" />
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                    <!-- Left: Gallery -->
                    <div class="lg:col-span-7 space-y-6">
                        <div class="relative bg-slate-900 rounded-[3rem] overflow-hidden aspect-[4/3] shadow-2xl border-8 border-white dark:border-slate-800 group">
                            <template v-if="listing.photos && listing.photos.length > 0">
                                <img 
                                    :src="listing.photos[currentPhotoIndex].path" 
                                    class="w-full h-full object-contain transition-opacity duration-300"
                                />
                                
                                <!-- Status Overlay (Reserved / Sold) -->
                                <div v-if="listing.status === 'reserve'" class="absolute inset-0 bg-amber-500/40 backdrop-blur-sm flex items-center justify-center p-12">
                                    <div class="bg-white px-10 py-4 rounded-full shadow-2xl skew-x-3 rotate-3 border-4 border-amber-600">
                                        <span class="text-3xl font-black text-amber-600 uppercase tracking-tighter">RÉSERVÉ</span>
                                    </div>
                                </div>
                                <div v-if="listing.status === 'vendu'" class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-12">
                                    <div class="bg-white px-10 py-4 rounded-full shadow-2xl skew-x-3 rotate-3 border-4 border-slate-800">
                                        <span class="text-3xl font-black text-slate-800 uppercase tracking-tighter">VENDU</span>
                                    </div>
                                </div>

                                <template v-if="listing.photos.length > 1">
                                    <button @click="prevPhoto" class="absolute left-6 top-1/2 -translate-y-1/2 p-4 rounded-3xl bg-white/10 backdrop-blur-xl text-white hover:bg-white/30 transition-all opacity-0 group-hover:opacity-100">
                                        <ChevronLeft class="h-8 w-8" />
                                    </button>
                                    <button @click="nextPhoto" class="absolute right-6 top-1/2 -translate-y-1/2 p-4 rounded-3xl bg-white/10 backdrop-blur-xl text-white hover:bg-white/30 transition-all opacity-0 group-hover:opacity-100">
                                        <ChevronRight class="h-8 w-8" />
                                    </button>
                                </template>
                            </template>
                            <div v-else class="w-full h-full flex flex-col items-center justify-center text-slate-600 bg-slate-50 dark:bg-slate-900">
                                <ImageIcon class="h-24 w-24 opacity-10 mb-4" />
                                <span class="text-sm font-black uppercase tracking-widest opacity-30">Aucun visuel</span>
                            </div>
                        </div>
                        
                        <!-- Thumbnails -->
                        <div v-if="listing.photos.length > 1" class="flex gap-4 p-2 justify-center">
                            <button 
                                v-for="(photo, index) in listing.photos" 
                                :key="photo.id"
                                @click="currentPhotoIndex = index"
                                :class="[
                                    'relative shrink-0 w-24 aspect-square rounded-2xl overflow-hidden border-4 transition-all duration-300',
                                    currentPhotoIndex === index ? 'border-indigo-600 scale-110 shadow-lg' : 'border-white dark:border-slate-800 opacity-60 hover:opacity-100'
                                ]"
                            >
                                <img :src="photo.path" class="w-full h-full object-cover" />
                            </button>
                        </div>
                    </div>

                    <!-- Right: Info -->
                    <div class="lg:col-span-5 space-y-8">
                        <div class="bg-white dark:bg-slate-800 p-10 rounded-[3rem] shadow-2xl border border-slate-100 dark:border-slate-700 relative overflow-hidden">
                            <!-- Background Decoration -->
                            <div class="absolute -top-10 -right-10 w-40 h-40 bg-indigo-50 dark:bg-indigo-900/10 rounded-full blur-3xl"></div>

                            <div class="flex items-center justify-between mb-6 relative">
                                <span class="px-4 py-1.5 bg-indigo-600 text-white rounded-xl text-[10px] font-black uppercase tracking-[0.2em] shadow-lg shadow-indigo-500/20">
                                    {{ listing.type }}
                                </span>
                                <div class="flex items-center gap-2 text-slate-400 text-xs font-bold">
                                    <Eye class="h-4 w-4" />
                                    <span>{{ listing.views_count }} vues</span>
                                </div>
                            </div>
                            
                            <h1 class="text-4xl font-black text-slate-900 dark:text-white mb-4 leading-[1.1] tracking-tighter">
                                {{ listing.title }}
                            </h1>
                            
                            <p class="text-5xl font-black text-indigo-600 dark:text-indigo-400 mb-10 tracking-tighter">
                                {{ formatPrice(listing) }}
                            </p>

                            <div class="space-y-6 mb-10">
                                <button 
                                    v-if="listing.user_id !== $page.props.auth.user.id"
                                    @click="startConversation" 
                                    class="w-full h-20 flex items-center justify-center gap-3 bg-indigo-600 hover:bg-indigo-700 text-white font-black text-lg rounded-3xl shadow-2xl shadow-indigo-500/40 transition-all duration-300 active:scale-[0.98] group"
                                >
                                    <MessageSquare class="h-6 w-6 group-hover:rotate-12 transition-transform" />
                                    Contacter le vendeur
                                </button>
                                <div v-else class="space-y-4">
                                    <div class="p-6 bg-slate-50/80 dark:bg-slate-900/80 rounded-[2rem] border-2 border-dashed border-indigo-100 dark:border-indigo-900/50">
                                        <h4 class="text-xs font-black text-indigo-500 uppercase tracking-[0.2em] mb-4 text-center">Gérer mon annonce</h4>
                                        <div class="grid grid-cols-3 gap-2">
                                            <button 
                                                @click="router.patch(route('listings.status', listing.id), { status: 'publie' })"
                                                :class="['py-3 rounded-xl text-[10px] font-black uppercase transition-all', listing.status === 'publie' ? 'bg-green-500 text-white shadow-lg' : 'bg-white dark:bg-slate-800 text-slate-400 hover:bg-green-50']"
                                            >
                                                Public
                                            </button>
                                            <button 
                                                @click="router.patch(route('listings.status', listing.id), { status: 'reserve' })"
                                                :class="['py-3 rounded-xl text-[10px] font-black uppercase transition-all', listing.status === 'reserve' ? 'bg-amber-500 text-white shadow-lg' : 'bg-white dark:bg-slate-800 text-slate-400 hover:bg-amber-50']"
                                            >
                                                Réservé
                                            </button>
                                            <button 
                                                @click="router.patch(route('listings.status', listing.id), { status: 'vendu' })"
                                                :class="['py-3 rounded-xl text-[10px] font-black uppercase transition-all', listing.status === 'vendu' ? 'bg-slate-600 text-white shadow-lg' : 'bg-white dark:bg-slate-800 text-slate-400 hover:bg-slate-100']"
                                            >
                                                Vendu
                                            </button>
                                        </div>
                                        <div class="mt-4 flex justify-center gap-4">
                                            <Link :href="route('listings.edit', listing.id)" class="text-[10px] font-black uppercase text-indigo-600 hover:underline">Modifier</Link>
                                            <button @click="router.delete(route('listings.destroy', listing.id))" class="text-[10px] font-black uppercase text-red-500 hover:underline">Supprimer</button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Moderator Specific Actions -->
                                <div v-if="$page.props.auth.user.role === 'moderateur' && listing.user_id !== $page.props.auth.user.id" class="p-6 bg-red-50 dark:bg-red-900/10 rounded-[2rem] border-2 border-dashed border-red-100 dark:border-red-900/50">
                                     <h4 class="text-xs font-black text-red-500 uppercase tracking-[0.2em] mb-4 text-center">Console Modérateur</h4>
                                     <div class="flex gap-2">
                                         <button 
                                            @click="router.post(route('moderation.listings.reject', listing.id))"
                                            class="flex-1 py-3 bg-red-600 text-white rounded-xl text-[10px] font-black uppercase shadow-lg shadow-red-500/20 active:scale-95 transition-all"
                                         >
                                             Masquer l'annonce
                                         </button>
                                     </div>
                                </div>
                            </div>


                            <div class="flex items-center gap-5 p-6 rounded-3xl bg-slate-50/50 dark:bg-slate-950/50 border border-slate-100 dark:border-slate-800">
                                <div class="h-16 w-16 rounded-2xl bg-indigo-600 flex items-center justify-center text-white font-black text-2xl uppercase shadow-lg shadow-indigo-500/20 rotate-3">
                                    {{ listing.user.pseudo[0] }}
                                </div>
                                <div class="flex-grow">
                                    <h4 class="font-black text-slate-900 dark:text-white uppercase tracking-tight">{{ listing.user.pseudo }}</h4>
                                    <div class="flex items-center gap-1.5 text-[10px] font-black text-slate-400 uppercase tracking-widest mt-1">
                                        <MapPin class="h-3 w-3 text-indigo-500" />
                                        <span>IAI / {{ listing.user.filiere }}</span>
                                    </div>
                                </div>
                                <ArrowRight class="h-5 w-5 text-slate-300" />
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="bg-white dark:bg-slate-800 p-10 rounded-[3rem] shadow-2xl border border-slate-100 dark:border-slate-700">
                            <h3 class="text-xs font-black text-slate-400 uppercase tracking-[0.3em] mb-6 flex items-center gap-3">
                                <Tag class="h-4 w-4 text-indigo-500" />
                                Description
                            </h3>
                            <div class="text-slate-600 dark:text-slate-400 whitespace-pre-wrap leading-loose font-medium text-lg">
                                {{ listing.description }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Report Modal -->
        <div v-if="showReportModal" class="fixed inset-0 z-50 flex items-center justify-center p-6 bg-slate-950/80 backdrop-blur-xl">
            <div class="bg-white dark:bg-slate-800 w-full max-w-lg rounded-[2.5rem] shadow-[0_35px_60px_-15px_rgba(0,0,0,0.5)] overflow-hidden border border-slate-200 dark:border-slate-700">
                <div class="p-8 border-b border-slate-100 dark:border-slate-700 flex items-center justify-between">
                    <h3 class="text-xl font-black text-slate-900 dark:text-white uppercase tracking-tighter flex items-center gap-3">
                        <AlertTriangle class="h-6 w-6 text-amber-500" />
                        Signaler un problème
                    </h3>
                    <button @click="showReportModal = false" class="p-2 rounded-xl hover:bg-slate-100 transition-colors">
                        <X class="h-6 w-6 text-slate-400" />
                    </button>
                </div>
                <div class="p-10">
                    <p class="text-sm font-bold text-slate-500 mb-6 leading-relaxed">
                        Expliquez pourquoi vous signalez cette annonce. Votre pseudo sera transmis aux modérateurs pour éviter les abus.
                    </p>
                    <textarea 
                        v-model="reportReason"
                        class="w-full bg-slate-50 dark:bg-slate-900 border-2 border-slate-100 dark:border-slate-700 rounded-3xl p-6 text-lg focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 min-h-[160px] transition-all"
                        placeholder="Quels sont les faits ?"
                    ></textarea>
                    <div class="mt-10 flex gap-4">
                        <button 
                            @click="showReportModal = false"
                            class="flex-1 py-5 rounded-2xl font-black text-slate-600 dark:text-slate-400 hover:bg-slate-50 transition-all uppercase text-sm tracking-widest"
                        >
                            Annuler
                        </button>
                        <button 
                            @click="submitReport"
                            :disabled="!reportReason || isSubmittingReport"
                            class="flex-1 py-5 bg-amber-500 hover:bg-amber-600 text-white rounded-2xl font-black transition-all shadow-xl shadow-amber-500/30 uppercase text-sm tracking-widest disabled:opacity-50 active:scale-[0.98]"
                        >
                            {{ isSubmittingReport ? 'Envoi...' : 'Confirmer le signalement' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

