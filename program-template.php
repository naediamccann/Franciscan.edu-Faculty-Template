<?php
/**
 * Team single post template.
 * @since 1.0.0
 * @package The7\Templates
 */
?>


<?php

if ( get_post_meta( $post->ID, 'fran_editor_toggle', true) != '' ) {

?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>

    <title><?php wp_title(''); ?></title>
    <!--<title>MBA Program Meta Title | Franciscan University of Steubenville</title>-->

    <?php 
    if ((is_category()) || (is_tag()) || (is_archive())) {
        ?><meta name="robots" content="noindex"><?php
    }

    if ( get_post_meta($post->ID, '_genesis_noindex', true) ) {
        ?><meta name="robots" content="noindex"><?php
    }
    ?>

    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width" scale="1">


    <?php 

    // === META SETTINGS FROM SEO FRAMEWORK PLUGIN =======
    if ( get_post_meta($post->ID, '_genesis_description', true) != '' ) {
        ?><meta name="description" content="<?php echo get_post_meta($post->ID, '_genesis_description', true); ?>" /><?php
    }
    ?>

    <meta property="og:type" content="website" />
    <meta property="og:locale" content="en_US" />
    <meta property="og:site_name" content="<?php echo get_bloginfo( 'name' ); ?>" />

    <?php 
    // OG meta
    if ( get_post_meta($post->ID, '_genesis_title', true) != '' ) {
        ?><meta property="og:title" content="<?php echo get_post_meta($post->ID, '_open_graph_title', true); ?>" /><?php
    }
    ?>

    <?php
    if ( get_post_meta($post->ID, '_open_graph_description', true) != '' ) {
        ?><meta property="og:description" content="<?php echo get_post_meta($post->ID, '_open_graph_description', true); ?>" /><?php
    }
    ?>
    
    <meta property="og:url" content="<?php echo get_the_permalink(); ?>" />
    <meta name="twitter:card" content="summary_large_image" />

    <?php 
    // Twitter meta
    if ( get_post_meta($post->ID, '_twitter_title', true) != '' ) {
        ?><meta name="twitter:title" content="<?php echo get_post_meta($post->ID, '_twitter_title', true); ?>" /><?php
    }
    ?>

    <?php
    if ( get_post_meta($post->ID, '_twitter_description', true) != '' ) {
        ?><meta name="twitter:description" content="<?php echo get_post_meta($post->ID, '_twitter_description', true); ?>" /><?php
    }
    ?>


    <!-- === Addsearch ======= -->
    <meta name="addsearch-custom-field" data-type="text" content="pageurl=franciscan;">

    <?php

    // AddSearch Fields
    $global_meta_exclusion = get_post_meta( $post->ID, 'search_excluded', true );
    $global_meta_key_rating = get_post_meta( $post->ID, 'search_rating', true );
    $global_meta_keywords = get_post_meta( $post->ID, 'search_keywords', true );
    $global_meta_additional_keywords = get_post_meta( $post->ID, 'additional-keywords', true );
    $global_meta_excerpt = get_post_meta( $post->ID, 'search_excerpt', true );

    $cattype_fields = get_post_meta( $post->ID, 'cattype_fields', true );

    // Exclude post from AddSearch bot
    if ($global_meta_exclusion == '1') {
        echo '<meta name="AddSearchBot" content="noindex" />';
    }

    // Post keyword rating
    if ($global_meta_key_rating != '') {
        echo '<meta name="addsearch-custom-field" data-type="integer" content="keyrating=' . $global_meta_key_rating . ';"/>';
    }

    // appropriately add keywords
    if ($global_meta_keywords != '') {
        $global_meta_keywords_exploded = explode(',', $global_meta_keywords);
        $global_meta_keywords_imploded = implode(', ', $global_meta_keywords_exploded);

        echo '<meta name="keywords" content="' . $global_meta_keywords_imploded . '" />';
    }


    foreach( $cattype_fields as $cat_field ) {
        ?> <meta name="addsearch-custom-field" data-type="text" content="cattype=<?php echo $cat_field; ?>;"> <?php
    }

    ?>


    <link rel="icon" href="https://franciscan.edu/wp-content/uploads/2019/11/Favicon_152.jpg">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/269f123423.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://use.typekit.net/utn5jle.css">

    <link rel='stylesheet' href='/wp-admin/load-styles.php?c=1&amp;&amp;load%5Bchunk_0%5D=dashicons&amp;ver=6.7.1' media='all' />

    <link rel="stylesheet" href="https://fran-css.pages.dev/assets/boot-min.css">
    <link rel="stylesheet" href="https://fran-css.pages.dev/assets/fran-min.css?v=1.0.1">
    <link rel="stylesheet" href="<?php echo get_theme_file_uri() . '/assets/css/header.css?v=1.0.0'; ?>">

    <?php 
    // custom CSS
    echo '<style>';
    if ( get_post_meta( $post->ID, 'fran_custom_css_editor', true) != '' ) {
        echo stripslashes(html_entity_decode( get_post_meta( $post->ID, 'fran_custom_css_editor', true) ));
    }
    echo '</style>';
    ?>

    <style>
        body {
            padding: 0;
            margin: 0;
        }
        .alt-wp-admin-bar {
            display: flex;
            align-items: center;
            background-color: #1d2327;
            height: 32px;
            position: fixed;
            left: 0;
            top: 0;
            width: 100%;
            margin: 0;
            padding: 0;
            z-index: 99;
        }
        .alt-wp-admin-bar li {
            display: inline-block;
            margin: 0;
        }
        .alt-wp-admin-bar a {
            color: #f0f0f1;
            text-decoration: none;
            font-size: 13px;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
            padding: 0 8px;
            height: 32px;
            display: flex;
            align-items: center;
        }
        .alt-wp-admin-bar a:hover {
            background-color: #2c3338;
            color: #72aee6;
        }
    </style>


    <!-- == linkedin == -->
    <script type="text/javascript">
        _linkedin_partner_id = "6082676";
        window._linkedin_data_partner_ids = window._linkedin_data_partner_ids || [];
        window._linkedin_data_partner_ids.push(_linkedin_partner_id);
        </script><script type="text/javascript">
        (function(l) {
        if (!l){window.lintrk = function(a,b){window.lintrk.q.push([a,b])};
        window.lintrk.q=[]}
        var s = document.getElementsByTagName("script")[0];
        var b = document.createElement("script");
        b.type = "text/javascript";b.async = true;
        b.src = "https://snap.licdn.com/li.lms-analytics/insight.min.js";
        s.parentNode.insertBefore(b, s);})(window.lintrk);
        </script>
        <noscript>
        <img height="1" width="1" style="display:none;" alt="" src="https://px.ads.linkedin.com/collect/?pid=6082676&fmt=gif" />
        </noscript>
   
        <!-- == Clarity == -->
    <script type="text/javascript">
        (function(c,l,a,r,i,t,y){
            c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
            t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
            y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
        })(window, document, "clarity", "script", "muiflbljf2");
    </script>

    <!-- == Ping == -->
    <script async="async" src=https://encounter.franciscan.edu/ping>/**/</script>

    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
        w[l] = w[l] || [];
        w[l].push({ "gtm.start": new Date().getTime(), event: "gtm.js" });
        var f = d.getElementsByTagName(s)[0],
            j = d.createElement(s),
            dl = l != "dataLayer" ? "&l=" + l : "";
        j.async = true;
        j.src = "https://www.googletagmanager.com/gtm.js?id=" + i + dl;
        f.parentNode.insertBefore(j, f);
        })(window, document, "script", "dataLayer", "GTM-M4R7MDF");
    </script>
  <!-- End Google Tag Manager -->


    <!-- Global Site Tag (gtag.js) - Google Analytics -->
    <script>
        (function(i, s, o, g, r, a, m) {
        i["GoogleAnalyticsObject"] = r;
        (i[r] =
            i[r] ||
            function() {
            (i[r].q = i[r].q || []).push(arguments);
            }),
            (i[r].l = 1 * new Date());
        (a = s.createElement(o)), (m = s.getElementsByTagName(o)[0]);
        a.async = 1;
        a.src = g;
        m.parentNode.insertBefore(a, m);
        })(
        window,
        document,
        "script",
        "https://www.google-analytics.com/analytics.js",
        "ga"
        );
        ga("create", "UA-5819863-1", "auto");
        ga("send", "pageview");
        ga("send", "event", "Videos", "play", "Lent Campaign");
    </script>


    <!-- GA Click tracking -->
    <script type="text/javascript">
        (function(window) {
        "use strict";
        //jQuery Filter Ref: http://api.jquery.com/filter/
        jQuery(function($) {
            //Track Downloads
            var exts = "doc*|xls*|ppt*|pdf|zip|rar|exe|mp3";
            var regExt = new RegExp(".*.(" + exts + ")(?.*)?$");
            $("a")
            .filter(function() {
                //include only internal links
                if (this.hostname && this.hostname === window.location.hostname) {
                return this.href.match(regExt);
                }
            })
            .prop("download", "") //force download of these files
            .click(function() {
                logClickEvent("Downloads", this.href);
            });
            //Track Mailto links
            $('a[href^="mailto"]').click(function() {
            //href should not include 'mailto'
            logClickEvent("Email", this.href.replace("mailto:", "").toLowerCase());
            });
            //Track Outbound Links
            $('a[href^="http"]')
            .filter(function() {
                return this.hostname && this.hostname !== window.location.hostname;
            })
            .prop("target", "_blank") // make sure these links open in new tab
            .click(function(e) {
                logClickEvent("Outbound", this.href);
            });
        });
        /**
         * Detect Analytics type and send event
         * @ref https://support.google.com/analytics/answer/1033068
         * @param category string
         * @param label string
         */
        function logClickEvent(category, label) {
            if (window.ga && ga.create) {
            //Universal event tracking
            //https://developers.google.com/analytics/devguides/collection/analyticsjs/events
            ga("send", "event", category, "click", label, {
                nonInteraction: true
            });
            } else if (window._gaq && _gaq._getAsyncTracker) {
            //classic event tracking
            //https://developers.google.com/analytics/devguides/collection/gajs/eventTrackerGuide
            _gaq.push(["_trackEvent", category, "click", label, 1, true]);
            } else {
            console.info("Google analytics not found in this page");
            }
        }
        })(window);
    </script>

    <!-- Facebook -->
    <script>
        !(function(f, b, e, v, n, t, s) {
        if (f.fbq) return;
        n = f.fbq = function() {
            n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments);
        };
        if (!f._fbq) f._fbq = n;
        n.push = n;
        n.loaded = !0;
        n.version = "2.0";
        n.queue = [];
        t = b.createElement(e);
        t.async = !0;
        t.src = v;
        s = b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t, s);
        })(
        window,
        document,
        "script",
        "https://connect.facebook.net/en_US/fbevents.js"
        );
        fbq("init", "927094344012164");
        fbq("track", "PageView");
        fbq("track", "ViewContent");
        fbq("track", "Lead");
    </script>
    <noscript>
        <img
        height="1"
        width="1"
        src="https://www.facebook.com/tr?id=927094344012164&ev=PageView
    &noscript=1"
    />
    </noscript>


