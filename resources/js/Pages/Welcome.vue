<script setup>
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { 
    BookOpen, 
    HelpCircle, 
    Menu, 
    X, 
    ChevronDown, 
    Sparkles, 
    ArrowRight,
    Heart,
    Flame
} from 'lucide-vue-next';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
});

const mobileMenuOpen = ref(false);
const activeFaq = ref(null);

const toggleFaq = (index) => {
    activeFaq.value = activeFaq.value === index ? null : index;
};

// Simplified, friendly user FAQs
const faqs = [
    {
        question: "Why can't I sign in immediately after making my account?",
        answer: "To keep our school system safe and private, a school coordinator reviews and approves each new account. Your profile will be activated very quickly, and you will get an email notice the moment it is ready!"
    },
    {
        question: "How does the internet Data-Saver mode help me save money?",
        answer: "If your mobile internet connection is weak or expensive, you can toggle our Data-Saver switch. This instantly hides heavy video streams and changes your classroom into a clean, text-first reading layout that loads with zero waiting time."
    },
    {
        question: "Am I allowed to skip ahead to any lesson I want?",
        answer: "To make sure learning is smooth and easy to follow, lessons unlock in order. When you finish reading Lesson 1, just click 'Mark as Complete' and Lesson 2 will instantly open up for you automatically."
    }
];
</script>

