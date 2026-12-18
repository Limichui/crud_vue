<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import {create} from '@/actions/App/Http/Controllers/UserController';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Usuarios',
                href: '/users',
            },
        ],
    },
});
</script>

<template>
    <Head title="Listado de usuarios" />

    <div class="flex flex-col gap-4 p-4">
        <div class="flex items-center justify-between gap-4">
            <h1 class="text-2xl font-bold">Listado de usuarios</h1>
            <Button as-child size="sm" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                <Link :href="create.url()">Crear usuario</Link>
            </Button>
        </div>
        
    </div> 
</template>
