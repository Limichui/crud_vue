<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Formulario de creación de usuario',
                href: '/users/create',
            },
        ],
    },
});
</script>

<template>
    <Head title="Formulario de creación de usuario" />

    <div class="flex flex-col gap-4 p-4">
        <div class="flex items-center justify-between gap-4">
            <h1 class="text-2xl font-bold">Formulario de creación de usuario</h1>
        </div>
        
    </div> 
</template>
