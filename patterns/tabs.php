<?php
if ( ! defined( "ABSPATH" ) ) exit;

/**
 * Title: Tabs
 * Slug: themekickstarter/tabs
 * Categories: themekickstarter
 * Description: Tabbed content using the WordPress 7.1 Tabs block.
 */
?>
<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group">
    <!-- wp:heading {"textAlign":"center"} -->
    <h2 class="wp-block-heading has-text-align-center">What we offer</h2>
    <!-- /wp:heading -->

    <!-- wp:tabs -->
    <div class="wp-block-tabs">
        <!-- wp:tab-list {"tabs":[{"label":"Overview"},{"label":"Details"},{"label":"FAQ"}]} -->
        <div class="wp-block-tab-list" role="tablist"><button type="button" role="tab">Overview</button><button type="button" role="tab">Details</button><button type="button" role="tab">FAQ</button></div>
        <!-- /wp:tab-list -->

        <!-- wp:tab-panels -->
        <div class="wp-block-tab-panels">
            <!-- wp:tab-panel {"anchor":"tab-overview","label":"Overview"} -->
            <section class="wp-block-tab-panel" id="tab-overview" role="tabpanel" tabindex="0">
                <!-- wp:paragraph -->
                <p>Summarize the product or service. Replace this copy with your overview.</p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {"anchor":"tab-details","label":"Details"} -->
            <section class="wp-block-tab-panel" id="tab-details" role="tabpanel" tabindex="0">
                <!-- wp:paragraph -->
                <p>Add specifications, pricing notes, or process details here.</p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->

            <!-- wp:tab-panel {"anchor":"tab-faq","label":"FAQ"} -->
            <section class="wp-block-tab-panel" id="tab-faq" role="tabpanel" tabindex="0">
                <!-- wp:paragraph -->
                <p>Answer a common question. Duplicate the Tabs block or this panel for more items.</p>
                <!-- /wp:paragraph -->
            </section>
            <!-- /wp:tab-panel -->
        </div>
        <!-- /wp:tab-panels -->
    </div>
    <!-- /wp:tabs -->
</div>
<!-- /wp:group -->