<template>
    <Head title="NexusLearn - The Modern Way to Learn" />

    <!-- Pure, Premium Deep Slate Workspace canvas -->
    <div class="min-h-screen bg-slate-950 text-slate-100 selection:bg-indigo-500 selection:text-white font-sans antialiased relative overflow-x-hidden">
        
        <!-- Clean, subtle designer grid layout context background (zero bandwidth vector graphic) -->
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#0f172a_1px,transparent_1px),linear-gradient(to_bottom,#0f172a_1px,transparent_1px)] bg-[size:4rem_4rem] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_0%,#000_70%,transparent_100%)] pointer-events-none"></div>

        <!-- Premium Soft Background Radiance Effects -->
        <div class="absolute top-0 right-1/4 w-[500px] h-[500px] bg-indigo-500/10 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute bottom-20 left-10 w-[400px] h-[400px] bg-purple-500/5 rounded-full blur-[100px] pointer-events-none"></div>

        <!-- 1. STARTUP NAVIGATION BAR -->
        <nav class="sticky top-0 z-50 bg-slate-950/80 backdrop-blur-xl border-b border-slate-900/60">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="flex items-center justify-between h-20">
                    
                    <!-- App Logo Frame -->
                    <div class="flex items-center space-x-3">
                        <div class="bg-gradient-to-tr from-indigo-600 to-indigo-500 p-2.5 rounded-xl shadow-md shadow-indigo-600/20">
                            <BookOpen class="w-5 h-5 text-white" />
                        </div>
                        <span class="text-xl font-black tracking-wider text-white">NEXUS<span class="text-indigo-500">LEARN</span></span>
                    </div>

                    <!-- Clean Center Menu Anchors -->
                    <div class="hidden md:flex items-center space-x-10 text-sm font-semibold text-slate-400">
                        <a href="#home" class="hover:text-white transition">Home</a>
                        <a href="#about" class="hover:text-white transition">About Us</a>
                        <a href="#features" class="hover:text-white transition">Features</a>
                        <a href="#faq" class="hover:text-white transition">Help Center</a>
                    </div>

                    <!-- Clean Dynamic Authentication Action Hub -->
                    <div v-if="canLogin" class="hidden md:flex items-center space-x-5">
                        <Link v-if="$page.props.auth.user" :href="route('dashboard')" class="bg-slate-900 border border-slate-800 text-slate-200 text-sm font-bold px-5 h-11 inline-flex items-center rounded-xl hover:bg-slate-800 transition">Go to Dashboard</Link>
                        <template v-else>
                            <Link :href="route('login')" class="text-sm font-bold text-slate-400 hover:text-white transition px-2">Sign In</Link>
                            <Link :href="route('register')" class="bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-bold px-5 h-11 inline-flex items-center rounded-xl shadow-lg shadow-indigo-600/20 transition transform active:scale-95 duration-150">Get Started Free</Link>
                        </template>
                    </div>

                    <!-- Mobile Expansion Button -->
                    <div class="md:hidden">
                        <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-slate-400 hover:text-white p-2">
                            <Menu v-if="!mobileMenuOpen" class="w-6 h-6" />
                            <X v-else class="w-6 h-6" />
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Drawer Menu -->
            <div v-if="mobileMenuOpen" class="md:hidden bg-slate-950 border-b border-slate-900 px-6 pt-2 pb-6 space-y-3">
                <a href="#home" @click="mobileMenuOpen = false" class="block text-slate-300 font-semibold p-2">Home</a>
                <a href="#about" @click="mobileMenuOpen = false" class="block text-slate-300 font-semibold p-2">About Us</a>
                <a href="#features" @click="mobileMenuOpen = false" class="block text-slate-300 font-semibold p-2">Features</a>
                <a href="#faq" @click="mobileMenuOpen = false" class="block text-slate-300 font-semibold p-2">Help Center</a>
                <div class="pt-4 border-t border-slate-900 flex flex-col gap-2">
                    <Link :href="route('login')" class="w-full h-11 border border-slate-800 rounded-xl flex items-center justify-center font-bold text-slate-300">Sign In</Link>
                    <Link :href="route('register')" class="w-full h-11 bg-indigo-600 rounded-xl flex items-center justify-center font-bold text-white">Get Started Free</Link>
                </div>
            </div>
        </nav>

        <!-- 2. HERO HUB INTERACTIVE HERO SECTION -->
        <section id="home" class="max-w-7xl mx-auto px-6 lg:px-8 pt-20 pb-28 grid grid-cols-1 lg:grid-cols-12 gap-16 items-center relative z-10">
            
            <!-- Left Narrative Column Block -->
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                <div class="inline-flex items-center space-x-2 bg-indigo-500/10 border border-indigo-500/20 px-3 py-1 rounded-full text-indigo-400 text-xs font-bold tracking-wide">
                    <Sparkles class="w-3.5 h-3.5 mr-1" /> Beautifully Structured E-Learning
                </div>
                <h1 class="text-4xl sm:text-6xl font-black text-white tracking-tight leading-[1.1]">
                    Learn smoothly.<br />
                    <span class="bg-gradient-to-r from-indigo-400 via-purple-400 to-indigo-300 bg-clip-text text-transparent">No complex clutter.</span>
                </h1>
                <p class="text-base sm:text-lg text-slate-400 max-w-xl mx-auto lg:mx-0 leading-relaxed font-medium">
                    Welcome to NexusLearn. A remarkably friendly classroom dashboard engineered to make studying clear, direct, and completely stress-free.
                </p>
                
                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 pt-2">
                    <Link :href="route('register')" class="w-full sm:w-auto bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-500 hover:to-indigo-600 px-8 h-14 font-bold rounded-xl flex items-center justify-center space-x-3 shadow-xl shadow-indigo-600/20 transition transform active:scale-95 duration-150 group">
                        <span>Create Your Student Profile</span>
                        <ArrowRight class="w-4 h-4 group-hover:translate-x-1 transition-transform" />
                    </Link>
                </div>
            </div>

            <!-- 🔥 CREATIVE EXPERIMENTAL ART ELEMENT (Zero Image Files / Total Eyecatcher) -->
            <div class="lg:col-span-5 relative flex items-center justify-center">
                <div class="absolute w-72 h-72 bg-indigo-500/10 rounded-full blur-3xl animate-pulse"></div>
                
                <!-- Pure CSS Creative Interactive Focal Orb -->
                <div class="relative w-64 h-64 sm:w-80 sm:h-80 rounded-3xl bg-gradient-to-br from-slate-900 to-slate-950 border border-slate-800 p-1 flex items-center justify-center shadow-2xl group overflow-hidden">
                    <!-- Spinning glowing boundary mesh -->
                    <div class="absolute inset-0 bg-gradient-to-r from-indigo-500/20 via-purple-500/0 to-emerald-500/20 opacity-40 group-hover:opacity-100 transition duration-700"></div>
                    
                    <!-- Inner minimalistic design art composition -->
                    <div class="w-full h-full rounded-[22px] bg-slate-950 flex flex-col items-center justify-center relative p-6 text-center space-y-4">
                        <div class="w-16 h-16 rounded-2xl bg-indigo-600/10 border border-indigo-500/30 flex items-center justify-center text-indigo-400 shadow-xl transform group-hover:rotate-6 transition duration-300">
                            <Flame class="w-8 h-8" />
                        </div>
                        <div>
                            <h3 class="text-lg font-black text-white tracking-wide">Next-Gen Portal</h3>
                            <p class="text-xs text-slate-500 font-medium mt-1">Smart architectural learning design built to run anywhere flawlessly.</p>
                        </div>
                        <div class="inline-flex items-center space-x-1.5 text-[11px] font-bold text-emerald-400 bg-emerald-500/5 border border-emerald-500/10 px-3 py-1 rounded-full">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                            <span>Fully Configured</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. RESTORED & CLEANED UP ABOUT US SECTION -->
        <section id="about" class="bg-slate-900/40 border-y border-slate-900/60 py-24 relative z-10">
            <div class="max-w-4xl mx-auto px-6 text-center space-y-6">
                <div class="inline-flex p-2.5 bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 rounded-xl mx-auto">
                    <Heart class="w-5 h-5" />
                </div>
                <h2 class="text-3xl sm:text-4xl font-black text-white tracking-tight">About Our Platform</h2>
                <p class="text-base sm:text-lg text-slate-400 leading-relaxed font-medium max-w-2xl mx-auto">
                    NexusLearn was designed to remove unwanted complexity from remote education. We believe high-tier student environments shouldn't depend on high-speed internet connections or expensive computer hardware. By building an ultra-clean system, we offer a direct path to distraction-free learning.
                </p>
            </div>
        </section>

        <!-- 4. DETAILED VALUE FEATURES GRID LAYOUT -->
        <section id="features" class="max-w-7xl mx-auto px-6 lg:px-8 py-24 space-y-16 relative z-10">
            <div class="text-center space-y-3 max-w-2xl mx-auto">
                <h2 class="text-3xl sm:text-4xl font-black text-white tracking-tight">Built for Clean Progress</h2>
                <p class="text-sm sm:text-base text-slate-400 font-medium">Three core pillars that keep your educational track reliable and easy to digest.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Pillar Card 1 -->
                <div class="bg-slate-900/40 border border-slate-800/80 p-8 rounded-2xl space-y-3 hover:border-slate-700/80 transition duration-200">
                    <h3 class="text-lg font-bold text-white">1. Friendly Interface</h3>
                    <p class="text-sm text-slate-400 leading-relaxed font-medium">No confusing settings menus, side options, or dense parameters. You can focus entirely on your lessons from day one.</p>
                </div>
                <!-- Pillar Card 2 -->
                <div class="bg-slate-900/40 border border-slate-800/80 p-8 rounded-2xl space-y-3 hover:border-slate-700/80 transition duration-200">
                    <h3 class="text-lg font-bold text-white">2. Network Smart Mode</h3>
                    <p class="text-sm text-slate-400 leading-relaxed font-medium">Switch on our data safety mode anytime to hide bulky download weights, transforming pages into clean text notes.</p>
                </div>
                <!-- Pillar Card 3 -->
                <div class="bg-slate-900/40 border border-slate-800/80 p-8 rounded-2xl space-y-3 hover:border-slate-700/80 transition duration-200">
                    <h3 class="text-lg font-bold text-white">3. Clear Sequential Path</h3>
                    <p class="text-sm text-slate-400 leading-relaxed font-medium">Material locks and unlocks cleanly in order. You always know exactly where you left off and what step to take next.</p>
                </div>
            </div>
        </section>

        <!-- 5. DEDICATED SIMPLE ACCORDION HELP CENTER (FAQ) -->
        <section id="faq" class="bg-slate-900/20 border-t border-slate-900/60 py-24 relative z-10">
            <div class="max-w-3xl mx-auto px-6 space-y-12">
                <div class="text-center space-y-3">
                    <div class="inline-flex p-2.5 bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 rounded-xl"><HelpCircle class="w-5 h-5" /></div>
                    <h2 class="text-3xl sm:text-4xl font-black text-white tracking-tight">Frequently Asked Questions</h2>
                    <p class="text-sm sm:text-base text-slate-400 font-medium">Clear, straightforward answers about how the platform handles accounts and courses.</p>
                </div>

                <!-- Interactive Accordion Pipeline Container -->
                <div class="space-y-4">
                    <div v-for="(faq, index) in faqs" :key="index" class="bg-slate-900 border border-slate-800/80 rounded-2xl overflow-hidden transition-colors duration-200">
                        <button @click="toggleFaq(index)" class="w-full px-6 py-5 flex items-center justify-between text-left font-bold text-white hover:bg-slate-800/40 transition outline-none">
                            <span class="pr-4 text-base sm:text-lg text-slate-200">{{ faq.question }}</span>
                            <ChevronDown :class="{ 'rotate-180 text-indigo-400': activeFaq === index }" class="w-5 h-5 text-slate-500 shrink-0 transition-transform duration-200" />
                        </button>
                        <div v-if="activeFaq === index" class="px-6 pb-6 border-t border-slate-800/40 pt-4 bg-slate-950/40">
                            <p class="text-sm sm:text-base text-slate-400 leading-relaxed font-medium">{{ faq.answer }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6. BRAND FOOTER -->
        <footer class="border-t border-slate-900 py-12 text-xs sm:text-sm text-slate-600 font-medium bg-slate-950 relative z-10">
            <div class="max-w-7xl mx-auto px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p>&copy; 2026 NexusLearn. High-end clean educational design architecture.</p>
                <div class="flex space-x-6 text-slate-500">
                    <span>Minimalist Campus Portal</span>
                </div>
            </div>
        </footer>

    </div>
</template>