describe('Bank Account Form', () => {
    beforeEach(() => {
        cy.portallogin();
      })

    it('can create new bank account', () => {
        cy.visit('/portal/banking/bank-accounts');

        cy.get('.btn-list > .btn-primary').click();

        cy.get('#bank_id').select('9', { force: true }); //BPI
        cy.get('#account_number').type(5224563891);
        cy.get('#routing_number').type(12545648);
        cy.get('#account_label').type('Bank Account Cypress');
        cy.get('#account_type_id').select('1', { force: true }); //savings
        cy.get('#currency_id').select('111', { force: true }); //PHP
        cy.get('#bb_date').type('2023-07-10');
        cy.get('#bb_balance').type('50000');

        cy.get('#form-submit-btn').click();
        cy.get('.toast-success')
            .should('exist')
            .and('contain', 'Successfully Created Bank Account');
    });

  })
