<script setup>
    import { useForm } from '@inertiajs/vue3';

    const form = useForm({
        email: '',
        password: '',
        remember: false,
    });

    function submit() {
        form.post('/login', {
            onFinish: () => form.reset('password'),
        })
    }
</script>

<template>
    <main class="max-w-[1200px] justify-items-center">
        <form @submit.prevent="submit">
            <div>
                <input v-model="form.email" type="email" placeholder="E-mail" />
                <p v-if="form.errors.email">{{ form.errors.email }}</p>
            </div>

            <div>
                <input v-model="form.password" type="password" placeholder="Hasło" />
                <p v-if="form.errors.password">{{ form.errors.password }}</p>
            </div>

            <label>
                <input v-model="form.remember" type="checkbox" /> Zapamiętaj mnie
            </label>

            <button type="submit" :disabled="form.processing">Zaloguj</button>
        </form>
    </main>
</template>