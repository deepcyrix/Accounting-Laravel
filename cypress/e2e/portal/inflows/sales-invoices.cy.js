describe('sales invoices', () => {

  beforeEach(() => {
    cy.login();
  })

  it('displays list of invoices', () => {
    cy.visit('/portal/inflows/sales-invoices');
  });

})