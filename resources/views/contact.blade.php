<html>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

<body>
    <nav>
        <div class="nav__content">
        <div class="logo"><a href="#">Halick Barast</a></div>
        <label for="check" class="checkbox">
            <i class="ri-menu-line"></i>
        </label>
        <input type="checkbox" name="check" id="check">    
        <ul>
            <li><a href="/">Acceuil</a></li>
            <li><a href="">A propos</a></li>
            <li><a href="">C.V</a></li>
            <li><a href="">Portfolio</a></li>
            <li><a href="contact">Contactez moi</a></li>
        </ul>
        </div>
    </nav>

    <br><br><br><br><br><br><br><br><br>
   <div class="section__contact">
    <div class="content__contact">
        <h2 class="title__contact">Contactez<span> Moi !</span></h2>
        <div class="details__contact">
            <p>
                Pour tout vos projets WEB,
            </p>
            <p>#####</p>
            <p>#####</p>
            <p>#####</p>
        </div>
    </div>
    <form action="" class="form_contact">
        <input type="text" placeholder="Votre nom">
        <input type="text" placeholder="Votre adresse e-mail">
        <input type="text" placeholder="Votre numero de telephone ">
        <textarea cols="30" rows="10" placeholder="Votre message"></textarea>
        <button type="submit" class="btn">Envoyer</button>
    </form>
</div>
</body>
</html>