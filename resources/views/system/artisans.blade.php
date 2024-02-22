<!-- resources/views/artisan/index.blade.php -->

@extends('_layouts.deep')

@section('title', 'Artisan Commands')

@section('content')
<div class="container mt-2">

    <!-- Output Display -->
    <div class="mt-0" id="output">
      @isset($output)
      <h2>Output:</h2>
      <pre>{{ $output }}</pre>
      @endisset
  </div>

    <!-- Grid layout for commands -->
    <div class="row row-cols-1 row-cols-md-3 g-2">
        @foreach ($commands as $command)
        <div class="col">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ $command }}</h5>
                    <button class="btn btn-primary execute-command" data-command="{{ $command }}">Execute</button>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Confirmation Modal -->
    <div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmationModalLabel">Confirmation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to execute <strong><span id="modal-command"></span></strong>?
                    <input type="text" class="form-control mt-3" id="parameter" placeholder="Enter parameter">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirm">Confirm</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-scripts')
<script>
    $(document).ready(function() {
        $('.execute-command').click(function() {
            var command = $(this).data('command');
            var hasParameter = command.includes(':');

            if (hasParameter) {
                $('#confirmationModal').modal('show');
                $('#modal-command').text(command);

                $('#confirm').click(function() {
                    var parameter = $('#parameter').val().trim(); // Trim whitespace
                    $('#confirmationModal').modal('hide');
                    executeCommand(command, parameter);
                });
            } else {
                executeCommand(command);
            }
        });

        function executeCommand(command, parameter = null) {
            // Get CSRF token
            var csrfToken = $('meta[name="csrf-token"]').attr('content');

            $.ajax({
                url: "{{ route('core.artisan-commands.execute') }}",
                method: 'POST',
                data: {
                    _token: csrfToken,
                    command: command,
                    parameter: parameter
                },
                success: function(response) {
                  let alert = document.getElementById("alert-success");
                  alert.classList.remove("d-none", "fade-out");
                  document.getElementById("success-msg").innerHTML = 'Command executed successfully!'
                  setTimeout(function() {
                    alert.classList.add('fade-out');
                  }, 1100);
                  $('#output').html('<h2>Output:</h2><pre>' + response + '</pre>');
                },
                error: function(xhr, status, error) {
                    flashAlert(xhr.responseText, 'Error');
                }
            });
        }
    });
</script>
@endsection
