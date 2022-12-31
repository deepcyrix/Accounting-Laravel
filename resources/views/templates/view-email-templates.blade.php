@extends('_layouts.deep')

@section('title', 'Email Templates')

@section('page-styles')

@endsection

@section('content')

<div class="row row-cards">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Email Templates</h3>
          </div>
          <div class="card-body">
            <div class="col-12 col-xl-2 mb-3 font-weight-semibold">Email Variation 1</div>
              <div class="hr-text hr-text-left text-primary"> Account Emails </div>

              <div class="row g-2 align-items-center mb-n3">

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{ route('invitation-email-1') }}" class="btn w-100">
                    Invitation
                  </a>
                </div>

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{ route('welcome-email-1') }}" class="btn w-100">
                    Welcome
                  </a>
                </div>

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{ route('verify-email-1') }}" class="btn w-100">
                    Verify
                  </a>
                </div>

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{ route('reset-password-email-1') }}" class="btn w-100">
                    Reset Password
                  </a>
                </div>

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{route('onboarding-completion-1')}}" class="btn w-100">
                    Onboarding Completion
                  </a>
                </div>

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{  route('special-announcement-1') }}" class="btn w-100">
                    Special Announcement
                  </a>
                </div>

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{ route('birthday-email-1') }}" class="btn w-100">
                    Birthday
                  </a>
                </div>

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{ route('new-company-user-1') }}" class="btn w-100">
                    New Company User (Client)
                  </a>
                </div>

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{ route('new-contact-number-1') }}" class="btn w-100">
                    New Contact Number
                  </a>
                </div>

              </div>

              <div class="hr-text hr-text-left text-primary"> Query Emails </div>

              <div class="row g-2 align-items-center mb-n3">

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{route('new-query-email-1')}}" class="btn w-100">
                    New Query
                  </a>
                </div>

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{route('replied-email-1')}}" class="btn w-100">
                    Replied
                  </a>
                </div>

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{route('resolved-email-1')}}" class="btn w-100">
                    Resolved
                  </a>
                </div>

              </div>
          </div>

          <div class="card-body">
            <div class="col-12 col-xl-2 mb-3 font-weight-semibold">Email Variation 2</div>
              <div class="hr-text hr-text-left text-primary"> Account Emails </div>

              <div class="row g-2 align-items-center mb-n3">

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{ route('invitation-email') }}" class="btn w-100">
                    Invitation
                  </a>
                </div>

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{ route('welcome-email') }}" class="btn w-100">
                    Welcome
                  </a>
                </div>

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{ route('verify-email') }}" class="btn w-100">
                    Verify
                  </a>
                </div>

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{ route('reset-password-email') }}" class="btn w-100">
                    Reset Password
                  </a>
                </div>

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{route('onboarding-completion-email')}}" class="btn w-100">
                    Onboarding Completion
                  </a>
                </div>

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{  route('special-announcement-email') }}" class="btn w-100">
                    Special Announcement
                  </a>
                </div>

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{ route('birthday-email') }}" class="btn w-100">
                    Birthday
                  </a>
                </div>

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{ route('new-company-user-email') }}" class="btn w-100">
                    New Company User (Client)
                  </a>
                </div>

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{ route('new-contact-number-email') }}" class="btn w-100">
                    New Contact Number
                  </a>
                </div>

              </div>

              <div class="hr-text hr-text-left text-primary"> Query Emails </div>

              <div class="row g-2 align-items-center mb-n3">

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{route('new-query-email')}}" class="btn w-100">
                    New Query
                  </a>
                </div>

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{route('replied-query-email')}}" class="btn w-100">
                    Replied
                  </a>
                </div>

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{route('resolved-query-email')}}" class="btn w-100">
                    Resolved
                  </a>
                </div>

              </div>
          </div>

          <div class="card-body">
            <div class="col-12 col-xl-2 mb-3 font-weight-semibold">Email Variation 3</div>
              <div class="hr-text hr-text-left text-primary"> Account Emails </div>

              <div class="row g-2 align-items-center mb-n3">

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{ route('invitation-email-3') }}" class="btn w-100">
                    Invitation-3
                  </a>
                </div>

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{ route('welcome-email-3') }}" class="btn w-100">
                    Welcome-3
                  </a>
                </div>

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{ route('verify-email-3') }}" class="btn w-100">
                    Verify-3
                  </a>
                </div>

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{ route('reset-password-email-3') }}" class="btn w-100">
                    Reset Password-3
                  </a>
                </div>

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{route('onboarding-completion-3')}}" class="btn w-100">
                    Onboarding Completion
                  </a>
                </div>

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{  route('special-announcement-3') }}" class="btn w-100">
                    Special Announcement
                  </a>
                </div>

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{ route('birthday-3') }}" class="btn w-100">
                    Birthday-3
                  </a>
                </div>

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{ route('new-company-user-3') }}" class="btn w-100">
                    New Company User-3 (Client)
                  </a>
                </div>

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{ route('new-contact-number-3') }}" class="btn w-100">
                    New Contact Number-3
                  </a>
                </div>

              </div>

              <div class="hr-text hr-text-left text-primary"> Query Emails </div>

              <div class="row g-2 align-items-center mb-n3">

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{route('new-query-3')}}" class="btn w-100">
                    New Query
                  </a>
                </div>

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{route('replied-3')}}" class="btn w-100">
                    Replied
                  </a>
                </div>

                <div class="col-6 col-sm-4 col-md-2 col-xl-auto mb-3">
                  <a href="{{route('resolved-3')}}" class="btn w-100">
                    Resolved
                  </a>
                </div>

              </div>
          </div>
          
        </div>
      </div>
    </div>

@endsection

@section('vendor-scripts')

@endsection
