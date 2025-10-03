<?php
/*
Plugin Name: WooCommerce Reviews Carousel
Description: Display latest WooCommerce product reviews in a Swiper.js carousel via shortcode [woo_reviews_carousel].
Version: 1.1.0
Author: Hassan Raza
*/

if ( ! defined( 'ABSPATH' ) ) exit;


function wrc_enqueue_scripts() {
    wp_enqueue_style( 'swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css' );
    wp_enqueue_script( 'swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array('jquery'), null, true );

    wp_add_inline_script( 'swiper-js', "
        document.addEventListener('DOMContentLoaded', function(){
            var swiper = new Swiper('.wooReviewsCarousel', {
                loop: true,
                autoplay: {
                    delay: 3000,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                slidesPerView: 1,
                spaceBetween: 20,
                breakpoints: {
                    768: { slidesPerView: 2 },
                    1024: { slidesPerView: 3 }
                }
            });
        });
    " );
}
add_action( 'wp_enqueue_scripts', 'wrc_enqueue_scripts' );


function wrc_reviews_carousel() {
    $args = array(
        'number'     => 6,
        'status'     => 'approve',
        'post_type'  => 'product',
    );

    $comments = get_comments($args);

    ob_start();

    if ($comments && count($comments) > 0) {
        ?>
        <div class="swiper wooReviewsCarousel">
            <div class="swiper-wrapper">
                <?php foreach ($comments as $comment): 
                    $rating = intval(get_comment_meta( $comment->comment_ID, 'rating', true ));
                    ?>
                    <div class="swiper-slide review-item">
                        <div class="review-box">
                            <p class="review-content">"<?php echo wp_trim_words($comment->comment_content, 20); ?>"</p>
                            <?php if ($rating): ?>
                                <p class="review-rating">
                                    <?php for($i=1; $i<=5; $i++): ?>
                                        <span style="color:<?php echo $i <= $rating ? '#f5a623' : '#ccc'; ?>">★</span>
                                    <?php endfor; ?>
                                </p>
                            <?php endif; ?>
                            <p class="review-author">- <?php echo esc_html($comment->comment_author); ?></p>
                            <a class="review-link" href="<?php echo esc_url(get_comment_link($comment)); ?>">View Product</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-pagination"></div>
        </div>
        <?php
    }
    else{
        echo '<p style="text-align:center; font-style:italic; color:#555;">Currently, no reviews are available.</p>';
    }

    return ob_get_clean();
}
add_shortcode( 'woo_reviews_carousel', 'wrc_reviews_carousel' );

function wrc_custom_styles() {
    ?>
    <style>
        .review-box {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .review-content {
            font-style: italic;
            margin-bottom: 10px;
        }
        .review-author {
            font-weight: bold;
            color: #333;
        }
        .review-rating {
            margin: 5px 0;
            font-size: 18px;
        }
        .review-link {
            display: inline-block;
            margin-top: 10px;
            font-size: 14px;
            color: #0073aa;
            text-decoration: none;
        }
    </style>
    <?php
}
add_action( 'wp_head', 'wrc_custom_styles' );
