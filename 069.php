<link rel="stylesheet" href="src/css/formkelompok3069.css">

<script>
$(document).off(".profile069");

$(document).on("submit.profile069", ".formprofile069", function(event069) {
    event069.preventDefault();

    var form069 = $(this);
    var hasil069 = $("<div>").addClass("hasilmahasiswa069");
    var output069 = form069.closest(".containerprofile069").find("#output2514010069");

    $("<h3>").text("Profil berhasil dikirim").appendTo(hasil069);
    $("<p>").text("Nama: " + form069.find("#nama069").val()).appendTo(hasil069);
    $("<p>").text("Bio: " + form069.find("#bio069").val()).appendTo(hasil069);
    $("<p>").text("Kelamin: " + form069.find("#kelamin069").val()).appendTo(hasil069);
    $("<p>").text("Nickname: " + form069.find("#nickname069").val()).appendTo(hasil069);
    $("<p>").text("Anime kesukaan: " + form069.find("#anime069").val()).appendTo(hasil069);

    output069.empty().append(hasil069);
});

$(document).on("click.profile069", ".clear069", function() {
    $(this).closest(".containerprofile069").find("#output2514010069").empty();
});
</script>


<div class="containerprofile069">
    <section class="panelmahasiswa069" aria-labelledby="judulprofil069">
        <div class="headerprofil069">
            <img class="avatar069" src="src/assets/069.webp" alt="Foto profil 069">
            <div>
                <h2 id="judulprofil069">Profil 2514010069</h2>
                <p>Lengkapi profil dan anime favoritmu.</p>
            </div>
        </div>

        <form id="formprofile069" class="formprofile069">
            <label for="nama069">Nama</label>
            <input id="nama069" name="nama069" type="text" placeholder="Masukkan nama" required>

            <label for="bio069">Bio</label>
            <textarea id="bio069" name="bio069" rows="3" placeholder="Ceritakan tentang dirimu" required></textarea>

            <label for="kelamin069">Kelamin</label>
            <select id="kelamin069" name="kelamin069" required>
                <option value="">Pilih kelamin</option>
                <option value="LakiLaki">LakiLaki</option>
                <option value="Perempuan">Perempuan</option>
                <option value="Misterius">Misterius</option>
            </select>

            <label for="nickname069">Nickname</label>
            <input id="nickname069" name="nickname069" type="text" placeholder="Masukkan nickname" required>

            <label for="anime069">Anime kesukaan</label>
            <input id="anime069" name="anime069" type="text" placeholder="Masukkan anime kesukaan" required>

            <button class="submit069" type="submit">Kirim Profil</button>
            <a class="discord069" href="https://discord.gg/kuUaBDSG6u" target="_blank" rel="noopener noreferrer">
                Masuk ke Server Discord
            </a>
        </form>
    </section>

    <section class="outputpanel069" aria-labelledby="juduloutput069">
        <h2 id="juduloutput069">Hasil Profil</h2>
        <div id="output2514010069" aria-live="polite"></div>
        <button class="clear069" type="button">Hapus Hasil</button>
        <button class="closeprofile069" type="button">Tutup Profil</button>
    </section>
</div>
