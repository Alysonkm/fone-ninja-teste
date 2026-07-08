<script setup>
import { onMounted, reactive, ref } from 'vue'
import AppHeader from './components/AppHeader.vue'
import FeedbackMessage from './components/FeedbackMessage.vue'
import MainTabs from './components/MainTabs.vue'
import HistoryView from './views/HistoryView.vue'
import ProductsView from './views/ProductsView.vue'
import PurchasesView from './views/PurchasesView.vue'
import SalesView from './views/SalesView.vue'
import { listarCompras, listarProdutos, listarVendas } from './services/api'

const abaAtual = ref('produtos')
const produtos = ref([])
const compras = ref([])
const vendas = ref([])
const carregando = ref(false)
const mensagem = reactive({ tipo: '', texto: '' })

function limparMensagem() {
  mensagem.tipo = ''
  mensagem.texto = ''
}

function mostrarMensagem({ tipo, texto }) {
  mensagem.tipo = tipo
  mensagem.texto = texto
}

async function carregarDados() {
  carregando.value = true
  limparMensagem()

  try {
    const [produtosData, comprasData, vendasData] = await Promise.all([
      listarProdutos(),
      listarCompras(),
      listarVendas(),
    ])

    produtos.value = produtosData
    compras.value = comprasData
    vendas.value = vendasData
  } catch (error) {
    mostrarMensagem({ tipo: 'erro', texto: error.message })
  } finally {
    carregando.value = false
  }
}

onMounted(carregarDados)
</script>

<template>
  <main class="app-shell">
    <AppHeader @refresh="carregarDados" />
    <MainTabs v-model:aba-atual="abaAtual" />
    <FeedbackMessage :tipo="mensagem.tipo" :texto="mensagem.texto" />

    <ProductsView
      v-if="abaAtual === 'produtos'"
      :produtos="produtos"
      @reload="carregarDados"
      @notify="mostrarMensagem"
    />

    <PurchasesView
      v-if="abaAtual === 'compras'"
      :produtos="produtos"
      @reload="carregarDados"
      @notify="mostrarMensagem"
    />

    <SalesView v-if="abaAtual === 'vendas'" :produtos="produtos" @reload="carregarDados" @notify="mostrarMensagem" />

    <HistoryView
      v-if="abaAtual === 'historico'"
      :compras="compras"
      :vendas="vendas"
      @reload="carregarDados"
      @notify="mostrarMensagem"
    />

    <div v-if="carregando" class="loading">Carregando...</div>
  </main>
</template>

<style scoped>
.app-shell {
  width: min(1180px, calc(100% - 32px));
  margin: 0 auto;
  padding: 28px 0 44px;
}

.loading {
  position: fixed;
  right: 18px;
  bottom: 18px;
  padding: 10px 14px;
  color: #ffffff;
  border-radius: 8px;
  background: #17212b;
  font-weight: 800;
}

@media (max-width: 820px) {
  .app-shell {
    width: min(100% - 20px, 1180px);
    padding-top: 18px;
  }
}
</style>
