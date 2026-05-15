<script setup>
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { BookOpen, Eye, EyeOff, ArrowLeft } from 'lucide-vue-next';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const showPassword = ref(false);
const showConfirmPassword = ref(false);

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <Head title="Create Student Profile - NexusLearn" />

    <div class="min-h-screen bg-slate-950 text-slate-100 font-sans antialiased relative flex items-center justify-center p-4 overflow-hidden">
        
        <!-- Premium Zero-Bandwidth Subtle Geometric Grid Backing -->
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#0f172a_1px,transparent_1px),linear-gradient(to_bottom,#0f172a_1px,transparent_1px)] bg-[size:3.5rem_3.5rem] [mask-image:radial-gradient(ellipse_60%_60%_at_50%_50%,#000_70%,transparent_100%)] pointer-events-none"></div>
        <div class="absolute -bottom-40 left-1/4 w-[400px] h-[400px] bg-purple-600/10 rounded-full blur-[100px] pointer-events-none"></div>

        <!-- Main Auth Card Window Chassis -->
        <div class="w-full max-w-md bg-slate-900/80 border border-slate-800/80 rounded-3xl p-8 shadow-2xl relative z-10 backdrop-blur-xl">
            
            <!-- Back to Login Navigation link anchor -->
            <Link :href="route('login')" class="inline-flex items-center space-x-1 text-xs font-bold text-slate-500 hover:text-slate-300 transition mb-6 group">
                <ArrowLeft class="w-3.5 h-3.5 group-hover:-translate-x-0.5 transition-transform" />
                <span>Back to Sign In</span>
            </Link>

            <!-- App Identity Header Component -->
            <div class="space-y-2 mb-6">
                <div class="flex items-center space-x-2.5">
                    <div class="bg-gradient-to-tr from-indigo-600 to-indigo-500 p-2 rounded-xl shadow-md shadow-indigo-600/20">
                        <BookOpen class="w-4 h-4 text-white" />
                    </div>
                    <span class="text-base font-black tracking-wider text-white">NEXUS<span class="text-indigo-500">LEARN</span></span>
                </div>
                <div>
                    <h2 class="text-2xl font-black text-white tracking-tight">Create Profile</h2>
                    <p class="text-xs text-slate-400 font-medium">Join our minimalist student portal environment instantly</p>
                </div>
            </div>

            <!-- Registration Data Collection Engine -->
            <form @submit.prevent="submit" class="space-y-4">
                
                <!-- Name input parameter -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-400 uppercase tracking-wider">Full Name</label>
                    <input 
                        v-model="form.name"
                        type="text" 
                        required 
                        placeholder="John Doe"
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl h-11 px-4 text-sm font-medium text-slate-200 placeholder-slate-700 focus:outline-none transition"
                    />
                    <div v-if="form.errors.name" class="text-xs font-semibold text-rose-400 mt-1">{{ form.errors.name }}</div>
                </div>

                <!-- Email address input parameter -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-400 uppercase tracking-wider">Email Address</label>
                    <input 
                        v-model="form.email"
                        type="email" 
                        required 
                        placeholder="name@example.com"
                        class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl h-11 px-4 text-sm font-medium text-slate-200 placeholder-slate-700 focus:outline-none transition"
                    />
                    <div v-if="form.errors.email" class="text-xs font-semibold text-rose-400 mt-1">{{ form.errors.email }}</div>
                </div>

                <!-- Original Password Parameter field with Seen toggle -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-400 uppercase tracking-wider">Password</label>
                    <div class="relative">
                        <input 
                            v-model="form.password"
                            :type="showPassword ? 'text' : 'password'" 
                            required 
                            placeholder="••••••••"
                            class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl h-11 pl-4 pr-12 text-sm font-medium text-slate-200 placeholder-slate-700 focus:outline-none transition"
                        />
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

                <!-- Password Confirmation Parameter field with Seen toggle -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-400 uppercase tracking-wider">Confirm Password</label>
                    <div class="relative">
                        <input 
                            v-model="form.password_confirmation"
                            :type="showConfirmPassword ? 'text' : 'password'" 
                            required 
                            placeholder="••••••••"
                            class="w-full bg-slate-950 border border-slate-800 focus:border-indigo-500 rounded-xl h-11 pl-4 pr-12 text-sm font-medium text-slate-200 placeholder-slate-700 focus:outline-none transition"
                        />
                        <button 
                            type="button" 
                            @click="showConfirmPassword = !showConfirmPassword"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-300 transition p-1.5"
                        >
                            <EyeOff v-if="showConfirmPassword" class="w-4 h-4" />
                            <Eye v-else class="w-4 h-4" />
                        </button>
                    </div>
                    <div v-if="form.errors.password_confirmation" class="text-xs font-semibold text-rose-400 mt-1">{{ form.errors.password_confirmation }}</div>
                </div>

                <!-- Register Submission Button Ignition -->
                <button 
                    type="submit" 
                    :disabled="form.processing"
                    class="w-full bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-500 hover:to-indigo-600 text-white font-bold h-11 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-600/10 transition transform active:scale-[0.98] disabled:opacity-50 pt-1"
                >
                    <span>Register Account</span>
                </button>
            </form>
        </div>

    </div>
</template>