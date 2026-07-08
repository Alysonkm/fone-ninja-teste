import { describe, expect, it } from 'vitest'
import { mount } from '@vue/test-utils'
import MainTabs from './MainTabs.vue'

describe('MainTabs', () => {
  it('renderiza um botao para cada aba disponivel', () => {
    const wrapper = mount(MainTabs, {
      props: { abaAtual: 'produtos' },
    })

    expect(wrapper.findAll('button')).toHaveLength(4)
  })

  it('marca como ativa a aba correspondente a prop abaAtual', () => {
    const wrapper = mount(MainTabs, {
      props: { abaAtual: 'vendas' },
    })

    const botoes = wrapper.findAll('button')
    const ativo = botoes.find((botao) => botao.classes().includes('active'))

    expect(ativo.text()).toContain('Vendas')
  })

  it('emite update:abaAtual ao clicar em uma aba', async () => {
    const wrapper = mount(MainTabs, {
      props: { abaAtual: 'produtos' },
    })

    await wrapper.findAll('button')[1].trigger('click')

    expect(wrapper.emitted('update:abaAtual')).toEqual([['compras']])
  })
})
