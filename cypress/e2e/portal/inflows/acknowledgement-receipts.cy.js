describe('acknowledgment receipts', () => {

  it('displays list of acknowledgment receipts', () => {
    cy.login();
    cy.visit('/portal/inflows/acknowledgement-receipts');
  });

  it('can create new sales order', () => {
    cy.login();
    cy.visit('/portal/inflows/acknowledgement-receipts/create');
    cy.get('[name="received_from"]').type('secretasdsa ');
  });

});