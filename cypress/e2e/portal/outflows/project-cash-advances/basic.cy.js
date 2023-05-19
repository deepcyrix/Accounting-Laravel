describe('Project Cash Advances', () => {
	beforeEach(() => {
    cy.portallogin();
  });

	it('can create quick cash advance', () => {
    cy.visit('/portal/outflows/project-cash-advances');
    cy.get('#create-dropdown').click();
    cy.get('#quick-create-dropdown').click();
    cy.url().should('contains', '/quick-create');
    cy.contains('Create Project Cash Advance Entry');

    // cy.get('input[name="project"]').type('John Doe')
    cy.get('#project-select').select('1', { force: true });
    cy.get('input[name="requestor"]').type('John Doe')
    cy.get('input[name="request_date"]').type('2023-03-09')
    cy.get('input[name="purpose"]').type('Business expenses')
    cy.get('input[name="budget_amt"]').clear().type('9200')

    cy.get('input[name="approved_by"]').type('Jane Smith')
    cy.get('input[name="released_by"]').type('Bob Johnson')
    cy.get('input[name="validated_by"]').type('Tom Lee')
    cy.get('input[name="liquidated_by"]').type('Sarah Williams')

    cy.get('#caf-submit').click()
    cy.contains('Confirm to proceed..')
    cy.get('.swal2-confirm').click()
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Project Cash Advance entry saved');
  });
});