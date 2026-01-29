import { describe, it, expect } from 'vitest';
import { mount } from '@vue/test-utils';
import SAInputText from '@/components/standard/SAInputText.vue';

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

describe('SAInputText', () => {
  it('renders input and label (float label)', () => {
    const wrapper = mount(SAInputText, {
      props: { label: 'Test Label', fieldID: 'test-input', floatTheLabel: true },
      global: globalConfig
    });
    expect(wrapper.find('input#test-input').exists()).toBe(true);
    expect(wrapper.find('label[for="test-input"]').text()).toContain('Test Label');
  });

  it('renders input and label (non-float label)', () => {
    const wrapper = mount(SAInputText, {
      props: { label: 'Test Label', fieldID: 'test-input', floatTheLabel: false },
      global: globalConfig
    });
    expect(wrapper.find('input#test-input').exists()).toBe(true);
    expect(wrapper.find('label[for="test-input"]').text()).toContain('Test Label');
  });

  it('accepts and displays value', async () => {
    const wrapper = mount(SAInputText, {
      props: { modelValue: 'Hello', fieldID: 'test-input' },
      global: globalConfig
    });
    const input = wrapper.find('input#test-input');
    expect(input.element.value).toBe('Hello');
  });

  it('emits update:model-value on input', async () => {
    const wrapper = mount(SAInputText, {
      props: { modelValue: '', fieldID: 'test-input' },
      global: globalConfig
    });
    const input = wrapper.find('input#test-input');
    await input.setValue('New Value');
    expect(wrapper.emitted('update:model-value')).toBeTruthy();
    expect(wrapper.emitted('update:model-value')[0][0]).toBe('New Value');
  });

  it('shows error message when hasError is true', () => {
    const wrapper = mount(SAInputText, {
      props: { hasError: true, errorMessage: 'Custom error', fieldID: 'test-input' },
      global: globalConfig
    });
    expect(wrapper.find('.p-error').text()).toContain('Custom error');
  });

  it('shows help text', () => {
    const wrapper = mount(SAInputText, {
      props: { helpText: 'Helpful info', fieldID: 'test-input' },
      global: globalConfig
    });
    expect(wrapper.text()).toContain('Helpful info');
  });

  it('disables input when disabled is true', () => {
    const wrapper = mount(SAInputText, {
      props: { disabled: true, fieldID: 'test-input' },
      global: globalConfig
    });
    expect(wrapper.find('input#test-input').attributes('disabled')).toBeDefined();
  });

  it('renders required indicator', () => {
    const wrapper = mount(SAInputText, {
      props: { required: true, label: 'Test Label', fieldID: 'test-input' },
      global: globalConfig
    });
    expect(wrapper.find('label .required').exists()).toBe(true);
  });

  // Adds accessibility tests
  it('has appropriate ARIA attributes when there is an error', () => {
    const wrapper = mount(SAInputText, {
      props: { hasError: true, errorMessage: 'Custom error', fieldID: 'test-input' },
      global: globalConfig
    });
    const input = wrapper.find('input#test-input');
    expect(input.attributes('aria-invalid')).toBe('true');
    expect(input.attributes('aria-describedby')).toBeDefined();
  });
});
