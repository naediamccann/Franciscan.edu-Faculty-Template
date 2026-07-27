        <section>

            <?php
                $team_terms = wp_get_post_terms( get_the_ID(), 'dt_team_category', array(
                    'fields' => 'ids',
                ) );

                if ( ! empty( $team_terms ) && ! is_wp_error( $team_terms ) ) :

                    $related_teammates = new WP_Query( array(
                        'post_type'      => 'dt_team',
                        'posts_per_page' => 6,
                        'post__not_in'   => array( get_the_ID() ),
                        'tax_query'      => array(
                            array(
                                'taxonomy' => 'dt_team_category',
                                'field'    => 'term_id',
                                'terms'    => $team_terms,
                            ),
                        ),
                    ) );

                    if ( $related_teammates->have_posts() ) : ?>

                        <style>
                            .related-teammates-section {
                                padding: 3em 0;
                            }

                            .related-teammates-section h2 {
                                text-align: center;
                                margin-bottom: 1.5em;
                                color: #07647D;
                            }

                            .related-teammates-grid {
                                display: grid;
                                grid-template-columns: repeat(3, 1fr);
                                gap: 24px;
                            }

                            .related-teammate-card {
                                display: block;
                                background: #fff;
                                border-radius: 8px;
                                overflow: hidden;
                                text-decoration: none;
                                box-shadow: 0 4px 14px rgba(0, 0, 0, 0.12);
                                transition: transform 0.2s ease, box-shadow 0.2s ease;
                            }

                            .related-teammate-card:hover {
                                transform: translateY(-4px);
                                box-shadow: 0 8px 22px rgba(0, 0, 0, 0.16);
                            }

                            .related-teammate-image img {
                                width: 100%;
                                height: 260px;
                                object-fit: cover;
                                display: block;
                            }

                            .related-teammate-content {
                                padding: 18px;
                                text-align: center;
                            }

                            .related-teammate-content h3 {
                                margin: 0;
                                color: #21412a;
                                font-size: 20px;
                            }

                            @media screen and (max-width: 900px) {
                                .related-teammates-grid {
                                    grid-template-columns: repeat(2, 1fr);
                                }
                            }

                            @media screen and (max-width: 600px) {
                                .related-teammates-grid {
                                    grid-template-columns: 1fr;
                                }
                            }
                        </style>

                        <section class="related-teammates-section">
                            <h2>Related Teammates</h2>

                            <div class="related-teammates-grid">
                                <?php while ( $related_teammates->have_posts() ) :
                                    $related_teammates->the_post(); ?>

                                    <a href="<?php the_permalink(); ?>" class="related-teammate-card">
                                        <?php if ( has_post_thumbnail() ) : ?>
                                            <div class="related-teammate-image">
                                                <?php the_post_thumbnail( 'medium_large' ); ?>
                                            </div>
                                        <?php endif; ?>

                                        <div class="related-teammate-content">
                                            <h3><?php the_title(); ?></h3>
                                        </div>
                                    </a>

                                <?php endwhile; ?>
                            </div>
                        </section>

                    <?php
                    endif;

                    wp_reset_postdata();

                endif;
                ?>
        </section>