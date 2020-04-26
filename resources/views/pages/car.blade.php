@extends('layouts.default')
@section('content')
<h2 class="panel-heading">Search for a car by license plate</h2>
<div>
	 <form name="search_car" id="car_form" method="post">
	 	@csrf
	 	@method('POST')
	  <div class="form-group">
	    <label for="license">Enter your license:</label>
	    <input type="text" class="form-control" name="license" placeholder="Enter license" id="license">
	  </div>


	  <button type="submit" class="btn btn-primary" id="submit_car">Submit</button>
	</form>
</div>
<ul id="display_owners"></ul>

@stop