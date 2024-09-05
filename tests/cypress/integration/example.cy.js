describe('Example Test', () => {
    it('shows a homepage', () => {
        cy.visit('/login');

        cy.contains('Login');
    });
});
