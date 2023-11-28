Cypress.Commands.add('assertRedirect', path => {
    cy.location('pathname').should('eq', `/${path}`.replace(/^\/\//, '/'));
});

Cypress.Commands.add('assertSuccessToast', (message) => {
    return cy.get('.toast-success').should('exist').contains(message)
})

Cypress.Commands.add('assertInfoToast', (message) => {
    return cy.get('.toast-info').should('exist').contains(message)
})

Cypress.Commands.add('assertWarningToast', (message) => {
    return cy.get('.toast-warning').should('exist').contains(message)
})

Cypress.Commands.add('assertErrorToast', (message) => {
    return cy.get('.toast-error').should('exist').contains(message)
})

Cypress.Commands.add('assertRedirect', (path) => {
    return cy.location("pathname").should("eq", `/${path}`.replace(/^\/\//, "/"));
})

Cypress.Commands.add('assertRedirectFrom', (path) => {
    return cy.location("pathname").should("not.eq", `/${path}`.replace(/^\/\//, "/"));
})

Cypress.Commands.add('assertDatabaseHas', (table, column, data) => {
    return cy.request(`/_testing/database-has/${table}/${column}/${data}`)
        .its('body')
        .then(({boolean}) => {
            if (boolean){
                expect(boolean, `${table} Table exists ${data}, in column '${column}'`).eq(true)
            } else {
                expect(boolean, `${table} Table doesn't have ${data}, in column '${column}'`).eq(true)
            }
        })
})

Cypress.Commands.add('assertDatabaseMissing', (table, column, data) => {
    return cy.request(`/_testing/database-missing/${table}/${column}/${data}`)
        .its('body', { log: false })
        .then(({boolean, count}) => {
            if (boolean){
                expect(boolean, `${table} Table doesn't have ${data}, in column '${column}'`).eq(true)
            } else {
                expect(boolean, `${table} Table exists ${data}, in column '${column}'`).eq(true)
            }
        })
})


