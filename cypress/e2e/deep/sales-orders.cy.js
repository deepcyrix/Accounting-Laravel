describe('sales orders', () => {

  beforeEach(() => {
    cy.login();
  })

  it('displays list of sales orders', () => {
    cy.visit('/deep/inflows/sales-orders');
  });

  it('can create new sales order', () => {
    cy.visit('/deep/inflows/sales-orders');

    cy.get('#create-btn').click();
    cy.url().should('contains', '/create');

    cy.get('#customer-select').select('1', { force: true });

    cy.get('[name="date"]').type('2023-03-08')
    cy.get('#status-select').select('1', { force: true });
    
    const lines = []
    for (let i = 0; i < 2; i++) {
      const item = 'Item ' + (i+1)
      const description = 'Description ' + (i+1)
      const quantity = Math.floor(Math.random() * 15) + 1
      const unitCost = Math.floor(Math.random() * 25) + 1
      const subtotal = quantity * unitCost
      lines.push({ item, description, quantity, unitCost, subtotal })
    }

    cy.get('button[data-bind="click: addLine"]').click();
    cy.get(':nth-child(1) > :nth-child(1) > .form-control').type(lines[0].item);
    cy.get(':nth-child(1) > :nth-child(2) > .form-control').type(lines[0].description);
    cy.get(':nth-child(1) > :nth-child(3) > .form-control').type(lines[0].quantity);
    cy.get(':nth-child(1) > :nth-child(4) > .input-icon > .form-control').type(lines[0].unitCost);
    // cy.get(':nth-child(5) > .mt-2').should('contain', formatCurrency(lines[0].subtotal))
    
    cy.get(':nth-child(2) > :nth-child(1) > .form-control').type(lines[1].item);
    cy.get(':nth-child(5) > .col-10 > .card-table > .table > tbody > :nth-child(2) > :nth-child(2) > .form-control').type(lines[1].description);
    cy.get(':nth-child(2) > :nth-child(3) > .form-control').type(lines[1].quantity);
    cy.get(':nth-child(2) > :nth-child(4) > .input-icon > .form-control').type(lines[1].unitCost);

    cy.get('#so-form').submit()
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Sales Order entry saved!');

  });

  it('can edit an sales order entry', () => {

    function formatCurrency(value) {
      var formatter = new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'PHP',
      });
      return formatter.format(value);
    }

    cy.visit('/deep/inflows/sales-orders');

    cy.get(':nth-child(1) > :nth-child(8) > .text-nowrap > .me-1 > .ti').click();
    cy.url().should('contains', '/edit');

    cy.get('button[data-bind="click: addLine"]').click();
    cy.get(':nth-child(3) > :nth-child(1) > .form-control').type('Item Added');
    cy.get(':nth-child(3) > :nth-child(2) > .form-control').type('This is on edit page');
    cy.get(':nth-child(3) > :nth-child(3) > .form-control').type(10);
    cy.get(':nth-child(3) > :nth-child(4) > .input-icon > .form-control').type(70);
    cy.contains(formatCurrency(10 * 70));

    cy.get('form#so-form').submit();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Sales Order entry updated!');

  });

  it('can show sales order details', () => {
    cy.visit('/deep/inflows/sales-orders');
    cy.get(':nth-child(1) > .text-primary > a').click();
    cy.contains('Sales Order Entry details');
  });

  it('deletes an sales order entry', () => {
    cy.visit('/deep/inflows/sales-orders');
    cy.get(':nth-child(1) > :nth-child(8) > .text-nowrap > [href="javascript:void(0);"] > .ti').click();
    cy.contains('Are you sure?')
    cy.get('#entity-delete-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Sales Order entry deleted!');
  });

  it('can access sales orders archive', () => {
    cy.visit('/deep/inflows/sales-orders');
    cy.get('#archive-btn').click();
    cy.url().should('contains', '/archives');
  });

  it('can force delete archive entry', () => {
    cy.visit('/deep/inflows/sales-orders/archives');
    cy.get(':nth-child(1) > :nth-child(8) > .text-nowrap > .delete-record > .ti').click();
    cy.contains('Do you really want to remove this Sales Order?');
    cy.get('#entity-delete-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Sales Order entry deleted');
  });

  it('can restore deleted archive entry', () => {
    cy.visit('/deep/inflows/sales-orders');
    cy.get(':nth-child(1) > :nth-child(8) > .text-nowrap > [href="javascript:void(0);"] > .ti').click();
    cy.contains('Are you sure?')
    cy.get('#entity-delete-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Sales Order entry deleted!');
    cy.visit('/deep/inflows/sales-orders/archives');
    cy.get(':nth-child(1) > :nth-child(11) > .text-nowrap > .restore-record > .ti').click();
    cy.contains('Do you really want to restore the selected entry?');
    cy.get('#entity-restore-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Sales Order entry has been restored successfully!');
  });

});