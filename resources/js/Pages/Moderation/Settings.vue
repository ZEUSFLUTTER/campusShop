<script setup>
import ModeratorLayout from '@/Layouts/ModeratorLayout.vue';
import { Head } from '@inertiajs/vue3';
import { 
    Settings, 
    Save, 
    AlertCircle, 
    Bell, 
    ShieldAlert, 
    Trash2,
    HardDrive,
    Server,
    ShieldSlash
} from 'lucide-vue-next';

const props = defineProps({
    settings: Object,
});
</script>

<template>
    <Head title="Configuration Plateforme" />

    <ModeratorLayout>
        <template #title>Paramètres</template>
        <template #subtitle>Configuration globale et sécurité</template>

        <div class="space-y-10 max-w-5xl">
            <!-- Platform Config -->
            <div class="bg-white p-10 rounded-[3rem] border border-slate-100 shadow-sm">
                <div class="flex items-center gap-4 mb-10">
                    <div class="p-3 bg-violet-50 text-violet-900 rounded-2xl">
                        <Server class="h-6 w-6" />
                    </div>
                    <h3 class="text-xl font-black text-black uppercase tracking-tighter">Configuration Système</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nom de l'instance</label>
                        <input 
                            type="text"
                            value="CampusShop"
                            class="w-full px-6 py-4 bg-slate-50 border-transparent rounded-2xl focus:bg-white focus:ring-4 focus:ring-violet-500/10 focus:border-violet-900 transition-all font-bold text-sm text-black"
                        />
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Volume Max Upload (Mo)</label>
                        <div class="relative">
                            <HardDrive class="absolute left-5 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" />
                            <input 
                                type="number"
                                value="50"
                                class="w-full pl-14 pr-6 py-4 bg-slate-50 border-transparent rounded-2xl focus:bg-white focus:ring-4 focus:ring-violet-500/10 focus:border-violet-900 transition-all font-bold text-sm text-black"
                            />
                        </div>
                    </div>
                </div>

                <div class="mt-8 p-6 bg-violet-50 rounded-[2rem] border border-violet-100">
                    <div class="flex items-start gap-4">
                        <div class="p-2 bg-white rounded-xl text-violet-900 shadow-sm">
                            <ShieldAlert class="h-5 w-5" />
                        </div>
                        <div>
                            <p class="text-sm font-black text-violet-900 uppercase tracking-tight">Politique de Modération</p>
                            <p class="text-xs font-bold text-violet-700/70 mt-1 leading-relaxed">
                                Le mode "Approbation Manuelle" est actuellement actif. Toutes les nouvelles annonces doivent être validées par votre équipe avant d'être visibles publiquement.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="mt-10 pt-8 border-t border-slate-50">
                    <button class="px-10 py-4 bg-violet-900 hover:bg-violet-950 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all shadow-xl shadow-violet-900/20 flex items-center gap-3">
                        <Save class="h-4 w-4" />
                        Sauvegarder les modifications
                    </button>
                </div>
            </div>

            <!-- Notifications -->
            <div class="bg-white p-10 rounded-[3rem] border border-slate-100 shadow-sm">
                <div class="flex items-center gap-4 mb-10">
                    <div class="p-3 bg-slate-50 text-slate-400 rounded-2xl group-hover:text-violet-900 transition-colors">
                        <Bell class="h-6 w-6" />
                    </div>
                    <h3 class="text-xl font-black text-black uppercase tracking-tighter">Préférences d'Alerte</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <label v-for="label in ['Nouvelles publications', 'Signalements urgents', 'Suspensions de compte', 'Support technique']" :key="label" class="flex items-center justify-between p-6 bg-slate-50 rounded-2xl border border-transparent hover:border-violet-900/20 cursor-pointer transition-all group">
                        <span class="text-sm font-bold text-slate-600 group-hover:text-black">{{ label }}</span>
                        <div class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" checked class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-violet-900"></div>
                        </div>
                    </label>
                </div>

                <div class="mt-10 pt-8 border-t border-slate-50">
                    <button class="px-10 py-4 bg-slate-50 hover:bg-violet-50 text-slate-400 hover:text-violet-900 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all flex items-center gap-3">
                        <Save class="h-4 w-4" />
                        Mettre à jour les préférences
                    </button>
                </div>
            </div>

            <!-- Danger Zone -->
            <div class="bg-red-50 p-10 rounded-[3rem] border border-red-100">
                <div class="flex items-center gap-4 mb-6">
                    <div class="p-3 bg-white text-red-600 rounded-2xl shadow-sm">
                        <ShieldSlash class="h-6 w-6" />
                    </div>
                    <h3 class="text-xl font-black text-red-900 uppercase tracking-tighter">Zone de Maintenance</h3>
                </div>
                
                <p class="text-sm font-bold text-red-700/70 mb-8 max-w-2xl">
                    Utilisez ces options avec une extrême prudence. La réinitialisation de la plateforme entraînera la perte définitive de toutes les données utilisateurs, annonces et historiques.
                </p>

                <button class="px-8 py-4 bg-red-600 hover:bg-red-700 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all shadow-xl shadow-red-600/20 flex items-center gap-3">
                    <Trash2 class="h-4 w-4" />
                    Réinitialiser l'infrastructure
                </button>
            </div>
        </div>
    </ModeratorLayout>
</template>
