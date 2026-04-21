<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { ref, onMounted, nextTick } from 'vue';
import { Send, ChevronLeft, MapPin } from 'lucide-vue-next';

const props = defineProps({
    conversation: Object,
});

const page = usePage();
const messagesContainer = ref(null);

const form = useForm({
    body: '',
});

const scrollToBottom = () => {
    if (messagesContainer.value) {
        messagesContainer.value.scrollTop = messagesContainer.value.scrollHeight;
    }
};

onMounted(() => {
    scrollToBottom();
});

const submit = () => {
    form.post(route('messages.store', props.conversation.id), {
        onSuccess: () => {
            form.reset();
            nextTick(() => scrollToBottom());
        },
    });
};

const getParticipant = () => {
    const authId = page.props.auth.user.id;
    return props.conversation.buyer_id === authId ? props.conversation.seller : props.conversation.buyer;
};
</script>

<template>
    <Head title="Discussion" />

    <AuthenticatedLayout>
        <div class="h-[calc(100vh-65px)] flex flex-col">
            <!-- Chat Header -->
            <div class="bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 p-4">
                <div class="max-w-5xl mx-auto flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <Link :href="route('conversations.index')" class="p-2 hover:bg-slate-50 dark:hover:bg-slate-900 rounded-xl transition">
                            <ChevronLeft class="h-6 w-6 text-slate-500" />
                        </Link>
                        
                        <div class="h-10 w-10 sm:h-12 sm:w-12 rounded-xl bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center text-indigo-600 dark:text-indigo-400 font-bold text-lg uppercase shrink-0">
                            {{ getParticipant().pseudo[0] }}
                        </div>
                        
                        <div>
                            <h3 class="font-bold text-slate-900 dark:text-white leading-tight uppercase tracking-tight">
                                {{ getParticipant().pseudo }}
                            </h3>
                            <p class="text-xs text-slate-500 flex items-center gap-1">
                                <MapPin class="h-3 w-3" />
                                {{ getParticipant().filiere }}
                            </p>
                        </div>
                    </div>

                    <div class="hidden sm:block">
                        <Link :href="route('listings.show', conversation.listing.id)" class="px-4 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-400 hover:border-indigo-500 transition">
                            Voir l'annonce
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Messages Area -->
            <div class="flex-grow overflow-y-auto bg-slate-50 dark:bg-slate-900 p-4" ref="messagesContainer">
                <div class="max-w-5xl mx-auto space-y-6">
                    <div class="text-center py-8">
                        <div class="inline-block px-4 py-2 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm">
                            <span class="text-xs font-bold text-slate-500 uppercase tracking-widest">Discussion sur</span>
                            <h4 class="text-sm font-black text-indigo-600 py-1">{{ conversation.listing.title }}</h4>
                        </div>
                    </div>

                    <div 
                        v-for="message in conversation.messages" 
                        :key="message.id"
                        :class="[
                            'flex w-full',
                            message.sender_id === $page.props.auth.user.id ? 'justify-end' : 'justify-start'
                        ]"
                    >
                        <div 
                            :class="[
                                'max-w-[80%] sm:max-w-[60%] p-4 rounded-2xl shadow-sm text-sm',
                                message.sender_id === $page.props.auth.user.id 
                                    ? 'bg-indigo-600 text-white rounded-br-none' 
                                    : 'bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 border border-slate-100 dark:border-slate-700 rounded-bl-none'
                            ]"
                        >
                            <p class="leading-relaxed whitespace-pre-wrap">{{ message.body }}</p>
                            <div class="mt-2 text-[10px] opacity-60 text-right">
                                {{ new Intl.DateTimeFormat('fr-FR', { hour: '2-digit', minute: '2-digit' }).format(new Date(message.created_at)) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Input Area -->
            <div class="bg-white dark:bg-slate-800 border-t border-slate-200 dark:border-slate-700 p-4">
                <div class="max-w-5xl mx-auto">
                    <form @submit.prevent="submit" class="flex items-end gap-3">
                        <div class="flex-grow">
                            <textarea 
                                v-model="form.body"
                                @keydown.enter.prevent="!form.processing && submit()"
                                placeholder="Écrivez votre message..."
                                rows="1"
                                class="w-full bg-slate-50 dark:bg-slate-900 text-slate-900 dark:text-white border-slate-200 dark:border-slate-700 focus:ring-indigo-500 focus:border-indigo-500 rounded-2xl py-3 px-4 text-sm transition-all resize-none"
                            ></textarea>
                        </div>
                        <button 
                            type="submit"
                            :disabled="form.processing || !form.body.trim()"
                            class="p-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl disabled:opacity-50 disabled:cursor-not-allowed transition shadow-lg shadow-indigo-500/20"
                        >
                            <Send class="h-5 w-5" />
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
