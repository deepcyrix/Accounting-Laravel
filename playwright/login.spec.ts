import { test, expect } from '@playwright/test';
import { isContext } from 'vm';

test.use({storageState: "./NoAuth.json"});
test('success loggin in', async ({ page, context }) => {
//   await context.storageState({ path: './NoAuth.json' });
  await page.goto('https://solarflow.test/login');
  await page.getByPlaceholder('Enter email').click();
  await page.getByPlaceholder('Enter email').fill('elyon@shepherdscribe.com');
  await page.getByPlaceholder('Enter email').press('Tab');
  await page.getByRole('link', { name: 'I forgot password' }).press('Tab');
  await page.getByPlaceholder('Password').click();
  await page.getByPlaceholder('Password').fill('2023ClientMgrYarn?#$');
  await page.getByPlaceholder('Password').press('Tab');
  await page.getByRole('link', { name: '' }).press('Tab');
  await page.getByLabel('Remember me on this device').press('Tab');
  await page.getByRole('button', { name: 'Login' }).press('Enter');
  await expect(page.getByRole('heading', { name: 'Maxima', exact: true })).toBeVisible();
});

// test('success logging out', async ({ page }) => {
//     await page.goto('https://solarflow.test');
//     await expect(page.getByRole('heading', { name: 'Maxima', exact: true })).toBeVisible({timeout:30000});
//     await page.getByLabel('Open user menu').nth(1).click();
//     await page.getByRole('link', { name: ' Logout' }).click();
//     await expect(page.getByText('Cash Flow Management System')).toBeVisible();
// });