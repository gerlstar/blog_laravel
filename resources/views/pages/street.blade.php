@extends('layouts.default')
@section('content')

<div class="row">
    <div class="col">

        <h2>Display all cars in a street</h2>
        <div>
            <form name="search_cars" id="search_cars" method="post">
                @csrf @method('POST')
                <select class="form-control m-bot15" name="street" id="streets">
                    @foreach($streets as $street)
                    <option value="{{ $street->name }}" {{ $selectedStreet== $street->name ? 'selected="selected"' : '' }}>{{ $street->name }}</option>

                    @endforeach

                </select>
            </form>
        </div>

        <ul id="car_results"></ul>

    </div>
</div>
@stop