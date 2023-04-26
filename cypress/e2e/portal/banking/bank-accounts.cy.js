describe('bank accounts', () => {

  beforeEach(() => {
    cy.portallogin();
  })

  it('displays list of bank accounts', () => {
    cy.visit('/portal/banking/bank-accounts');
  });

  it('can create new bank accounts', () => {
    cy.visit('/portal/banking/bank-accounts');

    cy.get('.btn-list > .btn-primary').click();

    const bank_id = Math.floor(Math.random() * 10) + 1
    const type = Math.floor(Math.random() * 5) + 1
    const currency = Math.floor(Math.random() * 30) + 1

    cy.get('#bank_id').select(bank_id);
    cy.get('input[name="account_number"]').type(123456789);
    cy.get('input[name="routing_number"]').type(123456789);
    cy.get('input[name="label"]').type('Label');
    cy.get('#account_type_id').select(type);
    cy.get('#currency_id').select(currency);

    cy.get('form#offcanvas-form').submit();

    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Successfully Created Bank Account');

  });

  it('can edit an bank accounts entry', () => {
    cy.visit('/portal/banking/bank-accounts');

    cy.get('.text-center > .empty')
      .should('not.exist'); //not empty table

    cy.get('table') // select the table
    .should('exist') // assert that the table exists
    .find('tbody')
    .find('tr') // select all the rows in the table
    .filter(':contains("Label")') // filter the rows to only those that contain the text "ExVAT"
    .first() // select the first row that matches the filter
    .within(() => { // interact with the cells within the row
      cy.get('td:nth-child(6)') // select the second cell in the row
        .should('contain', 'Label'); // assert that the cell contains the text "ExVAT"
      cy.get('td:nth-child(10) .text-nowrap > .me-1 > .ti').click();
    });

    const bank_id = Math.floor(Math.random() * 10) + 1
    const type = Math.floor(Math.random() * 5) + 1
    const currency = Math.floor(Math.random() * 30) + 1

    cy.get('#bank_id').select(bank_id);
    cy.get('input[name="label"]').clear().type('Label edit');
    cy.get('#account_type_id').select(type);
    cy.get('#currency_id').select(currency);

    cy.get('form#offcanvas-form').submit();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Successfully Updated Bank Account');

  });

  it('deletes an bank accounts entry', () => {
    cy.visit('/portal/banking/bank-accounts');


    cy.get('table') // select the table
    .should('exist') // assert that the table exists
    .find('tbody')
    .find('tr') // select all the rows in the table
    .filter(':contains("Label edit")') // filter the rows to only those that contain the text "ExVAT"
    .first() // select the first row that matches the filter
    .within(() => { // interact with the cells within the row
      cy.get('td:nth-child(6)') // select the second cell in the row
        .should('contain', 'Label edit'); // assert that the cell contains the text "ExVAT"
      cy.get('td:nth-child(10) .text-nowrap > a[href="javascript:void(0);"] > .ti').click();
    });


    cy.contains('Are you sure?')
    cy.get('#entity-delete-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Successfully Deleted Bank Account');
  });

})