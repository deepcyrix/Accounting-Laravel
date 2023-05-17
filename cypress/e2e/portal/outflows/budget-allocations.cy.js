describe('Budget Allocations CRUD', () => {
	beforeEach(() => {
    cy.portallogin();
  });

	it('can create budget-allocations (onetime) saved for printing', () => {
    cy.visit('/portal/outflows/budget-allocations');
    cy.get('.store-record').click();
    cy.url().should('contains', '/create');
    cy.contains('Create Budget Allocation Entry');

		// cy.get('#payee-select').select(1, { force:true });
		cy.get('input[name="requestor"]').type('John Doe');

    cy.get('input[name="request_date"]').type('2023-03-13');

    cy.get('#freq-type').select(1, { force:true }); // onetime is selected
    cy.get('input[name="approx_date"]').type('2023-03-17');
    cy.get('input[name="purpose"]').type('Lorem ipsum purpose');
    const payee = Math.floor(Math.random() * 3) + 1
    cy.get('#payee-select').select(payee, { force:true });

    cy.get('button[data-bind="click: addLine"]').click();
    cy.get('input[name="budget_item"]').eq(0).type('item 1');
    cy.get('input[name="budget_amt"]').eq(0).type(1030);

    cy.get('input[name="budget_item"]').eq(1).type('item 2');
    cy.get('input[name="budget_amt"]').eq(1).type(1300);

    cy.get('textarea[name="notes"]').type('noting this note');

    cy.get('input[name="approved_by"]').type('Ricardo Canlas');

    cy.get('#prf-submit').click();
    cy.get('.swal2-confirm').click();
    // cy.contains('Confirm to proceed..')
    // cy.get('.swal2-confirm').click()
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Budget Allocation form saved for printing!');
  });

  it('can create budget-allocations (weekly) draft', () => {
    cy.visit('/portal/outflows/budget-allocations');
    cy.get('.store-record').click();
    cy.url().should('contains', '/create');
    cy.contains('Create Budget Allocation Entry');

		// cy.get('#payee-select').select(1, { force:true });
		cy.get('input[name="requestor"]').type('John Doe');

    cy.get('input[name="request_date"]').type('2023-03-13');

    cy.get('#freq-type').select(3, { force:true }); // weekly is selected
    cy.get('#reportrange').click();
    cy.contains('Last 7 Days').click();
    cy.get('input[name="purpose"]').type('Lorem ipsum purpose');
    const payee = Math.floor(Math.random() * 3) + 1
    cy.get('#payee-select').select(payee, { force:true });

    cy.get('button[data-bind="click: addLine"]').click();
    cy.get('input[name="budget_item"]').eq(0).type('item 1');
    cy.get('input[name="budget_amt"]').eq(0).type(1030);

    cy.get('input[name="budget_item"]').eq(1).type('item 2');
    cy.get('input[name="budget_amt"]').eq(1).type(1300);

    cy.get('textarea[name="notes"]').type('noting this note');

    cy.get('input[name="approved_by"]').type('Ricardo Canlas');

    cy.get('#prf-draft').click();
    // cy.contains('Confirm to proceed..')
    cy.get('.swal2-confirm').click()
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Budget Allocation form saved as draft!');
  });

	it('can update budget-allocations', () => {
		cy.visit('/portal/outflows/budget-allocations');

    cy.get('table') // select the table
    .should('exist') // assert that the table exists
    .find('tr') // select all the rows in the table
    .filter(':contains("Draft")') // filter the rows to only those that contain the text "Draft"
    .first() // select the first row that matches the filter
    .within(() => { // interact with the cells within the row
      cy.get('td:nth-child(3)') // select the second cell in the row
        .should('contain', 'Draft'); // assert that the cell contains the text "Draft"
			cy.get('td:nth-child(14) .text-nowrap > .me-1 > .ti').click();
    });

    cy.url().should('contains', '/edit');
    cy.contains('Edit Budget Allocation Entry');

    cy.get('input[name="requestor"]').clear().type('Ricardo Canlas');

    cy.get('input[name="request_date"]').clear().type('2023-03-13');

    cy.get('#freq-type').select(3, { force:true }); // weekly is selected
    cy.get('#reportrangex').click();
    cy.contains('Last 7 Days').click();
    cy.get('input[name="purpose"]').clear().type('Lorem ipsum purpose edit');
    const payee = Math.floor(Math.random() * 3) + 1
    cy.get('#payee-select').select(payee, { force:true });

    cy.get('button[data-bind="click: addLine"]').click();
    cy.get('input[name="budget_item"]').eq(0).clear().type('item 1 edit');
    cy.get('input[name="budget_amt"]').eq(0).clear().type(10030);

    cy.get('input[name="budget_item"]').eq(1).clear().type('item 2');
    cy.get('input[name="budget_amt"]').eq(1).clear().type(13300);

    cy.get('input[name="budget_item"]').eq(2).clear().type('item 3');
    cy.get('input[name="budget_amt"]').eq(2).clear().type(2400);

    cy.get('textarea[name="notes"]').type('noting this note edit');

    cy.get('input[name="approved_by"]').type('John Doe');

    cy.get('#prf-submit').click();
    cy.get('.swal2-confirm').click();
    // cy.contains('Confirm to proceed..')
    // cy.get('.swal2-confirm').click()
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Budget Allocation form saved for printing!');
	});

	it('can show budget allocations details', () => {
    cy.visit('/portal/outflows/budget-allocations');
    cy.get(':nth-child(1) > .text-primary > a').click();
    cy.contains('Budget Allocation Form details');
  });

	it('can upload main file on budget-allocations', () => {
		cy.visit('/portal/outflows/budget-allocations');

		cy.get('table') // select the table
    .should('exist') // assert that the table exists
    .find('tr') // select all the rows in the table
    .filter(':contains("For Printing")') // filter the rows to only those that contain the text "Draft"
    .first() // select the first row that matches the filter
    .within(() => { // interact with the cells within the row
      cy.get('td:nth-child(3)') // select the second cell in the row
        .should('contain', 'For Printing'); // assert that the cell contains the text "Draft"
				cy.get('td:nth-child(1)').get('.text-primary > a').click();
    });

		cy.fixture('example_pdf.pdf').then((fileContent) => {
      cy.get('#file-uploader').attachFile({
        fileContent: fileContent,
        fileName: 'example_pdf.pdf',
        mimeType: 'application/pdf'
      });
    });

		cy.get('form#entityUploadForm').submit();

    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Budget Allocation form file has been uploaded.');
	});

	it('deletes an budget-allocations entry', () => {
    cy.visit('/portal/outflows/budget-allocations');
    cy.get(':nth-child(1) > :nth-child(14) > .text-nowrap > [href="javascript:void(0);"] > .ti').click();
    cy.contains('Are you sure?')
    cy.get('#entity-delete-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Budget Allocation entry deleted!');
  });

	it('can access budget-allocations archive', () => {
    cy.visit('/portal/outflows/budget-allocations');
    cy.get('#archive-btn').click();
    cy.url().should('contains', '/archives');
  });

  it('can restore deleted archive entry', () => {
    cy.visit('/portal/outflows/budget-allocations');
    cy.get('[href="javascript:void(0);"] > .ti').first().click();
    cy.contains('Are you sure?')
    cy.get('#entity-delete-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Budget Allocation entry deleted!');
    cy.visit('/portal/outflows/budget-allocations/records/archives');
    cy.get(':nth-child(1) > :nth-child(14) > .text-nowrap > .restore-record > .ti').click();
    cy.contains('Do you really want to restore the selected entry?');
    cy.get('#entity-restore-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Budget Allocation entry has been restored successfully!');
  });

  it('can force delete archive entry', () => {
    cy.visit('/portal/outflows/budget-allocations/records/archives');
    cy.get(':nth-child(1) > :nth-child(14) > .text-nowrap > .delete-record > .ti').click();
    cy.contains('Do you really want to remove this Budget Allocation?');
    cy.get('#entity-delete-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Budget Allocation entry deleted');
  });

});

