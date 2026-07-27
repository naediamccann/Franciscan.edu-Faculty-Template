<?php
                    $name       = get_field( 'name' );
                    $tdr        = get_field( 'title_department_role' );
                    $phone      = get_field( 'phone' );
                    $email      = get_field( 'email' );
                    $photo      = get_field( 'photo' ); // URL.
                    $overview   = get_field( 'overview' );
                    $bio        = get_field( 'bio' );
                    $education  = get_field( 'education' );
                    $research   = get_field( 'research' );
                    $experience = get_field( 'experience' );
                    $pub        = get_field( 'publications' );
                    $cv         = get_field( 'cv' );

                    if ( $name && $photo && $overview ) :
                        do_action( 'presscore_before_post_content' );
                        ?>

                        <style>
                            .desktop-hidden{
                                display:none;
                            }
                            .wf-wrap{
                                padding: 0!important;
                                width: 100%!important;
                            }
                            #team-template p, #team-template a, #team-template div{
                                font-family: "Montserrat";
                                line-height: 1.5em;
                            }
                            .faculty-profile {
                                width: 100%;
                            }

                            .faculty-hero {
                                display: flex;
                                gap: 32px;
                                width: 100%;
                                padding: 20px;
                                padding-left: 60px;
                                padding-right: 60px;
                                padding-bottom: 0;
                                box-sizing: border-box;
                                background: linear-gradient(to bottom, #FDF0DF 0%, #FDF0DF 90%, #fff 90%);
                            }

                            .faculty-photo-column {
                                flex: 0 0 250px;
                                text-align: center;
                            }

                            .faculty-content-column {
                                flex: 1 1 auto;
                                padding-top: 40px;
                                padding-left: 30px;
                            }
                            
                            .faculty-hero h1 {
                                color: var(--fran-green, #21412A);
                                font-family: 'bennet-banner', 'Bennet Banner', serif;
                                font-size: 2.5em;
                                text-align: left;
                                margin-bottom: 0;
                                padding-bottom: 8px;
                                line-height: 40px;
                            }

                            .faculty-hero h2 {
                                font-family: Montserrat, sans-serif;
                                font-size: 18px;
                                font-style: normal;
                                font-weight: 500;
                                line-height: 27px;
                            }

                            .faculty-role {
                                border-bottom: 1px solid var(--Dark-Green, #21412A);
                                padding: .5em 0;
                                margin-bottom: 30px;
                            }

                            .faculty-hero p,
                            .faculty-hero a {
                                color: var(--Black, #1E1E1E);
                                font-family: Montserrat, sans-serif;
                                font-size: 18px;
                                font-style: normal;
                                font-weight: 500;
                                line-height: 27px;
                            }

                            .faculty-photo {
                                
                                border-radius: 200px 200px 5px 5px;
                                min-height: 300px;
                                min-width: 212px;
                                max-width: 300px;
                                width: 245px;
                                object-fit: cover;
                                object-position: top;
                                
                                padding-bottom: 2em;
                                position: relative; 
                                top: 40px;
                            }

                            .faculty-contact p {
                                margin-bottom: 15px;
                            }

                            .faculty-contact p a {
                                margin-left: 1em;
                            }

                            .faculty-main {
                                display: grid;
                                grid-template-columns: minmax(220px, 300px) 1fr;
                                gap: 62px;
                                width: 100%;
                                padding-left: 60px;
                                padding-right: 60px;
                                box-sizing: border-box;
                            }

                            .related-links {
                                margin-top: 35px;
                                border-right: 2px #FAB45E solid;
                                padding-right: 24px;
                                height: fit-content;
                                padding-bottom: 20px;
                            }

                            .related-links h3,
                            .overview h3 {
                                color: #21412A;
                                font-family: 'Bennet Banner', serif;
                                font-size: 32px;
                                font-style: normal;
                                font-weight: 700;
                                line-height: 32px;
                                margin-bottom: 30px;
                            }

                            .faculty-related-links ul {
                                list-style: none;
                                padding-left: 0;
                                margin-left: 0;
                            }

                            .faculty-related-links li {
                                padding-top: 20px;
                                border: none;
                                margin: 0;
                            }
                            .overview a{
                                text-decoration: none;

                            }
                            .faculty-button{
                                border-radius: 20px;
                                border: 1px solid #1E1E1E;
                                display: flex;
                                height: 40px;
                                padding: 0 32px;
                                justify-content: center;
                                align-items: center;
                                gap: 8px;
                                margin-top: 20px;
                                color: #1E1E1E;
                                font-family:'objektiv-mk3';
                                font-size: 16px;
                                font-style: normal;
                                font-weight: 700;
                            }.faculty-button:hover{
                                background-color: #1E1E1E;
                                color: #f8f8f8;
                            }
                            .faculty-accordion {
                                padding: 1.5em 0;
                            }

                            .faculty-accordion details {
                                border-radius: 5px;
                                border-left: var(--fran-gold, #FAB45E) 8px solid;
                                background-color: #f8f8f8;
                                margin-bottom: 15px;
                            }

                            .faculty-accordion summary {
                                list-style: none;
                                cursor: pointer;
                                display: flex;
                                justify-content: space-between;
                                align-items: center;
                                color: #666;
                                font-family: 'objektiv-mk3';
                                font-size: 18px;
                                font-style: normal;
                                font-weight: 700;
                                padding: 14px 20px;

                            }

                            .faculty-accordion summary::-webkit-details-marker {
                                display: none;
                            }

                            .faculty-accordion summary::marker {
                                content: '';
                            }

                            .faculty-accordion .accordion-icon {
                                width: 12px;
                                height: 12px;
                                display: inline-block;
                                position: relative;
                                flex-shrink: 0;
                            }

                            .faculty-accordion .accordion-icon::before {
                                content: '';
                                position: absolute;
                                top: 1px;
                                left: 1px;
                                width: 8px;
                                height: 8px;
                                border-right: 2px solid currentColor;
                                border-bottom: 2px solid currentColor;
                                transform: rotate(45deg);
                                transition: transform 0.25s ease;
                            }

                            .faculty-accordion details[open] .accordion-icon::before {
                                transform: rotate(225deg);
                            }

                            .faculty-accordion .accordion-body {
                                padding: 14px 20px;
                                padding-top: 0;
                            }

                            .responsive-accordion{
                                border-bottom: 2px solid var(--fran-gold, #FAB45E);
                            }
                            .responsive-accordion details li{
                                padding-top: 20px;
                                border: none;
                                margin: 0;
                            }
                            .responsive-accordian summary{
                                color: #21412A;
                                font-family: 'Bennet Banner', serif;
                                font-size: 32px;
                                font-style: normal;
                                font-weight: 700;
                                line-height: 32px;
                                margin-bottom: 30px;
                            }
                            @media only screen and (max-width: 769px) {
                                .faculty-hero {
                                    flex-direction: column-reverse;
                                    padding:1.5em  1.5em 0 1.5em;
                                }

                                .faculty-photo-column {
                                    flex-basis: auto;
                                }
                                .faculty-content-column{
                                    padding: 0;
                                }

                                .faculty-hero h1 {
                                    font-size: 2em;
                                }
                            }
                            @media only screen and (max-width: 990px){
                                .faculty-photo {
                                    position: static;

                                }
                                .faculty-hero {
                                    padding-top: 3em;
                                    background: linear-gradient(to bottom, #FDF0DF 0%, #FDF0DF 100%);
                                }
                                
                            }
                            @media only screen and (max-width: 1024px) {
                                .faculty-main {
                                    grid-template-columns: 1fr;
                                    padding: 0 1.5em;
                                }
                                .desktop-hidden{
                                    display: block;
                                }
                                .related-links{
                                    display: none;
                                }

                                
                            }
                        </style>

                        <article id="post-<?php the_ID(); ?>" <?php post_class( 'faculty-profile' ); ?>>
                            <section class="faculty-hero">
                                <div class="faculty-photo-column">
                                    <img
                                        fetchpriority="high"
                                        decoding="async"
                                        width="300"
                                        height="288"
                                        src="<?php echo esc_url( $photo ); ?>"
                                        class="faculty-photo"
                                        alt="<?php echo esc_attr( $name ); ?>"
                                    >
                                </div>

                                <div class="faculty-content-column">
                                    <h1><?php echo esc_html( $name ); ?></h1>

                                    <?php if ( $tdr ) : ?>
                                        <div class="faculty-role">
                                            <h2><?php echo esc_html( $tdr ); ?></h2>
                                        </div>
                                    <?php endif; ?>

                                    <div class="faculty-contact">
                                        <?php if ( $phone ) : ?>
                                            <p><i class="fas fa-phone" aria-hidden="true"></i> <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></p>
                                        <?php endif; ?>

                                        <?php if ( $email ) : ?>
                                            <p style="display: flex; align-items: flex-start; gap: 0.4em;"><i class="fas fa-envelope" aria-hidden="true" style="flex-shrink: 0;"></i> <a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>" style="min-width: 0; overflow-wrap: anywhere;"><?php echo esc_html( antispambot( $email ) ); ?></a></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </section>

                            <section class="faculty-main">
                                <details class="desktop-hidden faculty-accordion responsive-accordion">
                                    <summary>Related Links <span class="accordion-icon" aria-hidden="true"></span></summary>
                                    <div class="accordion-body">
                                        <nav class="faculty-related-links" aria-label="Faculty related links">
                                        <ul class="menu">
                                            <li><a href=" https://franciscan.edu/financial-aid/ ">Tuition &amp; Financial Aid</a></li>
                                            <li><a href=" https://franciscan.edu/undergraduate-draft/ ">Undergraduate Admissions</a></li>
                                            <li><a href=" https://franciscan.edu/online-admissions/ ">Online Admissions</a></li>
                                            <?php if ( have_rows('related_links') ) : ?>

                                                <?php while ( have_rows('related_links') ) : the_row(); ?>

                                                    
                                                    <li>
                                                        <a href="<?php the_sub_field('related_link_url'); ?> "><?php the_sub_field('related_link_display_name'); ?></a>
                                                    </li>


                                                <?php endwhile; ?>

                                            <?php endif; ?>
                                        </ul>
                                    </nav>
                                    </div>
                                </details>
                                <aside class="related-links">
                                    <h3>Related Links<span class="hidden-accordion-icon" aria-hidden="true"></span></h3>
                                    <nav class="faculty-related-links" aria-label="Faculty related links">
                                        <ul class="menu">
                                            <li><a href=" https://franciscan.edu/financial-aid/ ">Tuition &amp; Financial Aid</a></li>
                                            <li><a href=" https://franciscan.edu/undergraduate-draft/ ">Undergraduate Admissions</a></li>
                                            <li><a href=" https://franciscan.edu/online-admissions/ ">Online Admissions</a></li>
                                            <?php if ( have_rows('related_links') ) : ?>

                                                <?php while ( have_rows('related_links') ) : the_row(); ?>

                                                    
                                                    <li>
                                                        <a href="<?php the_sub_field('related_link_url'); ?> "><?php the_sub_field('related_link_display_name'); ?></a>
                                                    </li>


                                                <?php endwhile; ?>

                                            <?php endif; ?>
                                        </ul>
                                    </nav>
                                </aside>
                                <div>
                                
                                <div class="overview">
                                    <h3>Overview</h3>
                                    
                                    <div>
                                        <?php echo wp_kses_post( $overview ); ?>
                                    </div>
                                    <a href="<?php echo esc_url( $cv ); ?>">
                                        <button class="faculty-button" href="">
                                            Download CV
                                        </button>
                                    </a>
                                </div>
                                    <section class="faculty-accordion">
                                        <?php if ( $bio ) : ?>
                                            <details>
                                                <summary>Bio <span class="accordion-icon" aria-hidden="true"></span></summary>
                                                <div class="accordion-body"><?php echo wp_kses_post( $bio ); ?></div>
                                            </details>
                                        <?php endif; ?>

                                        <?php if ( $education ) : ?>
                                            <details>
                                                <summary>Education <span class="accordion-icon" aria-hidden="true"></span></summary>
                                                <div class="accordion-body"><?php echo wp_kses_post( $education ); ?></div>
                                            </details>
                                        <?php endif; ?>

                                        <?php if ( $experience ) : ?>
                                            <details>
                                                <summary>Experience <span class="accordion-icon" aria-hidden="true"></span></summary>
                                                <div class="accordion-body"><?php echo wp_kses_post( $experience ); ?></div>
                                            </details>
                                        <?php endif; ?>

                                        <?php if ( $research ) : ?>
                                            <details>
                                                <summary>Research <span class="accordion-icon" aria-hidden="true"></span></summary>
                                                <div class="accordion-body"><?php echo wp_kses_post( $research ); ?></div>
                                            </details>
                                        <?php endif; ?>

                                        <?php if ( $pub ) : ?>
                                            <details>
                                                <summary>Publications <span class="accordion-icon" aria-hidden="true"></span></summary>
                                                <div class="accordion-body"><?php echo wp_kses_post( $pub ); ?></div>
                                            </details>
                                        <?php endif; ?>

                                        <?php if ( have_rows('additional_accordion_items') ) : ?>

                                                <?php while ( have_rows('additional_accordion_items') ) : the_row(); ?>
                                                    <details>
                                                        <summary><?php the_sub_field('accordion_item_title'); ?> <span class="accordion-icon" aria-hidden="true"></span></summary>
                                                        <div class="accordion-body"><?php the_sub_field('accordion_item_content'); ?></div>
                                                    </details>

                                                <?php endwhile; ?>

                                        <?php endif; ?>
                                    </section>
                                
                                </div>
                            </section>

                           
                        </article>

                        <?php
                        do_action( 'presscore_after_post_content' );
                    else :
                        ?>

                        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                            <?php
                            do_action( 'presscore_before_post_content' );
                            the_content();
                            do_action( 'presscore_after_post_content' );
                            ?>
                        </article>

                    <?php endif; 
