describe('acknowledgment receipts', () => {

  beforeEach(() => {
    cy.portallogin();
  })

  it('displays list of acknowledgment receipts', () => {
    cy.visit('/portal/inflows/acknowledgement-receipts');
  });

  it('can create new acknowledgment receipt', () => {
    cy.visit('/portal/inflows/acknowledgement-receipts');

    cy.get('.store-record').click();
    cy.url().should('contains', '/create');

    // cy.visit('/portal/inflows/acknowledgement-receipts');
    // fill in the "received from" input
    cy.get('input[name="received_from"]').type('John Doe')

    // fill in the "amount" input
    cy.get('input[name="amount"]').type('1000')

    // select a bank from the dropdown
    cy.get('select[name="bank_id"]').select(1)

    // fill in the "bank branch" input
    cy.get('input[name="branch"]').type('123 Main St')

    // fill in the "reference number" input
    cy.get('input[name="reference"]').type('123456789')

    // fill in the "terms" input
    cy.get('input[name="terms"]').type('Payment for services rendered')

    // fill in the "purpose" input
    cy.get('input[name="purpose"]').type('Web development services')

    // fill in the "receiver" input
    cy.get('input[name="receiver"]').type('Jane Smith')

    // fill in the "position" input
    cy.get('input[name="receiver_position"]').type('Manager')

    // select a date from the date picker
    cy.get('input[name="received_date"]').type('2023-03-08')

    cy.get('form#ar-form').submit()

    // Check if there's a toastr notification with class "toast-success"
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Acknowledgment Receipt saved!');

  });

  it('can edit an acknowledgment receipt entry', () => {
    cy.visit('/portal/inflows/acknowledgement-receipts');

    cy.get(':nth-child(1) > :nth-child(11) > .text-nowrap > .me-1 > .ti').click();
    cy.url().should('contains', '/edit');

    cy.get('input[name="received_from"]').clear().type('Jane Doe');
    cy.get('input[name="amount"]').clear().type('55010');
    cy.get('input[name="receiver"]').clear().type('John Smith');

    cy.get('form#ar-form').submit();

    // cy.contains('Are you sure to submit form?');
    // cy.get('.swal2-confirm').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Acknowledgment Receipt updated!');

  });

  it('can show an acknowledgment receipt details', () => {
    cy.visit('/portal/inflows/acknowledgement-receipts');
    cy.get(':nth-child(1) > .text-primary > a').click();
    cy.contains('Acknowledgement Receipt Details');
  });

  it('can upload acknowledgement receipts main file', () => {
    cy.visit('/portal/inflows/acknowledgement-receipts');
    cy.get(':nth-child(1) > .text-primary > a').click();

    cy.contains('Acknowledgement Receipt Details');
    cy.contains('Acknowledge Receipt Approved File');

    cy.fixture('example_pdf.pdf').then((fileContent) => {
      cy.get('#file-uploader').attachFile({
        fileContent: fileContent,
        fileName: 'example_pdf.pdf',
        mimeType: 'application/pdf'
      });
    });
    // cy.get('input[type=file]').selectFile('example_pdf.pdf');
    
    cy.get('form#caUploadForm').submit();

    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Receipt offline file has been uploaded.');
  });

  it('deletes an acknowledgment receipt entry', () => {
    cy.visit('/portal/inflows/acknowledgement-receipts');
    cy.get(':nth-child(1) > :nth-child(11) > .text-nowrap > [href="javascript:void(0);"] > .ti').click();
    cy.contains('Are you sure?')
    cy.get('#entity-delete-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Receipt entry deleted!');
  });

  it('can access acknowledgment receipts archive', () => {
    cy.visit('/portal/inflows/acknowledgement-receipts');
    cy.get('#archive-btn').click();
    cy.url().should('contains', '/archives');
  });

  it('can force delete archive entry', () => {
    cy.visit('/portal/inflows/acknowledgement-receipts/archives');
    cy.get(':nth-child(1) > :nth-child(11) > .text-nowrap > .delete-record > .ti').click();
    cy.contains('Do you really want to remove this Acknowledgment Receipt?');
    cy.get('#entity-delete-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Acknowledgement Receipt entry deleted!');
  });

  it('can restore deleted archive entry', () => {
    cy.visit('/portal/inflows/acknowledgement-receipts');
    cy.get(':nth-child(1) > :nth-child(11) > .text-nowrap > [href="javascript:void(0);"] > .ti').click();
    cy.contains('Are you sure?')
    cy.get('#entity-delete-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Receipt entry deleted!');
    cy.visit('/portal/inflows/acknowledgement-receipts/archives');
    cy.get(':nth-child(1) > :nth-child(11) > .text-nowrap > .restore-record > .ti').click();
    cy.contains('Do you really want to restore the selected entry?');
    cy.get('#entity-restore-form > .btn').click();
    cy.get('.toast-success')
      .should('exist')
      .and('contain', 'Acknowledgement Receipt entry has been restored successfully!');
  });

});