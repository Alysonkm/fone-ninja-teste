<script setup>
import { computed, reactive } from 'vue'
import { Plus, Save, Truck } from '@lucide/vue'
import { criarCompra } from '../services/api'
import { moeda, somaItens } from '../utils/formatters'

defineProps({
  produtos: {
    type: Array,
    required: true,
  },
})

const emit = defineEmits(['reload', 'notify'])

const form = reactive({
  fornecedor: '',
  produtos: [{ id: '', quantidade: 1, preco_unitario: '' }],
})

const totalCompra = computed(() => somaItens(form.produtos))

function adicionarItem() {
  form.produtos.push({ id: '', quantidade: 1, preco_unitario: '' })
}

function removerItem(index) {
  if (form.produtos.length > 1) {
    form.produtos.splice(index, 1)
  }
}

async function salvarCompra() {
  try {
    await criarCompra(form)
    form.fornecedor = ''
    form.produtos = [{ id: '', quantidade: 1, preco_unitario: '' }]
    emit('notify', { tipo: 'sucesso', texto: 'Compra registrada com sucesso.' })
    emit('reload')
  } catch (error) {
    emit('notify', { tipo: 'erro', texto: error.message })
  }
}
</script>

<template>
  <section class="workspace">
    <form class="panel" @submit.prevent="salvarCompra">
      <div class="panel-heading">
        <h2>Registrar compra</h2>
        <Truck :size="20" />
      </div>

      <label>
        Fornecedor
        <input v-model="form.fornecedor" minlength="3" required placeholder="Fornecedor X" />
      </label>

      <div class="items">
        <div v-for="(item, index) in form.produtos" :key="index" class="item-row purchase-row">
          <label>
            Produto
            <select v-model="item.id" required>
              <option value="" disabled>Selecione</option>
              <option v-for="produto in produtos" :key="produto.id" :value="produto.id">
                {{ produto.nome }}
              </option>
            </select>
          </label>

          <label>
            Qtd.
            <input v-model.number="item.quantidade" type="number" min="1" required />
          </label>

          <label>
            Custo un.
            <input v-model="item.preco_unitario" type="number" min="0.01" step="0.01" required />
          </label>

          <button class="icon-button danger" type="button" title="Remover item" @click="removerItem(index)">x</button>
        </div>
      </div>

      <div class="form-footer">
        <button class="secondary" type="button" @click="adicionarItem">
          <Plus :size="18" />
          Item
        </button>
        <strong>Total {{ moeda(totalCompra) }}</strong>
      </div>

      <button class="primary" type="submit">
        <Save :size="18" />
        Registrar compra
      </button>
    </form>
  </section>
</template>

<style scoped>
.purchase-row {
  grid-template-columns: minmax(180px, 1fr) 95px 130px 40px;
}
</style>
