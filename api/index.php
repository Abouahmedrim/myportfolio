<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Abouahmed Rim — Portfolio</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet"/>
    <style>
        :root {
            --bg-main: #fcfcfc;
            --bg-card: #ffffff;
            --text-main: #111111;
            --text-muted: #666666;
            --accent-color: #222222;
            --border-color: #eaeaea;
            --border-hover: #111111;
        }
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }
        html{
            scroll-behavior:smooth;
        }
        body{
            font-family:'Poppins',sans-serif;
            background-color:var(--bg-main);
            color:var(--text-main);
            line-height:1.7;
            -webkit-font-smoothing: antialiased;
        }
        nav{
            position:fixed;
            top:0;
            width:100%;
            height:80px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            padding:0 10vw;
            background:rgba(252,252,252,0.85);
            backdrop-filter:blur(12px);
            -webkit-backdrop-filter:blur(12px);
            z-index:1000;
            border-bottom:1px solid var(--border-color);
        }
        .logo{
            font-family:'Playfair Display',serif;
            font-size:20px;
            color:var(--text-main);
            text-decoration:none;
            font-weight:600;
            letter-spacing: 0.5px;
        }
        .nav-links{
            display:flex;
            list-style:none;
            gap:40px;
        }
        .nav-links a{
            text-decoration:none;
            color:var(--text-muted);
            font-size:13px;
            font-weight:500;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: color 0.3s ease;
        }
        .nav-links a:hover{
            color:var(--text-main);
        }
        #home{
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:120px 10vw 80px 10vw;
        }
        .hero-container{
            max-width:800px;
            width:100%;
            text-align:center;
        }
        .hero-content h1{
            font-family:'Playfair Display',serif;
            font-size:4.2rem;
            font-weight: 400;
            color:var(--text-main);
            margin-bottom:25px;
            line-height:1.1;
        }
        .hero-content p{
            font-size:1.15rem;
            font-weight: 300;
            color:var(--text-muted);
            margin-bottom:40px;
            max-width:600px;
            margin-left: auto;
            margin-right: auto;
        }
        .btn-contact{
            padding:14px 40px;
            background-color:var(--text-main);
            color:white;
            text-decoration:none;
            border-radius:0px; /* Design éditorial minimaliste */
            font-size: 13px;
            font-weight:500;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            display:inline-block;
        }
        .btn-contact:hover{
            background-color:var(--text-muted);
            transform:translateY(-2px);
        }
        #projects{
            padding:120px 10vw;
            background:white;
            border-top:1px solid var(--border-color);
        }
        .section-title{
            text-align:center;
            font-family:'Playfair Display',serif;
            font-size:2.8rem;
            font-weight: 400;
            color:var(--text-main);
            margin-bottom:80px;
        }
        .projects-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
            gap:40px;
        }
        .project-card{
            background:white;
            border: 1px solid var(--border-color);
            padding:40px;
            text-align:left;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .project-card:hover{
            border-color: var(--border-hover);
            transform:translateY(-5px);
            box-shadow:0 20px 40px rgba(0,0,0,0.02);
        }
        .project-card h3{
            margin-bottom:15px;
            font-family:'Playfair Display',serif;
            font-size: 1.6rem;
            font-weight: 400;
            color:var(--text-main);
        }
        .project-card p{
            font-size:0.95rem;
            color:var(--text-muted);
            margin-bottom:30px;
            font-weight: 300;
        }
        .project-links{
            display:flex;
            flex-wrap:wrap;
            justify-content:flex-start;
            gap:12px;
            margin-top: auto;
        }
        .project-links a{
            font-size:12px;
            text-decoration:none;
            color:var(--text-main);
            font-weight:500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding:8px 18px;
            border:1px solid var(--border-color);
            transition: all 0.3s ease;
        }
        .project-links a:hover{
            border-color: var(--text-main);
            background: var(--text-main);
            color:white;
        }
        #about{
            padding:120px 10vw;
            text-align:center;
            background: var(--bg-main);
            border-top:1px solid var(--border-color);
        }
        .about-text{
            max-width:700px;
            margin:0 auto;
            font-size: 1.1rem;
            font-weight: 300;
            color:var(--text-muted);
            line-height: 1.8;
        }
        footer{
            padding:60px 40px;
            text-align:center;
            background:white;
            border-top:1px solid var(--border-color);
            color:var(--text-muted);
            font-size:13px;
            letter-spacing: 0.5px;
        }
        .reveal{
            opacity:0;
            transform:translateY(20px);
            transition:all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .reveal.active{
            opacity:1;
            transform:translateY(0);
        }
        @media(max-width:768px){
            nav {
                padding: 0 5vw;
                height: 70px;
            }
            .nav-links {
                gap: 20px;
            }
            .hero-content h1{
                font-size:2.8rem;
            }
            #projects, #about {
                padding: 80px 5vw;
            }
        }
    </style>
</head>
<body>

<nav>
    <a href="#" class="logo">ABOUAHMED RIM</a>
    <ul class="nav-links">
        <li><a href="#home">Accueil</a></li>
        <li><a href="#projects">Projets</a></li>
        <li><a href="#about">À propos</a></li>
    </ul>
</nav>

<section id="home">
    <div class="hero-container">
        <div class="hero-content">
            <h1>Abouahmed Rim</h1>
            <p>
                Développeuse web passionnée par le design épuré
                et les expériences utilisateur élégantes.
            </p>
            <a href="#about" class="btn-contact">
                Me contacter
            </a>
        </div>
    </div>
</section>

<section id="projects">
    <h2 class="section-title reveal">
        Mes Ateliers
    </h2>
    <div class="projects-grid">
