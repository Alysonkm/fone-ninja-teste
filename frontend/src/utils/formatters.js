export function moeda(valor) {
  return Number(valor || 0).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' })
}

export function dataHora(valor) {
  return new Date(valor).toLocaleString('pt-BR')
}

export function somaItens(itens) {
  return itens.reduce((total, item) => total + Number(item.quantidade || 0) * Number(item.preco_unitario || 0), 0)
}