</head>

<body>

    <?php 
    // === HEADER ============= //
    if ( get_post_meta( $post->ID, 'fran_page_header_type', true) == '' || get_post_meta( $post->ID, 'fran_page_header_type', true) == 'main' ) { 
    ?>

    <div id="headerOffset"></div>
    <header style="position: relative;">
    <?php 
        get_template_part( 'template-parts/header/header-full-desktop' ); 
        get_template_part( 'template-parts/header/header-full-mobile' ); 
    ?>
    </header>
    <?php } 

    else if ( get_post_meta( $post->ID, 'fran_page_header_type', true) == 'program_minimal' ) {

        get_template_part( 'template-parts/header/header-compact' );

    }
    
    
    ?>

    <!-- Alt WP Header -->
    <?php if ( is_user_logged_in() ) { ?>
        <ul class="alt-wp-admin-bar">
            <li>
                <a href="<?php echo get_dashboard_url(); ?>"><span class="dashicons dashicons-performance"></span> <span style="margin-left: 2px;"><?php echo get_bloginfo('name'); ?></span></a>
            </li>
            <li>
                <a href="<?php echo get_edit_post_link(); ?>">Edit Page</a>
            </li>
        </ul>
    <?php } ?>

    <main>
        <?php

defined( 'ABSPATH' ) || exit;