<?php
$ateliers = [
    [
        "title"=>"Atelier1",
        "desc"=>"",
        "links"=>[
            ["code"=>"exercice1.php","pdf"=>"Rapport ex1.pdf"],
            ["code"=>"exercice2.php","pdf"=>"Rapport ex2.pdf"],
            ["code"=>"td1.php","pdf"=>"Rapport td1.pdf"],
            ["code"=>"td2.php","pdf"=>"Rapport td2.pdf"],
            ["code"=>"td3.php","pdf"=>"Rapport td3.pdf"],
            ["code"=>"td4.php","pdf"=>"Rapport td4.pdf"],
            ["code"=>"td5.php","pdf"=>"Rapport td5.pdf"],
            ["code"=>"td6.php","pdf"=>"Rapport td6.pdf"],
            ["code"=>"td7.php","pdf"=>"Rapport td7.pdf"],
            ["code"=>"td8.php","pdf"=>"Rapport td8.pdf"],
            ["code"=>"td9.php","pdf"=>"Rapport td9.pdf"],
            ["code"=>"td10.php","pdf"=>"Rapport td10 .pdf"],
            ["code"=>"td11.php","pdf"=>"Rapport td11.pdf"],
            ["code"=>"td12.php","pdf"=>"Rapport td12.pdf"],
            ["code"=>"td13.php","pdf"=>"Rapport td13.pdf"]
        ]
    ],
    [
        "title"=>"Atelier 2",
        "desc"=>"",
        "links"=>[
        ["code"=>"exercice3.php","pdf"=>"Rapport ex3.pdf"],
        ["code"=>"exercice4.php","pdf"=>"Rapport ex4.pdf"],
        ]
    
    ],
    [
        "title"=>"Atelier 3",
        "desc"=>"",
        "links"=>[
        ["code"=>"exercice5.php","pdf"=>"Rapport ex5.pdf"],
        ["code"=>"exercice6.php","pdf"=>"Rapport ex6.pdf"],
        ]
    ],
    [
        "title"=>"Atelier 4",
        "desc"=>"",
        "code"=>"https://github.com/Abouahmedrim/atelier4.git",
        "pdf"=>"Rapport ex5.pdf"
    ],
    [
        "title"=>"Atelier 5",
        "desc"=>"",
        "code"=>"https://github.com/Abouahmedrim/atelier5.git",
        "pdf"=>"Rapport ex6.pdf"
    ],
    [
        "title"=>"Atelier 6",
        "desc"=>"",
        "code"=>"exercice7.php",
        "pdf"=>"Rapport ex7.pdf"
    ],
    [
        "title"=>"Atelier 7",
        "desc"=>"",
          "code"=>"https://github.com/Abouahmedrim/atelier7.git",
        "code"=>"exercice8.php",
        "pdf"=>"Rapport ex8.pdf"
    ],
    [
        "title"=>"Monprojet",
        "desc"=>"Développement d'une boutique de luxe (luxewatch).",
        "code"=>"https://rimproject-git-main-rim-php-project.vercel.app/",
        "pdf"=>"monprojet.pdf"
    ],
    [
        "title"=>"Atelier 9",
        "desc"=>"",
        "code"=>"https://github.com/Abouahmedrim/atelier9.git",
        "code"=>"exercice10.php",
        "pdf"=>"Rapport ex10.pdf"
    ],
    [
        "title"=>"Atelier 10",
        "desc"=>"",
        "code"=>"https://github.com/Abouahmedrim/atelier10.git",
        "code"=>"exercice11.php",
        "pdf"=>"Rapport ex11.pdf"
    ],
    [
        "title"=>"Atelier 11",
        "desc"=>"",
        "code"=>"atelier11.php",
        "pdf"=>"atelier11.pdf"
    ]
];

foreach($ateliers as $at){
?>
        <div class="project-card reveal">
            <h3><?php echo $at['title']; ?></h3>
            <p><?php echo $at['desc']; ?></p>
            <div class="project-links">
<?php
if(isset($at['links'])){
    foreach($at['links'] as $index => $link){
?>
        <a href="<?php echo $link['code']; ?>" target="_blank">
            Source Code <?php echo $index + 1; ?>
        </a>
        <a href="<?php echo $link['pdf']; ?>" target="_blank">
            PDF <?php echo $index + 1; ?>
        </a>
<?php
    }
}else{
?>
        <a href="<?php echo $at['code']; ?>" target="_blank">
            Source Code
        </a>
        <a href="<?php echo $at['pdf']; ?>" target="_blank">
            PDF
        </a>
<?php
}
?>
            </div>
        </div>
<?php
}
?>
    </div>
</section>

<section id="about" class="reveal">
    <h2 class="section-title">
        À propos
    </h2>
    <div class="about-text">
        <p>
            Étudiante passionnée par le monde digital,
            je m'efforce de créer des solutions web qui
            allient performance technique et esthétique raffinée.
            Spécialisée en PHP et technologies Front-end.
        </p>
    </div>
</section>

<footer>
    <p>
        &copy; <?php echo date("Y"); ?>
       ABOUAHMED RIM — Créé avec passion
    </p>
</footer>

<script>
function reveal(){
    var reveals = document.querySelectorAll(".reveal");
    for(var i = 0; i < reveals.length; i++){
        var windowHeight = window.innerHeight;
        var elementTop = reveals[i].getBoundingClientRect().top;
        var elementVisible = 150;
        if(elementTop < windowHeight - elementVisible){
            reveals[i].classList.add("active");
        }
    }
}
window.addEventListener("scroll", reveal);
reveal();
</script>
</body>
</html>