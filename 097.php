<link rel="stylesheet" href="src/css/formkelompok3097.css">

<script>
$(document).ready(function() {


    $(document).on("submit", ".formprofile097", function(event097) {
        event097.preventDefault();

        var form097 = $(this);
        var hasil097 = $("<div>").addClass("hasilmahasiswa097");

        $("<h3>").text("Profil berhasil dikirim").appendTo(hasil097);
        $("<p>").text("Nama: " + form097.find("#nama097").val()).appendTo(hasil097);
        $("<p>").text("Bio: " + form097.find("#bio097").val()).appendTo(hasil097);
        $("<p>").text("Kelamin: " + form097.find("#kelamin097").val()).appendTo(hasil097);
        $("<p>").text("Nickname: " + form097.find("#nickname097").val()).appendTo(hasil097);
        $("<p>").text("Anime kesukaan: " + form097.find("#anime097").val()).appendTo(hasil097);

        $("#output2514010097").empty().append(hasil097);
    });

    $(document).on("click", ".clear097", function() {
        $("#output2514010097").empty();
    });

    $(document).on("click", ".closeprofile097", function() {
        $("#profile097").empty().hide();
    });
})
</script>

<div class="containerprofile097">
    <section class="panelmahasiswa097" aria-labelledby="judulprofil097">
        <div class="headerprofil097">
            <img class="avatar097" src="src/assets/salico.webp" alt="Foto profil 097">
            <div>
                <h2 id="judulprofil097">Profil 2514010097</h2>
                <p>Lengkapi profil dan anime favoritmu.</p>
            </div>
        </div>

        <form id="formprofile097" class="formprofile097">
            <label for="nama097">Nama</label>
            <input id="nama097" name="nama097" type="text" placeholder="Masukkan nama" required>

            <label for="bio097">Bio</label>
            <textarea id="bio097" name="bio097" rows="3" placeholder="Ceritakan tentang dirimu" required></textarea>

            <label for="kelamin097">Kelamin</label>
            <select id="kelamin097" name="kelamin097" required>
                <option value="">Pilih kelamin</option>
                <option value="LakiLaki">LakiLaki</option>
                <option value="Perempuan">Perempuan</option>
                <option value="Misterius">Misterius</option>
            </select>

            <label for="nickname097">Nickname</label>
            <input id="nickname097" name="nickname097" type="text" placeholder="Masukkan nickname" required>

            <label for="anime097">Anime kesukaan</label>
            <input id="anime097" name="anime097" type="text" placeholder="Masukkan anime kesukaan" required>

            <button class="submit097" type="submit">Kirim Profil</button>
        </form>
    </section>

    <section class="outputpanel097" aria-labelledby="juduloutput097">
        <h2 id="juduloutput097">Hasil Profil</h2>
        <div id="output2514010097" aria-live="polite"></div>
        <button class="clear097" type="button">Hapus Hasil</button>
        <button class="closeprofile097" type="button">Tutup Profil</button>
    </section>
</div>