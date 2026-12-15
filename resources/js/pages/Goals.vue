<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { Form, Head, Link, usePage } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import NaiveIcon from '@/components/icons/NaiveIcon.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { add } from '@/routes';

type Contribution = {
    id: number;
    amount_formatted: string;
    occurred_on: string;
    note: string | null;
};

type Goal = {
    id: number;
    name: string;
    target_amount: string;
    target_date_iso: string | null;
    target_amount_formatted: string;
    target_date: string | null;
    description: string | null;
    contributed_formatted: string;
    progress: number;
    completion_image_url: string | null;
    contributions: Contribution[];
};

const props = defineProps<{
    goals: {
        not_started: Goal[];
        ongoing: Goal[];
        completed: Goal[];
        archived: Goal[];
    };
}>();
const page = usePage();
const isAuthenticated = computed(() => page.props.auth.user !== null);

const hasGoals = computed(() =>
    Object.values(props.goals).some((goals) => goals.length > 0),
);
const startGoalOpen = ref(!hasGoals.value);
const notStartedOpen = ref(props.goals.not_started.length > 0);
const completedOpen = ref(false);
const editingGoal = ref<number | null>(null);

watch(
    () => props.goals.not_started.length,
    (count, previousCount) => {
        if (count > previousCount) {
            startGoalOpen.value = false;
            notStartedOpen.value = true;
        }
    },
);

const sections = [
    { key: 'ongoing' as const, label: 'Ongoing', collapsible: false },
    { key: 'not_started' as const, label: 'Not started', collapsible: true },
    { key: 'completed' as const, label: 'Completed', collapsible: true },
];
</script>

