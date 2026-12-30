<script type="text/javascript" src="jquery-4.1.0.min.js"></script>

<script>
$(document).ready(function() {
    $("#aboutkelompok3").load("about.php");
})
$(document).ready(function() {
    $("#contactkelompok3").load("contact.php");
})

$(document).ready(function() {
    $("#navanimreview").click(function() {
        $("#animreviewkelompok3").load("animreview.php");
    });
})

$(document).ready(function() {
    function toggleProfile097() {
        var profile097 = $("#profile097");

        if (profile097.is(":visible")) {
            profile097.empty().hide();
            return;
        }

        profile097.show().load("097.php", function(response097, status097, request097) {
            if (status097 === "error") {
                console.error("Profil 097 gagal dimuat:", request097.statusText);
                profile097.text("Profil tidak dapat dimuat.").addClass("profileError097");
            }
        });
    }
    $("#profileTrigger097").on("click", toggleProfile097);
    $("#profileTrigger097").on("keydown", function(
        event097) {
        if (event097.key === "Enter" || event097.key === " ") {
            event097.preventDefault();
            toggleProfile097();
        }
    });
});

$(document).ready(function() {
    function toggleProfile069() {
        var profile069 = $("#profile069");

        if (profile069.is(":visible")) {
            profile069.empty().hide();
            return;
        }

        profile069.show().load("069.php", function(response069, status069, request069) {
            if (status069 === "error") {
                console.error("Profil 069 gagal dimuat:", request069.statusText);
                profile069.text("Profil tidak dapat dimuat.").addClass("profileError069");
            } else {
                document.getElementById("homekelompok3").scrollIntoView({
                    behavior: "smooth"
                });
            }
        });
    }

    $(document).on("click", ".profileTrigger069", toggleProfile069);
    $(document).on("keydown", ".profileTrigger069", function(event069) {
        if (event069.key === "Enter" || event069.key === " ") {
            event069.preventDefault();
            toggleProfile069();
        }
    });

    $(document).on("click", ".closeprofile069", function() {
        $("#profile069").empty().hide();
    });
});
</script>

<?php
$placeholder = "Cari Anime apa?"; //text sebelum di input
$tampilkanMahasiswa = false; //belum muncul dulu
$daftarNim = ['067', '069', '097']; //data nim

$nim = trim((string) ($_GET['kelompok3'] ?? ''));
$searchQuery = trim((string) ($_GET['carikelompok3'] ?? ''));

// ngecek nim
if (in_array($nim, $daftarNim, true)) { //ngambil data yang tersedia
    $tampilkanMahasiswa = true; //di perbolehkan jika muncul jika terpenuhi syaratnya
}

// pencarian
if ($searchQuery !== '') { //nampung text yang di ketik user
    if (in_array($searchQuery, $daftarNim, true)) {
        $nim = $searchQuery;
        $tampilkanMahasiswa = true;
    } else {
        $placeholder = "Tidak menemukan Anime yang dicari";
    }
}
?>

<!DOCTYPE html>
<html lang="eng">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MITENIME</title>
    <link rel="stylesheet" href="src/css/kelompok3root.css">
    <link rel="stylesheet" href="src/css/kelompok3landingpage.css">
    <link rel="stylesheet" href="node_modules/bootstrap/dist/css/bootstrap.min.css">
</head>

<body style="background-color: var(--bg);">
    <section class="container-sm"
        style="display: flex; align-items: center; justify-content: center; gap: 10px; position: sticky; top: 0; background-color: var(--glass-bg); z-index: 1;">
        <img id="profileTrigger097" src="src/assets/icon.webp" height="50px" role="button" tabindex="0"
            aria-label="Buka profil 097" style="cursor: pointer;">
        <h3 style="color: var(--text);">MITENIME</h3>
    </section>
    <header>
        <nav class="navkelompok3">
            <a href="#homekelompok3" class="nav-iconkelompok3">
                <img src="src/assets/home.webp">
                <span class="tipskelompok3">Home</span>
            </a>
            <a href="#aboutkelompok3" class="nav-iconkelompok3">
                <img src="src/assets/about.webp">
                <span class="tipskelompok3">About</span>
            </a>
            <a href="#contactkelompok3" class="nav-iconkelompok3">
                <img src="src/assets/contact.webp">
                <span class="tipskelompok3">Contact</span>
            </a>
            <a href="#galnimkelompok3" class="nav-iconkelompok3">
                <img src="src/assets/icon.webp">
                <span class="tipskelompok3">Gallery</span>
            </a>
            <a class="nav-iconkelompok3" id="navanimreview">
                <img src="src/assets/review.webp">
                <span class="tipskelompok3">Anime Review</span>
            </a>
        </nav>
    </header>
    <main>
        <section id="homekelompok3">
            <h1>MITENIME</h1>
            <img src="src/assets/icon.webp" class="iconkelompok3">
            <form action="kelompok3.php" method="GET">
                <input type="text" placeholder="<?= ($placeholder) ?>" name="carikelompok3">
            </form>
            <?php
            if ($tampilkanMahasiswa && $nim != '067') {
                include $nim . '.php'; //ngambil nim yang tersedia
            }
            ?>
            <p class="subtextkelompok3">Explore the anime everyone's talking about. Find exciting stories,
                legendary
                battles, and unforgettable adventures.</p>
            <div id="profile097" style="display: none;" aria-live="polite"></div>
            <div id="profile069" style="display: none;" aria-live="polite"></div>
        </section>
        <section id="aboutkelompok3">
        </section>
        <section id="contactkelompok3">
        </section>
        <section id="galnimkelompok3" class="container border p-md-5 p-2">
            <h2 style="color: var(--text);">Explore Our Anime Collection</h2>
            <div class="row g-3 g-md-3">
                <div class="col-sm-6 col-md-4">
                    <img src="src/assets/gallery/animat.webp" alt="Anime Image 1" height="300px">
                </div>
                <div class="col-sm-6 col-md-4">
                    <img src="src/assets/gallery/nextdoor.webp" alt="Anime Image 1" height="300px">
                </div>
                <div class="col-sm-6 col-md-4">
                    <img src="src/assets/gallery/yns.webp" alt="Anime Image 1" height="300px">
                </div>
                <div class="col-sm-6 col-md-4">
                    <img src="src/assets/gallery/kxs.webp" alt="Anime Image 1" height="300px">
                </div>
                <div class="col-sm-6 col-md-4">
                    <img src="src/assets/gallery/comdi.webp" alt="Anime Image 1" height="300px">
                </div>
            </div>
        </section>
        <section id="animreviewkelompok3">
            <!-- section untuk load inputan -->
        </section>
        <?php
        if ($nim === '067') {
            include '067.php';
        }
        ?>
    </main>
</body>

</html>