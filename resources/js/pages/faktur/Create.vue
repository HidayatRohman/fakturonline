<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ref, reactive } from 'vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { store as fakturStore, index as fakturIndex } from '@/routes/faktur';
import { type BreadcrumbItem } from '@/types';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Faktur', href: fakturIndex().url },
    { title: 'Tambah' },
];
const errors = reactive<Record<string, string | undefined>>({});
const processing = ref(false);
const form = reactive({
    nomor: '',
    tanggal: '',
    pelanggan: '',
    total: '',
    keterangan: '',
});
</script>

<template>
    <Head title="Tambah Faktur" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-4 max-w-2xl space-y-6">
            <div class="space-y-6">
                <div class="grid gap-2">
                    <Label for="nomor">Nomor</Label>
                    <Input id="nomor" name="nomor" placeholder="Nomor Faktur" v-model="form.nomor" required />
                    <InputError class="mt-2" :message="errors.nomor" />
                </div>
                <div class="grid gap-2">
                    <Label for="tanggal">Tanggal</Label>
                    <Input id="tanggal" name="tanggal" type="date" v-model="form.tanggal" required />
                    <InputError class="mt-2" :message="errors.tanggal" />
                </div>
                <div class="grid gap-2">
                    <Label for="pelanggan">Pelanggan</Label>
                    <Input id="pelanggan" name="pelanggan" placeholder="Nama pelanggan" v-model="form.pelanggan" />
                    <InputError class="mt-2" :message="errors.pelanggan" />
                </div>
                <div class="grid gap-2">
                    <Label for="total">Total</Label>
                    <Input id="total" name="total" type="number" step="0.01" min="0" v-model="form.total" required />
                    <InputError class="mt-2" :message="errors.total" />
                </div>
                <div class="grid gap-2">
                    <Label for="keterangan">Keterangan</Label>
                    <Input id="keterangan" name="keterangan" placeholder="Keterangan (opsional)" v-model="form.keterangan" />
                    <InputError class="mt-2" :message="errors.keterangan" />
                </div>
                <div class="flex gap-2">
                    <Link :href="fakturStore()" method="post" :data="form" as="button">
                        <Button :disabled="processing">Simpan</Button>
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
