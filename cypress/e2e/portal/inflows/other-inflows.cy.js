describe('other inflows', () => {

  beforeEach(() => {
    cy.portallogin();
  })

  it('displays list of other inflow', () => {
    cy.visit('/portal/inflows/other-inflows');
  });

  it('can create new other inflows', () => {
    cy.visit('/portal/inflows/other-inflows');

    cy.get('.btn-list > .btn-primary').click();

    const exp_amount = Math.floor(Math.random() * 600) + 1
    const act_amount = Math.floor(Math.random() * 600) + 1

    cy.get('#project_id').select('1', { force: true });
    cy.get('.customerselect').select('1', { force: true });
    cy.get('textarea[name="description"]').type('Description Here');
    cy.get('#freq-type').select('onetime', { force: true });
    cy.get('input[name="expected_date"]').type('2022-11-20');
    cy.get('input[name="expected_amt"]').type(exp_amount);
    cy.get('input[name="actual_amt"]').type(act_amount);
    // cy.get('input[name="expected_amt"]').type(212);
    cy.get('textarea[name="notes"]').type("Optional note");

    cy.get('form#offcanvas-form').submit();

    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Other Inflow entry saved!');

  });

  it('can edit an other inflows entry', () => {
    cy.visit('/portal/inflows/other-inflows');

    cy.get('.text-center > .empty')
      .should('not.exist'); //not empty table

      cy.get(':nth-child(1) > :nth-child(12) > .text-nowrap > .me-1 > .ti').click();

    const exp_amount = Math.floor(Math.random() * 600) + 1
    const act_amount = Math.floor(Math.random() * 600) + 1

    cy.get('#project_id').select('2', { force: true });
    cy.get('.customerselect').select('2', { force: true });
    cy.get('textarea[name="description"]').clear().type('edited Description Here');
    cy.get('#freq-type').select('onetime', { force: true });
    cy.get('input[name="expected_date"]').clear().type('2022-11-25');
    cy.get('input[name="expected_amt"]').clear().type(exp_amount);
    cy.get('input[name="actual_amt"]').clear().type(act_amount);
    //cy.get(':nth-child(6) > .form-control').clear().type(215);
    cy.get('textarea[name="notes"]').clear().type("edited Optional note");


    cy.get('form#offcanvas-form').submit();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Other Inflow entry Updated!');

  });

  it('can create new other inflows (weekly)', () => {
    cy.visit('/portal/inflows/other-inflows');

    cy.get('.btn-list > .btn-primary').click();

    const exp_amount = Math.floor(Math.random() * 600) + 1
    const act_amount = Math.floor(Math.random() * 600) + 1

    cy.get('#project_id').select('1', { force: true });
    cy.get('.customerselect').select('1', { force: true });
    cy.get('textarea[name="description"]').type('Description Here');
    cy.get('#freq-type').select('weekly', { force: true });
    //cy.get(':nth-child(4) > .form-control').type('2022-11-20');
    cy.get('#reportrange').click();
    cy.contains('Last 7 Days').click();
    //cy.get('#reportrange').contains('Apply').click();
    cy.get('input[name="expected_amt"]').type(exp_amount);
    cy.get('input[name="actual_amt"]').type(act_amount);
    // cy.get('input[name="expected_amt"]').type(212);
    cy.get('textarea[name="notes"]').type("Optional note");

    cy.get('form#offcanvas-form').submit();

    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Other Inflow entry saved!');

  });

  it('can show an other inflows details', () => {
    cy.visit('/portal/inflows/other-inflows');
    cy.get('.text-center > .empty')
      .should('not.exist'); //not empty table
    cy.get(':nth-child(1) > .text-primary > a').click();
    cy.contains('Other Inflow Details');
  });

  it('can upload other inflows main file', () => {
    cy.visit('/portal/inflows/other-inflows');

    cy.get('table') // select the table
    .should('exist') // assert that the table exists
    .find('tr') // select all the rows in the table
    .filter(':contains("Active")') // filter the rows to only those that contain the text "Active"
    .first() // select the first row that matches the filter
    .within(() => { // interact with the cells within the row
      cy.get('td:nth-child(4)') // select the second cell in the row
        .should('contain', 'Active'); // assert that the cell contains the text "Active"
      cy.get('td:nth-child(1)').get('.text-primary > a').click();
    });

    cy.contains('Other Inflow Details');
    cy.contains('Other Inflow File');

    cy.fixture('example_pdf.pdf').then((fileContent) => {
      cy.get('input[type="file"]').attachFile({
        fileContent: fileContent,
        fileName: 'example_pdf.pdf',
        mimeType: 'application/pdf'
      });
    });
    // cy.get('input[type=file]').selectFile('example_pdf.pdf');
    
    cy.get('form#entityUploadForm').submit();

    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Other inflow offline file has been uploaded.');
  });

  it('can submit other inflow main file', () => {
    cy.visit('/portal/inflows/other-inflows');

    cy.get('table') // select the table
    .should('exist') // assert that the table exists
    .find('tbody')
    .find('tr') // select all the rows in the table
    .filter(':contains("Received")') // filter the rows to only those that contain the text "Received"
    .first() // select the first row that matches the filter
    .within(() => { // interact with the cells within the row
      cy.get('td:nth-child(4)') // select the second cell in the row
        .should('contain', 'Received'); // assert that the cell contains the text "Received"
      cy.get('td:nth-child(1)').get('.text-primary > a').click();
    });

    cy.get('form > .d-grid > .btn').click();
    cy.contains('Other Inflow Details');
  });

  it('deletes an other inflows entry', () => {
    cy.visit('/portal/inflows/other-inflows');
    cy.get(':nth-child(1) > :nth-child(12) > .text-nowrap > [href="javascript:void(0);"] > .ti').click();
    cy.contains('Are you sure?')
    cy.get('#entity-delete-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Other Inflow entry deleted!');
  });

  it('can access other inflows archive', () => {
    cy.visit('/portal/inflows/other-inflows');
    cy.get('.ti-archive').click();
    cy.url().should('contains', '/archives');
  });

  it('can restore deleted archive entry', () => {
    cy.visit('/portal/inflows/other-inflows');
    
    // cy.create("App\\Models\\Inflows\\OtherInflow");

    cy.get(':nth-child(1) > :nth-child(12) > .text-nowrap > [href="javascript:void(0);"] > .ti').click();
    cy.contains('Are you sure?')
    cy.get('#entity-delete-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Other Inflow entry deleted!');

    cy.get('.ti-archive').click();
    cy.get(':nth-child(1) > :nth-child(12) > .text-nowrap > .restore-record > .ti').click();
    cy.contains('Do you really want to restore the selected entry?');
    cy.get('#entity-restore-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Other Inflow entry has been restored successfully!');
  });

  it('can force delete archive entry', () => {
    cy.visit('/portal/inflows/other-inflows');
    // cy.get(':nth-child(1) > :nth-child(11) > .text-nowrap > [href="javascript:void(0);"] > .ti').click();
    // cy.contains('Are you sure?')
    // cy.get('#entity-delete-form > .btn').click();
    // cy.get('.toast-success')
    //   .should('exist')
    //   .and('contain', 'Other Inflow entry deleted!');
    //cy.visit('/portal/inflows/other-inflows/archives');
    cy.get('.ti-archive').click();
    cy.get(':nth-child(1) > :nth-child(12) > .text-nowrap > .delete-record > .ti').click();
    cy.contains('Do you really want to remove this Other Inflow?');
    cy.get('#entity-delete-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Other Inflow entry deleted!');
  });

});
