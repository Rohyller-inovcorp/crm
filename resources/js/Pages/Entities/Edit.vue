<script setup>
import AppLayout from '@/Layouts/AuthenticatedLayout.vue'
import { useForm } from '@inertiajs/vue3'
import { Button } from '@/Components/ui/button'
import { Input } from '@/Components/ui/input'
import { Label } from '@/Components/ui/label'
import {
  Select,
  SelectTrigger,
  SelectValue,
  SelectContent,
  SelectItem
} from '@/Components/ui/select'
import { Card, CardHeader, CardTitle, CardContent, CardFooter } from '@/Components/ui/card'

const props = defineProps({
  entity: Object
})

const form = useForm({
  name: props.entity.data.name,
  vat: props.entity.data.vat,
  email: props.entity.data.email,
  phone: props.entity.data.phone,
  address: props.entity.data.address,
  status: props.entity.data.status || null
})

function submit() {
  form.put(`/entities/${props.entity.data.id}`)
}
</script>

<template>
  <AppLayout>
    <template #title>Editar Entidade</template>

    <Card class="max-w-xl mx-auto">
      <CardHeader>
        <CardTitle>Editar Entidade</CardTitle>
      </CardHeader>

      <form @submit.prevent="submit">
        <CardContent class="space-y-4">
          <div>
            <Label>Nome</Label>
            <Input v-model="form.name"
              :class="form.errors.name ? 'border-red-500' : ''" />
            <p v-if="form.errors.name" class="text-red-500 text-sm mt-1">{{ form.errors.name }}</p>
          </div>

          <div>
            <Label>Email</Label>
            <Input v-model="form.email"
              :class="form.errors.email ? 'border-red-500' : ''" />
            <p v-if="form.errors.email" class="text-red-500 text-sm mt-1">{{ form.errors.email }}</p>
          </div>

          <div>
            <Label>Telefone</Label>
            <Input v-model="form.phone"
              :class="form.errors.phone ? 'border-red-500' : ''" />
            <p v-if="form.errors.phone" class="text-red-500 text-sm mt-1">{{ form.errors.phone }}</p>
          </div>

          <div>
            <Label>VAT</Label>
            <Input v-model="form.vat"
              :class="form.errors.vat ? 'border-red-500' : ''" />
            <p v-if="form.errors.vat" class="text-red-500 text-sm mt-1">{{ form.errors.vat }}</p>
          </div>

          <div>
            <Label>Endereço</Label>
            <Input v-model="form.address"
              :class="form.errors.address ? 'border-red-500' : ''" />
            <p v-if="form.errors.address" class="text-red-500 text-sm mt-1">{{ form.errors.address }}</p>
          </div>

          <div>
            <Label>Status</Label>
            <Select :modelValue="form.status" @update:modelValue="val => form.status = val === 'all' ? null : val">
              <SelectTrigger>
                <SelectValue placeholder="Selecione o status" />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="active">Ativo</SelectItem>
                <SelectItem value="inactive">Inativo</SelectItem>
              </SelectContent>
            </Select>
            <p v-if="form.errors.status" class="text-red-500 text-sm mt-1">{{ form.errors.status }}</p>
          </div>
        </CardContent>

        <CardFooter class="justify-end">
          <Button type="submit" :disabled="form.processing">Guardar</Button>
        </CardFooter>
      </form>
    </Card>
  </AppLayout>
</template>