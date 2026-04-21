<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Shield, User, Mail, Lock, School } from 'lucide-vue-next';

const form = useForm({
    first_name: '',
    last_name: '',
    pseudo: '',
    email: '',
    school: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register.moderator'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Inscription Modérateur" />

        <div class="mb-10 text-center">
            <div class="inline-flex items-center justify-center p-4 bg-violet-50 text-violet-900 rounded-[2rem] mb-6">
                <Shield class="h-10 w-10" />
            </div>
            <h2 class="text-4xl font-black text-black uppercase tracking-tighter mb-2">Espace Modérateur</h2>
            <p class="text-slate-500 text-sm font-bold">Créez votre compte de gestion d'école.</p>
        </div>

        <form @submit.prevent="submit" class="space-y-6">
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <InputLabel for="first_name" value="Prénom" class="text-[10px] font-black uppercase tracking-widest ml-1 text-slate-400" />
                    <div class="relative">
                        <User class="absolute left-4 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-300" />
                        <TextInput
                            id="first_name"
                            type="text"
                            class="block w-full pl-12 pr-4 py-4 bg-slate-50 border-transparent rounded-2xl focus:bg-white focus:ring-4 focus:ring-violet-500/10 focus:border-violet-900 transition-all font-bold text-sm"
                            v-model="form.first_name"
                            required
                            autofocus
                        />
                    </div>
                    <InputError class="mt-2" :message="form.errors.first_name" />
                </div>

                <div class="space-y-1">
                    <InputLabel for="last_name" value="Nom" class="text-[10px] font-black uppercase tracking-widest ml-1 text-slate-400" />
                    <TextInput
                        id="last_name"
                        type="text"
                        class="block w-full px-4 py-4 bg-slate-50 border-transparent rounded-2xl focus:bg-white focus:ring-4 focus:ring-violet-500/10 focus:border-violet-900 transition-all font-bold text-sm"
                        v-model="form.last_name"
                        required
                    />
                    <InputError class="mt-2" :message="form.errors.last_name" />
                </div>
            </div>

            <div class="space-y-1">
                <InputLabel for="pseudo" value="Pseudo Public" class="text-[10px] font-black uppercase tracking-widest ml-1 text-slate-400" />
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 font-black text-violet-900">@</span>
                    <TextInput
                        id="pseudo"
                        type="text"
                        class="block w-full pl-12 pr-4 py-4 bg-slate-50 border-transparent rounded-2xl focus:bg-white focus:ring-4 focus:ring-violet-500/10 focus:border-violet-900 transition-all font-black text-sm"
                        v-model="form.pseudo"
                        required
                        placeholder="john_doe"
                    />
                </div>
                <InputError class="mt-2" :message="form.errors.pseudo" />
            </div>

            <div class="space-y-1">
                <InputLabel for="email" value="Email Professionnel / École" class="text-[10px] font-black uppercase tracking-widest ml-1 text-slate-400" />
                <div class="relative">
                    <Mail class="absolute left-4 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-300" />
                    <TextInput
                        id="email"
                        type="email"
                        class="block w-full pl-12 pr-4 py-4 bg-slate-50 border-transparent rounded-2xl focus:bg-white focus:ring-4 focus:ring-violet-500/10 focus:border-violet-900 transition-all font-bold text-sm"
                        v-model="form.email"
                        required
                    />
                </div>
                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div class="space-y-1">
                <InputLabel for="school" value="École / Université" class="text-[10px] font-black uppercase tracking-widest ml-1 text-slate-400" />
                <div class="relative">
                    <School class="absolute left-4 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-300" />
                    <TextInput
                        id="school"
                        type="text"
                        class="block w-full pl-12 pr-4 py-4 bg-slate-50 border-transparent rounded-2xl focus:bg-white focus:ring-4 focus:ring-violet-500/10 focus:border-violet-900 transition-all font-bold text-sm"
                        v-model="form.school"
                        required
                        placeholder="Ex: ESATIC, Polytech..."
                    />
                </div>
                <InputError class="mt-2" :message="form.errors.school" />
            </div>

            <div class="space-y-1">
                <InputLabel for="password" value="Mot de passe" class="text-[10px] font-black uppercase tracking-widest ml-1 text-slate-400" />
                <div class="relative">
                    <Lock class="absolute left-4 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-300" />
                    <TextInput
                        id="password"
                        type="password"
                        class="block w-full pl-12 pr-4 py-4 bg-slate-50 border-transparent rounded-2xl focus:bg-white focus:ring-4 focus:ring-violet-500/10 focus:border-violet-900 transition-all font-bold text-sm"
                        v-model="form.password"
                        required
                        autocomplete="new-password"
                    />
                </div>
                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div class="space-y-1">
                <InputLabel for="password_confirmation" value="Confirmer le mot de passe" class="text-[10px] font-black uppercase tracking-widest ml-1 text-slate-400" />
                <TextInput
                    id="password_confirmation"
                    type="password"
                    class="block w-full px-4 py-4 bg-slate-50 border-transparent rounded-2xl focus:bg-white focus:ring-4 focus:ring-violet-500/10 focus:border-violet-900 transition-all font-bold text-sm"
                    v-model="form.password_confirmation"
                    required
                    autocomplete="new-password"
                />
                <InputError class="mt-2" :message="form.errors.password_confirmation" />
            </div>

            <div class="pt-4">
                <PrimaryButton 
                    class="w-full justify-center py-5 rounded-2xl bg-violet-900 hover:bg-violet-950 text-white font-black text-xs uppercase tracking-[0.2em] shadow-xl shadow-violet-900/20 active:scale-95 transition-all"
                    :class="{ 'opacity-25': form.processing }" 
                    :disabled="form.processing"
                >
                    Créer mon compte modérateur
                </PrimaryButton>
            </div>

            <div class="text-center pt-6">
                <Link
                    :href="route('login')"
                    class="text-[10px] font-black text-slate-400 uppercase tracking-widest hover:text-violet-900 transition-colors"
                >
                    Déjà inscrit ? Connectez-vous
                </Link>
            </div>
        </form>
    </GuestLayout>
</template>
