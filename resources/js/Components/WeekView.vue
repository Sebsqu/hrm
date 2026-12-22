<script setup>
    import { router } from '@inertiajs/vue3';

    const props = defineProps({
        weekWorkSessions: Array,
        week: { type: Number, default: 0 }
    });

    const typeNames = { 1: 'Zdalnie', 2: 'Z biura' };
    const dayNames = ['Nd', 'Pon', 'Wt', 'Śr', 'Czw', 'Pt', 'Sob'];

    const today = new Date().toLocaleDateString('sv-SE');
    const days = getWeekDays();

    function getWeekDays() {
        const date = new Date();
        date.setDate(date.getDate() + props.week * 7);
        while (date.getDay() !== 1) {
            date.setDate(date.getDate() - 1);
        }

        const week = [];
        for (let i = 0; i < 7; i++) {
            week.push({
                name: dayNames[date.getDay()],
                date: date.toLocaleDateString('sv-SE'),
                weekend: i >= 5,
            });
            date.setDate(date.getDate() + 1);
        }
        return week;
    }

    function sessionsOf(day) {
        return props.weekWorkSessions.filter((session) => session.sessionStart.startsWith(day.date));
    }

    function shortDate(date) {
        return `${date.slice(8, 10)}.${date.slice(5, 7)}`;
    }

    function hour(dateTime) {
        return dateTime.slice(11, 16);
    }

    function workedTime(sessions) {
        let ms = 0;
        for (const session of sessions) {
            if (session.sessionEnd) {
                ms += new Date(session.sessionEnd) - new Date(session.sessionStart);
            }
        }

        const minutes = Math.floor(ms / 60000);
        return `${Math.floor(minutes / 60)} h ${minutes % 60} min`;
    }

    function toggleWeek(change) {
        const week = change === 0 ? 0 : props.week + change;
        router.get('/dashboard', { week }, { preserveScroll: true });
    }
</script>

<template>
    <section class="rounded-2xl border border-line bg-white p-6 shadow-sm">
        <div class="mb-5 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="text-lg font-semibold tracking-tight text-ink">Twój tydzień</h2>
                <p class="text-sm text-muted">{{ shortDate(days[0].date) }} - {{ shortDate(days[6].date) }}</p>
            </div>
            <div class="flex h-9 divide-x divide-line overflow-hidden rounded-lg border border-line text-ink">
                <button type="button" aria-label="Poprzedni tydzień" @click="toggleWeek(-1)" class="grid w-9 place-items-center cursor-pointer text-sm font-medium transition hover:bg-primary-tint hover:text-primary focus-visible:bg-primary-tint focus-visible:text-primary focus-visible:outline-none">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4" aria-hidden="true">
                        <path d="m15 18-6-6 6-6" />
                    </svg>
                </button>
                <button type="button" @click="toggleWeek(0)" class="px-4 cursor-pointer text-sm font-medium transition hover:bg-primary-tint hover:text-primary focus-visible:bg-primary-tint focus-visible:text-primary focus-visible:outline-none">Dziś</button>
                <button type="button" aria-label="Następny tydzień" @click="toggleWeek(1)" class="grid w-9 place-items-center cursor-pointer text-sm font-medium transition hover:bg-primary-tint hover:text-primary focus-visible:bg-primary-tint focus-visible:text-primary focus-visible:outline-none">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4" aria-hidden="true">
                        <path d="m9 18 6-6-6-6" />
                    </svg>
                </button>
            </div>
            <div class="text-right">
                <p class="text-sm text-muted">Przepracowano</p>
                <p class="text-lg font-semibold text-ink">{{ workedTime(weekWorkSessions) }}</p>
            </div>
        </div>

        <div
            v-for="day in days"
            :key="day.date"
            class="mt-2 flex gap-4 rounded-xl border px-4 py-3"
            :class="[day.date === today ? 'border-primary' : 'border-line', { 'bg-app': day.weekend }]"
        >
            <div class="w-14 shrink-0">
                <p class="text-sm font-semibold" :class="day.date === today ? 'text-primary' : 'text-ink'">{{ day.name }}</p>
                <p class="text-sm text-muted">{{ shortDate(day.date) }}</p>
            </div>

            <p v-if="sessionsOf(day).length === 0" class="self-center text-sm text-muted">
                {{ day.weekend ? 'Wolne' : 'Brak wpisu' }}
            </p>

            <div v-else class="flex-1 divide-y divide-line">
                <div
                    v-for="session in sessionsOf(day)"
                    :key="session.id"
                    class="flex flex-wrap items-center gap-x-4 gap-y-1 py-2 text-sm first:pt-0 last:pb-0"
                >
                    <template v-if="session.sessionEnd">
                        <span class="w-24 text-ink">{{ hour(session.sessionStart) }} - {{ hour(session.sessionEnd) }}</span>
                        <span class="font-semibold text-ink">{{ workedTime([session]) }}</span>
                    </template>
                    <template v-else>
                        <span class="w-24 text-ink">od {{ hour(session.sessionStart) }}</span>
                        <span class="font-semibold text-primary">W trakcie</span>
                    </template>

                    <span
                        class="ml-auto rounded-md px-2 py-1 text-xs font-medium"
                        :class="session.sessionType === 1 ? 'bg-primary-tint text-primary' : 'bg-accent-tint text-ink'"
                    >
                        {{ typeNames[session.sessionType] }}
                    </span>
                </div>

                <p v-if="sessionsOf(day).length > 1" class="pt-2 text-sm text-muted">
                    Razem <span class="font-semibold text-ink">{{ workedTime(sessionsOf(day)) }}</span>
                </p>
            </div>
        </div>
    </section>
</template>
