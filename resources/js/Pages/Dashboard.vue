<script setup>
    import { computed, onMounted, onUnmounted, ref } from 'vue';
    import { router, useForm } from '@inertiajs/vue3';
    import Nav from '../Components/Nav.vue';
    import WeekView from '../Components/WeekView.vue';

    const props = defineProps({
        activeWorkSession: Object,
        weekWorkSessions: Array,
        week: Number,
        tasks: Array,
    });

    const workForm = useForm({
        sessionType: 2,
    });

    function toggleWork(){
        workForm.post('/work');
    }

    const taskForm = useForm({
        description: '',
        minutes: ''
    });

    function addTask(){
        if(taskForm.description.length < 5){
            taskForm.errors.description = "Za krótki opis.";
            return;
        }

        if(taskForm.minutes === '')
        {
            taskForm.errors.minutes = "Brak podanego czasu pracy.";
            return;
        }
        taskForm.post('/add-task', {
            onSuccess: () => taskForm.reset('description', 'minutes'),
        });
    }

    const now = ref(Date.now());
    let timer;
    onMounted(() => timer = setInterval(() => now.value = Date.now(), 1000));
    onUnmounted(() => clearInterval(timer));

    const workedTime = computed(() => {
        const start = new Date(props.activeWorkSession?.created_at);
        const seconds = Math.max(0, Math.floor((now.value - start) / 1000));

        return [seconds / 3600, seconds / 60 % 60, seconds % 60]
            .map((part) => String(Math.floor(part)).padStart(2, '0'))
            .join(':');
    });

    const sumOfMinutes = computed(() => {
        let sum = 0;
        for(const task of props.tasks){
            sum += task.minutes
        }
        return sum;
    });

    const totalHours = computed(() => Math.floor(sumOfMinutes.value / 60));
    const totalMinutes = computed(() => sumOfMinutes.value % 60);

    function deleteTask(){
        router.delete(`/delete-task/${taskToDelete.value}`, {
            preserveScroll: true,
            onSuccess: () => showTaskModal.value = false,
        });
    }

    const showTaskModal = ref(false);
    const taskToDelete = ref(null);

    function openTaskModal(id){
        taskToDelete.value = id;
        showTaskModal.value = true;
    }
</script>

