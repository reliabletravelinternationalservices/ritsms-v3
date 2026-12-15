<script setup lang="ts">
import {
    ArrowLeft,
    CalendarDays,
} from '@lucide/vue'

import { Button } from '@/components/ui/button'

const emit = defineEmits<{
    back: []
}>()
</script>

<template>
    <header class="border-b bg-background px-4 py-5 sm:px-6">
        <div class="mx-auto flex w-full max-w-5xl items-center gap-3">

            <Button type="button" variant="ghost" size="icon" class="shrink-0 text-muted-foreground" title="Go back"
                @click="emit('back')">
                <ArrowLeft class="size-4" />
            </Button>

            <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                <CalendarDays class="size-5" />
            </div>

            <div class="min-w-0">
                <h1 class="text-lg font-semibold tracking-tight">
                    Manage Itinerary
                </h1>

                <p class="truncate text-sm text-muted-foreground">
                    Organize your tour's daily activities and schedule.
                </p>
            </div>

        </div>
    </header>
</template>
