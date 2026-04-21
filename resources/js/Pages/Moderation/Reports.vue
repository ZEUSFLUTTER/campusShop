<script setup>
import ModeratorLayout from '@/Layouts/ModeratorLayout.vue';
import { Head, router, Link } from '@inertiajs/vue3';
import { 
    AlertTriangle, 
    CheckCircle, 
    Trash2, 
    User, 
    ArrowUpRight,
    Clock,
    Check
} from 'lucide-vue-next';

const props = defineProps({
    reports: Array,
});

const resolveReport = (id) => {
    const notes = prompt('Notes de résolution (obligatoire) :');
    if (notes) {
        router.post(route('moderation.reports.resolve', id), { notes }, {
            preserveScroll: true
        });
    }
};

const deleteReport = (id) => {
    if (confirm('Supprimer ce signalement ?')) {
        router.delete(route('moderation.reports.delete', id), {
            preserveScroll: true
        });
    }
};

const formatDate = (date) => {
    return new Intl.DateTimeFormat('fr-FR', { 
        day: '2-digit', 
        month: '2-digit', 
        hour: '2-digit', 
        minute: '2-digit' 
    }).format(new Date(date));
};
</script>

<template>
    <Head title="Signalements en attente" />

    <ModeratorLayout>
        <template #title>Signalements</template>
        <template #subtitle>Gestion des alertes communautaires</template>

        <div class="space-y-8">
            <!-- Summary Stats (Optional) -->
            <div v-if="reports.length > 0" class="bg-amber-50 border border-amber-100 p-6 rounded-[2rem] flex items-center gap-4">
                <div class="p-3 bg-amber-500 text-white rounded-xl">
                    <AlertTriangle class="h-5 w-5" />
                </div>
                <div>
                    <h4 class="text-sm font-black text-amber-900 uppercase tracking-tighter">Actions Requises</h4>
                    <p class="text-xs font-bold text-amber-700">{{ reports.length }} signalement(s) en attente de traitement.</p>
                </div>
            </div>

            <!-- Empty State -->
            <div v-if="reports.length === 0" class="py-32 text-center bg-white rounded-[3rem] border border-slate-100 shadow-sm">
                <div class="p-8 bg-green-50 rounded-full inline-block mb-6">
                    <CheckCircle class="h-12 w-12 text-green-500" />
                </div>
                <h4 class="text-xl font-black text-black uppercase tracking-tighter">Campus Sécurisé</h4>
                <p class="text-slate-500 text-sm font-bold">Tous les signalements ont été consciencieusement traités.</p>
            </div>

            <!-- Reports Feed -->
            <div v-else class="grid grid-cols-1 gap-6">
                <div 
                    v-for="report in reports" 
                    :key="report.id"
                    class="bg-white p-8 rounded-[3rem] border border-slate-100 shadow-sm hover:shadow-xl transition-all group"
                >
                    <div class="flex flex-col lg:flex-row gap-8">
                        <!-- Icon & Context -->
                        <div class="shrink-0">
                            <div class="h-16 w-16 rounded-2xl bg-slate-50 flex items-center justify-center text-slate-300 group-hover:bg-amber-50 group-hover:text-amber-500 transition-colors">
                                <AlertTriangle class="h-8 w-8" />
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="flex-1 space-y-6">
                            <div class="flex flex-wrap items-start justify-between gap-4">
                                <div>
                                    <h3 class="text-xl font-black text-black tracking-tighter uppercase">
                                        Sur : <span class="text-violet-900">{{ report.listing.title }}</span>
                                    </h3>
                                    <div class="flex items-center gap-3 mt-2">
                                        <div class="flex items-center gap-1.5 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                            <Clock class="h-3 w-3" />
                                            Reçu le {{ formatDate(report.created_at) }}
                                        </div>
                                        <span class="h-1 w-1 bg-slate-200 rounded-full"></span>
                                        <div class="flex items-center gap-1.5 text-[10px] font-black text-violet-900 uppercase tracking-widest">
                                            <User class="h-3 w-3" />
                                            Par {{ report.reporter.pseudo }}
                                        </div>
                                    </div>
                                </div>
                                <Link :href="route('listings.show', report.listing_id)" class="px-6 py-3 bg-slate-50 hover:bg-violet-900 text-slate-600 hover:text-white rounded-xl text-[10px] font-black uppercase tracking-widest transition-all flex items-center gap-2">
                                    Examiner l'objet
                                    <ArrowUpRight class="h-3.5 w-3.5" />
                                </Link>
                            </div>

                            <!-- Reason Box -->
                            <div class="p-6 bg-slate-50 rounded-2xl border-2 border-dashed border-slate-100 italic font-medium text-slate-600 text-sm leading-relaxed">
                                "{{ report.reason }}"
                            </div>

                            <!-- Footer Actions -->
                            <div class="pt-6 border-t border-slate-50 flex items-center justify-between">
                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">ID Rapport: #{{ report.id }}</span>
                                <div class="flex items-center gap-4">
                                    <button 
                                        @click="resolveReport(report.id)"
                                        class="px-8 py-3 bg-violet-900 hover:bg-violet-950 text-white rounded-xl font-black text-[10px] uppercase tracking-widest transition-all shadow-lg shadow-violet-900/20 flex items-center gap-2"
                                    >
                                        <Check class="h-4 w-4" />
                                        Marquer comme résolu
                                    </button>
                                    <button 
                                        @click="deleteReport(report.id)"
                                        class="p-3 bg-red-50 text-red-600 rounded-xl hover:bg-red-600 hover:text-white transition-all active:scale-95"
                                        title="Supprimer le signalement"
                                    >
                                        <Trash2 class="h-4 w-4" />
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </ModeratorLayout>
</template>
