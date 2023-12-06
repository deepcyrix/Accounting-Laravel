describe('service invoices', () => {

    beforeEach(() => {
      cy.portallogin();
      cy.visit('/portal/inflows/service-invoices');
    })

    it('displays invoice index', () => {
        cy.getByData('page-title').should('exist').contains('Sales Invoices')
    });

    it('create invoice as draft', () => {
        cy.getByData('service-invoice-create').click({force: true});
        cy.visit('/portal/inflows/service-invoices/create');

        cy.getByData('project-dropdown-select').select(1, {force: true})
        // cy.getByData('customer-dropdown-select').select('Test Customer', {force: true})
        // cy.getByData('project-dropdown-select').select('New Era University', {force: true})

        cy.getByData('item').type('Item 1');
        cy.getByData('vat_type').select('VAT Sales', {force: true})
        cy.getByData('description').type('Item Description')
        cy.getByData('quantity').clear().type('20', {force: true})
        cy.getByData('amount').clear().type('100', {force: true})
    })

    it('create invoice as client', () => {

    })

    it('create invoice with many items')

    it('create invoice with breakdowns')

    it('create invoice without public notes')

    it('create invoice without private notes')

    it('create invoice with signatories')

    it('cannot update when invoice status is mark as sent to client')

    it('update when status is draft')

    it('update add item breakdown')

    it('update remove item breakdown')

    it('remove item breakdown on create')

    it('update add signatories')

    it('remove signatories')

    it('delete invoice')

    it('ensure that deleted invoices is on archive')

    it('can permanently delete archive invoice')

    it('can restore archived invoice')

    it('ensure that restored invoice is active')

    it('can reset forms on create')
})


//   it('displays list of invoices', () => {
//     cy.visit('/portal/inflows/service-invoices');
//   });

//   it('can create new Service Invoice(Draft)', () => {
//     cy.visit('/portal/inflows/service-invoices');

//     cy.get('#create-btn').click();
//     //cy.visit('/portal/inflows/sales-invoices/create/vat-exclusive');
//     cy.url().should('contains', '/create');

//     cy.get('.projectselect').select('1', { force: true });
//     cy.get('#customer-select').select('1', { force: true });

//     const lines = []
//     for (let i = 0; i < 2; i++) {
//       const item = 'Item ' + (i+1)
//       const description = 'Description for item ' + (i+1)
//       const quantity = Math.floor(Math.random() * 100) + 1
//       const amount = Math.floor(Math.random() * 25) + 1
//       const percent = Math.floor(Math.random() * 25) + 1
//       const down_amount = Math.floor(Math.random() * 25) + 1
//       const breakdown = Math.floor(Math.random() * 25) + 1

//       const vatTypes = ['VATable', 'VAT Zero_Rated', 'VAT Exempt'];
//       const randomIndex = Math.floor(Math.random() * vatTypes.length);
//       const vat_type = vatTypes[randomIndex];

//       lines.push({ item, description, quantity, amount,percent,down_amount,vat_type,breakdown })
//     }

//     //Item
//     cy.get('[data-bind="foreach: lines"] > :nth-child(1) > :nth-child(1) > .form-control').type(lines[0].item);
//     cy.get('#vat_type').eq(0).select(lines[0].vat_type);
//     cy.get(':nth-child(2) > [type="text"]').type(lines[0].description);
//     cy.get(':nth-child(3) > .form-control').clear().type(lines[0].quantity);
//     cy.get('.input-icon > .form-control').clear().type(lines[0].amount);
//     cy.get(':nth-child(2) > table > tbody > tr > :nth-child(1) > .form-control').type('Breakdown 1');
//     cy.get(':nth-child(2) > table > tbody > tr > :nth-child(2) > .form-control').type(lines[0].breakdown);

//     //add second breakdown for item 1
//     cy.get('[data-bind="foreach: lines"] > :nth-child(1) > :nth-child(2) > [href="#"]').click();
//     cy.get(':nth-child(2) > :nth-child(1) > .form-control').type('Breakdown 2');
//     cy.get(':nth-child(2) > :nth-child(2) > .form-control').type(lines[0].breakdown);

