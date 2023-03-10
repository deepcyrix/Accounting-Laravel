describe('cash advances', () => {
  
  beforeEach(() => {
    cy.login();
  });

  it('displays list of cash advances', () => {
    cy.visit('/deep/outflows/cash-advances');
  });

  it('can create quick cash advance', () => {
    cy.visit('/deep/outflows/cash-advances');
    cy.get('#create-dropdown').click();
    cy.get('#quick-create-dropdown').click();
    cy.url().should('contains', '/quick-create');
    cy.contains('Create Cash Advance Entry');

    cy.get('input[name="requestor"]').type('John Doe')
    cy.get('input[name="request_date"]').type('2023-03-09')
    cy.get('input[name="purpose"]').type('Business expenses')
    cy.get('input[name="budget_amt"]').clear().type('9200')

    cy.get('input[name="approved_by"]').type('Jane Smith')
    cy.get('input[name="released_by"]').type('Bob Johnson')
    cy.get('input[name="validated_by"]').type('Tom Lee')
    cy.get('input[name="liquidated_by"]').type('Sarah Williams')

    cy.get('#caf-submit').click()
    cy.contains('Select confirm to proceed..')
    cy.get('.swal2-confirm').click()
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Cash Advance entry saved');

  });

  it('can create new cash advance', () => {
    cy.visit('/deep/outflows/cash-advances');
    cy.get('#create-dropdown').click();
    cy.get('#full-create-dropdown').click();
    cy.url().should('contains', '/create');
    cy.contains('Create Cash Advance Entry');

    cy.get('input[name="requestor"]').type('John Doe')
    cy.get('input[name="request_date"]').type('2023-03-09')
    cy.get('input[name="purpose"]').type('Business expenses')
    
    cy.get('[data-repeater-list="lq_item_group"]')
      .find('[data-repeater-create]').click();

    cy.get('[data-repeater-item]').eq(0)
      .find('.lq_budget_item').type('Budget Item 1');
    cy.get('[data-repeater-item]').eq(0)
      .find('.lq_budget_amt').clear().type('12000');
    cy.get('[data-repeater-item]').eq(0)
      .find('.lq_purpose').type('Purpose 1');

    // Fill in the second budget item
    cy.get('[data-repeater-item]').eq(1)
      .find('.lq_budget_item').type('Budget Item 2');
    cy.get('[data-repeater-item]').eq(1)
      .find('.lq_budget_amt').clear().type('43000');
    cy.get('[data-repeater-item]').eq(1)
      .find('.lq_purpose').type('Purpose 2');

    // Confirm that there are at least 2 budget items
    cy.get('[data-repeater-item]').should('have.length.at.least', 2);

    cy.get('input[name="approved_by"]').type('Jane Smith')
    cy.get('input[name="released_by"]').type('Bob Johnson')
    cy.get('input[name="validated_by"]').type('Tom Lee')
    cy.get('input[name="liquidated_by"]').type('Sarah Williams')

    cy.get('#caf-submit').click()
    cy.contains('Select confirm to proceed..')
    cy.get('.swal2-confirm').click()
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Cash Advance entry saved');
  });

  it('can upload form pdf file', () => {
    cy.visit('/deep/outflows/cash-advances');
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

  it('can create prf from ca with cash voucher MOP', () => {
    cy.visit('/deep/outflows/cash-advances');
    cy.get(':nth-child(1) > .text-primary > a').click();

    cy.get('#create-prf-form').should('have.attr', 'target', '_blank')
      .then($forms => {
        // Temporarily remove the target attribute from all forms
        $forms.each((index, form) => {
          Cypress.$(form).removeAttr('target');
        });
      });
    cy.get('#create-prf-btn').click();
  });

});