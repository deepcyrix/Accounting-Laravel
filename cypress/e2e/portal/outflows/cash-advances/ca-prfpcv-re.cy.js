describe('PRF from CA with petty cash voucher MOP', () => {
  
  beforeEach(() => {
    cy.portallogin();
  });

  it('can create new cash advance', () => {
    cy.visit('/portal/outflows/cash-advances');
    cy.get('#create-dropdown').click();
    cy.get('#full-create-dropdown').click();
    cy.url().should('contains', '/create');
    cy.contains('Create Cash Advance Entry');

    cy.get('input[name="requestor"]').type('John Daniel')
    cy.get('input[name="request_date"]').type('2023-03-12')
    cy.get('input[name="purpose"]').type('Business expenses')
    
    cy.get('[data-repeater-list="lq_item_group"]')
      .find('[data-repeater-create]').click();

    cy.get('[data-repeater-item]').eq(0)
      .find('.lq_budget_item').type('Budget Item 1');
    cy.get('[data-repeater-item]').eq(0)
      .find('.lq_budget_amt').clear().type('11000');
    cy.get('[data-repeater-item]').eq(0)
      .find('.lq_purpose').type('Purpose 1');

    // Fill in the second budget item
    cy.get('[data-repeater-item]').eq(1)
      .find('.lq_budget_item').type('Budget Item 2');
    cy.get('[data-repeater-item]').eq(1)
      .find('.lq_budget_amt').clear().type('12500');
    cy.get('[data-repeater-item]').eq(1)
      .find('.lq_purpose').type('Purpose 2');

    // Confirm that there are at least 2 budget items
    cy.get('[data-repeater-item]').should('have.length.at.least', 2);

    cy.get('input[name="approved_by"]').type('Jane Smith')
    cy.get('input[name="released_by"]').type('Bob Johnson')
    cy.get('input[name="validated_by"]').type('Tom Lee')
    cy.get('input[name="liquidated_by"]').type('Sarah Williams')

    cy.get('#caf-submit').click()
    cy.contains('Confirm to proceed..')
    cy.get('.swal2-confirm').click()
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Cash Advance entry saved');

  });

  it('can upload ca form pdf file', () => {
    cy.visit('/portal/outflows/cash-advances');
    cy.get(':nth-child(1) > .text-primary > a').click();

    cy.fixture('example.pdf').then((fileContent) => {
      cy.get('#file-uploader').attachFile({
        fileContent: fileContent,
        fileName: 'example.pdf',
        mimeType: 'application/pdf'
      });
    });

    cy.get('#form-submit-btn').click();

    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Cash Advance form file has been uploaded.');

    cy.contains('Create Payment Request');
    cy.contains('Payment Request does not exist');
    cy.contains('Approved/Uploaded PDF');
    cy.contains('View uploaded Form File');
  });

  it('can create prf from ca with petty cash voucher MOP', () => {
    cy.visit('/portal/outflows/cash-advances');
    cy.get(':nth-child(1) > .text-primary > a').click();

    cy.get('#create-prf-form').should('have.attr', 'target', '_blank')
      .then($forms => {
        // Temporarily remove the target attribute from all forms
        $forms.each((index, form) => {
          Cypress.$(form).removeAttr('target');
        });
      });
    cy.get('#create-prf-btn').click();

    cy.contains('New Payment Request From Cash Advance');
    cy.get('#pcvid').click(); //Voucher Selection
  
    cy.get('#payee-select').select(1, { force:true });
    cy.get('#spec_ins').type('A sample instruction for creating prf from ca..');
    cy.get('#dynamic-option').select('1', { force: true });

    cy.get('#prf-submit').click();
    cy.contains('Confirm to proceed..')
    cy.get('.swal2-confirm').click()
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Payment Request form saved');
  });

  it('can upload prf pdf', () => {
    cy.visit('/portal/outflows/cash-advances');
    cy.get(':nth-child(1) > .text-primary > a').click(); //show details

    cy.contains('Related PRF No.:');
    cy.get('#related-prf-link').should('have.attr', 'target', '_blank')
      .then($links => {
        // Temporarily remove the target attribute from all links
        $links.each((index, link) => {
          Cypress.$(link).removeAttr('target');
        });
      });
    cy.get('#related-prf-link').click();

    cy.fixture('example.pdf').then((fileContent) => {
      cy.get('#file-uploader').attachFile({
        fileContent: fileContent,
        fileName: 'example.pdf',
        mimeType: 'application/pdf'
      });
    });

    cy.get('#form-submit-btn').click();

    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Payment Request form file has been uploaded.');

    cy.contains('For PRF Closing Requirements');
    cy.contains('View uploaded Form File');

  });

  it('can create, upload and close related voucher', () => {
    cy.visit('/portal/outflows/cash-advances');
    cy.get(':nth-child(1) > .text-primary > a').click();

    cy.contains('Related PRF No.:');
    cy.get('#related-prf-link').should('have.attr', 'target', '_blank')
      .then($links => {
        // Temporarily remove the target attribute from all links
        $links.each((index, link) => {
          Cypress.$(link).removeAttr('target');
        });
      });
    cy.get('#related-prf-link').click();
    cy.contains('Payment Request Details');
    cy.contains('Petty Cash Voucher does not exist');

    //go to voucher creation
    cy.get('#create-voucher-form').should('have.attr', 'target', '_blank')
      .then($forms => {
        // Temporarily remove the target attribute from all forms
        $forms.each((index, form) => {
          Cypress.$(form).removeAttr('target');
        });
      });
    cy.get('#voucher-create-btn').click();
    cy.contains('New Petty Cash Voucher');

    cy.get('#payee-select').select(1, { force:true });
    cy.get('input[name="request_date"]').type('2023-03-13');
    cy.get('input[name="payor"]').type('Jessica Soho');

    cy.get('button[data-repeater-create]').click(); 
    cy.get('[data-repeater-item]').eq(0).within(() => {
      cy.get('input[name="cv_item_group[0][particular_item]"]').type('Item 1');
      cy.get('input[name="cv_item_group[0][particular_amt]"]').clear().type('1400');
    });
    // cy.get('button[data-repeater-create]').click();
    cy.get('[data-repeater-item]').eq(1).within(() => {
      cy.get('input[name="cv_item_group[1][particular_item]"]').type('Item 2');
      cy.get('input[name="cv_item_group[1][particular_amt]"]').clear().type('2900');
    });

    cy.get('#cv-submit').click();
    cy.contains('Confirm to proceed..')
    cy.get('.swal2-confirm').click()
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Petty Cash Voucher entry saved');
    cy.wait(1500);
    //back to show
    cy.contains('Petty Cash Voucher Entry details');
    cy.fixture('example.pdf').then((fileContent) => {
      cy.get('#file-uploader').attachFile({
        fileContent: fileContent,
        fileName: 'example.pdf',
        mimeType: 'application/pdf'
      });
    });

    cy.get('form#entityUploadForm').submit();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Petty Cash Voucher form file has been uploaded');

    cy.wait(1500);
    cy.contains('Close Status');

    //close entry
    cy.get('#approve-entry-btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Petty Cash Voucher entry has been approved');
    
    //go back to prf
    cy.get('#related-prf-link').should('have.attr', 'target', '_blank')
    .then($links => {
      // Temporarily remove the target attribute from all links
      $links.each((index, link) => {
        Cypress.$(link).removeAttr('target');
      });
    });
    cy.get('#related-prf-link').click();
    cy.contains('Payment Request Details');
    cy.contains('Related Petty Cash Voucher is closed');
    cy.contains('Close Status');

    //close PRF
    cy.get('#approve-entry-btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Payment Request entry has been approved');

    cy.get('#cash-advance-link').should('have.attr', 'target', '_blank')
      .then($links => {
        // Temporarily remove the target attribute from all links
        $links.each((index, link) => {
          Cypress.$(link).removeAttr('target');
        });
      });
    cy.get('#cash-advance-link').click();
    cy.contains('Cash Advance Details');
    cy.contains('Payment Request is closed');
    cy.contains('Related Petty Cash Voucher is closed');
  });

  it('can attach liquidation to ca', () => {
    cy.visit('/portal/outflows/cash-advances');
    cy.get(':nth-child(1) > .text-primary > a').click();

    cy.contains('Payment Request is closed');
    cy.contains('Related Petty Cash Voucher is closed');
    cy.get('#attach-liquidation-link').click();
    cy.contains('Manage Liquidation Items');

    cy.get('[data-repeater-item]').eq(1).within(() => {
      cy.get('input[name="lq_item_group[1][lq_date]"]').type('2023-03-12');
      cy.get('input[name="lq_item_group[1][lq_actual_amt]"]').clear().type('12300');
      cy.get('input[name="lq_item_group[1][lq_supplier]"]').clear().type('Supplier 1');
      cy.get('input[name="lq_item_group[1][lq_ref]"]').clear().type('Ref001');
      cy.fixture('example.jpg').then((fileContent) => {
        cy.get('input[name="lq_item_group[1][lq_attachment]"]').attachFile({
          fileContent: fileContent,
          fileName: 'example.jpg',
          mimeType: 'image/jpeg'
        });
      });
    });

    cy.get('[data-repeater-item]').eq(2).within(() => {
      cy.get('input[name="lq_item_group[2][lq_date]"]').type('2023-03-13');
      cy.get('input[name="lq_item_group[2][lq_actual_amt]"]').clear().type('42000');
      cy.get('input[name="lq_item_group[2][lq_supplier]"]').clear().type('Supplier 2');
      cy.get('input[name="lq_item_group[2][lq_ref]"]').clear().type('Ref002');
      cy.fixture('example.jpg').then((fileContent) => {
        cy.get('input[name="lq_item_group[2][lq_attachment]"]').attachFile({
          fileContent: fileContent,
          fileName: 'example.jpg',
          mimeType: 'image/jpeg'
        });
      });
    });

    cy.get('#lq-submit').click();
    cy.contains('Confirm to proceed..')
    cy.get('.swal2-confirm').click()
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Liquidation form successfully associated');
    cy.contains('Cash Return/Reimbursement does not exist');
  });

  it('can submit cash reimbursement', () => {
    cy.visit('/portal/outflows/cash-advances');
    cy.get(':nth-child(1) > .text-primary > a').click();

    cy.contains('Cash Reimbursed');
    cy.contains('Submit Reimbursement');
    //cash_reimbursed already filled
    cy.get('input[name="reimburser"]').type('Samson Delilah');
    cy.get('#cash-rei-btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Reimbursement entry saved!');
    cy.contains('Cash Return/Reimbursement exists');
  });

  it('can close cash advance status', () => {
    cy.visit('/portal/outflows/cash-advances');
    cy.get(':nth-child(1) > .text-primary > a').click();

    cy.contains('Cash Return/Reimbursement exists');
    cy.contains('Close Status');

    //close entry
    cy.get('#approve-entry-btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Cash Advance Entry has been locked and closed for modification');
  });

});