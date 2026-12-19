<script setup lang="ts">
import { CalendarRange } from '@lucide/vue';
import Button from '../ui/button/Button.vue';

const emit = defineEmits<{ open: [value: boolean] }>()
</script>

<template>
    <div class="flex w-full flex-col px-3 py-3">
        <div class="flex items-center gap-2">
            <CalendarRange class="size-4 text-primary" />

            <span class="text-lg font-semibold">
                Tour Schedules
            </span>
        </div>

        <p class="text-xs leading-relaxed text-muted-foreground">
            Manage departure dates, booking deadlines, pricing,
            and flight information.
        </p>
    </div>
    <div class="flex items-center gap-2">
        <Button variant="outline" class="text-muted-foreground" @click="emit('open', true)">
            Add dates
        </Button>
    </div>
</template>