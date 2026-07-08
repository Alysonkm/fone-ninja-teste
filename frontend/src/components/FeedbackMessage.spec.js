import { describe, expect, it } from 'vitest'
import { mount } from '@vue/test-utils'
import FeedbackMessage from './FeedbackMessage.vue'

describe('FeedbackMessage', () => {
  it('nao renderiza nada quando o texto esta vazio', () => {
    const wrapper = mount(FeedbackMessage, {
      props: { tipo: '', texto: '' },
    })

    expect(wrapper.find('section').exists()).toBe(false)
  })

  it('renderiza a mensagem de sucesso com o icone correto', () => {
    const wrapper = mount(FeedbackMessage, {
      props: { tipo: 'sucesso', texto: 'Operacao concluida' },
    })

    expect(wrapper.text()).toContain('Operacao concluida')
    expect(wrapper.classes()).toContain('sucesso')
  })

  it('renderiza a mensagem de erro com o icone correto', () => {
    const wrapper = mount(FeedbackMessage, {
      props: { tipo: 'erro', texto: 'Algo deu errado' },
    })

    expect(wrapper.text()).toContain('Algo deu errado')
    expect(wrapper.classes()).toContain('erro')
  })
})
