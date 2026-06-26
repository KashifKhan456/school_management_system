<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout title="Dashboard">
        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border bg-card text-card-foreground shadow">
                <div class="p-6 flex flex-row items-center justify-between space-y-0 pb-2">
                    <h3 class="tracking-tight text-sm font-medium">Total Students</h3>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="h-4 w-4 text-muted-foreground"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                </div>
                <div class="p-6 pt-0">
                    <div class="text-2xl font-bold">0</div>
                    <p class="text-xs text-muted-foreground">+0% from last month</p>
                </div>
            </div>
            <!-- More stat cards can be added here -->
        </div>

        <div class="mt-6 rounded-xl border bg-card text-card-foreground shadow">
             <div class="p-6">
                <div class="text-gray-900">You're logged in, {{ $page.props.auth.user.name }}!</div>
            </div>
        </div>
    </AppLayout>
</template>
