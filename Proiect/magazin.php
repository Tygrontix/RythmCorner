<?php
include 'db.php';

$wishlist_ids = [];
$cos_count = 0;

if (isset($_SESSION['user_id'])) {
    $uid = (int)$_SESSION['user_id'];

    $res = $conn->query("SELECT produs_id FROM wishlist WHERE user_id = $uid");
    while ($row = $res->fetch_assoc()) {
        $wishlist_ids[] = $row['produs_id'];
    }
    $res->free();

    $res = $conn->query("SELECT SUM(cantitate) AS total FROM cos WHERE user_id = $uid");
    $row = $res->fetch_assoc();
    $cos_count = (int)($row['total'] ?? 0);
    $res->free();
}
?>
<!DOCTYPE html>
<html>

<head> 
	<title> RythmCorner - Magazin </title>
    <link rel="stylesheet" href="CSS/header.css">
	<link rel="stylesheet" href="CSS/magazin.css">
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

                <button class="button_cos">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span class="cos_count"><?= $cos_count ?? 0 ?></span>
                </button>

                <button class="button_wishlist" data-id="<?= $p['id'] ?>">
                    <i class="fa-regular fa-heart"></i>
                </button>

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

            <button class="button_cos">
                <i class="fa-solid fa-cart-shopping"></i>
                <span class="cos_count"><?= $cos_count ?? 0 ?></span>
            </button>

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
            <a href="magazin.php">Toate <span>→</span></a>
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

    <div class="container"></div>

    <div class="hl_main"></div>

    <div class="layout_filtre">

    <!-- Filtre -->
    <aside class="cutie_filtre">
        <h3>Toate filtrele</h3>
        <div class="hl"></div>

        <div class="grup_filtre">
            <h4>In stoc</h4>
            <label>
                <input type="checkbox" id="inStock">
                Disponibil imediat
            </label>
        </div>
        <div class="hl"></div>

        <div class="grup_filtre">
            <h4>Pret</h4>
            <input type="number" id="pret_minim" placeholder="Min">
            <input type="number" id="ret_maxim" placeholder="Max">
        </div>
        <div class="hl"></div>

        <div class="grup_filtre">
            <h4>Categorie</h4>
            <label><input type="checkbox" value="Chitare" class="categorie"> Chitare</label>
            <label><input type="checkbox" value="Tobe" class="categorie"> Tobe</label>
            <label><input type="checkbox" value="Clape" class="categorie"> Clape</label>
        </div>
        <div class="hl"></div>
        <div class="grup filtre">
            <h4>Ordonare</h4>

            <select id="ordonare_produse">
                <option value="">Implicit</option>
                <option value="price-asc">Pret crescator</option>
                <option value="price-desc">Pret descrescator</option>
                <option value="rating-desc">Recenzii</option>
                <option value="name-asc">A–Z</option>
                <option value="name-desc">Z–A</option>
            </select>
        </div>
    </aside>

    <!-- Produse -->
    <section class="produse" id="produseID">

    <?php
    $result = $conn->query("SELECT * FROM produse");

    while ($p = $result->fetch_assoc()) {
    ?>
        <div class="card_produs" data-categorie="<?= $p['categorie'] ?>" data-subcategorie="<?= $p['subcategorie'] ?>">
            <div class="card_produs_imagine">
                <img src="Imagini/Produse/<?php echo $p['imagine']; ?>" alt="">
            </div>

            <div class="card_produs_info">
                <h3><?php echo $p['denumire']; ?></h3>
                <p class="pret"><?php echo $p['pret']; ?> lei</p>

                <div class="card_produs_actiuni">
                    <button class="button_wishlist <?= in_array($p['id'], $wishlist_ids) ? 'active' : '' ?>"
                            data-id="<?= $p['id'] ?>">
                        <i class="<?= in_array($p['id'], $wishlist_ids) ? 'fa-solid' : 'fa-regular' ?> fa-heart"></i>
                    </button>

                    <button type="button" class="card_button_adauga_cos" data-id="<?= $p['id'] ?>">
                        Adauga în cos
                    </button>
                </div>
            </div>
        </div>
        
    <?php } ?>
    </section>
    </div>

</div>

<!-- Scripturi -->
<script src="JS/script_cos_ajax.js"></script>
<script src="JS/script_logout_ajax.js"></script>
<script src="JS/script_login_ajax.js"></script>
<script src="JS/script_favorite.js"></script>
<script src="JS/script_wishlist.js"></script>
<script src="JS/script_magazin.js"></script>
<script src="JS/script_ochi_parola.js"></script>
<script src="JS/script_overlay_autentificare.js"></script>
<script src="JS/script_overlay_categorii.js"></script>
<script src="JS/script_header.js"></script>

</body>

</html>