<template>
    <Head title="Goals" />

    <div class="flex flex-col gap-8">
        <header class="flex items-start justify-between gap-4">
            <div>
                <h1 class="mt-1 font-hand text-3xl text-foreground">Goals</h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Plans stay independent from your actual savings.
                </p>
            </div>
        </header>

        <section
            v-if="isAuthenticated"
            class="rounded-organic border border-border bg-card p-4"
        >
            <button
                type="button"
                class="flex w-full items-center justify-between gap-4 text-left"
                :aria-expanded="startGoalOpen"
                aria-controls="start-goal-form"
                @click="startGoalOpen = !startGoalOpen"
            >
                <h2 class="font-hand text-xl text-muted-foreground">
                    Start a goal
                </h2>
                <NaiveIcon
                    name="plus"
                    class="size-5 text-primary transition-transform"
                    :class="startGoalOpen ? 'rotate-45' : ''"
                />
            </button>
            <Transition name="goal-collapse">
                <Form
                    v-if="isAuthenticated && startGoalOpen"
                    id="start-goal-form"
                    action="/goals"
                    method="post"
                    class="mt-4 space-y-4 border-t border-border pt-4"
                    v-slot="{ errors, processing }"
                >
                    <div class="space-y-2">
                        <Label for="goal-name">Name</Label>
                        <Input
                            id="goal-name"
                            name="name"
                            required
                            placeholder="New laptop"
                        />
                        <InputError :message="errors.name" />
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="space-y-2">
                            <Label for="target_amount">Target amount</Label>
                            <Input
                                id="target_amount"
                                name="target_amount"
                                inputmode="decimal"
                                required
                                placeholder="60000.00"
                            />
                            <InputError :message="errors.target_amount" />
                        </div>
                        <div class="space-y-2">
                            <Label for="target_date"
                                >Target date (optional)</Label
                            >
                            <Input
                                id="target_date"
                                name="target_date"
                                type="date"
                            />
                            <InputError :message="errors.target_date" />
                        </div>
                    </div>
                    <div class="space-y-2">
                        <Label for="description">Description (optional)</Label>
                        <Input
                            id="description"
                            name="description"
                            maxlength="2000"
                            placeholder="Why this matters"
                        />
                        <InputError :message="errors.description" />
                    </div>
                    <Button
                        type="submit"
                        class="rounded-organic"
                        :disabled="processing"
                    >
                        <Spinner v-if="processing" />Create goal
                    </Button>
                </Form>
            </Transition>
        </section>

        <section
            v-for="section in sections"
            :key="section.key"
            class="space-y-3"
        >
            <button
                v-if="
                    section.collapsible && props.goals[section.key].length > 0
                "
                type="button"
                class="flex w-full items-center justify-between gap-4 text-left"
                :aria-expanded="
                    section.key === 'not_started'
                        ? notStartedOpen
                        : completedOpen
                "
                :aria-controls="`${section.key}-goals`"
                @click="
                    section.key === 'not_started'
                        ? (notStartedOpen = !notStartedOpen)
                        : (completedOpen = !completedOpen)
                "
            >
                <h2 class="font-hand text-xl text-muted-foreground">
                    {{ section.label }}
                </h2>
                <span class="flex items-center gap-2">
                    <span
                        v-if="props.goals[section.key].length"
                        class="font-sans text-sm text-muted-foreground"
                    >
                        {{ props.goals[section.key].length }}
                    </span>
                    <NaiveIcon
                        name="chevron-down"
                        class="size-5 text-primary transition-transform"
                        :class="
                            section.key === 'not_started'
                                ? notStartedOpen
                                    ? 'rotate-180'
                                    : ''
                                : completedOpen
                                  ? 'rotate-180'
                                  : ''
                        "
                    />
                </span>
            </button>
            <div v-else class="flex items-center gap-2">
                <h2 class="font-hand text-xl text-muted-foreground">
                    {{ section.label }}
                </h2>
                <span
                    v-if="props.goals[section.key].length"
                    class="font-sans text-sm text-muted-foreground"
                >
                    {{ props.goals[section.key].length }}
                </span>
            </div>
            <p
                v-if="
                    !props.goals[section.key].length &&
                    (!section.collapsible ||
                        props.goals[section.key].length === 0 ||
                        (section.key === 'not_started'
                            ? notStartedOpen
                            : completedOpen))
                "
                class="text-sm text-muted-foreground"
            >
                No goals here yet.
            </p>
            <Transition name="goal-collapse">
                <div
                    v-if="
                        !section.collapsible ||
                        (section.key === 'not_started'
                            ? notStartedOpen
                            : completedOpen)
                    "
                    :id="`${section.key}-goals`"
                    class="grid items-start gap-3 lg:grid-cols-2 lg:gap-4"
                >
                    <article
                        v-for="goal in props.goals[section.key]"
                        :key="goal.id"
                        class="rounded-organic min-w-0 space-y-4 border border-border bg-card p-4 lg:p-5"
                    >
                        <header class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="font-hand text-2xl text-foreground">
                                    {{ goal.name }}
                                </h3>
                                <p
                                    v-if="goal.description"
                                    class="text-sm text-muted-foreground"
                                >
                                    {{ goal.description }}
                                </p>
                            </div>
                            <span
                                v-if="goal.target_date"
                                class="shrink-0 text-xs text-muted-foreground"
                                >By {{ goal.target_date }}</span
                            >
                        </header>
                        <div
                            v-if="section.key !== 'completed'"
                            class="flex flex-wrap gap-2"
                        >
                            <Button
                                type="button"
                                variant="outline"
                                @click="
                                    editingGoal =
                                        editingGoal === goal.id ? null : goal.id
                                "
                            >
                                {{
                                    editingGoal === goal.id
                                        ? 'Cancel editing'
                                        : 'Edit goal'
                                }}
                            </Button>
                            <Form
                                :action="`/goals/${goal.id}`"
                                method="delete"
                                v-slot="{ processing }"
                            >
                                <Button
                                    type="submit"
                                    variant="outline"
                                    :disabled="processing"
                                    >Archive goal</Button
                                >
                            </Form>
                        </div>
                        <Form
                            v-if="editingGoal === goal.id"
                            :action="`/goals/${goal.id}`"
                            method="put"
                            class="space-y-3"
                            v-slot="{ errors, processing }"
                            @success="editingGoal = null"
                        >
                            <Label :for="`goal-name-${goal.id}`"
                                >Goal name</Label
                            >
                            <Input
                                :id="`goal-name-${goal.id}`"
                                name="name"
                                :default-value="goal.name"
                                required
                            />
                            <InputError :message="errors.name" />
                            <Label :for="`goal-target-${goal.id}`"
                                >Target amount</Label
                            >
                            <Input
                                :id="`goal-target-${goal.id}`"
                                name="target_amount"
                                inputmode="decimal"
                                :default-value="goal.target_amount"
                                required
                            />
                            <InputError :message="errors.target_amount" />
                            <Label :for="`goal-date-${goal.id}`"
                                >Target date</Label
                            >
                            <Input
                                :id="`goal-date-${goal.id}`"
                                name="target_date"
                                type="date"
                                :default-value="
                                    goal.target_date_iso ?? undefined
                                "
                            />
                            <InputError :message="errors.target_date" />
                            <Label :for="`goal-description-${goal.id}`"
                                >Description</Label
                            >
                            <Input
                                :id="`goal-description-${goal.id}`"
                                name="description"
                                :default-value="goal.description ?? undefined"
                            />
                            <InputError :message="errors.description" />
                            <Button type="submit" :disabled="processing"
                                >Save changes</Button
                            >
                        </Form>
                        <div class="space-y-2">
                            <div class="flex justify-between gap-4 text-sm">
                                <span
                                    >{{ goal.contributed_formatted }} of
                                    {{ goal.target_amount_formatted }}</span
                                >
                                <span>{{ goal.progress }}%</span>
                            </div>
                            <div
                                class="rounded-organic h-3 overflow-hidden bg-accent/30"
                                role="progressbar"
                                :aria-valuenow="goal.progress"
                                aria-valuemin="0"
                                aria-valuemax="100"
                                :aria-label="`${goal.name} progress`"
                            >
                                <div
                                    class="rounded-organic h-full bg-primary transition-all"
                                    :style="{ width: `${goal.progress}%` }"
                                />
                            </div>
                        </div>

                        <Form
                            v-if="
                                isAuthenticated && section.key !== 'completed'
                            "
                            action="/goals/contributions"
                            method="post"
                            class="space-y-3 border-t border-border pt-4"
                            v-slot="{ errors, processing }"
                        >
                            <input
                                type="hidden"
                                name="goal_id"
                                :value="goal.id"
                            />
                            <h4 class="font-hand text-lg text-muted-foreground">
                                Add contribution
                            </h4>
                            <div class="grid gap-3">
                                <Input
                                    name="amount"
                                    inputmode="decimal"
                                    required
                                    placeholder="Amount"
                                    aria-label="Contribution amount"
                                />
                            </div>
                            <Input
                                name="note"
                                maxlength="255"
                                placeholder="Note (optional)"
                            />
                            <InputError :message="errors.amount" />
                            <Button
                                type="submit"
                                variant="outline"
                                class="rounded-organic"
                                :disabled="processing"
                            >
                                <Spinner v-if="processing" />Save contribution
                            </Button>
                        </Form>

                        <Form
                            v-if="
                                isAuthenticated &&
                                section.key === 'ongoing' &&
                                goal.progress >= 100
                            "
                            :action="`/goals/${goal.id}/complete`"
                            method="post"
                            enctype="multipart/form-data"
                            class="space-y-3 border-t border-border pt-4"
                            v-slot="{ errors, processing }"
                        >
                            <h4 class="font-hand text-lg text-muted-foreground">
                                Mark complete
                            </h4>
                            <Label :for="`completion-image-${goal.id}`"
                                >Completion image (optional)</Label
                            >
                            <Input
                                :id="`completion-image-${goal.id}`"
                                name="completion_image"
                                type="file"
                                accept="image/jpeg,image/png,image/webp"
                            />
                            <InputError :message="errors.completion" />
                            <InputError :message="errors.completion_image" />
                            <Button
                                type="submit"
                                class="rounded-organic"
                                :disabled="processing"
                            >
                                <Spinner v-if="processing" />Celebrate
                                completion
                            </Button>
                        </Form>

                        <div
                            v-if="goal.completion_image_url"
                            class="rounded-organic overflow-hidden border border-border"
                        >
                            <img
                                :src="goal.completion_image_url"
                                :alt="`${goal.name} completion`"
                                class="max-h-64 w-full object-cover"
                            />
                        </div>

                        <details
                            v-if="goal.contributions.length"
                            class="text-sm"
                        >
                            <summary
                                class="cursor-pointer text-muted-foreground"
                            >
                                {{ goal.contributions.length }}
                                contribution<span
                                    v-if="goal.contributions.length !== 1"
                                    >s</span
                                >
                            </summary>
                            <ul class="mt-2 space-y-2">
                                <li
                                    v-for="contribution in goal.contributions"
                                    :key="contribution.id"
                                    class="flex justify-between gap-4"
                                >
                                    <span>{{ contribution.occurred_on }}</span>
                                    <span class="flex items-center gap-2">
                                        <span class="font-money">{{
                                            contribution.amount_formatted
                                        }}</span>
                                        <Form
                                            :action="`/goals/contributions/${contribution.id}`"
                                            method="delete"
                                        >
                                            <button
                                                type="submit"
                                                class="text-xs text-destructive"
                                                :aria-label="`Void contribution from ${contribution.occurred_on}`"
                                            >
                                                Void
                                            </button>
                                        </Form>
                                    </span>
                                </li>
                            </ul>
                        </details>
                    </article>
                </div>
            </Transition>
        </section>
        <details v-if="goals.archived.length" class="space-y-3">
            <summary class="cursor-pointer font-hand text-xl">
                Archived goals
            </summary>
            <Form
                v-for="goal in goals.archived"
                :key="goal.id"
                :action="`/goals/${goal.id}/restore`"
                method="post"
                class="flex items-center justify-between gap-3"
                v-slot="{ processing }"
            >
                <span>{{ goal.name }}</span>
                <Button type="submit" variant="outline" :disabled="processing"
                    >Restore goal</Button
                >
            </Form>
        </details>
    </div>
</template>

<style scoped>
.goal-collapse-enter-active,
.goal-collapse-leave-active {
    max-height: 100rem;
    overflow: hidden;
    transition:
        max-height 250ms ease,
        opacity 200ms ease,
        transform 250ms ease;
}

.goal-collapse-enter-from,
.goal-collapse-leave-to {
    max-height: 0;
    opacity: 0;
    transform: translateY(-0.5rem);
}
</style>
