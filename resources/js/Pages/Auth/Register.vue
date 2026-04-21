<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    student: Object,
});

const form = useForm({
    pseudo: '',
    email: props.student?.email || '',
    matricule: props.student?.matricule || '',
    first_name: props.student?.first_name || '',
    last_name: props.student?.last_name || '',
    filiere: props.student?.filiere || '',
    role: 'membre',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Création de compte" />

        <div class="mb-6 text-center">
            <h2 class="text-2xl font-bold text-slate-800 dark:text-white uppercase tracking-tighter">Finaliser mon compte</h2>
            <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">
                Bienvenue <span class="font-bold text-indigo-600">{{ form.first_name }}</span> ! Complétez vos informations pour commencer.
            </p>
        </div>

        <form @submit.prevent="submit">
            <!-- Informations en lecture seule -->
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <InputLabel for="first_name" value="Prénom" />
                    <TextInput
                        id="first_name"
                        type="text"
                        class="mt-1 block w-full bg-slate-50 dark:bg-slate-900 opacity-75 cursor-not-allowed border-dashed"
                        v-model="form.first_name"
                        readonly
                    />
                </div>
                <div>
                    <InputLabel for="last_name" value="Nom" />
                    <TextInput
                        id="last_name"
                        type="text"
                        class="mt-1 block w-full bg-slate-50 dark:bg-slate-900 opacity-75 cursor-not-allowed border-dashed"
                        v-model="form.last_name"
                        readonly
                    />
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <InputLabel for="email" value="Email" />
                    <TextInput
                        id="email"
                        type="email"
                        class="mt-1 block w-full bg-slate-50 dark:bg-slate-900 opacity-75 cursor-not-allowed border-dashed"
                        v-model="form.email"
                        readonly
                    />
                </div>
                <div>
                    <InputLabel for="filiere" value="Filière" />
                    <TextInput
                        id="filiere"
                        type="text"
                        class="mt-1 block w-full bg-slate-50 dark:bg-slate-900 opacity-75 cursor-not-allowed border-dashed"
                        v-model="form.filiere"
                        readonly
                    />
                </div>
            </div>

            <hr class="my-6 border-slate-200 dark:border-slate-700" />

            <!-- Choix du Rôle -->
            <div class="mb-6">
                <InputLabel value="Je m'inscris en tant que :" class="mb-3" />
                <div class="grid grid-cols-2 gap-4">
                    <label 
                        class="relative flex cursor-pointer rounded-2xl border bg-white dark:bg-slate-800 p-4 shadow-sm focus:outline-none transition-all"
                        :class="form.role === 'membre' ? 'border-indigo-600 ring-2 ring-indigo-500 bg-indigo-50/50 dark:bg-indigo-900/20' : 'border-slate-200 dark:border-slate-700'"
                    >
                        <input type="radio" v-model="form.role" value="membre" class="sr-only" />
                        <div class="flex flex-col">
                            <span class="block text-sm font-bold text-slate-900 dark:text-white">🛒 Membre</span>
                            <span class="mt-1 flex items-center text-xs text-slate-500">
                                Vendre et acheter des produits
                            </span>
                        </div>
                    </label>

                    <label 
                        class="relative flex cursor-pointer rounded-2xl border bg-white dark:bg-slate-800 p-4 shadow-sm focus:outline-none transition-all"
                        :class="form.role === 'moderateur' ? 'border-indigo-600 ring-2 ring-indigo-500 bg-indigo-50/50 dark:bg-indigo-900/20' : 'border-slate-200 dark:border-slate-700'"
                    >
                        <input type="radio" v-model="form.role" value="moderateur" class="sr-only" />
                        <div class="flex flex-col">
                            <span class="block text-sm font-bold text-slate-900 dark:text-white">🛡️ Modérateur</span>
                            <span class="mt-1 flex items-center text-xs text-slate-500">
                                Valider les annonces et gérer le campus
                            </span>
                        </div>
                    </label>
                </div>
                <InputError class="mt-2" :message="form.errors.role" />
            </div>

            <div>
                <InputLabel for="pseudo" value="Pseudo (public)" />
                <TextInput
                    id="pseudo"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.pseudo"
                    required
                    autofocus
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
                        type="password"
                        class="mt-1 block w-full"
                        v-model="form.password"
                        required
                        autocomplete="new-password"
                    />
                    <InputError class="mt-2" :message="form.errors.password" />
                </div>
                <div>
                    <InputLabel for="password_confirmation" value="Confirmation" />
                    <TextInput
                        id="password_confirmation"
                        type="password"
                        class="mt-1 block w-full"
                        v-model="form.password_confirmation"
                        required
                        autocomplete="new-password"
                    />
                </div>
            </div>

            <div class="mt-8 flex items-center justify-between">
                <Link
                    :href="route('login')"
                    class="text-sm text-slate-600 dark:text-slate-400 underline hover:text-slate-900 dark:hover:text-slate-100 font-medium"
                >
                    Déjà un compte ?
                </Link>

                <PrimaryButton
                    class="ms-4 bg-indigo-600 hover:bg-indigo-700 h-12 px-8 rounded-2xl shadow-lg shadow-indigo-500/20"
                    :class="{ 'opacity-25': form.processing }"
                    :disabled="form.processing"
                >
                    Créer mon compte
                </PrimaryButton>
            </div>
        </form>
    </GuestLayout>
</template>


