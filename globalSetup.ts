import { Browser, chromium, expect, Page} from "@playwright/test";

async function globalSetup(){
    const browser : Browser =  await chromium.launch({ headless: false });
    const context = await browser.newContext();
    const page : Page = await context.newPage();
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
    await expect(page.getByRole('heading', { name: 'Maxima', exact: true })).toBeVisible({ timeout:30000 });

    await page.context().storageState({ path: "./loginAuth.json" });
    
    await browser.close();
}

export default globalSetup;