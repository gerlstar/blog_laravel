@extends('layouts.default')
@section('content')

<div class="row">
    <div class="col">
        <h2 class="panel-heading">Search house by persons name</h2>

        <form name="search_house" id="search_house" method="post">
            @csrf @method('POST')
            <div class="form-group">
                <label for="name">Enter a persons name:</label>
                <input type="text" class="form-control" name="name" placeholder="Enter name" id="name">
            </div>

            <button type="submit" class="btn btn-primary" id="submit">Submit</button>
        </form>

        <div id="results"></div>
    </div>
</div>
@stop