<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import { Head } from '@inertiajs/vue3';
import { UserCircle, ShieldLock, AlertTriangle } from 'lucide-vue-next';

defineProps({
    mustVerifyEmail: Boolean,
    status: String,
});
</script>

<template>
    <Head title="Mon Profil" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-3">
                <UserCircle class="h-8 w-8 text-indigo-600" />
                <h2 class="font-black text-2xl text-slate-800 dark:text-white uppercase tracking-tighter">
                    Paramètres du Compte
                </h2>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-12">
                <!-- Profile Information -->
                <div class="p-8 sm:p-12 bg-white dark:bg-slate-800 shadow-xl rounded-3xl border border-slate-200 dark:border-slate-700 relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-8 opacity-5">
                       <UserCircle class="h-32 w-32" />
                    </div>
                    <div class="max-w-xl">
                        <UpdateProfileInformationForm
                            :must-verify-email="mustVerifyEmail"
                            :status="status"
                            class="max-w-xl"
                        />
                    </div>
                </div>

                <!-- Update Password -->
                <div class="p-8 sm:p-12 bg-white dark:bg-slate-800 shadow-xl rounded-3xl border border-slate-200 dark:border-slate-700 relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-8 opacity-5">
                       <ShieldLock class="h-32 w-32" />
                    </div>
                    <div class="max-w-xl">
                        <UpdatePasswordForm class="max-w-xl" />
                    </div>
                </div>

                <!-- Delete User -->
                <div class="p-8 sm:p-12 bg-red-50 dark:bg-red-950/20 border border-red-200 dark:border-red-900/50 shadow-xl rounded-3xl relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-8 opacity-5">
                       <AlertTriangle class="h-32 w-32 text-red-600" />
                    </div>
                    <div class="max-w-xl">
                        <DeleteUserForm class="max-w-xl" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
