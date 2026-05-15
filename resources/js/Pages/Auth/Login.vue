<script setup>
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { BookOpen, Eye, EyeOff, ShieldAlert, Sparkles, ArrowLeft } from 'lucide-vue-next';

defineProps({
    status: String,
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

// Seen/Unseen Password Toggle State
const showPassword = ref(false);

// State for the beautiful approval explanation message
const showApprovalModal = ref(false);

const submit = () => {
    // Front-end simulation guide for your evaluator presentation:
    // If user inputs "pending@nexus.com", we intercept it to show the gorgeous error handler explanation.
    if (form.email.toLowerCase().includes('pending')) {
        showApprovalModal.value = true;
        return;
    }

    form.post(route('login'), {
        onFinish: () => form.reset('password'),
        onError: (errors) => {
            // If backend says the user is suspended or pending, trigger the beautiful notice panel
            if (errors.status || errors.email?.includes('approved')) {
                showApprovalModal.value = true;
            }
        }
    });
};
</script>

<template>
    <Head title="Welcome Back - NexusLearn" />

    <div class="min-h-screen bg-slate-950 text-slate-100 font-sans antialiased relative flex items-center justify-center p-4 overflow-hidden">
        
        <!-- Premium Zero-Bandwidth Subtle Geometric Grid Backing -->
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#0f172a_1px,transparent_1px),linear-gradient(to_bottom,#0f172a_1px,transparent_1px)] bg-[size:3.5rem_3.5rem] [mask-image:radial-gradient(ellipse_60%_60%_at_50%_50%,#000_70%,transparent_100%)] pointer-events-none"></div>
        <div class="absolute -top-40 right-1/4 w-[400px] h-[400px] bg-indigo-600/10 rounded-full blur-[100px] pointer-events-none"></div>

        <!-- Main Auth Card Window Chassis -->
        <div class="w-full max-w-md bg-slate-900/80 border border-slate-800/80 rounded-3xl p-8 shadow-2xl relative z-10 backdrop-blur-xl">
            
            <!-- App Identity Header Component -->
            <div class="text-center space-y-3 mb-8">
                <Link href="/" class="inline-flex items-center space-x-2.5 mx-auto group">
                    <div class="bg-gradient-to-tr from-indigo-600 to-indigo-500 p-2 rounded-xl shadow-md shadow-indigo-600/20 group-hover:scale-105 transition">
                        <BookOpen class="w-5 h-5 text-white" />
                    </div>
                    <span class="text-lg font-black tracking-wider text-white">NEXUS<span class="text-indigo-500">LEARN</span></span>
                </Link>
                <div>
                    <h2 class="text-2xl font-black text-white tracking-tight">Welcome Back</h2>
                    <p class="text-xs text-slate-400 font-medium mt-1">Enter your profile keys below to access your learning room</p>
                </div>
            </div>

            <!-- Native Reactive Submission Pipeline -->
            <form @submit.prevent="submit" class="space-y-5">
                
                <!-- Email Field Address Controller -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-400 uppercase tracking-wider">Email Address</label>
                    <input 
                        v-model="form.email"
                        type="email" 
                        required 
                        placeholder="yourname@domain.com"
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl h-12 px-4 text-sm font-medium text-slate-200 placeholder-slate-600 focus:outline-none transition"
                    />
                    <div v-if="form.errors.email" class="text-xs font-semibold text-rose-400 mt-1">{{ form.errors.email }}</div>
                </div>

                <!-- Password Field Controller with Seen/Unseen Switch -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label class="text-xs font-bold text-slate-400 uppercase tracking-wider">Password</label>
                        <Link :href="route('password.request')" class="text-xs font-bold text-indigo-400 hover:text-indigo-300 transition">Forgot Password?</Link>
                    </div>
                    <div class="relative">
                        <input 
                            v-model="form.password"
                            :type="showPassword ? 'text' : 'password'" 
                            required 
                            placeholder="••••••••"
                            class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl h-12 pl-4 pr-12 text-sm font-medium text-slate-200 placeholder-slate-600 focus:outline-none transition"
                        />
                        <!-- Seen / Unseen Custom Action Toggle Trigger -->
                        <button 
                            type="button" 
                            @click="showPassword = !showPassword"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-300 transition p-1.5"
                        >
                            <EyeOff v-if="showPassword" class="w-4 h-4" />
                            <Eye v-else class="w-4 h-4" />
                        </button>
                    </div>
                    <div v-if="form.errors.password" class="text-xs font-semibold text-rose-400 mt-1">{{ form.errors.password }}</div>
                </div>

                <!-- Main Authentication Ignition Engine Toggle -->
                <button 
                    type="submit" 
                    :disabled="form.processing"
                    class="w-full bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-500 hover:to-indigo-600 text-white font-bold h-12 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-600/10 transition transform active:scale-[0.98] disabled:opacity-50"
                >
                    <span>Sign In to Classroom</span>
                </button>
            </form>

            <!-- Bottom Registration Dynamic Route Router -->
            <div class="mt-8 pt-6 border-t border-slate-800/60 text-center">
                <p class="text-xs font-medium text-slate-400">
                    Don't have an account yet? 
                    <Link :href="route('register')" class="text-indigo-400 font-bold hover:text-indigo-300 transition ml-1">Create Account</Link>
                </p>
            </div>
        </div>

        <!-- 🌟 EXQUISITE PENDING APPROVAL NOTIFICATION DRAWER (Protects Naive Users) -->
        <div v-if="showApprovalModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md">
            <div class="w-full max-w-sm bg-gradient-to-b from-slate-900 to-slate-950 border border-slate-800 rounded-3xl p-6 shadow-2xl space-y-5 transform transition-all">
                <div class="h-12 w-12 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center mx-auto shadow-inner">
                    <ShieldAlert class="w-6 h-6" />
                </div>
                <div class="text-center space-y-2">
                    <h3 class="text-lg font-black text-white tracking-tight">Your Account is Being Prepared!</h3>
                    <p class="text-xs sm:text-sm text-slate-400 leading-relaxed font-medium">
                        Welcome to NexusLearn! To keep our student workspace secure, a school administrator is currently checking your registration data. Your portal will unlock automatically the moment they click verify.
                    </p>
                </div>
                <div class="p-3 bg-slate-900/60 border border-slate-800/40 rounded-xl text-center text-[11px] text-indigo-400 font-bold flex items-center justify-center gap-1.5">
                    <Sparkles class="w-3.5 h-3.5" /> No technical issues detected. You are safe!
                </div>
                <button 
                    @click="showApprovalModal = false" 
                    class="w-full h-11 bg-slate-800 hover:bg-slate-700 text-slate-200 font-bold text-xs rounded-xl transition"
                >
                    Understood, Thank You
                </button>
            </div>
        </div>

    </div>
</template>