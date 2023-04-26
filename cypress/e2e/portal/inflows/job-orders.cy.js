describe('job orders', () => {

  beforeEach(() => {
    cy.portallogin();
  })

  it('displays list of job orders', () => {
    cy.visit('/portal/inflows/job-orders');
  });

  it('can create new job order', () => {
    cy.visit('/portal/inflows/job-orders');

    cy.get('#create-btn').click();
    cy.url().should('contains', '/create');

    cy.get('#customer-select').select('1', { force: true });

    cy.get('[name="date"]').type('2023-03-08')
    // cy.get('#status-select').select('1', { force: true });
    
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

    //cy.get('#so-form').submit()
    cy.get('.btn-outline-secondary').click();
    cy.get('.swal2-confirm').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Job Order entry saved!');

  });

  it('can edit an job order entry', () => {

    function formatCurrency(value) {
      var formatter = new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'PHP',
      });
      return formatter.format(value);
    }

    cy.visit('/portal/inflows/job-orders');

    cy.get(':nth-child(1) > :nth-child(8) > .text-nowrap > .me-1 > .ti').click();
    cy.url().should('contains', '/edit');

    cy.get('button[data-bind="click: addLine"]').click();
    cy.get(':nth-child(3) > :nth-child(1) > .form-control').type('Item Added');
    cy.get(':nth-child(3) > :nth-child(2) > .form-control').type('This is on edit page');
    cy.get(':nth-child(3) > :nth-child(3) > .form-control').type(10);
    cy.get(':nth-child(3) > :nth-child(4) > .input-icon > .form-control').type(70);
    //cy.contains(formatCurrency(10 * 70));

    //cy.get('form#so-form').submit();
    cy.get('.d-grid > .btn-outline-primary').click();
    cy.get('.swal2-confirm').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Job Order entry updated!');

  });

  it('can show job order details', () => {
    cy.visit('/portal/inflows/job-orders');
    cy.get(':nth-child(1) > .text-primary > a').click();
    cy.contains('Job Order Entry details');
  });

  it('can upload job order main file', () => {
    cy.visit('/portal/inflows/job-orders');
    //cy.get(':nth-child(1) > .text-primary > a').click();
    //cy.create("App\\Models\\Inflows\\SalesOrder", {category: "sevices", inflow_status_id: 1});

    cy.get('table') // select the table
    .should('exist') // assert that the table exists
    .find('tr') // select all the rows in the table
    .filter(':contains("Sent to client")') // filter the rows to only those that contain the text "Draft"
    .first() // select the first row that matches the filter
    .within(() => { // interact with the cells within the row
      cy.get('td:nth-child(3)') // select the second cell in the row
        .should('contain', 'Sent to client'); // assert that the cell contains the text "Draft"
      cy.get('td:nth-child(1)').get('.text-primary > a').click();
    });

    cy.contains('Job Order Entry details');
    // cy.get('form > .d-grid > .btn').click();
    // cy.contains('Job Order Approved File');
    cy.get('#file-uploader');
    cy.fixture('example_pdf.pdf').then((fileContent) => {
      cy.get('#file-uploader').attachFile({
        fileContent: fileContent,
        fileName: 'example_pdf.pdf',
        mimeType: 'application/pdf'
      });
    });
    // cy.get('input[type=file]').selectFile('example_pdf.pdf');
    
    cy.get('form#entityUploadForm').submit();

    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Job Order form file has been uploaded.');
  });

  it('can submit job order main file', () => {
    cy.visit('/portal/inflows/job-orders');

    cy.get('table') // select the table
    .should('exist') // assert that the table exists
    .find('tr') // select all the rows in the table
    .filter(':contains("Draft")') // filter the rows to only those that contain the text "Done"
    .first() // select the first row that matches the filter
    .within(() => { // interact with the cells within the row
      cy.get('td:nth-child(3)') // select the second cell in the row
        .should('contain', 'Draft'); // assert that the cell contains the text "Done"
      cy.get('td:nth-child(1)').get('.text-primary > a').click();
    });

    cy.get('form > .d-grid > .btn').click();
    cy.contains('Job Order Entry details');
  });

  it('deletes an job order entry', () => {
    cy.visit('/portal/inflows/job-orders');
    cy.get(':nth-child(1) > :nth-child(8) > .text-nowrap > [href="javascript:void(0);"] > .ti').click();
    cy.contains('Are you sure?')
    cy.get('#entity-delete-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Job Order entry deleted!');
  });

  it('can access job orders archive', () => {
    cy.visit('/portal/inflows/job-orders');
    cy.get('#archive-btn').click();
    cy.url().should('contains', '/archives');
  });

  it('can restore deleted archive entry', () => {
    cy.visit('/portal/inflows/job-orders');
    cy.get('[href="javascript:void(0);"] > .ti').first().click();
    cy.contains('Are you sure?')
    cy.get('#entity-delete-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Job Order entry deleted!');
    cy.visit('/portal/inflows/job-orders/archives');
    cy.get(':nth-child(1) > :nth-child(8) > .text-nowrap > .restore-record > .ti').click();
    cy.contains('Do you really want to restore the selected entry?');
    cy.get('#entity-restore-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Job Order entry has been restored successfully!');
  });

  it('can force delete archive entry', () => {
    cy.visit('/portal/inflows/job-orders/archives');
    cy.get(':nth-child(1) > :nth-child(8) > .text-nowrap > .delete-record > .ti').click();
    cy.contains('Do you really want to remove this Job Order?');
    cy.get('#entity-delete-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Job Order entry deleted');
  });

});

