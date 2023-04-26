describe('sales orders', () => {

  beforeEach(() => {
    cy.portallogin();
  })

  it('displays list of sales orders', () => {
    cy.visit('/portal/inflows/sales-orders');
  });

  it('can create new sales order', () => {
    cy.visit('/portal/inflows/sales-orders');

    cy.get('.store-record').click();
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

    cy.visit('/portal/inflows/sales-orders');

    cy.get(':nth-child(1) > :nth-child(8) > .text-nowrap > .me-1 > .ti').click();
    cy.url().should('contains', '/edit');

    cy.get('button[data-bind="click: addLine"]').click();
    cy.get(':nth-child(3) > :nth-child(1) > .form-control').type('Item Added');
    cy.get(':nth-child(3) > :nth-child(2) > .form-control').type('This is on edit page');
    cy.get(':nth-child(3) > :nth-child(3) > .form-control').type(10);
    cy.get(':nth-child(3) > :nth-child(4) > .input-icon > .form-control').type(70);
    cy.contains(formatCurrency(10 * 70));

    //cy.get('form#so-form').submit();
    cy.get('.d-grid > .btn-outline-primary').click();
    cy.get('.swal2-confirm').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Sales Order entry updated!');

  });

  it('can show sales order details', () => {
    cy.visit('/portal/inflows/sales-orders');
    cy.get(':nth-child(1) > .text-primary > a').click();
    cy.contains('Sales Order Entry details');
  });

  it('can upload sales order main file', () => {
    cy.visit('/portal/inflows/sales-orders');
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

    cy.contains('Sales Order Entry details');
    // cy.get('form > .d-grid > .btn').click();
    // cy.contains('Sales Order Approved File');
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
      .and('contain', 'Sales Order form file has been uploaded.');
  });

  it('can submit sales order main file', () => {
    cy.visit('/portal/inflows/sales-orders');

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
    cy.contains('Sales Order Entry details');
  });

  it('deletes an sales order entry', () => {
    cy.visit('/portal/inflows/sales-orders');
    cy.get(':nth-child(1) > :nth-child(8) > .text-nowrap > [href="javascript:void(0);"] > .ti').click();
    cy.contains('Are you sure?')
    cy.get('#entity-delete-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Sales Order entry deleted!');
  });

  it('can access sales orders archive', () => {
    cy.visit('/portal/inflows/sales-orders');
    cy.get('#archive-btn').click();
    cy.url().should('contains', '/archives');
  });

  it('can restore deleted archive entry', () => {
    cy.visit('/portal/inflows/sales-orders');
    cy.get('[href="javascript:void(0);"] > .ti').first().click();
    cy.contains('Are you sure?')
    cy.get('#entity-delete-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Sales Order entry deleted!');
    cy.visit('/portal/inflows/sales-orders/archives');
    cy.get(':nth-child(1) > :nth-child(8) > .text-nowrap > .restore-record > .ti').click();
    cy.contains('Do you really want to restore the selected entry?');
    cy.get('#entity-restore-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Sales Order entry has been restored successfully!');
  });

  it('can force delete archive entry', () => {
    cy.visit('/portal/inflows/sales-orders/archives');
    cy.get(':nth-child(1) > :nth-child(8) > .text-nowrap > .delete-record > .ti').click();
    cy.contains('Do you really want to remove this Sales Order?');
    cy.get('#entity-delete-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Sales Order entry deleted');
  });

});