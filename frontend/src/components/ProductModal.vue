<script setup>
import { reactive } from 'vue'
import { Save, X } from '@lucide/vue'
import { criarProduto } from '../services/api'

const emit = defineEmits(['close', 'saved', 'notify'])

const form = reactive({ nome: '', preco_venda: '' })

async function salvar() {
  try {
    await criarProduto(form)
    form.nome = ''
    form.preco_venda = ''
    emit('notify', { tipo: 'sucesso', texto: 'Produto cadastrado com sucesso.' })
    emit('saved')
    emit('close')
  } catch (error) {
    emit('notify', { tipo: 'erro', texto: error.message })
  }
}
</script>

<template>
  <div class="modal-backdrop" @click.self="$emit('close')">
    <form class="modal" @submit.prevent="salvar">
      <div class="panel-heading modal-heading">
        <h2>Novo produto</h2>
        <button class="icon-button" type="button" title="Fechar" @click="$emit('close')">
          <X :size="18" />
        </button>
      </div>

      <label>
        Nome
        <input v-model="form.nome" minlength="3" required />
      </label>

      <label>
        Preco sugerido
        <input v-model="form.preco_venda" type="number" min="0.01" step="0.01" required placeholder="0,00" />
      </label>

      <button class="primary" type="submit">
        <Save :size="18" />
        Salvar produto
      </button>
    </form>
  </div>
</template>

<style scoped>
.modal-backdrop {
  position: fixed;
  inset: 0;
  z-index: 20;
  display: grid;
  place-items: center;
  padding: 18px;
  background: rgba(23, 33, 43, 0.42);
}

.modal {
  width: min(440px, 100%);
  padding: 18px;
  border-radius: 8px;
  border: 1px solid #d7dee5;
  background: #ffffff;
  box-shadow: 0 18px 44px rgba(23, 33, 43, 0.22);
}

.modal-heading {
  flex-direction: row;
  align-items: center;
}

.modal-heading .icon-button {
  margin-left: auto;
}

@media (max-width: 820px) {
  .modal-heading {
    align-items: center;
    flex-direction: row;
  }
}
</style>
