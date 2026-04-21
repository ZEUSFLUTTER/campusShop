<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Package, Shirt, BookOpen, Laptop, Library, MoreHorizontal } from 'lucide-vue-next';

const props = defineProps({
    preferences: Object,
    categories: Array,
    filieres: Array,
    is_first_login: Boolean,
});

const getIcon = (iconName) => {
    switch (iconName) {
        case 'Package': return Package;
        case 'Shirt': return Shirt;
        case 'BookOpen': return BookOpen;
        case 'Laptop': return Laptop;
        case 'Library': return Library;
        default: return MoreHorizontal;
    }
};

const form = useForm({
    categories: props.preferences.categories || [],
    filiere: props.preferences.filiere || '',
});


const toggleCategory = (id) => {
    const index = form.categories.indexOf(id);
    if (index > -1) {
        form.categories.splice(index, 1);
    } else {
        form.categories.push(id);
    }
};

const submit = () => {
    form.post(route('preferences.update'));
};
</script>

<template>
    <Head title="Mes Préférences" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="font-black text-2xl text-slate-800 dark:text-white uppercase tracking-tighter">
                    Personnaliser mon <span class="text-indigo-600">Expérience</span>
                </h2>
                <Link v-if="is_first_login" :href="route('listings.index')" class="text-sm font-bold text-slate-500 hover:text-indigo-600 transition">
                    Passer cette étape
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-slate-800 overflow-hidden shadow-2xl sm:rounded-3xl border border-slate-200 dark:border-slate-700">
                    <div class="p-8 md:p-12">
                        <div class="mb-12">
                            <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2 italic underline decoration-indigo-500 underline-offset-8">Qu'est-ce qui vous intéresse ?</h3>
                            <p class="text-slate-600 dark:text-slate-400 text-sm mt-4 mb-8">
                                Sélectionnez les catégories que vous souhaitez voir en priorité dans votre fil d'actualité.
                            </p>

                            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                <div 
                                    v-for="cat in categories" 
                                    :key="cat.id"
                                    @click="toggleCategory(cat.id)"
                                    :class="[
                                        'p-6 rounded-2xl border-2 transition-all duration-300 cursor-pointer flex flex-col items-center gap-3 group',
                                        form.categories.includes(cat.id)
                                            ? 'border-indigo-600 bg-indigo-50 dark:bg-indigo-900/20 text-indigo-700 dark:text-indigo-300 shadow-lg shadow-indigo-500/10'
                                            : 'border-slate-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:border-indigo-300 dark:hover:border-indigo-800'
                                    ]"
                                >
                                    <div :class="['p-3 rounded-xl transition-colors', form.categories.includes(cat.id) ? 'bg-indigo-600 text-white' : 'bg-white dark:bg-slate-800 group-hover:bg-indigo-100 dark:group-hover:bg-indigo-900/40']">
                                        <component :is="getIcon(cat.icon)" class="h-6 w-6" />
                                    </div>

                                    <span class="font-bold text-sm tracking-tight capitalize">{{ cat.name }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-slate-100 dark:border-slate-700 pt-12">
                            <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2 italic underline decoration-indigo-500 underline-offset-8">Confirmer votre filière</h3>
                            <p class="text-slate-600 dark:text-slate-400 text-sm mt-4 mb-8">
                                Votre filière nous aide à filtrer les annonces spécifiques à vos cours.
                            </p>

                            <div class="flex flex-wrap gap-3">
                                <label 
                                    v-for="f in filieres" 
                                    :key="f"
                                    class="cursor-pointer"
                                >
                                    <input type="radio" v-model="form.filiere" :value="f" class="sr-only" />
                                    <div 
                                        :class="[
                                            'px-6 py-3 rounded-xl font-bold text-sm transition-all',
                                            form.filiere === f 
                                                ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/20' 
                                                : 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-600'
                                        ]"
                                    >
                                        {{ f }}
                                    </div>
                                </label>
                            </div>
                            <InputError class="mt-2" :message="form.errors.filiere" />
                        </div>

                        <div class="mt-16 flex items-center justify-between">
                            <p class="text-xs text-slate-400 max-w-sm">
                                Vous pourrez modifier ces paramètres à tout moment depuis votre profil.
                            </p>
                            <PrimaryButton
                                @click="submit"
                                class="bg-indigo-600 hover:bg-indigo-700 px-10 py-4 rounded-2xl shadow-xl shadow-indigo-500/30 text-base font-black transition-transform active:scale-95"
                                :class="{ 'opacity-25': form.processing }"
                                :disabled="form.processing"
                            >
                                Commencer l'aventure 🚀
                            </PrimaryButton>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

