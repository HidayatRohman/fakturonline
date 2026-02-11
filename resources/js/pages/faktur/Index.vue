<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Separator } from '@/components/ui/separator';
import AppLayout from '@/layouts/AppLayout.vue';
import { index as fakturIndex, create as fakturCreate, edit as fakturEdit, destroy as fakturDestroy } from '@/routes/faktur';
import { type BreadcrumbItem } from '@/types';

type Props = {
    fakturs: {
        data: Array<{
            id: number;
            nomor: string;
            tanggal: string;
            pelanggan?: string | null;
            total: string;
        }>;
        links: Array<{ url: string | null; label: string; active: boolean }>;
    };
};

defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Faktur', href: fakturIndex().url },
];
</script>

<template>
    <Head title="Faktur" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-4 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold">Daftar Faktur</h2>
                <Link :href="fakturCreate()">
                    <Button>Tambah</Button>
                </Link>
            </div>
            <Separator />
            <div class="overflow-x-auto border rounded-lg">
                <table class="min-w-full text-sm">
                    <thead class="bg-muted/50">
                        <tr>
                            <th class="px-4 py-2 text-left">Nomor</th>
                            <th class="px-4 py-2 text-left">Tanggal</th>
                            <th class="px-4 py-2 text-left">Pelanggan</th>
                            <th class="px-4 py-2 text-right">Total</th>
                            <th class="px-4 py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="f in fakturs.data" :key="f.id" class="border-t">
                            <td class="px-4 py-2">{{ f.nomor }}</td>
                            <td class="px-4 py-2">{{ f.tanggal }}</td>
                            <td class="px-4 py-2">{{ f.pelanggan }}</td>
                            <td class="px-4 py-2 text-right">{{ f.total }}</td>
                            <td class="px-4 py-2">
                                <div class="flex gap-2 justify-center">
                                    <Link :href="fakturEdit({ faktur: f.id })">
                                        <Button variant="secondary" size="sm">Edit</Button>
                                    </Link>
                                    <Link :href="fakturDestroy({ faktur: f.id })" method="delete" as="button">
                                        <Button variant="destructive" size="sm">Hapus</Button>
                                    </Link>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="flex gap-2">
                <Link v-for="l in fakturs.links" :key="l.label" :href="l.url || '#'" preserve-scroll>
                    <Button :variant="l.active ? 'default' : 'secondary'" size="sm">{{ l.label }}</Button>
                </Link>
            </div>
        </div>
    </AppLayout>
</template>
