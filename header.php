<!DOCTYPE html>
<html lang="hi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Smart Manch - Interactive Education, Simulations & Board Papers</title>
    <meta name="description" content="Smart Manch: राजस्थान के स्कूली बच्चों (कक्षा 1-12) के लिए इंटरैक्टिव सिमुलेशन, क्विज, मैप्स और बोर्ड परीक्षा की तैयारी का सर्वश्रेष्ठ मंच। रोहिताश कुमार भड़िया द्वारा निर्मित।">
    
    <meta name="keywords" content="Smart Manch, smartmanch.in, Rohitash Bharia, Interactive Educational Simulations, Class 8 Board Exam Papers, Rajasthan Board Study Material, RBSE Model Papers 2026, SCERT Udaipur, SIQE Rajasthan, Education Portal Rajasthan, Online Quiz for Kids, Science Simulations in Hindi, ICT Lab Content, Teachers Teaching Material, GSSS Sainipura, Biology Simulations, Math Games for Kids">
    
    <meta name="author" content="Rohitash Kumar Bharia">

    <meta property="og:title" content="Smart Manch - शिक्षा विभाग, राजस्थान">
    <meta property="og:description" content="बच्चों के लिए इंटरैक्टिव सिमुलेशन, क्विज और स्टडी मटेरियल। अभी विजिट करें!">
    <meta property="og:image" content="https://smartmanch.in/logo.png"> 
    <meta property="og:url" content="https://smartmanch.in">
    <meta property="og:type" content="website">

    <script async src="https://www.googletagmanager.com/gtag/js?id=G-0HTCJBM6H3"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-0HTCJBM6H3');
    </script>

    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;800&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #FF6B6B;
            --primary-dark: #EE5253;
            --secondary: #4ECDC4;
            --accent: #FFE66D;
            --dark: #2D3436;
            --light: #F7F9FC;
            --white: #ffffff;
            --header-bg: #2d3436;
            --shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f3f5;
            color: var(--dark);
            /* यहाँ padding-top की अब ज़रुरत नहीं क्योंकि हमने sticky कर दिया है */
        }

        /* --- मुख्य सुधार यहाँ है --- */
        header {
            background: var(--dark);
            color: white;
            padding: 0 2%;
            position: sticky; /* fixed की जगह sticky किया ताकि कंटेंट इसके पीछे न छुपे */
            top: 0;
            left: 0;
            width: 100%;
            height: 70px;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: white;
            min-width: 180px;
        }

        .logo {
            width: 45px;
            height: 45px;
            background: white;
            border-radius: 50%;
            padding: 2px;
            border: 2px solid var(--primary);
        }

        .brand-name h1 {
            font-family: 'Baloo 2', cursive;
            font-size: 1.4rem;
            margin: 0;
            line-height: 1;
            color: var(--primary);
        }
        .brand-name p {
            font-size: 0.7rem;
            margin: 0;
            opacity: 0.8;
            letter-spacing: 0.5px;
        }

        .nav-links {
            display: flex;
            gap: 5px; 
            overflow-x: auto; 
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 8px 12px;
            font-size: 0.85rem;
            font-weight: 500;
            border-radius: 20px;
            transition: 0.3s ease;
            white-space: nowrap;
        }

        .nav-links a:hover {
            background: var(--primary);
            transform: translateY(-2px);
        }

        .menu-toggle {
            display: none;
            flex-direction: column;
            cursor: pointer;
            gap: 5px;
        }
        .bar {
            width: 25px;
            height: 3px;
            background-color: white;
            border-radius: 2px;
            transition: 0.3s;
        }

        @media screen and (max-width: 900px) {
            .menu-toggle { display: flex; }
            .nav-links { 
                display: none; 
                flex-direction: column; 
                width: 100%; 
                position: absolute; 
                top: 70px; 
                left: 0; 
                background: #2D3436; 
                padding: 20px 0; 
            }
            .nav-links.active { display: flex; }
            .nav-links a { text-align: center; padding: 15px; width: 100%; border-radius: 0; }
        }
    </style>
</head>
<body>

    <header>
        <a href="index.php" class="logo-container">
            <img src="logo.png" alt="Smart Manch" class="logo">
            <div class="brand-name">
                <h1>स्मार्ट मंच</h1>
                <p>शिक्षा विभाग, राजस्थान</p>
            </div>
        </a>

        <div class="menu-toggle" id="mobile-menu">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </div>

        <nav class="nav-links" id="nav-links">
            <a href="index.php#kids">🧸 Kids</a>
            <a href="index.php#secondary">🔬 9-10</a>
            <a href="index.php#senior">🎓 11-12</a>
            <a href="index.php#maps">🌍 Maps</a>
            <a href="index.php#about">ℹ️ About Us</a>
            <a href="index.php#acknowledge">🙏 Credits</a>
            <a href="index.php#contact">📞 Contact</a>
        </nav>
    </header>