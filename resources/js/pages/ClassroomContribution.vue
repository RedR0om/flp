<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { watch } from 'vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

type Classroom = {
    id: number;
    name: string;
};

type Contribution = {
    id: number;
    classroom: string | null;
    eligible: number;
    reached: number;
    concern: string;
    status: string;
    submitted_at: string | null;
};

const props = defineProps<{
    school: string | null;
    classrooms: Classroom[];
    concerns: string[];
    contributions: Contribution[];
}>();

defineOptions({
    layout: { breadcrumbs: [{ title: 'Classroom contribution', href: '/classroom-contribution' }] },
});

const form = useForm({
    section_id: props.classrooms[0]?.id ?? '',
    learners_eligible: '',
    learners_reached: '',
    concern: props.concerns[0] ?? '',
});

watch(
    () => props.classrooms,
    (classrooms) => {
        if (form.section_id === '' && classrooms[0]) {
            form.section_id = classrooms[0].id;
        }
    },
);

function save() {
    form.post('/classroom-contribution', {
        preserveScroll: true,
        onSuccess: () => {
            form.learners_eligible = '';
            form.learners_reached = '';
        },
    });
}
</script>

<template>
    <Head title="Classroom contribution" />

    <div class="flex flex-col gap-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-[#0a5c9e]">Classroom contribution</h1>
            <p class="text-sm text-[#5a6f86]">
                {{ school ? `Save the reach and concern for a classroom at ${school} A saved contribution stays pending until it is reviewed.` : 'This account is not assigned to a school yet.' }}
            </p>
        </div>

        <form
            v-if="classrooms.length"
            class="grid gap-3 rounded-2xl border border-[#e6e0d3] bg-[#fffdf8] p-4 md:grid-cols-2"
            @submit.prevent="save"
        >
            <div class="grid gap-1">
                <Label for="classroom">Classroom</Label>
                <select
                    id="classroom"
                    v-model="form.section_id"
                    required
                    data-test="contribution-classroom"
                    class="h-9 rounded-md border border-[#e6e0d3] bg-white px-3 text-sm"
                >
                    <option v-for="classroom in classrooms" :key="classroom.id" :value="classroom.id">
                        {{ classroom.name }}
                    </option>
                </select>
                <InputError :message="form.errors.section_id" />
            </div>
            <div class="grid gap-1">
                <Label for="concern">Concern</Label>
                <select
                    id="concern"
                    v-model="form.concern"
                    required
                    data-test="contribution-concern"
                    class="h-9 rounded-md border border-[#e6e0d3] bg-white px-3 text-sm"
                >
                    <option v-for="concern in concerns" :key="concern" :value="concern">{{ concern }}</option>
                </select>
                <InputError :message="form.errors.concern" />
            </div>
            <div class="grid gap-1">
                <Label for="eligible">Eligible learners</Label>
                <Input id="eligible" v-model="form.learners_eligible" type="number" min="0" required data-test="contribution-eligible" />
                <InputError :message="form.errors.learners_eligible" />
            </div>
            <div class="grid gap-1">
                <Label for="reached">Classroom reached</Label>
                <Input id="reached" v-model="form.learners_reached" type="number" min="0" required data-test="contribution-reached" />
                <InputError :message="form.errors.learners_reached" />
            </div>
            <div class="md:col-span-2">
                <Button type="submit" :disabled="form.processing" data-test="save-contribution">Save classroom contribution</Button>
            </div>
        </form>
        <p v-else class="rounded-2xl border border-[#e6e0d3] bg-[#fffdf8] px-4 py-6 text-sm text-[#5a6f86]">
            No classroom is assigned yet. A school head adds a section for this school first.
        </p>

        <section class="overflow-auto rounded-2xl border border-[#e6e0d3] bg-[#fffdf8]" data-test="contribution-history">
            <h2 class="border-b-2 border-[#0a5c9e] px-4 py-3 text-xs font-extrabold tracking-wide text-[#0a5c9e] uppercase">Contribution history</h2>
            <p v-if="contributions.length === 0" class="px-4 py-6 text-sm text-[#5a6f86]">No classroom contribution has been saved yet.</p>
            <table v-else class="w-full min-w-[720px] text-sm">
                <thead class="text-left text-xs text-[#5a6f86]">
                    <tr>
                        <th class="px-3 py-3">When</th>
                        <th class="px-3 py-3">Classroom</th>
                        <th class="px-3 py-3">Eligible</th>
                        <th class="px-3 py-3">Reached</th>
                        <th class="px-3 py-3">Concern</th>
                        <th class="px-3 py-3">Decision</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="contribution in contributions" :key="contribution.id" class="border-t border-[#e6e0d3]">
                        <td class="px-3 py-2.5">{{ contribution.submitted_at }}</td>
                        <td class="px-3 py-2.5 font-medium">{{ contribution.classroom }}</td>
                        <td class="px-3 py-2.5 tabular-nums">{{ contribution.eligible }}</td>
                        <td class="px-3 py-2.5 tabular-nums">{{ contribution.reached }}</td>
                        <td class="px-3 py-2.5">{{ contribution.concern }}</td>
                        <td class="px-3 py-2.5">{{ contribution.status }}</td>
                    </tr>
                </tbody>
            </table>
        </section>
    </div>
</template>
