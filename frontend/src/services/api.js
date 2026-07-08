const API_URL = import.meta.env.VITE_API_URL || 'http://localhost:8000/api'

async function request(path, options = {}) {
  const response = await fetch(`${API_URL}${path}`, {
    headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
    ...options,
  })

  const data = await response.json().catch(() => ({}))

  if (!response.ok) {
    const texto = data.message || Object.values(data.errors || {}).flat()[0] || 'Nao foi possivel concluir a operacao.'
    throw new Error(texto)
  }

  return data
}

export function listarProdutos() {
  return request('/produtos')
}

export function criarProduto(payload) {
  return request('/produtos', {
    method: 'POST',
    body: JSON.stringify(payload),
  })
}

export function excluirProduto(id) {
  return request(`/produtos/${id}`, { method: 'DELETE' })
}

export function listarCompras() {
  return request('/compras')
}

export function criarCompra(payload) {
  return request('/compras', {
    method: 'POST',
    body: JSON.stringify(payload),
  })
}

export function listarVendas() {
  return request('/vendas')
}

export function criarVenda(payload) {
  return request('/vendas', {
    method: 'POST',
    body: JSON.stringify(payload),
  })
}

export function cancelarVenda(id) {
  return request(`/vendas/${id}/cancelar`, { method: 'POST' })
}
