<script setup>
import { Head, Link } from '@inertiajs/vue3';
import {
    ShoppingBag,
    ShieldCheck,
    Zap,
    MessageCircle,
    ArrowRight,
    Search,
    GraduationCap,
    Users,
    Shield
} from 'lucide-vue-next';
import { ref } from 'vue';
import Modal from '@/Components/Modal.vue';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
});

const showRegisterModal = ref(false);
</script>

<template>
    <Head title="CampusShop - La Marketplace Étudiante" />

    <div class="relative min-h-screen bg-slate-50 text-black selection:bg-violet-500 selection:text-white font-['Outfit'] overflow-hidden">
        <!-- Background Decorations -->
        <div class="absolute inset-0 z-0 pointer-events-none overflow-hidden">
            <div class="absolute -top-[20%] -right-[10%] w-[70%] h-[70%] rounded-full bg-violet-200/50 blur-[120px]"></div>
            <div class="absolute top-[20%] -left-[10%] w-[50%] h-[50%] rounded-full bg-indigo-200/50 blur-[120px]"></div>
            <div class="absolute bottom-[-10%] left-[20%] w-[60%] h-[60%] rounded-full bg-fuchsia-200/50 blur-[120px]"></div>
        </div>

        <!-- Navigation -->
        <nav class="relative z-10 flex items-center justify-between px-6 md:px-10 py-8 max-w-7xl mx-auto">
            <div class="flex items-center gap-3">
                <div class="bg-violet-900 p-3 rounded-2xl shadow-xl shadow-violet-900/20">
                    <ShoppingBag class="text-white h-6 w-6" />
                </div>
                <span class="text-2xl font-black tracking-tighter uppercase">CAMPUS<span class="text-violet-900">SHOP</span></span>
            </div>

            <div class="flex items-center gap-6">
                <Link v-if="$page.props.auth.user" :href="route('listings.index')" class="text-sm font-black uppercase tracking-widest hover:text-violet-900 transition">
                    Accéder aux annonces
                </Link>
                <template v-else>
                    <Link :href="route('login')" class="text-sm font-black uppercase tracking-widest hover:text-violet-900 transition">Connexion</Link>
                    <button
                        @click="showRegisterModal = true"
                        class="bg-violet-900 hover:bg-violet-950 text-white px-8 py-3.5 rounded-2xl text-xs font-black uppercase tracking-widest shadow-xl shadow-violet-900/20 transition-all active:scale-95"
                    >
                        S'inscrire
                    </button>
                </template>
            </div>
        </nav>

        <!-- Hero Section -->
        <main class="relative z-10 max-w-7xl mx-auto px-6 md:px-10 pt-12 md:pt-24 pb-20 md:pb-32">
            <div class="text-center flex flex-col items-center">
                <div class="inline-flex items-center gap-3 bg-white/80 backdrop-blur-md text-violet-900 px-6 py-3 rounded-full text-[10px] md:text-xs font-black uppercase tracking-[0.2em] mb-12 border border-violet-100 shadow-sm hover:shadow-md transition-all hover:-translate-y-1">
                    <Zap class="h-4 w-4" />
                    Exclusivement pour les étudiants
                </div>

<h1 class="text-3xl md:text-5xl lg:text-7xl font-black tracking-tighter mb-6 md:mb-8 leading-[0.9] uppercase text-slate-900 drop-shadow-sm">
    Achetez & Vendez <br />
    <span class="text-transparent bg-clip-text bg-gradient-to-r from-violet-900 to-indigo-600">sur votre campus.</span>
