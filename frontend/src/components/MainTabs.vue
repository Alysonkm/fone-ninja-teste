<script setup>
import { History, Package, ShoppingCart, Truck } from '@lucide/vue'

defineProps({
  abaAtual: {
    type: String,
    required: true,
  },
})

defineEmits(['update:abaAtual'])

const abas = [
  { id: 'produtos', nome: 'Produtos', icon: Package },
  { id: 'compras', nome: 'Compras', icon: Truck },
  { id: 'vendas', nome: 'Vendas', icon: ShoppingCart },
  { id: 'historico', nome: 'Historico', icon: History },
]
</script>

<template>
  <nav class="tabs" aria-label="Modulos">
    <button
      v-for="aba in abas"
      :key="aba.id"
      type="button"
      :class="{ active: abaAtual === aba.id }"
      @click="$emit('update:abaAtual', aba.id)"
    >
      <component :is="aba.icon" :size="17" />
      <span>{{ aba.nome }}</span>
    </button>
  </nav>
</template>

<style scoped>
.tabs {
  display: flex;
  gap: 8px;
  overflow-x: auto;
  padding: 4px;
  margin-bottom: 16px;
  border: 1px solid #d7dee5;
  border-radius: 8px;
  background: #f7f9fb;
}

.tabs button {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  min-width: 128px;
  min-height: 40px;
  padding: 0 14px;
  border: 0;
  border-radius: 7px;
  color: #49606f;
  background: transparent;
  font-weight: 700;
}

.tabs button.active {
  color: #f8fafc;
  background: #1f5c70;
}
</style>
