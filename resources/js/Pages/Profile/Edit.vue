<script setup>
import { ref } from 'vue'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import DeleteUserForm from './Partials/DeleteUserForm.vue'
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue'
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue'
import { Head } from '@inertiajs/vue3'
import {
    Dialog,
    DialogContent,
    DialogHeader,
    DialogTitle,
    DialogFooter,
    DialogTrigger,
} from '@/Components/ui/dialog'
import { Button } from '@/Components/ui/button'

const props = defineProps({
    mustVerifyEmail: { type: Boolean },
    status: { type: String },
    twoFactorEnabled: { type: Boolean },
})

const secret = ref('')
const qrUrl = ref('')
const confirmCode = ref('')
const disableCode = ref('')
const openDisable = ref(false)

async function start2FA() {
    const res = await fetch('/user/two-factor/enable', { method: 'POST', headers: { 'Accept': 'application/json' } })
    const json = await res.json()
    secret.value = json.secret
    if (json.qr_data_uri) {
        qrUrl.value = json.qr_data_uri
    } else if (json.otpauth_url) {
        const url = encodeURIComponent(json.otpauth_url)
        qrUrl.value = `https://chart.googleapis.com/chart?chs=200x200&cht=qr&chl=${url}`
    }
}

async function confirm2FA() {
    const res = await fetch('/user/two-factor/confirm', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify({ code: confirmCode.value }),
    })
    if (res.ok) window.location.reload()
}

async function disable2FA() {
    const res = await fetch('/user/two-factor/disable', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify({ code: disableCode.value }),
    })
    if (res.ok) window.location.reload()
}
</script>

<template>
    <Head title="Profile" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Profile
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
                <div class="bg-white p-4 shadow sm:rounded-lg sm:p-8">
                    <UpdateProfileInformationForm
                        :must-verify-email="mustVerifyEmail"
                        :status="status"
                        class="max-w-xl"
                    />
                </div>

                <div class="bg-white p-4 shadow sm:rounded-lg sm:p-8">
                    <UpdatePasswordForm class="max-w-xl" />
                </div>

                <div class="bg-white p-4 shadow sm:rounded-lg sm:p-8">
                    <div class="max-w-xl space-y-4">
                        <h3 class="text-lg font-medium">2FA</h3>
                        <p class="text-sm text-muted-foreground">
                            Ative a autenticacao de dois fatores com um codigo temporario.
                        </p>

                        <div v-if="!twoFactorEnabled" class="space-y-3">
                            <button class="bg-black text-white px-4 py-2 rounded" @click="start2FA">
                                Ativar 2FA
                            </button>

                            <div v-if="qrUrl" class="space-y-2">
                                <img :src="qrUrl" alt="QR" class="border rounded p-2 bg-white" />
                                <div class="text-xs text-muted-foreground">
                                    Chave manual: <strong>{{ secret }}</strong>
                                </div>
                                <input class="border rounded px-3 py-2 w-full" v-model="confirmCode" placeholder="Codigo 2FA" />
                                <button class="bg-emerald-600 text-white px-4 py-2 rounded" @click="confirm2FA">
                                    Confirmar
                                </button>
                            </div>
                        </div>

                        <div v-else class="space-y-2">
                            <div class="text-sm text-emerald-600">2FA ativo</div>

                            <Dialog v-model:open="openDisable">
                                <DialogTrigger as-child>
                                    <Button variant="destructive">Desativar 2FA</Button>
                                </DialogTrigger>
                                <DialogContent>
                                    <DialogHeader>
                                        <DialogTitle>Desativar 2FA</DialogTitle>
                                    </DialogHeader>
                                    <div class="space-y-2">
                                        <input class="border rounded px-3 py-2 w-full" v-model="disableCode" placeholder="Codigo 2FA" />
                                    </div>
                                    <DialogFooter>
                                        <Button variant="destructive" @click="disable2FA">Confirmar</Button>
                                    </DialogFooter>
                                </DialogContent>
                            </Dialog>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-4 shadow sm:rounded-lg sm:p-8">
                    <DeleteUserForm class="max-w-xl" />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
