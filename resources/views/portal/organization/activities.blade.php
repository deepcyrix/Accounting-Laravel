@extends('_layouts.portal')

@section('title', $organization->name. ' Activity Log')

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
@endsection

@section('content')
  <div class="container-xl">
    <div class="card">
      <div class="row g-0">
        <div class="col-3 d-md-block border-end">
          @include('portal.organization._partials.sidemenu')
        </div>
        <div class="col d-flex flex-column">
          <div class="card-body">
            <h2 class="mt-1 mb-4">Activity Log</h2>
						<div class="px-3 mb-3">
	            <ul class="list list-timeline mb-4">
	            	@foreach($activities as $log)
	            		@if($log->subject)
			            	@switch($log->group)
			            		@case('inflows')
				            		<li>
					                <div class="list-timeline-icon timeline-border-green list-custom-icon-size">
					                  <i class="ti ti-file-dollar icon"></i>
					                </div>
					                <div class="list-timeline-content">
					                  <div class="list-timeline-time"> {{ date('M d, Y', strtotime($log->created_at)) }} <span class="text-muted">{{ date('H:i A', strtotime($log->created_at)) }}</span></div>
									  
                                        {{-- <a target="_blank" href="{{ '/'.userSide().$log->properties['link'] ??  route(userSide(). '.' . underscoreToDash($log->log_name). '.show', vaultin($log->subject->code)) }}">
                                            {{ getDocPrefix($log->subject) }}{{ $log->subject->code }}
                                        </a> amounting to <strong>{{ monefy($log->subject->amount) }}</strong> has been {{ $log->description }} by <strong>{{ $log->causer->full_name }}</strong>.</p> --}}
					                  @if(Route::has(userSide(). '.' . underscoreToDash($log->log_name). '.show'))
										@php
											if($log->subject->category == 'service'){
												$name = 'job_orders';
											}
											else{
												$name = $log->log_name;
											}
										@endphp
                                      <p class="list-timeline-title"> {{ snakeToWords(singularize($name)) }} {{ $log->description }}</p>
					                  <p class="text-muted">
                                     	<a target="_blank" href="{{ route(userSide(). '.' . underscoreToDash($name). '.show', vaultin($log->subject->code)) }}">
                                            {{ getDocPrefix($log->subject) }}{{ $log->subject->code }}
                                        </a> amounting to <strong>{{ monefy($log->subject->amount) }}</strong> has been {{ $log->description }} by <strong>{{ $log->causer->full_name }}</strong>.
									  </p>
                                      @else
                                      <p class="list-timeline-title"> {{ snakeToWords(singularize($log->subject->category)) .' '. $log->log_name }} {{ $log->description }}</p>
                                      <p class="text-muted"><a target="_blank" href="{{ route(userSide(). '.' . $log->subject->category .'-'. $log->log_name .'.show', vaultin($log->subject->code)) }}">{{ getDocPrefix($log->subject) }}{{ $log->subject->code }}</a> amounting to <strong>{{ monefy($log->subject->total) }}</strong> has been {{ $log->description }} by <strong>{{ $log->causer->full_name }}</strong>.</p>
                                    @endif
                                    </div>
					              </li>
			            			@break
			            		@case('outflows')
				            		<li>
					                <div class="list-timeline-icon timeline-border-red list-custom-icon-size">
					                  <i class="ti ti-cash icon"></i>
					                </div>
					                <div class="list-timeline-content">
					                  <div class="list-timeline-time"> {{ date('M d, Y', strtotime($log->created_at)) }} <span class="text-muted">{{ date('H:i A', strtotime($log->created_at)) }}</span></div>
					                  <p class="list-timeline-title"> {{ snakeToWords(singularize($log->log_name)) }} {{ $log->description }}</p>
					                  <p class="text-muted"><a target="_blank" href="{{ route(userSide(). '.' . underscoreToDash($log->log_name). '.show', vaultin($log->subject->code)) }}">{{ getDocPrefix($log->subject) }}{{ $log->subject->code }}</a> has been {{ $log->description }} by <strong>{{ $log->causer->full_name }}</strong>.</p>
					                </div>
					              </li>
			            			@break
								@case('banks')
				            		<li>
									<div class="list-timeline-icon timeline-border-blue list-custom-icon-size">
										<i class="ti ti-building-bank icon"></i>
									</div>
					                <div class="list-timeline-content">
					                  <div class="list-timeline-time"> {{ date('M d, Y', strtotime($log->created_at)) }} <span class="text-muted">{{ date('H:i A', strtotime($log->created_at)) }}</span></div>
					                  <p class="list-timeline-title"> {{ snakeToWords(singularize($log->log_name)) }} {{ $log->description }}</p>
					                  <p class="text-muted"><a target="_blank" href="{{ route(userSide(). '.' . underscoreToDash($log->log_name). '.index',['search' => $log->subject->code ?? '']) }}">{{ getDocPrefix($log->subject) }}{{ $log->subject->code }}</a> has been {{ $log->description }} by <strong>{{ $log->causer->full_name }}</strong>.</p>
					                </div>
					              </li>
			            		@break
								@case('funds')
				            		<li>
									<div class="list-timeline-icon timeline-border-cyan list-custom-icon-size">
										<i class="ti ti-coins icon"></i>
									</div>
					                <div class="list-timeline-content">
					                  <div class="list-timeline-time"> {{ date('M d, Y', strtotime($log->created_at)) }} <span class="text-muted">{{ date('H:i A', strtotime($log->created_at)) }}</span></div>
					                  <p class="list-timeline-title"> {{ snakeToWords(singularize($log->log_name)) }} {{ $log->description }}</p>
					                  <p class="text-muted"><a target="_blank" href="{{ route(userSide(). '.' . underscoreToDash($log->log_name). '.index',['search' => $log->subject->code ?? '']) }}">{{ getDocPrefix($log->subject) }}{{ $log->subject->code }}</a> has been {{ $log->description }} by <strong>{{ $log->causer->full_name }}</strong>.</p>
					                </div>
					              </li>
			            		@break
			            	@endswitch
		            	@else
		            	@endif
	              @endforeach
	              <li>
	                <div class="list-timeline-icon timeline-border-red list-custom-icon-size">
	                  <i class="ti ti-cash icon"></i>
	                </div>
	                <div class="list-timeline-content">
	                  <div class="list-timeline-time">Jan 28, 2022 <span class="text-muted">12:04pm</span></div>
	                  <p class="list-timeline-title">Payment Request Created</p>
	                  <p class="text-muted"><a href="#">PRF#000001</a> has been been created amounting to <strong>100.00</strong>.</p>
	                </div>
	              </li>
	              <li>
	                <div class="list-timeline-icon timeline-border-blue list-custom-icon-size">
	                  <i class="ti ti-building-bank icon"></i>
	                </div>
	                <div class="list-timeline-content">
	                  <div class="list-timeline-time">Jan 28, 2022 <span class="text-muted">12:04pm</span></div>
	                  <p class="list-timeline-title">New Bank Transaction Added</p>
	                  <p class="text-muted"><a href="#">AUBPHP000001</a> has been been added <strong>100.00</strong>.</p>
	                </div>
	              </li>
	              <li>
	                <div class="list-timeline-icon timeline-border-cyan list-custom-icon-size">
	                  <i class="ti ti-coins icon"></i>
	                </div>
	                <div class="list-timeline-content">
	                  <div class="list-timeline-time">Jan 28, 2022 <span class="text-muted">12:04pm</span></div>
	                  <p class="list-timeline-title">New Fund Account Added</p>
	                  <p class="text-muted"><a href="#">Revolving Fund</a> has been been added</p>
	                </div>
	              </li>
	              <li>
	                <div class="list-timeline-icon timeline-border-facebook list-custom-icon-size">
	                  <i class="ti ti-clipboard-data icon"></i>
	                </div>
	                <div class="list-timeline-content">
	                  <div class="list-timeline-time">Jan 28, 2022 <span class="text-muted">12:04pm</span></div>
	                  <p class="list-timeline-title">New Report Generated</p>
	                  <p class="text-muted"><a href="#">AUBPHP000001</a> has been been added <strong>100.00</strong>.</p>
	                </div>
	              </li>
	              <li>
	                <div class="list-timeline-icon timeline-border-yellow list-custom-icon-size">
	                  <i class="ti ti-settings icon"></i>
	                </div>
	                <div class="list-timeline-content">
	                  <div class="list-timeline-time">Jan 28, 2022 <span class="text-muted">12:04pm</span></div>
	                  <p class="list-timeline-title">Billing Invoice Information Updated</p>
	                  <p class="text-muted"><a href="#">AUBPHP000001</a> has been been added <strong>100.00</strong>.</p>
	                </div>
	              </li>
	              <li>
	                <div class="list-timeline-icon timeline-border-default list-custom-icon-size">
	                  <i class="ti ti-user icon"></i>
	                </div>
	                <div class="list-timeline-content">
	                  <div class="list-timeline-time">Jan 28, 2022 <span class="text-muted">12:04pm</span></div>
	                  <p class="list-timeline-title">New User Added</p>
	                  <p class="text-muted"><a href="#">AUBPHP000001</a> has been been added <strong>100.00</strong>.</p>
	                </div>
	              </li>
	            </ul>
	            <div class="btn-list justify-content-center mb-3">
	              <a href="#" class="btn btn-outline-primary px-4">
	                See More
	              </a>
	            </div>
	          </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection