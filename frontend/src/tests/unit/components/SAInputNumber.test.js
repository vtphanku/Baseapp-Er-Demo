import { describe, it, expect } from 'vitest';
import { mount } from '@vue/test-utils';
import SAInputNumber from '@/components/standard/SAInputNumber.vue';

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

describe('SAInputNumber', () => {
  it('renders input and label (float label)', () => {
    const wrapper = mount(SAInputNumber, {
      props: { label: 'Test Label', fieldID: 'test-number', floatTheLabel: true },
      global: globalConfig
    });
    expect(wrapper.find('input#test-number').exists()).toBe(true);
    expect(wrapper.find('label[for="test-number"]').text()).toContain('Test Label');
  });

  it('renders input and label (non-float label)', () => {
    const wrapper = mount(SAInputNumber, {
      props: { label: 'Test Label', fieldID: 'test-number', floatTheLabel: false },
      global: globalConfig
    });
    expect(wrapper.find('input#test-number').exists()).toBe(true);
    expect(wrapper.find('label[for="test-number"]').text()).toContain('Test Label');
  });

  it('shows error message when hasError is true', async () => {
    const wrapper = mount(SAInputNumber, {
      props: { hasError: true, errorMessage: 'Custom error', fieldID: 'test-number' },
      global: globalConfig
    });
    await wrapper.vm.$nextTick();
    expect(wrapper.find('.p-error').text()).toContain('Custom error');
  });

  it('shows help text', () => {
    const wrapper = mount(SAInputNumber, {
      props: { helpText: 'Helpful info', fieldID: 'test-number' },
      global: globalConfig
    });
    expect(wrapper.text()).toContain('Helpful info');
  });

  it('disables input when disabled is true', () => {
    const wrapper = mount(SAInputNumber, {
      props: { disabled: true, fieldID: 'test-number' },
      global: globalConfig
    });
    expect(wrapper.find('input#test-number').attributes('disabled')).toBeDefined();
  });

  it('renders required indicator', () => {
    const wrapper = mount(SAInputNumber, {
      props: { required: true, label: 'Test Label', fieldID: 'test-number' },
      global: globalConfig
    });
    expect(wrapper.find('label .required').exists()).toBe(true);
  });



  it('sets aria-label and aria-labelledby when provided', () => {
    const wrapper = mount(SAInputNumber, {
      props: { fieldID: 'test-number', ariaLabel: 'Aria Label', ariaLabelledby: 'labelledby-id' },
      global: globalConfig
    });
    const input = wrapper.find('input#test-number');
    expect(input.attributes('aria-label')).toBe('Aria Label');
    expect(input.attributes('aria-labelledby')).toBe('labelledby-id');
  });



  it('renders placeholder', () => {
    const wrapper = mount(SAInputNumber, {
      props: { fieldID: 'test-number', placeholder: 'Enter a number' },
      global: globalConfig
    });
    const input = wrapper.find('input#test-number');
    expect(input.attributes('placeholder')).toBe('Enter a number');
  });
});
