<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { MessageSquare, User, Clock, ChevronRight } from 'lucide-vue-next';

const props = defineProps({
    conversations: Array,
});

const page = usePage();

const getParticipant = (conversation) => {
    const authId = page.props.auth.user.id;
    return conversation.buyer_id === authId ? conversation.seller : conversation.buyer;
};

const formatDate = (date) => {
    return new Intl.DateTimeFormat('fr-FR', { day: '2-digit', month: 'short' }).format(new Date(date));
};
</script>

<template>
    <Head title="Mes Messages" />

    <AuthenticatedLayout>
        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div v-if="conversations.length === 0" class="text-center py-20 bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-sm">
                    <MessageSquare class="mx-auto h-12 w-12 text-slate-300 mb-4" />
                    <h3 class="text-lg font-medium text-slate-900 dark:text-white">Aucun message</h3>
                    <p class="mt-1 text-slate-500">Commencez à discuter avec les vendeurs pour acheter des objets !</p>
                    <Link :href="route('listings.index')" class="mt-6 inline-flex items-center text-indigo-600 font-bold hover:underline">
                        Parcourir les annonces
                    </Link>
                </div>

                <div v-else class="space-y-4">
                    <Link 
                        v-for="conversation in conversations" 
                        :key="conversation.id"
                        :href="route('conversations.show', conversation.id)"
                        class="block bg-white dark:bg-slate-800 p-4 sm:p-6 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm hover:shadow-md transition-all duration-300 group"
                    >
                        <div class="flex items-center gap-4">
                            <div class="h-14 w-14 sm:h-16 sm:w-16 rounded-2xl bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center text-indigo-600 dark:text-indigo-400 font-bold text-2xl shrink-0">
                                {{ getParticipant(conversation).pseudo[0] }}
                            </div>
                            
                            <div class="flex-grow min-w-0">
                                <div class="flex items-center justify-between mb-1">
                                    <h4 class="text-lg font-bold text-slate-900 dark:text-white truncate uppercase tracking-tight">
                                        {{ getParticipant(conversation).pseudo }}
                                    </h4>
                                    <span class="text-xs text-slate-400 font-medium shrink-0 flex items-center gap-1">
                                        <Clock class="h-3 w-3" />
                                        {{ formatDate(conversation.updated_at) }}
                                    </span>
                                </div>
                                
                                <p class="text-sm font-semibold text-indigo-600 dark:text-indigo-400 mb-1 truncate">
                                    {{ conversation.listing.title }}
                                </p>
                                
                                <p class="text-sm text-slate-500 dark:text-slate-400 truncate italic">
                                    {{ conversation.messages.length > 0 ? conversation.messages[0].body : 'Aucun message' }}
                                </p>
                            </div>
                            
                            <ChevronRight class="h-5 w-5 text-slate-300 group-hover:text-indigo-500 transition shrink-0" />
                        </div>
                    </Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
