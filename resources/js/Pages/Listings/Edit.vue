<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { Edit3, ArrowLeft, Save, AlertCircle, Info } from 'lucide-vue-next';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    listing: Object,
    types: Array,
});

const form = useForm({
    title: props.listing.title,
    description: props.listing.description,
    type: props.listing.type,
    price: props.listing.price,
});

const submit = () => {
    form.patch(route('listings.update', props.listing.id));
};
</script>

<template>
    <Head title="Modifier mon annonce" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-4">
                <Link :href="route('listings.my')" class="p-2 bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 hover:text-indigo-600 transition">
                    <ArrowLeft class="h-5 w-5" />
                </Link>
                <div class="flex items-center gap-3">
                    <Edit3 class="h-8 w-8 text-indigo-600" />
                    <h2 class="font-black text-2xl text-slate-800 dark:text-white uppercase tracking-tighter">
                        Modifier l'annonce
                    </h2>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                <!-- Info Alert -->
                <div class="mb-8 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 p-6 rounded-3xl flex gap-4 items-start">
                    <Info class="h-6 w-6 text-amber-600 shrink-0 mt-0.5" />
                    <div>
                        <h4 class="font-bold text-amber-800 dark:text-amber-400">Note de modération</h4>
                        <p class="text-sm text-amber-700 dark:text-amber-500 mt-1 leading-relaxed">
                            Toute modification sensible renverra automatiquement votre annonce en file d'attente pour validation par nos modérateurs.
                        </p>
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-800 p-8 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-xl">
                    <form @submit.prevent="submit" class="space-y-8">
                        <!-- Type de l'annonce -->
                        <div class="grid grid-cols-2 gap-4 p-2 bg-slate-50 dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-700">
                            <button 
                                v-for="type in types" 
                                :key="type"
                                type="button"
                                @click="form.type = type"
                                :class="[
                                    'py-3 px-4 rounded-xl font-black text-xs uppercase tracking-widest transition-all',
                                    form.type === type 
                                        ? 'bg-white dark:bg-slate-800 text-indigo-600 shadow-sm ring-2 ring-indigo-500/20' 
                                        : 'text-slate-400 hover:text-slate-600'
                                ]"
                            >
                                {{ type }}
                            </button>
                        </div>

                        <!-- Titre -->
                        <div>
                            <InputLabel for="title" value="Titre de l'annonce" class="text-slate-500 font-bold ml-1 mb-2" />
                            <TextInput
                                id="title"
                                type="text"
                                class="mt-1 block w-full bg-slate-50 border-transparent focus:bg-white focus:ring-indigo-500"
                                v-model="form.title"
                                required
                                placeholder="Ex: Mac Book Air M2 comme neuf"
                            />
                            <InputError class="mt-2" :message="form.errors.title" />
                        </div>

                        <!-- Prix -->
                        <div>
                            <InputLabel for="price" value="Prix (FCFA)" class="text-slate-500 font-bold ml-1 mb-2" />
                            <div class="relative">
                                <TextInput
                                    id="price"
                                    type="number"
                                    step="1"
                                    class="mt-1 block w-full bg-slate-50 border-transparent focus:bg-white focus:ring-indigo-500 pl-16"
                                    v-model="form.price"
                                    placeholder="0"
                                />
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 font-bold text-xs text-slate-400">FCFA</span>
                            </div>
                            <p class="mt-2 text-xs text-slate-400 italic">Laissez vide ou 0 pour un don.</p>
                            <InputError class="mt-2" :message="form.errors.price" />
                        </div>

                        <!-- Description -->
                        <div>
                            <InputLabel for="description" value="Description détaillée" class="text-slate-500 font-bold ml-1 mb-2" />
                            <textarea
                                id="description"
                                class="mt-1 block w-full bg-slate-50 border-transparent rounded-2xl p-4 text-sm focus:ring-indigo-500 focus:bg-white min-h-[200px]"
                                v-model="form.description"
                                required
                                placeholder="Décrivez votre article avec précision..."
                            ></textarea>
                            <InputError class="mt-2" :message="form.errors.description" />
                        </div>

                        <div class="pt-6 border-t border-slate-100 dark:border-slate-700 flex items-center justify-end gap-4">
                            <Link :href="route('listings.my')" class="text-sm font-bold text-slate-500 hover:text-slate-800 transition">
                                Annuler
                            </Link>
                            <button 
                                type="submit"
                                :disabled="form.processing"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white px-10 py-4 rounded-2xl font-black shadow-xl shadow-indigo-500/30 transition-all flex items-center gap-2 active:scale-95 disabled:opacity-50"
                            >
                                <Save class="h-5 w-5" />
                                Enregistrer les modifications
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
