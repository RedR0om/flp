<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

type Classroom = {
    id: number;
    name: string;
    eligible: number | null;
    reached: number | null;
    concern: string | null;
    status: string;
};

defineProps<{
    school: string | null;
    totals: {
        classrooms: number;
        eligible: number;
        reached: number;
        status: string;
    };
    classrooms: Classroom[];
}>();

defineOptions({
    layout: { breadcrumbs: [{ title: 'System overview', href: '/dashboard' }] },
});
</script>

<template>
    <Head title="System overview" />

    <div class="flex flex-col gap-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-[#0a5c9e]">System overview</h1>
            <p class="text-sm text-[#5a6f86]">
                {{ school ? `Classroom totals for ${school} come from the contributions saved on this account.` : 'This account is not assigned to a school yet.' }}
            </p>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <article class="rounded-2xl border border-[#e6e0d3] bg-[#fffdf8] px-4 py-3">
                <span class="text-sm text-[#5a6f86]">Assigned classrooms</span>
                <b class="mt-1 block text-3xl tabular-nums" data-test="teacher-classrooms">{{ totals.classrooms }}</b>
            </article>
            <article class="rounded-2xl border border-[#e6e0d3] bg-[#fffdf8] px-4 py-3">
                <span class="text-sm text-[#5a6f86]">Eligible learners</span>
                <b class="mt-1 block text-3xl tabular-nums">{{ totals.eligible }}</b>
            </article>
            <article class="rounded-2xl border border-[#e6e0d3] bg-[#fffdf8] px-4 py-3">
                <span class="text-sm text-[#5a6f86]">Classroom reached</span>
                <b class="mt-1 block text-3xl tabular-nums">{{ totals.reached }}</b>
            </article>
            <article class="rounded-2xl border border-[#e6e0d3] bg-[#fffdf8] px-4 py-3">
                <span class="text-sm text-[#5a6f86]">Latest decision</span>
                <b class="mt-1 block text-3xl" data-test="teacher-status">{{ totals.status }}</b>
            </article>
        </div>

        <section class="overflow-auto rounded-2xl border border-[#e6e0d3] bg-[#fffdf8]">
            <div class="flex items-center justify-between gap-3 border-b-2 border-[#0a5c9e] px-4 py-3">
                <h2 class="text-xs font-extrabold tracking-wide text-[#0a5c9e] uppercase">Assigned classrooms</h2>
                <Link href="/classroom-contribution" class="text-sm font-semibold text-[#0a5c9e]">Classroom contribution</Link>
            </div>
            <p v-if="classrooms.length === 0" class="px-4 py-6 text-sm text-[#5a6f86]">
                No classroom is assigned yet. A school head adds a section for this school first.
            </p>
            <table v-else class="w-full min-w-[640px] text-sm">
                <thead class="text-left text-xs text-[#5a6f86]">
                    <tr>
                        <th class="px-3 py-3">Classroom</th>
                        <th class="px-3 py-3">Eligible</th>
                        <th class="px-3 py-3">Reached</th>
                        <th class="px-3 py-3">Concern</th>
                        <th class="px-3 py-3">Decision</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="classroom in classrooms" :key="classroom.id" class="border-t border-[#e6e0d3]">
                        <td class="px-3 py-2.5 font-medium">{{ classroom.name }}</td>
                        <td class="px-3 py-2.5 tabular-nums">{{ classroom.eligible ?? '—' }}</td>
                        <td class="px-3 py-2.5 tabular-nums">{{ classroom.reached ?? '—' }}</td>
                        <td class="px-3 py-2.5">{{ classroom.concern ?? '—' }}</td>
                        <td class="px-3 py-2.5">{{ classroom.status }}</td>
                    </tr>
                </tbody>
            </table>
        </section>
    </div>
</template>
