<script setup>
import ModeratorLayout from '@/Layouts/ModeratorLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import {
    Users,
    Plus,
    Search,
    Mail,
    Hash,
    GraduationCap,
    X,
    CheckCircle,
    UserPlus,
    IdCard
} from 'lucide-vue-next';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import Modal from '@/Components/Modal.vue';

const props = defineProps({
    students: {
        type: Array,
        default: () => []
    }
});

const showAddModal = ref(false);
const search = ref('');

const filteredStudents = computed(() => {
    if (!search.value) return props.students;
    const s = search.value.toLowerCase();
    return props.students.filter(student =>
        student.matricule.toLowerCase().includes(s) ||
        student.email.toLowerCase().includes(s) ||
        student.filiere.toLowerCase().includes(s)
    );
});

const form = useForm({
    email: '',
    matricule: '',
    filiere: '',
    lpi: '',
});

const submit = () => {
    form.post(route('moderation.students.store'), {
        onSuccess: () => {
            showAddModal.value = false;
            form.reset();
        },
        preserveScroll: true
    });
};

const formatDate = (date) => {
    return new Intl.DateTimeFormat('fr-FR', { day: '2-digit', month: '2-digit', year: 'numeric' }).format(new Date(date));
};
</script>

<template>
    <Head title="Référentiel Étudiants" />

    <ModeratorLayout>
        <template #title>Référentiel</template>
        <template #subtitle>Gestion des accès et des matricules autorisés</template>

        <div class="space-y-8">
            <!-- Header Actions -->
            <div class="flex flex-col md:flex-row gap-4 items-center justify-between">
                <div class="relative w-full max-w-xl">
                    <Search class="absolute left-5 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-400" />
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Rechercher par matricule ou email..."
                        class="w-full pl-14 pr-6 py-4 bg-white border border-slate-100 rounded-2xl focus:ring-4 focus:ring-violet-500/10 focus:border-violet-900 transition-all font-bold text-sm shadow-sm"
                    />
                </div>

                <button
                    @click="showAddModal = true"
                    class="w-full md:w-auto flex items-center justify-center gap-3 px-8 py-4 bg-violet-900 hover:bg-violet-950 text-white rounded-2xl font-black text-xs uppercase tracking-widest transition-all active:scale-95 shadow-xl shadow-violet-900/20"
                >
                    <UserPlus class="h-5 w-5" />
                    Enregistrer un étudiant
                </button>
            </div>

            <!-- Stats Overview -->
            <div class="bg-white p-8 rounded-[3rem] border border-violet-100 flex items-center gap-6">
                <div class="h-16 w-16 rounded-2xl bg-white border border-slate-100 flex items-center justify-center text-violet-900 shadow-sm">
                    <Users class="h-8 w-8" />
                </div>
                <div>
                    <h4 class="text-3xl font-black text-black tracking-tighter leading-none">{{ students.length }}</h4>
                    <p class="text-[10px] font-black text-violet-900 uppercase tracking-widest mt-1">Étudiants pré-enregistrés</p>
                </div>
            </div>

            <!-- Students Container -->
            <div class="bg-white rounded-[3rem] border border-slate-100 shadow-sm overflow-hidden">
                <div v-if="filteredStudents.length === 0" class="py-32 text-center">
                    <div class="p-8 bg-slate-50 rounded-full inline-block mb-6">
                        <Users class="h-12 w-12 text-slate-200" />
                    </div>
                    <h4 class="text-xl font-black text-black uppercase tracking-tighter">{{ search ? "Aucun résultat" : "Base de données vide" }}</h4>
                    <p class="text-slate-500 text-sm font-bold">{{ search ? "Réessayez avec d'autres critères." : "Commencez par ajouter des étudiants à votre établissement." }}</p>
                </div>

                <table v-else class="w-full text-left font-['Outfit']">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-100">
                            <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">N° Matricule</th>
                            <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Email Institutionnel</th>
                            <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Filière / Parcours</th>
                            <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <tr v-for="student in filteredStudents" :key="student.id" class="hover:bg-slate-50/30 transition-colors group">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="h-12 w-12 rounded-2xl bg-white text-black border border-slate-100 flex items-center justify-center font-black text-lg group-hover:bg-violet-900 group-hover:text-white group-hover:border-violet-900 transition-all duration-500">
                                        <Hash class="h-5 w-5" />
                                    </div>
                                    <div>
                                        <h4 class="font-black text-black tracking-tight leading-none uppercase">{{ student.matricule }}</h4>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-2 text-xs font-bold text-black">
                                    <Mail class="h-3.5 w-3.5 text-violet-900" />
                                    {{ student.email }}
                                </div>
                            </td>
                            <td class="px-8 py-6 text-black">
                                <span class="px-4 py-1.5 bg-white border border-slate-100 rounded-full text-[10px] font-black uppercase tracking-widest group-hover:bg-violet-900 group-hover:border-violet-900 group-hover:text-white transition-colors">
                                    {{ student.filiere }}
                                </span>
                            </td>
                            <td class="px-8 py-6 text-right">
                                <button class="p-3 bg-white border border-slate-100 text-black rounded-xl hover:bg-violet-900 hover:text-white transition-all active:scale-90">
                                    <Plus class="h-4 w-4" />
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Add Student Modal -->
        <Modal :show="showAddModal" @close="showAddModal = false" max-width="xl">
            <div class="p-10">
                <div class="text-center mb-10">
                    <div class="p-5 bg-violet-50 text-violet-900 rounded-[2rem] inline-block mb-4">
                        <IdCard class="h-10 w-10" />
                    </div>
                    <h2 class="text-3xl font-black text-black uppercase tracking-tighter">Nouvel Étudiant</h2>
                    <p class="text-slate-500 text-sm font-bold">Autoriser un nouvel accès institutionnel.</p>
                </div>

                <form @submit.prevent="submit" class="space-y-6">
                    <div class="space-y-1">
                        <InputLabel for="email" value="Email Institutionnel" class="text-[10px] font-black uppercase tracking-widest ml-1 text-slate-400" />
                        <TextInput
                            id="email"
                            type="email"
                            class="w-full px-6 py-4 bg-slate-50 border-transparent rounded-2xl focus:bg-white focus:ring-4 focus:ring-violet-500/10 focus:border-violet-900 transition-all font-bold text-sm text-black"
                            v-model="form.email"
                            required
                        />
                        <InputError class="mt-2" :message="form.errors.email" />
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div class="space-y-1">
                            <InputLabel for="matricule" value="N° Matricule" class="text-[10px] font-black uppercase tracking-widest ml-1 text-slate-400" />
                            <TextInput
                                id="matricule"
                                type="text"
                                class="w-full px-6 py-4 bg-slate-50 border-transparent rounded-2xl focus:bg-white focus:ring-4 focus:ring-violet-500/10 focus:border-violet-900 transition-all font-bold text-sm text-black"
                                v-model="form.matricule"
                                required
                            />
                            <InputError class="mt-2" :message="form.errors.matricule" />
                        </div>

                        <div class="space-y-1">
                            <InputLabel for="filiere" value="Filière" class="text-[10px] font-black uppercase tracking-widest ml-1 text-slate-400" />
                            <TextInput
                                id="filiere"
                                type="text"
                                class="w-full px-6 py-4 bg-slate-50 border-transparent rounded-2xl focus:bg-white focus:ring-4 focus:ring-violet-500/10 focus:border-violet-900 transition-all font-bold text-sm text-black"
                                v-model="form.filiere"
                                required
                            />
                            <InputError class="mt-2" :message="form.errors.filiere" />
                        </div>
                    </div>

                    <div class="space-y-1">
                        <InputLabel for="lpi" value="LPI (Lieu de Provenance Institutionnel)" class="text-[10px] font-black uppercase tracking-widest ml-1 text-slate-400" />
                        <TextInput
                            id="lpi"
                            type="text"
                            class="w-full px-6 py-4 bg-slate-50 border-transparent rounded-2xl focus:bg-white focus:ring-4 focus:ring-violet-500/10 focus:border-violet-900 transition-all font-bold text-sm text-black"
                            v-model="form.lpi"
                            placeholder="Optionnel"
                        />
                        <InputError class="mt-2" :message="form.errors.lpi" />
                    </div>

                    <div class="pt-8">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="w-full py-5 bg-violet-900 hover:bg-violet-950 text-white rounded-[2rem] font-black text-xs uppercase tracking-[0.2em] transition-all active:scale-95 shadow-xl shadow-violet-900/20 flex items-center justify-center gap-3"
                        >
                            <CheckCircle v-if="!form.processing" class="h-5 w-5" />
                            <span v-else class="animate-spin rounded-full h-4 w-4 border-2 border-white border-t-transparent"></span>
                            Valider l'enregistrement
                        </button>
                    </div>
                </form>

                <div class="mt-8 text-center">
                    <button @click="showAddModal = false" class="text-[10px] font-black text-slate-300 uppercase tracking-widest hover:text-black transition-colors">
                        Annuler l'opération
                    </button>
                </div>
            </div>
        </Modal>
    </ModeratorLayout>
</template>
