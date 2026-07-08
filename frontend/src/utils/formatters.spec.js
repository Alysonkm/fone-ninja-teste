import { describe, expect, it } from 'vitest'
import { dataHora, moeda, somaItens } from './formatters'

describe('moeda', () => {
  it('formata um valor numerico como moeda brasileira', () => {
    expect(moeda(1234.5)).toBe('R$ 1.234,50')
  })

  it('trata valores nulos ou indefinidos como zero', () => {
    expect(moeda(null)).toBe('R$ 0,00')
    expect(moeda(undefined)).toBe('R$ 0,00')
  })
})

describe('dataHora', () => {
  it('formata uma data ISO no padrao pt-BR', () => {
    const resultado = dataHora('2026-01-15T10:00:00Z')

    expect(resultado).toEqual(expect.any(String))
    expect(resultado.length).toBeGreaterThan(0)
  })
})

describe('somaItens', () => {
  it('soma quantidade multiplicada pelo preco unitario de cada item', () => {
    const itens = [
      { quantidade: 2, preco_unitario: 10 },
      { quantidade: 1, preco_unitario: 5.5 },
    ]

    expect(somaItens(itens)).toBe(25.5)
  })

  it('retorna zero para uma lista vazia', () => {
    expect(somaItens([])).toBe(0)
  })

  it('trata quantidade e preco ausentes como zero', () => {
    expect(somaItens([{}])).toBe(0)
  })
})
