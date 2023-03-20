describe('sales orders', () => {

  it('displays list of sales orders', () => {
    cy.portallogin();
    cy.visit('/portal/inflows/sales-orders');
  });

  it('can create new sales order', () => {
    cy.portallogin();
    cy.visit('/portal/inflows/sales-orders/create');
    cy.log('--- Force select ---')
    cy.get('#customer-select').select('Deven Lowe', { force: true });
    cy.get('#customer-select').should('have.value', 2);

    cy.get('#status-select').select('Drafting', { force: true });
    cy.get('tr > :nth-child(1) > .form-control').type('Item Name 1');
    cy.get(':nth-child(5) > .col-10 > .card-table > .table > tbody > tr > :nth-child(2) > .form-control').type('Item Description 1');
    cy.get(':nth-child(3) > .form-control').type('{selectAll}45');
    cy.get('.input-icon > .form-control').type('500');

    cy.get('.btn-sm-new-variation').click();
    cy.get(':nth-child(2) > :nth-child(1) > .form-control').type('Item Name 2');
    cy.get(':nth-child(5) > .col-10 > .card-table > .table > tbody > :nth-child(2) > :nth-child(2) > .form-control').type('Item Description 2');
    cy.get(':nth-child(2) > :nth-child(3) > .form-control').type('{selectAll}150');
    cy.get('tbody > :nth-child(2) > :nth-child(4)').type('3500');
    cy.get('#sof-submit').click();
    cy.contains('Are you sure to submit form?');
    cy.get('.swal2-confirm').click();
    cy.contains('Sales Order entry saved!');
    cy.contains('SALES ORDER FORM');
  });
})