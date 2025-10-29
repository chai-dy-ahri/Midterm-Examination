<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>About Me</title>

    <style>
            body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            margin-bottom: 100px;
        }

        header {
            background-color: #333;
            position: relative;
            max-width: 800%;
            padding: 25px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        

        div
            {
                 max-width: 800px;
                margin: 20px auto;
                padding: 20px;
                background-color: #fff;
                border-radius: 8px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                position: relative;
            }

        img {
            width: 400px;
            height: auto;
            margin-top: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            
        }

        #img-jva{
            width: 500px;
            height: auto;
            margin-top: 30px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            margin: 50px;
        }
        #img-jva-pic{
            width: 1000px;
            height: auto;
            margin-top: 30px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            margin: 50px;
        }
        .img-container{
            font-family: Arial, sans-serif;
            text-align: center;
            
        }

        .logo {
            font-size: 25px;
            color: #fff;
            text-decoration: none;
            font-weight: 600;
        }

        .navbar a {
            font-size: 15px;
            color: #fff;
            text-decoration: none;
            margin-left: 25px;
        }

    </style>
</head>
<body>

        <div class="container">
            <header>
                <a href="#" class="logo">Pictures </a>

                    <nav class="navbar">
                        <a href="/"  class="active"  >Home Page</a>
                        <a href="/About"   class="active"  >About Me</a>
                        <a href="/Gallery"  class="active"  >Gallery</a>
                    </nav>
                </header>
        </div>
        
        <div class="img-container">
    <img id="img-jva" src="{{ asset('images/f1.jpg') }}" >
    </div>
<div class="img-container">
    <img id="img-jva" src="{{ asset('images/f2.jpg') }}">
</div>
<div class="img-container">
    <img id="img-jva" src="{{ asset('images/f3.jpg') }}">
</div>
<div class="img-container">
    <img id="img-jva" src="{{ asset('images/f4.jpg') }}">
</div>
<div class="img-container">
    <img id="img-jva" src="{{ asset('images/f5.jpg') }}">
</div>
<div class="img-container">
    <img id="img-jva" src="{{ asset('images/f6.jpg') }}">
</div>
<div class="img-container">
    <img id="img-jva" src="{{ asset('images/f7.jpg') }}">
</div>
<div class="img-container">
    <img id="img-jva" src="{{ asset('images/f8.jpg') }}">
</div>
<div class="img-container">
    <img id="img-jva" src="{{ asset('images/f9.jpg') }}">
</div>
<div class="img-container">
    <img id="img-jva" src="{{ asset('images/f10.jpg') }}">
</div>


        </div>
</body>
</html>