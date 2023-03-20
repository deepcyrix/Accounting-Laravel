describe('sales invoices', () => {

  beforeEach(() => {
    cy.portallogin();
  })

  it('displays list of invoices', () => {
    cy.visit('/portal/inflows/sales-invoices');
  });

})