<template>
    <Nav/>
    <div class="min-h-[calc(100vh-4rem)] bg-app px-4 py-8 sm:px-6">
        <div class="flex flex-col gap-6 lg:flex-row">
            <form
                @submit.prevent="toggleWork"
                class="flex w-full flex-col justify-between gap-5 rounded-2xl border border-line bg-white p-6 shadow-sm lg:max-w-sm lg:self-start"
            >
                <div v-if="activeWorkSession">
                    <p class="text-sm text-muted">Pracujesz już</p>
                    <div class="mt-1 flex items-center gap-3">
                        <p class="text-3xl font-semibold tracking-tight text-ink tabular-nums">{{ workedTime }}</p>
                        <p
                            class="rounded-md px-2 py-1 text-xs font-medium"
                            :class="activeWorkSession.sessionType === 1 ? 'bg-primary-tint text-primary' : 'bg-accent-tint text-ink'"
                        >
                            {{ activeWorkSession.sessionType === 1 ? "Zdalnie" : "Z biura" }}
                        </p>
                    </div>
                    <p class="mt-1 text-sm text-muted tabular-nums">od {{ activeWorkSession.sessionStart.slice(11, 16) }}</p>
                </div>

                <fieldset v-else>
                    <legend class="mb-3 text-lg font-semibold tracking-tight text-ink">Skąd dziś pracujesz?</legend>
                    <div class="grid grid-cols-2 gap-3">
                        <label
                            for="one"
                            class="flex cursor-pointer items-center gap-2.5 rounded-lg border border-line px-3.5 py-3 text-sm font-medium text-ink transition hover:border-primary has-checked:border-primary has-checked:bg-primary-tint has-checked:text-primary has-focus-visible:ring-4 has-focus-visible:ring-primary-tint"
                        >
                            <input type="radio" id="one" value="1" v-model="workForm.sessionType" class="size-4 accent-primary outline-none" />
                            Zdalnie
                        </label>
                        <label
                            for="two"
                            class="flex cursor-pointer items-center gap-2.5 rounded-lg border border-line px-3.5 py-3 text-sm font-medium text-ink transition hover:border-primary has-checked:border-primary has-checked:bg-primary-tint has-checked:text-primary has-focus-visible:ring-4 has-focus-visible:ring-primary-tint"
                        >
                            <input type="radio" id="two" value="2" v-model="workForm.sessionType" class="size-4 accent-primary outline-none" />
                            Z biura
                        </label>
                    </div>
                </fieldset>
                <button
                    :disabled="workForm.processing"
                    class="w-full cursor-pointer rounded-lg py-2.5 text-sm font-medium transition focus-visible:outline-none focus-visible:ring-4 disabled:cursor-not-allowed disabled:opacity-60"
                    :class="activeWorkSession
                        ? 'bg-error-tint text-error hover:bg-error hover:text-white focus-visible:ring-error-tint'
                        : 'bg-primary text-white hover:bg-primary-hover focus-visible:ring-primary-tint'"
                >
                    {{ activeWorkSession ? 'Zakończ pracę' : 'Rozpocznij pracę' }}
                </button>
            </form>

            <form
                @submit.prevent="addTask"
                class="flex w-full flex-col justify-between gap-5 rounded-2xl border border-line bg-white p-6 shadow-sm"
            >
                <h2 class="text-lg font-semibold tracking-tight text-ink">Dodaj zadanie</h2>
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end">
                    <div class="flex-1">
                        <label for="description" class="mb-1.5 block text-sm font-medium text-ink">Opis</label>
                        <input
                            min="5"
                            required
                            type="text"
                            id="description"
                            v-model="taskForm.description"
                            placeholder="Co zostało zrobione?"
                            class="w-full rounded-lg border border-line bg-white px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/60 focus:border-primary focus:ring-4 focus:ring-primary-tint"
                        >
                    </div>
                    <div class="sm:w-32">
                        <label for="minutes" class="mb-1.5 block text-sm font-medium text-ink">Czas (min)</label>
                        <input
                            required
                            type="number"
                            id="minutes"
                            v-model="taskForm.minutes"
                            min="1"
                            max="750"
                            step="1"
                            placeholder="30"
                            class="w-full rounded-lg border border-line bg-white px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-muted/60 focus:border-primary focus:ring-4 focus:ring-primary-tint"
                        >
                    </div>
                    <button
                        :disabled="taskForm.processing"
                        class="w-full cursor-pointer rounded-lg bg-primary px-6 py-2.5 text-sm font-medium text-white transition hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-primary-tint disabled:cursor-not-allowed disabled:opacity-60 sm:w-auto"
                    >
                        Dodaj
                    </button>
                </div>
                <p v-if="taskForm.errors.description" class="mt-1.5 text-sm text-error">{{ taskForm.errors.description }}</p>
                <p v-if="taskForm.errors.minutes" class="mt-1.5 text-sm text-error">{{ taskForm.errors.minutes }}</p>
                <div v-if="tasks?.length" class="border-t border-line pt-5">
                    <h3 class="mb-2 text-sm font-medium text-muted">Dzisiejsze zadania</h3>
                    <div
                        v-for="task in tasks"
                        :key="task.id"
                        class="flex items-start justify-between gap-4 border-b border-line py-2.5 text-sm last:border-b-0 last:pb-0"
                    >
                        <p class="min-w-0 flex-1 text-ink wrap-anywhere">{{ task.description }}</p>
                        <p class="shrink-0 font-semibold text-ink tabular-nums">{{ task.minutes }} min</p>
                        <button
                            type="button"
                            aria-label="Usuń zadanie"
                            class="-my-1 grid size-7 shrink-0 cursor-pointer place-items-center rounded-md text-muted transition hover:bg-error-tint hover:text-error focus-visible:bg-error-tint focus-visible:text-error focus-visible:outline-none"
                            @click="openTaskModal(task.id)"
                        >
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="size-4" aria-hidden="true">
                                <path d="M18 6 6 18M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
                <p class="border-t border-line pt-2.5 text-right text-sm text-muted">
                    Razem <span class="font-semibold text-ink">{{ totalHours }} h i {{ totalMinutes }} min</span>
                </p>
            </form>
        </div>

        <div
            v-if="showTaskModal"
            role="dialog"
            aria-modal="true"
            aria-labelledby="task-modal-title"
            class="fixed inset-0 z-50 flex items-center justify-center bg-ink/40 px-4"
        >
            <div class="w-full max-w-sm rounded-2xl border border-line bg-white p-6 text-center shadow-lg">
                <h2 id="task-modal-title" class="text-lg font-semibold tracking-tight text-ink">Czy na pewno chcesz usunąć to zadanie?</h2>
                <div class="mt-6 grid grid-cols-2 gap-3">
                    <button
                        type="button"
                        @click="showTaskModal = false"
                        class="cursor-pointer rounded-lg border border-line py-2.5 text-sm font-medium text-ink transition hover:bg-app focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-primary-tint"
                    >
                        Anuluj
                    </button>
                    <button
                        type="button"
                        @click="deleteTask"
                        class="cursor-pointer rounded-lg bg-error py-2.5 text-sm font-medium text-white transition hover:bg-error/90 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-error-tint"
                    >
                        Usuń
                    </button>
                </div>
            </div>
        </div>

        <WeekView class="mt-6" :weekWorkSessions="weekWorkSessions" :week="week"/>
    </div>
</template>