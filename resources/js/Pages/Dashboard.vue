<script setup>
    import { usePage, Link } from '@inertiajs/vue3';
    import { computed } from 'vue';

    const page = usePage();
    const user = computed(() => page.props.user);

</script>
<template>
    witam {{ user }}
    <br>
    <Link href="/logout" method="post" as="button">Wyloguj</Link>
</template>