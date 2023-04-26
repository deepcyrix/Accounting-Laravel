describe('bank account create', () => {
  beforeEach(() => {
    cy.portallogin();
  })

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
});


describe('bank transactions latest bank account', () => {
  beforeEach(() => {
    cy.portallogin();
  })

  it('displays list of bank transactions', () => {
    cy.visit('/portal/banking/bank-transactions');
  });

  it('cannot create new bank transactions(withdraw) with 0 beginning balance', () => {
    cy.visit('/portal/banking/bank-transactions');

    cy.get(':nth-child(1) > .dropdown > .btn').click();
    cy.get('[onclick="toggleWithdrawal()"]').click();

    const withdraw = Math.floor(Math.random() * 10000) + 1
    const balance = Math.floor(Math.random() * 10000) + 1
    const vat_input = Math.floor(Math.random() * 30) + 1
    const vat_output = Math.floor(Math.random() * 30) + 1

    cy.get('#date').type('2023-03-08');
    cy.get('textarea[name="desc"]').type('Description');
    cy.get('input[name="withdrawal"]').type(withdraw);
    cy.get('#balance').type(balance);
    cy.get('textarea[name="remarks"]').type('Remarks');
    cy.get('input[name="reference"]').type('Reference');
    cy.get('input[name="vat_input"]').type(vat_input);
    cy.get('input[name="vat_output"]').type(vat_output);


   cy.get('form#update-form').submit();

    cy.get('.toast-error')
      .should('exist')
      .and('contain', 'Cannot create withdraw entry when ending balance has 0.00.');

  });

  it('can create new bank transactions(deposit) with 0 beginning balance', () => {
    cy.visit('/portal/banking/bank-transactions');

    cy.get(':nth-child(1) > .dropdown > .btn').click();
    cy.get('[onclick="toggleDeposit()"]').click();
    
    const today = new Date().toISOString().slice(0, 10);
    const withdraw = Math.floor(Math.random() * 10000) + 1
    const balance = Math.floor(Math.random() * 10000) + 1
    const vat_input = Math.floor(Math.random() * 30) + 1
    const vat_output = Math.floor(Math.random() * 30) + 1

    cy.get('#date').type(today);
    cy.get('textarea[name="desc"]').type('Description');
    cy.get('input[name="deposit"]').type(withdraw);
    cy.get('#balance').type(balance);
    cy.get('textarea[name="remarks"]').type('Remarks');
    cy.get('input[name="reference"]').type('Reference');
    cy.get('input[name="vat_input"]').type(vat_input);
    cy.get('input[name="vat_output"]').type(vat_output);


   cy.get('form#update-form').submit();

    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Successfully Created Bank Transaction');

  });

  it('can edit an bank transactions entry', () => {
    cy.visit('/portal/banking/bank-transactions');

    cy.wait(10000);

    cy.get('.text-center > .empty')
      .should('not.exist'); //not empty table

    cy.get('table') // select the table
    .should('exist') // assert that the table exists
    .find('tbody')
    .find('tr') // select all the rows in the table
    .filter(':contains("Description")') // filter the rows to only those that contain the text "ExVAT"
    .first() // select the first row that matches the filter
    .within(() => { // interact with the cells within the row
      cy.get('td:nth-child(4)') // select the second cell in the row
        .should('contain', 'Description'); // assert that the cell contains the text "ExVAT"
      cy.get('.edit-record > .ti').first().click();
    });

    const today = new Date().toISOString().slice(0, 10);
    const withdraw = Math.floor(Math.random() * 10000) + 1
    const balance = Math.floor(Math.random() * 10000) + 1
    const vat_input = Math.floor(Math.random() * 30) + 1
    const vat_output = Math.floor(Math.random() * 30) + 1

    cy.get('#date').clear().type(today);
    cy.get('textarea[name="desc"]').clear().type('Description Edited');
    cy.get('input[name="deposit"]').clear().type(withdraw);
    cy.get('#balance').clear().type(balance);
    cy.get('textarea[name="remarks"]').clear().type('Remarks Edited');
    cy.get('input[name="reference"]').clear().type('Reference Edited');
    cy.get('input[name="vat_input"]').clear().type(vat_input);
    cy.get('input[name="vat_output"]').clear().type(vat_output);

    cy.get('form#update-form').submit();

    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Successfully Updated Bank Transaction');

  });
})

describe('bank account delete', () => {
  beforeEach(() => {
    cy.portallogin();
  })

  it('deletes an bank accounts entry', () => {
    cy.visit('/portal/banking/bank-accounts');


    cy.get('table') // select the table
    .should('exist') // assert that the table exists
    .find('tbody')
    .find('tr') // select all the rows in the table
    .filter(':contains("Label")') // filter the rows to only those that contain the text "ExVAT"
    .first() // select the first row that matches the filter
    .within(() => { // interact with the cells within the row
      cy.get('td:nth-child(6)') // select the second cell in the row
        .should('contain', 'Label'); // assert that the cell contains the text "ExVAT"
      cy.get('td:nth-child(10) .text-nowrap > a[href="javascript:void(0);"] > .ti').click();
    });


    cy.contains('Are you sure?')
    cy.get('#entity-delete-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Successfully Deleted Bank Account');
  });

});