$name       = get_field( 'name' );
$tdr        = get_field( 'title_department_role' );
$phone      = get_field( 'phone_' );
$email      = get_field( 'email' );
$photo      = get_field( 'photo' ); // URL.
$overview   = get_field( 'overview' );
$bio        = get_field( 'bio' );
$education  = get_field( 'education' );
$research   = get_field( 'research' );
$experience = get_field( 'experience' );
$pub        = get_field( 'publications' );

if ( $name && $photo && $overview ) :
	do_action( 'presscore_before_post_content' );
	?>

	<style>
		.faculty-profile {
			width: 100%;
		}

		.faculty-hero {
			display: flex;
			gap: 32px;
			width: 100%;
			padding: 0 2em 2em;
			box-sizing: border-box;
			background: linear-gradient(to bottom, #FDF0DF 0%, #FDF0DF 80%, #fff 80%);
		}

		.faculty-photo-column {
			flex: 0 0 300px;
			text-align: center;
		}

		.faculty-content-column {
			flex: 1 1 auto;
		}

		.faculty-hero h1 {
			color: var(--fran-green, #21412A);
			font-family: 'bennet-banner', 'Bennet Banner', serif;
			font-size: 2.5em;
			text-align: left;
			margin-bottom: 0;
			padding-bottom: 8px;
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
			margin-bottom: 40px;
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
			width: 100%;
			object-fit: cover;
			padding-bottom: 2em;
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
			gap: 32px;
			width: 100%;
			padding: 0 2em;
			box-sizing: border-box;
		}

		.related-links {
			border-right: 2px #FAB45E solid;
			padding-right: 24px;
		}

		.related-links h3,
		.overview h3 {
			color: #21412A;
			font-family: 'Bennet Banner', serif;
			font-size: 32px;
			font-style: normal;
			font-weight: 700;
			line-height: 32px;
		}

		.faculty-related-links ul {
			list-style: none;
			padding-left: 0;
			margin-left: 0;
		}

		.faculty-related-links li {
			padding-top: 15px;
			border: none;
			margin: 0;
		}

		.faculty-accordion {
			padding: 2em 0;
		}

		.faculty-accordion details {
			border-radius: 5px;
			border-left: var(--fran-gold, #FAB45E) 8px solid;
			background-color: #f8f8f8;
			margin-bottom: 15px;
			padding: 14px 20px;
		}

		.faculty-accordion summary {
			list-style: none;
			cursor: pointer;
			display: flex;
			justify-content: space-between;
			align-items: center;
			color: var(--Dark-Blue, #07647D);
			font-family: 'Objektiv Mk1', sans-serif;
			font-size: 24px;
			font-style: normal;
			font-weight: 700;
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
			padding-top: 14px;
		}

		@media only screen and (max-width: 769px) {
			.faculty-hero {
				flex-direction: column-reverse;
				padding: 0 1.5em 2em;
			}

			.faculty-photo-column {
				flex-basis: auto;
			}

			.faculty-hero h1 {
				font-size: 2em;
			}
		}

		@media only screen and (max-width: 1024px) {
			.faculty-main {
				grid-template-columns: 1fr;
				padding: 0 1.5em;
			}

			.related-links {
				border-right: none;
				border-bottom: 2px #FAB45E solid;
				padding-right: 0;
				padding-bottom: 24px;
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
						<p><i class="fas fa-envelope" aria-hidden="true"></i> <a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a></p>
					<?php endif; ?>
				</div>
			</div>
		</section>

		<section class="faculty-main">
			<aside class="related-links">
				<h3>Related Links</h3>
				<nav class="faculty-related-links" aria-label="Faculty related links">
					<ul class="menu">
						<li><a href="https://franciscan.edu/financial-aid/">Tuition &amp; Financial Aid</a></li>
						<li><a href="https://franciscan.edu/undergraduate-draft/">Undergraduate Admissions</a></li>
						<li><a href="https://franciscan.edu/online-admissions/">Online Admissions</a></li>
					</ul>
				</nav>
			</aside>

			<div class="overview">
				<h3>Overview</h3>
				<?php echo wp_kses_post( $overview ); ?>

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

<?php endif; ?>

    </main>


    <?php 

    // === FOOTER ============= //

    if ( get_post_meta( $post->ID, 'fran_page_footer_type', true) == '' || get_post_meta( $post->ID, 'fran_page_footer_type', true) == 'main' ) { 

        get_template_part( 'template-parts/footer/footer-standard' );

    } 
    else if ( get_post_meta( $post->ID, 'fran_page_footer_type', true) == 'program_minimal' ) {

        get_template_part( 'template-parts/footer/footer-compact' );

    }
    ?>

    <script src="<?php echo get_theme_file_uri() . '/assets/js/header.js'; ?>"></script>

</body>

<script src="https://fran-css.pages.dev/assets/script-min.js?v=1.0.0"></script>

</html>



<?php } else { ?>

<?php

defined( 'ABSPATH' ) || exit;

$config = presscore_config();
$config->set( 'template', 'page' );

get_header();
?>

<?php if ( presscore_is_content_visible() ) : ?>

	<div id="content" class="content" role="main">

		<?php
		if ( have_posts() ) {
			while ( have_posts() ) {
				the_post();
				do_action( 'presscore_before_loop' );
				the_content();
				wp_link_pages(
					array(
						'before' => '<div class="page-links">' . __( 'Pages:', 'the7mk2' ),
						'after'  => '</div>',
					)
				);
				the7_display_post_share_buttons( 'page' );
				comments_template( '', true );
			}
		} else {
			get_template_part( 'no-results', 'page' );
		}
		?>

	</div><!-- #content -->

	<?php do_action( 'presscore_after_content' ); ?>

<?php endif; ?>

<?php get_footer(); ?>

<?php } ?>