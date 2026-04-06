<script setup>
import AppLayout from '@/Layouts/AuthenticatedLayout.vue'
import { useForm, Link } from '@inertiajs/vue3'
import { ref, computed } from 'vue'
import { Button } from '@/Components/ui/button'
import { Input } from '@/Components/ui/input'
import { Label } from '@/Components/ui/label'
import { Textarea } from '@/Components/ui/textarea'

const availableFields = [
  { key: 'name', label: 'Nome', type: 'text' },
  { key: 'email', label: 'Email', type: 'email' },
  { key: 'phone', label: 'Telefone', type: 'text' },
  { key: 'company', label: 'Empresa', type: 'text' },
  { key: 'message', label: 'Mensagem', type: 'textarea' },
]

const selected = ref({
  name: true,
  email: true,
  phone: false,
  company: false,
  message: true,
})

const required = ref({
  name: true,
  email: true,
  phone: false,
  company: false,
  message: false,
})

const fieldsPayload = computed(() => {
  return availableFields
    .filter(f => selected.value[f.key])
    .map(f => ({
      key: f.key,
      label: f.label,
      type: f.type,
      required: !!required.value[f.key],
    }))
})

const form = useForm({
  name: '',
  active: true,
  captcha_enabled: true,
  success_message: 'Obrigado! A sua mensagem foi enviada.',
  fields: fieldsPayload.value,
})

function submit() {
  form.fields = fieldsPayload.value
  form.post('/lead-forms')
}
</script>

<template>
  <AppLayout>
    <template #title>Novo formulario</template>

    <div class="max-w-2xl space-y-6">
      <div class="space-y-2">
        <Label>Nome do formulario</Label>
        <Input v-model="form.name" />
      </div>

      <div class="space-y-2">
        <Label>Mensagem de confirmacao</Label>
        <Textarea v-model="form.success_message" rows="3" />
      </div>

      <div class="space-y-2">
        <Label>Campos do formulario</Label>
        <div class="space-y-2">
          <div v-for="field in availableFields" :key="field.key" class="flex items-center gap-3">
            <input type="checkbox" v-model="selected[field.key]" />
            <span class="text-sm">{{ field.label }}</span>
            <label class="text-xs text-muted-foreground flex items-center gap-2">
              <input type="checkbox" v-model="required[field.key]" :disabled="!selected[field.key]" />
              Obrigatorio
            </label>
          </div>
        </div>
      </div>

      <div class="space-y-2">
        <label class="text-sm flex items-center gap-2">
          <input type="checkbox" v-model="form.captcha_enabled" />
          Captcha obrigatorio
        </label>
        <label class="text-sm flex items-center gap-2">
          <input type="checkbox" v-model="form.active" />
          Formulario ativo
        </label>
      </div>

      <div class="flex gap-2">
        <Button @click="submit" :disabled="form.processing">Guardar</Button>
        <Link href="/lead-forms">
          <Button variant="outline">Cancelar</Button>
        </Link>
      </div>
    </div>
  </AppLayout>
</template>
