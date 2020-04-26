@extends('layouts.default')
@section('content')
<div class="row">
	<div class="col">
		<h2 class="panel-heading">Display all people in a city</h2>
		<form name="search_people" id="search_people" method="post" >
			@csrf
			@method('POST')
			<select class="form-control m-bot15" name="city" id="cities">
			    @foreach($cities as $city)
			    <option value="{{ $city->name }}" {{ $selectedCity== $city->name ? 'selected="selected"' : '' }}>{{ $city->name }}</option>

			    @endforeach

			</select>
		</form>

		<h2>Results</h2>
		<ul id="display_people"></ul>
	</div>
</div>
@stop