<script setup>
import ModeratorLayout from '@/Layouts/ModeratorLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { 
    Search, 
    Shield, 
    AlertTriangle, 
    CheckCircle, 
    Users, 
    Lock, 
    Unlock,
    Mail,
    GraduationCap,
    UserPlus,
    IdCard
} from 'lucide-vue-next';
import { ref, computed } from 'vue';
import Modal from '@/Components/Modal.vue';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';

const props = defineProps({
    users: {
        type: Array,
        default: () => []
    }
});

const search = ref('');
const showAddModal = ref(false);

const filteredUsers = computed(() => {
    if (!search.value) return props.users;
    const s = search.value.toLowerCase();
    return props.users.filter(user =>
        user.pseudo?.toLowerCase().includes(s) ||
        user.email?.toLowerCase().includes(s) ||
        user.school?.toLowerCase().includes(s) ||
        user.filiere?.toLowerCase().includes(s)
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

const suspendUser = (id) => {
    const days = prompt('Suspendre pour combien de jours ?', '7');
    if (days) {
        router.post(route('moderation.users.suspend', id), { days }, { preserveScroll: true });
    }
};

const activateUser = (id) => {
    router.post(route('moderation.users.activate', id), {}, { preserveScroll: true });
};

const getRoleStyles = (role) => {
    return role === 'moderateur' 
        ? 'bg-indigo-50 text-indigo-600 border-indigo-100' 
        : 'bg-slate-50 text-slate-700 border-slate-100';
};

const getStatusStyles = (user) => {
    if (user.banned_until && new Date(user.banned_until) > new Date()) {
        return 'bg-red-50 text-red-700 border-red-100';
    }
    return user.is_active ? 'bg-green-50 text-green-700 border-green-100' : 'bg-slate-50 text-slate-400 border-slate-50';
};

const getStatusLabel = (user) => {
    if (user.banned_until && new Date(user.banned_until) > new Date()) {
        return 'Suspendu';
    }
    return user.is_active ? 'Actif' : 'Inactif';
};
</script>

<template>
    <Head title="Gestion des Membres" />

    <ModeratorLayout>
        <template #title>Membres</template>
        <template #subtitle>Gestion des comptes et des accès</template>

        <div class="space-y-8">
            <!-- Header Actions -->
            <div class="bg-white p-8 rounded-3xl border-2 border-indigo-600 shadow-[0_0_20px_rgba(76,29,149,0.1)]">
                <div class="flex flex-col md:flex-row gap-4 items-center justify-between">
                    <div class="relative w-full max-w-xl group">
                        <Search class="absolute left-5 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-400 group-focus-within:text-indigo-500 transition-colors" />
                        <input
                            v-model="search"
                            type="text"
                            placeholder="Rechercher par pseudo, email ou école..."
                            class="w-full pl-14 pr-6 py-4 bg-white border-2 border-slate-200 rounded-2xl focus:ring-0 focus:border-indigo-600 transition-all font-bold text-black text-base placeholder:text-slate-400"
                        />
                    </div>

                    <button
                        @click="showAddModal = true"
                        class="w-full md:w-auto flex items-center justify-center gap-3 px-8 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black text-xs uppercase tracking-widest transition-all active:scale-95 shadow-xl shadow-indigo-600/20"
                    >
                        <UserPlus class="h-5 w-5" />
                        Nouveau Membre
                    </button>
                </div>
            </div>

            <!-- Users Container -->
            <div class="bg-white rounded-3xl border-2 border-indigo-600 shadow-[0_0_20px_rgba(76,29,149,0.1)] overflow-hidden">
                <div v-if="filteredUsers.length === 0" class="py-32 text-center">
                    <div class="p-8 bg-indigo-50 rounded-full inline-block mb-6 border-2 border-indigo-100">
                        <Users class="h-12 w-12 text-indigo-600" />
                    </div>
                    <h4 class="text-xl font-black text-black uppercase tracking-tighter">{{ search ? "Aucun résultat" : "Aucun Membre" }}</h4>
                    <p class="text-slate-500 text-sm font-bold">{{ search ? "Réessayez avec d'autres critères." : "Votre communauté semble bien calme pour le moment." }}</p>
                </div>

                <table v-else class="w-full text-left font-['Outfit']">
                    <thead>
                        <tr class="bg-indigo-50 border-b-2 border-indigo-100">
                            <th class="px-8 py-6 text-[10px] font-black text-indigo-600 uppercase tracking-widest">Identité du membre</th>
                            <th class="px-8 py-6 text-[10px] font-black text-indigo-600 uppercase tracking-widest text-center">Rôle / Accès</th>
                            <th class="px-8 py-6 text-[10px] font-black text-indigo-600 uppercase tracking-widest text-center">Statut</th>
                            <th class="px-8 py-6 text-[10px] font-black text-indigo-600 uppercase tracking-widest text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-indigo-50">
                        <tr v-for="user in filteredUsers" :key="user.id" class="hover:bg-indigo-50/30 transition-colors group text-black">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4 text-black">
                                    <div class="h-12 w-12 rounded-2xl bg-indigo-50 text-indigo-600 border-2 border-indigo-100 flex items-center justify-center font-black text-lg">
                                        {{ user.pseudo[0] }}
                                    </div>
                                    <div>
                                        <h4 class="font-black text-black tracking-tight leading-none">{{ user.pseudo }}</h4>
                                        <div class="flex items-center gap-2 mt-2">
                                            <div class="flex items-center gap-1 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                                                <Mail class="h-3 w-3" />
                                                {{ user.email }}
                                            </div>
                                            <span class="h-1 w-1 bg-slate-200 rounded-full"></span>
                                            <div class="flex items-center gap-1 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                                                <GraduationCap class="h-3 w-3" />
                                                {{ user.filiere }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6 text-center">
                                <span :class="['px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest border-2 inline-flex items-center gap-2', getRoleStyles(user.role)]">
                                    <Shield class="h-3 w-3" />
                                    {{ user.role }}
                                </span>
                            </td>
                            <td class="px-8 py-6 text-center">
                                <span :class="['px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest border-2 inline-flex items-center gap-2', getStatusStyles(user)]">
                                    <CheckCircle class="h-3 w-3" v-if="user.is_active && (!user.banned_until || new Date(user.banned_until) <= new Date())" />
                                    <Lock class="h-3 w-3" v-else />
                                    {{ getStatusLabel(user) }}
                                </span>
                            </td>
                            <td class="px-8 py-6 text-right">
                                <div class="flex items-center justify-end gap-2 text-black">
                                    <button 
                                        v-if="!user.is_active || (user.banned_until && new Date(user.banned_until) > new Date())"
                                        @click="activateUser(user.id)" 
                                        class="p-3 bg-green-50 text-green-600 rounded-xl hover:bg-green-600 hover:text-white border-2 border-green-100 transition-all active:scale-90" 
                                        title="Réactiver le compte"
                                    >
                                        <Unlock class="h-4 w-4" />
                                    </button>
                                    <button 
                                        v-else
                                        @click="suspendUser(user.id)" 
                                        class="p-3 bg-amber-50 text-amber-600 rounded-xl hover:bg-amber-500 hover:text-white border-2 border-amber-100 transition-all active:scale-90" 
                                        title="Suspendre l'accès"
                                    >
                                        <AlertTriangle class="h-4 w-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Add Member Modal -->
        <Modal :show="showAddModal" @close="showAddModal = false" max-width="xl">
            <div class="p-10">
                <div class="text-center mb-10">
                    <div class="p-5 bg-indigo-50 text-indigo-600 rounded-[2rem] inline-block mb-4 border-2 border-indigo-100">
                        <IdCard class="h-10 w-10" />
                    </div>
                    <h2 class="text-3xl font-black text-black uppercase tracking-tighter">Nouveau Membre</h2>
                    <p class="text-slate-500 text-sm font-bold">Pré-enregistrer un nouveau membre de votre établissement.</p>
                    <p class="text-slate-400 text-xs font-bold mt-2">Le membre créera son pseudo et mot de passe lors de sa première connexion.</p>
                </div>

                <form @submit.prevent="submit" class="space-y-6">
                    <div class="space-y-1">
                        <InputLabel for="email" value="Email Institutionnel" class="text-[10px] font-black uppercase tracking-widest ml-1 text-indigo-600" />
                        <TextInput
                            id="email"
                            type="email"
                            class="w-full px-6 py-4 bg-white border-2 border-slate-200 rounded-2xl focus:ring-0 focus:border-indigo-600 transition-all font-bold text-sm text-black"
                            v-model="form.email"
                            required
                        />
                        <InputError class="mt-2" :message="form.errors.email" />
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div class="space-y-1">
                            <InputLabel for="matricule" value="N° Matricule" class="text-[10px] font-black uppercase tracking-widest ml-1 text-indigo-600" />
                            <TextInput
                                id="matricule"
                                type="text"
                                class="w-full px-6 py-4 bg-white border-2 border-slate-200 rounded-2xl focus:ring-0 focus:border-indigo-600 transition-all font-bold text-sm text-black"
                                v-model="form.matricule"
                                required
                            />
                            <InputError class="mt-2" :message="form.errors.matricule" />
                        </div>

                        <div class="space-y-1">
                            <InputLabel for="filiere" value="Filière" class="text-[10px] font-black uppercase tracking-widest ml-1 text-indigo-600" />
                            <TextInput
                                id="filiere"
                                type="text"
                                class="w-full px-6 py-4 bg-white border-2 border-slate-200 rounded-2xl focus:ring-0 focus:border-indigo-600 transition-all font-bold text-sm text-black"
                                v-model="form.filiere"
                                required
                            />
                            <InputError class="mt-2" :message="form.errors.filiere" />
                        </div>
                    </div>

                    <div class="space-y-1">
                        <InputLabel for="lpi" value="LPI (Lieu de Provenance Institutionnel)" class="text-[10px] font-black uppercase tracking-widest ml-1 text-indigo-600" />
                        <TextInput
                            id="lpi"
                            type="text"
                            class="w-full px-6 py-4 bg-white border-2 border-slate-200 rounded-2xl focus:ring-0 focus:border-indigo-600 transition-all font-bold text-sm text-black"
                            v-model="form.lpi"
                            placeholder="Optionnel"
                        />
                        <InputError class="mt-2" :message="form.errors.lpi" />
                    </div>

                    <div class="pt-8">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="w-full py-5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-[2rem] font-black text-xs uppercase tracking-[0.2em] transition-all active:scale-95 shadow-xl shadow-indigo-600/20 flex items-center justify-center gap-3"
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
