<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { useForm } from '@inertiajs/vue3'

// ShadcnVue
import { Button } from '@/Components/ui/button'
import { Input } from '@/Components/ui/input'
import { Label } from '@/Components/ui/label'
import { Card, CardHeader, CardTitle, CardContent, CardFooter } from '@/Components/ui/card'
import { Select, SelectTrigger, SelectContent, SelectItem, SelectValue } from '@/Components/ui/select'

const props = defineProps({
  entities: Array
})

const form = useForm({
  entity_id: '',
  name: '',
  email: '',
  phone: '',
  position: '',
  notes: ''
})

function submit() {
  form.post('/people')
}
</script>

<template>
  <AppLayout>
    <template #title>Criar Pessoa</template>

    <Card class="max-w-xl mx-auto">
      <CardHeader>
        <CardTitle>Nova Pessoa</CardTitle>
      </CardHeader>

      <CardContent class="space-y-4">
        <div>
          <Label>Entidade</Label>
          <Select v-model="form.entity_id">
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
        </div>

        <div>
          <Label>Nome</Label>
          <Input v-model="form.name" />
        </div>

        <div>
          <Label>Email</Label>
          <Input v-model="form.email" />
        </div>

        <div>
          <Label>Telefone</Label>
          <Input v-model="form.phone" />
        </div>

        <div>
          <Label>Cargo</Label>
          <Input v-model="form.position" />
        </div>

        <div>
          <Label>Notas</Label>
          <Input v-model="form.notes" />
        </div>
      </CardContent>

      <CardFooter class="justify-end">
        <Button @click="submit" :disabled="form.processing">Guardar</Button>
      </CardFooter>
    </Card>
  </AppLayout>
</template>
