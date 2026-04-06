<script setup>
import AppLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Link, router } from '@inertiajs/vue3'
import { Button } from '@/Components/ui/button'
import { Card, CardHeader, CardTitle, CardContent } from '@/Components/ui/card'

const props = defineProps({
  form: Object,
})

const origin = typeof window !== 'undefined' ? window.location.origin : ''
const iframeCodeRaw = '<iframe src="' + origin + '/public/lead-forms/' + props.form.token + '" style="width:100%;min-height:520px;border:0" loading="lazy"></iframe>'
const scriptCodeRaw = '<' + 'script src="' + origin + '/public/lead-forms/' + props.form.token + '.js"></' + 'script>'

const iframeCode = iframeCodeRaw.replace(/</g, '&lt;').replace(/>/g, '&gt;')
const scriptCode = scriptCodeRaw.replace(/</g, '&lt;').replace(/>/g, '&gt;')

function copy(text) {
  navigator.clipboard.writeText(text)
  alert('Codigo copiado')
}

function removeForm() {
  if (confirm('Remover formulario?')) {
    router.delete(`/lead-forms/${props.form.id}`)
  }
}
</script>

<template>
  <AppLayout>
    <template #title>Formulario: {{ form.name }}</template>

    <div class="space-y-6">
      <div class="flex gap-2">
        <Link :href="`/lead-forms/${form.id}/edit`">
          <Button variant="outline">Editar</Button>
        </Link>
        <Button variant="destructive" @click="removeForm">Apagar</Button>
      </div>

      <Card>
        <CardHeader>
          <CardTitle class="text-base">Codigo de incorporacao (iFrame)</CardTitle>
        </CardHeader>
        <CardContent class="space-y-2">
          <pre class="bg-muted p-3 rounded text-xs overflow-auto">{{ iframeCode }}</pre>
          <Button size="sm" variant="outline" @click="copy(iframeCodeRaw)">Copiar</Button>
        </CardContent>
      </Card>

      <Card>
        <CardHeader>
          <CardTitle class="text-base">Codigo de incorporacao (script)</CardTitle>
        </CardHeader>
        <CardContent class="space-y-2">
          <pre class="bg-muted p-3 rounded text-xs overflow-auto">{{ scriptCode }}</pre>
          <Button size="sm" variant="outline" @click="copy(scriptCodeRaw)">Copiar</Button>
        </CardContent>
      </Card>

      <Card>
        <CardHeader>
          <CardTitle class="text-base">Submissoes</CardTitle>
        </CardHeader>
        <CardContent>
          <div v-if="!form.submissions || form.submissions.length === 0" class="text-sm text-muted-foreground">
            Sem submissoes ainda.
          </div>
          <div v-else class="space-y-3">
            <div v-for="sub in form.submissions" :key="sub.id" class="border rounded p-3 text-sm">
              <div class="font-medium">{{ sub.created_at }}</div>
              <div class="text-muted-foreground">IP: {{ sub.ip }} | Origem: {{ sub.referer || '-' }}</div>
              <div class="mt-2">
                <div v-for="(val, key) in sub.payload" :key="key">
                  <strong>{{ key }}:</strong> {{ val }}
                </div>
              </div>
            </div>
          </div>
        </CardContent>
      </Card>
    </div>
  </AppLayout>
</template>
