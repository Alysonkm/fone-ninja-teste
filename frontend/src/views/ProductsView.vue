<script setup>
import { ref } from 'vue'
import { Plus, Trash2 } from '@lucide/vue'
import ProductModal from '../components/ProductModal.vue'
import { excluirProduto } from '../services/api'
import { moeda } from '../utils/formatters'

defineProps({
  produtos: {
    type: Array,
    required: true,
  },
})

const emit = defineEmits(['reload', 'notify'])
const modalAberta = ref(false)

async function removerProduto(id) {
  if (!window.confirm('Excluir este produto?')) {
    return
  }

  try {
    await excluirProduto(id)
    emit('notify', { tipo: 'sucesso', texto: 'Produto excluido com sucesso.' })
    emit('reload')
  } catch (error) {
    emit('notify', { tipo: 'erro', texto: error.message })
  }
}
</script>

<template>
  <section class="workspace">
    <section class="panel wide full">
      <div class="panel-heading">
        <h2>Produtos cadastrados</h2>
        <div class="panel-actions">
          <span>{{ produtos.length }} itens</span>
          <button class="secondary" type="button" @click="modalAberta = true">
            <Plus :size="18" />
            Cadastrar
          </button>
        </div>
      </div>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Produto</th>
              <th>Custo medio</th>
              <th>Preco</th>
              <th>Estoque</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="produto in produtos" :key="produto.id">
              <td>{{ produto.nome }}</td>
              <td>{{ moeda(produto.custo_medio) }}</td>
              <td>{{ moeda(produto.preco_venda) }}</td>
              <td>{{ produto.estoque }}</td>
              <td class="actions-cell">
                <button
                  class="icon-button danger"
                  type="button"
                  title="Excluir produto"
                  @click="removerProduto(produto.id)"
                >
                  <Trash2 :size="17" />
                </button>
              </td>
            </tr>
            <tr v-if="!produtos.length">
              <td colspan="5">Nenhum produto cadastrado.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>

    <ProductModal
      v-if="modalAberta"
      @close="modalAberta = false"
      @saved="$emit('reload')"
      @notify="$emit('notify', $event)"
    />
  </section>
</template>

<style scoped>
.panel-actions {
  display: flex;
  align-items: center;
  gap: 12px;
  flex-wrap: wrap;
  justify-content: flex-end;
}

.actions-cell {
  width: 96px;
  text-align: right;
}

@media (max-width: 820px) {
  .panel-actions {
    width: 100%;
    justify-content: space-between;
  }
}
</style>
