<script setup>
import AppLayout from '@/Layouts/AuthenticatedLayout.vue'
import { useForm } from '@inertiajs/vue3'
import { Button } from '@/Components/ui/button'
import { Input } from '@/Components/ui/input'
import { Label } from '@/Components/ui/label'

const form = useForm({
  name: '',
  sku: '',
  price: 0,
})

function submit() {
  form.post('/products')
}
</script>

<template>
  <AppLayout>
    <template #title>Novo Produto</template>

    <div class="p-4 max-w-xl space-y-4">
      <div>
        <Label>Nome</Label>
        <Input v-model="form.name" />
      </div>
      <div>
        <Label>SKU</Label>
        <Input v-model="form.sku" />
      </div>
      <div>
        <Label>Preço</Label>
        <Input v-model="form.price" type="number" step="0.01" />
      </div>
      <Button @click="submit" :disabled="form.processing">Guardar</Button>
    </div>
  </AppLayout>
</template>
