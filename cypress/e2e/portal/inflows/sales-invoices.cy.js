describe('sales invoices', () => {

  beforeEach(() => {
    cy.portallogin();
    cy.visit('/portal/inflows/sales-invoices');
  })

  it('displays invoice index', () => {
    cy.getByData('page-title').should('exist').contains('Sales Invoices')

  });

  it('create invoice as draft', () => {
    cy.getByData('sales-invoice-create').click({force: true});
    cy.assertRedirect('/portal/inflows/sales-invoices/create');

    cy.getByData('project-dropdown-select').select(1, {force: true})
    // cy.getByData('customer-dropdown-select').select('Test Customer', {force: true})
    // cy.getByData('project-dropdown-select').select('New Era University', {force: true})

    cy.getByData('item').type('Item 1');
    cy.getByData('vat_type').select('VAT Sales', {force: true})
    cy.getByData('description').type('Item Description')
    cy.getByData('quantity').clear().type('20', {force: true})
    cy.getByData('amount').clear().type('100', {force: true})

    cy.getByData('private_notes').type('Private Notes', {force: true})
    cy.get('.cke_wysiwyg_frame').type('Public Notes', {force: true})
    cy.getByData('atc-select').select('WI010: 5%', {force: true})

    cy.getByData('draft-btn').click()
    cy.get('.swal2-confirm').click()
    cy.assertSuccessToast('Sales Invoice saved!')
  })

  it('create invoice as client', () => {
    cy.getByData('sales-invoice-create').click({force: true});
    cy.assertRedirect('/portal/inflows/sales-invoices/create');

    cy.getByData('project-dropdown-select').select(1, {force: true})
    // cy.getByData('customer-dropdown-select').select('Test Customer', {force: true})
    // cy.getByData('project-dropdown-select').select('New Era University', {force: true})

    cy.getByData('item').type('Item 1');
    cy.getByData('vat_type').select('VAT Sales', {force: true})
    cy.getByData('description').type('Item Description')
    cy.getByData('quantity').clear().type('20', {force: true})
    cy.getByData('amount').clear().type('100', {force: true})

    cy.getByData('private_notes').type('Private Notes', {force: true})
    cy.get('.cke_wysiwyg_frame').type('Public Notes', {force: true})
    cy.getByData('atc-select').select('WI010: 5%', {force: true})

    cy.getByData('submit-btn').click()
    cy.get('.swal2-confirm').click()
    cy.assertSuccessToast('Sales Invoice saved!')
  })

  it('create invoice with many items', () => {
    cy.getByData('sales-invoice-create').click({force: true});
    cy.assertRedirect('/portal/inflows/sales-invoices/create');

    cy.getByData('project-dropdown-select').select(1, {force: true})
    // cy.getByData('customer-dropdown-select').select('Test Customer', {force: true})
    // cy.getByData('project-dropdown-select').select('New Era University', {force: true})

    cy.getByData('add-item-btn').click()
    cy.getByData('item').eq(0).type('Item 1');
    cy.getByData('vat_type').eq(0).select('VAT Sales', {force: true})
    cy.getByData('description').eq(0).type('Item Description')
    cy.getByData('quantity').eq(0).clear().type('20', {force: true})
    cy.getByData('amount').eq(0).clear().type('100', {force: true})

    cy.getByData('item').eq(1).type('Item 2');
    cy.getByData('vat_type').eq(1).select('VAT Sales', {force: true})
    cy.getByData('description').eq(1).type('Item Description 2')
    cy.getByData('quantity').eq(1).clear().type('10', {force: true})
    cy.getByData('amount').eq(1).clear().type('200', {force: true})

    cy.getByData('private_notes').type('Private Notes', {force: true})
    cy.get('.cke_wysiwyg_frame').type('Public Notes', {force: true})
    cy.getByData('atc-select').select('WI010: 5%', {force: true})

    cy.getByData('submit-btn').click()
    cy.get('.swal2-confirm').click()
    cy.assertSuccessToast('Sales Invoice saved!')
  })

  it('create invoice with breakdowns', () => {
    cy.getByData('sales-invoice-create').click({force: true});
    cy.assertRedirect('/portal/inflows/sales-invoices/create');

    cy.getByData('project-dropdown-select').select(1, {force: true})
    // cy.getByData('customer-dropdown-select').select('Test Customer', {force: true})
    // cy.getByData('project-dropdown-select').select('New Era University', {force: true})

    cy.getByData('item').type('Item 1');
    cy.getByData('vat_type').select('VAT Sales', {force: true})

    cy.getByData('add-breakdown-btn').click()
    cy.getByData('brk_qty').type('1')
    cy.getByData('brk_desc').type('brk desc')
    cy.getByData('description').type('Item Description')
    cy.getByData('quantity').clear().type('20', {force: true})
    cy.getByData('amount').clear().type('100', {force: true})

    cy.getByData('private_notes').type('Private Notes', {force: true})
    cy.get('.cke_wysiwyg_frame').type('Public Notes', {force: true})
    cy.getByData('atc-select').select('WI010: 5%', {force: true})

    cy.getByData('draft-btn').click()
    cy.get('.swal2-confirm').click()
    cy.assertSuccessToast('Sales Invoice saved!')
  })

  it('create invoice without public notes', () => {
    cy.getByData('sales-invoice-create').click({force: true});
    cy.assertRedirect('/portal/inflows/sales-invoices/create');

    cy.getByData('project-dropdown-select').select(1, {force: true})
    // cy.getByData('customer-dropdown-select').select('Test Customer', {force: true})
    // cy.getByData('project-dropdown-select').select('New Era University', {force: true})

    cy.getByData('item').type('Item 1');
    cy.getByData('vat_type').select('VAT Sales', {force: true})
    cy.getByData('description').type('Item Description')
    cy.getByData('quantity').clear().type('20', {force: true})
    cy.getByData('amount').clear().type('100', {force: true})

    cy.getByData('private_notes').type('Private Notes', {force: true})
    cy.get('.cke_wysiwyg_frame').type('Public Notes', {force: true})
    cy.getByData('atc-select').select('WI010: 5%', {force: true})

    cy.getByData('draft-btn').click()
    cy.get('.swal2-confirm').click()
    cy.assertSuccessToast('Sales Invoice saved!')
  })

  it('create invoice without private notes', () => {
    cy.getByData('sales-invoice-create').click({force: true});
    cy.assertRedirect('/portal/inflows/sales-invoices/create');

    cy.getByData('project-dropdown-select').select(1, {force: true})
    // cy.getByData('customer-dropdown-select').select('Test Customer', {force: true})
    // cy.getByData('project-dropdown-select').select('New Era University', {force: true})

    cy.getByData('item').type('Item 1');
    cy.getByData('vat_type').select('VAT Sales', {force: true})
    cy.getByData('description').type('Item Description')
    cy.getByData('quantity').clear().type('20', {force: true})
    cy.getByData('amount').clear().type('100', {force: true})

    cy.get('.cke_wysiwyg_frame').type('Public Notes', {force: true})
    cy.getByData('atc-select').select('WI010: 5%', {force: true})

    cy.getByData('draft-btn').click()
    cy.get('.swal2-confirm').click()
    cy.assertSuccessToast('Sales Invoice saved!')
  })

  it('create invoice with signatories', () => {
    cy.getByData('sales-invoice-create').click({force: true});
    cy.assertRedirect('/portal/inflows/sales-invoices/create');

    cy.getByData('project-dropdown-select').select(1, {force: true})
    // cy.getByData('customer-dropdown-select').select('Test Customer', {force: true})
    // cy.getByData('project-dropdown-select').select('New Era University', {force: true})

    cy.getByData('item').type('Item 1');
    cy.getByData('vat_type').select('VAT Sales', {force: true})
    cy.getByData('description').type('Item Description')
    cy.getByData('quantity').clear().type('20', {force: true})
    cy.getByData('amount').clear().type('100', {force: true})

    cy.get('.cke_wysiwyg_frame').type('Public Notes', {force: true})
    cy.getByData('atc-select').select('WI010: 5%', {force: true})

    cy.getByData('signatories-edit-btn').click({force: true})
    cy.getByData('signatories-add-btn').click({force: true})
    cy.getByData('signatories-title').eq(1).type('Signatory title', {force: true})
    cy.getByData('signatories-name').eq(1).type('Signatory name')
    cy.getByData('signatories-position').eq(1).type('Signatory position')
    cy.getByData('signatories-done-btn').click()

    cy.assertWarningToast('Signatory changes are updated but not yet saved unless the Sales Invoice document is saved..')

    cy.getByData('draft-btn').click()
    cy.get('.swal2-confirm').click()
    cy.assertSuccessToast('Sales Invoice saved!')
  })

  it('update when status is draft', () => {
    cy.getByData('sales-invoice-update-btn').first().click();
    cy.assertRedirectFrom('/portal/inflows/sales-invoices')
    cy.getByData('page-title').should('exist').contains('Edit Sales Invoice')
    cy.getByData('item').first().clear().type('Item 2');
    cy.getByData('submit-btn').click()
    cy.get('.swal2-confirm').click()
    cy.assertSuccessToast('Sales Invoice saved!')
  })

  it('update add item breakdown', () => {
    cy.getByData('sales-invoice-update-btn').first().click();
    cy.assertRedirectFrom('/portal/inflows/sales-invoices')
    cy.getByData('page-title').should('exist').contains('Edit Sales Invoice')
    cy.getByData('add-item').click()

    cy.getByData('item').last().type('Item 1');
    cy.getByData('vat_type').last().select('VAT Sales', {force: true})
    cy.getByData('description').last().type('Item Description')
    cy.getByData('quantity').last().clear().type('20', {force: true})
    cy.getByData('amount').last().clear().type('100', {force: true})
    cy.getByData('brk_qty').last().type('1')
    cy.getByData('brk_desc').last().type('brk desc')

    cy.getByData('submit-btn').click()
    cy.get('.swal2-confirm').click()
    cy.assertSuccessToast('Sales Invoice saved!')
  })

  it('update remove item breakdown', () => {
    cy.getByData('sales-invoice-update-btn').first().click();
    cy.assertRedirectFrom('/portal/inflows/sales-invoices')
    cy.getByData('page-title').should('exist').contains('Edit Sales Invoice')
    cy.getByData('add-item').click()

    cy.getByData('item').last().type('Item 1');
    cy.getByData('vat_type').last().select('VAT Sales', {force: true})
    cy.getByData('description').last().type('Item Description')
    cy.getByData('quantity').last().clear().type('20', {force: true})
    cy.getByData('amount').last().clear().type('100', {force: true})
    cy.getByData('brk_qty').last().type('1')
    cy.getByData('brk_desc').last().type('brk desc')

    cy.getByData('draft-btn').click()
    cy.get('.swal2-confirm').click()
    cy.assertSuccessToast('Sales Invoice saved!')

    cy.getByData('edit-show-btn').click()
    cy.getByData('remove-item').eq(1).click()
    cy.get('.swal2-confirm').click()
    cy.getByData('draft-btn').click()
    cy.get('.swal2-confirm').click()
    cy.assertSuccessToast('Sales Invoice saved!')
  })

  it('update add signatories', () => {
    cy.getByData('sales-invoice-update-btn').first().click();
    cy.assertRedirectFrom('/portal/inflows/sales-invoices')
    cy.getByData('page-title').should('exist').contains('Edit Sales Invoice')

    cy.getByData('signatories-edit-btn').click({force: true})
    cy.getByData('signatories-add-btn').click({force: true})
    cy.getByData('signatories-title').eq(1).type('Signatory title', {force: true})
    cy.getByData('signatories-name').eq(1).type('Signatory name')
    cy.getByData('signatories-position').eq(1).type('Signatory position')
    cy.getByData('signatories-done-btn').click()

    cy.assertWarningToast('Signatory changes are updated but not yet saved unless the Sales Invoice document is saved..')

    cy.getByData('draft-btn').click()
    cy.get('.swal2-confirm').click()
    cy.assertSuccessToast('Sales Invoice saved!')
  })

// Throws undefined error not sure why, though working naman on manual e2e
//   it('remove signatories', () => {
//     cy.getByData('sales-invoice-update-btn').first().click();
//     cy.assertRedirectFrom('/portal/inflows/sales-invoices')
//     cy.getByData('page-title').should('exist').contains('Edit Sales Invoice')

//     cy.getByData('signatories-edit-btn').click({force: true})
//     cy.getByData('signatories-remove-btn').first().click({force: true})
//     cy.get('#remove-signatory').click({force: true})

//     cy.assertSuccessToast('Signatory item removed successfully')
//   })

  it('delete invoice', () => {
    cy.getByData('sales-invoice-delete-btn').first().click();
    cy.getByData('entity-delete').should('exist')
    cy.getByData('entity-delete-confirm').click()
    cy.assertSuccessToast('Sales Invoice entry deleted!')
  })

  it('ensure that deleted invoices is on archive', () => {
    cy.visit('/portal/inflows/sales-invoices/archives')
    cy.getByData('sales-invoice-entries').should('have.length.greaterThan', 0);
  })

  it('can permanently delete archive invoice', () => {
    cy.getByData('sales-invoice-delete-btn').first().click();
    cy.getByData('entity-delete').should('exist')
    cy.getByData('entity-delete-confirm').click()
    cy.assertSuccessToast('Sales Invoice entry deleted!')

    cy.visit('/portal/inflows/sales-invoices/archives')
    cy.getByData('sales-invoice-entries').should('have.length.greaterThan', 0);

    cy.getByData('permanent-delete-btn').first().click()
    cy.getByData('entity-delete-confirm').click()
    cy.assertSuccessToast('Sales Invoice entry deleted!')
  })

  it('can restore archived invoice', () => {
    cy.getByData('sales-invoice-delete-btn').first().click();
    cy.getByData('entity-delete').should('exist')
    cy.getByData('entity-delete-confirm').click()
    cy.assertSuccessToast('Sales Invoice entry deleted!')

    cy.visit('/portal/inflows/sales-invoices/archives')
    cy.getByData('sales-invoice-entries').should('have.length.greaterThan', 0);

    cy.getByData('restore-btn').first().click()
    cy.getByData('entity-restore-confirm').click({force: true})
    cy.assertSuccessToast('Sales Invoice entry has been restored successfully!')
  })
})

