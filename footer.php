    <footer class="footer">
        <div class="footer-container">

            <!-- Columna 1: Logo + descripción + redes -->
            <div class="footer-brand">                
                <img src="<?php echo get_template_directory_uri(); ?>/images/logo_footer.svg" alt="" class="footer-logo">

                <p class="footer-description">
                    La plataforma para descubrir los mejores planes de tu ciudad. Restaurantes, ocio, cultura y mucho más.
                </p>
                <div class="footer-social">
                    <a href="#" aria-label="Instagram">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/icono_instagram.svg" alt="Instagram" width="16" height="16">
                    </a>
                    <a href="#" aria-label="Twitter">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/icono_twitter.svg" alt="Twitter" width="16" height="16">
                    </a>
                    <a href="#" aria-label="YouTube">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/icono_youtube.svg" alt="YouTube" width="16" height="16">
                    </a>
                    <a href="#" aria-label="Email">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/icono_email.svg" alt="Email" width="16" height="16">
                    </a>
                </div>
            </div>

            <!-- Columna 2: Planes -->
            <div class="footer-column">
                <h4 class="footer-title">PLANES</h4>
                <ul class="footer-links">
                    <li><a href="#">Gastronomía</a></li>
                    <li><a href="#">Ocio Nocturno</a></li>
                    <li><a href="#">Aventura</a></li>
                    <li><a href="#">Wellness</a></li>
                    <li><a href="#">Cultura</a></li>
                </ul>
            </div>

            <!-- Columna 3: Empresa -->
            <div class="footer-column">
                <h4 class="footer-title">EMPRESA</h4>
                <ul class="footer-links">
                    <li><a href="#">Sobre nosotros</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Prensa</a></li>
                    <li><a href="#">Trabaja con nosotros</a></li>
                </ul>
            </div>

            <!-- Columna 4: Legal -->
            <div class="footer-column">
                <h4 class="footer-title">LEGAL</h4>
                <ul class="footer-links">
                    <li><a href="#">Términos de uso</a></li>
                    <li><a href="#">Privacidad</a></li>
                    <li><a href="#">Cookies</a></li>
                    <li><a href="#">Contacto</a></li>
                </ul>
            </div>

        </div>

        <!-- Línea divisoria + copyright -->
        <div class="footer-bottom">
            
            <p class="footer-copy">© 2026 PLANES PARA DISFRUTONES. Todos los derechos reservados.</p>
            <p class="footer-credits">Hecho por <a href="https://codezone.es" target="_blank">codezone.es</a></p>
            
        </div>
    </footer>


    <?php wp_footer(); ?>
    </body>

    </html>