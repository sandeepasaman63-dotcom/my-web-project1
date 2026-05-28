<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Happy Shopping</title>
    <link rel="stylesheet" href="style2.css">
    
</head>
<body onload="loadComments()">

    <video autoplay muted loop playsinline id="bgVideo">
        <source src="bg_video.mp4" type="video/mp4">
    </video>

    <audio id="bgMusic" loop>
        <source src="bg_music.mp3" type="audio/mpeg">
    </audio>

    <button id="soundBtn" onclick="toggleMusic()">🔈 Play Music</button>

    <header style="padding: 20px; display: flex; justify-content: space-between; align-items: center; background: rgba(0,0,0,0.5);">
        <div class="logo"><img src="web3.png" alt="Logo" height="50"></div>
        <nav>
            <ul class="nav-links">
                <li><a href="my_project3.php">SHOP</a></li>
                <li><a href="#reviews">REVIEWS</a></li>
                <li><a href="#location">LOCATION</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h1 style="text-align: center; color: #ffeb3b;">HAPPY SHOPPING</h1>
        
        <a href="my_project3.php" style="text-decoration: none; color: #00e676; text-align: center; display: block;">
            <h2>WE Go SHOPPING ➔</h2>
        </a>

        <div class="comment-container" id="reviews">
            <h3 style="text-align: center; font-size: 2rem;">Customer Reviews</h3>
            
            <div class="comment-form">
                <input type="text" id="name" placeholder="Your Name" required>
                
                <div class="star-rating">
                    <input type="radio" name="rating" id="star5" value="5"><label for="star5">★</label>
                    <input type="radio" name="rating" id="star4" value="4"><label for="star4">★</label>
                    <input type="radio" name="rating" id="star3" value="3"><label for="star3">★</label>
                    <input type="radio" name="rating" id="star2" value="2"><label for="star2">★</label>
                    <input type="radio" name="rating" id="star1" value="1"><label for="star1">★</label>
                </div>

                <textarea id="comment" rows="3" placeholder="Write your comment...."></textarea>
                
                <button type="button" onclick="addComment()" style="background: #d81b60; color: white; border: none; padding: 15px; border-radius: 10px; cursor: pointer; font-weight: bold; width: 100%;">Post Review</button>
            </div>

            <div id="comment-list" style="margin-top: 20px;"></div>
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: 20px; margin-top: 40px;" id="location">
            <div style="flex: 1; min-width: 300px;">
                <h3 style="color: #d81b60;">📍 Our Location</h3>
                <div class="map-box">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126743.58585984252!2d79.786164!3d6.9218374!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae2593cf65a1e9d%3A0xe130ba2393d22421!2sColombo!5e0!3m2!1sen!2slk!4v1710000000000!5m2!1sen!2slk" 
                        width="100%" 
                        height="300" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>

            <div style="flex: 1; min-width: 300px;">
                <h3 style="color: #d81b60;">🔥 Trending Now</h3>
                <div class="slideshow-container">
                    <div class="mySlides"><img src="baneer1.png"></div>
                    <div class="mySlides"><img src="banner2.png"></div>
                    <div class="mySlides"><img src="banner3.png"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        
        function toggleMusic() {
            var music = document.getElementById("bgMusic");
            var btn = document.getElementById("soundBtn");
            if (music.paused) { music.play(); btn.innerHTML = "🔊 Mute Music"; }
            else { music.pause(); btn.innerHTML = "🔈 Play Music"; }
        }

        function loadComments() {
            fetch('fetch_comments.php')
            .then(response => response.text())
            .then(data => {
                document.getElementById('comment-list').innerHTML = data;
            });
        }

        
        function addComment() {
            let name = document.getElementById('name').value;
            let comment = document.getElementById('comment').value;
            let ratingInput = document.querySelector('input[name="rating"]:checked');
            let rating = ratingInput ? ratingInput.value : null;

            if(!name || !comment || !rating) {
                alert("Please provide name, comment and stars!");
                return;
            }

            let formData = new FormData();
            formData.append('name', name);
            formData.append('comment', comment);
            formData.append('rating', rating);

            fetch('save_comment.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                if(data.trim() === "Success") {
                    document.getElementById('name').value = '';
                    document.getElementById('comment').value = '';
                    let stars = document.getElementsByName("rating");
                    for(let i=0; i<stars.length; i++) {
                        stars[i].checked = false;
                    }
                    alert("Review Submitted Successfully!");
                    loadComments();
                } else {
                    alert("Error: " + data);
                }
            });
        }

    
        function deleteComment(id) {
            if(confirm("Are you sure you want to delete this?")) {
                let formData = new FormData();
                formData.append('id', id);
                fetch('delete_comment.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.text())
                .then(data => {
                    loadComments();
                });
            }
        }

        
        let slideIndex = 0;
        showSlides();
        function showSlides() {
            let slides = document.getElementsByClassName("mySlides");
            for (let i = 0; i < slides.length; i++) { slides[i].style.display = "none"; }
            slideIndex++;
            if (slideIndex > slides.length) {slideIndex = 1}
            if(slides.length > 0) slides[slideIndex-1].style.display = "block";
            setTimeout(showSlides, 3000);
        }
    </script>
</body>
</html>