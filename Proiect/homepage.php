<?php
include 'db.php';
?>
<!DOCTYPE html>
<html>

<head> 
	<title> RythmCorner - Acasa </title>
    <link rel="stylesheet" href="CSS/header.css">
	<link rel="stylesheet" href="CSS/homepage.css">
    <script src="https://kit.fontawesome.com/2fc0e8b0f0.js" crossorigin="anonymous"></script>
</head>

<body>

    <!-- Header -->
    <header id="header_after_scroll">
		<div class="container_header_scrolled">
			<nav class="nav_header"> <!-- Butoane navigare -->
				<a href="homepage.php" class="logo"></a>
				<button class="button_categorii">☰ Toate categoriile</button>
				<div class="search_bar">
					<form>
						<i class="fas fa-search"></i>
						<input type="text" placeholder="De ce ai nevoie ?">
					</form>
				</div>

				<?php if (isset($_SESSION['user_id'])): ?>
                    <div class="button_autentificare">
                        <i class="fa-solid fa-user"></i>
                        <p><?= $_SESSION['username'] ?></p>
                    </div>
                <?php else: ?>
                    <button class="button_autentificare">
                        <i class="fa-solid fa-user"></i>
                        <p>Autentificare</p>
                    </button>
                <?php endif; ?>

			</nav>
		</div>
	</header>

    <!-- Header static -->
    <div class="container_header_static">
        <nav class="nav1">
            <a href="homepage.php" class="logo"></a>
            <div class="search_bar">
                <form>
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="De ce ai nevoie ?">
                </form>
            </div>

			<?php if (isset($_SESSION['user_id'])): ?>
                <div class="button_autentificare">
                    <i class="fa-solid fa-user"></i>
                    <p><?= $_SESSION['username'] ?></p>
                </div>
            <?php else: ?>
                <button class="button_autentificare">
                    <i class="fa-solid fa-user"></i>
                    <p>Autentificare</p>
                </button>
            <?php endif; ?>

        </nav>
		<nav class="nav2"> <!-- Butoane navigare -->
            <button class="button_categorii">☰ Toate categoriile</button>
            <div class="vl"></div>
            <dl>
                <dd><button >Chitare</button></dd>
                <dd><button >Basuri</button></dd>
                <dd><button >Tobe</button></dd>
                <dd><button >Instrumente de suflat</button></dd>
            </dl>
        </nav>
    </div>

    <!-- Panou autentificare -->
	<div id="overlay_autentificare"></div>
    <div id="panou_autentificare">
        <button id="button_inchidere_panou_autentificare">✖</button>
        <button class="button_panou_autentificare">
            <i class="fa-solid fa-user"></i> Profil
        </button>
		<button class="button_panou_autentificare">
            <i class="fa-solid fa-gear"></i> Setări
        </button>
        <button class="button_panou_autentificare">
            <i class="fa-solid fa-envelope"></i> Contact
        </button>

        <?php if (isset($_SESSION['user_id'])): ?>
        <button class="button_panou_autentificare">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </button>
        <?php endif; ?>

        <div class="login_input">

        <?php if (!isset($_SESSION['user_id'])): ?>

            <h1>Intra in contul tau</h1>

            <form class="form_login_overlay">
                <p>E-mail / Nume de utilizator *</p>
                <input type="text" name="user" required>

                <p>Parola *</p>
                <div class="cutie_parola">
                    <input type="password" name="parola" class="input_parola" required>
                    <i class="fa-regular fa-eye ochi_parola"></i>
                </div>
                
                <p class="redirectionare_inregistrare"> Nu ai cont?
                    <a href="inregistrare.php?redirect=homepage.php">Creeaza unul</a>
                </p>

                <button type="submit" class="login_submit">Autentificare</button>

                <div class="login_social">
                    <button class="social google">
                        <i class="fa-brands fa-google"></i> Google
                    </button>
                    <button class="social apple">
                        <i class="fa-brands fa-apple"></i> Apple
                    </button>
                    <button class="social facebook">
                        <i class="fa-brands fa-facebook-f"></i> Facebook
                    </button>
                </div>
            </form>

            <p class="login_error" style="color:red; display:none;">
                Date de autentificare greșite
            </p>

        <?php else: ?>

            <h1>Salut, <?= $_SESSION['username'] ?> 👋</h1>
            <p>Esti autentificat.</p>

        <?php endif; ?>

        </div>
    </div>
	
    <!-- Panou categorii -->
    <div id="overlay_categorii"></div>
    <div id="panou_categorii">
        <button id="button_inchidere_panou_categorii">✖</button>
        <h2>Categorii</h2>
        <button class="button_panou_categorii">
            <a href="http://localhost/proiect/magazin.php">Toate <span>→</span></a>
        </button>
        <button class="button_panou_categorii"> Chitare <span>→</span></button>
        <button class="button_panou_categorii"> Tobe <span>→</span></button>
        <button class="button_panou_categorii"> Instrumente de suflat <span>→</span></button>
        <button class="button_panou_categorii"> Microfoane <span>→</span></button>
        <button class="button_panou_categorii"> Casti <span>→</span></button>
        <button class="button_panou_categorii"> Lumini <span>→</span></button>
        <button class="button_panou_categorii"> Accesorii <span>→</span></button>
    </div>
	
    <div class="hl_main"></div>

    <!-- Slider -->
    <section class="slider">
    <button class="slider_button inapoi" id="slide_pre">❮</button>

    <div class="cutie_slider">
        <div class="banda_slider" id="banda_sliderID">
            <div class="slide_card">
                <img src="Imagini/Slider/slider1.jpg">
            </div>
            <div class="slide_card">
                <img src="Imagini/Slider/slider2.jpg">
            </div>
            <div class="slide_card">
                <img src="Imagini/Slider/slider3.jpg">
            </div>
            <div class="slide_card">
                <img src="Imagini/Slider/slider4.jpg">
            </div>
            <div class="slide_card">
                <img src="Imagini/Slider/slider5.jpg">
            </div> 
            <div class="slide_card">
                <img src="Imagini/Slider/slider6.jpg">
            </div>
            <div class="slide_card">
                <img src="Imagini/Slider/slider7.jpg">
            </div> 
            <div class="slide_card">
                <img src="Imagini/Slider/slider8.jpg">
            </div> 
        </div>
    </div>

    <button class="slider_button inainte" id="slide_urm">❯</button>
    </section>

    <div class="hl_main"></div>

    <div class="container"></div>

    <div class="hl_main"></div>

</div>

<!-- Scripturi -->
<script src="JS/script_cos_ajax.js"></script>
<script src="JS/script_logout_ajax.js"></script>
<script src="JS/script_login_ajax.js"></script>
<script src="JS/script_slider.js"></script>
<script src="JS/script_ochi_parola.js"></script>
<script src="JS/script_overlay_autentificare.js"></script>
<script src="JS/script_overlay_categorii.js"></script>
<script src="JS/script_header.js"></script>

</body>

</html>