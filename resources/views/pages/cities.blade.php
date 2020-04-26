@extends('layouts.default')
@section('content')
    <h2 class="panel-heading">Display all people in a city</h2>
                <select class="form-control m-bot15" name="role_id" id="cities">
                        @foreach($cities as $city)
                            <option value="{{ $city->name }}" {{ $selectedCity == $city->name ? 'selected="selected"' : '' }}>{{ $city->name }}</option>

                        @endforeach

                </select>

                <ul id="display_people"></ul>

@stop