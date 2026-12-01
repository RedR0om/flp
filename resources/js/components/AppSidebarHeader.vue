<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { Menu } from '@lucide/vue';
import { computed } from 'vue';
import UserMenuContent from '@/components/UserMenuContent.vue';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { useSidebar } from '@/components/ui/sidebar';
import { getInitials } from '@/composables/useInitials';
import type { BreadcrumbItem, User } from '@/types';

withDefaults(
    defineProps<{
        breadcrumbs?: BreadcrumbItem[];
    }>(),
    {
        breadcrumbs: () => [],
    },
);

const page = usePage();
const { toggleSidebar } = useSidebar();
const user = computed(() => page.props.auth.user as User);

const roleLabels: Record<string, string> = {
    division_admin: 'Division Admin',
    sds: 'SDS',
    psds: 'PSDS',
    school_head: 'School head',
    flp_focal: 'FLP focal',
    oic: 'OIC',
    teacher: 'Teacher',
};

const roleLabel = computed(() => {
    const names = user.value.role_names;
    const roles = Array.isArray(names) ? names.filter((name): name is string => typeof name === 'string') : [];

    if (roles.length === 0) {
        return 'Signed in';
    }

    return roles.map((role) => roleLabels[role] ?? role).join(', ');
});
</script>

<template>
    <header
        class="sticky top-0 z-30 flex h-12 shrink-0 items-center gap-3 border-b border-[#e6e0d3] bg-[#fffdf8] px-3 sm:px-4"
    >
        <button
            type="button"
            class="inline-flex size-8 shrink-0 items-center justify-center rounded-md text-[#12304f] hover:bg-[#e7f1fa]"
            aria-label="Toggle sidebar"
            @click="toggleSidebar"
        >
            <Menu class="size-5" />
        </button>

        <p class="min-w-0 flex-1 truncate text-[11px] font-extrabold tracking-wide text-[#12304f] uppercase sm:text-sm">
            Flexible Learning Program – SDO Taguig City and Pateros
        </p>

        <div class="flex shrink-0 items-center gap-1.5 sm:gap-3">
            <DropdownMenu>
                <DropdownMenuTrigger
                    class="flex items-center gap-2 rounded-full pr-1 pl-0.5 hover:bg-[#e7f1fa] md:pr-2"
                >
                    <Avatar class="size-8">
                        <AvatarImage v-if="user.avatar" :src="user.avatar" :alt="user.name" />
                        <AvatarFallback class="bg-[#0a5c9e] text-xs font-semibold text-white">
                            {{ getInitials(user.name) }}
                        </AvatarFallback>
                    </Avatar>
                    <span class="hidden text-left leading-tight md:block">
                        <span class="block max-w-44 truncate text-xs font-bold tracking-wide text-[#12304f] uppercase">
                            {{ user.name }}
                        </span>
                        <span class="block text-[11px] text-[#5a6f86]">{{ roleLabel }}</span>
                    </span>
                </DropdownMenuTrigger>
                <DropdownMenuContent align="end" class="w-56">
                    <UserMenuContent :user="user" />
                </DropdownMenuContent>
            </DropdownMenu>
        </div>
    </header>
</template>
