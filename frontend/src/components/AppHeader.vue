<script setup>
import { RefreshCw } from '@lucide/vue'
import logo from '../assets/logo.png'

defineEmits(['refresh'])
</script>

<template>
  <header class="topbar">
    <div>
      <img class="logo" :src="logo" alt="fone_ninja" />
      <h1>Controle de estoque</h1>
    </div>

    <button class="icon-button" type="button" title="Atualizar dados" @click="$emit('refresh')">
      <RefreshCw :size="18" />
    </button>
  </header>
</template>

<style scoped>
.topbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 20px;
  margin-bottom: 18px;
}

.logo {
  height: 24px;
  margin-bottom: 8px;
}
</style>
