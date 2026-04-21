<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import TextArea from '@/Components/TextArea.vue';
import { Camera, X, Image as ImageIcon, Info, ChevronDown, ChevronLeft, AlertTriangle } from 'lucide-vue-next';

const props = defineProps({
    types: Array,
});

const form = useForm({
    title: '',
    description: '',
    type: 'vente',
    price: '',
    photos: [],
    ignore_duplicate: false,
});

const photoPreviews = ref([]);

const handlePhotoUpload = (e) => {
    const files = Array.from(e.target.files);
    if (form.photos.length + files.length > 3) {
        alert('Maximum 3 photos autorisées.');
        return;
    }

    files.forEach(file => {
        if (file.size > 1024 * 1024) {
            alert('Chaque photo doit faire moins de 1 Mo.');
            return;
        }
        form.photos.push(file);
        const reader = new FileReader();
        reader.onload = (e) => {
            photoPreviews.value.push(e.target.result);
        };
        reader.readAsDataURL(file);
    });
};

const removePhoto = (index) => {
    form.photos.splice(index, 1);
    photoPreviews.value.splice(index, 1);
};

const submit = () => {
    form.post(route('listings.store'), {
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <Head title="Publier une annonce" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center gap-4">
                <Link :href="route('listings.index')" class="p-2 rounded-xl bg-white dark:bg-slate-800 shadow-sm border border-slate-200 dark:border-slate-700 text-slate-500 hover:text-indigo-600 transition">
                    <ChevronLeft class="h-5 w-5" />
                </Link>
                <h2 class="font-black text-3xl text-slate-800 dark:text-white uppercase tracking-tighter">
                    Nouvelle <span class="text-indigo-600">Annonce</span>
                </h2>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <!-- Duplicate Alert -->
                <div v-if="form.errors.title && form.errors.title.includes('similaire')" class="mb-6 p-6 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-3xl flex flex-col md:flex-row items-center gap-6 shadow-lg">
                    <div class="p-3 bg-amber-100 dark:bg-amber-900/40 rounded-2xl text-amber-600">
                        <AlertTriangle class="h-8 w-8" />
                    </div>
                    <div class="flex-grow">
                        <h4 class="font-bold text-amber-900 dark:text-amber-200">Attention Doublon !</h4>
                        <p class="text-sm text-amber-700 dark:text-amber-300">{{ form.errors.title }}</p>
                    </div>
                    <label class="flex items-center gap-3 cursor-pointer bg-white dark:bg-slate-800 px-4 py-2 rounded-xl border border-amber-200 shadow-sm">
                        <input type="checkbox" v-model="form.ignore_duplicate" class="rounded border-amber-300 text-amber-600 focus:ring-amber-500" />
                        <span class="text-sm font-bold text-amber-900 dark:text-amber-200">Publier quand même</span>
                    </label>
                </div>

                <form @submit.prevent="submit" class="bg-white dark:bg-slate-800 shadow-2xl sm:rounded-[2.5rem] border border-slate-200 dark:border-slate-700 overflow-hidden">
                    <div class="p-8 md:p-12">
                        <!-- Step 1: Photos -->
                        <div class="mb-12">
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-xl font-bold text-slate-900 dark:text-white flex items-center gap-2">
                                    <Camera class="h-6 w-6 text-indigo-500" />
                                    Galerie Photo
                                </h3>
                                <span class="text-xs font-bold px-3 py-1 bg-slate-100 dark:bg-slate-700 text-slate-500 rounded-full">
                                    {{ photoPreviews.length }} / 3
                                </span>
                            </div>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                                <div v-for="(preview, index) in photoPreviews" :key="index" class="relative aspect-[4/3] rounded-3xl overflow-hidden border-2 border-slate-100 dark:border-slate-700 group shadow-md">
                                    <img :src="preview" class="w-full h-full object-cover" />
                                    <button 
                                        @click.prevent="removePhoto(index)" 
                                        class="absolute top-3 right-3 p-2 bg-white/90 dark:bg-slate-800/90 rounded-xl shadow-lg text-red-500 opacity-0 group-hover:opacity-100 transition-all hover:scale-110 active:scale-95"
                                    >
                                        <X class="h-5 w-5" />
                                    </button>
                                </div>
                                
                                <label v-if="photoPreviews.length < 3" class="aspect-[4/3] flex flex-col items-center justify-center border-4 border-dashed border-slate-100 dark:border-slate-700 rounded-3xl cursor-pointer hover:border-indigo-500 hover:bg-indigo-50/30 dark:hover:bg-indigo-900/10 transition-all group">
                                    <div class="p-4 bg-slate-50 dark:bg-slate-900 rounded-2xl group-hover:bg-white dark:group-hover:bg-slate-800 transition-colors mb-4">
                                        <ImageIcon class="h-8 w-8 text-slate-400 group-hover:text-indigo-500 transition-colors" />
                                    </div>
                                    <span class="text-sm font-bold text-slate-500 group-hover:text-indigo-600 transition-colors">Ajouter une photo</span>
                                    <span class="text-[10px] text-slate-400 mt-1">JPEG, PNG • Max 1 Mo</span>
                                    <input type="file" @change="handlePhotoUpload" multiple accept="image/*" class="hidden" />
                                </label>
                            </div>
                            <InputError class="mt-4" :message="form.errors.photos" />
                        </div>

                        <!-- Step 2: Information -->
                        <div class="space-y-8">
                            <div>
                                <InputLabel for="title" value="Titre de l'annonce" class="text-base font-bold mb-2" />
                                <TextInput
                                    id="title"
                                    v-model="form.title"
                                    type="text"
                                    class="w-full h-14 rounded-2xl border-slate-200 focus:ring-4 focus:ring-indigo-500/10 transition-all"
                                    placeholder="Ex: Bureau en bois massif très bon état"
                                    required
                                />
                                <div class="mt-2 flex justify-between px-2">
                                    <p class="text-[11px] font-medium text-slate-500 uppercase tracking-wider">Un titre clair attire plus de monde.</p>
                                    <p :class="['text-xs font-bold', form.title.length > 120 ? 'text-red-500' : 'text-slate-400']">{{ form.title.length }}/120</p>
                                </div>
                                <InputError class="mt-2" :message="form.errors.title" />
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div>
                                    <InputLabel for="type" value="Type de transaction" class="text-base font-bold mb-2" />
                                    <div class="relative">
                                        <select 
                                            id="type"
                                            v-model="form.type"
                                            class="w-full h-14 rounded-2xl border-slate-200 dark:border-slate-700 dark:bg-slate-900 dark:text-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all font-bold appearance-none bg-none px-6"
                                        >
                                            <option value="vente">💰 Vente</option>
                                            <option value="don">🎁 Don</option>
                                            <option value="echange">🔄 Troc (Échange)</option>
                                        </select>
                                        <ChevronDown class="absolute right-6 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-400 pointer-events-none" />
                                    </div>
                                    <InputError class="mt-2" :message="form.errors.type" />
                                </div>

                                <div v-if="form.type === 'vente'">
                                    <InputLabel for="price" value="Prix (FCFA)" class="text-base font-bold mb-2" />
                                    <div class="relative">
                                        <TextInput
                                            id="price"
                                            v-model="form.price"
                                            type="number"
                                            step="1"
                                            class="w-full h-14 rounded-2xl border-slate-200 pl-20 font-black text-lg"
                                            placeholder="0"
                                        />
                                        <span class="absolute left-4 top-1/2 -translate-y-1/2 font-black text-xs text-slate-400 whitespace-nowrap">FCFA</span>
                                    </div>
                                    <InputError class="mt-2" :message="form.errors.price" />
                                </div>
                                <div v-else class="flex flex-col justify-center">
                                    <div class="p-4 bg-indigo-50 dark:bg-indigo-900/20 rounded-2xl border border-indigo-100 dark:border-indigo-800 text-center">
                                        <p class="text-sm font-bold text-indigo-700 dark:text-indigo-300">
                                            {{ form.type === 'don' ? 'Annonce gratuite (Don)' : 'Proposez un échange équitable' }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <InputLabel for="description" value="Description détaillée" class="text-base font-bold mb-2" />
                                <textarea
                                    id="description"
                                    v-model="form.description"
                                    rows="6"
                                    class="w-full rounded-[2rem] border-slate-200 dark:border-slate-700 dark:bg-slate-900 dark:text-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all p-6 text-slate-600 dark:text-slate-400 placeholder:text-slate-300"
                                    placeholder="Décrivez l'état de l'objet, ses dimensions, etc."
                                ></textarea>
                                <InputError class="mt-2" :message="form.errors.description" />
                            </div>
                        </div>

                        <div class="mt-12 pt-10 border-t border-slate-100 dark:border-slate-700 flex flex-col md:flex-row items-center justify-between gap-6">
                            <div class="flex items-center gap-3 p-4 bg-amber-50 dark:bg-amber-900/10 rounded-2xl border border-amber-100 dark:border-amber-900">
                                <Info class="h-5 w-5 text-amber-500 shrink-0" />
                                <p class="text-[11px] font-bold text-amber-700 dark:text-amber-400 leading-relaxed max-w-[280px]">
                                    Votre annonce sera examinée par un modérateur avant d'être visible par la communauté.
                                </p>
                            </div>
                            
                            <div class="flex items-center gap-4 w-full md:w-auto">
                                <Link :href="route('listings.index')" class="flex-1 md:flex-none px-8 py-4 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-600 dark:text-slate-400 font-bold hover:bg-slate-50 transition">
                                    Annuler
                                </Link>
                                <PrimaryButton
                                    class="flex-1 md:flex-none bg-indigo-600 hover:bg-indigo-700 h-14 px-10 rounded-2xl shadow-xl shadow-indigo-500/30 text-base font-black transition-transform active:scale-95"
                                    :class="{ 'opacity-25': form.processing }"
                                    :disabled="form.processing"
                                >
                                    Publier l'annonce
                                </PrimaryButton>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
