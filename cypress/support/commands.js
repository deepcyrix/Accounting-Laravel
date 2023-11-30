// ***********************************************
// This example commands.js shows you how to
// create various custom commands and overwrite
// existing commands.
//
// For more comprehensive examples of custom
// commands please read more here:
// https://on.cypress.io/custom-commands
// ***********************************************
import 'cypress-file-upload';
//
// -- This is a parent command --
// Cypress.Commands.add('login', (email, password) => { ... })
//
//
// -- This is a child command --
// Cypress.Commands.add('drag', { prevSubject: 'element'}, (subject, options) => { ... })
//
//
// -- This is a dual command --
// Cypress.Commands.add('dismiss', { prevSubject: 'optional'}, (subject, options) => { ... })
//
//
// -- This will overwrite an existing command --
// Cypress.Commands.overwrite('visit', (originalFn, url, options) => { ... })
import 'cypress-file-upload';
/**
 * Login helper function.
 */
Cypress.Commands.add('deeplogin', () => cy.request('/_testing/login-deep'));
Cypress.Commands.add('portallogin', () => cy.request('/_testing/login-portal'));
Cypress.Commands.add('typeRandomText', { prevSubject: true }, (subject, length) => {
    const randomText = Cypress._.random(0, Math.pow(36, length) - 1).toString(36);
    cy.wrap(subject).type(randomText);
  });

Cypress.Commands.add('getByData', (selector, ...args) => {
    return cy.get(`[data-cy='${selector}']`, ...args);
})

Cypress.Commands.add('typeCkeditor', {
    prevSubject: true,
  }, (prevSubject, html) => {
   cy.get(prevSubject).invoke('attr', 'id').as('ckeditorInstance');

   cy.get('@ckeditorInstance').then((id) => {
     cy.state('window').CKEDITOR.instances[id].setData(html);
   });
  });
