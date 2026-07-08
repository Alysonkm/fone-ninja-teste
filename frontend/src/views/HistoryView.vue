<script setup>
import { computed, ref } from 'vue'
import { cancelarVenda } from '../services/api'
import { dataHora, moeda } from '../utils/formatters'

const props = defineProps({
  compras: {
    type: Array,
    required: true,
  },
  vendas: {
    type: Array,
    required: true,
  },
})

const emit = defineEmits(['reload', 'notify'])
const abaAtual = ref('compras')

const totalGeralCompras = computed(() => props.compras.reduce((total, compra) => total + Number(compra.total || 0), 0))
const totalGeralVendas = computed(() =>
  props.vendas.reduce((total, venda) => {
    if (venda.status === 'cancelada') {
      return total
    }

    return total + Number(venda.total || 0)
  }, 0),
)
const totalGeralLucro = computed(() =>
  props.vendas.reduce((total, venda) => {
    if (venda.status === 'cancelada') {
      return total
    }

    return total + Number(venda.lucro || 0)
  }, 0),
)

async function cancelar(id) {
  try {
    await cancelarVenda(id)
    emit('notify', { tipo: 'sucesso', texto: 'Venda cancelada e estoque revertido.' })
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
        <h2>Histórico</h2>
      </div>

      <div class="subtabs" aria-label="Historico">
        <button type="button" :class="{ active: abaAtual === 'compras' }" @click="abaAtual = 'compras'">Compras</button>
        <button type="button" :class="{ active: abaAtual === 'vendas' }" @click="abaAtual = 'vendas'">Vendas</button>
      </div>

      <div v-if="abaAtual === 'compras'" class="orders-list">
        <article v-for="compra in compras" :key="compra.id" class="order-card">
          <header class="order-heading">
            <div>
              <strong>{{ compra.fornecedor }}</strong>
              <small>{{ dataHora(compra.created_at) }}</small>
            </div>
          </header>

          <div class="table-wrap">
            <table class="nested-table">
              <thead>
                <tr>
                  <th>Produto</th>
                  <th>Quantidade</th>
                  <th>Valor unitário</th>
                  <th>Valor total item</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="item in compra.itens" :key="item.id">
                  <td>{{ item.produto?.nome || '-' }}</td>
                  <td>{{ item.quantidade }}</td>
                  <td>{{ moeda(item.preco_unitario) }}</td>
                  <td>{{ moeda(item.subtotal) }}</td>
                </tr>
              </tbody>
              <tfoot>
                <tr>
                  <td colspan="3">Total</td>
                  <td>{{ moeda(compra.total) }}</td>
                </tr>
              </tfoot>
            </table>
          </div>
        </article>

        <p v-if="!compras.length" class="empty">Nenhuma compra registrada.</p>

        <div v-if="compras.length" class="totals summary">
          <span>
            <strong>Total geral</strong>
            <strong>{{ moeda(totalGeralCompras) }}</strong>
          </span>
        </div>
      </div>

      <div v-if="abaAtual === 'vendas'" class="orders-list">
        <article
          v-for="venda in vendas"
          :key="venda.id"
          class="order-card"
          :class="{ muted: venda.status === 'cancelada' }"
        >
          <header class="order-heading">
            <div>
              <strong>{{ venda.cliente }}</strong>
              <small>{{ dataHora(venda.created_at) }}</small>
            </div>
            <div class="order-actions">
              <button
                v-if="venda.status !== 'cancelada'"
                class="secondary compact"
                type="button"
                @click="cancelar(venda.id)"
              >
                Cancelar
              </button>
              <span v-else>Cancelada</span>
            </div>
          </header>

          <div class="table-wrap">
            <table class="nested-table">
              <thead>
                <tr>
                  <th>Produto</th>
                  <th>Quantidade</th>
                  <th>Valor unitário</th>
                  <th>Valor total</th>
                  <th>Lucro estimado</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="item in venda.itens" :key="item.id">
                  <td>{{ item.produto?.nome || '-' }}</td>
                  <td>{{ item.quantidade }}</td>
                  <td>{{ moeda(item.preco_unitario) }}</td>
                  <td>{{ moeda(item.subtotal) }}</td>
                  <td>{{ moeda(item.lucro) }}</td>
                </tr>
              </tbody>
              <tfoot>
                <tr>
                  <td colspan="3">Total</td>
                  <td>{{ moeda(venda.total) }}</td>
                  <td>{{ moeda(venda.lucro) }}</td>
                </tr>
              </tfoot>
            </table>
          </div>
        </article>

        <p v-if="!vendas.length" class="empty">Nenhuma venda registrada.</p>

        <div v-if="vendas.length" class="totals summary">
          <span>
            <strong>Total geral</strong>
            <strong>{{ moeda(totalGeralVendas) }}</strong>
          </span>
          <span>
            <strong>Lucro geral</strong>
            <strong>{{ moeda(totalGeralLucro) }}</strong>
          </span>
        </div>
      </div>
    </section>
  </section>
</template>

<style scoped>
.subtabs {
  display: flex;
  gap: 8px;
  padding: 4px;
  margin-bottom: 16px;
  border: 1px solid #d7dee5;
  border-radius: 8px;
  background: #f7f9fb;
}

.subtabs button {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-width: 120px;
  min-height: 36px;
  padding: 0 14px;
  color: #49606f;
  border: 0;
  border-radius: 7px;
  background: transparent;
  font-weight: 800;
}

.subtabs button.active {
  color: #f8fafc;
  background: #1f5c70;
}

.secondary.compact {
  min-height: 34px;
  margin-top: 10px;
}

.empty {
  color: #607582;
}

.orders-list {
  display: grid;
  gap: 12px;
}

.order-card {
  display: grid;
  gap: 12px;
  padding: 14px;
  border: 1px solid #e2e8ee;
  border-radius: 8px;
  background: #fdfefe;
}

.order-card.muted {
  color: #607582;
  background: #f7f9fb;
}

.order-card.muted .nested-table td,
.order-card.muted .order-heading strong {
  text-decoration: line-through;
  text-decoration-color: rgba(96, 117, 130, 0.45);
}

.order-heading {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 14px;
}

.order-heading strong,
.order-heading small {
  display: block;
}

.order-heading small {
  margin-top: 3px;
  color: #607582;
}

.order-actions {
  display: flex;
  align-items: center;
  justify-content: flex-end;
  gap: 10px;
  flex-wrap: wrap;
  color: #234b43;
  font-weight: 900;
}

.nested-table {
  min-width: 620px;
}

.nested-table th,
.nested-table td {
  padding: 9px 10px;
}

@media (max-width: 820px) {
  .order-heading {
    align-items: flex-start;
    flex-direction: column;
  }

  .order-actions {
    width: 100%;
    justify-content: space-between;
  }
}
</style>
