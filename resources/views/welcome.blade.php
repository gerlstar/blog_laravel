<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
         <meta name="csrf-token" content="{{ csrf_token() }}" />
        <title>Laravel</title>
         <script src="https://code.jquery.com/jquery-3.5.0.min.js" ></script>


        <script src="/js/app.js"></script>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Nunito:200,600" rel="stylesheet">

        <!-- Styles -->
        <style>
            html, body {
                background-color: #fff;
                color: #636b6f;
                font-family: 'Nunito', sans-serif;
                font-weight: 200;
                height: 100vh;
                margin: 0;
            }

            .full-height {
                height: 100vh;
            }

            .flex-center {
                align-items: center;
                display: flex;
                justify-content: center;
            }

            .position-ref {
                position: relative;
            }

            .top-right {
                position: absolute;
                right: 10px;
                top: 18px;
            }

            .content {
                text-align: center;
            }

            .title {
                font-size: 84px;
            }

            .links > a {
                color: #636b6f;
                padding: 0 25px;
                font-size: 13px;
                font-weight: 600;
                letter-spacing: .1rem;
                text-decoration: none;
                text-transform: uppercase;
            }

            .m-b-md {
                margin-bottom: 30px;
            }
        </style>
    </head>
    <body>
        <div class="flex-center position-ref full-height">


            <div class="content">
                 <h2 class="panel-heading">Display all people in a city</h2>
                <select class="form-control m-bot15" name="role_id" id="cities">
                        @foreach($cities as $city)
                            <option value="{{ $city->name }}" {{ $selectedCity == $city->name ? 'selected="selected"' : '' }}>{{ $city->name }}</option>

                        @endforeach

                </select>

                <ul id="display_people"></ul>


                <div class="container panel panel-default ">
                    <h2 class="panel-heading">Search here</h2>
                    <form id="contactForm" >
                        <div class="form-group">
                            <input type="text" name="name" class="form-control" placeholder="Enter Name" id="name">
                        </div>

                       <!--  <div class="form-group">
                            <input type="text" name="email" class="form-control" placeholder="Enter Email" id="email">
                        </div>

                        <div class="form-group">
                            <input type="text" name="mobile_number" class="form-control" placeholder="Enter Mobile Number" id="mobile_number">
                        </div>

                        <div class="form-group">
                            <input type="text" name="subject" class="form-control" placeholder="Enter subject" id="subject">
                        </div>

                        <div class="form-group">
                          <textarea class="form-control" name="message" placeholder="Message" id="message"></textarea>
                        </div> -->
                        <div class="form-group">
                            <button class="btn btn-success" id="submit">Submit</button>
                        </div>
                    </form>
            </div>

                <div class="title m-b-md">
                    @yield('content')
                </div>



            </div>
        </div>



    </body>



</html>
