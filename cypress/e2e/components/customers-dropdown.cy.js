describe('Customer dropdown', () => {
  beforeEach(() => {
    cy.portallogin();
  })

  it('can select customer and update changes', () => {
    cy.visit('/portal/inflows/sales-invoices');

    cy.get('#create-btn').click();
    cy.url().should('contains', '/create');

    cy.get('#select2-customer-select-container').click();
    cy.get('.select2-results__option:first-child').click();
    cy.get('#edit-link').should('exist');

    cy.get('#edit-link').click();
    cy.get('#modal-create').should('exist');
    cy.get('#form-submit-btn').should('exist');
    cy.get('#create-customer-form').should('exist');

    cy.get('#first_name').typeRandomText(5);
    cy.get('#form-submit-btn').click();

    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Customer updated successfully!');
  })
})
