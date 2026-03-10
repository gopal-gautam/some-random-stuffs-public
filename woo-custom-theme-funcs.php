<?php

/*
Problem: Product having multiple categories, woocommerce automatically select newest category to show in breadcrumb
Solution: If there is referral category show  that in breadcrumb, otherwise show the first category
*/
function breadcumbs_referred_or_first_gg($main, $terms)
{
    $referer = wp_get_referer();
    $referredTerm = -1;
    $referredTermIndex = -1;

    foreach ($terms as $key => $term) {
        if ($referredTerm != -1) break; // we found it in a previous iteration!

        $ancestors = get_ancestors($term->term_id, 'product_cat');
        array_unshift($ancestors, $term->term_id);

        foreach ($ancestors as $ancestor) {
            if ($referredTerm != -1) break 2; // we found it in a previous iteration!
            $ancestor = get_term($ancestor, 'product_cat');
            $referer_slug = (strpos($referer, '/' . $ancestor->slug . '/'));

            if (!$referer_slug == false) { // it's found in the current level
                $referredTerm = $term->term_id;
                $referredTermIndex = $key;
            }
        }
    }

    // we return either the browsed terms or the primary term
    if ($referredTermIndex != -1) {
        return $terms[$referredTermIndex];
    } else {
        return $terms[array_key_last($terms)];
    }
}

add_filter('woocommerce_breadcrumb_main_term', 'breadcumbs_referred_or_first_gg', 10, 2);



/*
Check if order is local pickup
*/
function order_is_local_pickup($order)
{
    foreach ($order->get_items('shipping') as $shipping_item) {
        $shipping_rate_id = $shipping_item->get_method_id();
        $method_array = explode(':', $shipping_rate_id);
        $shipping_method_id = reset($method_array);
        if ('local_pickup' == $shipping_method_id) {
            return true;
        }
    }

    return false;
}





/*
Description: When customer change the product quantity on single product page, and if the item will go on backorder, show popup
*/
add_action('woocommerce_single_product_summary', 'gg_register_backorder_popup', 31);

function gg_register_backorder_popup()
{
    global $product;
    if (!$product->backorders_allowed()) {
        return;
    }
    $available_quantity = $product->get_stock_quantity();
    if ($available_quantity <= 0) {
        return;
    }
    echo do_shortcode('[button text="backorder message" link="#gg-bo-message" class="hidden"][lightbox id="gg-bo-message" width="600px" padding="20px"]Something wrong. contact support ...[/lightbox]');
?>

    <script>
        var available_quantity_gg = <?php echo $available_quantity; ?>;
        var jq_bo_message_gg = jQuery("#gg-bo-message");
        var jq_qty_btn = jQuery(".qty");


        function update_bo_message() {
            var ordered_quantity_gg = parseInt(jq_qty_btn.val());
            if (ordered_quantity_gg <= available_quantity_gg) return;
            var bo_quantity_gg = ordered_quantity_gg - available_quantity_gg;
            var bo_message_txt_gg = bo_quantity_gg + " of " + ordered_quantity_gg + " items will be on backorder";
            jq_bo_message_gg.text(bo_message_txt_gg);
            jQuery("[href='#gg-bo-message']").click();
        }



        jQuery(function($) {

            $('[name=quantity]').bind('change.render_subtotal', function() {
                update_bo_message();
            });
        });
    </script>
<?php
}




/**
 * Override: woocommerce_maybe_show_product_subcategories from wc-template-functions.php.
 * Purpose: Show label (eg. <CategoryName> Sub-Categories, All <CategoryName> products) above subcategory and product loop
*/
function woocommerce_maybe_show_product_subcategories( $loop_html = '' ) {
    if ( wc_get_loop_prop( 'is_shortcode' ) && ! WC_Template_Loader::in_content_filter() ) {
        return $loop_html;
    }

    $display_type = woocommerce_get_loop_display_mode();

    // If displaying categories, append to the loop.
    if ( 'subcategories' === $display_type || 'both' === $display_type ) {
        if ( !is_shop() ) {
            $current_cat = get_queried_object();
            $current_cat_name = $current_cat->name;
            $loop_html .= "<h3 style='border-bottom: .1em solid black'>$current_cat_name Sub-Categories </h3>";
        }
        ob_start();
        woocommerce_output_product_categories(
            array(
                'parent_id' => is_product_category() ? get_queried_object_id() : 0,
            )
        );
        $loop_html .= ob_get_clean();

        if ( 'subcategories' === $display_type ) {
            wc_set_loop_prop( 'total', 0 );

            // This removes pagination and products from display for themes not using wc_get_loop_prop in their product loops.  @todo Remove in future major version.
            global $wp_query;

            if ( $wp_query->is_main_query() ) {
                $wp_query->post_count    = 0;
                $wp_query->max_num_pages = 0;
            }
        }
        
        if( 'both' === $display_type )
        {
            $loop_html .= "<h3 class='show-product-loop-header-gg mt' style='border-bottom: .1em solid black'>All $current_cat_name products </h3>";
        }
    }

    return $loop_html;
}

/**
 * Purpose: Hide outofstock products from product lists --- DISCARDED: Option available in wc > settings > products > inventory > do not show out of ...
 */
add_filter('woocommerce_product_query_meta_query', 'gg_wc_filter_out_outofstock_products', 20);
function gg_wc_filter_out_outofstock_products( $meta_query )
{
    // stock status: 'instock', 'outofstock', 'onbackorder'
    $meta_query[] = array(
        'key'           => '_stock_status',
        'value'         => 'outofstock',
        'compare'       => '!='
    );
    return $meta_query;
}


/*
Embed Google book preview
*/
function gg_embed_google_books( $atts ){
    extract(shortcode_atts(array(
        "id" => '',
        "width"  => '600',
        "height" => '900',
    ), $atts));

    return '
    <div id="viewerCanvas" style="width: '.$width.'px; height: '.$height.'px"></div>
    <script type="text/javascript" src="https://www.google.com/jsapi"></script>
    <script type="text/javascript">
      google.load("books", "0");
     
      function alertNotFound() {
        console.log("could not embed the book!");
      }

      function removePreviewFooter()
      {
        $("#viewerCanvas > div > div:nth-child(2)").css("display","none");
      }
  
      function initialize() {
        var display_options = {showLinkChrome: false};
        var viewer = new google.books.DefaultViewer(document.getElementById("viewerCanvas"), display_options);
        viewer.load("'.$id.'", alertNotFound, removePreviewFooter);
        
      }
     
      google.setOnLoadCallback(initialize);
    </script>
    ';

    // Return html code: javascript library previewlib.js embedding code + call to function created above with id, width and height
 
    return '<script type="text/javascript" src="https://books.google.com/books/previewlib.js"></script>
        <script type="text/javascript">
		GBS_setViewerOptions({showLinkChrome: false});
        GBS_insertEmbeddedViewer("'.$id.'", '.$width.','.$height.');
        </script>';   
	
	
}