<script setup>
import { computed, reactive, ref } from 'vue'
import { AlertCircle, Plus, Save, ShoppingCart } from '@lucide/vue'
import { criarVenda } from '../services/api'
import { moeda, somaItens } from '../utils/formatters'

const props = defineProps({
  produtos: {
    type: Array,
    required: true,
  },
})

const emit = defineEmits(['reload', 'notify'])

const form = reactive({
  cliente: '',
  produtos: [{ id: '', quantidade: 1, preco_unitario: '' }],
})
const resultadoVenda = ref(null)

const totalVenda = computed(() => somaItens(form.produtos))
const lucroEstimado = computed(() =>
  form.produtos.reduce((total, item) => {
    const produto = props.produtos.find((produtoAtual) => produtoAtual.id === Number(item.id))
    const custo = Number(produto?.custo_medio || 0)
    return total + (Number(item.preco_unitario || 0) - custo) * Number(item.quantidade || 0)
  }, 0),
)
const estoqueInsuficiente = computed(() => form.produtos.some((item) => itemSemEstoque(item)))

function adicionarItem() {
  form.produtos.push({ id: '', quantidade: 1, preco_unitario: '' })
}

function removerItem(index) {
  if (form.produtos.length > 1) {
    form.produtos.splice(index, 1)
  }
}

function selecionarProduto(item) {
  const produto = produtoSelecionado(item.id)

  if (produto) {
    item.preco_unitario = produto.preco_venda
  }
}

function produtoSelecionado(id) {
  return props.produtos.find((produto) => produto.id === Number(id))
}

function quantidadePorProduto(id) {
  return form.produtos.reduce((total, item) => {
    if (Number(item.id) !== Number(id)) {
      return total
    }

    return total + Number(item.quantidade || 0)
  }, 0)
}

function itemSemEstoque(item) {
  const produto = produtoSelecionado(item.id)

  if (!produto) {
    return false
  }

  return quantidadePorProduto(item.id) > Number(produto.estoque || 0)
}

async function salvarVenda() {
  resultadoVenda.value = null

  if (estoqueInsuficiente.value) {
    emit('notify', { tipo: 'erro', texto: 'Existe produto com estoque insuficiente na venda.' })
    return
  }

  try {
    const data = await criarVenda(form)
    resultadoVenda.value = data
    form.cliente = ''
    form.produtos = [{ id: '', quantidade: 1, preco_unitario: '' }]
    emit('notify', { tipo: 'sucesso', texto: 'Venda registrada com sucesso.' })
    emit('reload')
  } catch (error) {
    emit('notify', { tipo: 'erro', texto: error.message })
  }
}
</script>

<template>
  <section class="workspace">
    <form class="panel" @submit.prevent="salvarVenda">
      <div class="panel-heading">
        <h2>Registrar venda</h2>
        <ShoppingCart :size="20" />
      </div>

      <label>
        Cliente
        <input v-model="form.cliente" minlength="3" required placeholder="Fulano da Silva" />
      </label>

      <div v-if="estoqueInsuficiente" class="inline-alert">
        <AlertCircle :size="18" />
        <span>Estoque indisponível</span>
      </div>

      <div class="items">
        <div v-for="(item, index) in form.produtos" :key="index" class="item-row sale-row">
          <label>
            Produto
            <select v-model="item.id" required @change="selecionarProduto(item)">
              <option value="" disabled>Selecione</option>
              <option v-for="produto in produtos" :key="produto.id" :value="produto.id">
                {{ produto.nome }} · {{ produto.estoque }} un.
              </option>
            </select>
          </label>

          <label :class="{ 'field-error': itemSemEstoque(item) }">
            Qtd.
            <input v-model.number="item.quantidade" type="number" min="1" required />
          </label>

          <label>
            Preço un.
            <input v-model="item.preco_unitario" type="number" min="0.01" step="0.01" required readonly />
          </label>

          <label>
            Preço Total
            <input :value="moeda(Number(item.quantidade || 0) * Number(item.preco_unitario || 0))" readonly />
          </label>

          <button class="icon-button danger" type="button" title="Remover item" @click="removerItem(index)">x</button>
        </div>
      </div>

      <div class="form-footer">
        <button class="secondary" type="button" @click="adicionarItem">
          <Plus :size="18" />
          Item
        </button>
      </div>

      <div class="totals summary">
        <h3>Resumo da Venda</h3>
        <span>
          <strong>Valor Total</strong>
          <strong>{{ moeda(totalVenda) }}</strong>
        </span>
        <span>
          <strong>Lucro Estimado</strong>
          <strong>{{ moeda(lucroEstimado) }}</strong>
        </span>
      </div>

      <div v-if="resultadoVenda" class="result">
        <span>Venda: {{ moeda(resultadoVenda.total) }}</span>
        <span>Lucro: {{ moeda(resultadoVenda.lucro) }}</span>
      </div>

      <button class="primary" type="submit" :disabled="estoqueInsuficiente">
        <Save :size="18" />
        Registrar venda
      </button>
    </form>
  </section>
</template>

<style scoped>
.sale-row {
  grid-template-columns: minmax(180px, 1fr) 95px 130px 140px 40px;
}

.inline-alert {
  display: flex;
  align-items: center;
  gap: 10px;
  min-height: 42px;
  padding: 10px 12px;
  color: #8b1f1f;
  border: 1px solid #f0b8b2;
  border-radius: 8px;
  background: #ffe2df;
  font-weight: 800;
}

.field-error {
  color: #9d2d2d;
}

.field-error input {
  color: #8b1f1f;
  border-color: #d05353;
  background: #fff4f2;
}

.result {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  flex-wrap: wrap;
  padding: 12px;
  border-radius: 8px;
  background: #e6f3ff;
  color: #17456c;
  font-weight: 800;
}
</style>
