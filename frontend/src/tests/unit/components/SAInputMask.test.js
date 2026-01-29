import { describe, it, expect } from 'vitest';
import { mount } from '@vue/test-utils';
import SAInputMask from '@/components/standard/SAInputMask.vue';

// Mock PrimeVue configuration
const globalConfig = {
  config: {
    globalProperties: {
      $primevue: {
        config: {
          inputStyle: 'outlined'
        }
      }
    }
  }
};

describe('SAInputMask', () => {
  it('renders input and label (float label)', () => {
    const wrapper = mount(SAInputMask, {
      props: { label: 'Test Label', fieldID: 'test-mask', floatTheLabel: true, variant: 'filled' },
      global: globalConfig
    });
    expect(wrapper.find('input#test-mask').exists()).toBe(true);
    expect(wrapper.find('label[for="test-mask"]').text()).toContain('Test Label');
  });

  it('renders input and label (non-float label)', () => {
    const wrapper = mount(SAInputMask, {
      props: { label: 'Test Label', fieldID: 'test-mask', floatTheLabel: false, variant: 'filled' },
      global: globalConfig
    });
    expect(wrapper.find('input#test-mask').exists()).toBe(true);
    expect(wrapper.find('label[for="test-mask"]').text()).toContain('Test Label');
  });

  it('accepts and displays value', async () => {
    const wrapper = mount(SAInputMask, {
      props: { modelValue: '123456789', fieldID: 'test-mask', mask: '999999999', variant: 'filled' },
      global: globalConfig
    });
    const input = wrapper.find('input#test-mask');
    expect(input.element.value).toBe('123456789');
  });

  it('emits update:model-value on input', async () => {
    const wrapper = mount(SAInputMask, {
      props: { modelValue: '', fieldID: 'test-mask', mask: '999999999', variant: 'filled' },
      global: globalConfig
    });
    const input = wrapper.find('input#test-mask');
    await input.setValue('987654321');
    expect(wrapper.emitted('update:model-value')).toBeTruthy();
    expect(wrapper.emitted('update:model-value')[0][0]).toBe('987654321');
  });

  it('shows error message when hasError is true', () => {
    const wrapper = mount(SAInputMask, {
      props: { hasError: true, errorMessage: 'Custom error', fieldID: 'test-mask', variant: 'filled' },
      global: globalConfig
    });
    expect(wrapper.find('.p-error').text()).toContain('Custom error');
  });

  it('shows help text', () => {
    const wrapper = mount(SAInputMask, {
      props: { helpText: 'Helpful info', fieldID: 'test-mask', variant: 'filled' },
      global: globalConfig
    });
    expect(wrapper.text()).toContain('Helpful info');
  });

  it('disables input when disabled is true', () => {
    const wrapper = mount(SAInputMask, {
      props: { disabled: true, fieldID: 'test-mask', variant: 'filled' },
      global: globalConfig
    });
    expect(wrapper.find('input#test-mask').attributes('disabled')).toBeDefined();
  });

  it('renders required indicator', () => {
    const wrapper = mount(SAInputMask, {
      props: { required: true, label: 'Test Label', fieldID: 'test-mask', variant: 'filled' },
      global: globalConfig
    });
    expect(wrapper.find('label .required').exists()).toBe(true);
  });

  it('has appropriate ARIA attributes when there is an error', async () => {
    const wrapper = mount(SAInputMask, {
      props: { hasError: true, errorMessage: 'Custom error', fieldID: 'test-mask', variant: 'filled' },
      global: globalConfig
    });
    await wrapper.vm.$nextTick();
    const input = wrapper.find('input#test-mask');
    expect(input.attributes('aria-invalid')).toBe('true');
    expect(input.attributes('aria-describedby')).toBeDefined();
    const errorId = input.attributes('aria-describedby');
    expect(wrapper.find(`#${errorId}`).exists()).toBe(true);
    expect(wrapper.find(`#${errorId}`).text()).toContain('Custom error');
  });

  it('sets aria-label and aria-labelledby when provided', () => {
    const wrapper = mount(SAInputMask, {
      props: { fieldID: 'test-mask', ariaLabel: 'Aria Label', ariaLabelledby: 'labelledby-id', variant: 'filled' },
      global: globalConfig
    });
    const input = wrapper.find('input#test-mask');
    expect(input.attributes('aria-label')).toBe('Aria Label');
    expect(input.attributes('aria-labelledby')).toBe('labelledby-id');
  });
});
