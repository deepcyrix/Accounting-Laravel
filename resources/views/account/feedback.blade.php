@extends('_layouts.' . userside())

@section('title', 'Account Profile')

@section('page-styles')
<style>
  .alert-container .alert{
    width: 448px;
    margin-bottom: 0px;
  }
</style>
@endsection
@section('header-actions')
<div class="col-auto ms-auto">
  <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
    @include('_partials.error-alert')
    @include('_partials.warning-alert')
    @include('_partials.danger-alert')
    @include('_partials.info-alert')
  </div>
</div>
@endsection
@section('content')
{{-- <div class="page-body"> --}}
  <div class="container-fluid">
    <div class="card">
      <div class="row g-0">
        <div class="col-3 d-md-block border-end">
          @include('account.partials.settings-sidemenu')
        </div>
        <form id="feedback-form" class="col d-flex flex-column" method="POST" action="{{ route('account.feedback.store') }}">
          @method('POST')
          @csrf
          <div class="card-body">
            <h2 class="mt-1" data-cy="title">Give Feedback</h2>
            <div class="d-none" id="feedback-exists">
              <h3 class="text-green font-weight-bold bg">You already submitted a feedback </h3>
              <p class="btn btn-primary" id="edit-btn" data-cy="entity-update-btn">Edit feedback</p>
            </div>
            <div class="my-3">
              <label class="form-label required">Select the platform that you want to rate.</label>
              <select name="platform" class="form-select" id="platform-select" data-cy="platform">
                <option value="0" disabled selected>-- SELECT PLATFORM --</option>
                @foreach ($platforms as $platform)
                  <option value="{{ $platform->id }}" class="" >{{ $platform->name }}</option>
                @endforeach
              </select>
            </div>
            <label class="form-label">What do you feel when using our platform.</label>
            <div class="form-selectgroup">
              <label class="form-selectgroup-item">
                <input type="radio" name="rating" value="{{ App\Models\Feedback::CRAZY }}" data-cy="rating" class="form-selectgroup-input" checked>
                <span class="form-selectgroup-label">
                  <i class="ti ti-mood-crazy-happy" style="font-size: 2.5rem"></i>
                  <div>Crazy</div>
                </span>
              </label>
              <label class="form-selectgroup-item">
                <input type="radio" name="rating" value="{{ App\Models\Feedback::HAPPY }}" data-cy="rating" class="form-selectgroup-input">
                <span class="form-selectgroup-label">
                  <i class="ti ti-mood-happy" style="font-size: 2.5rem"></i>
                  <div>Happy</div>
                </span>
              </label>
              <label class="form-selectgroup-item">
                <input type="radio" name="rating" value="{{ App\Models\Feedback::EMPTY }}" data-cy="rating" class="form-selectgroup-input">
                <span class="form-selectgroup-label">
                  <i class="ti ti-mood-empty" style="font-size: 2.5rem"></i>
                  <div>Empty</div>
                </span>
              </label>
              <label class="form-selectgroup-item">
                <input type="radio" name="rating" value="{{ App\Models\Feedback::SAD }}" data-cy="rating" class="form-selectgroup-input">
                <span class="form-selectgroup-label">
                  <i class="ti ti-mood-sad" style="font-size: 2.5rem"></i>
                  <div>Sad</div>
                </span>
              </label>
              <label class="form-selectgroup-item">
                <input type="radio" name="rating" value="{{ App\Models\Feedback::ANGRY }}" data-cy="rating" class="form-selectgroup-input">
                <span class="form-selectgroup-label">
                  <i class="ti ti-mood-angry" style="font-size: 2.5rem"></i>
                  <div>Angry</div>
                </span>
              </label>
            </div>

            <div class="my-3">
              <label class="form-label required">What are the main reason for your rating?</label>
              <textarea class="form-control" name="reason" data-bs-toggle="autosize" placeholder="Type something…" data-cy="reason"></textarea>
            </div>
            <div class="valid-feedback">
              Looks good!
            </div>
            <div class="invalid-feedback" data-cy="reason-error">
              Please enter reason
            </div>
          </div>
          <div class="card-footer bg-transparent mt-auto">
            <div class="btn-list justify-content-end">
              <button type="submit" class="btn btn-primary" data-cy="submit">
                Submit
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
<script>
  $('#platform-select').on('change', function() {
    $.get(route('feedback.fetch', this.value))
      .done(function (data) {
        $('#feedback-exists').attr('class', 'd-flex justify-content-between align-items-center')
        $('#edit-btn').attr('class', 'btn btn-primary')
        $('#feedback-form').attr('action', route('account.feedback.update', data.id));
        $('input[name=_method]').val('PUT');

        $("[name='reason']")
          .attr('disabled', true)
          .val(data.reason)
        $(`[name='rating'][value=${data.rating}]`)
          .prop('checked', true)
        $('[name="rating"]').attr('disabled', true)

        $("button[type='submit']")
          .attr('disabled', true)
          .text('Update')
      })
      .fail(function () {
        $('#feedback-exists').attr('class', 'd-none')
        $('#edit-btn').attr('class', 'btn btn-primary')
        $('#feedback-form').attr('action', route('account.feedback.store'));
        $('input[name=_method]').val('POST');

        $("[name='reason']")
          .attr('disabled', false)
          .val("")
        $(`[name='rating'][value=1]`).prop('checked', true)
        $('[name="rating"]').attr('disabled', false)

        $("button[type='submit']")
          .attr('disabled', false)
          .text('Submit')
      })
  })

  $('#edit-btn').click(function () {
    $('#edit-btn').attr('class', 'd-none')
    $("[name='reason']")
      .attr('disabled', false)
      .focus()
    $('[name="rating"]')
      .attr('disabled', false)

    $("button[type='submit']")
      .attr('disabled', false)
  })
</script>
@endsection
