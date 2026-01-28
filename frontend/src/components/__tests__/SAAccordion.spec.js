import { describe, it, expect } from 'vitest'
import { mount } from '@vue/test-utils'
import SAAccordion from '../standard/SAAccordion.vue'

describe('SAAccordion', () => {
  it('renders panels and headers properly', () => {
    const panels = [
      { header: 'Home Panel', hasHTML: false, content: 'SA Accordion component!', value: '0' },
      { header: 'About Panel', hasHTML: false, content: 'About content.', value: '1' },
      { header: 'Contact Panel', hasHTML: false, content: 'Contact content.', value: '2' }
    ];
    const wrapper = mount(SAAccordion, { props: { panels } });
    expect(wrapper.text()).toContain('Home Panel');
    expect(wrapper.text()).toContain('About Panel');
    expect(wrapper.text()).toContain('Contact Panel');
    expect(wrapper.text()).toContain('SA Accordion component!');
    expect(wrapper.text()).toContain('About content.');
    expect(wrapper.text()).toContain('Contact content.');
  });

  it('renders HTML content when hasHTML is true', () => {
    const panels = [
      { header: 'HTML Panel', hasHTML: true, content: '<span class="test-html">HTML Content</span>', value: '0' }
    ];
    const wrapper = mount(SAAccordion, { props: { panels } });
    expect(wrapper.html()).toContain('<span class="test-html">HTML Content</span>');
  });
});
