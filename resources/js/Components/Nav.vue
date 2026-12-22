<script setup>
    import { ref } from 'vue';
    import Icon from '../Components/Icon.vue';
    import { Link, usePage } from '@inertiajs/vue3';

    const page = usePage();
    const menuOpen = ref(false);

</script>
<template>
    <div class="flex h-16 items-center gap-4 border-b border-line bg-white px-4 sm:gap-8 sm:px-6">
        <div class="flex items-center gap-3">
            <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-primary text-white">
                <Icon/>
            </span>
            <h1 class="sr-only text-lg font-semibold tracking-tight text-ink md:not-sr-only">Human Resource Management</h1>
        </div>

        <Link href="/dashboard" class="text-sm font-medium text-muted transition hover:text-primary">
            Dashboard
        </Link>

        <div class="relative ml-auto" @keydown.esc="menuOpen = false">
            <button
                type="button"
                aria-label="Menu użytkownika"
                :aria-expanded="menuOpen"
                class="flex cursor-pointer items-center gap-2.5 rounded-full p-1 pr-2.5 transition hover:bg-app focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-primary-tint"
                @click="menuOpen = !menuOpen"
            >
                <span class="grid size-9 place-items-center rounded-full bg-primary-tint text-sm font-semibold text-primary uppercase">
                    {{ page.props.user.name[0] }}
                </span>
                <span class="hidden max-w-40 truncate text-sm font-medium text-ink sm:block">{{ page.props.user.name }}</span>
                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    class="size-4 text-muted transition"
                    :class="{ 'rotate-180': menuOpen }"
                    aria-hidden="true"
                >
                    <path d="m6 9 6 6 6-6" />
                </svg>
            </button>

            <!-- Niewidoczne tło: kliknięcie obok zamyka menu -->
            <div v-if="menuOpen" class="fixed inset-0 z-10" @click="menuOpen = false"></div>

            <div
                v-if="menuOpen"
                class="absolute top-full right-0 z-20 mt-2 w-64 rounded-xl border border-line bg-white p-1.5 shadow-lg shadow-ink/5"
            >
                <div class="px-3 py-2.5">
                    <p class="truncate text-sm font-medium text-ink">{{ page.props.user.name }}</p>
                    <p class="truncate text-sm text-muted">{{ page.props.user.email }}</p>
                </div>
                <Link
                    href="/logout"
                    method="post"
                    as="button"
                    class="w-full cursor-pointer rounded-lg px-3 py-2.5 text-left text-sm font-medium text-error transition hover:bg-error-tint focus-visible:bg-error-tint focus-visible:outline-none"
                >
                    Wyloguj
                </Link>
            </div>
        </div>
    </div>
</template>
