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

        section {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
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

        img {
            position: absolute;
    top: 130px;
    right: 150px;
    width: 120px;       /* adjust size */
    height: 120;
    border-radius: 5px;
        }


    </style>
</head>
<body>

       

        <div class="container">
            <header>
                <a href="#" class="logo">Portfolio </a>

                    <nav class="navbar">
                        <a href="/"  class="active"  >Home Page</a>
                        <a href="/About"   class="active"  >About Me</a>
                        <a href="/Gallery"  class="active"  >Gallery</a>
                    </nav>
                </header>

            <section>    
                
            <img id="img-jva" src="{{ asset('images/f1.jpg') }}" >

                <h1>Chaidy Cuizon</h1>
                <h3>Web Developer</h2>
                <p>Highly skilled and motivated web developer with years of experience in front-end development. Strong knowledge of HTML, CSS, JavaScript, and PHP, with a focus on creating responsive and user-friendly websites. Experienced in using frameworks like Laravel and Bootstrap to develop efficient and scalable web applications. Committed to writing clean, maintainable code and continuously improving technical skills through learning and real-world projects. Passionate about delivering high-quality solutions that enhance user experience.</p></p>
            </section>
            <section> 

                <h2>Skills</h2>
                <ul class="list-disc list-inside space-y-2 text-left max-w-2xl">
                <li>Responsive Web Design</li>
                <li>JavaScript Programming</li>
	            <li>PHP Programming</li>
                <li>Laravel Framework</li>
	            <li>Bootstrap Front-End Design</li>
                </ul>
            </section>

            <section> 
                <h2>CERTIFICATIONS</h2>
                <ul class="list-disc list-inside space-y-2 text-left max-w-2xl">
                <li>Certified Web Developer</li>
                <li>Front-End Web Developer Certification</li>
	            <li>JavaScript Developer Certification</li>
                <li>PHP Certification</li>
	            <li>Responsive Web Design Certification</li>
                </ul>
            </section>

            <section>
                <h2>Educational Background</h2>
                <ul class="list-disc list-inside space-y-2 text-left max-w-2xl">
                <li>Primary: Ibo Elementary School</li>
                <li>Secondary: Pusok National High School</li>
	            <li>Senior High School: University of Cebu Lapu-Lapu and Mandaue</li>
                <li>Tertiary: University of Cebu Lapu-lapu and Mandaue
	            <li>Bachelor of Science in Information Technology</li>
            </section>
        </div>
</body>
</html>