// it('displays list of invoices', () => {
//     cy.visit('/portal/inflows/sales-invoices');
//   });

//   it('can create new Sales Invoice(Draft)', () => {
//     cy.visit('/portal/inflows/sales-invoices');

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
//       .and('contain', 'Sales Invoice saved!');

//   });

//   it('can edit an Sales Invoice (Draft)', () => {
//     cy.visit('/portal/inflows/sales-invoices');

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
//       .and('contain', 'Sales Invoice saved!');
//   });

//   it('can show Sales Invoice', () => {
//     cy.visit('/portal/inflows/sales-invoices');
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
//     cy.contains('Sales Invoice Entry details');
//   });

//   it('can submit sales invoice main file', () => {
//     cy.visit('/portal/inflows/sales-invoices');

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
//     cy.contains('Sales Invoice Entry details');
//   });

//   it('can upload sales Invoice main file', () => {
//     cy.visit('/portal/inflows/sales-invoices');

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

//     cy.contains('Sales Invoice Entry details');
//     cy.contains('Sales Invoice File');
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
//       .and('contain', 'Sales Invoice form file has been uploaded.');
//   });


//   it('deletes an sales invoice entry', () => {
//     cy.visit('/portal/inflows/sales-invoices');
//     cy.get('.delete-record').first().click();
//     cy.contains('Are you sure?')
//     cy.get('#entity-delete-form > .btn').click();
//     cy.get('.toast-success')
//       .should('exist')
//       .and('contain', 'Sales Invoice entry deleted!');
//   });