//     //Adding item 2
//     cy.get('.col-12 > .btn').click();
//     cy.get('[data-bind="foreach: lines"] > :nth-child(2) > :nth-child(1) > .form-control').type(lines[1].item);
//     cy.get(':nth-child(2) > :nth-child(1) > table > tbody > tr > td > #vat_type').select(lines[1].vat_type);
//     cy.get(':nth-child(2) > :nth-child(2) > [type="text"]').type(lines[1].description);
//     cy.get(':nth-child(2) > :nth-child(3) > .form-control').clear().type(lines[1].quantity);
//     cy.get(':nth-child(2) > :nth-child(4) > .input-icon > .form-control').clear().type(lines[1].amount);
//     cy.get(':nth-child(2) > :nth-child(2) > table > tbody > tr > :nth-child(1) > .form-control').type('Breakdown 1');
//     cy.get(':nth-child(2) > :nth-child(2) > table > tbody > tr > :nth-child(2) > .form-control').type(lines[1].breakdown);

//     cy.get('.mb-md-0 > .mb-3 > #note').type('private notes of the invoice');

//     const atc = Math.floor(Math.random() * 20) + 1
//     cy.get('.atcselect').select(atc, { force: true });

//     cy.get('.col-12 > .mb-3 > #note').type('valid public notes');

//     //Save as Draft
//     cy.get('#draft-btn').click();
//     cy.get('.swal2-confirm').click();

//     cy.get('.toast-success')
//       .should('exist')
//       .and('contain', 'Service Invoice saved!');

//   });

//   it('can edit an service Invoice (Draft)', () => {
//     cy.visit('/portal/inflows/service-invoices');

//     cy.get('.text-center > .empty')
//       .should('not.exist'); //not empty table

//     cy.get('table') // select the table
//     .should('exist') // assert that the table exists
//     .find('tr') // select all the rows in the table
//     .filter(':contains("Draft")') // filter the rows to only those that contain the text "ExVAT"
//     .first() // select the first row that matches the filter
//     .within(() => { // interact with the cells within the row
//       cy.get('td:nth-child(3)') // select the second cell in the row
//         .should('contain', 'Draft'); // assert that the cell contains the text "ExVAT"
//       cy.get('.update-record').first().click();
//     });

//     cy.url().should('contains', '/edit');

//     const customer = Math.floor(Math.random() * 5) + 1
//     const quantity = Math.floor(Math.random() * 15) + 1
//     const amount = Math.floor(Math.random() * 25) + 1
//     const breakdown = Math.floor(Math.random() * quantity) + 1
//     const vatTypes = ['VATable', 'VAT Zero_Rated', 'VAT Exempt'];
//     const randomIndex = Math.floor(Math.random() * vatTypes.length);
//     const vat_type = vatTypes[randomIndex];

//     cy.get('.projectselect').select('2', { force: true });
//     cy.get('#customer-select').select(customer, { force: true });

//     cy.get('.col-12 > .btn').click();
//     cy.get(':nth-child(3) > :nth-child(1) > .form-control').type('Added Item');
//     cy.get(':nth-child(3) > :nth-child(2) > [type="text"]').type('added description');
//     cy.get(':nth-child(3) > :nth-child(1) > table > tbody > tr > td > #vat_type').select(vat_type);
//     cy.get(':nth-child(3) > :nth-child(3) > .form-control').clear().type(quantity);
//     cy.get(':nth-child(3) > :nth-child(4) > .input-icon > .form-control').type(amount);
//     cy.get(':nth-child(3) > :nth-child(2) > table > tbody > tr > :nth-child(1) > .form-control').type('added breakdown');
//     cy.get(':nth-child(3) > :nth-child(2) > table > tbody > tr > :nth-child(2) > .form-control').type(breakdown);

//     cy.get('#draft-btn').click();
//     cy.get('.swal2-confirm').click();

//     cy.get('.toast-success')
//       .should('exist')
//       .and('contain', 'Service Invoice saved!');

//   });

//   it('can show Service Invoice', () => {
//     cy.visit('/portal/inflows/service-invoices');
//     cy.get('.text-center > .empty')
//       .should('not.exist'); //not empty table

//     cy.get('table') // select the table
//     .should('exist') // assert that the table exists
//     .find('tr') // select all the rows in the table
//     .filter(':contains("Draft")') // filter the rows to only those that contain the text "ExVAT"
//     .first() // select the first row that matches the filter
//     .within(() => { // interact with the cells within the row
//       cy.get('td:nth-child(3)') // select the second cell in the row
//         .should('contain', 'Draft'); // assert that the cell contains the text "ExVAT"
//       cy.get('.show-record').first().click();
//     });
//     cy.contains('Service Invoice Entry details');
//   });

//   it('can submit Service invoice main file', () => {
//     cy.visit('/portal/inflows/service-invoices');

//     cy.get('table') // select the table
//     .should('exist') // assert that the table exists
//     .find('tr') // select all the rows in the table
//     .filter(':contains("Draft")') // filter the rows to only those that contain the text "ExVAT"
//     .first() // select the first row that matches the filter
//     .within(() => { // interact with the cells within the row
//       cy.get('td:nth-child(3)') // select the second cell in the row
//         .should('contain', 'Draft'); // assert that the cell contains the text "Done"
//       cy.get('.show-record').first().click();
//     });

//     cy.get('form > .d-grid > .btn').click();
//     cy.contains('Service Invoice Entry details');
//   });

//   it('can upload Service Invoice main file', () => {
//     cy.visit('/portal/inflows/service-invoices');

//     cy.get('table') // select the table
//     .should('exist') // assert that the table exists
//     .find('tr') // select all the rows in the table
//     .filter(':contains("Sent to client")') // filter the rows to only those that contain the text "Draft"
//     .first() // select the first row that matches the filter
//     .within(() => { // interact with the cells within the row
//       cy.get('td:nth-child(3)') // select the second cell in the row
//         .should('contain', 'Sent to client'); // assert that the cell contains the text "Draft"
//       cy.get('.show-record').first().click();
//     });

//     cy.contains('Service Invoice Entry details');
//     cy.contains('Service Invoice File');
//     cy.get('#file-uploader');
//     cy.fixture('example_pdf.pdf').then((fileContent) => {
//       cy.get('#file-uploader').attachFile({
//         fileContent: fileContent,
//         fileName: 'example_pdf.pdf',
//         mimeType: 'application/pdf'
//       });
//     });

//     cy.get('form#entityUploadForm').submit();

//     cy.get('.toast-success')
//       .should('exist')
//       .and('contain', 'Service Invoice form file has been uploaded.');
//   });

//   it('deletes an Service invoice entry', () => {
//     cy.visit('/portal/inflows/service-invoices');
//     cy.get('.delete-record').first().click();
//     cy.contains('Are you sure?')
//     cy.get('#entity-delete-form > .btn').click();
//     cy.get('.toast-success')
//       .should('exist')
//       .and('contain', 'Service Invoice entry deleted!');
//   });

//   it('can access Service invoice archive', () => {
//     cy.visit('/portal/inflows/service-invoices');
//     cy.get('.ti-archive').click();
//     cy.url().should('contains', '/archives');
//   });

//   it('can restore deleted archive entry', () => {
//     cy.visit('/portal/inflows/service-invoices/archives');
//     cy.get('.restore-record').first().click();
//     cy.contains('Do you really want to restore the selected entry?');
//     cy.get('#entity-restore-form > .btn').click();
//     cy.get('.toast-success')
//       .should('exist')
//       .and('contain', 'Service Invoice entry has been restored successfully!');
//   });

//   it('can force delete archive entry', () => {
//     cy.visit('/portal/inflows/service-invoices');
//     cy.get('.delete-record').first().click();
//     cy.contains('Are you sure?')
//     cy.get('#entity-delete-form > .btn').click();
//     cy.get('.toast-success')
//       .should('exist')
//       .and('contain', 'Service Invoice entry deleted!');

