<script setup>
import AppLayout from '@/Layouts/AuthenticatedLayout.vue'
import { useForm } from '@inertiajs/vue3'
import { Button } from '@/Components/ui/button'
import { Input } from '@/Components/ui/input'
import { Label } from '@/Components/ui/label'
import { Card, CardHeader, CardTitle, CardContent, CardFooter } from '@/Components/ui/card'
import { Select, SelectTrigger, SelectContent, SelectItem, SelectValue } from '@/Components/ui/select'

const props = defineProps({
  person: Object,
  entities: Array
})

const form = useForm({
  entity_id: props.person.data.entity_id,
  name: props.person.data.name,
  email: props.person.data.email,
  phone: props.person.data.phone,
  position: props.person.data.position,
  notes: props.person.data.notes
})

function submit() {
  form.put(`/people/${props.person.data.id}`)
}
</script>

<template>
  <AppLayout>
    <template #title>Editar Pessoa</template>

    <Card class="max-w-xl mx-auto">
      <CardHeader>
        <CardTitle>Editar Pessoa</CardTitle>
      </CardHeader>

      <form @submit.prevent="submit">
        <CardContent class="space-y-4">

          <div>
            <Label>Entidade</Label>
            <Select :modelValue="form.entity_id" @update:modelValue="val => form.entity_id = val">
              <SelectTrigger>
                <SelectValue placeholder="Selecione uma entidade" />
              </SelectTrigger>
              <SelectContent>
                <SelectItem
                  v-for="entity in props.entities"
                  :key="entity.id"
                  :value="entity.id"
                >
                  {{ entity.name }}
                </SelectItem>
              </SelectContent>
            </Select>
            <p v-if="form.errors.entity_id" class="text-red-500 text-sm mt-1">{{ form.errors.entity_id }}</p>
          </div>

          <div>
            <Label>Nome</Label>
            <Input :value="form.name" @input="form.name = $event.target.value"
              :class="form.errors.name ? 'border-red-500' : ''" />
            <p v-if="form.errors.name" class="text-red-500 text-sm mt-1">{{ form.errors.name }}</p>
          </div>

          <div>
            <Label>Email</Label>
            <Input :value="form.email" @input="form.email = $event.target.value"
              :class="form.errors.email ? 'border-red-500' : ''" />
            <p v-if="form.errors.email" class="text-red-500 text-sm mt-1">{{ form.errors.email }}</p>
          </div>

          <div>
            <Label>Telefone</Label>
            <Input :value="form.phone" @input="form.phone = $event.target.value"
              :class="form.errors.phone ? 'border-red-500' : ''" />
            <p v-if="form.errors.phone" class="text-red-500 text-sm mt-1">{{ form.errors.phone }}</p>
          </div>

          <div>
            <Label>Cargo</Label>
            <Input :value="form.position" @input="form.position = $event.target.value"
              :class="form.errors.position ? 'border-red-500' : ''" />
            <p v-if="form.errors.position" class="text-red-500 text-sm mt-1">{{ form.errors.position }}</p>
          </div>

          <div>
            <Label>Notas</Label>
            <Input :value="form.notes" @input="form.notes = $event.target.value"
              :class="form.errors.notes ? 'border-red-500' : ''" />
            <p v-if="form.errors.notes" class="text-red-500 text-sm mt-1">{{ form.errors.notes }}</p>
          </div>

        </CardContent>

        <CardFooter class="justify-end">
          <Button type="submit" :disabled="form.processing">Guardar</Button>
        </CardFooter>
      </form>
    </Card>
  </AppLayout>
</template>