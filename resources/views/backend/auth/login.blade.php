@extends('backend.layouts.app')

@section('content')

<!-- Header -->
<div class="text-center mb-5">
	<p class="mb-3">
		<i class="fa fa-2x fa-circle-notch text-primary-light"></i>
	</p>
	<h1 class="font-w700 mb-2">
		Sign In
	</h1>
</div>
<!-- END Header -->

@if(Session::has('msg'))
	<small class="alert" style="text-align:center; display:block;color:{{Session::get('msgcolor')}};background: white;margin: 0;font-size: 16px;font-weight: 600;border: 1px solid #fe5002;	padding: 10px 25px;margin-top: 15px;">  {{Session::get('msg')}} </small>
@endif
<!-- Sign In Form -->
<!-- jQuery Validation (.js-validation-signin class is initialized in js/pages/op_auth_signin.min.js which was auto compiled from _js/pages/op_auth_signin.js) -->
<!-- For more info and examples you can check out https://github.com/jzaefferer/jquery-validation -->
<div class="row no-gutters justify-content-center">
	<div class="col-sm-8 col-xl-4">
		<form method="POST" action="{{ url('/signin') }}">
            @csrf
			<div class="form-group">
				<input name="strEmail" id="strEmail" class="form-control form-control-lg form-control-alt py-4 @error('strEmail') is-invalid @enderror" placeholder="{{ __('E-Mail Address') }}" type="email" required=""   value="{{ old('strEmail') }}" autofocus>
				@error('strEmail')
				    <div class="alert alert-danger">{{ $message }}</div>
				@enderror
			</div>
			<div class="form-group">
				<input name="strPassword" id="strPassword"  class="form-control form-control-lg form-control-alt py-4 @error('strPassword') is-invalid @enderror" placeholder="{{ __('Password') }}" type="password" required=""  >
				@error('strPassword')
				    <div class="alert alert-danger">{{ $message }}</div>
				@enderror
			</div>
			<div class="form-group d-flex justify-content-between align-items-center">
				<div>
					<button type="submit" class="btn btn-lg btn-alt-primary">
						<i class="fa fa-fw fa-sign-in-alt mr-1 opacity-50"></i> {{ __('Sign In') }}
					</button>
				</div>
			</div>
		</form>
	</div>
</div>
<!-- END Sign In Form -->
@endsection