//     cy.visit('/portal/inflows/service-invoices/archives');
//     cy.get('.delete-record').first().click();
//     cy.contains('Do you really want to remove this Service Invoice?');
//     cy.get('#entity-delete-form > .btn').click();
//     cy.get('.toast-success')
//       .should('exist')
//       .and('contain', 'Service Invoice entry deleted!');
//   });


  // describe('sales invoices with sales order', () => {
  //   beforeEach(() => {
  //     cy.portallogin();
  //   })

  //   it('can create new sales order', () => {
  //     cy.visit('/portal/inflows/sales-orders');

  //     cy.get('#create-btn').click();
  //     cy.url().should('contains', '/create');

  //     cy.get('#customer-select').select('1', { force: true });

  //     cy.get('[name="date"]').type('2023-03-08')
  //     // cy.get('#status-select').select('1', { force: true });

  //     const lines = []
  //     for (let i = 0; i < 2; i++) {
  //       const item = 'Item ' + (i+1)
  //       const description = 'Description ' + (i+1)
  //       const quantity = Math.floor(Math.random() * 15) + 1
  //       const unitCost = Math.floor(Math.random() * 25) + 1
  //       const subtotal = quantity * unitCost
  //       lines.push({ item, description, quantity, unitCost, subtotal })
  //     }

  //     cy.get(':nth-child(1) > :nth-child(1) > .form-control').type(lines[0].item);
  //     cy.get(':nth-child(1) > :nth-child(2) > .form-control').type(lines[0].description);
  //     cy.get(':nth-child(1) > :nth-child(3) > .form-control').type(lines[0].quantity);
  //     cy.get(':nth-child(1) > :nth-child(4) > .input-icon > .form-control').type(lines[0].unitCost);
  //     // cy.get(':nth-child(5) > .mt-2').should('contain', formatCurrency(lines[0].subtotal))

  //     cy.get('.d-grid > .btn-outline-primary').click();
  //     cy.get('.swal2-confirm').click();

  //     cy.get('.toast-success')
  //       .should('exist')
  //       .and('contain', 'Sales Order entry saved!');

  //   });

  //   it('can upload sales order main file', () => {
  //     cy.visit('/portal/inflows/sales-orders');
  //     //cy.get(':nth-child(1) > .text-primary > a').click();
  //     //cy.create("App\\Models\\Inflows\\SalesOrder", {category: "sevices", inflow_status_id: 1});

  //     cy.get('table') // select the table
  //     .should('exist') // assert that the table exists
  //     .find('tr') // select all the rows in the table
  //     .filter(':contains("Sent to client")') // filter the rows to only those that contain the text "Draft"
  //     .first() // select the first row that matches the filter
  //     .within(() => { // interact with the cells within the row
  //       cy.get('td:nth-child(3)') // select the second cell in the row
  //         .should('contain', 'Sent to client'); // assert that the cell contains the text "Draft"
  //       cy.get('td:nth-child(1)').get('.text-primary > a').click();
  //     });

  //     cy.contains('Sales Order Entry details');
  //     // cy.get('form > .d-grid > .btn').click();
  //     // cy.contains('Sales Order Approved File');
  //     cy.fixture('example_pdf.pdf').then((fileContent) => {
  //       cy.get('#file-uploader').attachFile({
  //         fileContent: fileContent,
  //         fileName: 'example_pdf.pdf',
  //         mimeType: 'application/pdf'
  //       });
  //     });
  //     // cy.get('input[type=file]').selectFile('example_pdf.pdf');

  //     cy.get('form#entityUploadForm').submit();

  //     cy.get('.toast-success')
  //       .should('exist')
  //       .and('contain', 'Sales Order form file has been uploaded.');

  //     cy.get('#approve-entry-btn').click();

  //     cy.get('.toast-success')
  //       .should('exist')
  //       .and('contain', 'Sales Order Entry has been marked approved by client.');

  //   });

  //   it('can create sales invoice with sales order', () => {
  //     cy.visit('/portal/inflows/sales-orders');

  //     cy.get('table') // select the table
  //     .should('exist') // assert that the table exists
  //     .find('tr') // select all the rows in the table
  //     .filter(':contains("Approved by client")') // filter the rows to only those that contain the text "Draft"
  //     .first() // select the first row that matches the filter
  //     .within(() => { // interact with the cells within the row
  //       cy.get('td:nth-child(3)') // select the second cell in the row
  //         .should('contain', 'Approved by client'); // assert that the cell contains the text "Draft"
  //       cy.get('td:nth-child(1)').get('.text-primary > a').click();
  //     });

  //     cy.get('#invoice-create-btn').click();
  //   });

  // });
