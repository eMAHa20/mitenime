<script>
    $(document).ready(function(){
    document.getElementById("animreviewkelompok3").scrollIntoView({behavior: "smooth"});
})


$(document).on('submit', '.form_inputan', function(e) {
    e.preventDefault();

    var username = $('.inputusername2514010067').val();
    var anime_title = $('.inputtitle2514010067').val();
    var genre = $('.inputgenre2514010067').val();
    var rating = $('.inputrating2514010067').val();
    var review = $('.inputreview2514010067').val();

    let lr = $("<div>").addClass("listreview2514010067");

    $("<h3>").text(anime_title).appendTo(lr);
    $("<p>").text("Username: " + username).appendTo(lr);
    $("<p>").text("Genre: " + genre).appendTo(lr);
    $("<p>").text("Rating: " + rating + "/10").appendTo(lr);
    $("<p>").text("Review: " + review).appendTo(lr);

    $("#output2514010067").empty().append(lr);
});

$(document).on('click', '.clear2514010067', function() {
    $("#output2514010067").empty();
});

</script>

<link rel="stylesheet" href="src/css/animreview.css">
<div id="containeranimreview">
    <div id="review_form">
        <h2>Anime Review</h2>
        <p>Share your thoughts about an anime</p>

        <form class="form_inputan">
            <label class="labelusername2514010067">Username</label>
            <input type="text" class="inputusername2514010067" name="username" placeholder="Enter your username" required>

            <label class="labeltitle2514010067">Anime Title</label>
            <input type="text" class="inputtitle2514010067" name="anime_title" placeholder="Enter anime title" required>

            <label class="labelgenre2514010067">Genres</label>
            <select class="inputgenre2514010067" name="genre" required>
                <option value="">Select genre</option>
                <option value="action">Action</option>
                <option value="adventure">Adventure</option>
                <option value="comedy">Comedy</option>
                <option value="drama">Drama</option>
                <option value="fantasy">Fantasy</option>
                <option value="horror">Horror</option>
                <option value="romance">Romance</option>
                <option value="sci-fi">Sci-Fi</option>
                <option value="slice-of-life">Slice of Life</option>
            </select>

            <label class="labelrating2514010067">Rating</label>
            <input type="number" class="inputrating2514010067" name="rating" placeholder="Enter rating" min="0" max="10" step="0.1">

            <label class="labelreview2514010067">Review</label>
            <textarea class="inputreview2514010067" name="review" placeholder="Write your review"></textarea>

            <button type="submit" class="submitreview2514010067">Submit Review</button>
        </form>
    </div>
    <div id="review_list">
        <h2>Review Result</h2>
        <div id="output2514010067">
            <div class="listreview2514010067">
                <h3>Frieren: Beyond Journey's End</h3>
                <p>Username: Otaku123</p>
                <p>Genre: Fantasy</p>
                <p>Rating: 9.5/10</p>
                <p>Review: An amazing anime with beautiful scenery and a great story.</p>
            </div>
        </div>

        <button type="button" class="clear2514010067">
            Clear Result
        </button>
    </div>
</div>