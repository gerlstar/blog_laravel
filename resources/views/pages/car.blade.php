@extends('layouts.default')
@section('content')

<div class="row">
    <div class="col">
        <h2>Search for a car by license plate</h2>
        <form name="search_car" id="car_form" method="post">
            @csrf @method('POST')
            <div class="form-group">
                <label for="license">Enter your license:</label>
                <input type="text" class="form-control" name="license" placeholder="Enter license" id="license">
            </div>

            <button type="submit" class="btn btn-primary" id="submit_car">Submit</button>
        </form>

        <ul id="display_owners"></ul>
    </div>
</div>
@stop