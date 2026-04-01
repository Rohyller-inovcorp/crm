<script setup>
import AppLayout from '@/Layouts/AuthenticatedLayout.vue'
import { useForm } from '@inertiajs/vue3'

// ShadcnVue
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

const form = useForm({
  name: '',
  vat: '',
  email: '',
  phone: '',
  address: '',
  status: ''
})

function submit() {
  form.post('/entities')
}
</script>

<template>
  <AppLayout>
    <template #title>Criar Entidade</template>

    <Card class="max-w-xl mx-auto">
      <CardHeader>
        <CardTitle>Nova Entidade</CardTitle>
      </CardHeader>
      <form @submit.prevent="submit">
        <CardContent class="space-y-4">
          <div>
            <Label>Nome</Label>
            <Input :value="form.name" @input="form.name = $event.target.value"
              :class="form.errors.name ? 'border-red-500' : ''" />
            <p v-if="form.errors.name" class="text-red-500 text-sm mt-1">
              {{ form.errors.name }}
            </p>
          </div>

          <div>
            <Label>Email</Label>
            <Input :value="form.email" @input="form.email = $event.target.value"
              :class="form.errors.email ? 'border-red-500' : ''" />
            <p v-if="form.errors.email" class="text-red-500 text-sm mt-1">
              {{ form.errors.email }}
            </p>
          </div>

          <div>
            <Label>Telefone</Label>
            <Input :value="form.phone" @input="form.phone = $event.target.value"
              :class="form.errors.phone ? 'border-red-500' : ''" />
            <p v-if="form.errors.phone" class="text-red-500 text-sm mt-1">
              {{ form.errors.phone }}
            </p>
          </div>

          <div>
            <Label>VAT</Label>
            <Input :value="form.vat" @input="form.vat = $event.target.value"
              :class="form.errors.vat ? 'border-red-500' : ''" />
            <p v-if="form.errors.vat" class="text-red-500 text-sm mt-1">
              {{ form.errors.vat }}
            </p>
          </div>

          <div>
            <Label>Endereço</Label>
            <Input :value="form.address" @input="form.address = $event.target.value"
              :class="form.errors.address ? 'border-red-500' : ''" />
            <p v-if="form.errors.address" class="text-red-500 text-sm mt-1">
              {{ form.errors.address }}
            </p>
          </div>
          <Select :modelValue="form.status" @update:modelValue="val => form.status = val">
            <SelectTrigger>
              <SelectValue placeholder="Selecione o status" />
            </SelectTrigger>
            <SelectContent>
              <SelectItem value="ativo">Ativo</SelectItem>
              <SelectItem value="inativo">Inativo</SelectItem>
            </SelectContent>
          </Select>
        </CardContent>

        <CardFooter class="justify-end">
          <Button type="submit" :disabled="form.processing">Guardar</Button>
        </CardFooter>
      </form>
    </Card>
  </AppLayout>
</template>
