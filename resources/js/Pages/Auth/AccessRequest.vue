<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref, watch, computed } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';

const props = defineProps({
    status: String,
    student: Object,
});

const isVerified = computed(() => !!props.student);

const form = useForm({
    email: props.student?.email || '',
    matricule: props.student?.matricule || '',
    pseudo: '',
    role: 'membre',
    password: '',
    password_confirmation: '',
    // Champs informatifs
    first_name: props.student?.first_name || '',
    last_name: props.student?.last_name || '',
    filiere: props.student?.filiere || '',
});

// Mettre à jour le formulaire quand l'étudiant est reçu
watch(() => props.student, (newStudent) => {
    if (newStudent) {
        form.email = newStudent.email;
        form.matricule = newStudent.matricule;
        form.first_name = newStudent.first_name;
        form.last_name = newStudent.last_name;
        form.filiere = newStudent.filiere;
    }
}, { immediate: true });

const submit = () => {
    if (!isVerified.value) {
        form.post(route('access-request'), {
            preserveScroll: true,
            onSuccess: () => {
                // Le composant sera re-rendu avec le prop student
            }
        });
    } else {
        form.post(route('register'), {
            onFinish: () => form.reset('password', 'password_confirmation'),
        });
    }
};
</script>

<template>
    <Head :title="isVerified ? 'Créer mon compte' : 'Demande d\'accès'" />

    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-slate-50 dark:bg-slate-900">
        <div>
            <Link href="/">
                <ApplicationLogo class="w-20 h-20 fill-current text-slate-500" />
            </Link>
        </div>

        <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white dark:bg-slate-800 shadow-xl border border-slate-200 dark:border-slate-700 overflow-hidden sm:rounded-2xl">
            <div class="mb-6 text-center">
                <h2 class="text-2xl font-bold text-slate-800 dark:text-white uppercase tracking-tighter">
                    {{ isVerified ? 'Finaliser mon compte' : 'Demande d\'accès' }}
                </h2>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">
                    <template v-if="!isVerified">
                        Saisissez vos informations institutionnelles pour vérifier votre accès.
                    </template>
                    <template v-else>
                        Bienvenue <span class="font-bold text-indigo-600">{{ form.first_name }}</span> ! Complétez vos informations pour commencer.
                    </template>
                </p>
            </div>

            <form @submit.prevent="submit">
                <!-- ÉTAPE 1 : VÉRIFICATION (Toujours visible mais readonly si vérifié) -->
                <div :class="{ 'opacity-60 pointer-events-none': isVerified }">
                    <div>
                        <InputLabel for="email" value="E-mail institutionnel" />
                        <TextInput
                            id="email"
                            v-model="form.email"
                            type="email"
                            class="mt-1 block w-full"
                            :class="{ 'bg-slate-50 dark:bg-slate-900 border-dashed': isVerified }"
                            required
                            :readonly="isVerified"
                            autofocus
                            placeholder="nom.prenom@ecole.fr"
                        />
                        <InputError class="mt-2" :message="form.errors.email" />
                    </div>

                    <div class="mt-4">
                        <InputLabel for="matricule" value="Numéro étudiant" />
                        <TextInput
                            id="matricule"
                            v-model="form.matricule"
                            type="text"
                            class="mt-1 block w-full"
                            :class="{ 'bg-slate-50 dark:bg-slate-900 border-dashed': isVerified }"
                            required
                            :readonly="isVerified"
                            placeholder="Ex: 2024XYZ"
                        />
                        <InputError class="mt-2" :message="form.errors.matricule" />
                    </div>
                </div>

                <!-- ÉTAPE 2 : INFORMATIONS COMPLÉMENTAIRES (Visible seulement si vérifié) -->
                <div v-if="isVerified" class="mt-6 pt-6 border-t border-slate-200 dark:border-slate-700 animate-in fade-in slide-in-from-top-4 duration-500">

                    <!-- Affichage de la filière en lecture seule -->
                    <div class="mb-4">
                        <InputLabel value="Filière" />
                        <div class="mt-1 px-3 py-2 bg-slate-50 dark:bg-slate-900 rounded-md border border-slate-200 dark:border-slate-700 text-sm text-slate-700 dark:text-slate-300 italic">
                            {{ form.filiere }}
                        </div>
                    </div>

                    <div>
                        <InputLabel for="pseudo" value="Pseudo (public)" />
                        <TextInput
                            id="pseudo"
                            v-model="form.pseudo"
                            type="text"
                            class="mt-1 block w-full"
                            required
                            autocomplete="nickname"
                            placeholder="Ex: StudentMaster"
                        />
                        <InputError class="mt-2" :message="form.errors.pseudo" />
                    </div>

                    <div class="grid grid-cols-2 gap-4 mt-4">
                        <div>
                            <InputLabel for="password" value="Mot de passe" />
                            <TextInput
                                id="password"
                                v-model="form.password"
                                type="password"
                                class="mt-1 block w-full"
                                required
                                autocomplete="new-password"
                            />
                            <InputError class="mt-2" :message="form.errors.password" />
                        </div>
                        <div>
                            <InputLabel for="password_confirmation" value="Confirmation" />
                            <TextInput
                                id="password_confirmation"
                                v-model="form.password_confirmation"
                                type="password"
                                class="mt-1 block w-full"
                                required
                                autocomplete="new-password"
                            />
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end mt-8">
                    <Link
                        v-if="!isVerified"
                        :href="route('login')"
                        class="underline text-sm text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-slate-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                    >
                        Déjà un compte ?
                    </Link>

                    <button
                        v-else
                        type="button"
                        @click="router.visit(route('access-request'), { preserveScroll: false })"
                        class="text-sm text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-slate-100 mr-auto"
                    >
                        ← Retour
                    </button>

                    <PrimaryButton
                        class="ms-4 bg-violet-900 hover:bg-violet-950 active:bg-violet-950 transition duration-300"
                        :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing"
                    >
                        {{ isVerified ? 'Créer mon compte' : 'Demander l\'accès' }}
                    </PrimaryButton>
                </div>
            </form>
        </div>
    </div>
</template>