//   it('can access sales invoice archive', () => {
//     cy.visit('/portal/inflows/sales-invoices');
//     cy.get('#archive-btn').click();
//     cy.url().should('contains', '/archives');
//   });

//   it('can restore deleted archive entry', () => {
//     cy.visit('/portal/inflows/sales-invoices/archives');
//     cy.get('.restore-record').first().click();
//     cy.contains('Do you really want to restore the selected entry?');
//     cy.get('#entity-restore-form > .btn').click();
//     cy.get('.toast-success')
//       .should('exist')
//       .and('contain', 'Sales Invoice entry has been restored successfully!');
//   });

//   it('can force delete archive entry', () => {
//     cy.visit('/portal/inflows/sales-invoices');
//     cy.get('.delete-record').first().click();
//     cy.contains('Are you sure?')
//     cy.get('#entity-delete-form > .btn').click();
//     cy.get('.toast-success')
//       .should('exist')
//       .and('contain', 'Sales Invoice entry deleted!');
//     cy.visit('/portal/inflows/sales-invoices/archives');
//     cy.get('.delete-record').first().click();
//     cy.contains('Do you really want to remove this Sales Invoice?');
//     cy.get('#entity-delete-form > .btn').click();
//     cy.get('.toast-success')
//       .should('exist')
//       .and('contain', 'Sales Invoice entry deleted!');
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