</h1>

                <p class="max-w-2xl mx-auto text-lg md:text-2xl text-slate-600 mb-16 leading-relaxed font-medium px-4">
                    Rejoignez la nouvelle marketplace premium réservée uniquement aux étudiants.
                    Sécurisée, fluide et pensée pour votre quotidien académique.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-4 sm:gap-6 mb-24 md:mb-32 w-full px-6 sm:px-0">
                    <Link :href="route('listings.index')" class="w-full sm:w-auto bg-slate-900 text-white px-10 py-5 md:py-6 rounded-[2rem] text-lg md:text-xl font-black flex items-center justify-center gap-3 hover:bg-violet-900 hover:shadow-xl hover:shadow-violet-900/20 transition-all active:scale-95 group">
                        Explorer les annonces
                        <ArrowRight class="h-5 w-5 md:h-6 md:w-6 group-hover:translate-x-1 transition-transform" />
                    </Link>
                    <button @click="showRegisterModal = true" class="w-full sm:w-auto bg-white/80 backdrop-blur-sm border-2 border-slate-200 text-slate-900 px-10 py-5 md:py-6 rounded-[2rem] text-lg md:text-xl font-black hover:border-violet-900 hover:text-violet-900 hover:shadow-lg transition-all active:scale-95">
                        Nous rejoindre
                    </button>
                </div>
            </div>

            <!-- Features Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-10 relative">
                <div class="bg-white/80 backdrop-blur-xl p-8 md:p-10 rounded-[3rem] border border-white shadow-xl shadow-slate-200/50 hover:shadow-2xl hover:shadow-violet-900/10 transition-all duration-500 group hover:-translate-y-2">
                    <div class="bg-violet-100 p-5 md:p-6 rounded-[2rem] w-fit mb-8 group-hover:bg-violet-900 group-hover:text-white transition-all duration-500">
                        <ShieldCheck class="h-8 w-8 md:h-10 md:w-10 text-violet-900 group-hover:text-white" />
                    </div>
                    <h4 class="text-[10px] font-black text-violet-900 uppercase tracking-widest mb-3">Sécurité Maximale</h4>
                    <h3 class="text-xl md:text-2xl font-black mb-4 uppercase tracking-tighter text-slate-900">Accès Restreint</h3>
                    <p class="text-slate-500 text-sm md:text-base leading-relaxed font-medium">Vérification systématique de l'identité étudiante pour garantir un environnement sain et fiable.</p>
                </div>

                <div class="bg-white/80 backdrop-blur-xl p-8 md:p-10 rounded-[3rem] border border-white shadow-xl shadow-slate-200/50 hover:shadow-2xl hover:shadow-violet-900/10 transition-all duration-500 group hover:-translate-y-2">
                    <div class="bg-slate-100 p-5 md:p-6 rounded-[2rem] w-fit mb-8 group-hover:bg-violet-900 group-hover:text-white transition-all duration-500 text-slate-500">
                        <MessageCircle class="h-8 w-8 md:h-10 md:w-10" />
                    </div>
                    <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 group-hover:text-violet-900 transition-colors">Messagerie Directe</h4>
                    <h3 class="text-xl md:text-2xl font-black mb-4 uppercase tracking-tighter text-slate-900">Chat Instantané</h3>
                    <p class="text-slate-500 text-sm md:text-base leading-relaxed font-medium">Négociez en temps réel et organisez vos transactions sans jamais quitter la plateforme sécurisée.</p>
                </div>

                <div class="bg-white/80 backdrop-blur-xl p-8 md:p-10 rounded-[3rem] border border-white shadow-xl shadow-slate-200/50 hover:shadow-2xl hover:shadow-violet-900/10 transition-all duration-500 group hover:-translate-y-2">
                    <div class="bg-slate-100 p-5 md:p-6 rounded-[2rem] w-fit mb-8 group-hover:bg-violet-900 group-hover:text-white transition-all duration-500 text-slate-500">
                        <Search class="h-8 w-8 md:h-10 md:w-10" />
                    </div>
                    <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 group-hover:text-violet-900 transition-colors">Recherche Avancée</h4>
                    <h3 class="text-xl md:text-2xl font-black mb-4 uppercase tracking-tighter text-slate-900">Filtres Précis</h3>
                    <p class="text-slate-500 text-sm md:text-base leading-relaxed font-medium">Trouvez exactement ce qu'il vous faut en quelques clics grâce à notre indexation par campus et filières.</p>
                </div>
            </div>
        </main>

        <!-- Stats Footer -->
        <footer class="relative z-10 border-t border-slate-200/60 bg-white/50 backdrop-blur-lg py-16 md:py-20">
            <div class="max-w-7xl mx-auto px-6 md:px-10 flex flex-col md:flex-row items-center justify-between gap-12">
                <div class="flex items-center gap-8 md:gap-16 text-center md:text-left">
                    <div class="group cursor-default">
                        <div class="text-4xl md:text-6xl font-black text-slate-900 tracking-tighter uppercase whitespace-nowrap leading-none group-hover:scale-105 transition-transform duration-300">1.2<span class="text-violet-900">k</span>+</div>
                        <div class="text-[10px] md:text-xs font-black text-slate-400 uppercase tracking-widest mt-3">Objets listés</div>
                    </div>
                    <div class="h-16 w-px bg-slate-200 hidden md:block"></div>
                    <div class="group cursor-default">
                        <div class="text-4xl md:text-6xl font-black text-slate-900 tracking-tighter uppercase whitespace-nowrap leading-none group-hover:scale-105 transition-transform duration-300">500+</div>
                        <div class="text-[10px] md:text-xs font-black text-slate-400 uppercase tracking-widest mt-3">Étudiants</div>
                    </div>
                </div>

                <div class="flex flex-col items-center md:items-end gap-4 text-slate-500 text-xs font-black uppercase tracking-widest">
                    <div class="flex items-center gap-3 bg-white px-5 py-3 rounded-full border border-slate-200 shadow-sm">
                        <GraduationCap class="h-5 w-5 text-violet-900" />
                        <span>Propulsé par la communauté estudiantine</span>
                    </div>
                    <p class="text-[10px] opacity-60">© 2026 CampusShop - Tous droits réservés</p>
                </div>
            </div>
        </footer>

        <!-- Role Selection Modal -->
        <Modal :show="showRegisterModal" @close="showRegisterModal = false" max-width="2xl">
            <div class="p-8 md:p-12 relative overflow-hidden bg-white">
                <div class="absolute top-0 inset-x-0 h-40 bg-gradient-to-b from-violet-50 to-transparent pointer-events-none"></div>

                <div class="relative z-10 text-center mb-12">
                    <div class="inline-flex items-center justify-center p-4 bg-violet-100 text-violet-900 rounded-[2rem] mb-6">
                        <Users class="h-8 w-8" />
                    </div>
                    <h2 class="text-3xl md:text-4xl font-black text-slate-900 uppercase tracking-tighter mb-3">Rejoindre l'aventure</h2>
                    <p class="text-slate-500 text-sm md:text-base font-bold">Choisissez votre type de compte pour continuer.</p>
                </div>

                <div class="relative z-10 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Member Card -->
                    <Link
                        :href="route('access-request')"
                        class="group relative bg-white p-8 rounded-[2.5rem] border-2 border-slate-100 hover:border-violet-900 shadow-sm hover:shadow-2xl hover:shadow-violet-900/20 transition-all duration-300 text-center flex flex-col items-center hover:-translate-y-1"
                    >
                        <div class="p-6 bg-slate-50 rounded-[2rem] mb-6 group-hover:bg-violet-900 transition-colors duration-300 text-slate-400 group-hover:text-white">
                            <Users class="h-10 w-10" />
                        </div>
                        <h3 class="text-xl font-black text-slate-900 uppercase tracking-tighter mb-3 group-hover:text-violet-900 transition-colors">Membre</h3>
                        <p class="text-xs md:text-sm font-bold text-slate-500 leading-relaxed px-2">Je souhaite acheter ou vendre sur la plateforme.</p>

                        <div class="mt-8 flex items-center gap-2 text-[10px] font-black text-violet-900 uppercase tracking-widest opacity-0 group-hover:opacity-100 transition-all duration-300 translate-y-2 group-hover:translate-y-0">
                            S'inscrire <ArrowRight class="h-3 w-3" />
                        </div>
                    </Link>

                    <!-- Moderator Card -->
                    <Link
                        :href="route('register.moderator')"
                        class="group relative bg-white p-8 rounded-[2.5rem] border-2 border-slate-100 hover:border-violet-900 shadow-sm hover:shadow-2xl hover:shadow-violet-900/20 transition-all duration-300 text-center flex flex-col items-center hover:-translate-y-1"
                    >
                        <div class="p-6 bg-slate-50 rounded-[2rem] mb-6 group-hover:bg-violet-900 transition-colors duration-300 text-slate-400 group-hover:text-white">
                            <Shield class="h-10 w-10" />
                        </div>
                        <h3 class="text-xl font-black text-slate-900 uppercase tracking-tighter mb-3 group-hover:text-violet-900 transition-colors">Modérateur</h3>
                        <p class="text-xs md:text-sm font-bold text-slate-500 leading-relaxed px-2">Je représente une école ou je gère la communauté.</p>

                        <div class="mt-8 flex items-center gap-2 text-[10px] font-black text-violet-900 uppercase tracking-widest opacity-0 group-hover:opacity-100 transition-all duration-300 translate-y-2 group-hover:translate-y-0">
                            S'inscrire <ArrowRight class="h-3 w-3" />
                        </div>
                    </Link>
                </div>

                <div class="relative z-10 mt-12 text-center">
                    <button @click="showRegisterModal = false" class="text-[10px] font-black text-slate-400 uppercase tracking-widest hover:text-slate-900 transition-colors px-4 py-2">
                        Fermer la fenêtre
                    </button>
                </div>
            </div>
        </Modal>
    </div>
</template>

<style>
body {
    font-family: 'Outfit', sans-serif;
}
</style>
