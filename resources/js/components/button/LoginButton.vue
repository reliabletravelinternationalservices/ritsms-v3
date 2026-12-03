<script setup lang="ts">
import { KeyRound } from '@lucide/vue';

</script>

<template>
    <a :href="route('client.auth.login.index')" aria-label="Open account portal">
        <button
            class="flex items-center gap-2 px-4 py-4 text-[var(--muted-custom)] h-8 border-2 border-[var(--muted-custom)] hover:text-[var(--tertiary-custom)] hover:border-[var(--tertiary-custom)] ease-in duration-75">
            <span class="font-roboto text-xs md:text-sm">
                Login
            </span>

            <KeyRound class="size-5" />
        </button>
    </a>
</template>