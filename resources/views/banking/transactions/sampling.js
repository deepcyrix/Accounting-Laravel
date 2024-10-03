$(document).ready(function () {
    // Show no-entry-marker initially
    $('#no-entry-marker').show();

    // Handle Match or Select button clicks
    $('.btn-match, .btn-select').on('click', function () {
        let listItem = $(this).closest('.list-group-item');

        // Move the item to the Reconciled Entries section
        $('#reconciled-section').append(listItem);

        // Modify #recon-check-marker to add the checkmark icon
        let checkMarker = listItem.find('#recon-check-marker');
        checkMarker.addClass('col-auto d-flex align-items-center');
        checkMarker.html('<span class="checked-recon"><i class="ti ti-check"></i></span>');

        // Change the #recon-doc-id text color to text-teal
        let docId = listItem.find('#recon-doc-id');
        docId.addClass('text-teal');

        // Change button style from Match/Select to Remove
        let button = $(this);
        if (button.hasClass('btn-match')) {
            button.removeClass('btn-primary').addClass('btn-muted btn-remove').text('Remove');
        } else {
            button.removeClass('btn-outline-primary').addClass('btn-muted btn-remove').text('Remove');
        }

        // Update click event to handle removal
        button.off('click').on('click', function () {
            handleRemove(listItem);
        });

        // Hide no-entry-marker since we added an item
        checkReconciledEntries();
    });

    // Handle Remove button click
    function handleRemove(listItem) {
        // Move the item back to its original section (either Exact Matches or Multiple Matches)
        if (listItem.hasClass('exact-match')) {
            $('#possible-exact-section .accordion-body').append(listItem);
        } else if (listItem.hasClass('multiple-match')) {
            $('#match-multiple-section').append(listItem);
        }

        // Remove the checkmark icon from #recon-check-marker
        let checkMarker = listItem.find('#recon-check-marker');
        checkMarker.removeClass('col-auto d-flex align-items-center');
        checkMarker.empty(); // Remove the checkmark content

        // Revert the #recon-doc-id text color by removing text-teal class
        let docId = listItem.find('#recon-doc-id');
        docId.removeClass('text-teal');

        // Change button style back to Match/Select
        let button = listItem.find('.btn-remove');
        if (listItem.hasClass('exact-match')) {
            button.removeClass('btn-muted btn-remove').addClass('btn-primary').text('Match');
        } else if (listItem.hasClass('multiple-match')) {
            button.removeClass('btn-muted btn-remove').addClass('btn-outline-primary').text('Select');
        }

        // Rebind the click event for the Match/Select button
        button.off('click').on('click', function () {
            let newListItem = $(this).closest('.list-group-item');
            $('#reconciled-section').append(newListItem);
            handleMatch(newListItem);
        });

        // Check if the reconciled section is empty and show no-entry-marker if needed
        checkReconciledEntries();
    }

    // Handle Match/Select to Reconciled Entries
    function handleMatch(listItem) {
        // Modify #recon-check-marker to add the checkmark icon
        let checkMarker = listItem.find('#recon-check-marker');
        checkMarker.addClass('col-auto d-flex align-items-center');
        checkMarker.html('<span class="checked-recon"><i class="ti ti-check"></i></span>');

        // Change the #recon-doc-id text color to text-teal
        let docId = listItem.find('#recon-doc-id');
        docId.addClass('text-teal');

        // Change button style from Match/Select to Remove
        let button = listItem.find('.btn-match, .btn-select');
        if (button.hasClass('btn-match')) {
            button.removeClass('btn-primary').addClass('btn-muted btn-remove').text('Remove');
        } else {
            button.removeClass('btn-outline-primary').addClass('btn-muted btn-remove').text('Remove');
        }

        // Update click event to handle removal
        button.off('click').on('click', function () {
            handleRemove(listItem);
        });

        // Hide no-entry-marker since we added an item
        checkReconciledEntries();
    }

    // Function to check if there are reconciled entries
    function checkReconciledEntries() {
        if ($('#reconciled-section .list-group-item').length > 1) {
            $('#no-entry-marker').hide();  // Hide marker if we have entries
        } else {
            $('#no-entry-marker').show();  // Show marker if no reconciled entries exist
        }
    }
});
