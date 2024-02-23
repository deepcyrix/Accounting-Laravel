import { test, expect } from '@playwright/test';

test('create approver', async ({ page }) => {
  await page.goto('https://solarflow.test');
  await page.locator('a').filter({ hasText: 'Alpha Corporation' }).click();
  await page.getByRole('link', { name: ' Manage Masterlist' }).click();
  await page.getByRole('link', { name: ' Approvers List of all the' }).click();
  await page.waitForLoadState('networkidle');
  await page.getByText('New').click();
  await page.getByPlaceholder('enter name..').fill('Charles Boyle');
  await page.getByPlaceholder('enter name..').press('Tab');
  await page.getByPlaceholder('write position..').fill('HR Position');
  await page.getByRole('button', { name: 'Save changes' }).click();
  await page.waitForLoadState('networkidle');
  await expect(page.getByRole('heading', { name: 'Approver' })).toBeVisible();
  await expect(page.locator('#alert-success div').filter({ hasText: 'Approver saved successfully!' })).toBeVisible();
});

test('delete approver', async ({ page }) => {
    await page.goto('https://solarflow.test');
    await page.locator('a').filter({ hasText: 'Alpha Corporation' }).click();
    await page.getByRole('link', { name: ' Manage Masterlist' }).click();
    await page.getByRole('link', { name: ' Approvers List of all the' }).click();
    await page.waitForLoadState('networkidle');
    await page.locator('td:nth-child(6)').first().click();
    await page.waitForLoadState('networkidle');
    await page.getByRole('button', { name: 'Delete' }).click();
    await expect(page.getByRole('heading', { name: 'Approver' })).toBeVisible();
});

test('bulk delete approver', async ({ page }) => {
    await page.goto('https://solarflow.test');
    await page.locator('a').filter({ hasText: 'Alpha Corporation' }).click();
    await page.getByRole('link', { name: ' Manage Masterlist' }).click();
    await page.getByRole('link', { name: ' Approvers List of all the' }).click();
    await page.waitForLoadState('networkidle');
    await page.locator('td').first().click();
    // await page.locator('tr:nth-child(2) > td').first().click();
    await page.getByRole('button', { name: ' Bulk Actions' }).click();
    await page.getByText('Delete Selected').click();
    await page.getByRole('button', { name: ' Delete 1 items' }).click();
    await page.waitForLoadState('networkidle');
    await expect(page.getByRole('heading', { name: 'Approver' })).toBeVisible();
    await page.waitForLoadState('networkidle');
    await expect(page.locator('#alert-success div').filter({ hasText: 'Selected entries have been' })).toBeVisible();
});