describe('job orders full process', () => {
  beforeEach(() => {
    cy.portallogin();
  })

  it('can create new job order', () => {
    cy.visit('/portal/inflows/job-orders');

    cy.get('#create-btn').click();
    cy.url().should('contains', '/create');

    cy.get('#customer-select').select('1', { force: true });

    cy.get('[name="date"]').type('2023-03-08')
    // cy.get('#status-select').select('1', { force: true });
    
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

    //cy.get('#so-form').submit()
    cy.get('.d-grid > .btn-outline-primary').click();
    //cy.get('.btn-outline-primary').click();
    cy.get('.swal2-confirm').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Job Order entry saved!');

  });

  it('can upload job order main file', () => {
    cy.visit('/portal/inflows/job-orders');
    //cy.get(':nth-child(1) > .text-primary > a').click();
    //cy.create("App\\Models\\Inflows\\SalesOrder", {category: "sevices", inflow_status_id: 1});

    cy.get('table') // select the table
    .should('exist') // assert that the table exists
    .find('tr') // select all the rows in the table
    .filter(':contains("Sent to client")') // filter the rows to only those that contain the text "Draft"
    .first() // select the first row that matches the filter
    .within(() => { // interact with the cells within the row
      cy.get('td:nth-child(3)') // select the second cell in the row
        .should('contain', 'Sent to client'); // assert that the cell contains the text "Draft"
      cy.get('td:nth-child(1)').get('.text-primary > a').click();
    });

    cy.contains('Job Order Entry details');
    // cy.get('form > .d-grid > .btn').click();
    // cy.contains('Job Order Approved File');
    cy.get('#file-uploader');
    cy.fixture('example_pdf.pdf').then((fileContent) => {
      cy.get('#file-uploader').attachFile({
        fileContent: fileContent,
        fileName: 'example_pdf.pdf',
        mimeType: 'application/pdf'
      });
    });
    // cy.get('input[type=file]').selectFile('example_pdf.pdf');
    
    cy.get('form#entityUploadForm').submit();

    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Job Order form file has been uploaded.');
    
    cy.get('form#approve-entry-form').submit();
    // cy.get('.toast-success')
    //   .should('exist')
    //   .and('contain', 'Job Order Entry has been marked as sent to client.');
  });

  it('can create invoice for job order', () => {
    cy.visit('/portal/inflows/job-orders');
    cy.get('table') // select the table
    .should('exist') // assert that the table exists
    .find('tr') // select all the rows in the table
    .filter(':contains("Approved by client")') // filter the rows to only those that contain the text "Draft"
    .first() // select the first row that matches the filter
    .within(() => { // interact with the cells within the row
      cy.get('td:nth-child(3)') // select the second cell in the row
        .should('contain', 'Approved by client'); // assert that the cell contains the text "Draft"
      cy.get('td:nth-child(1)').get('.text-primary > a').click();
    });

    cy.get('#create-invoice-form').should('have.attr', 'target', '_blank')
      .then($forms => {
        // Temporarily remove the target attribute from all forms
        $forms.each((index, form) => {
          Cypress.$(form).removeAttr('target');
        });
      });
    cy.get('#invoice-create-btn').click();

    cy.contains('New Service Invoice');
    cy.get('.projectselect').select('1', { force: true });
    cy.get('#customer-select').select('1', { force: true });

    const lines = []
    for (let i = 0; i < 2; i++) {
      const breakdown = Math.floor(Math.random() * 25) + 1
      const vatTypes = ['VATable', 'VAT Zero_Rated', 'VAT Exempt'];
      const randomIndex = Math.floor(Math.random() * vatTypes.length);
      const vat_type = vatTypes[randomIndex];

      lines.push({ vat_type,breakdown })
    }

    cy.get('#body-lines > tr').eq(0).find('#vat_type').select(lines[0].vat_type);
    cy.get('#body-lines > tr').eq(0).find('input[data-bind="value: brk_desc"]').type('Breakdown 1');
    cy.get('#body-lines > tr').eq(0).find('input[data-bind="value: brk_qty"]').type(lines[0].breakdown);

    cy.get('#body-lines > tr').eq(1).find('#vat_type').select(lines[1].vat_type);
    cy.get('#body-lines > tr').eq(1).find('input[data-bind="value: brk_desc"]').type('Breakdown 2');
    cy.get('#body-lines > tr').eq(1).find('input[data-bind="value: brk_qty"]').type(lines[1].breakdown);
    //cy.get('#vat_type').eq(0).select(lines[0].vat_type);

    cy.get('.mb-md-0 > .mb-3 > #note').type('private notes of the invoice');
  
    const atc = Math.floor(Math.random() * 20) + 1
    cy.get('.atcselect').select(atc, { force: true });

    cy.get('.col-12 > .mb-3 > #note').type('valid public notes');

    cy.get('.btn-outline-secondary').click();
    cy.get('.swal2-confirm').click();

    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Service Invoice saved!');
  });

  it('can mark as served the job order', () => {
    cy.visit('/portal/inflows/job-orders');
    cy.get('table') // select the table
    .should('exist') // assert that the table exists
    .find('tr') // select all the rows in the table
    .filter(':contains("With service invoice")') // filter the rows to only those that contain the text "Draft"
    .first() // select the first row that matches the filter
    .within(() => { // interact with the cells within the row
      cy.get('td:nth-child(3)') // select the second cell in the row
        .should('contain', 'With service invoice'); // assert that the cell contains the text "Draft"
      cy.get('td:nth-child(1)').get('.text-primary > a').click();
    });

    cy.contains('Mark as served');
    cy.get('form#fulfill-entry-form').submit();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Job Order Entry has been marked as served.');
  });
});