<script setup>
import { AlertCircle, Check } from '@lucide/vue'

defineProps({
  tipo: {
    type: String,
    required: true,
  },
  texto: {
    type: String,
    required: true,
  },
})
</script>

<template>
  <section v-if="texto" class="feedback" :class="tipo">
    <Check v-if="tipo === 'sucesso'" :size="18" />
    <AlertCircle v-else :size="18" />
    <span>{{ texto }}</span>
  </section>
</template>

<style scoped>
.feedback {
  display: flex;
  align-items: center;
  gap: 10px;
  min-height: 44px;
  padding: 10px 14px;
  margin-bottom: 16px;
  border-radius: 8px;
  font-weight: 700;
}

.feedback.sucesso {
  color: #115e42;
  background: #dff6ea;
}

.feedback.erro {
  color: #8b1f1f;
  background: #ffe2df;
}
</style>
