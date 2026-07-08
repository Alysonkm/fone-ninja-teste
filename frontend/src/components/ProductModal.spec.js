import { beforeEach, describe, expect, it, vi } from 'vitest'
import { mount } from '@vue/test-utils'
import ProductModal from './ProductModal.vue'
import { criarProduto } from '../services/api'

vi.mock('../services/api', () => ({
  criarProduto: vi.fn(),
}))

describe('ProductModal', () => {
  beforeEach(() => {
    criarProduto.mockReset()
  })

  it('emite close ao clicar no fundo do modal', async () => {
    const wrapper = mount(ProductModal)

    await wrapper.find('.modal-backdrop').trigger('click')

    expect(wrapper.emitted('close')).toHaveLength(1)
  })

  it('envia o formulario, notifica sucesso e fecha o modal', async () => {
    let payloadEnviado = null
    criarProduto.mockImplementation(async (payload) => {
      payloadEnviado = { ...payload }
      return { id: 1, nome: 'Fone Bluetooth' }
    })

    const wrapper = mount(ProductModal)

    await wrapper.find('input:not([type])').setValue('Fone Bluetooth')
    await wrapper.find('input[type="number"]').setValue('99.9')
    await wrapper.find('form').trigger('submit.prevent')
    await wrapper.vm.$nextTick()

    expect(payloadEnviado).toEqual({ nome: 'Fone Bluetooth', preco_venda: 99.9 })
    expect(wrapper.emitted('notify')[0][0]).toMatchObject({ tipo: 'sucesso' })
    expect(wrapper.emitted('saved')).toHaveLength(1)
    expect(wrapper.emitted('close')).toHaveLength(1)
  })

  it('notifica erro quando a criacao do produto falha', async () => {
    criarProduto.mockRejectedValue(new Error('Nao foi possivel concluir a operacao.'))

    const wrapper = mount(ProductModal)

    await wrapper.find('form').trigger('submit.prevent')
    await wrapper.vm.$nextTick()

    expect(wrapper.emitted('notify')[0][0]).toMatchObject({
      tipo: 'erro',
      texto: 'Nao foi possivel concluir a operacao.',
    })
    expect(wrapper.emitted('close')).toBeUndefined()
  })
})
