describe('Petty Cash Vouchers CRUD', () => {
	beforeEach(() => {
    cy.portallogin();
  });

	it('can create petty-cash vouchers (draft)', () => {
    cy.visit('/portal/outflows/petty-cash-vouchers');
    cy.get('.store-record').click();
    cy.url().should('contains', '/create');
    cy.contains('Create Petty Cash Voucher Entry');

		cy.get('#payee-select').select(1, { force:true });

    cy.get('input[name="request_date"]').type('2023-03-13');
    cy.get('input[name="payor"]').type('Jessica Soho');

    cy.get('button[data-repeater-create]').click(); 
    cy.get('[data-repeater-item]').eq(0).within(() => {
      cy.get('input[name="cv_item_group[0][particular_item]"]').type('Item 1');
      cy.get('input[name="cv_item_group[0][particular_amt]"]').clear().type('1400');
      cy.fixture('example_pdf.pdf').then((fileContent) => {
        cy.get('input[name="cv_item_group[0][attachment]"]').attachFile({
          fileContent: fileContent,
          fileName: 'example_pdf.pdf',
          mimeType: 'application/pdf'
        });
      });
    });
    // cy.get('button[data-repeater-create]').click();
    cy.get('[data-repeater-item]').eq(1).within(() => {
      cy.get('input[name="cv_item_group[1][particular_item]"]').type('Item 2');
      cy.get('input[name="cv_item_group[1][particular_amt]"]').clear().type('2900');
      cy.fixture('example_pdf.pdf').then((fileContent) => {
        cy.get('input[name="cv_item_group[1][attachment]"]').attachFile({
          fileContent: fileContent,
          fileName: 'example_pdf.pdf',
          mimeType: 'application/pdf'
        });
      });
    });

    cy.get('#cv-draft').click();
    // cy.contains('Confirm to proceed..')
    // cy.get('.swal2-confirm').click()
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Petty Cash Voucher entry saved');
  });

	it('can update petty-cash vouchers', () => {
		cy.visit('/portal/outflows/petty-cash-vouchers');

    cy.get('table') // select the table
    .should('exist') // assert that the table exists
    .find('tr') // select all the rows in the table
    .filter(':contains("Draft")') // filter the rows to only those that contain the text "Draft"
    .first() // select the first row that matches the filter
    .within(() => { // interact with the cells within the row
      cy.get('td:nth-child(3)') // select the second cell in the row
        .should('contain', 'Draft'); // assert that the cell contains the text "Draft"
			cy.get('td:nth-child(10) .text-nowrap > .me-1 > .ti').click();
    });

    cy.url().should('contains', '/edit');
    cy.contains('Edit Petty Cash Voucher Entry');

		cy.get('#payee-select').select(3, { force:true });

    cy.get('input[name="request_date"]').clear().type('2023-03-13');
    cy.get('input[name="payor"]').clear().type('Ricardo Canlas');

    cy.get('button[data-repeater-create]').click(); 
    cy.get('[data-repeater-item]').eq(0).within(() => {
      cy.get('input[name="cv_item_group[0][particular_item]"]').clear().type('Item 1');
      cy.get('input[name="cv_item_group[0][particular_amt]"]').clear().type('1400');
      cy.fixture('example_pdf.pdf').then((fileContent) => {
        cy.get('input[name="cv_item_group[0][attachment]"]').attachFile({
          fileContent: fileContent,
          fileName: 'example_pdf.pdf',
          mimeType: 'application/pdf'
        });
      });
    });
    // cy.get('button[data-repeater-create]').click();
    cy.get('[data-repeater-item]').eq(1).within(() => {
      cy.get('input[name="cv_item_group[1][particular_item]"]').type('Item 2');
      cy.get('input[name="cv_item_group[1][particular_amt]"]').clear().type('2900');
      cy.fixture('example_pdf.pdf').then((fileContent) => {
        cy.get('input[name="cv_item_group[1][attachment]"]').attachFile({
          fileContent: fileContent,
          fileName: 'example_pdf.pdf',
          mimeType: 'application/pdf'
        });
      });
    });

		cy.get('[data-repeater-item]').eq(2).within(() => {
      cy.get('input[name="cv_item_group[2][particular_item]"]').type('Item 3');
      cy.get('input[name="cv_item_group[2][particular_amt]"]').clear().type('4900');
      cy.fixture('example_pdf.pdf').then((fileContent) => {
        cy.get('input[name="cv_item_group[2][attachment]"]').attachFile({
          fileContent: fileContent,
          fileName: 'example_pdf.pdf',
          mimeType: 'application/pdf'
        });
      });
    });

    cy.get('#cv-submit').click();
    cy.contains('Confirm to proceed..')
    cy.get('.swal2-confirm').click()
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Petty Cash Voucher entry saved');
	});

	it('can show petty-cash vouchers details', () => {
    cy.visit('/portal/outflows/petty-cash-vouchers');
    cy.get(':nth-child(1) > .text-primary > a').click();
    cy.contains('Petty Cash Voucher Entry details');
  });

	it('can upload main file on petty-cash vouchers', () => {
		cy.visit('/portal/outflows/petty-cash-vouchers');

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
      .and('contain', 'Petty Cash Voucher form file has been uploaded.');
	});

	it('deletes an petty-cash vouchers entry', () => {
    cy.visit('/portal/outflows/petty-cash-vouchers');
    cy.get(':nth-child(1) > :nth-child(10) > .text-nowrap > [href="javascript:void(0);"] > .ti').click();
    cy.contains('Are you sure?')
    cy.get('#entity-delete-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Petty Cash Voucher entry deleted!');
  });

	it('can access petty-cash vouchers archive', () => {
    cy.visit('/portal/outflows/petty-cash-vouchers');
    cy.get('#archive-btn').click();
    cy.url().should('contains', '/archives');
  });

  it('can restore deleted archive entry', () => {
    cy.visit('/portal/outflows/petty-cash-vouchers');
    cy.get('[href="javascript:void(0);"] > .ti').first().click();
    cy.contains('Are you sure?')
    cy.get('#entity-delete-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Petty Cash Voucher entry deleted!');
    cy.visit('/portal/outflows/petty-cash-vouchers/archives');
    cy.get(':nth-child(1) > :nth-child(10) > .text-nowrap > .restore-record > .ti').click();
    cy.contains('Do you really want to restore the selected entry?');
    cy.get('#entity-restore-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Petty Cash Voucher entry has been restored successfully!');
  });

  it('can force delete archive entry', () => {
    cy.visit('/portal/outflows/petty-cash-vouchers/archives');
    cy.get(':nth-child(1) > :nth-child(10) > .text-nowrap > .delete-record > .ti').click();
    cy.contains('Do you really want to remove this Petty Cash Voucher?');
    cy.get('#entity-delete-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Petty Cash Voucher entry deleted');
  });

});

