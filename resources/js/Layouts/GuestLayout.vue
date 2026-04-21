<script setup>
import { Link } from '@inertiajs/vue3';
import { ShoppingBag } from 'lucide-vue-next';
</script>

<template>
    <div class="min-h-screen flex flex-col items-center justify-center bg-white p-6 font-['Outfit']">
        <div class="mb-12">
            <Link href="/" class="flex flex-col items-center gap-4 group">
                <div class="bg-violet-900 p-4 rounded-[1.5rem] shadow-2xl shadow-violet-900/40 group-hover:scale-110 transition-transform duration-500">
                    <ShoppingBag class="h-8 w-8 text-white" />
                </div>
                <span class="text-xl font-black tracking-tighter uppercase">CAMPUS<span class="text-violet-900">SHOP</span></span>
            </Link>
        </div>

        <div class="w-full sm:max-w-xl bg-white p-10 md:p-16 rounded-[3rem] border border-slate-50 shadow-[0_32px_64px_-16px_rgba(0,0,0,0.05)] transition-all">
            <slot />
        </div>

        <div class="mt-12 text-center text-[10px] font-black text-slate-300 uppercase tracking-widest">
            © 2026 CampusShop • Environnement Sécurisé
        </div>
    </div>
</template>
