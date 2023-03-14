describe('progress billing invoices', () => {

  beforeEach(() => {
    cy.login();
  })

  it('displays list of invoices', () => {
    cy.visit('/deep/inflows/progress-billing-invoices');
  });

  it('can create new VAT Exclusive Progress Billing Invoice(Draft)', () => {
    cy.visit('/deep/inflows/progress-billing-invoices');

    cy.get('.btn-list > :nth-child(2) > .btn').click();
    cy.get('[href="http://solarflow.test/deep/inflows/progress-billing-invoices/create/vat-exclusive"]').click();
    cy.url().should('contains', '/create/vat-exclusive');

    cy.get(':nth-child(8) > .form-control').select('1');
    cy.get('#customer-select').select('1', { force: true });

    const lines = []
    for (let i = 0; i < 2; i++) {
      const item = 'Item ' + (i+1)
      const description = 'Description for item ' + (i+1)
      const quantity = Math.floor(Math.random() * 15) + 1
      const amount = Math.floor(Math.random() * 25) + 1
      const percent = Math.floor(Math.random() * 25) + 1
      const down_amount = Math.floor(Math.random() * 25) + 1
      lines.push({ item, description, quantity, amount,percent,down_amount })
    }

    //Item
    cy.get('[data-bind="foreach: lines"] > :nth-child(1) > :nth-child(1) > .form-control').type(lines[0].item);
    cy.get(':nth-child(2) > [type="text"]').type(lines[0].description);
    cy.get(':nth-child(3) > .form-control').clear().type(lines[0].quantity);
    cy.get('.input-icon > .form-control').clear().type(lines[0].amount);
    cy.get(':nth-child(2) > table > tbody > tr > :nth-child(1) > .form-control').type('Breakdown 1');
    cy.get(':nth-child(2) > table > tbody > tr > :nth-child(2) > .form-control').type(5);

    //add second breakdown for item 1
    cy.get('[data-bind="foreach: lines"] > :nth-child(1) > :nth-child(2) > [href="#"]').click();
    cy.get(':nth-child(2) > :nth-child(1) > .form-control').type('Breakdown 2');
    cy.get(':nth-child(2) > :nth-child(2) > .form-control').type(105);

    //Adding item 2
    cy.get('.col-12 > .btn').click();
    cy.get('[data-bind="foreach: lines"] > :nth-child(2) > :nth-child(1) > .form-control').type(lines[1].item);
    cy.get(':nth-child(2) > :nth-child(2) > [type="text"]').type(lines[1].description);
    cy.get(':nth-child(2) > :nth-child(3) > .form-control').clear().type(lines[1].quantity);
    cy.get(':nth-child(2) > :nth-child(4) > .input-icon > .form-control').clear().type(lines[1].amount);
    cy.get(':nth-child(2) > :nth-child(2) > table > tbody > tr > :nth-child(1) > .form-control').type('Breakdown 1');
    cy.get(':nth-child(2) > :nth-child(2) > table > tbody > tr > :nth-child(2) > .form-control').type(5);

    cy.get('.mb-md-0 > .mb-3 > #note').type('private notes of the invoice');

    //Downpayment
    cy.get('.d-flex > [placeholder="description"]').type('description 1');
    cy.get('.input-group > .form-control').clear().type(lines[0].percent);
    cy.get('[placeholder="amount"]').clear().type(lines[0].down_amount);

    //2nd Downpayment
    cy.get('.invoice-calculations > [href="#"]').click();
    cy.get(':nth-child(2) > [placeholder="description"]').type('description 2')
    cy.get(':nth-child(2) > .input-group > .form-control').clear().type(lines[1].percent);
    cy.get(':nth-child(2) > [placeholder="amount"]').clear().type(lines[1].down_amount);

    cy.get('.col-12 > .mb-3 > #note').type('valid public notes');

    //Save as Draft
    cy.get('.btn-outline-secondary').click();
    cy.get('.swal2-confirm').click();

    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'VAT Exclusive invoice saved!');

  });

  it('can edit an VAT Exclusive Progress Billing Invoice (Submit)', () => {
    cy.visit('/deep/inflows/progress-billing-invoices');

    cy.get('.text-center > .empty')
      .should('not.exist'); //not empty table

    cy.get('table') // select the table
    .should('exist') // assert that the table exists
    .find('tr') // select all the rows in the table
    .filter(':contains("ExVAT")') // filter the rows to only those that contain the text "ExVAT"
    .first() // select the first row that matches the filter
    .within(() => { // interact with the cells within the row
      cy.get('td:nth-child(8)') // select the second cell in the row
        .should('contain', 'ExVAT'); // assert that the cell contains the text "ExVAT"
      cy.get('td:nth-child(10) .text-nowrap > .me-1 > .ti').click();
    });

    cy.url().should('contains', '/edit');
    
    const customer = Math.floor(Math.random() * 5) + 1
    const quantity = Math.floor(Math.random() * 15) + 1
    const amount = Math.floor(Math.random() * 25) + 1

    cy.get(':nth-child(8) > .form-control').select(2);
    cy.get('#customer-select').select(customer, { force: true });

    cy.get('.col-12 > .btn').click();
    cy.get(':nth-child(3) > :nth-child(1) > .form-control').type('Added Item');
    cy.get(':nth-child(3) > :nth-child(2) > [type="text"]').type('added description');
    cy.get(':nth-child(3) > :nth-child(3) > .form-control').clear().type(quantity);
    cy.get(':nth-child(3) > :nth-child(4) > .input-icon > .form-control').type(amount);
    cy.get(':nth-child(3) > :nth-child(2) > table > tbody > tr > :nth-child(1) > .form-control').type('added breakdown');
    cy.get(':nth-child(3) > :nth-child(2) > table > tbody > tr > :nth-child(2) > .form-control').type(quantity);
    
    cy.get(':nth-child(1) > :nth-child(2) > table > tbody > :nth-child(1) > .text-center > .icon > .ti').click();
    cy.get(':nth-child(1) > :nth-child(2) > table > tbody > :nth-child(1) > :nth-child(1) > .form-control').should('not.exist');
    cy.get(':nth-child(1) > :nth-child(2) > table > tbody > :nth-child(1) > :nth-child(2) > .form-control').should('not.exist');

    cy.get(':nth-child(1) > .card-body > .col-12 > :nth-child(1) > .btn').click();
    cy.get('.swal2-confirm').click();

    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'VAT Exclusive invoice saved!');

  });

  it('can show VAT Exclusive Progress-Billing Invoice', () => {
    cy.visit('/deep/inflows/progress-billing-invoices');
    cy.get('.text-center > .empty')
      .should('not.exist'); //not empty table

    //cy.get(':nth-child(2) > .text-primary > a').click();
    cy.get('table') // select the table
    .should('exist') // assert that the table exists
    .find('tr') // select all the rows in the table
    .filter(':contains("ExVAT")') // filter the rows to only those that contain the text "ExVAT"
    .first() // select the first row that matches the filter
    .within(() => { // interact with the cells within the row
      cy.get('td:nth-child(8)') // select the second cell in the row
        .should('contain', 'ExVAT'); // assert that the cell contains the text "ExVAT"
      cy.get('td:nth-child(2)').get('.text-primary > a').click();
    });
    cy.contains('Exclusive Progress Billing Invoice Entry details');
  });

  it('can upload VAT Exclusive Progress-Billing Invoice main file', () => {
    cy.visit('/deep/inflows/progress-billing-invoices');

    cy.get('table') // select the table
    .should('exist') // assert that the table exists
    .find('tr') // select all the rows in the table
    .filter(':contains("Draft")') // filter the rows to only those that contain the text "Draft"
    .filter(':contains("ExVAT")') // filter the rows to only those that contain the text "ExVAT"
    .first() // select the first row that matches the filter
    .within(() => { // interact with the cells within the row
      cy.get('td:nth-child(8)') // select the second cell in the row
        .should('contain', 'ExVAT'); // assert that the cell contains the text "Draft"
      cy.get('td:nth-child(1)').get('.text-primary > a').click();
    });

    cy.contains('Exclusive Progress Billing Invoice Entry details');
    cy.get('form > .d-grid > .btn').click();
    cy.contains('Invoice Approved File');
    cy.get('#file-uploader');
    cy.fixture('example_pdf.pdf').then((fileContent) => {
      cy.get('#file-uploader').attachFile({
        fileContent: fileContent,
        fileName: 'example_pdf.pdf',
        mimeType: 'application/pdf'
      });
    });
    // cy.get('input[type=file]').selectFile('example_pdf.pdf');
    
    cy.get('form#caUploadForm').submit();

    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Progress Billing Invoice offline file has been uploaded.');
  });

  it('can submit VAT Exclusive Progress-Billing invoice main file', () => {
    cy.visit('/deep/inflows/progress-billing-invoices');

    cy.get('table') // select the table
    .should('exist') // assert that the table exists
    .find('tr') // select all the rows in the table
    .filter(':contains("Approved")') // filter the rows to only those that contain the text "Done"
    .filter(':contains("ExVAT")') // filter the rows to only those that contain the text "ExVAT"
    .first() // select the first row that matches the filter
    .within(() => { // interact with the cells within the row
      cy.get('td:nth-child(3)') // select the second cell in the row
        .should('contain', 'Approved'); // assert that the cell contains the text "Done"
      cy.get('td:nth-child(1)').get('.text-primary > a').click();
    });

    cy.get('form > .d-grid > .btn').click();
    cy.contains('Exclusive Progress Billing Invoice Entry details');
  });

  //VAT INCLUSIVE
  it('can create new VAT Inclusive Progress Billing Invoice(Draft)', () => {
    cy.visit('/deep/inflows/progress-billing-invoices');
    
    cy.get('.btn-list > :nth-child(2) > .btn').click();
    cy.get('[href="http://solarflow.test/deep/inflows/progress-billing-invoices/create/vat-inclusive"]').click();
    cy.url().should('contains', '/create/vat-inclusive');

    cy.request('GET', 'account/get/service-items').then((response) => {
      // Extract an array of values for a specific column
      const columnValues = response.body.map((row) => row.name);

      // Choose a random index within the range of the array
      const randomIndex = Math.floor(Math.random() * columnValues.length);

      // Retrieve the column value at the random index
      const item = columnValues[randomIndex];

      cy.get('.col-md-6 > .form-control').select(item);
    });

    const period = Math.floor(Math.random() * 10) + 1
    const quantity = Math.floor(Math.random() * 15) + 1

    cy.get('#customer-select').select('1', { force: true });
    
    cy.get('.col-md-1 > .mb-0').should('not.have.value', 0.00);
    //cy.get('.col-md-3 > .input-icon > .form-control').should('not.have.value', 0)
    cy.get('.col-md-3 > .form-control').select(period);
    cy.get('.col-md-2 > .form-control').clear().type(quantity);

    cy.get('.col-md-2 > .form-control').type(100);
    cy.get('.mb-md-0 > :nth-child(2) > .mt-2').select(1);

    cy.get(':nth-child(2) > #note').type("Private notes valid test");
    cy.get('.col-12 > .mb-3 > #note').type("Public notes here valid test");

    cy.get('.btn-outline-secondary').click();
    cy.get('.swal2-confirm').click();

    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'VAT Invoice invoice saved!');
  });

  it('can edit an VAT Inclusive Progress-Billing Invoice (Submit)', () => {
    cy.visit('/deep/inflows/progress-billing-invoices');

    cy.get('.text-center > .empty')
      .should('not.exist'); //not empty table

    cy.get('table') // select the table
    .should('exist') // assert that the table exists
    .find('tr') // select all the rows in the table
    .filter(':contains("IncVAT")') // filter the rows to only those that contain the text "ExVAT"
    .first() // select the first row that matches the filter
    .within(() => { // interact with the cells within the row
      cy.get('td:nth-child(8)') // select the second cell in the row
        .should('contain', 'IncVAT'); // assert that the cell contains the text "ExVAT"
      cy.get('td:nth-child(10) .text-nowrap > .me-1 > .ti').click();
    });

    cy.url().should('contains', '/edit');
    
    const lines = []
    const customer = Math.floor(Math.random() * 5) + 1
    for (let i = 0; i < 2; i++) {
      const period = Math.floor(Math.random() * 10) + 1
      const quantity = Math.floor(Math.random() * 15) + 1
      lines.push({ quantity, period })
    }

    cy.get('#customer-select').select(customer, { force: true });
    cy.request('GET', 'account/get/service-items').then((response) => {
      // Extract an array of values for a specific column
      const columnValues = response.body.map((row) => row.name);
      // Choose a random index within the range of the array
      const randomIndex = Math.floor(Math.random() * columnValues.length);
      // Retrieve the column value at the random index
      const item = columnValues[randomIndex];
      cy.get('.col-md-6 > .form-control').select(item);
    });
    cy.get('.col-md-1 > .mb-0').should('not.have.value', 0.00);
    //cy.get('.col-md-3 > .input-icon > .form-control').should('not.have.value', 0)
    cy.get('.col-md-3 > .form-control').select(lines[0].period);
    cy.get('.col-md-2 > .form-control').clear().type(lines[0].quantity);

    //Add item
    cy.get('.col-12 > .btn').click();
    cy.request('GET', 'account/get/service-items').then((response) => {
      // Extract an array of values for a specific column
      const columnValues = response.body.map((row) => row.name);
      // Choose a random index within the range of the array
      const randomIndex = Math.floor(Math.random() * columnValues.length);
      // Retrieve the column value at the random index
      const item = columnValues[randomIndex];
      cy.get(':nth-child(2) > .border > .row > .col-md-6 > .form-control').select(item);
    });
    
    cy.get(':nth-child(2) > .border > .row > .col-md-3 > .form-control').select(lines[1].period);
    cy.get(':nth-child(2) > .border > .row > .col-md-2 > .form-control').clear().type(lines[1].quantity);

    cy.get('.col-12 > :nth-child(1) > .btn').click();
    cy.get('.swal2-confirm').click();

    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'VAT Invoice invoice saved!');

  });

  it('can show VAT Inclusive Progress Billing Invoice', () => {
    cy.visit('/deep/inflows/progress-billing-invoices');
    cy.get('.text-center > .empty')
      .should('not.exist'); //not empty table

    //cy.get(':nth-child(2) > .text-primary > a').click();
    cy.get('table') // select the table
    .should('exist') // assert that the table exists
    .find('tr') // select all the rows in the table
    .filter(':contains("IncVAT")') // filter the rows to only those that contain the text "ExVAT"
    .first() // select the first row that matches the filter
    .within(() => { // interact with the cells within the row
      cy.get('td:nth-child(8)') // select the second cell in the row
        .should('contain', 'IncVAT'); // assert that the cell contains the text "ExVAT"
      cy.get('td:nth-child(2)').get('.text-primary > a').click();
    });
    cy.contains('Inclusive Progress Billing Invoice Entry details');
  });

  it('can upload VAT Inclusive Progress Billing Invoice main file', () => {
    cy.visit('/deep/inflows/progress-billing-invoices');

    cy.get('table') // select the table
    .should('exist') // assert that the table exists
    .find('tr') // select all the rows in the table
    .filter(':contains("Draft")') // filter the rows to only those that contain the text "Draft"
    .filter(':contains("IncVAT")') // filter the rows to only those that contain the text "IncVAT"
    .first() // select the first row that matches the filter
    .within(() => { // interact with the cells within the row
      cy.get('td:nth-child(8)') // select the second cell in the row
        .should('contain', 'IncVAT'); // assert that the cell contains the text "Draft"
      cy.get('td:nth-child(1)').get('.text-primary > a').click();
    });

    cy.contains('Inclusive Progress Billing Invoice Entry details');
    cy.get('form > .d-grid > .btn').click();
    cy.contains('Invoice Approved File');
    cy.get('#file-uploader');
    cy.fixture('example_pdf.pdf').then((fileContent) => {
      cy.get('#file-uploader').attachFile({
        fileContent: fileContent,
        fileName: 'example_pdf.pdf',
        mimeType: 'application/pdf'
      });
    });
    // cy.get('input[type=file]').selectFile('example_pdf.pdf');
    
    cy.get('form#caUploadForm').submit();

    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Progress Billing Invoice offline file has been uploaded.');
  });

  it('can submit Inclusive Progress Billing invoice main file', () => {
    cy.visit('/deep/inflows/progress-billing-invoices');

    cy.get('table') // select the table
    .should('exist') // assert that the table exists
    .find('tr') // select all the rows in the table
    .filter(':contains("Approved")') // filter the rows to only those that contain the text "Done"
    .filter(':contains("IncVAT")') // filter the rows to only those that contain the text "IncVAT"
    .first() // select the first row that matches the filter
    .within(() => { // interact with the cells within the row
      cy.get('td:nth-child(3)') // select the second cell in the row
        .should('contain', 'Approved'); // assert that the cell contains the text "Done"
      cy.get('td:nth-child(1)').get('.text-primary > a').click();
    });

    cy.get('form > .d-grid > .btn').click();
    cy.contains('Inclusive Progress Billing Invoice Entry details');
  });

  it('deletes an progress-billing invoice entry', () => {
    cy.visit('/deep/inflows/progress-billing-invoices');
    cy.get(':nth-child(1) > :nth-child(10) > .text-nowrap > [href="javascript:void(0);"] > .ti').click();
    cy.contains('Are you sure?')
    cy.get('#entity-delete-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Progress Billing Invoice entry deleted!');
  });

  it('can access progress-billing invoice archive', () => {
    cy.visit('/deep/inflows/progress-billing-invoices');
    cy.get('.ti-archive').click();
    cy.url().should('contains', '/archives');
  });

  it('can restore deleted archive entry', () => {
    cy.visit('/deep/inflows/progress-billing-invoices');
    cy.get(':nth-child(1) > :nth-child(10) > .text-nowrap > [href="javascript:void(0);"] > .ti').click();
    cy.contains('Are you sure?')
    cy.get('#entity-delete-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Progress Billing Invoice entry deleted!');
    cy.visit('/deep/inflows/progress-billing-invoices/archives');
    cy.get(':nth-child(1) > :nth-child(10) > .text-nowrap > .restore-record > .ti').click();
    cy.contains('Do you really want to restore the selected entry?');
    cy.get('#entity-restore-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Progress Billing Invoice entry has been restored successfully!');
  });

  it('can force delete archive entry', () => {
    cy.visit('/deep/inflows/progress-billing-invoices');
    cy.get(':nth-child(1) > :nth-child(10) > .text-nowrap > [href="javascript:void(0);"] > .ti').click();
    cy.contains('Are you sure?')
    cy.get('#entity-delete-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Progress Billing Invoice entry deleted!');
    cy.visit('/deep/inflows/progress-billing-invoices/archives');
    cy.get(':nth-child(1) > :nth-child(10) > .text-nowrap > .delete-record > .ti').click();
    cy.contains('Do you really want to remove this Progress Billing Invoice?');
    cy.get('#entity-delete-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Progress Billing Invoice entry deleted!');
  });

})