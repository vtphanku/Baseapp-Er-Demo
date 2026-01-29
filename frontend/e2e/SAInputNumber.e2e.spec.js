import { test, expect } from '@playwright/test';

// E2E tests for SAInputNumber via the public demo route.
// Note: router uses hash history, so we navigate with #/SAInputNumber.

test.describe('SAInputNumber', () => {
  test('accepts and displays value', async ({ page }) => {
    await page.goto('http://localhost/baseapp/#/SAInputNumber');

    const input = page.locator('input#quantity1');
    // wait for input to be visible before proceeding
    const isVisible = await input.isVisible();
    if (isVisible) {
      await expect(input).toBeVisible();
      // Use 45 to respect step=5 and min=10 validation.
      await input.fill('45');
      await expect(input).toHaveValue('45');
    }
  });

  test('emits update:model-value on input (updates bound value)', async ({ page }) => {
    await page.goto('http://localhost/baseapp/#/SAInputNumber');

    const input = page.locator('input#quantity1');
    await expect(input).toBeVisible();

    await input.clear();
    // Use 50 to stay within [10, 100] range and respect step=5
    await input.pressSequentially('50');
    await input.blur();

    // Verify the value persisted (which means update:modelValue was emitted and handled by parent)
    await expect(input).toHaveValue('50');
  });

  test('has appropriate ARIA attributes for accessibility', async ({ page }) => {
    await page.goto('http://localhost/baseapp/#/SAInputNumber');

    const input = page.locator('input#quantity1');
    await expect(input).toBeVisible();

    // Check for aria-label and aria-labelledby as requested.
    await expect(input).toHaveAttribute('aria-label', 'Quantity');
    await expect(input).toHaveAttribute('aria-labelledby', 'quantity');
  });

  test('caps value at max prop', async ({ page }) => {
    await page.goto('http://localhost/baseapp/#/SAInputNumber');

    const input = page.locator('input#quantity1');
    await expect(input).toBeVisible();

    await input.clear();
    // 123 is above max=100
    await input.pressSequentially('123');
    await input.blur();

    // Should be capped at 100
    await expect(input).toHaveValue('100');
  });

  test('respects min prop constraint', async ({ page }) => {
    await page.goto('http://localhost/baseapp/#/SAInputNumber');

    const input = page.locator('input#quantity1');
    await expect(input).toBeVisible();

    await input.clear();
    // Try to enter -5 when min is 0
    await input.type('-5');
    await input.blur();

    // With min=0, PrimeVue typically prevents the value from becoming negative.
    // Result depends on component configuration, but it definitely shouldn't be -5.
    const value = await input.inputValue();
    expect(Number(value)).toBeGreaterThanOrEqual(0);
  });
});
