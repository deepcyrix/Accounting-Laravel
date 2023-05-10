describe('custodian create',()=> {
  beforeEach(() => {
    cy.portallogin();
  })

  it('can create new fund accounts', () => {
    cy.visit('/portal/funds/custodians');

    cy.get('.store-record').click();

    cy.get('input[name="name"]').type('Sample Name');
    cy.get('input[name="position"]').type('SamplePosition');
    cy.get('input[name="email"]').type('sample_email@gmail.com');
    cy.get('input[name="contact_num"]').type(123456789);

    cy.get('form#offcanvas-form').submit();

    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Successfully Created Custodian');
  })
});

describe('fund account create', () => {
  beforeEach(() => {
    cy.portallogin();
  })

  it('can create new fund accounts', () => {
    cy.visit('/portal/funds/fund-accounts');

    cy.get('.btn-list > .btn-primary').click();

    const custodian_id = Math.floor(Math.random() * 1) + 1
    const type = Math.floor(Math.random() * 5) + 1
    const currency = Math.floor(Math.random() * 30) + 1

    const categories = ['revolving', 'petty-cash'];
    const randomIndex = Math.floor(Math.random() * categories.length);
    const category = categories[randomIndex];

    cy.get('#custodian_id').select(custodian_id, { force: true });
    cy.get('select[name="category"]').select(category);
    cy.get('textarea[name="purpose"]').type('Purpose Sample');
    cy.get('input[name="label"]').type('Label');
    cy.get('#currency_id').select(currency, { force: true });

    cy.get('form#offcanvas-form').submit();

    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Successfully Created Fund Account');

  });
});


describe('fund transactions latest fund account', () => {
  beforeEach(() => {
    cy.portallogin();
  })

  it('displays list of fund transactions', () => {
    cy.visit('/portal/funds/fund-transactions');
  });

  it('cannot create new fund transactions(withdraw) with 0 beginning balance', () => {
    cy.visit('/portal/funds/fund-transactions');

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

  it('can create new fund transactions(deposit) with 0 beginning balance', () => {
    cy.visit('/portal/funds/fund-transactions');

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
      .and('contain', 'Successfully Created Fund Transaction');

  });

  it('can edit an fund transactions entry', () => {
    cy.visit('/portal/funds/fund-transactions');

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
      .and('contain', 'Successfully Updated Fund Transaction');

  });
})

describe('fund account delete', () => {
  beforeEach(() => {
    cy.portallogin();
  })

  it('deletes an fund accounts entry', () => {
    cy.visit('/portal/funds/fund-accounts');


    cy.get('table') // select the table
    .should('exist') // assert that the table exists
    .find('tbody')
    .find('tr') // select all the rows in the table
    .filter(':contains("Label")') // filter the rows to only those that contain the text "ExVAT"
    .first() // select the first row that matches the filter
    .within(() => { // interact with the cells within the row
      cy.get('td:nth-child(6)') // select the second cell in the row
        .should('contain', 'Label'); // assert that the cell contains the text "ExVAT"
      cy.get('td:nth-child(9) .text-nowrap > a[href="javascript:void(0);"] > .ti').click();
    });


    cy.contains('Are you sure?')
    cy.get('#entity-delete-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Successfully Deleted Fund Account');
  });

});

describe('custodian delete', () => {
  beforeEach(() => {
    cy.portallogin();
  })

  it('deletes an custodian entry', () => {
    cy.visit('/portal/funds/custodians');


    cy.get('table') // select the table
    .should('exist') // assert that the table exists
    .find('tbody')
    .find('tr') // select all the rows in the table
    .filter(':contains("Sample Name")') // filter the rows to only those that contain the text "ExVAT"
    .first() // select the first row that matches the filter
    .within(() => { // interact with the cells within the row
      cy.get('td:nth-child(3)') // select the second cell in the row
        .should('contain', 'Sample Name'); // assert that the cell contains the text "ExVAT"
      cy.get('td:nth-child(8) .text-nowrap > a[href="javascript:void(0);"] > .ti').click();
    });


    cy.contains('Are you sure?')
    cy.get('#entity-delete-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Successfully Deleted Custodian');
  });

});