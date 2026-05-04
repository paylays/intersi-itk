<template>
    <Head title="Login" />
    <ThemeProvider>
        <FullScreenLayout>
            <div class="relative p-6 bg-white z-1 dark:bg-gray-900 sm:p-0">
                <div
                    class="relative flex lg:flex-row w-full h-screen justify-center flex-col dark:bg-gray-900"
                >
                    <!-- Header Elements: Logo (Center) & Theme Toggler (Right) -->
                    <div
                        class="absolute inset-x-0 top-6 lg:top-8 px-6 lg:px-10 flex items-center z-50 pointer-events-none"
                    >
                        <div class="flex-1"></div>
                        <div class="flex-shrink-0 pointer-events-auto">
                            <img
                                src="/images/logo-si.svg"
                                alt="Logo SI"
                                class="h-10 lg:h-12 w-auto drop-shadow-sm transition-transform hover:scale-110"
                            />
                        </div>
                        <div
                            class="flex-1 flex justify-end pointer-events-auto"
                        >
                            <ThemeToggler />
                        </div>
                    </div>

                    <!-- Form Section -->
                    <div class="flex flex-col flex-1 lg:w-[40%] w-full">
                        <div
                            class="flex flex-col justify-center flex-1 w-full max-w-md mx-auto"
                        >
                            <div>
                                <div class="mb-5 sm:mb-8">
                                    <div
                                        class="lg:hidden flex justify-center mb-8"
                                    >
                                        <div
                                            class="relative group mb-12 flex items-center justify-center p-10"
                                        >
                                            <!-- Dynamic Tech Glow -->
                                            <div
                                                class="absolute inset-0 bg-brand-500/20 blur-[120px] rounded-full animate-pulse"
                                            ></div>

                                            <!-- Floating Glass Plate -->
                                            <div
                                                class="absolute inset-0 bg-white/5 backdrop-blur-xl border border-white/10 rounded-3xl shadow-[0_20px_50px_rgba(0,0,0,0.3)] -rotate-2 group-hover:rotate-0 transition-all duration-700 ease-out"
                                            ></div>

                                            <!-- Tech Pattern (Data Grid) -->
                                            <div
                                                class="absolute inset-6 opacity-10"
                                                style="
                                                    background-image: radial-gradient(
                                                        circle,
                                                        gray 1px,
                                                        transparent 1px
                                                    );
                                                    background-size: 24px 24px;
                                                "
                                            ></div>

                                            <!-- The Logo -->
                                            <img
                                                width="200"
                                                src="/images/logo-intersi-full.svg"
                                                alt="Logo"
                                                class="relative z-10 drop-shadow-[0_10px_30px_rgba(0,0,0,0.5)] transition-transform duration-500 group-hover:scale-110"
                                            />
                                        </div>
                                    </div>
                                    <h1
                                        class="mb-2 font-semibold text-gray-800 text-title-sm dark:text-white/90 sm:text-title-md"
                                    >
                                        Welcome 👋
                                    </h1>
                                    <p
                                        class="text-sm text-gray-500 dark:text-gray-400"
                                    >
                                        Masukkan username atau email dan
                                        password untuk masuk!
                                    </p>
                                </div>

                                <div>
                                    <form @submit.prevent="submit">
                                        <div class="space-y-5">
                                            <!-- Username/Email -->
                                            <div>
                                                <label
                                                    for="username"
                                                    class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400"
                                                >
                                                    Email ITK<span
                                                        class="text-error-500"
                                                    >
                                                        *</span
                                                    >
                                                </label>
                                                <div class="relative">
                                                    <input
                                                        v-model="form.username"
                                                        type="text"
                                                        id="username"
                                                        placeholder="Masukkan username atau email"
                                                        class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent py-2.5 pl-4 pr-11 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
                                                        :class="{
                                                            'border-error-500':
                                                                form.errors
                                                                    .username,
                                                        }"
                                                    />
                                                    <span
                                                        class="absolute z-30 text-gray-400 -translate-y-1/2 right-4 top-1/2 dark:text-gray-500"
                                                    >
                                                        <v-icon
                                                            name="hi-solid-user"
                                                            scale="1.1"
                                                        />
                                                    </span>
                                                </div>
                                                <p
                                                    v-if="form.errors.username"
                                                    class="mt-1 text-xs text-error-500"
                                                >
                                                    {{ form.errors.username }}
                                                </p>
                                            </div>

                                            <!-- Password -->
                                            <div>
                                                <label
                                                    for="password"
                                                    class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400"
                                                >
                                                    Password<span
                                                        class="text-error-500"
                                                    >
                                                        *</span
                                                    >
                                                </label>
                                                <div class="relative">
                                                    <input
                                                        v-model="form.password"
                                                        :type="
                                                            showPassword
                                                                ? 'text'
                                                                : 'password'
                                                        "
                                                        id="password"
                                                        placeholder="Masukkan password Anda"
                                                        class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent py-2.5 pl-4 pr-11 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
                                                        :class="{
                                                            'border-error-500':
                                                                form.errors
                                                                    .password,
                                                        }"
                                                    />
                                                    <span
                                                        @click="
                                                            togglePasswordVisibility
                                                        "
                                                        class="absolute z-30 text-gray-500 -translate-y-1/2 cursor-pointer right-4 top-1/2 dark:text-gray-400"
                                                    >
                                                        <svg
                                                            v-if="!showPassword"
                                                            class="fill-current"
                                                            width="20"
                                                            height="20"
                                                            viewBox="0 0 20 20"
                                                            fill="none"
                                                            xmlns="http://www.w3.org/2000/svg"
                                                        >
                                                            <path
                                                                fill-rule="evenodd"
                                                                clip-rule="evenodd"
                                                                d="M10.0002 13.8619C7.23361 13.8619 4.86803 12.1372 3.92328 9.70241C4.86804 7.26761 7.23361 5.54297 10.0002 5.54297C12.7667 5.54297 15.1323 7.26762 16.0771 9.70243C15.1323 12.1372 12.7667 13.8619 10.0002 13.8619ZM10.0002 4.04297C6.48191 4.04297 3.49489 6.30917 2.4155 9.4593C2.3615 9.61687 2.3615 9.78794 2.41549 9.94552C3.49488 13.0957 6.48191 15.3619 10.0002 15.3619C13.5184 15.3619 16.5055 13.0957 17.5849 9.94555C17.6389 9.78797 17.6389 9.61690 17.5849 9.45932C16.5055 6.30919 13.5184 4.04297 10.0002 4.04297ZM9.99151 7.84413C8.96527 7.84413 8.13333 8.67606 8.13333 9.70231C8.13333 10.7286 8.96527 11.5605 9.99151 11.5605H10.0064C11.0326 11.5605 11.8646 10.7286 11.8646 9.70231C11.8646 8.67606 11.0326 7.84413 10.0064 7.84413H9.99151Z"
                                                                fill="#98A2B3"
                                                            />
                                                        </svg>
                                                        <svg
                                                            v-else
                                                            class="fill-current"
                                                            width="20"
                                                            height="20"
                                                            viewBox="0 0 20 20"
                                                            fill="none"
                                                            xmlns="http://www.w3.org/2000/svg"
                                                        >
                                                            <path
                                                                fill-rule="evenodd"
                                                                clip-rule="evenodd"
                                                                d="M4.63803 3.57709C4.34513 3.2842 3.87026 3.2842 3.57737 3.57709C3.28447 3.86999 3.28447 4.34486 3.57737 4.63775L4.85323 5.91362C3.74609 6.84199 2.89363 8.06395 2.4155 9.45936C2.3615 9.61694 2.3615 9.78801 2.41549 9.94558C3.49488 13.0957 6.48191 15.3619 10.0002 15.3619C11.255 15.3619 12.4422 15.0737 13.4994 14.5598L15.3625 16.4229C15.6554 16.7158 16.1302 16.7158 16.4231 16.4229C16.716 16.13 16.716 15.6551 16.4231 15.3622L4.63803 3.57709ZM12.3608 13.4212L10.4475 11.5079C10.3061 11.5423 10.1584 11.5606 10.0064 11.5606H9.99151C8.96527 11.5606 8.13333 10.7286 8.13333 9.70237C8.13333 9.54610 8.15262 9.39434 8.18895 9.24933L5.91885 6.97923C5.03505 7.69015 4.34057 8.62704 3.92328 9.70247C4.86803 12.1373 7.23361 13.8619 10.0002 13.8619C10.8326 13.8619 11.6287 13.7058 12.3608 13.4212ZM16.0771 9.70249C15.7843 10.4569 15.3552 11.1432 14.8199 11.7311L15.8813 12.7925C16.6329 11.9813 17.2187 11.0143 17.5849 9.94561C17.6389 9.78803 17.6389 9.61696 17.5849 9.45938C16.5055 6.30925 13.5184 4.04303 10.0002 4.04303C9.13525 4.04303 8.30244 4.17999 7.52218 4.43338L8.75139 5.66259C9.1556 5.58413 9.57311 5.54303 10.0002 5.54303C12.7667 5.54303 15.1323 7.26768 16.0771 9.70249Z"
                                                                fill="#98A2B3"
                                                            />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <p
                                                    v-if="form.errors.password"
                                                    class="mt-1 text-xs text-error-500"
                                                >
                                                    {{ form.errors.password }}
                                                </p>
                                            </div>

                                            <!-- Submit Button -->
                                            <div>
                                                <button
                                                    type="submit"
                                                    class="flex items-center justify-center w-full px-4 py-3 text-sm font-medium text-white transition rounded-lg bg-brand-500 shadow-theme-xs hover:bg-brand-600 disabled:opacity-50"
                                                    :disabled="form.processing"
                                                >
                                                    <span v-if="form.processing"
                                                        >Memproses...</span
                                                    >
                                                    <span v-else>Sign In</span>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <p
                                class="mt-8 text-center text-xs text-gray-400 dark:text-gray-600"
                            >
                                &copy; {{ new Date().getFullYear() }} INTERSI
                                ITK. All rights reserved.
                            </p>
                        </div>
                    </div>

                    <!-- Visual Side -->
                    <div
                        class="lg:w-[60%] w-full h-full hidden lg:flex relative overflow-hidden bg-brand-950 dark:bg-gray-900"
                    >
                        <!-- Background Image with Overlay -->
                        <div class="absolute inset-0 z-0">
                            <img
                                src="/images/background-itk.jpg"
                                alt="Background ITK"
                                class="absolute inset-0 object-cover w-full h-full opacity-50"
                            />
                            <div
                                class="absolute inset-0 bg-gradient-to-r from-white to-transparent vfrom-[0%] via-[100%] dark:from-gray-900 z-10"
                            ></div>
                        </div>

                        <!-- Futuristic Inverted Building Accent -->
                        <svg
                            class="absolute -top-20 -right-50 w-[800px] h-[400px] text-white/10 z-1"
                            viewBox="0 0 500 500"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <!-- Main Structural Frame (Inverted & Angled) -->
                            <path
                                d="M500 0 L150 0 L100 150 L250 450 L500 350"
                                stroke="currentColor"
                                stroke-width="1"
                            />
                            <path
                                d="M150 0 L250 450"
                                stroke="currentColor"
                                stroke-width="1"
                            />

                            <!-- Facade Grid / Tile Pattern (Matching Image Style) -->
                            <path
                                d="M200 0 L280 435"
                                stroke="currentColor"
                                stroke-width="0.3"
                            />
                            <path
                                d="M250 0 L310 420"
                                stroke="currentColor"
                                stroke-width="0.3"
                            />
                            <path
                                d="M300 0 L340 405"
                                stroke="currentColor"
                                stroke-width="0.3"
                            />
                            <path
                                d="M350 0 L370 390"
                                stroke="currentColor"
                                stroke-width="0.3"
                            />
                            <path
                                d="M400 0 L400 375"
                                stroke="currentColor"
                                stroke-width="0.3"
                            />
                            <path
                                d="M450 0 L430 360"
                                stroke="currentColor"
                                stroke-width="0.3"
                            />

                            <!-- Horizontal Floor/Panel Lines -->
                            <path
                                d="M135 50 H500"
                                stroke="currentColor"
                                stroke-width="0.3"
                            />
                            <path
                                d="M120 100 H500"
                                stroke="currentColor"
                                stroke-width="0.3"
                            />
                            <path
                                d="M100 150 H500"
                                stroke="currentColor"
                                stroke-width="0.5"
                            />
                            <path
                                d="M125 200 H500"
                                stroke="currentColor"
                                stroke-width="0.3"
                            />
                            <path
                                d="M150 250 H500"
                                stroke="currentColor"
                                stroke-width="0.3"
                            />
                            <path
                                d="M175 300 H500"
                                stroke="currentColor"
                                stroke-width="0.3"
                            />
                            <path
                                d="M200 350 H500"
                                stroke="currentColor"
                                stroke-width="0.3"
                            />
                            <path
                                d="M225 400 H500"
                                stroke="currentColor"
                                stroke-width="0.3"
                            />

                            <!-- High-Tech Detail Lines -->
                            <path
                                d="M100 150 L50 200 L150 350"
                                stroke="currentColor"
                                stroke-width="0.5"
                                stroke-dasharray="4 4"
                            />
                            <circle
                                cx="100"
                                cy="150"
                                r="2"
                                fill="currentColor"
                                opacity="0.5"
                            />
                            <circle
                                cx="250"
                                cy="450"
                                r="2"
                                fill="currentColor"
                                opacity="0.5"
                            />
                        </svg>

                        <!-- Content Section -->
                        <div
                            class="relative z-10 flex flex-col items-center justify-center w-full h-full px-12 lg:px-24"
                        >
                            <div class="flex flex-col items-center max-w-lg">
                                <div
                                    class="relative group mb-12 flex items-center justify-center p-10"
                                >
                                    <!-- Dynamic Tech Glow -->
                                    <div
                                        class="absolute inset-0 bg-brand-500/20 blur-[120px] rounded-full animate-pulse"
                                    ></div>

                                    <!-- Floating Glass Plate -->
                                    <div
                                        class="absolute inset-0 bg-white/5 backdrop-blur-xl border border-white/10 rounded-3xl shadow-[0_20px_50px_rgba(0,0,0,0.3)] -rotate-2 group-hover:rotate-0 transition-all duration-700 ease-out"
                                    ></div>

                                    <!-- Tech Pattern (Data Grid) -->
                                    <div
                                        class="absolute inset-6 opacity-10"
                                        style="
                                            background-image: radial-gradient(
                                                circle,
                                                white 1px,
                                                transparent 1px
                                            );
                                            background-size: 24px 24px;
                                        "
                                    ></div>

                                    <!-- The Logo -->
                                    <img
                                        width="350"
                                        src="/images/logo-intersi-full.svg"
                                        alt="Logo"
                                        class="relative z-10 drop-shadow-[0_10px_30px_rgba(0,0,0,0.5)] transition-transform duration-500 group-hover:scale-110"
                                    />
                                </div>

                                <div class="text-center space-y-3">
                                    <p
                                        class="text-lg text-brand-100/80 font-light max-w-sm mx-auto leading-relaxed flex flex-wrap items-center justify-center gap-1"
                                    >
                                        Intership Sistem Informasi by Program
                                        Studi
                                        <span
                                            class="relative inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/5 border border-white/10 backdrop-blur-sm shadow-lg overflow-hidden group"
                                        >
                                            <!-- Subtle Glow Background -->
                                            <span
                                                class="absolute inset-0 bg-brand-500/10 animate-pulse"
                                            ></span>

                                            <!-- Animated Dot -->
                                            <span class="relative flex h-2 w-2">
                                                <span
                                                    class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-400 opacity-75"
                                                ></span>
                                                <span
                                                    class="relative inline-flex rounded-full h-2 w-2 bg-brand-500"
                                                ></span>
                                            </span>

                                            <span
                                                class="relative text-white font-semibold tracking-wide"
                                            >
                                                Sistem Informasi
                                            </span>
                                        </span>
                                        <br />
                                        Institut Teknologi Kalimantan
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </FullScreenLayout>
    </ThemeProvider>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import FullScreenLayout from '@/Layouts/Partials/FullScreenLayout.vue'
import ThemeToggler from '@/Components/Common/ThemeToggler.vue'
import ThemeProvider from '@/Layouts/Partials/ThemeProvider.vue'

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
})

const form = useForm({
    username: '',
    password: '',
    remember: false,
})

const showPassword = ref(false)

const togglePasswordVisibility = () => {
    showPassword.value = !showPassword.value
}

const submit = () => {
    form.post(route('login'), {
        onFinish: () => {
            form.reset('password')
        },
    })
}
</script>
