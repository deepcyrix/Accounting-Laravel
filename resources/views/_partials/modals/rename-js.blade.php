<script>
  document.addEventListener('DOMContentLoaded', function () {
    var renameRecordLinks = document.querySelectorAll('.rename-record');
    var renameModal = new bootstrap.Modal(document.getElementById('renameModal'));
    var renameInput = document.getElementById('renameInput');
    var currentFileId = null;
    var currentFileUrl = null;

    renameRecordLinks.forEach(function (link) {
      link.addEventListener('click', function (event) {
        event.preventDefault();

        currentFileId = this.getAttribute('data-file-id');
        currentFileUrl = this.getAttribute('data-url');
        var fileNameSpan = document.getElementById('file-name-' + currentFileId);

        // Pre-fill the input with the current file name
        renameInput.value = fileNameSpan.textContent.trim();

        // Show the modal
        renameModal.show();
      });
    });

    // Handle the rename confirmation
    document.getElementById('renameConfirmButton').onclick = function () {
      var newName = renameInput.value.trim();

      if (newName && currentFileId && currentFileUrl) {
        // Example of an AJAX request to send the new name to the server
        fetch(currentFileUrl, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}' // Include CSRF token if using Laravel
          },
          body: JSON.stringify({ name: newName })
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            // Update the UI with the new name
            document.getElementById('file-name-' + currentFileId).textContent = newName;
            renameModal.hide();
          } else {
            // Handle error
            alert('Error renaming file');
          }
        });
      }
    };
  });
</script>
