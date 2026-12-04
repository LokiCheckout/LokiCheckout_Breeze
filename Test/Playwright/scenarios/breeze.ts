import {Field, ShippingMethod, PaymentMethod, PlaceOrderButton, SuccessPage} from '@loki-checkout/checkout-objects';
import {setupCheckout} from '@loki/setup-checkout';
import {test, expect} from '@loki/test';
import moduleConfig, {Theme, withTheme} from '../config/config';

export const defineBreezeTests = (theme: Theme) => {
    test.describe(`Breeze module test (${theme.name})`, () => {
        test('should render the checkout without errors', async ({page, context}) => {
            const pageErrors: string[] = [];
            page.on('pageerror', error => pageErrors.push(error.message));

            await setupCheckout(page, context, withTheme(moduleConfig, theme));

            const hasHyva = await page.evaluate(() => typeof (window as any).hyva === 'object');
            expect(hasHyva).toBe(theme.isHyva);

            for (const fieldName of ['customer.email', 'shipping.firstname', 'shipping.lastname']) {
                await expect(new Field(page, fieldName).getLocator()).toBeVisible();
            }

            expect(pageErrors).toEqual([]);
        });

        test('should allow me to checkout completely', async ({page, context}) => {
            await setupCheckout(page, context, withTheme(moduleConfig, theme));

            const fields = {
                'customer.email': 'jane@example.com',
                'shipping.firstname': 'Jane',
                'shipping.lastname': 'Doe',
                'shipping.company': 'Yireo',
                'shipping.city': 'Baarn',
                'shipping.street0': 'Amalialaan',
                'shipping.street1': '126',
                'shipping.telephone': '0123456789',
            };

            for (const [fieldName, fieldValue] of Object.entries(fields)) {
                const field = new Field(page, fieldName);
                await field.fill(fieldValue);
                await field.expectValue(fieldValue);
            }

            await (new ShippingMethod(page, 'flatrate_flatrate')).select();
            await (new PaymentMethod(page, 'checkmo')).select();
            await (new PlaceOrderButton(page)).click();

            await new SuccessPage(page).expectToBeLoaded();
        });
    });
};
