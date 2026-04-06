<script setup>
import { Head, useForm } from '@inertiajs/vue3'
import { Button } from '@/Components/ui/button'
import { Input } from '@/Components/ui/input'

const form = useForm({
  code: '',
})

function submit() {
  form.post('/two-factor/challenge')
}
</script>

<template>
  <Head title="2FA" />
  <div class="min-h-screen flex items-center justify-center bg-muted px-4">
    <div class="bg-white rounded-lg shadow p-6 w-full max-w-md space-y-4">
      <h1 class="text-lg font-semibold">Verificacao 2FA</h1>
      <p class="text-sm text-muted-foreground">
        Introduz o codigo gerado na tua app de autenticacao.
      </p>

      <div>
        <Input v-model="form.code" placeholder="000000" />
        <div v-if="form.errors.code" class="text-sm text-red-600 mt-2">{{ form.errors.code }}</div>
      </div>

      <Button class="w-full" @click="submit" :disabled="form.processing">Confirmar</Button>
    </div>
  </div>
</template>
