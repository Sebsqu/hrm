    <script setup>
        import { usePage, useForm } from '@inertiajs/vue3';
        import Icon from '@/Components/Icon.vue';
        import { ref } from 'vue';

        const page = usePage();
        const email = page.props.email;
        const token = page.props.token;
        const passwordError = ref('');

        const resetForm = useForm({
            email: email,
            token: token,
            password: '',
            password_confirmation: ''
        });

        function submitResetForm() {
            passwordError.value = '';

            if(resetForm.password !== resetForm.password_confirmation) {
                passwordError.value = 'Hasła nie pasują do siebie.';
                return;
            }

            if(!isStrongPassword(resetForm.password)){
                passwordError.value = 'Hasło musi spełniać następujące wymagania: minimum 10 znaków, duża litera, mała litera, znak specjalny i cyfra.';
                return;
            }


            resetForm.post('/reset-password');
        }

        function isStrongPassword(password) {
            return /^(?=.*\p{Ll})(?=.*\p{Lu})(?=.*\d)(?=.*[\p{P}\p{S}]).{10,25}$/u.test(password);
        }
    </script>

    <template>
        <main class="flex min-h-screen items-center justify-center bg-app px-4 py-12">
            <div class="w-full max-w-sm">
                <div class="mb-8 flex items-center justify-center gap-3">
                    <span class="grid size-11 place-items-center rounded-xl bg-primary text-white">
                        <Icon />
                    </span>
                    <h1 class="text-lg font-semibold tracking-tight text-ink">Human Resource Management</h1>
                </div>

                <form @submit.prevent="submitResetForm" class="space-y-5 rounded-2xl border border-line bg-white p-8 shadow-sm">
                    <div>
                        <h2 class="text-lg font-semibold tracking-tight text-ink">Ustaw nowe hasło</h2>
                        <p class="mt-1.5 text-sm text-muted">Wpisz nowe hasło do swojego konta. Musi mieć od 10 do 25 znaków, małą i dużą literę, cyfrę oraz znak specjalny.</p>
                    </div>

                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium text-ink">E-mail</label>
                        <input
                            type="email"
                            id="email"
                            v-model="resetForm.email"
                            required
                            disabled
                            class="w-full cursor-not-allowed rounded-lg border border-line bg-app px-3.5 py-2.5 text-sm text-muted outline-none"
                        >
                    </div>

                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-medium text-ink">Nowe hasło</label>
                        <input
                            type="password"
                            id="password"
                            v-model="resetForm.password"
                            required
                            minlength="10"
                            maxlength="25"
                            placeholder="••••••••••••"
                            class="w-full rounded-lg border border-line bg-white px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/60 focus:border-primary focus:ring-4 focus:ring-primary-tint"
                        >
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-ink">Powtórz nowe hasło</label>
                        <input
                            type="password"
                            id="password_confirmation"
                            v-model="resetForm.password_confirmation"
                            placeholder="••••••••••••"
                            class="w-full rounded-lg border border-line bg-white px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/60 focus:border-primary focus:ring-4 focus:ring-primary-tint"
                        >
                    </div>

                    <p v-if="passwordError" role="alert" class="rounded-lg bg-error-tint px-3.5 py-2.5 text-sm text-error">{{ passwordError }}</p>

                    <button
                        type="submit"
                        class="w-full rounded-lg bg-primary py-2.5 text-sm font-medium text-white transition hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-primary-tint disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        Zresetuj hasło
                    </button>

                    <a href="/" class="block text-center text-sm text-muted hover:text-primary">Wróć do logowania</a>
                </form>
            </div>
        </main>
    </template>
