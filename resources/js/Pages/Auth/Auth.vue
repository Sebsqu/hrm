<script setup>
    import { useForm } from '@inertiajs/vue3';
    import { ref } from 'vue';
    import { usePage } from '@inertiajs/vue3';
    import Icon from '@/Components/Icon.vue';

    const page = usePage();
    const forgotPasswordModal = ref(false);
    const forgotPasswordSuccess = ref('');
    const resetErrorToken = ref(page.props.resetErrorToken ?? null);
    const resetSuccess = ref(page.props.resetSuccess ?? null);

    const form = useForm({
        email: '',
        password: '',
        remember: false,
    });

    const forgetPasswordForm = useForm({
        email: '',
    });

    function login() {
        if(!checkFormValidation()) return;
        
        form.post('/login', {
            onFinish: () => form.reset('password'),
        })
    }

    function checkFormValidation()
    {
        form.clearErrors();

        if (!isValidEmail(form.email)) {
            form.setError('email', 'Uzupełnij poprawny adres e-mail');
        }

        if (form.password === '') {
            form.setError('password', 'Uzupełnij hasło');
        }

        return !form.hasErrors;
    }

    function forgetPassword(){
        forgotPasswordModal.value = true;
        forgetPasswordForm.clearErrors();
        forgetPasswordForm.reset('email');
    }

    function resetPassword(){
        forgetPasswordForm.clearErrors();
        form.clearErrors();

        if (!isValidEmail(forgetPasswordForm.email)) {
            forgetPasswordForm.setError('email', 'Uzupełnij poprawny adres e-mail');
            return;
        }

        forgetPasswordForm.post('/forget-password', {
            onSuccess: () => {
                forgotPasswordModal.value = false;
                forgetPasswordForm.reset();
                forgotPasswordSuccess.value = 'Wysłano link do resetu hasła';
            },
        });
    }

    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.trim());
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

            <form
                @submit.prevent="login"
                novalidate
                class="space-y-5 rounded-2xl border border-line bg-white p-8 shadow-sm"
            >

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-ink">E-mail</label>
                    <input
                        id="email"
                        v-model="form.email"
                        type="email"
                        placeholder="jan.kowalski@firma.pl"
                        class="w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/60 focus:border-primary focus:ring-4 focus:ring-primary-tint"
                        :class="form.errors.email ? 'border-error' : 'border-line'"
                    />
                    <p v-if="form.errors.email" class="mt-1.5 text-sm text-error">{{ form.errors.email }}</p>
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-ink">Hasło</label>
                    <input
                        id="password"
                        v-model="form.password"
                        type="password"
                        placeholder="••••••••••••"
                        class="w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/60 focus:border-primary focus:ring-4 focus:ring-primary-tint"
                        :class="form.errors.password ? 'border-error' : 'border-line'"
                    />
                    <p v-if="form.errors.password" class="mt-1.5 text-sm text-error">{{ form.errors.password }}</p>
                </div>

                <label class="flex cursor-pointer items-center gap-2 text-sm text-muted select-none">
                    <input v-model="form.remember" type="checkbox" class="size-4 accent-primary" />
                    Zapamiętaj mnie
                </label>

                <p v-if="form.errors.error" role="alert" class="rounded-lg bg-error-tint px-3.5 py-2.5 text-sm text-error">{{ form.errors.error }}</p>
                <p v-if="resetSuccess" role="status" class="rounded-lg bg-success-tint px-3.5 py-2.5 text-sm text-success">{{ resetSuccess }}</p>
                <p v-if="forgotPasswordSuccess" role="status" class="rounded-lg bg-success-tint px-3.5 py-2.5 text-sm text-success">{{ forgotPasswordSuccess }}</p>
                <p v-if="resetErrorToken" role="alert" class="rounded-lg bg-error-tint px-3.5 py-2.5 text-sm text-error">{{ resetErrorToken }}</p>

                <button
                    type="login"
                    :disabled="form.processing"
                    class="w-full rounded-lg bg-primary py-2.5 text-sm font-medium text-white transition hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-primary-tint disabled:cursor-not-allowed disabled:opacity-60"
                >
                    Zaloguj
                </button>
                <p @click="forgetPassword()" class="cursor-pointer text-center text-sm text-muted hover:text-primary">Zapomniałeś hasła?</p>
            </form>

            <div
                v-show="forgotPasswordModal"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4"
                @click.self="forgotPasswordModal = false"
            >
                <div
                    role="dialog"
                    aria-modal="true"
                    aria-labelledby="forgot-password-title"
                    class="w-full max-w-sm rounded-2xl bg-white p-8 shadow-xl"
                >
                    <h2 id="forgot-password-title" class="text-lg font-semibold tracking-tight text-ink">Zapomniałeś hasła?</h2>
                    <p class="mt-1.5 text-sm text-muted">Podaj e-mail przypisany do konta, a wyślemy Ci link do ustawienia nowego hasła.</p>

                    <form class="mt-6 space-y-5" novalidate @submit.prevent="resetPassword" >
                        <div>
                            <label for="forgot-password-email" class="mb-1.5 block text-sm font-medium text-ink">E-mail</label>
                            <input
                                id="forgot-password-email"
                                v-model="forgetPasswordForm.email"
                                type="email"
                                placeholder="jan.kowalski@firma.pl"
                                class="w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/60 focus:border-primary focus:ring-4 focus:ring-primary-tint"
                                :class="forgetPasswordForm.errors.email ? 'border-error' : 'border-line'"
                            />
                            <p v-if="forgetPasswordForm.errors.email" class="mt-1.5 text-sm text-error">{{ forgetPasswordForm.errors.email }}</p>
                        </div>

                        <p v-if="forgetPasswordForm.errors.resetError" role="alert" class="rounded-lg bg-error-tint px-3.5 py-2.5 text-sm text-error">{{ forgetPasswordForm.errors.resetError }}</p>

                        <div class="flex gap-3">
                            <button
                                type="button"
                                class="flex-1 rounded-lg border border-line bg-white py-2.5 text-sm font-medium text-ink transition hover:bg-app focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-primary-tint"
                                @click="forgotPasswordModal = false"
                            >
                                Anuluj
                            </button>
                            <button
                                type="submit"
                                class="flex-1 rounded-lg bg-primary py-2.5 text-sm font-medium text-white transition hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-primary-tint"
                            >
                                Wyślij link
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
</template>