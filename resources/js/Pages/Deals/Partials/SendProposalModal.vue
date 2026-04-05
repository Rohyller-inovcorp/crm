<script setup>
import { useForm } from '@inertiajs/vue3'
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogFooter } from '@/Components/ui/dialog'
import { Input } from '@/Components/ui/input'
import { Textarea } from '@/Components/ui/textarea'
import { Button } from '@/Components/ui/button'
import { Label } from '@/Components/ui/label'

const props = defineProps({
  open: Boolean,
  deal: Object
})

const emit = defineEmits(['close', 'sent'])

const form = useForm({
  to: props.deal.person?.email ?? props.deal.entity?.email ?? '',
  subject: `Proposta - ${props.deal.title}`,
  message: `Olá,\n\nSegue em anexo a proposta referente ao negócio "${props.deal.title}".\n\nFico ao dispor para qualquer dúvida.\n\nCumprimentos,`,
})
function send() {
  form.post(`/deals/${props.deal.id}/send-proposal`, {
    onSuccess: () => {
      alert('Email enviado com sucesso.')
      emit('sent')
      emit('close')
    }
  })
}

</script>
<template>
    <Dialog :open="open" @close="emit('close')">
  <DialogContent>
    <DialogHeader>
      <DialogTitle>Enviar Proposta</DialogTitle>
    </DialogHeader>

    <div class="space-y-4">
      <div>
        <Label>Email do Cliente</Label>
        <Input v-model="form.to" />
      </div>

      <div>
        <Label>Assunto</Label>
        <Input v-model="form.subject" />
      </div>

      <div>
        <Label>Mensagem</Label>
        <Textarea v-model="form.message" rows="6" />
      </div>
    </div>

    <DialogFooter>
      <Button variant="outline" @click="emit('close')">Cancelar</Button>
      <Button @click="send" :disabled="form.processing">Enviar</Button>
    </DialogFooter>
  </DialogContent>
</Dialog>

</template>
