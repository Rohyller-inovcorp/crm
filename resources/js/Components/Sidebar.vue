<script setup>
import { Link } from '@inertiajs/vue3'
</script>

<template>
  <aside class="w-64 bg-white border-r flex flex-col">
    <div class="p-4 font-bold text-xl">CRM</div>

    <nav class="flex-1 px-4 space-y-2">
      <Link href="/entities" class="block py-2 px-3 rounded hover:bg-gray-100">
        Entidades
      </Link>

      <Link href="/people" class="block py-2 px-3 rounded hover:bg-gray-100">
        Pessoas
      </Link>

      <Link href="/deals" class="block py-2 px-3 rounded hover:bg-gray-100">
        Negócios
      </Link>

      <Link href="/calendar" class="block py-2 px-3 rounded hover:bg-gray-100">
        Calendário
      </Link>
    </nav>
  </aside>
</template>
