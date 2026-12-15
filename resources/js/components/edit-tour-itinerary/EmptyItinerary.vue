<script setup lang="ts">
import {
    CalendarDays,
    Sparkles,
} from '@lucide/vue'
</script>

<template>
    <div
        class="flex flex-col items-center justify-center rounded-xl border border-dashed bg-muted/10 px-5 py-16 text-center">

        <div
            class="mb-5 flex size-14 items-center justify-center rounded-2xl bg-primary/10 text-primary ring-1 ring-primary/10">
            <CalendarDays class="size-7" />
        </div>

        <div class="flex items-center gap-2">
            <h3 class="text-sm font-semibold">
                Your itinerary is empty
            </h3>

            <Sparkles class="size-3.5 text-amber-500" />
        </div>

        <p class="mt-2 max-w-sm text-sm leading-relaxed text-muted-foreground">
            Start planning your tour by adding daily activities, destinations, and schedules.
        </p>

        <p class="mt-5 text-xs text-muted-foreground">
            Use the <span class="font-medium text-foreground">Add Day</span> button above to get started.
        </p>

    </div>
</template>
