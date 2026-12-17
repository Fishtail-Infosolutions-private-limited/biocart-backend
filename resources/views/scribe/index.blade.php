<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>biocart API Documentation</title>

    <link href="https://fonts.googleapis.com/css?family=Open+Sans&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.style.css") }}" media="screen">
    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.print.css") }}" media="print">

    <script src="https://cdn.jsdelivr.net/npm/lodash@4.17.10/lodash.min.js"></script>

    <link rel="stylesheet"
          href="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/styles/obsidian.min.css">
    <script src="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/highlight.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jets/0.14.1/jets.min.js"></script>

    <style id="language-style">
        /* starts out as display none and is replaced with js later  */
                    body .content .bash-example code { display: none; }
                    body .content .javascript-example code { display: none; }
            </style>

    <script>
        var tryItOutBaseUrl = "http://localhost:8000";
        var useCsrf = Boolean();
        var csrfUrl = "/sanctum/csrf-cookie";
    </script>
    <script src="{{ asset("/vendor/scribe/js/tryitout-5.11.0.js") }}"></script>

    <script src="{{ asset("/vendor/scribe/js/theme-default-5.11.0.js") }}"></script>

</head>

<body data-languages="[&quot;bash&quot;,&quot;javascript&quot;]">

<a href="#" id="nav-button">
    <span>
        MENU
        <img src="{{ asset("/vendor/scribe/images/navbar.png") }}" alt="navbar-image"/>
    </span>
</a>
<div class="tocify-wrapper">
    
            <div class="lang-selector">
                                            <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                            <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                    </div>
    
    <div class="search">
        <input type="text" class="search" id="input-search" placeholder="Search">
    </div>

    <div id="toc">
                    <ul id="tocify-header-introduction" class="tocify-header">
                <li class="tocify-item level-1" data-unique="introduction">
                    <a href="#introduction">Introduction</a>
                </li>
                            </ul>
                    <ul id="tocify-header-authenticating-requests" class="tocify-header">
                <li class="tocify-item level-1" data-unique="authenticating-requests">
                    <a href="#authenticating-requests">Authenticating requests</a>
                </li>
                            </ul>
                    <ul id="tocify-header-endpoints" class="tocify-header">
                <li class="tocify-item level-1" data-unique="endpoints">
                    <a href="#endpoints">Endpoints</a>
                </li>
                                    <ul id="tocify-subheader-endpoints" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="endpoints-GETapi-test">
                                <a href="#endpoints-GETapi-test">GET api/test</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-forgot-password">
                                <a href="#endpoints-POSTapi-forgot-password">POST api/forgot-password</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-reset-password">
                                <a href="#endpoints-POSTapi-reset-password">POST api/reset-password</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-verify-reset-token">
                                <a href="#endpoints-POSTapi-verify-reset-token">POST api/verify-reset-token</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-products">
                                <a href="#endpoints-GETapi-products">List products (with filters).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-products--product_id-">
                                <a href="#endpoints-GETapi-products--product_id-">Show a single product (public).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-products-slug--slug-">
                                <a href="#endpoints-GETapi-products-slug--slug-">GET api/products/slug/{slug}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-click--affiliateLink_id-">
                                <a href="#endpoints-GETapi-click--affiliateLink_id-">GET api/click/{affiliateLink_id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-categories">
                                <a href="#endpoints-GETapi-categories">List all active categories.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-categories--category_id-">
                                <a href="#endpoints-GETapi-categories--category_id-">Show a single category.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-influencers--username--profile">
                                <a href="#endpoints-GETapi-influencers--username--profile">Get all products (paginated) with influencer profile.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-influencers--username--featured">
                                <a href="#endpoints-GETapi-influencers--username--featured">Get featured products (max 6) with influencer profile.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-influencers--username--trending">
                                <a href="#endpoints-GETapi-influencers--username--trending">Get trending products (max 6) with influencer profile.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-influencers--username--search">
                                <a href="#endpoints-GETapi-influencers--username--search">Search products of an influencer by keyword.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-banners">
                                <a href="#endpoints-GETapi-banners">Get active banners (public).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-home">
                                <a href="#endpoints-GETapi-home">Get homepage data (public) with caching.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-search">
                                <a href="#endpoints-GETapi-search">GET api/search</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-public-collections">
                                <a href="#endpoints-GETapi-public-collections">GET api/public/collections</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-public-collections--collection_id-">
                                <a href="#endpoints-GETapi-public-collections--collection_id-">Public: Get a single collection with its products.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-register">
                                <a href="#endpoints-POSTapi-register">Register a new user (default role: influencer)</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-login">
                                <a href="#endpoints-POSTapi-login">Login with email/password (only if email verified)</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-email-verify--id---hash-">
                                <a href="#endpoints-GETapi-email-verify--id---hash-">GET api/email/verify/{id}/{hash}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-email-resend-by-email">
                                <a href="#endpoints-POSTapi-email-resend-by-email">POST api/email/resend-by-email</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-email-resend">
                                <a href="#endpoints-POSTapi-email-resend">POST api/email/resend</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-logout">
                                <a href="#endpoints-POSTapi-logout">Logout (revoke current token)</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-me">
                                <a href="#endpoints-GETapi-me">Get authenticated user</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-profile">
                                <a href="#endpoints-GETapi-profile">Get the authenticated user's profile.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-change-password">
                                <a href="#endpoints-POSTapi-change-password">POST api/change-password</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-my-products">
                                <a href="#endpoints-GETapi-my-products">Get products for the authenticated influencer.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-products">
                                <a href="#endpoints-POSTapi-products">Store a new product (Influencer only).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-PUTapi-products--product_id-">
                                <a href="#endpoints-PUTapi-products--product_id-">Update a product (Influencer or Admin).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-DELETEapi-products--product_id-">
                                <a href="#endpoints-DELETEapi-products--product_id-">Delete a product (Influencer or Admin).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-products-reorder">
                                <a href="#endpoints-POSTapi-products-reorder">Reorder products (Influencer only).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-products--product_id--toggle-featured">
                                <a href="#endpoints-POSTapi-products--product_id--toggle-featured">Toggle featured status (Influencer only).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-products--product_id--toggle-trending">
                                <a href="#endpoints-POSTapi-products--product_id--toggle-trending">Toggle trending status (Influencer only).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-products--product_id--toggle-active">
                                <a href="#endpoints-POSTapi-products--product_id--toggle-active">Toggle active/hidden status (Influencer only).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-products--product_id--affiliate-links">
                                <a href="#endpoints-GETapi-products--product_id--affiliate-links">Get all affiliate links for a product (influencer only)</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-products--product_id--affiliate-links">
                                <a href="#endpoints-POSTapi-products--product_id--affiliate-links">Store a new affiliate link for a product.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-affiliate-links--affiliateLink_id-">
                                <a href="#endpoints-GETapi-affiliate-links--affiliateLink_id-">Show a specific affiliate link.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-PUTapi-affiliate-links--affiliateLink_id-">
                                <a href="#endpoints-PUTapi-affiliate-links--affiliateLink_id-">Update an affiliate link.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-DELETEapi-affiliate-links--affiliateLink_id-">
                                <a href="#endpoints-DELETEapi-affiliate-links--affiliateLink_id-">Delete an affiliate link.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-collections">
                                <a href="#endpoints-GETapi-collections">Get influencer's collections (authenticated).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-collections">
                                <a href="#endpoints-POSTapi-collections">Create a new collection.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-collections--collection_id-">
                                <a href="#endpoints-GETapi-collections--collection_id-">Show a single collection (only if owned).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-PUTapi-collections--collection_id-">
                                <a href="#endpoints-PUTapi-collections--collection_id-">Update a collection.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-DELETEapi-collections--collection_id-">
                                <a href="#endpoints-DELETEapi-collections--collection_id-">Delete a collection (removes pivot records too).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-collections--collection_id--products">
                                <a href="#endpoints-POSTapi-collections--collection_id--products">Add products to a collection.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-DELETEapi-collections--collection_id--products--productId-">
                                <a href="#endpoints-DELETEapi-collections--collection_id--products--productId-">Remove a specific product from a collection.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-collections--collection_id--reorder">
                                <a href="#endpoints-POSTapi-collections--collection_id--reorder">Reorder products within a collection.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-analytics">
                                <a href="#endpoints-GETapi-analytics">Get overall analytics for the authenticated influencer.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-analytics-products">
                                <a href="#endpoints-GETapi-analytics-products">Get product-wise analytics (most clicked products).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-analytics-daily">
                                <a href="#endpoints-GETapi-analytics-daily">Get daily clicks for chart (last X days).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-analytics-stores">
                                <a href="#endpoints-GETapi-analytics-stores">Get store performance (Amazon vs Walmart vs Daraz).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-analytics-top-products">
                                <a href="#endpoints-GETapi-analytics-top-products">Get top performing products (featured).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-analytics-countries">
                                <a href="#endpoints-GETapi-analytics-countries">Get clicks by country.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-analytics-devices">
                                <a href="#endpoints-GETapi-analytics-devices">Get clicks by device/browser.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-admin-dashboard">
                                <a href="#endpoints-GETapi-admin-dashboard">GET api/admin/dashboard</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-admin-users">
                                <a href="#endpoints-GETapi-admin-users">GET api/admin/users</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-admin-users--user_id-">
                                <a href="#endpoints-GETapi-admin-users--user_id-">GET api/admin/users/{user_id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-admin-users-influencer">
                                <a href="#endpoints-POSTapi-admin-users-influencer">POST api/admin/users/influencer</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-PUTapi-admin-users--user_id--suspend">
                                <a href="#endpoints-PUTapi-admin-users--user_id--suspend">PUT api/admin/users/{user_id}/suspend</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-DELETEapi-admin-users--user_id-">
                                <a href="#endpoints-DELETEapi-admin-users--user_id-">DELETE api/admin/users/{user_id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-PUTapi-admin-users--user_id--role">
                                <a href="#endpoints-PUTapi-admin-users--user_id--role">PUT api/admin/users/{user_id}/role</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-PUTapi-admin-users--user_id--profile">
                                <a href="#endpoints-PUTapi-admin-users--user_id--profile">PUT api/admin/users/{user_id}/profile</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-admin-users--user_id--reset-password">
                                <a href="#endpoints-POSTapi-admin-users--user_id--reset-password">Reset influencer password (Admin only).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-admin-products">
                                <a href="#endpoints-GETapi-admin-products">GET api/admin/products</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-DELETEapi-admin-products--product_id-">
                                <a href="#endpoints-DELETEapi-admin-products--product_id-">DELETE api/admin/products/{product_id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-admin-users--user_id--products">
                                <a href="#endpoints-GETapi-admin-users--user_id--products">GET api/admin/users/{user_id}/products</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-admin-users--user_id--collections">
                                <a href="#endpoints-GETapi-admin-users--user_id--collections">GET api/admin/users/{user_id}/collections</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-admin-users--user_id--products">
                                <a href="#endpoints-POSTapi-admin-users--user_id--products">POST api/admin/users/{user_id}/products</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-PUTapi-admin-products--product_id-">
                                <a href="#endpoints-PUTapi-admin-products--product_id-">PUT api/admin/products/{product_id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-admin-products--product_id--toggle-featured">
                                <a href="#endpoints-POSTapi-admin-products--product_id--toggle-featured">POST api/admin/products/{product_id}/toggle-featured</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-admin-products--product_id--toggle-trending">
                                <a href="#endpoints-POSTapi-admin-products--product_id--toggle-trending">POST api/admin/products/{product_id}/toggle-trending</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-admin-products--product_id--toggle-active">
                                <a href="#endpoints-POSTapi-admin-products--product_id--toggle-active">POST api/admin/products/{product_id}/toggle-active</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-admin-products--product_id--affiliate-links">
                                <a href="#endpoints-GETapi-admin-products--product_id--affiliate-links">GET api/admin/products/{product_id}/affiliate-links</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-admin-products--product_id--affiliate-links">
                                <a href="#endpoints-POSTapi-admin-products--product_id--affiliate-links">POST api/admin/products/{product_id}/affiliate-links</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-PUTapi-admin-affiliate-links--affiliateLink_id-">
                                <a href="#endpoints-PUTapi-admin-affiliate-links--affiliateLink_id-">PUT api/admin/affiliate-links/{affiliateLink_id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-DELETEapi-admin-affiliate-links--affiliateLink_id-">
                                <a href="#endpoints-DELETEapi-admin-affiliate-links--affiliateLink_id-">DELETE api/admin/affiliate-links/{affiliateLink_id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-admin-users--user_id--collections">
                                <a href="#endpoints-POSTapi-admin-users--user_id--collections">POST api/admin/users/{user_id}/collections</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-PUTapi-admin-collections--collection_id-">
                                <a href="#endpoints-PUTapi-admin-collections--collection_id-">PUT api/admin/collections/{collection_id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-DELETEapi-admin-collections--collection_id-">
                                <a href="#endpoints-DELETEapi-admin-collections--collection_id-">DELETE api/admin/collections/{collection_id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-admin-collections--collection_id--products">
                                <a href="#endpoints-POSTapi-admin-collections--collection_id--products">POST api/admin/collections/{collection_id}/products</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-DELETEapi-admin-collections--collection_id--products--productId-">
                                <a href="#endpoints-DELETEapi-admin-collections--collection_id--products--productId-">DELETE api/admin/collections/{collection_id}/products/{productId}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-admin-collections--collection_id--reorder">
                                <a href="#endpoints-POSTapi-admin-collections--collection_id--reorder">POST api/admin/collections/{collection_id}/reorder</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-admin-categories">
                                <a href="#endpoints-POSTapi-admin-categories">Create a new category (Admin only).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-PUTapi-admin-categories--category_id-">
                                <a href="#endpoints-PUTapi-admin-categories--category_id-">Update a category (Admin only).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-DELETEapi-admin-categories--category_id-">
                                <a href="#endpoints-DELETEapi-admin-categories--category_id-">Delete a category (Admin only).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-admin-banners">
                                <a href="#endpoints-POSTapi-admin-banners">Create a new banner (Admin only).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-PUTapi-admin-banners--banner_id-">
                                <a href="#endpoints-PUTapi-admin-banners--banner_id-">Update a banner (Admin only).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-DELETEapi-admin-banners--banner_id-">
                                <a href="#endpoints-DELETEapi-admin-banners--banner_id-">Delete a banner (Admin only).</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-admin-analytics">
                                <a href="#endpoints-GETapi-admin-analytics">GET api/admin/analytics</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-admin-activity-logs">
                                <a href="#endpoints-GETapi-admin-activity-logs">GET api/admin/activity-logs</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-admin-users--user_id--products-reorder">
                                <a href="#endpoints-POSTapi-admin-users--user_id--products-reorder">POST api/admin/users/{user_id}/products/reorder</a>
                            </li>
                                                                        </ul>
                            </ul>
            </div>

    <ul class="toc-footer" id="toc-footer">
                    <li style="padding-bottom: 5px;"><a href="{{ route("scribe.postman") }}">View Postman collection</a></li>
                            <li style="padding-bottom: 5px;"><a href="{{ route("scribe.openapi") }}">View OpenAPI spec</a></li>
                <li><a href="http://github.com/knuckleswtf/scribe">Documentation powered by Scribe ✍</a></li>
    </ul>

    <ul class="toc-footer" id="last-updated">
        <li>Last updated: September 2, 2026</li>
    </ul>
</div>

<div class="page-wrapper">
    <div class="dark-box"></div>
    <div class="content">
        <h1 id="introduction">Introduction</h1>
<aside>
    <strong>Base URL</strong>: <code>http://localhost:8000</code>
</aside>
<pre><code>This documentation aims to provide all the information you need to work with our API.

&lt;aside&gt;As you scroll, you'll see code examples for working with the API in different programming languages in the dark area to the right (or as part of the content on mobile).
You can switch the language used with the tabs at the top right (or from the nav menu at the top left on mobile).&lt;/aside&gt;</code></pre>

        <h1 id="authenticating-requests">Authenticating requests</h1>
<p>This API is not authenticated.</p>

        <h1 id="endpoints">Endpoints</h1>

    

                                <h2 id="endpoints-GETapi-test">GET api/test</h2>

<p>
</p>



<span id="example-requests-GETapi-test">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/test" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/test"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-test">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;API is working&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-test" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-test"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-test"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-test" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-test">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-test" data-method="GET"
      data-path="api/test"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-test', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-test"
                    onclick="tryItOut('GETapi-test');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-test"
                    onclick="cancelTryOut('GETapi-test');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-test"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/test</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-test"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-test"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-POSTapi-forgot-password">POST api/forgot-password</h2>

<p>
</p>



<span id="example-requests-POSTapi-forgot-password">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/forgot-password" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"email\": \"gbailey@example.net\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/forgot-password"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "email": "gbailey@example.net"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-forgot-password">
</span>
<span id="execution-results-POSTapi-forgot-password" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-forgot-password"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-forgot-password"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-forgot-password" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-forgot-password">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-forgot-password" data-method="POST"
      data-path="api/forgot-password"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-forgot-password', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-forgot-password"
                    onclick="tryItOut('POSTapi-forgot-password');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-forgot-password"
                    onclick="cancelTryOut('POSTapi-forgot-password');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-forgot-password"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/forgot-password</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-forgot-password"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-forgot-password"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-forgot-password"
               value="gbailey@example.net"
               data-component="body">
    <br>
<p>Must be a valid email address. Must match an existing stored value. Example: <code>gbailey@example.net</code></p>
        </div>
        </form>

                    <h2 id="endpoints-POSTapi-reset-password">POST api/reset-password</h2>

<p>
</p>



<span id="example-requests-POSTapi-reset-password">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/reset-password" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"email\": \"gbailey@example.net\",
    \"token\": \"architecto\",
    \"password\": \"]|{+-0pBNvYg\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/reset-password"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "email": "gbailey@example.net",
    "token": "architecto",
    "password": "]|{+-0pBNvYg"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-reset-password">
</span>
<span id="execution-results-POSTapi-reset-password" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-reset-password"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-reset-password"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-reset-password" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-reset-password">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-reset-password" data-method="POST"
      data-path="api/reset-password"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-reset-password', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-reset-password"
                    onclick="tryItOut('POSTapi-reset-password');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-reset-password"
                    onclick="cancelTryOut('POSTapi-reset-password');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-reset-password"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/reset-password</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-reset-password"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-reset-password"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-reset-password"
               value="gbailey@example.net"
               data-component="body">
    <br>
<p>Must be a valid email address. Must match an existing stored value. Example: <code>gbailey@example.net</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>token</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="token"                data-endpoint="POSTapi-reset-password"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="password"                data-endpoint="POSTapi-reset-password"
               value="]|{+-0pBNvYg"
               data-component="body">
    <br>
<p>Must be at least 8 characters. Example: <code>]|{+-0pBNvYg</code></p>
        </div>
        </form>

                    <h2 id="endpoints-POSTapi-verify-reset-token">POST api/verify-reset-token</h2>

<p>
</p>



<span id="example-requests-POSTapi-verify-reset-token">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/verify-reset-token" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"email\": \"gbailey@example.net\",
    \"token\": \"architecto\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/verify-reset-token"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "email": "gbailey@example.net",
    "token": "architecto"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-verify-reset-token">
</span>
<span id="execution-results-POSTapi-verify-reset-token" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-verify-reset-token"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-verify-reset-token"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-verify-reset-token" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-verify-reset-token">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-verify-reset-token" data-method="POST"
      data-path="api/verify-reset-token"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-verify-reset-token', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-verify-reset-token"
                    onclick="tryItOut('POSTapi-verify-reset-token');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-verify-reset-token"
                    onclick="cancelTryOut('POSTapi-verify-reset-token');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-verify-reset-token"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/verify-reset-token</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-verify-reset-token"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-verify-reset-token"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-verify-reset-token"
               value="gbailey@example.net"
               data-component="body">
    <br>
<p>Must be a valid email address. Must match an existing stored value. Example: <code>gbailey@example.net</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>token</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="token"                data-endpoint="POSTapi-verify-reset-token"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-products">List products (with filters).</h2>

<p>
</p>

<p>Public access - no auth required.</p>

<span id="example-requests-GETapi-products">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/products" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/products"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-products">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Products retrieved successfully.&quot;,
    &quot;data&quot;: [
        {
            &quot;id&quot;: 43,
            &quot;title&quot;: &quot;PlayStation 4 (Black version)&quot;,
            &quot;slug&quot;: &quot;playstation-4-black-version-6a7ee621dc544&quot;,
            &quot;short_description&quot;: &quot;Best Gaming Console ever which is made by sony&quot;,
            &quot;full_description&quot;: null,
            &quot;review&quot;: null,
            &quot;images&quot;: [
                &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786701339/z1utzmaczbdmkjdu0mkk.png&quot;
            ],
            &quot;price&quot;: &quot;49.99&quot;,
            &quot;discount_price&quot;: null,
            &quot;coupon_code&quot;: &quot;Save20&quot;,
            &quot;display_order&quot;: 0,
            &quot;is_featured&quot;: true,
            &quot;is_trending&quot;: true,
            &quot;is_active&quot;: true,
            &quot;created_at&quot;: &quot;2026-08-14T09:55:45.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-26T08:06:42.000000Z&quot;,
            &quot;category&quot;: {
                &quot;id&quot;: 11,
                &quot;name&quot;: &quot;Electronic&quot;,
                &quot;slug&quot;: &quot;electronic&quot;
            },
            &quot;influencer&quot;: {
                &quot;id&quot;: 20,
                &quot;name&quot;: &quot;Bibek Poudelu&quot;,
                &quot;username&quot;: &quot;bibekpoudel1&quot;,
                &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786701117/dmxrlagask7iaibhhqte.jpg&quot;
            }
        },
        {
            &quot;id&quot;: 42,
            &quot;title&quot;: &quot;Test&quot;,
            &quot;slug&quot;: &quot;test-6a7d6e570c1d6&quot;,
            &quot;short_description&quot;: &quot;this is short description&quot;,
            &quot;full_description&quot;: &quot;&lt;h3&gt;Mock Product: Himalayan Handmade Woolen Bag&lt;/h3&gt;&lt;p&gt;&lt;strong&gt;Product Description&lt;/strong&gt;&lt;/p&gt;&lt;p&gt;A beautifully handcrafted woolen bag made by local Nepali artisans. Designed with traditional Himalayan patterns, this lightweight and durable bag is suitable for everyday use, shopping, travel, and casual outings. Each bag is carefully handmade, giving every piece a unique character.&lt;/p&gt;&lt;p&gt;&lt;strong&gt;Key Features&lt;/strong&gt;&lt;/p&gt;&lt;ul&gt;&lt;li&gt;&lt;p&gt;Handmade by local artisans&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Traditional Nepali-inspired design&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Lightweight and comfortable to carry&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Durable woolen material&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Suitable for everyday use&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Eco-friendly alternative to plastic bags&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Unique handcrafted patterns&lt;/p&gt;&lt;/li&gt;&lt;/ul&gt;&lt;p&gt;&lt;strong&gt;Specifications&lt;/strong&gt;&lt;/p&gt;&lt;p&gt;SpecificationDetailsProduct TypeHandmade Woolen BagMaterialHimalayan WoolColorMulti-colorDimensions35 &times; 30 &times; 10 cmWeightApprox. 350 gPatternTraditional NepaliClosureWooden ButtonHandle TypeShoulder StrapCountry of OriginNepalHandmadeYesSuitable ForMen &amp;amp; Women&lt;/p&gt;&lt;p&gt;&lt;strong&gt;What&#039;s Included&lt;/strong&gt;&lt;/p&gt;&lt;ul&gt;&lt;li&gt;&lt;p&gt;1 &times; Handmade Woolen Bag&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Handmade product information card&lt;/p&gt;&lt;/li&gt;&lt;/ul&gt;&lt;p&gt;&lt;strong&gt;Care Instructions&lt;/strong&gt;&lt;/p&gt;&lt;ul&gt;&lt;li&gt;&lt;p&gt;Hand wash with cold water&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Do not use strong detergents&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Do not bleach&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Air dry naturally&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Store in a dry place&lt;/p&gt;&lt;/li&gt;&lt;/ul&gt;&lt;p&gt;&lt;/p&gt;&quot;,
            &quot;review&quot;: &quot;&lt;p&gt;Mock Product: Himalayan Handmade Woolen Bag&lt;/p&gt;&lt;p&gt;&lt;strong&gt;Product Description&lt;/strong&gt;&lt;/p&gt;&lt;p&gt;A beautifully handcrafted woolen bag made by local Nepali artisans. Designed with traditional Himalayan patterns, this lightweight and durable bag is suitable for everyday use, shopping, travel, and casual outings. Each bag is carefully handmade, giving every piece a unique character.&lt;/p&gt;&lt;p&gt;&lt;strong&gt;Key Features&lt;/strong&gt;&lt;/p&gt;&lt;ul&gt;&lt;li&gt;&lt;p&gt;Handmade by local artisans&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Traditional Nepali-inspired design&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Lightweight and comfortable to carry&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Durable woolen material&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Suitable for everyday use&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Eco-friendly alternative to plastic bags&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Unique handcrafted patterns&lt;/p&gt;&lt;/li&gt;&lt;/ul&gt;&lt;p&gt;&lt;strong&gt;Specifications&lt;/strong&gt;&lt;/p&gt;&lt;p&gt;SpecificationDetailsProduct TypeHandmade Woolen BagMaterialHimalayan WoolColorMulti-colorDimensions35 &times; 30 &times; 10 cmWeightApprox. 350 gPatternTraditional NepaliClosureWooden ButtonHandle TypeShoulder StrapCountry of OriginNepalHandmadeYesSuitable ForMen &amp;amp; Women&lt;/p&gt;&lt;p&gt;&lt;strong&gt;What&#039;s Included&lt;/strong&gt;&lt;/p&gt;&lt;ul&gt;&lt;li&gt;&lt;p&gt;1 &times; Handmade Woolen Bag&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Handmade product information card&lt;/p&gt;&lt;/li&gt;&lt;/ul&gt;&lt;p&gt;&lt;strong&gt;Care Instructions&lt;/strong&gt;&lt;/p&gt;&lt;ul&gt;&lt;li&gt;&lt;p&gt;Hand wash with cold water&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Do not use strong detergents&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Do not bleach&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Air dry naturally&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Store in a dry place&lt;/p&gt;&lt;/li&gt;&lt;/ul&gt;&lt;p&gt;&lt;/p&gt;&quot;,
            &quot;images&quot;: [
                &quot;/user-uploads/1788160938039-2ezb2dd.webp&quot;
            ],
            &quot;price&quot;: &quot;90.00&quot;,
            &quot;discount_price&quot;: &quot;9.00&quot;,
            &quot;coupon_code&quot;: &quot;save&quot;,
            &quot;display_order&quot;: 0,
            &quot;is_featured&quot;: true,
            &quot;is_trending&quot;: false,
            &quot;is_active&quot;: true,
            &quot;created_at&quot;: &quot;2026-08-13T07:12:23.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-31T07:22:33.000000Z&quot;,
            &quot;category&quot;: {
                &quot;id&quot;: 6,
                &quot;name&quot;: &quot;Books&quot;,
                &quot;slug&quot;: &quot;books&quot;
            },
            &quot;influencer&quot;: {
                &quot;id&quot;: 2,
                &quot;name&quot;: &quot;Test Influencer&quot;,
                &quot;username&quot;: &quot;testinfluencer&quot;,
                &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786426740/dwk8ezrpfrmkpbw0rti9.jpg&quot;
            }
        },
        {
            &quot;id&quot;: 39,
            &quot;title&quot;: &quot;HaloGrow Hair Spray&quot;,
            &quot;slug&quot;: &quot;halogrow-hair-spray-6a7acb46046f8&quot;,
            &quot;short_description&quot;: &quot;HaloGrow Hair Spray is a lightweight daily hair growth spray formulated for both men and women who are experiencing thinning hair, excessive shedding, receding hairlines, or a lack of volume.&quot;,
            &quot;full_description&quot;: &quot;HaloGrow Hair Spray is a lightweight daily hair growth spray formulated for both men and women who are experiencing thinning hair, excessive shedding, receding hairlines, or a lack of volume. Designed to work directly on the scalp, the spray nourishes hair follicles with a blend of plant-based ingredients and clinically studied actives to help create the appearance of thicker, fuller, and healthier-looking hair. Its non-greasy formula absorbs quickly, making it easy to incorporate into your everyday hair care routine without affecting your hairstyle.\nCommon Hair Problems It Helps Address\nMany people experience gradual hair thinning due to aging, stress, hormonal changes, postpartum shedding, poor scalp health, or environmental factors. HaloGrow is formulated to support healthier-looking hair by nourishing the scalp, strengthening existing strands, reducing the appearance of daily hair shedding, and improving overall hair density. The formula also helps maintain scalp hydration and creates an ideal environment for stronger, more resilient hair growth over time.\nKey Ingredients\nHaloGrow combines five carefully selected ingredients that work together to support healthy hair:\nBiotin (Vitamin B7) helps strengthen hair by supporting natural keratin production.\nCaffeine helps energize the scalp and supports healthier hair follicles.\nCastor Oil deeply nourishes and moisturizes both the scalp and hair strands.\nAminexil is a clinically studied ingredient that helps maintain stronger hair follicle anchoring.\nHe Shou Wu is a traditional botanical extract used to support healthy, fuller-looking hair.\nBenefits\nWith consistent daily use, HaloGrow may help improve the appearance of hair thickness, reduce visible shedding, increase hair volume, and enhance shine while leaving hair soft and manageable. The lightweight spray leaves no sticky residue and is suitable for all hair types. According to the manufacturer, many users begin noticing improvements within several weeks, with more noticeable results typically developing after 8&ndash;12 weeks of regular application. Individual results may vary.\nHow to Use\nUsing HaloGrow is simple and takes only a few minutes each day:\nStart with a clean or slightly damp scalp.\nPart your hair to expose thinning or target areas.\nSpray HaloGrow directly onto the scalp rather than onto the hair strands.\nGently massage the product into the scalp using your fingertips for 1&ndash;2 minutes to promote even distribution.\nLeave the product in or rinse after about 30 minutes if preferred. For best results, use once daily and remain consistent with your routine.\nWhy Choose HaloGrow?\nHaloGrow stands out for its combination of naturally derived ingredients and clinically studied activities in a lightweight, paraben-free formula. It is suitable for both men and women, works with all hair types, and is designed for convenient at-home use. Every purchase from the official website is backed by a 30-day money-back guarantee, giving customers the opportunity to try the product with added confidence.&quot;,
            &quot;review&quot;: &quot;This is hands down one of the best investments I&#039;ve made this year. The value for money is incredible and I&#039;ve already recommended it to several friends and family members. Don&#039;t hesitate if you&#039;re on the fence about this one!&quot;,
            &quot;images&quot;: [
                &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786432308/xlx8d84lbcqnjlbvnrva.png&quot;,
                &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786432313/bfp5nvavi7xp9dtzv142.png&quot;
            ],
            &quot;price&quot;: &quot;19.99&quot;,
            &quot;discount_price&quot;: &quot;18.00&quot;,
            &quot;coupon_code&quot;: &quot;SAVE20&quot;,
            &quot;display_order&quot;: 0,
            &quot;is_featured&quot;: true,
            &quot;is_trending&quot;: false,
            &quot;is_active&quot;: true,
            &quot;created_at&quot;: &quot;2026-08-11T07:12:06.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-21T07:53:28.000000Z&quot;,
            &quot;category&quot;: {
                &quot;id&quot;: 3,
                &quot;name&quot;: &quot;Beauty&quot;,
                &quot;slug&quot;: &quot;beauty&quot;
            },
            &quot;influencer&quot;: {
                &quot;id&quot;: 19,
                &quot;name&quot;: &quot;Bibek Poudel&quot;,
                &quot;username&quot;: &quot;bibekpoudel855&quot;,
                &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786432612/ucr4pat8lbpswbsuz4gl.jpg&quot;
            }
        },
        {
            &quot;id&quot;: 48,
            &quot;title&quot;: &quot;Test&quot;,
            &quot;slug&quot;: &quot;test-6a87f53fc34be&quot;,
            &quot;short_description&quot;: &quot;short&quot;,
            &quot;full_description&quot;: &quot;long description&quot;,
            &quot;review&quot;: &quot;review&quot;,
            &quot;images&quot;: [
                &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1787295034/zjv7rzu3eojb4war4igp.png&quot;
            ],
            &quot;price&quot;: &quot;90.00&quot;,
            &quot;discount_price&quot;: null,
            &quot;coupon_code&quot;: &quot;save&quot;,
            &quot;display_order&quot;: 1,
            &quot;is_featured&quot;: true,
            &quot;is_trending&quot;: false,
            &quot;is_active&quot;: true,
            &quot;created_at&quot;: &quot;2026-08-21T06:50:39.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-21T06:54:45.000000Z&quot;,
            &quot;category&quot;: {
                &quot;id&quot;: 13,
                &quot;name&quot;: &quot;Chinese&quot;,
                &quot;slug&quot;: &quot;chinese&quot;
            },
            &quot;influencer&quot;: {
                &quot;id&quot;: 21,
                &quot;name&quot;: &quot;Bibek Poudel&quot;,
                &quot;username&quot;: &quot;bibekpoudel&quot;,
                &quot;avatar&quot;: null
            }
        },
        {
            &quot;id&quot;: 46,
            &quot;title&quot;: &quot;New Product -u&quot;,
            &quot;slug&quot;: &quot;new-product-6a8077fe74d71&quot;,
            &quot;short_description&quot;: &quot;u - Premium Headset wwhich is cheap and quality&quot;,
            &quot;full_description&quot;: &quot;- - this is full description proper&quot;,
            &quot;review&quot;: &quot;- --this is my review which is too good&quot;,
            &quot;images&quot;: [
                &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786804207/lfmmdghupoer5ubga0lj.png&quot;,
                &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786813365/dzolsykebvabhbfnhbtn.png&quot;
            ],
            &quot;price&quot;: &quot;90.00&quot;,
            &quot;discount_price&quot;: &quot;2.00&quot;,
            &quot;coupon_code&quot;: &quot;save20&quot;,
            &quot;display_order&quot;: 1,
            &quot;is_featured&quot;: true,
            &quot;is_trending&quot;: true,
            &quot;is_active&quot;: true,
            &quot;created_at&quot;: &quot;2026-08-15T14:30:22.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-26T08:06:44.000000Z&quot;,
            &quot;category&quot;: {
                &quot;id&quot;: 13,
                &quot;name&quot;: &quot;Chinese&quot;,
                &quot;slug&quot;: &quot;chinese&quot;
            },
            &quot;influencer&quot;: {
                &quot;id&quot;: 20,
                &quot;name&quot;: &quot;Bibek Poudelu&quot;,
                &quot;username&quot;: &quot;bibekpoudel1&quot;,
                &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786701117/dmxrlagask7iaibhhqte.jpg&quot;
            }
        },
        {
            &quot;id&quot;: 45,
            &quot;title&quot;: &quot;Wireless Headphones Pro&quot;,
            &quot;slug&quot;: &quot;wireless-headphones-pro-6a80745b1068e&quot;,
            &quot;short_description&quot;: &quot;Premium sound with 30-hour battery&quot;,
            &quot;full_description&quot;: &quot;&lt;h1&gt;Bibek Poudel&lt;/h1&gt;&lt;blockquote&gt;&lt;p&gt;this is good &lt;strong&gt;product &lt;/strong&gt;&lt;em&gt;and this is popuplar &lt;u&gt;an underline&lt;/u&gt;&lt;/em&gt;&lt;/p&gt;&lt;/blockquote&gt;&lt;ul&gt;&lt;li&gt;&lt;p&gt;this is bullet point&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;this is anohte r&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;&lt;s&gt;igfijij&lt;/s&gt;&lt;/p&gt;&lt;/li&gt;&lt;/ul&gt;&lt;p&gt;&lt;/p&gt;&lt;h2&gt;rithrit&lt;/h2&gt;&lt;p&gt;&lt;/p&gt;&lt;p&gt;&lt;/p&gt;&quot;,
            &quot;review&quot;: &quot;These are my top pick!&quot;,
            &quot;images&quot;: [
                &quot;/user-uploads/1788101083190-zjmhboe.webp&quot;
            ],
            &quot;price&quot;: &quot;99.99&quot;,
            &quot;discount_price&quot;: &quot;79.99&quot;,
            &quot;coupon_code&quot;: &quot;SAVE20&quot;,
            &quot;display_order&quot;: 1,
            &quot;is_featured&quot;: true,
            &quot;is_trending&quot;: false,
            &quot;is_active&quot;: true,
            &quot;created_at&quot;: &quot;2026-08-15T14:14:51.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-30T15:41:57.000000Z&quot;,
            &quot;category&quot;: {
                &quot;id&quot;: 1,
                &quot;name&quot;: &quot;Pro Gaming Gear&quot;,
                &quot;slug&quot;: &quot;pro-gaming-gear&quot;
            },
            &quot;influencer&quot;: {
                &quot;id&quot;: 2,
                &quot;name&quot;: &quot;Test Influencer&quot;,
                &quot;username&quot;: &quot;testinfluencer&quot;,
                &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786426740/dwk8ezrpfrmkpbw0rti9.jpg&quot;
            }
        },
        {
            &quot;id&quot;: 41,
            &quot;title&quot;: &quot;Bathroom&quot;,
            &quot;slug&quot;: &quot;bathroom-6a7ad92b46774&quot;,
            &quot;short_description&quot;: &quot;this is short desc&quot;,
            &quot;full_description&quot;: &quot;this is detailed desc&quot;,
            &quot;review&quot;: &quot;this is personal review&quot;,
            &quot;images&quot;: [
                &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786435845/ddsgtpgjcdkhyoz55nrl.png&quot;
            ],
            &quot;price&quot;: &quot;90.00&quot;,
            &quot;discount_price&quot;: &quot;80.00&quot;,
            &quot;coupon_code&quot;: null,
            &quot;display_order&quot;: 1,
            &quot;is_featured&quot;: true,
            &quot;is_trending&quot;: false,
            &quot;is_active&quot;: true,
            &quot;created_at&quot;: &quot;2026-08-11T08:11:23.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-14T06:48:48.000000Z&quot;,
            &quot;category&quot;: {
                &quot;id&quot;: 2,
                &quot;name&quot;: &quot;Fashion&quot;,
                &quot;slug&quot;: &quot;fashion&quot;
            },
            &quot;influencer&quot;: {
                &quot;id&quot;: 19,
                &quot;name&quot;: &quot;Bibek Poudel&quot;,
                &quot;username&quot;: &quot;bibekpoudel855&quot;,
                &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786432612/ucr4pat8lbpswbsuz4gl.jpg&quot;
            }
        },
        {
            &quot;id&quot;: 49,
            &quot;title&quot;: &quot;Test&quot;,
            &quot;slug&quot;: &quot;test-6a8bf101a9b4d&quot;,
            &quot;short_description&quot;: &quot;short&quot;,
            &quot;full_description&quot;: &quot;&lt;h3&gt;Mock Product: Himalayan Handmade Woolen Bag&lt;/h3&gt;&lt;p&gt;&lt;strong&gt;Product Description&lt;/strong&gt;&lt;/p&gt;&lt;p&gt;A beautifully handcrafted woolen bag made by local Nepali artisans. Designed with traditional Himalayan patterns, this lightweight and durable bag is suitable for everyday use, shopping, travel, and casual outings. Each bag is carefully handmade, giving every piece a unique character.&lt;/p&gt;&lt;p&gt;&lt;strong&gt;Key Features&lt;/strong&gt;&lt;/p&gt;&lt;ul&gt;&lt;li&gt;&lt;p&gt;Handmade by local artisans&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Traditional Nepali-inspired design&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Lightweight and comfortable to carry&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Durable woolen material&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Suitable for everyday use&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Eco-friendly alternative to plastic bags&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Unique handcrafted patterns&lt;/p&gt;&lt;/li&gt;&lt;/ul&gt;&lt;p&gt;&lt;strong&gt;Specifications&lt;/strong&gt;&lt;/p&gt;&lt;p&gt;SpecificationDetailsProduct TypeHandmade Woolen BagMaterialHimalayan WoolColorMulti-colorDimensions35 &times; 30 &times; 10 cmWeightApprox. 350 gPatternTraditional NepaliClosureWooden ButtonHandle TypeShoulder StrapCountry of OriginNepalHandmadeYesSuitable ForMen &amp;amp; Women&lt;/p&gt;&lt;p&gt;&lt;strong&gt;What&#039;s Included&lt;/strong&gt;&lt;/p&gt;&lt;ul&gt;&lt;li&gt;&lt;p&gt;1 &times; Handmade Woolen Bag&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Handmade product information card&lt;/p&gt;&lt;/li&gt;&lt;/ul&gt;&lt;p&gt;&lt;strong&gt;Care Instructions&lt;/strong&gt;&lt;/p&gt;&lt;ul&gt;&lt;li&gt;&lt;p&gt;Hand wash with cold water&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Do not use strong detergents&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Do not bleach&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Air dry naturally&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Store in a dry place&lt;/p&gt;&lt;/li&gt;&lt;/ul&gt;&lt;p&gt;&lt;/p&gt;&quot;,
            &quot;review&quot;: &quot;&lt;p&gt;Mock Product: Himalayan Handmade Woolen Bag&lt;/p&gt;&lt;p&gt;&lt;strong&gt;Product Description&lt;/strong&gt;&lt;/p&gt;&lt;p&gt;A beautifully handcrafted woolen bag made by local Nepali artisans. Designed with traditional Himalayan patterns, this lightweight and durable bag is suitable for everyday use, shopping, travel, and casual outings. Each bag is carefully handmade, giving every piece a unique character.&lt;/p&gt;&lt;p&gt;&lt;strong&gt;Key Features&lt;/strong&gt;&lt;/p&gt;&lt;ul&gt;&lt;li&gt;&lt;p&gt;Handmade by local artisans&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Traditional Nepali-inspired design&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Lightweight and comfortable to carry&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Durable woolen material&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Suitable for everyday use&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Eco-friendly alternative to plastic bags&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Unique handcrafted patterns&lt;/p&gt;&lt;/li&gt;&lt;/ul&gt;&lt;p&gt;&lt;strong&gt;Specifications&lt;/strong&gt;&lt;/p&gt;&lt;p&gt;SpecificationDetailsProduct TypeHandmade Woolen BagMaterialHimalayan WoolColorMulti-colorDimensions35 &times; 30 &times; 10 cmWeightApprox. 350 gPatternTraditional NepaliClosureWooden ButtonHandle TypeShoulder StrapCountry of OriginNepalHandmadeYesSuitable ForMen &amp;amp; Women&lt;/p&gt;&lt;p&gt;&lt;strong&gt;What&#039;s Included&lt;/strong&gt;&lt;/p&gt;&lt;ul&gt;&lt;li&gt;&lt;p&gt;1 &times; Handmade Woolen Bag&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Handmade product information card&lt;/p&gt;&lt;/li&gt;&lt;/ul&gt;&lt;p&gt;&lt;strong&gt;Care Instructions&lt;/strong&gt;&lt;/p&gt;&lt;ul&gt;&lt;li&gt;&lt;p&gt;Hand wash with cold water&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Do not use strong detergents&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Do not bleach&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Air dry naturally&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Store in a dry place&lt;/p&gt;&lt;/li&gt;&lt;/ul&gt;&lt;p&gt;&lt;/p&gt;&quot;,
            &quot;images&quot;: [
                &quot;/user-uploads/1788157901836-1dusxtj.webp&quot;
            ],
            &quot;price&quot;: &quot;90.00&quot;,
            &quot;discount_price&quot;: null,
            &quot;coupon_code&quot;: null,
            &quot;display_order&quot;: 2,
            &quot;is_featured&quot;: true,
            &quot;is_trending&quot;: false,
            &quot;is_active&quot;: true,
            &quot;created_at&quot;: &quot;2026-08-24T07:21:37.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-31T06:31:45.000000Z&quot;,
            &quot;category&quot;: {
                &quot;id&quot;: 6,
                &quot;name&quot;: &quot;Books&quot;,
                &quot;slug&quot;: &quot;books&quot;
            },
            &quot;influencer&quot;: {
                &quot;id&quot;: 2,
                &quot;name&quot;: &quot;Test Influencer&quot;,
                &quot;username&quot;: &quot;testinfluencer&quot;,
                &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786426740/dwk8ezrpfrmkpbw0rti9.jpg&quot;
            }
        },
        {
            &quot;id&quot;: 47,
            &quot;title&quot;: &quot;Pokhara&quot;,
            &quot;slug&quot;: &quot;pokhara-6a809d9dd8434&quot;,
            &quot;short_description&quot;: &quot;this is&quot;,
            &quot;full_description&quot;: &quot;this is proper descriptionn&quot;,
            &quot;review&quot;: &quot;LONG DESC&quot;,
            &quot;images&quot;: [
                &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786813848/foakttnrvx1o88w2zze3.png&quot;
            ],
            &quot;price&quot;: &quot;90.00&quot;,
            &quot;discount_price&quot;: &quot;2.00&quot;,
            &quot;coupon_code&quot;: &quot;sve2&quot;,
            &quot;display_order&quot;: 2,
            &quot;is_featured&quot;: true,
            &quot;is_trending&quot;: false,
            &quot;is_active&quot;: true,
            &quot;created_at&quot;: &quot;2026-08-15T17:10:53.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-26T08:06:44.000000Z&quot;,
            &quot;category&quot;: {
                &quot;id&quot;: 6,
                &quot;name&quot;: &quot;Books&quot;,
                &quot;slug&quot;: &quot;books&quot;
            },
            &quot;influencer&quot;: {
                &quot;id&quot;: 20,
                &quot;name&quot;: &quot;Bibek Poudelu&quot;,
                &quot;username&quot;: &quot;bibekpoudel1&quot;,
                &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786701117/dmxrlagask7iaibhhqte.jpg&quot;
            }
        },
        {
            &quot;id&quot;: 40,
            &quot;title&quot;: &quot;Water Bottle&quot;,
            &quot;slug&quot;: &quot;water-bottle-6a7ad6845f895&quot;,
            &quot;short_description&quot;: &quot;this is short&quot;,
            &quot;full_description&quot;: &quot;this is long desc&quot;,
            &quot;review&quot;: &quot;this is review&quot;,
            &quot;images&quot;: [
                &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786435166/ijigacfsr1caoi2nu1vs.png&quot;
            ],
            &quot;price&quot;: &quot;90.00&quot;,
            &quot;discount_price&quot;: &quot;7.00&quot;,
            &quot;coupon_code&quot;: null,
            &quot;display_order&quot;: 2,
            &quot;is_featured&quot;: true,
            &quot;is_trending&quot;: false,
            &quot;is_active&quot;: true,
            &quot;created_at&quot;: &quot;2026-08-11T08:00:04.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-11T08:00:04.000000Z&quot;,
            &quot;category&quot;: {
                &quot;id&quot;: 3,
                &quot;name&quot;: &quot;Beauty&quot;,
                &quot;slug&quot;: &quot;beauty&quot;
            },
            &quot;influencer&quot;: {
                &quot;id&quot;: 19,
                &quot;name&quot;: &quot;Bibek Poudel&quot;,
                &quot;username&quot;: &quot;bibekpoudel855&quot;,
                &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786432612/ucr4pat8lbpswbsuz4gl.jpg&quot;
            }
        },
        {
            &quot;id&quot;: 44,
            &quot;title&quot;: &quot;Best product ever - u&quot;,
            &quot;slug&quot;: &quot;best-product-ever-6a7ee687e6a60&quot;,
            &quot;short_description&quot;: &quot;sgfhdehgdgh&quot;,
            &quot;full_description&quot;: &quot;hgfdhgfdhgfdhgf&quot;,
            &quot;review&quot;: &quot;fdghfdhgfdhg&quot;,
            &quot;images&quot;: [
                &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786813596/xevmux1cvbuthtlj15hg.png&quot;
            ],
            &quot;price&quot;: &quot;90.00&quot;,
            &quot;discount_price&quot;: &quot;2.00&quot;,
            &quot;coupon_code&quot;: &quot;s&quot;,
            &quot;display_order&quot;: 3,
            &quot;is_featured&quot;: false,
            &quot;is_trending&quot;: false,
            &quot;is_active&quot;: true,
            &quot;created_at&quot;: &quot;2026-08-14T09:57:27.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-26T08:06:42.000000Z&quot;,
            &quot;category&quot;: {
                &quot;id&quot;: 6,
                &quot;name&quot;: &quot;Books&quot;,
                &quot;slug&quot;: &quot;books&quot;
            },
            &quot;influencer&quot;: {
                &quot;id&quot;: 20,
                &quot;name&quot;: &quot;Bibek Poudelu&quot;,
                &quot;username&quot;: &quot;bibekpoudel1&quot;,
                &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786701117/dmxrlagask7iaibhhqte.jpg&quot;
            }
        },
        {
            &quot;id&quot;: 12,
            &quot;title&quot;: &quot;Dolorem commodi sapiente.&quot;,
            &quot;slug&quot;: &quot;dolorem-commodi-sapiente-6a741ce0c82ad&quot;,
            &quot;short_description&quot;: &quot;Eos repudiandae aliquid dolores sed accusamus.&quot;,
            &quot;full_description&quot;: &quot;&lt;p&gt;Numquam sed cum dolores est dolorem sit non. Et provident sed accusamus voluptas error. Excepturi ut aut qui praesentium doloribus. Distinctio rerum non id vero consequuntur voluptatum.&lt;/p&gt;&quot;,
            &quot;review&quot;: &quot;Fugiat saepe rem ut explicabo dolore illo. Minus sint non voluptatem expedita repudiandae fugiat saepe voluptatem. Officiis minus ipsam ut nisi.&quot;,
            &quot;images&quot;: [
                &quot;/user-uploads/1788104564899-br3wg2h.webp&quot;
            ],
            &quot;price&quot;: &quot;392.17&quot;,
            &quot;discount_price&quot;: null,
            &quot;coupon_code&quot;: null,
            &quot;display_order&quot;: 3,
            &quot;is_featured&quot;: false,
            &quot;is_trending&quot;: false,
            &quot;is_active&quot;: true,
            &quot;created_at&quot;: &quot;2026-08-06T05:34:24.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-30T15:42:55.000000Z&quot;,
            &quot;category&quot;: {
                &quot;id&quot;: 1,
                &quot;name&quot;: &quot;Pro Gaming Gear&quot;,
                &quot;slug&quot;: &quot;pro-gaming-gear&quot;
            },
            &quot;influencer&quot;: {
                &quot;id&quot;: 2,
                &quot;name&quot;: &quot;Test Influencer&quot;,
                &quot;username&quot;: &quot;testinfluencer&quot;,
                &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786426740/dwk8ezrpfrmkpbw0rti9.jpg&quot;
            }
        },
        {
            &quot;id&quot;: 4,
            &quot;title&quot;: &quot;Sit qui dolores.&quot;,
            &quot;slug&quot;: &quot;sit-qui-dolores-6a741ce0c22de&quot;,
            &quot;short_description&quot;: &quot;Beatae assumenda et voluptate. Molestias nulla ducimus atque voluptate quasi dicta.&quot;,
            &quot;full_description&quot;: &quot;Odio numquam cumque nesciunt dolorem voluptatibus. Maxime ullam quae quia assumenda suscipit id nemo laborum. Voluptatibus dolorem quia est eos sapiente impedit.&quot;,
            &quot;review&quot;: &quot;Eius alias quo quis minus omnis rerum cupiditate. Ut fugiat fuga error quisquam.&quot;,
            &quot;images&quot;: [
                &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786430492/apyjlwwjjxkak3vko3qu.jpg&quot;,
                &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786430496/cm8pf8lk592ehp4i16yn.webp&quot;
            ],
            &quot;price&quot;: &quot;253.33&quot;,
            &quot;discount_price&quot;: null,
            &quot;coupon_code&quot;: &quot;SAVE22p&quot;,
            &quot;display_order&quot;: 4,
            &quot;is_featured&quot;: false,
            &quot;is_trending&quot;: false,
            &quot;is_active&quot;: true,
            &quot;created_at&quot;: &quot;2026-08-06T05:34:24.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-24T11:09:09.000000Z&quot;,
            &quot;category&quot;: {
                &quot;id&quot;: 2,
                &quot;name&quot;: &quot;Fashion&quot;,
                &quot;slug&quot;: &quot;fashion&quot;
            },
            &quot;influencer&quot;: {
                &quot;id&quot;: 2,
                &quot;name&quot;: &quot;Test Influencer&quot;,
                &quot;username&quot;: &quot;testinfluencer&quot;,
                &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786426740/dwk8ezrpfrmkpbw0rti9.jpg&quot;
            }
        },
        {
            &quot;id&quot;: 6,
            &quot;title&quot;: &quot;Aut qui delectus.&quot;,
            &quot;slug&quot;: &quot;aut-qui-delectus-6a741ce0c3a50&quot;,
            &quot;short_description&quot;: &quot;Praesentium aut autem eaque iste reprehenderit. Odit enim eum iusto illo asperiores quis.&quot;,
            &quot;full_description&quot;: &quot;Error dolorem nihil ut qui quas. Ut ut cupiditate doloremque voluptatum fugit. Perferendis reiciendis sit et quia et quo voluptatem et. Ab eligendi dolore et sequi.&quot;,
            &quot;review&quot;: &quot;Fuga temporibus perspiciatis consequuntur ut quos eum. Autem ut doloremque quis mollitia explicabo sint nobis.&quot;,
            &quot;images&quot;: [
                &quot;https://via.placeholder.com/640x480.png/00aacc?text=omnis&quot;,
                null
            ],
            &quot;price&quot;: &quot;249.23&quot;,
            &quot;discount_price&quot;: &quot;387.31&quot;,
            &quot;coupon_code&quot;: null,
            &quot;display_order&quot;: 5,
            &quot;is_featured&quot;: false,
            &quot;is_trending&quot;: true,
            &quot;is_active&quot;: true,
            &quot;created_at&quot;: &quot;2026-08-06T05:34:24.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-24T10:48:21.000000Z&quot;,
            &quot;category&quot;: {
                &quot;id&quot;: 7,
                &quot;name&quot;: &quot;Travel&quot;,
                &quot;slug&quot;: &quot;travel&quot;
            },
            &quot;influencer&quot;: {
                &quot;id&quot;: 2,
                &quot;name&quot;: &quot;Test Influencer&quot;,
                &quot;username&quot;: &quot;testinfluencer&quot;,
                &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786426740/dwk8ezrpfrmkpbw0rti9.jpg&quot;
            }
        },
        {
            &quot;id&quot;: 9,
            &quot;title&quot;: &quot;Id et.&quot;,
            &quot;slug&quot;: &quot;id-et-6a741ce0c618d&quot;,
            &quot;short_description&quot;: &quot;Voluptatem ducimus sequi non aut ut veritatis porro quod. Ut alias necessitatibus quo magni.&quot;,
            &quot;full_description&quot;: &quot;Saepe beatae cum consequuntur ut itaque. Animi qui neque adipisci esse sunt possimus totam. Iusto commodi autem assumenda incidunt.&quot;,
            &quot;review&quot;: &quot;Et atque est aspernatur mollitia reprehenderit voluptatem eveniet. Reiciendis dolorem repellendus dolorem ut.&quot;,
            &quot;images&quot;: [
                &quot;https://via.placeholder.com/640x480.png/005522?text=deserunt&quot;,
                &quot;https://via.placeholder.com/640x480.png/005588?text=qui&quot;
            ],
            &quot;price&quot;: &quot;235.81&quot;,
            &quot;discount_price&quot;: &quot;54.79&quot;,
            &quot;coupon_code&quot;: &quot;SAVE37v&quot;,
            &quot;display_order&quot;: 6,
            &quot;is_featured&quot;: false,
            &quot;is_trending&quot;: false,
            &quot;is_active&quot;: true,
            &quot;created_at&quot;: &quot;2026-08-06T05:34:24.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-24T10:48:21.000000Z&quot;,
            &quot;category&quot;: {
                &quot;id&quot;: 5,
                &quot;name&quot;: &quot;Home &amp; Kitchen&quot;,
                &quot;slug&quot;: &quot;home-kitchen&quot;
            },
            &quot;influencer&quot;: {
                &quot;id&quot;: 2,
                &quot;name&quot;: &quot;Test Influencer&quot;,
                &quot;username&quot;: &quot;testinfluencer&quot;,
                &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786426740/dwk8ezrpfrmkpbw0rti9.jpg&quot;
            }
        },
        {
            &quot;id&quot;: 7,
            &quot;title&quot;: &quot;Laboriosam error.&quot;,
            &quot;slug&quot;: &quot;laboriosam-error-6a741ce0c45e8&quot;,
            &quot;short_description&quot;: &quot;Corrupti delectus et eum esse. Est eum nam dolor quaerat.&quot;,
            &quot;full_description&quot;: &quot;Dignissimos dolor autem maiores perspiciatis voluptates repellendus dolor. Quibusdam voluptas sit reprehenderit voluptate. Praesentium ducimus ad sit ipsam. Illo nesciunt consectetur aperiam facilis.&quot;,
            &quot;review&quot;: &quot;Facilis quidem nihil dignissimos consequuntur. Eum laudantium itaque earum voluptate error ea.&quot;,
            &quot;images&quot;: [
                &quot;https://via.placeholder.com/640x480.png/0055dd?text=quasi&quot;,
                &quot;https://via.placeholder.com/640x480.png/00ccbb?text=quia&quot;
            ],
            &quot;price&quot;: &quot;233.56&quot;,
            &quot;discount_price&quot;: null,
            &quot;coupon_code&quot;: &quot;SAVE17u&quot;,
            &quot;display_order&quot;: 7,
            &quot;is_featured&quot;: false,
            &quot;is_trending&quot;: true,
            &quot;is_active&quot;: true,
            &quot;created_at&quot;: &quot;2026-08-06T05:34:24.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-24T10:48:21.000000Z&quot;,
            &quot;category&quot;: {
                &quot;id&quot;: 4,
                &quot;name&quot;: &quot;Fitness&quot;,
                &quot;slug&quot;: &quot;fitness&quot;
            },
            &quot;influencer&quot;: {
                &quot;id&quot;: 2,
                &quot;name&quot;: &quot;Test Influencer&quot;,
                &quot;username&quot;: &quot;testinfluencer&quot;,
                &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786426740/dwk8ezrpfrmkpbw0rti9.jpg&quot;
            }
        },
        {
            &quot;id&quot;: 10,
            &quot;title&quot;: &quot;Perferendis sapiente.&quot;,
            &quot;slug&quot;: &quot;perferendis-sapiente-6a741ce0c6f94&quot;,
            &quot;short_description&quot;: &quot;Dolorem repudiandae praesentium quia iste. Magnam iure voluptas consequuntur vero suscipit illum voluptatem.&quot;,
            &quot;full_description&quot;: &quot;Nobis laudantium cumque beatae dolorum aut amet voluptatem. Eveniet qui veritatis praesentium est provident aut vel. Reprehenderit id a et quo eligendi eum eius esse.&quot;,
            &quot;review&quot;: &quot;Enim qui nesciunt quidem ducimus eum libero. Enim quia eum voluptatibus quae minus. Consectetur asperiores sint qui quisquam earum sint earum.&quot;,
            &quot;images&quot;: [
                &quot;https://via.placeholder.com/640x480.png/00ee66?text=doloremque&quot;,
                null
            ],
            &quot;price&quot;: &quot;182.15&quot;,
            &quot;discount_price&quot;: &quot;285.95&quot;,
            &quot;coupon_code&quot;: &quot;SAVE13h&quot;,
            &quot;display_order&quot;: 8,
            &quot;is_featured&quot;: false,
            &quot;is_trending&quot;: false,
            &quot;is_active&quot;: true,
            &quot;created_at&quot;: &quot;2026-08-06T05:34:24.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-24T10:48:21.000000Z&quot;,
            &quot;category&quot;: {
                &quot;id&quot;: 4,
                &quot;name&quot;: &quot;Fitness&quot;,
                &quot;slug&quot;: &quot;fitness&quot;
            },
            &quot;influencer&quot;: {
                &quot;id&quot;: 2,
                &quot;name&quot;: &quot;Test Influencer&quot;,
                &quot;username&quot;: &quot;testinfluencer&quot;,
                &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786426740/dwk8ezrpfrmkpbw0rti9.jpg&quot;
            }
        },
        {
            &quot;id&quot;: 8,
            &quot;title&quot;: &quot;Fugiat corporis quod modi.&quot;,
            &quot;slug&quot;: &quot;fugiat-corporis-quod-modi-6a741ce0c516f&quot;,
            &quot;short_description&quot;: &quot;Cum voluptas aut sint.&quot;,
            &quot;full_description&quot;: &quot;Facere suscipit dolor voluptatem et ducimus. Sint nisi sunt repellendus earum. Eos odit velit et sapiente modi explicabo ut. Ea veritatis consequatur nam magni reiciendis.&quot;,
            &quot;review&quot;: &quot;Dolorum mollitia odio officia velit id tempore. Deleniti aperiam expedita minima similique. Aut odit qui perferendis esse.&quot;,
            &quot;images&quot;: [
                &quot;https://via.placeholder.com/640x480.png/004422?text=recusandae&quot;,
                &quot;https://via.placeholder.com/640x480.png/0088ee?text=animi&quot;
            ],
            &quot;price&quot;: &quot;117.59&quot;,
            &quot;discount_price&quot;: &quot;45.85&quot;,
            &quot;coupon_code&quot;: &quot;SAVE11s&quot;,
            &quot;display_order&quot;: 10,
            &quot;is_featured&quot;: false,
            &quot;is_trending&quot;: false,
            &quot;is_active&quot;: true,
            &quot;created_at&quot;: &quot;2026-08-06T05:34:24.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-24T10:48:21.000000Z&quot;,
            &quot;category&quot;: {
                &quot;id&quot;: 7,
                &quot;name&quot;: &quot;Travel&quot;,
                &quot;slug&quot;: &quot;travel&quot;
            },
            &quot;influencer&quot;: {
                &quot;id&quot;: 2,
                &quot;name&quot;: &quot;Test Influencer&quot;,
                &quot;username&quot;: &quot;testinfluencer&quot;,
                &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786426740/dwk8ezrpfrmkpbw0rti9.jpg&quot;
            }
        },
        {
            &quot;id&quot;: 11,
            &quot;title&quot;: &quot;Accusamus et impedit aut.&quot;,
            &quot;slug&quot;: &quot;accusamus-et-impedit-aut-6a741ce0c7924&quot;,
            &quot;short_description&quot;: &quot;Laboriosam eos consequuntur quia suscipit at et.&quot;,
            &quot;full_description&quot;: &quot;Non voluptatibus quibusdam qui ea consequatur ipsum iure rem. Consequuntur aut facilis dolor iste non itaque et. Incidunt iure fugiat aut voluptas in.&quot;,
            &quot;review&quot;: &quot;Numquam incidunt aut tenetur aperiam autem molestiae. Eum omnis omnis laudantium quo. Cupiditate veniam quo officiis quo.&quot;,
            &quot;images&quot;: [
                &quot;https://via.placeholder.com/640x480.png/000077?text=sit&quot;,
                &quot;https://via.placeholder.com/640x480.png/000066?text=sunt&quot;
            ],
            &quot;price&quot;: &quot;428.63&quot;,
            &quot;discount_price&quot;: &quot;398.99&quot;,
            &quot;coupon_code&quot;: &quot;SAVE11l&quot;,
            &quot;display_order&quot;: 11,
            &quot;is_featured&quot;: false,
            &quot;is_trending&quot;: false,
            &quot;is_active&quot;: true,
            &quot;created_at&quot;: &quot;2026-08-06T05:34:24.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-24T10:48:21.000000Z&quot;,
            &quot;category&quot;: {
                &quot;id&quot;: 6,
                &quot;name&quot;: &quot;Books&quot;,
                &quot;slug&quot;: &quot;books&quot;
            },
            &quot;influencer&quot;: {
                &quot;id&quot;: 2,
                &quot;name&quot;: &quot;Test Influencer&quot;,
                &quot;username&quot;: &quot;testinfluencer&quot;,
                &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786426740/dwk8ezrpfrmkpbw0rti9.jpg&quot;
            }
        },
        {
            &quot;id&quot;: 13,
            &quot;title&quot;: &quot;Voluptatem cum fuga et.&quot;,
            &quot;slug&quot;: &quot;voluptatem-cum-fuga-et-6a741ce0c8bdc&quot;,
            &quot;short_description&quot;: &quot;Quo eos asperiores expedita rerum.&quot;,
            &quot;full_description&quot;: &quot;Voluptatem et quidem consequatur et. Temporibus dicta incidunt nihil molestiae est magnam aliquid amet. Molestias voluptas alias occaecati corrupti assumenda dolores officia.&quot;,
            &quot;review&quot;: &quot;Quis quidem enim et. Accusamus commodi quis itaque dolor.&quot;,
            &quot;images&quot;: [
                &quot;https://via.placeholder.com/640x480.png/0066aa?text=eos&quot;,
                null
            ],
            &quot;price&quot;: &quot;381.67&quot;,
            &quot;discount_price&quot;: null,
            &quot;coupon_code&quot;: &quot;SAVE08r&quot;,
            &quot;display_order&quot;: 12,
            &quot;is_featured&quot;: true,
            &quot;is_trending&quot;: true,
            &quot;is_active&quot;: true,
            &quot;created_at&quot;: &quot;2026-08-06T05:34:24.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-24T10:48:21.000000Z&quot;,
            &quot;category&quot;: {
                &quot;id&quot;: 4,
                &quot;name&quot;: &quot;Fitness&quot;,
                &quot;slug&quot;: &quot;fitness&quot;
            },
            &quot;influencer&quot;: {
                &quot;id&quot;: 2,
                &quot;name&quot;: &quot;Test Influencer&quot;,
                &quot;username&quot;: &quot;testinfluencer&quot;,
                &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786426740/dwk8ezrpfrmkpbw0rti9.jpg&quot;
            }
        }
    ]
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-products" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-products"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-products"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-products" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-products">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-products" data-method="GET"
      data-path="api/products"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-products', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-products"
                    onclick="tryItOut('GETapi-products');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-products"
                    onclick="cancelTryOut('GETapi-products');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-products"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/products</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-products"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-products"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-products--product_id-">Show a single product (public).</h2>

<p>
</p>



<span id="example-requests-GETapi-products--product_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/products/39" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/products/39"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-products--product_id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Product retrieved successfully.&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 39,
        &quot;title&quot;: &quot;HaloGrow Hair Spray&quot;,
        &quot;slug&quot;: &quot;halogrow-hair-spray-6a7acb46046f8&quot;,
        &quot;short_description&quot;: &quot;HaloGrow Hair Spray is a lightweight daily hair growth spray formulated for both men and women who are experiencing thinning hair, excessive shedding, receding hairlines, or a lack of volume.&quot;,
        &quot;full_description&quot;: &quot;HaloGrow Hair Spray is a lightweight daily hair growth spray formulated for both men and women who are experiencing thinning hair, excessive shedding, receding hairlines, or a lack of volume. Designed to work directly on the scalp, the spray nourishes hair follicles with a blend of plant-based ingredients and clinically studied actives to help create the appearance of thicker, fuller, and healthier-looking hair. Its non-greasy formula absorbs quickly, making it easy to incorporate into your everyday hair care routine without affecting your hairstyle.\nCommon Hair Problems It Helps Address\nMany people experience gradual hair thinning due to aging, stress, hormonal changes, postpartum shedding, poor scalp health, or environmental factors. HaloGrow is formulated to support healthier-looking hair by nourishing the scalp, strengthening existing strands, reducing the appearance of daily hair shedding, and improving overall hair density. The formula also helps maintain scalp hydration and creates an ideal environment for stronger, more resilient hair growth over time.\nKey Ingredients\nHaloGrow combines five carefully selected ingredients that work together to support healthy hair:\nBiotin (Vitamin B7) helps strengthen hair by supporting natural keratin production.\nCaffeine helps energize the scalp and supports healthier hair follicles.\nCastor Oil deeply nourishes and moisturizes both the scalp and hair strands.\nAminexil is a clinically studied ingredient that helps maintain stronger hair follicle anchoring.\nHe Shou Wu is a traditional botanical extract used to support healthy, fuller-looking hair.\nBenefits\nWith consistent daily use, HaloGrow may help improve the appearance of hair thickness, reduce visible shedding, increase hair volume, and enhance shine while leaving hair soft and manageable. The lightweight spray leaves no sticky residue and is suitable for all hair types. According to the manufacturer, many users begin noticing improvements within several weeks, with more noticeable results typically developing after 8&ndash;12 weeks of regular application. Individual results may vary.\nHow to Use\nUsing HaloGrow is simple and takes only a few minutes each day:\nStart with a clean or slightly damp scalp.\nPart your hair to expose thinning or target areas.\nSpray HaloGrow directly onto the scalp rather than onto the hair strands.\nGently massage the product into the scalp using your fingertips for 1&ndash;2 minutes to promote even distribution.\nLeave the product in or rinse after about 30 minutes if preferred. For best results, use once daily and remain consistent with your routine.\nWhy Choose HaloGrow?\nHaloGrow stands out for its combination of naturally derived ingredients and clinically studied activities in a lightweight, paraben-free formula. It is suitable for both men and women, works with all hair types, and is designed for convenient at-home use. Every purchase from the official website is backed by a 30-day money-back guarantee, giving customers the opportunity to try the product with added confidence.&quot;,
        &quot;review&quot;: &quot;This is hands down one of the best investments I&#039;ve made this year. The value for money is incredible and I&#039;ve already recommended it to several friends and family members. Don&#039;t hesitate if you&#039;re on the fence about this one!&quot;,
        &quot;images&quot;: [
            &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786432308/xlx8d84lbcqnjlbvnrva.png&quot;,
            &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786432313/bfp5nvavi7xp9dtzv142.png&quot;
        ],
        &quot;price&quot;: &quot;19.99&quot;,
        &quot;discount_price&quot;: &quot;18.00&quot;,
        &quot;coupon_code&quot;: &quot;SAVE20&quot;,
        &quot;display_order&quot;: 0,
        &quot;is_featured&quot;: true,
        &quot;is_trending&quot;: false,
        &quot;is_active&quot;: true,
        &quot;created_at&quot;: &quot;2026-08-11T07:12:06.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-08-21T07:53:28.000000Z&quot;,
        &quot;affiliate_links&quot;: [
            {
                &quot;id&quot;: 68,
                &quot;store_name&quot;: &quot;Daraz&quot;,
                &quot;store_logo&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786432507/fyj54s86whazaarmxtlr.png&quot;,
                &quot;affiliate_url&quot;: &quot;https://www.daraz.com.np/products/kingyes-painless-hair-remover-spray-foam-150-ml-for-unisex-i500689960-s2241759985.html?scm=1007.51610.379274.0&amp;pvid=9700ca79-f61e-483b-b8e5-51b01a7214d0&amp;search=flashsale&amp;spm=a2a0e.tm80335409.FlashSale.d_500689960&quot;,
                &quot;is_primary&quot;: true,
                &quot;clicks_count&quot;: 1,
                &quot;created_at&quot;: &quot;2026-08-11T07:15:13.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-11T07:16:05.000000Z&quot;
            },
            {
                &quot;id&quot;: 69,
                &quot;store_name&quot;: &quot;Amazon&quot;,
                &quot;store_logo&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786432542/i1np3kltwjmttjqzb3fn.png&quot;,
                &quot;affiliate_url&quot;: &quot;https://www.daraz.com.np/products/kingyes-painless-hair-remover-spray-foam-150-ml-for-unisex-i500689960-s2241759985.html?scm=1007.51610.379274.0&amp;pvid=9700ca79-f61e-483b-b8e5-51b01a7214d0&amp;search=flashsale&amp;spm=a2a0e.tm80335409.FlashSale.d_500689960&quot;,
                &quot;is_primary&quot;: false,
                &quot;clicks_count&quot;: 1,
                &quot;created_at&quot;: &quot;2026-08-11T07:15:34.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-11T07:16:11.000000Z&quot;
            }
        ],
        &quot;category&quot;: {
            &quot;id&quot;: 3,
            &quot;name&quot;: &quot;Beauty&quot;,
            &quot;slug&quot;: &quot;beauty&quot;
        },
        &quot;influencer&quot;: {
            &quot;id&quot;: 19,
            &quot;name&quot;: &quot;Bibek Poudel&quot;,
            &quot;username&quot;: &quot;bibekpoudel855&quot;,
            &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786432612/ucr4pat8lbpswbsuz4gl.jpg&quot;
        }
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-products--product_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-products--product_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-products--product_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-products--product_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-products--product_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-products--product_id-" data-method="GET"
      data-path="api/products/{product_id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-products--product_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-products--product_id-"
                    onclick="tryItOut('GETapi-products--product_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-products--product_id-"
                    onclick="cancelTryOut('GETapi-products--product_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-products--product_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/products/{product_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-products--product_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-products--product_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>product_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="product_id"                data-endpoint="GETapi-products--product_id-"
               value="39"
               data-component="url">
    <br>
<p>The ID of the product. Example: <code>39</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-products-slug--slug-">GET api/products/slug/{slug}</h2>

<p>
</p>



<span id="example-requests-GETapi-products-slug--slug-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/products/slug/architecto" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/products/slug/architecto"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-products-slug--slug-">
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Product not found.&quot;,
    &quot;errors&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-products-slug--slug-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-products-slug--slug-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-products-slug--slug-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-products-slug--slug-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-products-slug--slug-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-products-slug--slug-" data-method="GET"
      data-path="api/products/slug/{slug}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-products-slug--slug-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-products-slug--slug-"
                    onclick="tryItOut('GETapi-products-slug--slug-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-products-slug--slug-"
                    onclick="cancelTryOut('GETapi-products-slug--slug-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-products-slug--slug-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/products/slug/{slug}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-products-slug--slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-products-slug--slug-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>slug</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="slug"                data-endpoint="GETapi-products-slug--slug-"
               value="architecto"
               data-component="url">
    <br>
<p>The slug of the slug. Example: <code>architecto</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-click--affiliateLink_id-">GET api/click/{affiliateLink_id}</h2>

<p>
</p>



<span id="example-requests-GETapi-click--affiliateLink_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/click/4" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/click/4"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-click--affiliateLink_id-">
            <blockquote>
            <p>Example response (302):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
location: https://www.target.com/p/sit-qui-dolores.-4/?ref=affiliate
content-type: text/html; charset=utf-8
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">&lt;!DOCTYPE html&gt;
&lt;html&gt;
    &lt;head&gt;
        &lt;meta charset=&quot;UTF-8&quot; /&gt;
        &lt;meta http-equiv=&quot;refresh&quot; content=&quot;0;url=&#039;https://www.target.com/p/sit-qui-dolores.-4/?ref=affiliate&#039;&quot; /&gt;

        &lt;title&gt;Redirecting to https://www.target.com/p/sit-qui-dolores.-4/?ref=affiliate&lt;/title&gt;
    &lt;/head&gt;
    &lt;body&gt;
        Redirecting to &lt;a href=&quot;https://www.target.com/p/sit-qui-dolores.-4/?ref=affiliate&quot;&gt;https://www.target.com/p/sit-qui-dolores.-4/?ref=affiliate&lt;/a&gt;.
    &lt;/body&gt;
&lt;/html&gt;</code>
 </pre>
    </span>
<span id="execution-results-GETapi-click--affiliateLink_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-click--affiliateLink_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-click--affiliateLink_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-click--affiliateLink_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-click--affiliateLink_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-click--affiliateLink_id-" data-method="GET"
      data-path="api/click/{affiliateLink_id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-click--affiliateLink_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-click--affiliateLink_id-"
                    onclick="tryItOut('GETapi-click--affiliateLink_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-click--affiliateLink_id-"
                    onclick="cancelTryOut('GETapi-click--affiliateLink_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-click--affiliateLink_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/click/{affiliateLink_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-click--affiliateLink_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-click--affiliateLink_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>affiliateLink_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="affiliateLink_id"                data-endpoint="GETapi-click--affiliateLink_id-"
               value="4"
               data-component="url">
    <br>
<p>The ID of the affiliateLink. Example: <code>4</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-categories">List all active categories.</h2>

<p>
</p>



<span id="example-requests-GETapi-categories">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/categories" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/categories"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-categories">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Categories retrieved successfully.&quot;,
    &quot;data&quot;: [
        {
            &quot;id&quot;: 6,
            &quot;name&quot;: &quot;Books&quot;,
            &quot;slug&quot;: &quot;books&quot;,
            &quot;icon&quot;: null
        },
        {
            &quot;id&quot;: 13,
            &quot;name&quot;: &quot;Chinese&quot;,
            &quot;slug&quot;: &quot;chinese&quot;,
            &quot;icon&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786812968/rfu3ckjqovwmydc1h894.png&quot;
        },
        {
            &quot;id&quot;: 11,
            &quot;name&quot;: &quot;Electronic&quot;,
            &quot;slug&quot;: &quot;electronic&quot;,
            &quot;icon&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786346393/gyxeu3xkfay6ab2fxywi.png&quot;
        },
        {
            &quot;id&quot;: 2,
            &quot;name&quot;: &quot;Fashion&quot;,
            &quot;slug&quot;: &quot;fashion&quot;,
            &quot;icon&quot;: null
        },
        {
            &quot;id&quot;: 4,
            &quot;name&quot;: &quot;Fitness&quot;,
            &quot;slug&quot;: &quot;fitness&quot;,
            &quot;icon&quot;: null
        },
        {
            &quot;id&quot;: 8,
            &quot;name&quot;: &quot;Food &amp; Drink&quot;,
            &quot;slug&quot;: &quot;food-drink&quot;,
            &quot;icon&quot;: null
        },
        {
            &quot;id&quot;: 5,
            &quot;name&quot;: &quot;Home &amp; Kitchen&quot;,
            &quot;slug&quot;: &quot;home-kitchen&quot;,
            &quot;icon&quot;: null
        },
        {
            &quot;id&quot;: 1,
            &quot;name&quot;: &quot;Pro Gaming Gear&quot;,
            &quot;slug&quot;: &quot;pro-gaming-gear&quot;,
            &quot;icon&quot;: null
        },
        {
            &quot;id&quot;: 7,
            &quot;name&quot;: &quot;Travel&quot;,
            &quot;slug&quot;: &quot;travel&quot;,
            &quot;icon&quot;: null
        }
    ]
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-categories" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-categories"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-categories"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-categories" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-categories">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-categories" data-method="GET"
      data-path="api/categories"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-categories', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-categories"
                    onclick="tryItOut('GETapi-categories');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-categories"
                    onclick="cancelTryOut('GETapi-categories');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-categories"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/categories</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-categories"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-categories"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-categories--category_id-">Show a single category.</h2>

<p>
</p>



<span id="example-requests-GETapi-categories--category_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/categories/2" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/categories/2"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-categories--category_id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Category retrieved successfully.&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 2,
        &quot;name&quot;: &quot;Fashion&quot;,
        &quot;slug&quot;: &quot;fashion&quot;,
        &quot;description&quot;: &quot;Clothing, shoes, and accessories&quot;,
        &quot;icon&quot;: null,
        &quot;is_active&quot;: true,
        &quot;created_at&quot;: &quot;2026-08-06T05:34:24.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-08-06T05:34:24.000000Z&quot;
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-categories--category_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-categories--category_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-categories--category_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-categories--category_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-categories--category_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-categories--category_id-" data-method="GET"
      data-path="api/categories/{category_id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-categories--category_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-categories--category_id-"
                    onclick="tryItOut('GETapi-categories--category_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-categories--category_id-"
                    onclick="cancelTryOut('GETapi-categories--category_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-categories--category_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/categories/{category_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-categories--category_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-categories--category_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>category_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="category_id"                data-endpoint="GETapi-categories--category_id-"
               value="2"
               data-component="url">
    <br>
<p>The ID of the category. Example: <code>2</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-influencers--username--profile">Get all products (paginated) with influencer profile.</h2>

<p>
</p>



<span id="example-requests-GETapi-influencers--username--profile">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/influencers/architecto/profile" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/influencers/architecto/profile"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-influencers--username--profile">
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Influencer not found.&quot;,
    &quot;errors&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-influencers--username--profile" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-influencers--username--profile"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-influencers--username--profile"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-influencers--username--profile" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-influencers--username--profile">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-influencers--username--profile" data-method="GET"
      data-path="api/influencers/{username}/profile"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-influencers--username--profile', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-influencers--username--profile"
                    onclick="tryItOut('GETapi-influencers--username--profile');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-influencers--username--profile"
                    onclick="cancelTryOut('GETapi-influencers--username--profile');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-influencers--username--profile"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/influencers/{username}/profile</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-influencers--username--profile"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-influencers--username--profile"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>username</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="username"                data-endpoint="GETapi-influencers--username--profile"
               value="architecto"
               data-component="url">
    <br>
<p>Example: <code>architecto</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-influencers--username--featured">Get featured products (max 6) with influencer profile.</h2>

<p>
</p>



<span id="example-requests-GETapi-influencers--username--featured">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/influencers/architecto/featured" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/influencers/architecto/featured"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-influencers--username--featured">
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Influencer not found.&quot;,
    &quot;errors&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-influencers--username--featured" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-influencers--username--featured"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-influencers--username--featured"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-influencers--username--featured" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-influencers--username--featured">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-influencers--username--featured" data-method="GET"
      data-path="api/influencers/{username}/featured"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-influencers--username--featured', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-influencers--username--featured"
                    onclick="tryItOut('GETapi-influencers--username--featured');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-influencers--username--featured"
                    onclick="cancelTryOut('GETapi-influencers--username--featured');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-influencers--username--featured"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/influencers/{username}/featured</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-influencers--username--featured"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-influencers--username--featured"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>username</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="username"                data-endpoint="GETapi-influencers--username--featured"
               value="architecto"
               data-component="url">
    <br>
<p>Example: <code>architecto</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-influencers--username--trending">Get trending products (max 6) with influencer profile.</h2>

<p>
</p>



<span id="example-requests-GETapi-influencers--username--trending">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/influencers/architecto/trending" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/influencers/architecto/trending"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-influencers--username--trending">
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Influencer not found.&quot;,
    &quot;errors&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-influencers--username--trending" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-influencers--username--trending"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-influencers--username--trending"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-influencers--username--trending" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-influencers--username--trending">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-influencers--username--trending" data-method="GET"
      data-path="api/influencers/{username}/trending"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-influencers--username--trending', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-influencers--username--trending"
                    onclick="tryItOut('GETapi-influencers--username--trending');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-influencers--username--trending"
                    onclick="cancelTryOut('GETapi-influencers--username--trending');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-influencers--username--trending"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/influencers/{username}/trending</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-influencers--username--trending"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-influencers--username--trending"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>username</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="username"                data-endpoint="GETapi-influencers--username--trending"
               value="architecto"
               data-component="url">
    <br>
<p>Example: <code>architecto</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-influencers--username--search">Search products of an influencer by keyword.</h2>

<p>
</p>



<span id="example-requests-GETapi-influencers--username--search">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/influencers/architecto/search" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/influencers/architecto/search"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-influencers--username--search">
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: false,
    &quot;message&quot;: &quot;Influencer not found.&quot;,
    &quot;errors&quot;: null
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-influencers--username--search" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-influencers--username--search"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-influencers--username--search"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-influencers--username--search" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-influencers--username--search">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-influencers--username--search" data-method="GET"
      data-path="api/influencers/{username}/search"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-influencers--username--search', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-influencers--username--search"
                    onclick="tryItOut('GETapi-influencers--username--search');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-influencers--username--search"
                    onclick="cancelTryOut('GETapi-influencers--username--search');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-influencers--username--search"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/influencers/{username}/search</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-influencers--username--search"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-influencers--username--search"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>username</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="username"                data-endpoint="GETapi-influencers--username--search"
               value="architecto"
               data-component="url">
    <br>
<p>Example: <code>architecto</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-banners">Get active banners (public).</h2>

<p>
</p>



<span id="example-requests-GETapi-banners">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/banners" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/banners"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-banners">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Banners retrieved successfully.&quot;,
    &quot;data&quot;: []
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-banners" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-banners"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-banners"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-banners" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-banners">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-banners" data-method="GET"
      data-path="api/banners"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-banners', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-banners"
                    onclick="tryItOut('GETapi-banners');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-banners"
                    onclick="cancelTryOut('GETapi-banners');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-banners"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/banners</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-banners"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-banners"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-home">Get homepage data (public) with caching.</h2>

<p>
</p>

<p>Store plain arrays, not Eloquent Collections.</p>

<span id="example-requests-GETapi-home">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/home" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/home"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-home">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Homepage data retrieved successfully.&quot;,
    &quot;data&quot;: {
        &quot;banners&quot;: [],
        &quot;top_influencers&quot;: [
            {
                &quot;id&quot;: 2,
                &quot;name&quot;: &quot;Test Influencer&quot;,
                &quot;email&quot;: &quot;influencer@biocart.com&quot;,
                &quot;email_verified_at&quot;: &quot;2026-08-06T11:28:16.000000Z&quot;,
                &quot;created_at&quot;: &quot;2026-08-06T05:34:24.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-11T05:39:16.000000Z&quot;,
                &quot;google_id&quot;: null,
                &quot;username&quot;: &quot;testinfluencer&quot;,
                &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786426740/dwk8ezrpfrmkpbw0rti9.jpg&quot;,
                &quot;is_active&quot;: true,
                &quot;clicks_count&quot;: 14
            },
            {
                &quot;id&quot;: 20,
                &quot;name&quot;: &quot;Bibek Poudelu&quot;,
                &quot;email&quot;: &quot;bibek.poudel.a24@icp.edu.np&quot;,
                &quot;email_verified_at&quot;: &quot;2026-08-14T09:49:47.000000Z&quot;,
                &quot;created_at&quot;: &quot;2026-08-14T09:41:47.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-15T17:26:03.000000Z&quot;,
                &quot;google_id&quot;: null,
                &quot;username&quot;: &quot;bibekpoudel1&quot;,
                &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786701117/dmxrlagask7iaibhhqte.jpg&quot;,
                &quot;is_active&quot;: true,
                &quot;clicks_count&quot;: 1
            },
            {
                &quot;id&quot;: 21,
                &quot;name&quot;: &quot;Bibek Poudel&quot;,
                &quot;email&quot;: &quot;bibekpoudel.a24@icp.edu.np&quot;,
                &quot;email_verified_at&quot;: null,
                &quot;created_at&quot;: &quot;2026-08-18T10:49:13.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-18T10:49:13.000000Z&quot;,
                &quot;google_id&quot;: null,
                &quot;username&quot;: &quot;bibekpoudel&quot;,
                &quot;avatar&quot;: null,
                &quot;is_active&quot;: true,
                &quot;clicks_count&quot;: 0
            }
        ],
        &quot;trending_products&quot;: [
            {
                &quot;id&quot;: 6,
                &quot;influencer_id&quot;: 2,
                &quot;category_id&quot;: 7,
                &quot;title&quot;: &quot;Aut qui delectus.&quot;,
                &quot;slug&quot;: &quot;aut-qui-delectus-6a741ce0c3a50&quot;,
                &quot;short_description&quot;: &quot;Praesentium aut autem eaque iste reprehenderit. Odit enim eum iusto illo asperiores quis.&quot;,
                &quot;full_description&quot;: &quot;Error dolorem nihil ut qui quas. Ut ut cupiditate doloremque voluptatum fugit. Perferendis reiciendis sit et quia et quo voluptatem et. Ab eligendi dolore et sequi.&quot;,
                &quot;review&quot;: &quot;Fuga temporibus perspiciatis consequuntur ut quos eum. Autem ut doloremque quis mollitia explicabo sint nobis.&quot;,
                &quot;images&quot;: [
                    &quot;https://via.placeholder.com/640x480.png/00aacc?text=omnis&quot;,
                    null
                ],
                &quot;price&quot;: &quot;249.23&quot;,
                &quot;discount_price&quot;: &quot;387.31&quot;,
                &quot;coupon_code&quot;: null,
                &quot;display_order&quot;: 5,
                &quot;is_featured&quot;: false,
                &quot;is_trending&quot;: true,
                &quot;is_active&quot;: true,
                &quot;created_at&quot;: &quot;2026-08-06T05:34:24.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-24T10:48:21.000000Z&quot;,
                &quot;clicks_count&quot;: 11
            },
            {
                &quot;id&quot;: 4,
                &quot;influencer_id&quot;: 2,
                &quot;category_id&quot;: 2,
                &quot;title&quot;: &quot;Sit qui dolores.&quot;,
                &quot;slug&quot;: &quot;sit-qui-dolores-6a741ce0c22de&quot;,
                &quot;short_description&quot;: &quot;Beatae assumenda et voluptate. Molestias nulla ducimus atque voluptate quasi dicta.&quot;,
                &quot;full_description&quot;: &quot;Odio numquam cumque nesciunt dolorem voluptatibus. Maxime ullam quae quia assumenda suscipit id nemo laborum. Voluptatibus dolorem quia est eos sapiente impedit.&quot;,
                &quot;review&quot;: &quot;Eius alias quo quis minus omnis rerum cupiditate. Ut fugiat fuga error quisquam.&quot;,
                &quot;images&quot;: [
                    &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786430492/apyjlwwjjxkak3vko3qu.jpg&quot;,
                    &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786430496/cm8pf8lk592ehp4i16yn.webp&quot;
                ],
                &quot;price&quot;: &quot;253.33&quot;,
                &quot;discount_price&quot;: null,
                &quot;coupon_code&quot;: &quot;SAVE22p&quot;,
                &quot;display_order&quot;: 4,
                &quot;is_featured&quot;: false,
                &quot;is_trending&quot;: false,
                &quot;is_active&quot;: true,
                &quot;created_at&quot;: &quot;2026-08-06T05:34:24.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-24T11:09:09.000000Z&quot;,
                &quot;clicks_count&quot;: 2
            },
            {
                &quot;id&quot;: 39,
                &quot;influencer_id&quot;: 19,
                &quot;category_id&quot;: 3,
                &quot;title&quot;: &quot;HaloGrow Hair Spray&quot;,
                &quot;slug&quot;: &quot;halogrow-hair-spray-6a7acb46046f8&quot;,
                &quot;short_description&quot;: &quot;HaloGrow Hair Spray is a lightweight daily hair growth spray formulated for both men and women who are experiencing thinning hair, excessive shedding, receding hairlines, or a lack of volume.&quot;,
                &quot;full_description&quot;: &quot;HaloGrow Hair Spray is a lightweight daily hair growth spray formulated for both men and women who are experiencing thinning hair, excessive shedding, receding hairlines, or a lack of volume. Designed to work directly on the scalp, the spray nourishes hair follicles with a blend of plant-based ingredients and clinically studied actives to help create the appearance of thicker, fuller, and healthier-looking hair. Its non-greasy formula absorbs quickly, making it easy to incorporate into your everyday hair care routine without affecting your hairstyle.\nCommon Hair Problems It Helps Address\nMany people experience gradual hair thinning due to aging, stress, hormonal changes, postpartum shedding, poor scalp health, or environmental factors. HaloGrow is formulated to support healthier-looking hair by nourishing the scalp, strengthening existing strands, reducing the appearance of daily hair shedding, and improving overall hair density. The formula also helps maintain scalp hydration and creates an ideal environment for stronger, more resilient hair growth over time.\nKey Ingredients\nHaloGrow combines five carefully selected ingredients that work together to support healthy hair:\nBiotin (Vitamin B7) helps strengthen hair by supporting natural keratin production.\nCaffeine helps energize the scalp and supports healthier hair follicles.\nCastor Oil deeply nourishes and moisturizes both the scalp and hair strands.\nAminexil is a clinically studied ingredient that helps maintain stronger hair follicle anchoring.\nHe Shou Wu is a traditional botanical extract used to support healthy, fuller-looking hair.\nBenefits\nWith consistent daily use, HaloGrow may help improve the appearance of hair thickness, reduce visible shedding, increase hair volume, and enhance shine while leaving hair soft and manageable. The lightweight spray leaves no sticky residue and is suitable for all hair types. According to the manufacturer, many users begin noticing improvements within several weeks, with more noticeable results typically developing after 8&ndash;12 weeks of regular application. Individual results may vary.\nHow to Use\nUsing HaloGrow is simple and takes only a few minutes each day:\nStart with a clean or slightly damp scalp.\nPart your hair to expose thinning or target areas.\nSpray HaloGrow directly onto the scalp rather than onto the hair strands.\nGently massage the product into the scalp using your fingertips for 1&ndash;2 minutes to promote even distribution.\nLeave the product in or rinse after about 30 minutes if preferred. For best results, use once daily and remain consistent with your routine.\nWhy Choose HaloGrow?\nHaloGrow stands out for its combination of naturally derived ingredients and clinically studied activities in a lightweight, paraben-free formula. It is suitable for both men and women, works with all hair types, and is designed for convenient at-home use. Every purchase from the official website is backed by a 30-day money-back guarantee, giving customers the opportunity to try the product with added confidence.&quot;,
                &quot;review&quot;: &quot;This is hands down one of the best investments I&#039;ve made this year. The value for money is incredible and I&#039;ve already recommended it to several friends and family members. Don&#039;t hesitate if you&#039;re on the fence about this one!&quot;,
                &quot;images&quot;: [
                    &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786432308/xlx8d84lbcqnjlbvnrva.png&quot;,
                    &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786432313/bfp5nvavi7xp9dtzv142.png&quot;
                ],
                &quot;price&quot;: &quot;19.99&quot;,
                &quot;discount_price&quot;: &quot;18.00&quot;,
                &quot;coupon_code&quot;: &quot;SAVE20&quot;,
                &quot;display_order&quot;: 0,
                &quot;is_featured&quot;: true,
                &quot;is_trending&quot;: false,
                &quot;is_active&quot;: true,
                &quot;created_at&quot;: &quot;2026-08-11T07:12:06.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-21T07:53:28.000000Z&quot;,
                &quot;clicks_count&quot;: 2
            },
            {
                &quot;id&quot;: 42,
                &quot;influencer_id&quot;: 2,
                &quot;category_id&quot;: 6,
                &quot;title&quot;: &quot;Test&quot;,
                &quot;slug&quot;: &quot;test-6a7d6e570c1d6&quot;,
                &quot;short_description&quot;: &quot;this is short description&quot;,
                &quot;full_description&quot;: &quot;&lt;h3&gt;Mock Product: Himalayan Handmade Woolen Bag&lt;/h3&gt;&lt;p&gt;&lt;strong&gt;Product Description&lt;/strong&gt;&lt;/p&gt;&lt;p&gt;A beautifully handcrafted woolen bag made by local Nepali artisans. Designed with traditional Himalayan patterns, this lightweight and durable bag is suitable for everyday use, shopping, travel, and casual outings. Each bag is carefully handmade, giving every piece a unique character.&lt;/p&gt;&lt;p&gt;&lt;strong&gt;Key Features&lt;/strong&gt;&lt;/p&gt;&lt;ul&gt;&lt;li&gt;&lt;p&gt;Handmade by local artisans&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Traditional Nepali-inspired design&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Lightweight and comfortable to carry&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Durable woolen material&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Suitable for everyday use&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Eco-friendly alternative to plastic bags&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Unique handcrafted patterns&lt;/p&gt;&lt;/li&gt;&lt;/ul&gt;&lt;p&gt;&lt;strong&gt;Specifications&lt;/strong&gt;&lt;/p&gt;&lt;p&gt;SpecificationDetailsProduct TypeHandmade Woolen BagMaterialHimalayan WoolColorMulti-colorDimensions35 &times; 30 &times; 10 cmWeightApprox. 350 gPatternTraditional NepaliClosureWooden ButtonHandle TypeShoulder StrapCountry of OriginNepalHandmadeYesSuitable ForMen &amp;amp; Women&lt;/p&gt;&lt;p&gt;&lt;strong&gt;What&#039;s Included&lt;/strong&gt;&lt;/p&gt;&lt;ul&gt;&lt;li&gt;&lt;p&gt;1 &times; Handmade Woolen Bag&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Handmade product information card&lt;/p&gt;&lt;/li&gt;&lt;/ul&gt;&lt;p&gt;&lt;strong&gt;Care Instructions&lt;/strong&gt;&lt;/p&gt;&lt;ul&gt;&lt;li&gt;&lt;p&gt;Hand wash with cold water&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Do not use strong detergents&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Do not bleach&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Air dry naturally&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Store in a dry place&lt;/p&gt;&lt;/li&gt;&lt;/ul&gt;&lt;p&gt;&lt;/p&gt;&quot;,
                &quot;review&quot;: &quot;&lt;p&gt;Mock Product: Himalayan Handmade Woolen Bag&lt;/p&gt;&lt;p&gt;&lt;strong&gt;Product Description&lt;/strong&gt;&lt;/p&gt;&lt;p&gt;A beautifully handcrafted woolen bag made by local Nepali artisans. Designed with traditional Himalayan patterns, this lightweight and durable bag is suitable for everyday use, shopping, travel, and casual outings. Each bag is carefully handmade, giving every piece a unique character.&lt;/p&gt;&lt;p&gt;&lt;strong&gt;Key Features&lt;/strong&gt;&lt;/p&gt;&lt;ul&gt;&lt;li&gt;&lt;p&gt;Handmade by local artisans&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Traditional Nepali-inspired design&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Lightweight and comfortable to carry&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Durable woolen material&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Suitable for everyday use&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Eco-friendly alternative to plastic bags&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Unique handcrafted patterns&lt;/p&gt;&lt;/li&gt;&lt;/ul&gt;&lt;p&gt;&lt;strong&gt;Specifications&lt;/strong&gt;&lt;/p&gt;&lt;p&gt;SpecificationDetailsProduct TypeHandmade Woolen BagMaterialHimalayan WoolColorMulti-colorDimensions35 &times; 30 &times; 10 cmWeightApprox. 350 gPatternTraditional NepaliClosureWooden ButtonHandle TypeShoulder StrapCountry of OriginNepalHandmadeYesSuitable ForMen &amp;amp; Women&lt;/p&gt;&lt;p&gt;&lt;strong&gt;What&#039;s Included&lt;/strong&gt;&lt;/p&gt;&lt;ul&gt;&lt;li&gt;&lt;p&gt;1 &times; Handmade Woolen Bag&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Handmade product information card&lt;/p&gt;&lt;/li&gt;&lt;/ul&gt;&lt;p&gt;&lt;strong&gt;Care Instructions&lt;/strong&gt;&lt;/p&gt;&lt;ul&gt;&lt;li&gt;&lt;p&gt;Hand wash with cold water&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Do not use strong detergents&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Do not bleach&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Air dry naturally&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Store in a dry place&lt;/p&gt;&lt;/li&gt;&lt;/ul&gt;&lt;p&gt;&lt;/p&gt;&quot;,
                &quot;images&quot;: [
                    &quot;/user-uploads/1788160938039-2ezb2dd.webp&quot;
                ],
                &quot;price&quot;: &quot;90.00&quot;,
                &quot;discount_price&quot;: &quot;9.00&quot;,
                &quot;coupon_code&quot;: &quot;save&quot;,
                &quot;display_order&quot;: 0,
                &quot;is_featured&quot;: true,
                &quot;is_trending&quot;: false,
                &quot;is_active&quot;: true,
                &quot;created_at&quot;: &quot;2026-08-13T07:12:23.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-31T07:22:33.000000Z&quot;,
                &quot;clicks_count&quot;: 1
            }
        ],
        &quot;featured_products&quot;: [
            {
                &quot;id&quot;: 39,
                &quot;title&quot;: &quot;HaloGrow Hair Spray&quot;,
                &quot;price&quot;: &quot;19.99&quot;,
                &quot;images&quot;: [
                    &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786432308/xlx8d84lbcqnjlbvnrva.png&quot;,
                    &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786432313/bfp5nvavi7xp9dtzv142.png&quot;
                ],
                &quot;category_id&quot;: 3,
                &quot;category&quot;: {
                    &quot;id&quot;: 3,
                    &quot;name&quot;: &quot;Beauty&quot;,
                    &quot;slug&quot;: &quot;beauty&quot;
                }
            },
            {
                &quot;id&quot;: 42,
                &quot;title&quot;: &quot;Test&quot;,
                &quot;price&quot;: &quot;90.00&quot;,
                &quot;images&quot;: [
                    &quot;/user-uploads/1788160938039-2ezb2dd.webp&quot;
                ],
                &quot;category_id&quot;: 6,
                &quot;category&quot;: {
                    &quot;id&quot;: 6,
                    &quot;name&quot;: &quot;Books&quot;,
                    &quot;slug&quot;: &quot;books&quot;
                }
            },
            {
                &quot;id&quot;: 43,
                &quot;title&quot;: &quot;PlayStation 4 (Black version)&quot;,
                &quot;price&quot;: &quot;49.99&quot;,
                &quot;images&quot;: [
                    &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786701339/z1utzmaczbdmkjdu0mkk.png&quot;
                ],
                &quot;category_id&quot;: 11,
                &quot;category&quot;: {
                    &quot;id&quot;: 11,
                    &quot;name&quot;: &quot;Electronic&quot;,
                    &quot;slug&quot;: &quot;electronic&quot;
                }
            },
            {
                &quot;id&quot;: 48,
                &quot;title&quot;: &quot;Test&quot;,
                &quot;price&quot;: &quot;90.00&quot;,
                &quot;images&quot;: [
                    &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1787295034/zjv7rzu3eojb4war4igp.png&quot;
                ],
                &quot;category_id&quot;: 13,
                &quot;category&quot;: {
                    &quot;id&quot;: 13,
                    &quot;name&quot;: &quot;Chinese&quot;,
                    &quot;slug&quot;: &quot;chinese&quot;
                }
            }
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-home" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-home"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-home"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-home" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-home">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-home" data-method="GET"
      data-path="api/home"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-home', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-home"
                    onclick="tryItOut('GETapi-home');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-home"
                    onclick="cancelTryOut('GETapi-home');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-home"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/home</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-home"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-home"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-search">GET api/search</h2>

<p>
</p>



<span id="example-requests-GETapi-search">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/search" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/search"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-search">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Search results retrieved successfully.&quot;,
    &quot;data&quot;: {
        &quot;influencers&quot;: [
            {
                &quot;id&quot;: 2,
                &quot;name&quot;: &quot;Test Influencer&quot;,
                &quot;email&quot;: null,
                &quot;username&quot;: &quot;testinfluencer&quot;,
                &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786426740/dwk8ezrpfrmkpbw0rti9.jpg&quot;,
                &quot;role&quot;: &quot;influencer&quot;,
                &quot;email_verified_at&quot;: null,
                &quot;created_at&quot;: null
            },
            {
                &quot;id&quot;: 20,
                &quot;name&quot;: &quot;Bibek Poudelu&quot;,
                &quot;email&quot;: null,
                &quot;username&quot;: &quot;bibekpoudel1&quot;,
                &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786701117/dmxrlagask7iaibhhqte.jpg&quot;,
                &quot;role&quot;: &quot;influencer&quot;,
                &quot;email_verified_at&quot;: null,
                &quot;created_at&quot;: null
            },
            {
                &quot;id&quot;: 21,
                &quot;name&quot;: &quot;Bibek Poudel&quot;,
                &quot;email&quot;: null,
                &quot;username&quot;: &quot;bibekpoudel&quot;,
                &quot;avatar&quot;: null,
                &quot;role&quot;: &quot;influencer&quot;,
                &quot;email_verified_at&quot;: null,
                &quot;created_at&quot;: null
            }
        ],
        &quot;categories&quot;: [
            {
                &quot;id&quot;: 2,
                &quot;name&quot;: &quot;Fashion&quot;,
                &quot;slug&quot;: &quot;fashion&quot;,
                &quot;icon&quot;: null
            },
            {
                &quot;id&quot;: 4,
                &quot;name&quot;: &quot;Fitness&quot;,
                &quot;slug&quot;: &quot;fitness&quot;,
                &quot;icon&quot;: null
            },
            {
                &quot;id&quot;: 5,
                &quot;name&quot;: &quot;Home &amp; Kitchen&quot;,
                &quot;slug&quot;: &quot;home-kitchen&quot;,
                &quot;icon&quot;: null
            },
            {
                &quot;id&quot;: 6,
                &quot;name&quot;: &quot;Books&quot;,
                &quot;slug&quot;: &quot;books&quot;,
                &quot;icon&quot;: null
            },
            {
                &quot;id&quot;: 7,
                &quot;name&quot;: &quot;Travel&quot;,
                &quot;slug&quot;: &quot;travel&quot;,
                &quot;icon&quot;: null
            },
            {
                &quot;id&quot;: 8,
                &quot;name&quot;: &quot;Food &amp; Drink&quot;,
                &quot;slug&quot;: &quot;food-drink&quot;,
                &quot;icon&quot;: null
            },
            {
                &quot;id&quot;: 1,
                &quot;name&quot;: &quot;Pro Gaming Gear&quot;,
                &quot;slug&quot;: &quot;pro-gaming-gear&quot;,
                &quot;icon&quot;: null
            },
            {
                &quot;id&quot;: 11,
                &quot;name&quot;: &quot;Electronic&quot;,
                &quot;slug&quot;: &quot;electronic&quot;,
                &quot;icon&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786346393/gyxeu3xkfay6ab2fxywi.png&quot;
            },
            {
                &quot;id&quot;: 13,
                &quot;name&quot;: &quot;Chinese&quot;,
                &quot;slug&quot;: &quot;chinese&quot;,
                &quot;icon&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786812968/rfu3ckjqovwmydc1h894.png&quot;
            }
        ],
        &quot;products&quot;: [
            {
                &quot;id&quot;: 43,
                &quot;title&quot;: &quot;PlayStation 4 (Black version)&quot;,
                &quot;slug&quot;: &quot;playstation-4-black-version-6a7ee621dc544&quot;,
                &quot;short_description&quot;: &quot;Best Gaming Console ever which is made by sony&quot;,
                &quot;full_description&quot;: null,
                &quot;review&quot;: null,
                &quot;images&quot;: [
                    &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786701339/z1utzmaczbdmkjdu0mkk.png&quot;
                ],
                &quot;price&quot;: &quot;49.99&quot;,
                &quot;discount_price&quot;: null,
                &quot;coupon_code&quot;: &quot;Save20&quot;,
                &quot;display_order&quot;: 0,
                &quot;is_featured&quot;: true,
                &quot;is_trending&quot;: true,
                &quot;is_active&quot;: true,
                &quot;created_at&quot;: &quot;2026-08-14T09:55:45.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-26T08:06:42.000000Z&quot;,
                &quot;category&quot;: {
                    &quot;id&quot;: 11,
                    &quot;name&quot;: &quot;Electronic&quot;,
                    &quot;slug&quot;: &quot;electronic&quot;
                },
                &quot;influencer&quot;: {
                    &quot;id&quot;: 20,
                    &quot;name&quot;: &quot;Bibek Poudelu&quot;,
                    &quot;username&quot;: &quot;bibekpoudel1&quot;,
                    &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786701117/dmxrlagask7iaibhhqte.jpg&quot;
                }
            },
            {
                &quot;id&quot;: 42,
                &quot;title&quot;: &quot;Test&quot;,
                &quot;slug&quot;: &quot;test-6a7d6e570c1d6&quot;,
                &quot;short_description&quot;: &quot;this is short description&quot;,
                &quot;full_description&quot;: &quot;&lt;h3&gt;Mock Product: Himalayan Handmade Woolen Bag&lt;/h3&gt;&lt;p&gt;&lt;strong&gt;Product Description&lt;/strong&gt;&lt;/p&gt;&lt;p&gt;A beautifully handcrafted woolen bag made by local Nepali artisans. Designed with traditional Himalayan patterns, this lightweight and durable bag is suitable for everyday use, shopping, travel, and casual outings. Each bag is carefully handmade, giving every piece a unique character.&lt;/p&gt;&lt;p&gt;&lt;strong&gt;Key Features&lt;/strong&gt;&lt;/p&gt;&lt;ul&gt;&lt;li&gt;&lt;p&gt;Handmade by local artisans&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Traditional Nepali-inspired design&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Lightweight and comfortable to carry&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Durable woolen material&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Suitable for everyday use&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Eco-friendly alternative to plastic bags&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Unique handcrafted patterns&lt;/p&gt;&lt;/li&gt;&lt;/ul&gt;&lt;p&gt;&lt;strong&gt;Specifications&lt;/strong&gt;&lt;/p&gt;&lt;p&gt;SpecificationDetailsProduct TypeHandmade Woolen BagMaterialHimalayan WoolColorMulti-colorDimensions35 &times; 30 &times; 10 cmWeightApprox. 350 gPatternTraditional NepaliClosureWooden ButtonHandle TypeShoulder StrapCountry of OriginNepalHandmadeYesSuitable ForMen &amp;amp; Women&lt;/p&gt;&lt;p&gt;&lt;strong&gt;What&#039;s Included&lt;/strong&gt;&lt;/p&gt;&lt;ul&gt;&lt;li&gt;&lt;p&gt;1 &times; Handmade Woolen Bag&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Handmade product information card&lt;/p&gt;&lt;/li&gt;&lt;/ul&gt;&lt;p&gt;&lt;strong&gt;Care Instructions&lt;/strong&gt;&lt;/p&gt;&lt;ul&gt;&lt;li&gt;&lt;p&gt;Hand wash with cold water&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Do not use strong detergents&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Do not bleach&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Air dry naturally&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Store in a dry place&lt;/p&gt;&lt;/li&gt;&lt;/ul&gt;&lt;p&gt;&lt;/p&gt;&quot;,
                &quot;review&quot;: &quot;&lt;p&gt;Mock Product: Himalayan Handmade Woolen Bag&lt;/p&gt;&lt;p&gt;&lt;strong&gt;Product Description&lt;/strong&gt;&lt;/p&gt;&lt;p&gt;A beautifully handcrafted woolen bag made by local Nepali artisans. Designed with traditional Himalayan patterns, this lightweight and durable bag is suitable for everyday use, shopping, travel, and casual outings. Each bag is carefully handmade, giving every piece a unique character.&lt;/p&gt;&lt;p&gt;&lt;strong&gt;Key Features&lt;/strong&gt;&lt;/p&gt;&lt;ul&gt;&lt;li&gt;&lt;p&gt;Handmade by local artisans&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Traditional Nepali-inspired design&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Lightweight and comfortable to carry&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Durable woolen material&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Suitable for everyday use&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Eco-friendly alternative to plastic bags&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Unique handcrafted patterns&lt;/p&gt;&lt;/li&gt;&lt;/ul&gt;&lt;p&gt;&lt;strong&gt;Specifications&lt;/strong&gt;&lt;/p&gt;&lt;p&gt;SpecificationDetailsProduct TypeHandmade Woolen BagMaterialHimalayan WoolColorMulti-colorDimensions35 &times; 30 &times; 10 cmWeightApprox. 350 gPatternTraditional NepaliClosureWooden ButtonHandle TypeShoulder StrapCountry of OriginNepalHandmadeYesSuitable ForMen &amp;amp; Women&lt;/p&gt;&lt;p&gt;&lt;strong&gt;What&#039;s Included&lt;/strong&gt;&lt;/p&gt;&lt;ul&gt;&lt;li&gt;&lt;p&gt;1 &times; Handmade Woolen Bag&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Handmade product information card&lt;/p&gt;&lt;/li&gt;&lt;/ul&gt;&lt;p&gt;&lt;strong&gt;Care Instructions&lt;/strong&gt;&lt;/p&gt;&lt;ul&gt;&lt;li&gt;&lt;p&gt;Hand wash with cold water&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Do not use strong detergents&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Do not bleach&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Air dry naturally&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Store in a dry place&lt;/p&gt;&lt;/li&gt;&lt;/ul&gt;&lt;p&gt;&lt;/p&gt;&quot;,
                &quot;images&quot;: [
                    &quot;/user-uploads/1788160938039-2ezb2dd.webp&quot;
                ],
                &quot;price&quot;: &quot;90.00&quot;,
                &quot;discount_price&quot;: &quot;9.00&quot;,
                &quot;coupon_code&quot;: &quot;save&quot;,
                &quot;display_order&quot;: 0,
                &quot;is_featured&quot;: true,
                &quot;is_trending&quot;: false,
                &quot;is_active&quot;: true,
                &quot;created_at&quot;: &quot;2026-08-13T07:12:23.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-31T07:22:33.000000Z&quot;,
                &quot;category&quot;: {
                    &quot;id&quot;: 6,
                    &quot;name&quot;: &quot;Books&quot;,
                    &quot;slug&quot;: &quot;books&quot;
                },
                &quot;influencer&quot;: {
                    &quot;id&quot;: 2,
                    &quot;name&quot;: &quot;Test Influencer&quot;,
                    &quot;username&quot;: &quot;testinfluencer&quot;,
                    &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786426740/dwk8ezrpfrmkpbw0rti9.jpg&quot;
                }
            },
            {
                &quot;id&quot;: 39,
                &quot;title&quot;: &quot;HaloGrow Hair Spray&quot;,
                &quot;slug&quot;: &quot;halogrow-hair-spray-6a7acb46046f8&quot;,
                &quot;short_description&quot;: &quot;HaloGrow Hair Spray is a lightweight daily hair growth spray formulated for both men and women who are experiencing thinning hair, excessive shedding, receding hairlines, or a lack of volume.&quot;,
                &quot;full_description&quot;: &quot;HaloGrow Hair Spray is a lightweight daily hair growth spray formulated for both men and women who are experiencing thinning hair, excessive shedding, receding hairlines, or a lack of volume. Designed to work directly on the scalp, the spray nourishes hair follicles with a blend of plant-based ingredients and clinically studied actives to help create the appearance of thicker, fuller, and healthier-looking hair. Its non-greasy formula absorbs quickly, making it easy to incorporate into your everyday hair care routine without affecting your hairstyle.\nCommon Hair Problems It Helps Address\nMany people experience gradual hair thinning due to aging, stress, hormonal changes, postpartum shedding, poor scalp health, or environmental factors. HaloGrow is formulated to support healthier-looking hair by nourishing the scalp, strengthening existing strands, reducing the appearance of daily hair shedding, and improving overall hair density. The formula also helps maintain scalp hydration and creates an ideal environment for stronger, more resilient hair growth over time.\nKey Ingredients\nHaloGrow combines five carefully selected ingredients that work together to support healthy hair:\nBiotin (Vitamin B7) helps strengthen hair by supporting natural keratin production.\nCaffeine helps energize the scalp and supports healthier hair follicles.\nCastor Oil deeply nourishes and moisturizes both the scalp and hair strands.\nAminexil is a clinically studied ingredient that helps maintain stronger hair follicle anchoring.\nHe Shou Wu is a traditional botanical extract used to support healthy, fuller-looking hair.\nBenefits\nWith consistent daily use, HaloGrow may help improve the appearance of hair thickness, reduce visible shedding, increase hair volume, and enhance shine while leaving hair soft and manageable. The lightweight spray leaves no sticky residue and is suitable for all hair types. According to the manufacturer, many users begin noticing improvements within several weeks, with more noticeable results typically developing after 8&ndash;12 weeks of regular application. Individual results may vary.\nHow to Use\nUsing HaloGrow is simple and takes only a few minutes each day:\nStart with a clean or slightly damp scalp.\nPart your hair to expose thinning or target areas.\nSpray HaloGrow directly onto the scalp rather than onto the hair strands.\nGently massage the product into the scalp using your fingertips for 1&ndash;2 minutes to promote even distribution.\nLeave the product in or rinse after about 30 minutes if preferred. For best results, use once daily and remain consistent with your routine.\nWhy Choose HaloGrow?\nHaloGrow stands out for its combination of naturally derived ingredients and clinically studied activities in a lightweight, paraben-free formula. It is suitable for both men and women, works with all hair types, and is designed for convenient at-home use. Every purchase from the official website is backed by a 30-day money-back guarantee, giving customers the opportunity to try the product with added confidence.&quot;,
                &quot;review&quot;: &quot;This is hands down one of the best investments I&#039;ve made this year. The value for money is incredible and I&#039;ve already recommended it to several friends and family members. Don&#039;t hesitate if you&#039;re on the fence about this one!&quot;,
                &quot;images&quot;: [
                    &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786432308/xlx8d84lbcqnjlbvnrva.png&quot;,
                    &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786432313/bfp5nvavi7xp9dtzv142.png&quot;
                ],
                &quot;price&quot;: &quot;19.99&quot;,
                &quot;discount_price&quot;: &quot;18.00&quot;,
                &quot;coupon_code&quot;: &quot;SAVE20&quot;,
                &quot;display_order&quot;: 0,
                &quot;is_featured&quot;: true,
                &quot;is_trending&quot;: false,
                &quot;is_active&quot;: true,
                &quot;created_at&quot;: &quot;2026-08-11T07:12:06.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-21T07:53:28.000000Z&quot;,
                &quot;category&quot;: {
                    &quot;id&quot;: 3,
                    &quot;name&quot;: &quot;Beauty&quot;,
                    &quot;slug&quot;: &quot;beauty&quot;
                },
                &quot;influencer&quot;: {
                    &quot;id&quot;: 19,
                    &quot;name&quot;: &quot;Bibek Poudel&quot;,
                    &quot;username&quot;: &quot;bibekpoudel855&quot;,
                    &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786432612/ucr4pat8lbpswbsuz4gl.jpg&quot;
                }
            },
            {
                &quot;id&quot;: 48,
                &quot;title&quot;: &quot;Test&quot;,
                &quot;slug&quot;: &quot;test-6a87f53fc34be&quot;,
                &quot;short_description&quot;: &quot;short&quot;,
                &quot;full_description&quot;: &quot;long description&quot;,
                &quot;review&quot;: &quot;review&quot;,
                &quot;images&quot;: [
                    &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1787295034/zjv7rzu3eojb4war4igp.png&quot;
                ],
                &quot;price&quot;: &quot;90.00&quot;,
                &quot;discount_price&quot;: null,
                &quot;coupon_code&quot;: &quot;save&quot;,
                &quot;display_order&quot;: 1,
                &quot;is_featured&quot;: true,
                &quot;is_trending&quot;: false,
                &quot;is_active&quot;: true,
                &quot;created_at&quot;: &quot;2026-08-21T06:50:39.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-21T06:54:45.000000Z&quot;,
                &quot;category&quot;: {
                    &quot;id&quot;: 13,
                    &quot;name&quot;: &quot;Chinese&quot;,
                    &quot;slug&quot;: &quot;chinese&quot;
                },
                &quot;influencer&quot;: {
                    &quot;id&quot;: 21,
                    &quot;name&quot;: &quot;Bibek Poudel&quot;,
                    &quot;username&quot;: &quot;bibekpoudel&quot;,
                    &quot;avatar&quot;: null
                }
            },
            {
                &quot;id&quot;: 46,
                &quot;title&quot;: &quot;New Product -u&quot;,
                &quot;slug&quot;: &quot;new-product-6a8077fe74d71&quot;,
                &quot;short_description&quot;: &quot;u - Premium Headset wwhich is cheap and quality&quot;,
                &quot;full_description&quot;: &quot;- - this is full description proper&quot;,
                &quot;review&quot;: &quot;- --this is my review which is too good&quot;,
                &quot;images&quot;: [
                    &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786804207/lfmmdghupoer5ubga0lj.png&quot;,
                    &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786813365/dzolsykebvabhbfnhbtn.png&quot;
                ],
                &quot;price&quot;: &quot;90.00&quot;,
                &quot;discount_price&quot;: &quot;2.00&quot;,
                &quot;coupon_code&quot;: &quot;save20&quot;,
                &quot;display_order&quot;: 1,
                &quot;is_featured&quot;: true,
                &quot;is_trending&quot;: true,
                &quot;is_active&quot;: true,
                &quot;created_at&quot;: &quot;2026-08-15T14:30:22.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-26T08:06:44.000000Z&quot;,
                &quot;category&quot;: {
                    &quot;id&quot;: 13,
                    &quot;name&quot;: &quot;Chinese&quot;,
                    &quot;slug&quot;: &quot;chinese&quot;
                },
                &quot;influencer&quot;: {
                    &quot;id&quot;: 20,
                    &quot;name&quot;: &quot;Bibek Poudelu&quot;,
                    &quot;username&quot;: &quot;bibekpoudel1&quot;,
                    &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786701117/dmxrlagask7iaibhhqte.jpg&quot;
                }
            },
            {
                &quot;id&quot;: 45,
                &quot;title&quot;: &quot;Wireless Headphones Pro&quot;,
                &quot;slug&quot;: &quot;wireless-headphones-pro-6a80745b1068e&quot;,
                &quot;short_description&quot;: &quot;Premium sound with 30-hour battery&quot;,
                &quot;full_description&quot;: &quot;&lt;h1&gt;Bibek Poudel&lt;/h1&gt;&lt;blockquote&gt;&lt;p&gt;this is good &lt;strong&gt;product &lt;/strong&gt;&lt;em&gt;and this is popuplar &lt;u&gt;an underline&lt;/u&gt;&lt;/em&gt;&lt;/p&gt;&lt;/blockquote&gt;&lt;ul&gt;&lt;li&gt;&lt;p&gt;this is bullet point&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;this is anohte r&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;&lt;s&gt;igfijij&lt;/s&gt;&lt;/p&gt;&lt;/li&gt;&lt;/ul&gt;&lt;p&gt;&lt;/p&gt;&lt;h2&gt;rithrit&lt;/h2&gt;&lt;p&gt;&lt;/p&gt;&lt;p&gt;&lt;/p&gt;&quot;,
                &quot;review&quot;: &quot;These are my top pick!&quot;,
                &quot;images&quot;: [
                    &quot;/user-uploads/1788101083190-zjmhboe.webp&quot;
                ],
                &quot;price&quot;: &quot;99.99&quot;,
                &quot;discount_price&quot;: &quot;79.99&quot;,
                &quot;coupon_code&quot;: &quot;SAVE20&quot;,
                &quot;display_order&quot;: 1,
                &quot;is_featured&quot;: true,
                &quot;is_trending&quot;: false,
                &quot;is_active&quot;: true,
                &quot;created_at&quot;: &quot;2026-08-15T14:14:51.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-30T15:41:57.000000Z&quot;,
                &quot;category&quot;: {
                    &quot;id&quot;: 1,
                    &quot;name&quot;: &quot;Pro Gaming Gear&quot;,
                    &quot;slug&quot;: &quot;pro-gaming-gear&quot;
                },
                &quot;influencer&quot;: {
                    &quot;id&quot;: 2,
                    &quot;name&quot;: &quot;Test Influencer&quot;,
                    &quot;username&quot;: &quot;testinfluencer&quot;,
                    &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786426740/dwk8ezrpfrmkpbw0rti9.jpg&quot;
                }
            },
            {
                &quot;id&quot;: 41,
                &quot;title&quot;: &quot;Bathroom&quot;,
                &quot;slug&quot;: &quot;bathroom-6a7ad92b46774&quot;,
                &quot;short_description&quot;: &quot;this is short desc&quot;,
                &quot;full_description&quot;: &quot;this is detailed desc&quot;,
                &quot;review&quot;: &quot;this is personal review&quot;,
                &quot;images&quot;: [
                    &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786435845/ddsgtpgjcdkhyoz55nrl.png&quot;
                ],
                &quot;price&quot;: &quot;90.00&quot;,
                &quot;discount_price&quot;: &quot;80.00&quot;,
                &quot;coupon_code&quot;: null,
                &quot;display_order&quot;: 1,
                &quot;is_featured&quot;: true,
                &quot;is_trending&quot;: false,
                &quot;is_active&quot;: true,
                &quot;created_at&quot;: &quot;2026-08-11T08:11:23.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-14T06:48:48.000000Z&quot;,
                &quot;category&quot;: {
                    &quot;id&quot;: 2,
                    &quot;name&quot;: &quot;Fashion&quot;,
                    &quot;slug&quot;: &quot;fashion&quot;
                },
                &quot;influencer&quot;: {
                    &quot;id&quot;: 19,
                    &quot;name&quot;: &quot;Bibek Poudel&quot;,
                    &quot;username&quot;: &quot;bibekpoudel855&quot;,
                    &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786432612/ucr4pat8lbpswbsuz4gl.jpg&quot;
                }
            },
            {
                &quot;id&quot;: 49,
                &quot;title&quot;: &quot;Test&quot;,
                &quot;slug&quot;: &quot;test-6a8bf101a9b4d&quot;,
                &quot;short_description&quot;: &quot;short&quot;,
                &quot;full_description&quot;: &quot;&lt;h3&gt;Mock Product: Himalayan Handmade Woolen Bag&lt;/h3&gt;&lt;p&gt;&lt;strong&gt;Product Description&lt;/strong&gt;&lt;/p&gt;&lt;p&gt;A beautifully handcrafted woolen bag made by local Nepali artisans. Designed with traditional Himalayan patterns, this lightweight and durable bag is suitable for everyday use, shopping, travel, and casual outings. Each bag is carefully handmade, giving every piece a unique character.&lt;/p&gt;&lt;p&gt;&lt;strong&gt;Key Features&lt;/strong&gt;&lt;/p&gt;&lt;ul&gt;&lt;li&gt;&lt;p&gt;Handmade by local artisans&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Traditional Nepali-inspired design&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Lightweight and comfortable to carry&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Durable woolen material&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Suitable for everyday use&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Eco-friendly alternative to plastic bags&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Unique handcrafted patterns&lt;/p&gt;&lt;/li&gt;&lt;/ul&gt;&lt;p&gt;&lt;strong&gt;Specifications&lt;/strong&gt;&lt;/p&gt;&lt;p&gt;SpecificationDetailsProduct TypeHandmade Woolen BagMaterialHimalayan WoolColorMulti-colorDimensions35 &times; 30 &times; 10 cmWeightApprox. 350 gPatternTraditional NepaliClosureWooden ButtonHandle TypeShoulder StrapCountry of OriginNepalHandmadeYesSuitable ForMen &amp;amp; Women&lt;/p&gt;&lt;p&gt;&lt;strong&gt;What&#039;s Included&lt;/strong&gt;&lt;/p&gt;&lt;ul&gt;&lt;li&gt;&lt;p&gt;1 &times; Handmade Woolen Bag&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Handmade product information card&lt;/p&gt;&lt;/li&gt;&lt;/ul&gt;&lt;p&gt;&lt;strong&gt;Care Instructions&lt;/strong&gt;&lt;/p&gt;&lt;ul&gt;&lt;li&gt;&lt;p&gt;Hand wash with cold water&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Do not use strong detergents&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Do not bleach&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Air dry naturally&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Store in a dry place&lt;/p&gt;&lt;/li&gt;&lt;/ul&gt;&lt;p&gt;&lt;/p&gt;&quot;,
                &quot;review&quot;: &quot;&lt;p&gt;Mock Product: Himalayan Handmade Woolen Bag&lt;/p&gt;&lt;p&gt;&lt;strong&gt;Product Description&lt;/strong&gt;&lt;/p&gt;&lt;p&gt;A beautifully handcrafted woolen bag made by local Nepali artisans. Designed with traditional Himalayan patterns, this lightweight and durable bag is suitable for everyday use, shopping, travel, and casual outings. Each bag is carefully handmade, giving every piece a unique character.&lt;/p&gt;&lt;p&gt;&lt;strong&gt;Key Features&lt;/strong&gt;&lt;/p&gt;&lt;ul&gt;&lt;li&gt;&lt;p&gt;Handmade by local artisans&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Traditional Nepali-inspired design&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Lightweight and comfortable to carry&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Durable woolen material&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Suitable for everyday use&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Eco-friendly alternative to plastic bags&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Unique handcrafted patterns&lt;/p&gt;&lt;/li&gt;&lt;/ul&gt;&lt;p&gt;&lt;strong&gt;Specifications&lt;/strong&gt;&lt;/p&gt;&lt;p&gt;SpecificationDetailsProduct TypeHandmade Woolen BagMaterialHimalayan WoolColorMulti-colorDimensions35 &times; 30 &times; 10 cmWeightApprox. 350 gPatternTraditional NepaliClosureWooden ButtonHandle TypeShoulder StrapCountry of OriginNepalHandmadeYesSuitable ForMen &amp;amp; Women&lt;/p&gt;&lt;p&gt;&lt;strong&gt;What&#039;s Included&lt;/strong&gt;&lt;/p&gt;&lt;ul&gt;&lt;li&gt;&lt;p&gt;1 &times; Handmade Woolen Bag&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Handmade product information card&lt;/p&gt;&lt;/li&gt;&lt;/ul&gt;&lt;p&gt;&lt;strong&gt;Care Instructions&lt;/strong&gt;&lt;/p&gt;&lt;ul&gt;&lt;li&gt;&lt;p&gt;Hand wash with cold water&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Do not use strong detergents&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Do not bleach&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Air dry naturally&lt;/p&gt;&lt;/li&gt;&lt;li&gt;&lt;p&gt;Store in a dry place&lt;/p&gt;&lt;/li&gt;&lt;/ul&gt;&lt;p&gt;&lt;/p&gt;&quot;,
                &quot;images&quot;: [
                    &quot;/user-uploads/1788157901836-1dusxtj.webp&quot;
                ],
                &quot;price&quot;: &quot;90.00&quot;,
                &quot;discount_price&quot;: null,
                &quot;coupon_code&quot;: null,
                &quot;display_order&quot;: 2,
                &quot;is_featured&quot;: true,
                &quot;is_trending&quot;: false,
                &quot;is_active&quot;: true,
                &quot;created_at&quot;: &quot;2026-08-24T07:21:37.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-31T06:31:45.000000Z&quot;,
                &quot;category&quot;: {
                    &quot;id&quot;: 6,
                    &quot;name&quot;: &quot;Books&quot;,
                    &quot;slug&quot;: &quot;books&quot;
                },
                &quot;influencer&quot;: {
                    &quot;id&quot;: 2,
                    &quot;name&quot;: &quot;Test Influencer&quot;,
                    &quot;username&quot;: &quot;testinfluencer&quot;,
                    &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786426740/dwk8ezrpfrmkpbw0rti9.jpg&quot;
                }
            },
            {
                &quot;id&quot;: 47,
                &quot;title&quot;: &quot;Pokhara&quot;,
                &quot;slug&quot;: &quot;pokhara-6a809d9dd8434&quot;,
                &quot;short_description&quot;: &quot;this is&quot;,
                &quot;full_description&quot;: &quot;this is proper descriptionn&quot;,
                &quot;review&quot;: &quot;LONG DESC&quot;,
                &quot;images&quot;: [
                    &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786813848/foakttnrvx1o88w2zze3.png&quot;
                ],
                &quot;price&quot;: &quot;90.00&quot;,
                &quot;discount_price&quot;: &quot;2.00&quot;,
                &quot;coupon_code&quot;: &quot;sve2&quot;,
                &quot;display_order&quot;: 2,
                &quot;is_featured&quot;: true,
                &quot;is_trending&quot;: false,
                &quot;is_active&quot;: true,
                &quot;created_at&quot;: &quot;2026-08-15T17:10:53.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-26T08:06:44.000000Z&quot;,
                &quot;category&quot;: {
                    &quot;id&quot;: 6,
                    &quot;name&quot;: &quot;Books&quot;,
                    &quot;slug&quot;: &quot;books&quot;
                },
                &quot;influencer&quot;: {
                    &quot;id&quot;: 20,
                    &quot;name&quot;: &quot;Bibek Poudelu&quot;,
                    &quot;username&quot;: &quot;bibekpoudel1&quot;,
                    &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786701117/dmxrlagask7iaibhhqte.jpg&quot;
                }
            },
            {
                &quot;id&quot;: 40,
                &quot;title&quot;: &quot;Water Bottle&quot;,
                &quot;slug&quot;: &quot;water-bottle-6a7ad6845f895&quot;,
                &quot;short_description&quot;: &quot;this is short&quot;,
                &quot;full_description&quot;: &quot;this is long desc&quot;,
                &quot;review&quot;: &quot;this is review&quot;,
                &quot;images&quot;: [
                    &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786435166/ijigacfsr1caoi2nu1vs.png&quot;
                ],
                &quot;price&quot;: &quot;90.00&quot;,
                &quot;discount_price&quot;: &quot;7.00&quot;,
                &quot;coupon_code&quot;: null,
                &quot;display_order&quot;: 2,
                &quot;is_featured&quot;: true,
                &quot;is_trending&quot;: false,
                &quot;is_active&quot;: true,
                &quot;created_at&quot;: &quot;2026-08-11T08:00:04.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-11T08:00:04.000000Z&quot;,
                &quot;category&quot;: {
                    &quot;id&quot;: 3,
                    &quot;name&quot;: &quot;Beauty&quot;,
                    &quot;slug&quot;: &quot;beauty&quot;
                },
                &quot;influencer&quot;: {
                    &quot;id&quot;: 19,
                    &quot;name&quot;: &quot;Bibek Poudel&quot;,
                    &quot;username&quot;: &quot;bibekpoudel855&quot;,
                    &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786432612/ucr4pat8lbpswbsuz4gl.jpg&quot;
                }
            },
            {
                &quot;id&quot;: 44,
                &quot;title&quot;: &quot;Best product ever - u&quot;,
                &quot;slug&quot;: &quot;best-product-ever-6a7ee687e6a60&quot;,
                &quot;short_description&quot;: &quot;sgfhdehgdgh&quot;,
                &quot;full_description&quot;: &quot;hgfdhgfdhgfdhgf&quot;,
                &quot;review&quot;: &quot;fdghfdhgfdhg&quot;,
                &quot;images&quot;: [
                    &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786813596/xevmux1cvbuthtlj15hg.png&quot;
                ],
                &quot;price&quot;: &quot;90.00&quot;,
                &quot;discount_price&quot;: &quot;2.00&quot;,
                &quot;coupon_code&quot;: &quot;s&quot;,
                &quot;display_order&quot;: 3,
                &quot;is_featured&quot;: false,
                &quot;is_trending&quot;: false,
                &quot;is_active&quot;: true,
                &quot;created_at&quot;: &quot;2026-08-14T09:57:27.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-26T08:06:42.000000Z&quot;,
                &quot;category&quot;: {
                    &quot;id&quot;: 6,
                    &quot;name&quot;: &quot;Books&quot;,
                    &quot;slug&quot;: &quot;books&quot;
                },
                &quot;influencer&quot;: {
                    &quot;id&quot;: 20,
                    &quot;name&quot;: &quot;Bibek Poudelu&quot;,
                    &quot;username&quot;: &quot;bibekpoudel1&quot;,
                    &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786701117/dmxrlagask7iaibhhqte.jpg&quot;
                }
            },
            {
                &quot;id&quot;: 12,
                &quot;title&quot;: &quot;Dolorem commodi sapiente.&quot;,
                &quot;slug&quot;: &quot;dolorem-commodi-sapiente-6a741ce0c82ad&quot;,
                &quot;short_description&quot;: &quot;Eos repudiandae aliquid dolores sed accusamus.&quot;,
                &quot;full_description&quot;: &quot;&lt;p&gt;Numquam sed cum dolores est dolorem sit non. Et provident sed accusamus voluptas error. Excepturi ut aut qui praesentium doloribus. Distinctio rerum non id vero consequuntur voluptatum.&lt;/p&gt;&quot;,
                &quot;review&quot;: &quot;Fugiat saepe rem ut explicabo dolore illo. Minus sint non voluptatem expedita repudiandae fugiat saepe voluptatem. Officiis minus ipsam ut nisi.&quot;,
                &quot;images&quot;: [
                    &quot;/user-uploads/1788104564899-br3wg2h.webp&quot;
                ],
                &quot;price&quot;: &quot;392.17&quot;,
                &quot;discount_price&quot;: null,
                &quot;coupon_code&quot;: null,
                &quot;display_order&quot;: 3,
                &quot;is_featured&quot;: false,
                &quot;is_trending&quot;: false,
                &quot;is_active&quot;: true,
                &quot;created_at&quot;: &quot;2026-08-06T05:34:24.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-30T15:42:55.000000Z&quot;,
                &quot;category&quot;: {
                    &quot;id&quot;: 1,
                    &quot;name&quot;: &quot;Pro Gaming Gear&quot;,
                    &quot;slug&quot;: &quot;pro-gaming-gear&quot;
                },
                &quot;influencer&quot;: {
                    &quot;id&quot;: 2,
                    &quot;name&quot;: &quot;Test Influencer&quot;,
                    &quot;username&quot;: &quot;testinfluencer&quot;,
                    &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786426740/dwk8ezrpfrmkpbw0rti9.jpg&quot;
                }
            },
            {
                &quot;id&quot;: 4,
                &quot;title&quot;: &quot;Sit qui dolores.&quot;,
                &quot;slug&quot;: &quot;sit-qui-dolores-6a741ce0c22de&quot;,
                &quot;short_description&quot;: &quot;Beatae assumenda et voluptate. Molestias nulla ducimus atque voluptate quasi dicta.&quot;,
                &quot;full_description&quot;: &quot;Odio numquam cumque nesciunt dolorem voluptatibus. Maxime ullam quae quia assumenda suscipit id nemo laborum. Voluptatibus dolorem quia est eos sapiente impedit.&quot;,
                &quot;review&quot;: &quot;Eius alias quo quis minus omnis rerum cupiditate. Ut fugiat fuga error quisquam.&quot;,
                &quot;images&quot;: [
                    &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786430492/apyjlwwjjxkak3vko3qu.jpg&quot;,
                    &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786430496/cm8pf8lk592ehp4i16yn.webp&quot;
                ],
                &quot;price&quot;: &quot;253.33&quot;,
                &quot;discount_price&quot;: null,
                &quot;coupon_code&quot;: &quot;SAVE22p&quot;,
                &quot;display_order&quot;: 4,
                &quot;is_featured&quot;: false,
                &quot;is_trending&quot;: false,
                &quot;is_active&quot;: true,
                &quot;created_at&quot;: &quot;2026-08-06T05:34:24.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-24T11:09:09.000000Z&quot;,
                &quot;category&quot;: {
                    &quot;id&quot;: 2,
                    &quot;name&quot;: &quot;Fashion&quot;,
                    &quot;slug&quot;: &quot;fashion&quot;
                },
                &quot;influencer&quot;: {
                    &quot;id&quot;: 2,
                    &quot;name&quot;: &quot;Test Influencer&quot;,
                    &quot;username&quot;: &quot;testinfluencer&quot;,
                    &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786426740/dwk8ezrpfrmkpbw0rti9.jpg&quot;
                }
            },
            {
                &quot;id&quot;: 6,
                &quot;title&quot;: &quot;Aut qui delectus.&quot;,
                &quot;slug&quot;: &quot;aut-qui-delectus-6a741ce0c3a50&quot;,
                &quot;short_description&quot;: &quot;Praesentium aut autem eaque iste reprehenderit. Odit enim eum iusto illo asperiores quis.&quot;,
                &quot;full_description&quot;: &quot;Error dolorem nihil ut qui quas. Ut ut cupiditate doloremque voluptatum fugit. Perferendis reiciendis sit et quia et quo voluptatem et. Ab eligendi dolore et sequi.&quot;,
                &quot;review&quot;: &quot;Fuga temporibus perspiciatis consequuntur ut quos eum. Autem ut doloremque quis mollitia explicabo sint nobis.&quot;,
                &quot;images&quot;: [
                    &quot;https://via.placeholder.com/640x480.png/00aacc?text=omnis&quot;,
                    null
                ],
                &quot;price&quot;: &quot;249.23&quot;,
                &quot;discount_price&quot;: &quot;387.31&quot;,
                &quot;coupon_code&quot;: null,
                &quot;display_order&quot;: 5,
                &quot;is_featured&quot;: false,
                &quot;is_trending&quot;: true,
                &quot;is_active&quot;: true,
                &quot;created_at&quot;: &quot;2026-08-06T05:34:24.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-24T10:48:21.000000Z&quot;,
                &quot;category&quot;: {
                    &quot;id&quot;: 7,
                    &quot;name&quot;: &quot;Travel&quot;,
                    &quot;slug&quot;: &quot;travel&quot;
                },
                &quot;influencer&quot;: {
                    &quot;id&quot;: 2,
                    &quot;name&quot;: &quot;Test Influencer&quot;,
                    &quot;username&quot;: &quot;testinfluencer&quot;,
                    &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786426740/dwk8ezrpfrmkpbw0rti9.jpg&quot;
                }
            },
            {
                &quot;id&quot;: 9,
                &quot;title&quot;: &quot;Id et.&quot;,
                &quot;slug&quot;: &quot;id-et-6a741ce0c618d&quot;,
                &quot;short_description&quot;: &quot;Voluptatem ducimus sequi non aut ut veritatis porro quod. Ut alias necessitatibus quo magni.&quot;,
                &quot;full_description&quot;: &quot;Saepe beatae cum consequuntur ut itaque. Animi qui neque adipisci esse sunt possimus totam. Iusto commodi autem assumenda incidunt.&quot;,
                &quot;review&quot;: &quot;Et atque est aspernatur mollitia reprehenderit voluptatem eveniet. Reiciendis dolorem repellendus dolorem ut.&quot;,
                &quot;images&quot;: [
                    &quot;https://via.placeholder.com/640x480.png/005522?text=deserunt&quot;,
                    &quot;https://via.placeholder.com/640x480.png/005588?text=qui&quot;
                ],
                &quot;price&quot;: &quot;235.81&quot;,
                &quot;discount_price&quot;: &quot;54.79&quot;,
                &quot;coupon_code&quot;: &quot;SAVE37v&quot;,
                &quot;display_order&quot;: 6,
                &quot;is_featured&quot;: false,
                &quot;is_trending&quot;: false,
                &quot;is_active&quot;: true,
                &quot;created_at&quot;: &quot;2026-08-06T05:34:24.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-24T10:48:21.000000Z&quot;,
                &quot;category&quot;: {
                    &quot;id&quot;: 5,
                    &quot;name&quot;: &quot;Home &amp; Kitchen&quot;,
                    &quot;slug&quot;: &quot;home-kitchen&quot;
                },
                &quot;influencer&quot;: {
                    &quot;id&quot;: 2,
                    &quot;name&quot;: &quot;Test Influencer&quot;,
                    &quot;username&quot;: &quot;testinfluencer&quot;,
                    &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786426740/dwk8ezrpfrmkpbw0rti9.jpg&quot;
                }
            },
            {
                &quot;id&quot;: 7,
                &quot;title&quot;: &quot;Laboriosam error.&quot;,
                &quot;slug&quot;: &quot;laboriosam-error-6a741ce0c45e8&quot;,
                &quot;short_description&quot;: &quot;Corrupti delectus et eum esse. Est eum nam dolor quaerat.&quot;,
                &quot;full_description&quot;: &quot;Dignissimos dolor autem maiores perspiciatis voluptates repellendus dolor. Quibusdam voluptas sit reprehenderit voluptate. Praesentium ducimus ad sit ipsam. Illo nesciunt consectetur aperiam facilis.&quot;,
                &quot;review&quot;: &quot;Facilis quidem nihil dignissimos consequuntur. Eum laudantium itaque earum voluptate error ea.&quot;,
                &quot;images&quot;: [
                    &quot;https://via.placeholder.com/640x480.png/0055dd?text=quasi&quot;,
                    &quot;https://via.placeholder.com/640x480.png/00ccbb?text=quia&quot;
                ],
                &quot;price&quot;: &quot;233.56&quot;,
                &quot;discount_price&quot;: null,
                &quot;coupon_code&quot;: &quot;SAVE17u&quot;,
                &quot;display_order&quot;: 7,
                &quot;is_featured&quot;: false,
                &quot;is_trending&quot;: true,
                &quot;is_active&quot;: true,
                &quot;created_at&quot;: &quot;2026-08-06T05:34:24.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-24T10:48:21.000000Z&quot;,
                &quot;category&quot;: {
                    &quot;id&quot;: 4,
                    &quot;name&quot;: &quot;Fitness&quot;,
                    &quot;slug&quot;: &quot;fitness&quot;
                },
                &quot;influencer&quot;: {
                    &quot;id&quot;: 2,
                    &quot;name&quot;: &quot;Test Influencer&quot;,
                    &quot;username&quot;: &quot;testinfluencer&quot;,
                    &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786426740/dwk8ezrpfrmkpbw0rti9.jpg&quot;
                }
            },
            {
                &quot;id&quot;: 10,
                &quot;title&quot;: &quot;Perferendis sapiente.&quot;,
                &quot;slug&quot;: &quot;perferendis-sapiente-6a741ce0c6f94&quot;,
                &quot;short_description&quot;: &quot;Dolorem repudiandae praesentium quia iste. Magnam iure voluptas consequuntur vero suscipit illum voluptatem.&quot;,
                &quot;full_description&quot;: &quot;Nobis laudantium cumque beatae dolorum aut amet voluptatem. Eveniet qui veritatis praesentium est provident aut vel. Reprehenderit id a et quo eligendi eum eius esse.&quot;,
                &quot;review&quot;: &quot;Enim qui nesciunt quidem ducimus eum libero. Enim quia eum voluptatibus quae minus. Consectetur asperiores sint qui quisquam earum sint earum.&quot;,
                &quot;images&quot;: [
                    &quot;https://via.placeholder.com/640x480.png/00ee66?text=doloremque&quot;,
                    null
                ],
                &quot;price&quot;: &quot;182.15&quot;,
                &quot;discount_price&quot;: &quot;285.95&quot;,
                &quot;coupon_code&quot;: &quot;SAVE13h&quot;,
                &quot;display_order&quot;: 8,
                &quot;is_featured&quot;: false,
                &quot;is_trending&quot;: false,
                &quot;is_active&quot;: true,
                &quot;created_at&quot;: &quot;2026-08-06T05:34:24.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-24T10:48:21.000000Z&quot;,
                &quot;category&quot;: {
                    &quot;id&quot;: 4,
                    &quot;name&quot;: &quot;Fitness&quot;,
                    &quot;slug&quot;: &quot;fitness&quot;
                },
                &quot;influencer&quot;: {
                    &quot;id&quot;: 2,
                    &quot;name&quot;: &quot;Test Influencer&quot;,
                    &quot;username&quot;: &quot;testinfluencer&quot;,
                    &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786426740/dwk8ezrpfrmkpbw0rti9.jpg&quot;
                }
            },
            {
                &quot;id&quot;: 8,
                &quot;title&quot;: &quot;Fugiat corporis quod modi.&quot;,
                &quot;slug&quot;: &quot;fugiat-corporis-quod-modi-6a741ce0c516f&quot;,
                &quot;short_description&quot;: &quot;Cum voluptas aut sint.&quot;,
                &quot;full_description&quot;: &quot;Facere suscipit dolor voluptatem et ducimus. Sint nisi sunt repellendus earum. Eos odit velit et sapiente modi explicabo ut. Ea veritatis consequatur nam magni reiciendis.&quot;,
                &quot;review&quot;: &quot;Dolorum mollitia odio officia velit id tempore. Deleniti aperiam expedita minima similique. Aut odit qui perferendis esse.&quot;,
                &quot;images&quot;: [
                    &quot;https://via.placeholder.com/640x480.png/004422?text=recusandae&quot;,
                    &quot;https://via.placeholder.com/640x480.png/0088ee?text=animi&quot;
                ],
                &quot;price&quot;: &quot;117.59&quot;,
                &quot;discount_price&quot;: &quot;45.85&quot;,
                &quot;coupon_code&quot;: &quot;SAVE11s&quot;,
                &quot;display_order&quot;: 10,
                &quot;is_featured&quot;: false,
                &quot;is_trending&quot;: false,
                &quot;is_active&quot;: true,
                &quot;created_at&quot;: &quot;2026-08-06T05:34:24.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-24T10:48:21.000000Z&quot;,
                &quot;category&quot;: {
                    &quot;id&quot;: 7,
                    &quot;name&quot;: &quot;Travel&quot;,
                    &quot;slug&quot;: &quot;travel&quot;
                },
                &quot;influencer&quot;: {
                    &quot;id&quot;: 2,
                    &quot;name&quot;: &quot;Test Influencer&quot;,
                    &quot;username&quot;: &quot;testinfluencer&quot;,
                    &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786426740/dwk8ezrpfrmkpbw0rti9.jpg&quot;
                }
            },
            {
                &quot;id&quot;: 11,
                &quot;title&quot;: &quot;Accusamus et impedit aut.&quot;,
                &quot;slug&quot;: &quot;accusamus-et-impedit-aut-6a741ce0c7924&quot;,
                &quot;short_description&quot;: &quot;Laboriosam eos consequuntur quia suscipit at et.&quot;,
                &quot;full_description&quot;: &quot;Non voluptatibus quibusdam qui ea consequatur ipsum iure rem. Consequuntur aut facilis dolor iste non itaque et. Incidunt iure fugiat aut voluptas in.&quot;,
                &quot;review&quot;: &quot;Numquam incidunt aut tenetur aperiam autem molestiae. Eum omnis omnis laudantium quo. Cupiditate veniam quo officiis quo.&quot;,
                &quot;images&quot;: [
                    &quot;https://via.placeholder.com/640x480.png/000077?text=sit&quot;,
                    &quot;https://via.placeholder.com/640x480.png/000066?text=sunt&quot;
                ],
                &quot;price&quot;: &quot;428.63&quot;,
                &quot;discount_price&quot;: &quot;398.99&quot;,
                &quot;coupon_code&quot;: &quot;SAVE11l&quot;,
                &quot;display_order&quot;: 11,
                &quot;is_featured&quot;: false,
                &quot;is_trending&quot;: false,
                &quot;is_active&quot;: true,
                &quot;created_at&quot;: &quot;2026-08-06T05:34:24.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-24T10:48:21.000000Z&quot;,
                &quot;category&quot;: {
                    &quot;id&quot;: 6,
                    &quot;name&quot;: &quot;Books&quot;,
                    &quot;slug&quot;: &quot;books&quot;
                },
                &quot;influencer&quot;: {
                    &quot;id&quot;: 2,
                    &quot;name&quot;: &quot;Test Influencer&quot;,
                    &quot;username&quot;: &quot;testinfluencer&quot;,
                    &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786426740/dwk8ezrpfrmkpbw0rti9.jpg&quot;
                }
            },
            {
                &quot;id&quot;: 13,
                &quot;title&quot;: &quot;Voluptatem cum fuga et.&quot;,
                &quot;slug&quot;: &quot;voluptatem-cum-fuga-et-6a741ce0c8bdc&quot;,
                &quot;short_description&quot;: &quot;Quo eos asperiores expedita rerum.&quot;,
                &quot;full_description&quot;: &quot;Voluptatem et quidem consequatur et. Temporibus dicta incidunt nihil molestiae est magnam aliquid amet. Molestias voluptas alias occaecati corrupti assumenda dolores officia.&quot;,
                &quot;review&quot;: &quot;Quis quidem enim et. Accusamus commodi quis itaque dolor.&quot;,
                &quot;images&quot;: [
                    &quot;https://via.placeholder.com/640x480.png/0066aa?text=eos&quot;,
                    null
                ],
                &quot;price&quot;: &quot;381.67&quot;,
                &quot;discount_price&quot;: null,
                &quot;coupon_code&quot;: &quot;SAVE08r&quot;,
                &quot;display_order&quot;: 12,
                &quot;is_featured&quot;: true,
                &quot;is_trending&quot;: true,
                &quot;is_active&quot;: true,
                &quot;created_at&quot;: &quot;2026-08-06T05:34:24.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-24T10:48:21.000000Z&quot;,
                &quot;category&quot;: {
                    &quot;id&quot;: 4,
                    &quot;name&quot;: &quot;Fitness&quot;,
                    &quot;slug&quot;: &quot;fitness&quot;
                },
                &quot;influencer&quot;: {
                    &quot;id&quot;: 2,
                    &quot;name&quot;: &quot;Test Influencer&quot;,
                    &quot;username&quot;: &quot;testinfluencer&quot;,
                    &quot;avatar&quot;: &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786426740/dwk8ezrpfrmkpbw0rti9.jpg&quot;
                }
            }
        ],
        &quot;filters&quot;: [],
        &quot;meta&quot;: {
            &quot;product_total&quot;: 37,
            &quot;product_per_page&quot;: 20,
            &quot;product_current_page&quot;: 1,
            &quot;product_last_page&quot;: 2
        }
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-search" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-search"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-search"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-search" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-search">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-search" data-method="GET"
      data-path="api/search"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-search', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-search"
                    onclick="tryItOut('GETapi-search');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-search"
                    onclick="cancelTryOut('GETapi-search');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-search"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/search</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-search"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-search"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-public-collections">GET api/public/collections</h2>

<p>
</p>



<span id="example-requests-GETapi-public-collections">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/public/collections" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/public/collections"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-public-collections">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Collections retrieved successfully.&quot;,
    &quot;data&quot;: [
        {
            &quot;id&quot;: 8,
            &quot;name&quot;: &quot;My Camera Collections&quot;,
            &quot;slug&quot;: &quot;my-camera-collections-6a8078670ffd4&quot;,
            &quot;description&quot;: &quot;this is my camera collection where i am good&quot;,
            &quot;display_order&quot;: 1,
            &quot;is_active&quot;: true,
            &quot;created_at&quot;: &quot;2026-08-15T14:32:07.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-15T15:29:35.000000Z&quot;
        },
        {
            &quot;id&quot;: 7,
            &quot;name&quot;: &quot;My Fitness&quot;,
            &quot;slug&quot;: &quot;my-fitness-6a7ad58c93101&quot;,
            &quot;description&quot;: &quot;desc&quot;,
            &quot;display_order&quot;: 1,
            &quot;is_active&quot;: true,
            &quot;created_at&quot;: &quot;2026-08-11T07:55:56.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-21T08:01:54.000000Z&quot;
        },
        {
            &quot;id&quot;: 9,
            &quot;name&quot;: &quot;My Camera Setup&quot;,
            &quot;slug&quot;: &quot;my-camera-setup-6a8806bfb0b34&quot;,
            &quot;description&quot;: &quot;this is description&quot;,
            &quot;display_order&quot;: 1,
            &quot;is_active&quot;: true,
            &quot;created_at&quot;: &quot;2026-08-21T08:05:19.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-08-21T08:05:19.000000Z&quot;
        }
    ]
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-public-collections" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-public-collections"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-public-collections"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-public-collections" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-public-collections">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-public-collections" data-method="GET"
      data-path="api/public/collections"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-public-collections', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-public-collections"
                    onclick="tryItOut('GETapi-public-collections');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-public-collections"
                    onclick="cancelTryOut('GETapi-public-collections');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-public-collections"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/public/collections</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-public-collections"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-public-collections"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-public-collections--collection_id-">Public: Get a single collection with its products.</h2>

<p>
</p>



<span id="example-requests-GETapi-public-collections--collection_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/public/collections/8" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/public/collections/8"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-public-collections--collection_id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;success&quot;: true,
    &quot;message&quot;: &quot;Collection retrieved successfully.&quot;,
    &quot;data&quot;: {
        &quot;id&quot;: 8,
        &quot;name&quot;: &quot;My Camera Collections&quot;,
        &quot;slug&quot;: &quot;my-camera-collections-6a8078670ffd4&quot;,
        &quot;description&quot;: &quot;this is my camera collection where i am good&quot;,
        &quot;display_order&quot;: 1,
        &quot;is_active&quot;: true,
        &quot;products&quot;: [
            {
                &quot;id&quot;: 44,
                &quot;title&quot;: &quot;Best product ever - u&quot;,
                &quot;slug&quot;: &quot;best-product-ever-6a7ee687e6a60&quot;,
                &quot;short_description&quot;: &quot;sgfhdehgdgh&quot;,
                &quot;full_description&quot;: &quot;hgfdhgfdhgfdhgf&quot;,
                &quot;review&quot;: &quot;fdghfdhgfdhg&quot;,
                &quot;images&quot;: [
                    &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786813596/xevmux1cvbuthtlj15hg.png&quot;
                ],
                &quot;price&quot;: &quot;90.00&quot;,
                &quot;discount_price&quot;: &quot;2.00&quot;,
                &quot;coupon_code&quot;: &quot;s&quot;,
                &quot;display_order&quot;: 0,
                &quot;is_featured&quot;: false,
                &quot;is_trending&quot;: false,
                &quot;is_active&quot;: true,
                &quot;pivot&quot;: {
                    &quot;collection_id&quot;: 8,
                    &quot;product_id&quot;: 44,
                    &quot;display_order&quot;: 0
                },
                &quot;created_at&quot;: &quot;2026-08-14T09:57:27.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-26T08:06:42.000000Z&quot;,
                &quot;category&quot;: {
                    &quot;id&quot;: 6,
                    &quot;name&quot;: &quot;Books&quot;,
                    &quot;slug&quot;: &quot;books&quot;
                },
                &quot;influencer&quot;: {
                    &quot;id&quot;: 20,
                    &quot;name&quot;: &quot;Bibek Poudelu&quot;,
                    &quot;username&quot;: &quot;bibekpoudel1&quot;,
                    &quot;avatar&quot;: null
                }
            },
            {
                &quot;id&quot;: 46,
                &quot;title&quot;: &quot;New Product -u&quot;,
                &quot;slug&quot;: &quot;new-product-6a8077fe74d71&quot;,
                &quot;short_description&quot;: &quot;u - Premium Headset wwhich is cheap and quality&quot;,
                &quot;full_description&quot;: &quot;- - this is full description proper&quot;,
                &quot;review&quot;: &quot;- --this is my review which is too good&quot;,
                &quot;images&quot;: [
                    &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786804207/lfmmdghupoer5ubga0lj.png&quot;,
                    &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786813365/dzolsykebvabhbfnhbtn.png&quot;
                ],
                &quot;price&quot;: &quot;90.00&quot;,
                &quot;discount_price&quot;: &quot;2.00&quot;,
                &quot;coupon_code&quot;: &quot;save20&quot;,
                &quot;display_order&quot;: 1,
                &quot;is_featured&quot;: true,
                &quot;is_trending&quot;: true,
                &quot;is_active&quot;: true,
                &quot;pivot&quot;: {
                    &quot;collection_id&quot;: 8,
                    &quot;product_id&quot;: 46,
                    &quot;display_order&quot;: 1
                },
                &quot;created_at&quot;: &quot;2026-08-15T14:30:22.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-26T08:06:44.000000Z&quot;,
                &quot;category&quot;: {
                    &quot;id&quot;: 13,
                    &quot;name&quot;: &quot;Chinese&quot;,
                    &quot;slug&quot;: &quot;chinese&quot;
                },
                &quot;influencer&quot;: {
                    &quot;id&quot;: 20,
                    &quot;name&quot;: &quot;Bibek Poudelu&quot;,
                    &quot;username&quot;: &quot;bibekpoudel1&quot;,
                    &quot;avatar&quot;: null
                }
            },
            {
                &quot;id&quot;: 43,
                &quot;title&quot;: &quot;PlayStation 4 (Black version)&quot;,
                &quot;slug&quot;: &quot;playstation-4-black-version-6a7ee621dc544&quot;,
                &quot;short_description&quot;: &quot;Best Gaming Console ever which is made by sony&quot;,
                &quot;full_description&quot;: null,
                &quot;review&quot;: null,
                &quot;images&quot;: [
                    &quot;https://res.cloudinary.com/drbi0p4j0/image/upload/v1786701339/z1utzmaczbdmkjdu0mkk.png&quot;
                ],
                &quot;price&quot;: &quot;49.99&quot;,
                &quot;discount_price&quot;: null,
                &quot;coupon_code&quot;: &quot;Save20&quot;,
                &quot;display_order&quot;: 2,
                &quot;is_featured&quot;: true,
                &quot;is_trending&quot;: true,
                &quot;is_active&quot;: true,
                &quot;pivot&quot;: {
                    &quot;collection_id&quot;: 8,
                    &quot;product_id&quot;: 43,
                    &quot;display_order&quot;: 2
                },
                &quot;created_at&quot;: &quot;2026-08-14T09:55:45.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-08-26T08:06:42.000000Z&quot;,
                &quot;category&quot;: {
                    &quot;id&quot;: 11,
                    &quot;name&quot;: &quot;Electronic&quot;,
                    &quot;slug&quot;: &quot;electronic&quot;
                },
                &quot;influencer&quot;: {
                    &quot;id&quot;: 20,
                    &quot;name&quot;: &quot;Bibek Poudelu&quot;,
                    &quot;username&quot;: &quot;bibekpoudel1&quot;,
                    &quot;avatar&quot;: null
                }
            }
        ],
        &quot;created_at&quot;: &quot;2026-08-15T14:32:07.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-08-15T15:29:35.000000Z&quot;
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-public-collections--collection_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-public-collections--collection_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-public-collections--collection_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-public-collections--collection_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-public-collections--collection_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-public-collections--collection_id-" data-method="GET"
      data-path="api/public/collections/{collection_id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-public-collections--collection_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-public-collections--collection_id-"
                    onclick="tryItOut('GETapi-public-collections--collection_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-public-collections--collection_id-"
                    onclick="cancelTryOut('GETapi-public-collections--collection_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-public-collections--collection_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/public/collections/{collection_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-public-collections--collection_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-public-collections--collection_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>collection_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="collection_id"                data-endpoint="GETapi-public-collections--collection_id-"
               value="8"
               data-component="url">
    <br>
<p>The ID of the collection. Example: <code>8</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-POSTapi-register">Register a new user (default role: influencer)</h2>

<p>
</p>



<span id="example-requests-POSTapi-register">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/register" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": \"b\",
    \"email\": \"zbailey@example.net\",
    \"password\": \"-0pBNvYgxw\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/register"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": "b",
    "email": "zbailey@example.net",
    "password": "-0pBNvYgxw"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-register">
</span>
<span id="execution-results-POSTapi-register" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-register"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-register"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-register" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-register">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-register" data-method="POST"
      data-path="api/register"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-register', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-register"
                    onclick="tryItOut('POSTapi-register');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-register"
                    onclick="cancelTryOut('POSTapi-register');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-register"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/register</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-register"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-register"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="name"                data-endpoint="POSTapi-register"
               value="b"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>b</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-register"
               value="zbailey@example.net"
               data-component="body">
    <br>
<p>Must be a valid email address. Must not be greater than 255 characters. Example: <code>zbailey@example.net</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="password"                data-endpoint="POSTapi-register"
               value="-0pBNvYgxw"
               data-component="body">
    <br>
<p>Must be at least 8 characters. Example: <code>-0pBNvYgxw</code></p>
        </div>
        </form>

                    <h2 id="endpoints-POSTapi-login">Login with email/password (only if email verified)</h2>

<p>
</p>



<span id="example-requests-POSTapi-login">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/login" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"email\": \"gbailey@example.net\",
    \"password\": \"|]|{+-\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/login"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "email": "gbailey@example.net",
    "password": "|]|{+-"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-login">
</span>
<span id="execution-results-POSTapi-login" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-login"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-login"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-login" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-login">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-login" data-method="POST"
      data-path="api/login"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-login', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-login"
                    onclick="tryItOut('POSTapi-login');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-login"
                    onclick="cancelTryOut('POSTapi-login');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-login"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/login</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-login"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-login"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-login"
               value="gbailey@example.net"
               data-component="body">
    <br>
<p>Must be a valid email address. Example: <code>gbailey@example.net</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="password"                data-endpoint="POSTapi-login"
               value="|]|{+-"
               data-component="body">
    <br>
<p>Example: <code>|]|{+-</code></p>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-email-verify--id---hash-">GET api/email/verify/{id}/{hash}</h2>

<p>
</p>



<span id="example-requests-GETapi-email-verify--id---hash-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/email/verify/architecto/architecto" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/email/verify/architecto/architecto"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-email-verify--id---hash-">
            <blockquote>
            <p>Example response (403):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Invalid signature.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-email-verify--id---hash-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-email-verify--id---hash-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-email-verify--id---hash-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-email-verify--id---hash-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-email-verify--id---hash-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-email-verify--id---hash-" data-method="GET"
      data-path="api/email/verify/{id}/{hash}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-email-verify--id---hash-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-email-verify--id---hash-"
                    onclick="tryItOut('GETapi-email-verify--id---hash-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-email-verify--id---hash-"
                    onclick="cancelTryOut('GETapi-email-verify--id---hash-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-email-verify--id---hash-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/email/verify/{id}/{hash}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-email-verify--id---hash-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-email-verify--id---hash-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="GETapi-email-verify--id---hash-"
               value="architecto"
               data-component="url">
    <br>
<p>The ID of the verify. Example: <code>architecto</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>hash</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="hash"                data-endpoint="GETapi-email-verify--id---hash-"
               value="architecto"
               data-component="url">
    <br>
<p>Example: <code>architecto</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-POSTapi-email-resend-by-email">POST api/email/resend-by-email</h2>

<p>
</p>



<span id="example-requests-POSTapi-email-resend-by-email">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/email/resend-by-email" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"email\": \"gbailey@example.net\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/email/resend-by-email"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "email": "gbailey@example.net"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-email-resend-by-email">
</span>
<span id="execution-results-POSTapi-email-resend-by-email" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-email-resend-by-email"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-email-resend-by-email"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-email-resend-by-email" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-email-resend-by-email">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-email-resend-by-email" data-method="POST"
      data-path="api/email/resend-by-email"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-email-resend-by-email', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-email-resend-by-email"
                    onclick="tryItOut('POSTapi-email-resend-by-email');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-email-resend-by-email"
                    onclick="cancelTryOut('POSTapi-email-resend-by-email');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-email-resend-by-email"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/email/resend-by-email</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-email-resend-by-email"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-email-resend-by-email"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-email-resend-by-email"
               value="gbailey@example.net"
               data-component="body">
    <br>
<p>Must be a valid email address. Must match an existing stored value. Example: <code>gbailey@example.net</code></p>
        </div>
        </form>

                    <h2 id="endpoints-POSTapi-email-resend">POST api/email/resend</h2>

<p>
</p>



<span id="example-requests-POSTapi-email-resend">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/email/resend" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/email/resend"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-email-resend">
</span>
<span id="execution-results-POSTapi-email-resend" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-email-resend"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-email-resend"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-email-resend" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-email-resend">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-email-resend" data-method="POST"
      data-path="api/email/resend"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-email-resend', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-email-resend"
                    onclick="tryItOut('POSTapi-email-resend');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-email-resend"
                    onclick="cancelTryOut('POSTapi-email-resend');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-email-resend"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/email/resend</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-email-resend"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-email-resend"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-POSTapi-logout">Logout (revoke current token)</h2>

<p>
</p>



<span id="example-requests-POSTapi-logout">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/logout" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/logout"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-logout">
</span>
<span id="execution-results-POSTapi-logout" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-logout"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-logout"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-logout" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-logout">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-logout" data-method="POST"
      data-path="api/logout"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-logout', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-logout"
                    onclick="tryItOut('POSTapi-logout');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-logout"
                    onclick="cancelTryOut('POSTapi-logout');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-logout"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/logout</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-logout"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-logout"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-me">Get authenticated user</h2>

<p>
</p>



<span id="example-requests-GETapi-me">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/me" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/me"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-me">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-me" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-me"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-me"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-me" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-me">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-me" data-method="GET"
      data-path="api/me"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-me', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-me"
                    onclick="tryItOut('GETapi-me');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-me"
                    onclick="cancelTryOut('GETapi-me');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-me"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/me</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-me"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-me"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-profile">Get the authenticated user&#039;s profile.</h2>

<p>
</p>



<span id="example-requests-GETapi-profile">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/profile" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/profile"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-profile">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-profile" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-profile"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-profile"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-profile" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-profile">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-profile" data-method="GET"
      data-path="api/profile"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-profile', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-profile"
                    onclick="tryItOut('GETapi-profile');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-profile"
                    onclick="cancelTryOut('GETapi-profile');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-profile"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/profile</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-profile"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-profile"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-POSTapi-change-password">POST api/change-password</h2>

<p>
</p>



<span id="example-requests-POSTapi-change-password">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/change-password" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"current_password\": \"bngzmiyvdljnikhwaykcmyuwpw\",
    \"new_password\": \"lvqwrsitcpscqldzsnrwtujwvl\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/change-password"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "current_password": "bngzmiyvdljnikhwaykcmyuwpw",
    "new_password": "lvqwrsitcpscqldzsnrwtujwvl"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-change-password">
</span>
<span id="execution-results-POSTapi-change-password" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-change-password"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-change-password"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-change-password" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-change-password">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-change-password" data-method="POST"
      data-path="api/change-password"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-change-password', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-change-password"
                    onclick="tryItOut('POSTapi-change-password');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-change-password"
                    onclick="cancelTryOut('POSTapi-change-password');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-change-password"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/change-password</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-change-password"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-change-password"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>current_password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="current_password"                data-endpoint="POSTapi-change-password"
               value="bngzmiyvdljnikhwaykcmyuwpw"
               data-component="body">
    <br>
<p>Must be at least 8 characters. Example: <code>bngzmiyvdljnikhwaykcmyuwpw</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>new_password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="new_password"                data-endpoint="POSTapi-change-password"
               value="lvqwrsitcpscqldzsnrwtujwvl"
               data-component="body">
    <br>
<p>Must be at least 8 characters. Example: <code>lvqwrsitcpscqldzsnrwtujwvl</code></p>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-my-products">Get products for the authenticated influencer.</h2>

<p>
</p>



<span id="example-requests-GETapi-my-products">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/my-products" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/my-products"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-my-products">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-my-products" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-my-products"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-my-products"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-my-products" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-my-products">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-my-products" data-method="GET"
      data-path="api/my-products"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-my-products', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-my-products"
                    onclick="tryItOut('GETapi-my-products');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-my-products"
                    onclick="cancelTryOut('GETapi-my-products');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-my-products"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/my-products</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-my-products"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-my-products"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-POSTapi-products">Store a new product (Influencer only).</h2>

<p>
</p>



<span id="example-requests-POSTapi-products">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/products" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"title\": \"b\",
    \"short_description\": \"n\",
    \"full_description\": \"architecto\",
    \"review\": \"architecto\",
    \"images\": [
        \"d\"
    ],
    \"price\": 70,
    \"discount_price\": 16,
    \"coupon_code\": \"i\",
    \"is_featured\": false,
    \"is_trending\": true,
    \"is_active\": false
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/products"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "title": "b",
    "short_description": "n",
    "full_description": "architecto",
    "review": "architecto",
    "images": [
        "d"
    ],
    "price": 70,
    "discount_price": 16,
    "coupon_code": "i",
    "is_featured": false,
    "is_trending": true,
    "is_active": false
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-products">
</span>
<span id="execution-results-POSTapi-products" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-products"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-products"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-products" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-products">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-products" data-method="POST"
      data-path="api/products"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-products', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-products"
                    onclick="tryItOut('POSTapi-products');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-products"
                    onclick="cancelTryOut('POSTapi-products');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-products"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/products</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-products"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-products"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>category_id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="category_id"                data-endpoint="POSTapi-products"
               value=""
               data-component="body">
    <br>
<p>Must match an existing stored value.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="title"                data-endpoint="POSTapi-products"
               value="b"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>b</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>short_description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="short_description"                data-endpoint="POSTapi-products"
               value="n"
               data-component="body">
    <br>
<p>Must not be greater than 500 characters. Example: <code>n</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>full_description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="full_description"                data-endpoint="POSTapi-products"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>review</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="review"                data-endpoint="POSTapi-products"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>images</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="images[0]"                data-endpoint="POSTapi-products"
               data-component="body">
        <input type="text" style="display: none"
               name="images[1]"                data-endpoint="POSTapi-products"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>price</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="price"                data-endpoint="POSTapi-products"
               value="70"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>70</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>discount_price</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="discount_price"                data-endpoint="POSTapi-products"
               value="16"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>16</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>coupon_code</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="coupon_code"                data-endpoint="POSTapi-products"
               value="i"
               data-component="body">
    <br>
<p>Must not be greater than 50 characters. Example: <code>i</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_featured</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-products" style="display: none">
            <input type="radio" name="is_featured"
                   value="true"
                   data-endpoint="POSTapi-products"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-products" style="display: none">
            <input type="radio" name="is_featured"
                   value="false"
                   data-endpoint="POSTapi-products"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_trending</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-products" style="display: none">
            <input type="radio" name="is_trending"
                   value="true"
                   data-endpoint="POSTapi-products"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-products" style="display: none">
            <input type="radio" name="is_trending"
                   value="false"
                   data-endpoint="POSTapi-products"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_active</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-products" style="display: none">
            <input type="radio" name="is_active"
                   value="true"
                   data-endpoint="POSTapi-products"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-products" style="display: none">
            <input type="radio" name="is_active"
                   value="false"
                   data-endpoint="POSTapi-products"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>false</code></p>
        </div>
        </form>

                    <h2 id="endpoints-PUTapi-products--product_id-">Update a product (Influencer or Admin).</h2>

<p>
</p>



<span id="example-requests-PUTapi-products--product_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost:8000/api/products/39" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"title\": \"b\",
    \"short_description\": \"n\",
    \"full_description\": \"architecto\",
    \"review\": \"architecto\",
    \"images\": [
        \"n\"
    ],
    \"price\": 84,
    \"discount_price\": 12,
    \"coupon_code\": \"m\",
    \"is_featured\": true,
    \"is_trending\": true,
    \"is_active\": false,
    \"display_order\": 8
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/products/39"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "title": "b",
    "short_description": "n",
    "full_description": "architecto",
    "review": "architecto",
    "images": [
        "n"
    ],
    "price": 84,
    "discount_price": 12,
    "coupon_code": "m",
    "is_featured": true,
    "is_trending": true,
    "is_active": false,
    "display_order": 8
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-products--product_id-">
</span>
<span id="execution-results-PUTapi-products--product_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-products--product_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-products--product_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-products--product_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-products--product_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-products--product_id-" data-method="PUT"
      data-path="api/products/{product_id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-products--product_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-products--product_id-"
                    onclick="tryItOut('PUTapi-products--product_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-products--product_id-"
                    onclick="cancelTryOut('PUTapi-products--product_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-products--product_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/products/{product_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-products--product_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-products--product_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>product_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="product_id"                data-endpoint="PUTapi-products--product_id-"
               value="39"
               data-component="url">
    <br>
<p>The ID of the product. Example: <code>39</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>category_id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="category_id"                data-endpoint="PUTapi-products--product_id-"
               value=""
               data-component="body">
    <br>
<p>Must match an existing stored value.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="title"                data-endpoint="PUTapi-products--product_id-"
               value="b"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>b</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>short_description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="short_description"                data-endpoint="PUTapi-products--product_id-"
               value="n"
               data-component="body">
    <br>
<p>Must not be greater than 500 characters. Example: <code>n</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>full_description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="full_description"                data-endpoint="PUTapi-products--product_id-"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>review</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="review"                data-endpoint="PUTapi-products--product_id-"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>images</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="images[0]"                data-endpoint="PUTapi-products--product_id-"
               data-component="body">
        <input type="text" style="display: none"
               name="images[1]"                data-endpoint="PUTapi-products--product_id-"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>price</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="price"                data-endpoint="PUTapi-products--product_id-"
               value="84"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>84</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>discount_price</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="discount_price"                data-endpoint="PUTapi-products--product_id-"
               value="12"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>12</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>coupon_code</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="coupon_code"                data-endpoint="PUTapi-products--product_id-"
               value="m"
               data-component="body">
    <br>
<p>Must not be greater than 50 characters. Example: <code>m</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_featured</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-products--product_id-" style="display: none">
            <input type="radio" name="is_featured"
                   value="true"
                   data-endpoint="PUTapi-products--product_id-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-products--product_id-" style="display: none">
            <input type="radio" name="is_featured"
                   value="false"
                   data-endpoint="PUTapi-products--product_id-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_trending</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-products--product_id-" style="display: none">
            <input type="radio" name="is_trending"
                   value="true"
                   data-endpoint="PUTapi-products--product_id-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-products--product_id-" style="display: none">
            <input type="radio" name="is_trending"
                   value="false"
                   data-endpoint="PUTapi-products--product_id-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_active</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-products--product_id-" style="display: none">
            <input type="radio" name="is_active"
                   value="true"
                   data-endpoint="PUTapi-products--product_id-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-products--product_id-" style="display: none">
            <input type="radio" name="is_active"
                   value="false"
                   data-endpoint="PUTapi-products--product_id-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>display_order</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="display_order"                data-endpoint="PUTapi-products--product_id-"
               value="8"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>8</code></p>
        </div>
        </form>

                    <h2 id="endpoints-DELETEapi-products--product_id-">Delete a product (Influencer or Admin).</h2>

<p>
</p>



<span id="example-requests-DELETEapi-products--product_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost:8000/api/products/39" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/products/39"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-products--product_id-">
</span>
<span id="execution-results-DELETEapi-products--product_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-products--product_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-products--product_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-products--product_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-products--product_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-products--product_id-" data-method="DELETE"
      data-path="api/products/{product_id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-products--product_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-products--product_id-"
                    onclick="tryItOut('DELETEapi-products--product_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-products--product_id-"
                    onclick="cancelTryOut('DELETEapi-products--product_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-products--product_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/products/{product_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-products--product_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-products--product_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>product_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="product_id"                data-endpoint="DELETEapi-products--product_id-"
               value="39"
               data-component="url">
    <br>
<p>The ID of the product. Example: <code>39</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-POSTapi-products-reorder">Reorder products (Influencer only).</h2>

<p>
</p>



<span id="example-requests-POSTapi-products-reorder">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/products/reorder" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"orders\": [
        {
            \"id\": \"architecto\",
            \"display_order\": 39
        }
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/products/reorder"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "orders": [
        {
            "id": "architecto",
            "display_order": 39
        }
    ]
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-products-reorder">
</span>
<span id="execution-results-POSTapi-products-reorder" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-products-reorder"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-products-reorder"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-products-reorder" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-products-reorder">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-products-reorder" data-method="POST"
      data-path="api/products/reorder"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-products-reorder', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-products-reorder"
                    onclick="tryItOut('POSTapi-products-reorder');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-products-reorder"
                    onclick="cancelTryOut('POSTapi-products-reorder');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-products-reorder"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/products/reorder</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-products-reorder"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-products-reorder"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
        <details>
            <summary style="padding-bottom: 10px;">
                <b style="line-height: 2;"><code>orders</code></b>&nbsp;&nbsp;
<small>object[]</small>&nbsp;
 &nbsp;
 &nbsp;
<br>

            </summary>
                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="orders.0.id"                data-endpoint="POSTapi-products-reorder"
               value="architecto"
               data-component="body">
    <br>
<p>Must match an existing stored value. Example: <code>architecto</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>display_order</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="orders.0.display_order"                data-endpoint="POSTapi-products-reorder"
               value="39"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>39</code></p>
                    </div>
                                    </details>
        </div>
        </form>

                    <h2 id="endpoints-POSTapi-products--product_id--toggle-featured">Toggle featured status (Influencer only).</h2>

<p>
</p>



<span id="example-requests-POSTapi-products--product_id--toggle-featured">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/products/39/toggle-featured" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/products/39/toggle-featured"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-products--product_id--toggle-featured">
</span>
<span id="execution-results-POSTapi-products--product_id--toggle-featured" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-products--product_id--toggle-featured"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-products--product_id--toggle-featured"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-products--product_id--toggle-featured" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-products--product_id--toggle-featured">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-products--product_id--toggle-featured" data-method="POST"
      data-path="api/products/{product_id}/toggle-featured"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-products--product_id--toggle-featured', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-products--product_id--toggle-featured"
                    onclick="tryItOut('POSTapi-products--product_id--toggle-featured');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-products--product_id--toggle-featured"
                    onclick="cancelTryOut('POSTapi-products--product_id--toggle-featured');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-products--product_id--toggle-featured"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/products/{product_id}/toggle-featured</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-products--product_id--toggle-featured"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-products--product_id--toggle-featured"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>product_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="product_id"                data-endpoint="POSTapi-products--product_id--toggle-featured"
               value="39"
               data-component="url">
    <br>
<p>The ID of the product. Example: <code>39</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-POSTapi-products--product_id--toggle-trending">Toggle trending status (Influencer only).</h2>

<p>
</p>



<span id="example-requests-POSTapi-products--product_id--toggle-trending">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/products/39/toggle-trending" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/products/39/toggle-trending"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-products--product_id--toggle-trending">
</span>
<span id="execution-results-POSTapi-products--product_id--toggle-trending" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-products--product_id--toggle-trending"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-products--product_id--toggle-trending"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-products--product_id--toggle-trending" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-products--product_id--toggle-trending">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-products--product_id--toggle-trending" data-method="POST"
      data-path="api/products/{product_id}/toggle-trending"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-products--product_id--toggle-trending', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-products--product_id--toggle-trending"
                    onclick="tryItOut('POSTapi-products--product_id--toggle-trending');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-products--product_id--toggle-trending"
                    onclick="cancelTryOut('POSTapi-products--product_id--toggle-trending');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-products--product_id--toggle-trending"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/products/{product_id}/toggle-trending</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-products--product_id--toggle-trending"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-products--product_id--toggle-trending"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>product_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="product_id"                data-endpoint="POSTapi-products--product_id--toggle-trending"
               value="39"
               data-component="url">
    <br>
<p>The ID of the product. Example: <code>39</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-POSTapi-products--product_id--toggle-active">Toggle active/hidden status (Influencer only).</h2>

<p>
</p>



<span id="example-requests-POSTapi-products--product_id--toggle-active">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/products/39/toggle-active" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/products/39/toggle-active"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-products--product_id--toggle-active">
</span>
<span id="execution-results-POSTapi-products--product_id--toggle-active" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-products--product_id--toggle-active"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-products--product_id--toggle-active"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-products--product_id--toggle-active" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-products--product_id--toggle-active">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-products--product_id--toggle-active" data-method="POST"
      data-path="api/products/{product_id}/toggle-active"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-products--product_id--toggle-active', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-products--product_id--toggle-active"
                    onclick="tryItOut('POSTapi-products--product_id--toggle-active');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-products--product_id--toggle-active"
                    onclick="cancelTryOut('POSTapi-products--product_id--toggle-active');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-products--product_id--toggle-active"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/products/{product_id}/toggle-active</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-products--product_id--toggle-active"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-products--product_id--toggle-active"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>product_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="product_id"                data-endpoint="POSTapi-products--product_id--toggle-active"
               value="39"
               data-component="url">
    <br>
<p>The ID of the product. Example: <code>39</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-products--product_id--affiliate-links">Get all affiliate links for a product (influencer only)</h2>

<p>
</p>



<span id="example-requests-GETapi-products--product_id--affiliate-links">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/products/39/affiliate-links" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/products/39/affiliate-links"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-products--product_id--affiliate-links">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-products--product_id--affiliate-links" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-products--product_id--affiliate-links"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-products--product_id--affiliate-links"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-products--product_id--affiliate-links" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-products--product_id--affiliate-links">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-products--product_id--affiliate-links" data-method="GET"
      data-path="api/products/{product_id}/affiliate-links"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-products--product_id--affiliate-links', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-products--product_id--affiliate-links"
                    onclick="tryItOut('GETapi-products--product_id--affiliate-links');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-products--product_id--affiliate-links"
                    onclick="cancelTryOut('GETapi-products--product_id--affiliate-links');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-products--product_id--affiliate-links"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/products/{product_id}/affiliate-links</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-products--product_id--affiliate-links"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-products--product_id--affiliate-links"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>product_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="product_id"                data-endpoint="GETapi-products--product_id--affiliate-links"
               value="39"
               data-component="url">
    <br>
<p>The ID of the product. Example: <code>39</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-POSTapi-products--product_id--affiliate-links">Store a new affiliate link for a product.</h2>

<p>
</p>



<span id="example-requests-POSTapi-products--product_id--affiliate-links">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/products/39/affiliate-links" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"store_name\": \"b\",
    \"store_logo\": \"n\",
    \"affiliate_url\": \"http:\\/\\/crooks.biz\\/et-fugiat-sunt-nihil-accusantium\",
    \"is_primary\": true
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/products/39/affiliate-links"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "store_name": "b",
    "store_logo": "n",
    "affiliate_url": "http:\/\/crooks.biz\/et-fugiat-sunt-nihil-accusantium",
    "is_primary": true
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-products--product_id--affiliate-links">
</span>
<span id="execution-results-POSTapi-products--product_id--affiliate-links" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-products--product_id--affiliate-links"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-products--product_id--affiliate-links"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-products--product_id--affiliate-links" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-products--product_id--affiliate-links">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-products--product_id--affiliate-links" data-method="POST"
      data-path="api/products/{product_id}/affiliate-links"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-products--product_id--affiliate-links', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-products--product_id--affiliate-links"
                    onclick="tryItOut('POSTapi-products--product_id--affiliate-links');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-products--product_id--affiliate-links"
                    onclick="cancelTryOut('POSTapi-products--product_id--affiliate-links');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-products--product_id--affiliate-links"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/products/{product_id}/affiliate-links</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-products--product_id--affiliate-links"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-products--product_id--affiliate-links"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>product_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="product_id"                data-endpoint="POSTapi-products--product_id--affiliate-links"
               value="39"
               data-component="url">
    <br>
<p>The ID of the product. Example: <code>39</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>store_name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="store_name"                data-endpoint="POSTapi-products--product_id--affiliate-links"
               value="b"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>b</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>store_logo</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="store_logo"                data-endpoint="POSTapi-products--product_id--affiliate-links"
               value="n"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>n</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>affiliate_url</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="affiliate_url"                data-endpoint="POSTapi-products--product_id--affiliate-links"
               value="http://crooks.biz/et-fugiat-sunt-nihil-accusantium"
               data-component="body">
    <br>
<p>Must be a valid URL. Example: <code>http://crooks.biz/et-fugiat-sunt-nihil-accusantium</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_primary</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-products--product_id--affiliate-links" style="display: none">
            <input type="radio" name="is_primary"
                   value="true"
                   data-endpoint="POSTapi-products--product_id--affiliate-links"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-products--product_id--affiliate-links" style="display: none">
            <input type="radio" name="is_primary"
                   value="false"
                   data-endpoint="POSTapi-products--product_id--affiliate-links"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>true</code></p>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-affiliate-links--affiliateLink_id-">Show a specific affiliate link.</h2>

<p>
</p>



<span id="example-requests-GETapi-affiliate-links--affiliateLink_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/affiliate-links/4" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/affiliate-links/4"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-affiliate-links--affiliateLink_id-">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-affiliate-links--affiliateLink_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-affiliate-links--affiliateLink_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-affiliate-links--affiliateLink_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-affiliate-links--affiliateLink_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-affiliate-links--affiliateLink_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-affiliate-links--affiliateLink_id-" data-method="GET"
      data-path="api/affiliate-links/{affiliateLink_id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-affiliate-links--affiliateLink_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-affiliate-links--affiliateLink_id-"
                    onclick="tryItOut('GETapi-affiliate-links--affiliateLink_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-affiliate-links--affiliateLink_id-"
                    onclick="cancelTryOut('GETapi-affiliate-links--affiliateLink_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-affiliate-links--affiliateLink_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/affiliate-links/{affiliateLink_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-affiliate-links--affiliateLink_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-affiliate-links--affiliateLink_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>affiliateLink_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="affiliateLink_id"                data-endpoint="GETapi-affiliate-links--affiliateLink_id-"
               value="4"
               data-component="url">
    <br>
<p>The ID of the affiliateLink. Example: <code>4</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-PUTapi-affiliate-links--affiliateLink_id-">Update an affiliate link.</h2>

<p>
</p>



<span id="example-requests-PUTapi-affiliate-links--affiliateLink_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost:8000/api/affiliate-links/4" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"store_name\": \"b\",
    \"store_logo\": \"n\",
    \"affiliate_url\": \"http:\\/\\/crooks.biz\\/et-fugiat-sunt-nihil-accusantium\",
    \"is_primary\": false
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/affiliate-links/4"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "store_name": "b",
    "store_logo": "n",
    "affiliate_url": "http:\/\/crooks.biz\/et-fugiat-sunt-nihil-accusantium",
    "is_primary": false
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-affiliate-links--affiliateLink_id-">
</span>
<span id="execution-results-PUTapi-affiliate-links--affiliateLink_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-affiliate-links--affiliateLink_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-affiliate-links--affiliateLink_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-affiliate-links--affiliateLink_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-affiliate-links--affiliateLink_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-affiliate-links--affiliateLink_id-" data-method="PUT"
      data-path="api/affiliate-links/{affiliateLink_id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-affiliate-links--affiliateLink_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-affiliate-links--affiliateLink_id-"
                    onclick="tryItOut('PUTapi-affiliate-links--affiliateLink_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-affiliate-links--affiliateLink_id-"
                    onclick="cancelTryOut('PUTapi-affiliate-links--affiliateLink_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-affiliate-links--affiliateLink_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/affiliate-links/{affiliateLink_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-affiliate-links--affiliateLink_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-affiliate-links--affiliateLink_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>affiliateLink_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="affiliateLink_id"                data-endpoint="PUTapi-affiliate-links--affiliateLink_id-"
               value="4"
               data-component="url">
    <br>
<p>The ID of the affiliateLink. Example: <code>4</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>store_name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="store_name"                data-endpoint="PUTapi-affiliate-links--affiliateLink_id-"
               value="b"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>b</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>store_logo</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="store_logo"                data-endpoint="PUTapi-affiliate-links--affiliateLink_id-"
               value="n"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>n</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>affiliate_url</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="affiliate_url"                data-endpoint="PUTapi-affiliate-links--affiliateLink_id-"
               value="http://crooks.biz/et-fugiat-sunt-nihil-accusantium"
               data-component="body">
    <br>
<p>Must be a valid URL. Example: <code>http://crooks.biz/et-fugiat-sunt-nihil-accusantium</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_primary</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-affiliate-links--affiliateLink_id-" style="display: none">
            <input type="radio" name="is_primary"
                   value="true"
                   data-endpoint="PUTapi-affiliate-links--affiliateLink_id-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-affiliate-links--affiliateLink_id-" style="display: none">
            <input type="radio" name="is_primary"
                   value="false"
                   data-endpoint="PUTapi-affiliate-links--affiliateLink_id-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>false</code></p>
        </div>
        </form>

                    <h2 id="endpoints-DELETEapi-affiliate-links--affiliateLink_id-">Delete an affiliate link.</h2>

<p>
</p>



<span id="example-requests-DELETEapi-affiliate-links--affiliateLink_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost:8000/api/affiliate-links/4" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/affiliate-links/4"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-affiliate-links--affiliateLink_id-">
</span>
<span id="execution-results-DELETEapi-affiliate-links--affiliateLink_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-affiliate-links--affiliateLink_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-affiliate-links--affiliateLink_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-affiliate-links--affiliateLink_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-affiliate-links--affiliateLink_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-affiliate-links--affiliateLink_id-" data-method="DELETE"
      data-path="api/affiliate-links/{affiliateLink_id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-affiliate-links--affiliateLink_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-affiliate-links--affiliateLink_id-"
                    onclick="tryItOut('DELETEapi-affiliate-links--affiliateLink_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-affiliate-links--affiliateLink_id-"
                    onclick="cancelTryOut('DELETEapi-affiliate-links--affiliateLink_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-affiliate-links--affiliateLink_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/affiliate-links/{affiliateLink_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-affiliate-links--affiliateLink_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-affiliate-links--affiliateLink_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>affiliateLink_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="affiliateLink_id"                data-endpoint="DELETEapi-affiliate-links--affiliateLink_id-"
               value="4"
               data-component="url">
    <br>
<p>The ID of the affiliateLink. Example: <code>4</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-collections">Get influencer&#039;s collections (authenticated).</h2>

<p>
</p>



<span id="example-requests-GETapi-collections">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/collections" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/collections"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-collections">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-collections" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-collections"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-collections"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-collections" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-collections">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-collections" data-method="GET"
      data-path="api/collections"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-collections', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-collections"
                    onclick="tryItOut('GETapi-collections');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-collections"
                    onclick="cancelTryOut('GETapi-collections');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-collections"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/collections</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-collections"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-collections"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-POSTapi-collections">Create a new collection.</h2>

<p>
</p>



<span id="example-requests-POSTapi-collections">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/collections" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": \"b\",
    \"description\": \"Eius et animi quos velit et.\",
    \"is_active\": true
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/collections"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": "b",
    "description": "Eius et animi quos velit et.",
    "is_active": true
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-collections">
</span>
<span id="execution-results-POSTapi-collections" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-collections"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-collections"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-collections" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-collections">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-collections" data-method="POST"
      data-path="api/collections"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-collections', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-collections"
                    onclick="tryItOut('POSTapi-collections');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-collections"
                    onclick="cancelTryOut('POSTapi-collections');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-collections"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/collections</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-collections"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-collections"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="name"                data-endpoint="POSTapi-collections"
               value="b"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>b</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="description"                data-endpoint="POSTapi-collections"
               value="Eius et animi quos velit et."
               data-component="body">
    <br>
<p>Example: <code>Eius et animi quos velit et.</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_active</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-collections" style="display: none">
            <input type="radio" name="is_active"
                   value="true"
                   data-endpoint="POSTapi-collections"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-collections" style="display: none">
            <input type="radio" name="is_active"
                   value="false"
                   data-endpoint="POSTapi-collections"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>true</code></p>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-collections--collection_id-">Show a single collection (only if owned).</h2>

<p>
</p>



<span id="example-requests-GETapi-collections--collection_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/collections/8" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/collections/8"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-collections--collection_id-">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-collections--collection_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-collections--collection_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-collections--collection_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-collections--collection_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-collections--collection_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-collections--collection_id-" data-method="GET"
      data-path="api/collections/{collection_id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-collections--collection_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-collections--collection_id-"
                    onclick="tryItOut('GETapi-collections--collection_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-collections--collection_id-"
                    onclick="cancelTryOut('GETapi-collections--collection_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-collections--collection_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/collections/{collection_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-collections--collection_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-collections--collection_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>collection_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="collection_id"                data-endpoint="GETapi-collections--collection_id-"
               value="8"
               data-component="url">
    <br>
<p>The ID of the collection. Example: <code>8</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-PUTapi-collections--collection_id-">Update a collection.</h2>

<p>
</p>



<span id="example-requests-PUTapi-collections--collection_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost:8000/api/collections/8" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": \"b\",
    \"description\": \"Eius et animi quos velit et.\",
    \"is_active\": true,
    \"display_order\": 60
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/collections/8"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": "b",
    "description": "Eius et animi quos velit et.",
    "is_active": true,
    "display_order": 60
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-collections--collection_id-">
</span>
<span id="execution-results-PUTapi-collections--collection_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-collections--collection_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-collections--collection_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-collections--collection_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-collections--collection_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-collections--collection_id-" data-method="PUT"
      data-path="api/collections/{collection_id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-collections--collection_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-collections--collection_id-"
                    onclick="tryItOut('PUTapi-collections--collection_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-collections--collection_id-"
                    onclick="cancelTryOut('PUTapi-collections--collection_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-collections--collection_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/collections/{collection_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-collections--collection_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-collections--collection_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>collection_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="collection_id"                data-endpoint="PUTapi-collections--collection_id-"
               value="8"
               data-component="url">
    <br>
<p>The ID of the collection. Example: <code>8</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="name"                data-endpoint="PUTapi-collections--collection_id-"
               value="b"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>b</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="description"                data-endpoint="PUTapi-collections--collection_id-"
               value="Eius et animi quos velit et."
               data-component="body">
    <br>
<p>Example: <code>Eius et animi quos velit et.</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_active</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-collections--collection_id-" style="display: none">
            <input type="radio" name="is_active"
                   value="true"
                   data-endpoint="PUTapi-collections--collection_id-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-collections--collection_id-" style="display: none">
            <input type="radio" name="is_active"
                   value="false"
                   data-endpoint="PUTapi-collections--collection_id-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>display_order</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="display_order"                data-endpoint="PUTapi-collections--collection_id-"
               value="60"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>60</code></p>
        </div>
        </form>

                    <h2 id="endpoints-DELETEapi-collections--collection_id-">Delete a collection (removes pivot records too).</h2>

<p>
</p>



<span id="example-requests-DELETEapi-collections--collection_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost:8000/api/collections/8" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/collections/8"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-collections--collection_id-">
</span>
<span id="execution-results-DELETEapi-collections--collection_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-collections--collection_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-collections--collection_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-collections--collection_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-collections--collection_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-collections--collection_id-" data-method="DELETE"
      data-path="api/collections/{collection_id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-collections--collection_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-collections--collection_id-"
                    onclick="tryItOut('DELETEapi-collections--collection_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-collections--collection_id-"
                    onclick="cancelTryOut('DELETEapi-collections--collection_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-collections--collection_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/collections/{collection_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-collections--collection_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-collections--collection_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>collection_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="collection_id"                data-endpoint="DELETEapi-collections--collection_id-"
               value="8"
               data-component="url">
    <br>
<p>The ID of the collection. Example: <code>8</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-POSTapi-collections--collection_id--products">Add products to a collection.</h2>

<p>
</p>



<span id="example-requests-POSTapi-collections--collection_id--products">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/collections/8/products" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/collections/8/products"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-collections--collection_id--products">
</span>
<span id="execution-results-POSTapi-collections--collection_id--products" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-collections--collection_id--products"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-collections--collection_id--products"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-collections--collection_id--products" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-collections--collection_id--products">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-collections--collection_id--products" data-method="POST"
      data-path="api/collections/{collection_id}/products"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-collections--collection_id--products', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-collections--collection_id--products"
                    onclick="tryItOut('POSTapi-collections--collection_id--products');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-collections--collection_id--products"
                    onclick="cancelTryOut('POSTapi-collections--collection_id--products');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-collections--collection_id--products"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/collections/{collection_id}/products</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-collections--collection_id--products"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-collections--collection_id--products"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>collection_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="collection_id"                data-endpoint="POSTapi-collections--collection_id--products"
               value="8"
               data-component="url">
    <br>
<p>The ID of the collection. Example: <code>8</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>product_ids</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="product_ids[0]"                data-endpoint="POSTapi-collections--collection_id--products"
               data-component="body">
        <input type="text" style="display: none"
               name="product_ids[1]"                data-endpoint="POSTapi-collections--collection_id--products"
               data-component="body">
    <br>
<p>Must match an existing stored value.</p>
        </div>
        </form>

                    <h2 id="endpoints-DELETEapi-collections--collection_id--products--productId-">Remove a specific product from a collection.</h2>

<p>
</p>



<span id="example-requests-DELETEapi-collections--collection_id--products--productId-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost:8000/api/collections/8/products/39" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/collections/8/products/39"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-collections--collection_id--products--productId-">
</span>
<span id="execution-results-DELETEapi-collections--collection_id--products--productId-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-collections--collection_id--products--productId-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-collections--collection_id--products--productId-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-collections--collection_id--products--productId-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-collections--collection_id--products--productId-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-collections--collection_id--products--productId-" data-method="DELETE"
      data-path="api/collections/{collection_id}/products/{productId}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-collections--collection_id--products--productId-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-collections--collection_id--products--productId-"
                    onclick="tryItOut('DELETEapi-collections--collection_id--products--productId-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-collections--collection_id--products--productId-"
                    onclick="cancelTryOut('DELETEapi-collections--collection_id--products--productId-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-collections--collection_id--products--productId-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/collections/{collection_id}/products/{productId}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-collections--collection_id--products--productId-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-collections--collection_id--products--productId-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>collection_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="collection_id"                data-endpoint="DELETEapi-collections--collection_id--products--productId-"
               value="8"
               data-component="url">
    <br>
<p>The ID of the collection. Example: <code>8</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>productId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="productId"                data-endpoint="DELETEapi-collections--collection_id--products--productId-"
               value="39"
               data-component="url">
    <br>
<p>Example: <code>39</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-POSTapi-collections--collection_id--reorder">Reorder products within a collection.</h2>

<p>
</p>



<span id="example-requests-POSTapi-collections--collection_id--reorder">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/collections/8/reorder" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"orders\": [
        {
            \"product_id\": \"architecto\",
            \"display_order\": 39
        }
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/collections/8/reorder"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "orders": [
        {
            "product_id": "architecto",
            "display_order": 39
        }
    ]
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-collections--collection_id--reorder">
</span>
<span id="execution-results-POSTapi-collections--collection_id--reorder" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-collections--collection_id--reorder"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-collections--collection_id--reorder"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-collections--collection_id--reorder" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-collections--collection_id--reorder">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-collections--collection_id--reorder" data-method="POST"
      data-path="api/collections/{collection_id}/reorder"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-collections--collection_id--reorder', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-collections--collection_id--reorder"
                    onclick="tryItOut('POSTapi-collections--collection_id--reorder');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-collections--collection_id--reorder"
                    onclick="cancelTryOut('POSTapi-collections--collection_id--reorder');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-collections--collection_id--reorder"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/collections/{collection_id}/reorder</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-collections--collection_id--reorder"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-collections--collection_id--reorder"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>collection_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="collection_id"                data-endpoint="POSTapi-collections--collection_id--reorder"
               value="8"
               data-component="url">
    <br>
<p>The ID of the collection. Example: <code>8</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
        <details>
            <summary style="padding-bottom: 10px;">
                <b style="line-height: 2;"><code>orders</code></b>&nbsp;&nbsp;
<small>object[]</small>&nbsp;
 &nbsp;
 &nbsp;
<br>

            </summary>
                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>product_id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="orders.0.product_id"                data-endpoint="POSTapi-collections--collection_id--reorder"
               value="architecto"
               data-component="body">
    <br>
<p>Must match an existing stored value. Example: <code>architecto</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>display_order</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="orders.0.display_order"                data-endpoint="POSTapi-collections--collection_id--reorder"
               value="39"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>39</code></p>
                    </div>
                                    </details>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-analytics">Get overall analytics for the authenticated influencer.</h2>

<p>
</p>



<span id="example-requests-GETapi-analytics">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/analytics" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/analytics"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-analytics">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-analytics" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-analytics"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-analytics"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-analytics" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-analytics">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-analytics" data-method="GET"
      data-path="api/analytics"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-analytics', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-analytics"
                    onclick="tryItOut('GETapi-analytics');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-analytics"
                    onclick="cancelTryOut('GETapi-analytics');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-analytics"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/analytics</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-analytics"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-analytics"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-analytics-products">Get product-wise analytics (most clicked products).</h2>

<p>
</p>



<span id="example-requests-GETapi-analytics-products">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/analytics/products" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/analytics/products"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-analytics-products">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-analytics-products" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-analytics-products"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-analytics-products"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-analytics-products" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-analytics-products">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-analytics-products" data-method="GET"
      data-path="api/analytics/products"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-analytics-products', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-analytics-products"
                    onclick="tryItOut('GETapi-analytics-products');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-analytics-products"
                    onclick="cancelTryOut('GETapi-analytics-products');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-analytics-products"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/analytics/products</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-analytics-products"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-analytics-products"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-analytics-daily">Get daily clicks for chart (last X days).</h2>

<p>
</p>



<span id="example-requests-GETapi-analytics-daily">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/analytics/daily" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/analytics/daily"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-analytics-daily">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-analytics-daily" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-analytics-daily"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-analytics-daily"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-analytics-daily" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-analytics-daily">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-analytics-daily" data-method="GET"
      data-path="api/analytics/daily"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-analytics-daily', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-analytics-daily"
                    onclick="tryItOut('GETapi-analytics-daily');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-analytics-daily"
                    onclick="cancelTryOut('GETapi-analytics-daily');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-analytics-daily"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/analytics/daily</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-analytics-daily"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-analytics-daily"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-analytics-stores">Get store performance (Amazon vs Walmart vs Daraz).</h2>

<p>
</p>



<span id="example-requests-GETapi-analytics-stores">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/analytics/stores" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/analytics/stores"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-analytics-stores">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-analytics-stores" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-analytics-stores"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-analytics-stores"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-analytics-stores" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-analytics-stores">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-analytics-stores" data-method="GET"
      data-path="api/analytics/stores"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-analytics-stores', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-analytics-stores"
                    onclick="tryItOut('GETapi-analytics-stores');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-analytics-stores"
                    onclick="cancelTryOut('GETapi-analytics-stores');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-analytics-stores"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/analytics/stores</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-analytics-stores"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-analytics-stores"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-analytics-top-products">Get top performing products (featured).</h2>

<p>
</p>



<span id="example-requests-GETapi-analytics-top-products">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/analytics/top-products" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/analytics/top-products"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-analytics-top-products">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-analytics-top-products" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-analytics-top-products"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-analytics-top-products"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-analytics-top-products" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-analytics-top-products">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-analytics-top-products" data-method="GET"
      data-path="api/analytics/top-products"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-analytics-top-products', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-analytics-top-products"
                    onclick="tryItOut('GETapi-analytics-top-products');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-analytics-top-products"
                    onclick="cancelTryOut('GETapi-analytics-top-products');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-analytics-top-products"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/analytics/top-products</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-analytics-top-products"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-analytics-top-products"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-analytics-countries">Get clicks by country.</h2>

<p>
</p>



<span id="example-requests-GETapi-analytics-countries">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/analytics/countries" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/analytics/countries"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-analytics-countries">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-analytics-countries" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-analytics-countries"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-analytics-countries"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-analytics-countries" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-analytics-countries">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-analytics-countries" data-method="GET"
      data-path="api/analytics/countries"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-analytics-countries', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-analytics-countries"
                    onclick="tryItOut('GETapi-analytics-countries');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-analytics-countries"
                    onclick="cancelTryOut('GETapi-analytics-countries');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-analytics-countries"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/analytics/countries</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-analytics-countries"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-analytics-countries"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-analytics-devices">Get clicks by device/browser.</h2>

<p>
</p>



<span id="example-requests-GETapi-analytics-devices">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/analytics/devices" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/analytics/devices"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-analytics-devices">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-analytics-devices" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-analytics-devices"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-analytics-devices"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-analytics-devices" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-analytics-devices">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-analytics-devices" data-method="GET"
      data-path="api/analytics/devices"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-analytics-devices', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-analytics-devices"
                    onclick="tryItOut('GETapi-analytics-devices');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-analytics-devices"
                    onclick="cancelTryOut('GETapi-analytics-devices');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-analytics-devices"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/analytics/devices</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-analytics-devices"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-analytics-devices"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-admin-dashboard">GET api/admin/dashboard</h2>

<p>
</p>



<span id="example-requests-GETapi-admin-dashboard">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/admin/dashboard" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/dashboard"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-admin-dashboard">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-admin-dashboard" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-admin-dashboard"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-admin-dashboard"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-admin-dashboard" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-admin-dashboard">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-admin-dashboard" data-method="GET"
      data-path="api/admin/dashboard"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-admin-dashboard', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-admin-dashboard"
                    onclick="tryItOut('GETapi-admin-dashboard');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-admin-dashboard"
                    onclick="cancelTryOut('GETapi-admin-dashboard');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-admin-dashboard"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/admin/dashboard</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-admin-dashboard"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-admin-dashboard"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-admin-users">GET api/admin/users</h2>

<p>
</p>



<span id="example-requests-GETapi-admin-users">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/admin/users" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/users"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-admin-users">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-admin-users" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-admin-users"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-admin-users"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-admin-users" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-admin-users">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-admin-users" data-method="GET"
      data-path="api/admin/users"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-admin-users', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-admin-users"
                    onclick="tryItOut('GETapi-admin-users');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-admin-users"
                    onclick="cancelTryOut('GETapi-admin-users');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-admin-users"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/admin/users</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-admin-users"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-admin-users"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-admin-users--user_id-">GET api/admin/users/{user_id}</h2>

<p>
</p>



<span id="example-requests-GETapi-admin-users--user_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/admin/users/2" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/users/2"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-admin-users--user_id-">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-admin-users--user_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-admin-users--user_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-admin-users--user_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-admin-users--user_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-admin-users--user_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-admin-users--user_id-" data-method="GET"
      data-path="api/admin/users/{user_id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-admin-users--user_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-admin-users--user_id-"
                    onclick="tryItOut('GETapi-admin-users--user_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-admin-users--user_id-"
                    onclick="cancelTryOut('GETapi-admin-users--user_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-admin-users--user_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/admin/users/{user_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-admin-users--user_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-admin-users--user_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>user_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="user_id"                data-endpoint="GETapi-admin-users--user_id-"
               value="2"
               data-component="url">
    <br>
<p>The ID of the user. Example: <code>2</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-POSTapi-admin-users-influencer">POST api/admin/users/influencer</h2>

<p>
</p>



<span id="example-requests-POSTapi-admin-users-influencer">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/admin/users/influencer" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": \"b\",
    \"email\": \"zbailey@example.net\",
    \"username\": \"i\",
    \"password\": \"0pBNvYgxwmi\\/#iw\\/kX\",
    \"bio\": \"architecto\",
    \"category\": \"architecto\",
    \"is_active\": false
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/users/influencer"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": "b",
    "email": "zbailey@example.net",
    "username": "i",
    "password": "0pBNvYgxwmi\/#iw\/kX",
    "bio": "architecto",
    "category": "architecto",
    "is_active": false
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-admin-users-influencer">
</span>
<span id="execution-results-POSTapi-admin-users-influencer" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-admin-users-influencer"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-admin-users-influencer"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-admin-users-influencer" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-admin-users-influencer">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-admin-users-influencer" data-method="POST"
      data-path="api/admin/users/influencer"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-admin-users-influencer', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-admin-users-influencer"
                    onclick="tryItOut('POSTapi-admin-users-influencer');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-admin-users-influencer"
                    onclick="cancelTryOut('POSTapi-admin-users-influencer');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-admin-users-influencer"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/admin/users/influencer</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-admin-users-influencer"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-admin-users-influencer"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="name"                data-endpoint="POSTapi-admin-users-influencer"
               value="b"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>b</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-admin-users-influencer"
               value="zbailey@example.net"
               data-component="body">
    <br>
<p>Must be a valid email address. Example: <code>zbailey@example.net</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>username</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="username"                data-endpoint="POSTapi-admin-users-influencer"
               value="i"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>i</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="password"                data-endpoint="POSTapi-admin-users-influencer"
               value="0pBNvYgxwmi/#iw/kX"
               data-component="body">
    <br>
<p>Must be at least 8 characters. Example: <code>0pBNvYgxwmi/#iw/kX</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>bio</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="bio"                data-endpoint="POSTapi-admin-users-influencer"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>category</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="category"                data-endpoint="POSTapi-admin-users-influencer"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>social_links</code></b>&nbsp;&nbsp;
<small>object</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="social_links"                data-endpoint="POSTapi-admin-users-influencer"
               value=""
               data-component="body">
    <br>

        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_active</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-admin-users-influencer" style="display: none">
            <input type="radio" name="is_active"
                   value="true"
                   data-endpoint="POSTapi-admin-users-influencer"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-admin-users-influencer" style="display: none">
            <input type="radio" name="is_active"
                   value="false"
                   data-endpoint="POSTapi-admin-users-influencer"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>false</code></p>
        </div>
        </form>

                    <h2 id="endpoints-PUTapi-admin-users--user_id--suspend">PUT api/admin/users/{user_id}/suspend</h2>

<p>
</p>



<span id="example-requests-PUTapi-admin-users--user_id--suspend">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost:8000/api/admin/users/2/suspend" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"is_active\": true
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/users/2/suspend"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "is_active": true
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-admin-users--user_id--suspend">
</span>
<span id="execution-results-PUTapi-admin-users--user_id--suspend" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-admin-users--user_id--suspend"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-admin-users--user_id--suspend"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-admin-users--user_id--suspend" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-admin-users--user_id--suspend">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-admin-users--user_id--suspend" data-method="PUT"
      data-path="api/admin/users/{user_id}/suspend"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-admin-users--user_id--suspend', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-admin-users--user_id--suspend"
                    onclick="tryItOut('PUTapi-admin-users--user_id--suspend');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-admin-users--user_id--suspend"
                    onclick="cancelTryOut('PUTapi-admin-users--user_id--suspend');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-admin-users--user_id--suspend"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/admin/users/{user_id}/suspend</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-admin-users--user_id--suspend"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-admin-users--user_id--suspend"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>user_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="user_id"                data-endpoint="PUTapi-admin-users--user_id--suspend"
               value="2"
               data-component="url">
    <br>
<p>The ID of the user. Example: <code>2</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_active</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
 &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-admin-users--user_id--suspend" style="display: none">
            <input type="radio" name="is_active"
                   value="true"
                   data-endpoint="PUTapi-admin-users--user_id--suspend"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-admin-users--user_id--suspend" style="display: none">
            <input type="radio" name="is_active"
                   value="false"
                   data-endpoint="PUTapi-admin-users--user_id--suspend"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>true</code></p>
        </div>
        </form>

                    <h2 id="endpoints-DELETEapi-admin-users--user_id-">DELETE api/admin/users/{user_id}</h2>

<p>
</p>



<span id="example-requests-DELETEapi-admin-users--user_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost:8000/api/admin/users/2" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/users/2"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-admin-users--user_id-">
</span>
<span id="execution-results-DELETEapi-admin-users--user_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-admin-users--user_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-admin-users--user_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-admin-users--user_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-admin-users--user_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-admin-users--user_id-" data-method="DELETE"
      data-path="api/admin/users/{user_id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-admin-users--user_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-admin-users--user_id-"
                    onclick="tryItOut('DELETEapi-admin-users--user_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-admin-users--user_id-"
                    onclick="cancelTryOut('DELETEapi-admin-users--user_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-admin-users--user_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/admin/users/{user_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-admin-users--user_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-admin-users--user_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>user_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="user_id"                data-endpoint="DELETEapi-admin-users--user_id-"
               value="2"
               data-component="url">
    <br>
<p>The ID of the user. Example: <code>2</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-PUTapi-admin-users--user_id--role">PUT api/admin/users/{user_id}/role</h2>

<p>
</p>



<span id="example-requests-PUTapi-admin-users--user_id--role">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost:8000/api/admin/users/2/role" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"role\": \"admin\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/users/2/role"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "role": "admin"
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-admin-users--user_id--role">
</span>
<span id="execution-results-PUTapi-admin-users--user_id--role" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-admin-users--user_id--role"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-admin-users--user_id--role"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-admin-users--user_id--role" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-admin-users--user_id--role">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-admin-users--user_id--role" data-method="PUT"
      data-path="api/admin/users/{user_id}/role"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-admin-users--user_id--role', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-admin-users--user_id--role"
                    onclick="tryItOut('PUTapi-admin-users--user_id--role');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-admin-users--user_id--role"
                    onclick="cancelTryOut('PUTapi-admin-users--user_id--role');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-admin-users--user_id--role"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/admin/users/{user_id}/role</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-admin-users--user_id--role"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-admin-users--user_id--role"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>user_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="user_id"                data-endpoint="PUTapi-admin-users--user_id--role"
               value="2"
               data-component="url">
    <br>
<p>The ID of the user. Example: <code>2</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>role</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="role"                data-endpoint="PUTapi-admin-users--user_id--role"
               value="admin"
               data-component="body">
    <br>
<p>Example: <code>admin</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>admin</code></li> <li><code>influencer</code></li></ul>
        </div>
        </form>

                    <h2 id="endpoints-PUTapi-admin-users--user_id--profile">PUT api/admin/users/{user_id}/profile</h2>

<p>
</p>



<span id="example-requests-PUTapi-admin-users--user_id--profile">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost:8000/api/admin/users/2/profile" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": \"b\",
    \"avatar\": \"n\",
    \"bio\": \"g\",
    \"category\": \"z\",
    \"contact_email\": \"rempel.chadrick@example.org\",
    \"social_links\": [
        \"https:\\/\\/gaylord.com\\/modi-deserunt-aut-ab-provident-perspiciatis.html\"
    ],
    \"cover_image\": \"c\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/users/2/profile"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": "b",
    "avatar": "n",
    "bio": "g",
    "category": "z",
    "contact_email": "rempel.chadrick@example.org",
    "social_links": [
        "https:\/\/gaylord.com\/modi-deserunt-aut-ab-provident-perspiciatis.html"
    ],
    "cover_image": "c"
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-admin-users--user_id--profile">
</span>
<span id="execution-results-PUTapi-admin-users--user_id--profile" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-admin-users--user_id--profile"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-admin-users--user_id--profile"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-admin-users--user_id--profile" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-admin-users--user_id--profile">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-admin-users--user_id--profile" data-method="PUT"
      data-path="api/admin/users/{user_id}/profile"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-admin-users--user_id--profile', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-admin-users--user_id--profile"
                    onclick="tryItOut('PUTapi-admin-users--user_id--profile');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-admin-users--user_id--profile"
                    onclick="cancelTryOut('PUTapi-admin-users--user_id--profile');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-admin-users--user_id--profile"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/admin/users/{user_id}/profile</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-admin-users--user_id--profile"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-admin-users--user_id--profile"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>user_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="user_id"                data-endpoint="PUTapi-admin-users--user_id--profile"
               value="2"
               data-component="url">
    <br>
<p>The ID of the user. Example: <code>2</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="name"                data-endpoint="PUTapi-admin-users--user_id--profile"
               value="b"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>b</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>username</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="username"                data-endpoint="PUTapi-admin-users--user_id--profile"
               value=""
               data-component="body">
    <br>

        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>avatar</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="avatar"                data-endpoint="PUTapi-admin-users--user_id--profile"
               value="n"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>n</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>bio</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="bio"                data-endpoint="PUTapi-admin-users--user_id--profile"
               value="g"
               data-component="body">
    <br>
<p>Must not be greater than 500 characters. Example: <code>g</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>category</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="category"                data-endpoint="PUTapi-admin-users--user_id--profile"
               value="z"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>z</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>contact_email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="contact_email"                data-endpoint="PUTapi-admin-users--user_id--profile"
               value="rempel.chadrick@example.org"
               data-component="body">
    <br>
<p>Must be a valid email address. Must not be greater than 255 characters. Example: <code>rempel.chadrick@example.org</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>social_links</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="social_links[0]"                data-endpoint="PUTapi-admin-users--user_id--profile"
               data-component="body">
        <input type="text" style="display: none"
               name="social_links[1]"                data-endpoint="PUTapi-admin-users--user_id--profile"
               data-component="body">
    <br>
<p>Must be a valid URL.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>cover_image</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="cover_image"                data-endpoint="PUTapi-admin-users--user_id--profile"
               value="c"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>c</code></p>
        </div>
        </form>

                    <h2 id="endpoints-POSTapi-admin-users--user_id--reset-password">Reset influencer password (Admin only).</h2>

<p>
</p>



<span id="example-requests-POSTapi-admin-users--user_id--reset-password">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/admin/users/2/reset-password" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"password\": \"|]|{+-\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/users/2/reset-password"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "password": "|]|{+-"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-admin-users--user_id--reset-password">
</span>
<span id="execution-results-POSTapi-admin-users--user_id--reset-password" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-admin-users--user_id--reset-password"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-admin-users--user_id--reset-password"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-admin-users--user_id--reset-password" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-admin-users--user_id--reset-password">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-admin-users--user_id--reset-password" data-method="POST"
      data-path="api/admin/users/{user_id}/reset-password"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-admin-users--user_id--reset-password', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-admin-users--user_id--reset-password"
                    onclick="tryItOut('POSTapi-admin-users--user_id--reset-password');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-admin-users--user_id--reset-password"
                    onclick="cancelTryOut('POSTapi-admin-users--user_id--reset-password');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-admin-users--user_id--reset-password"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/admin/users/{user_id}/reset-password</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-admin-users--user_id--reset-password"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-admin-users--user_id--reset-password"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>user_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="user_id"                data-endpoint="POSTapi-admin-users--user_id--reset-password"
               value="2"
               data-component="url">
    <br>
<p>The ID of the user. Example: <code>2</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="password"                data-endpoint="POSTapi-admin-users--user_id--reset-password"
               value="|]|{+-"
               data-component="body">
    <br>
<p>Must be at least 8 characters. Example: <code>|]|{+-</code></p>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-admin-products">GET api/admin/products</h2>

<p>
</p>



<span id="example-requests-GETapi-admin-products">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/admin/products" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/products"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-admin-products">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-admin-products" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-admin-products"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-admin-products"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-admin-products" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-admin-products">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-admin-products" data-method="GET"
      data-path="api/admin/products"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-admin-products', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-admin-products"
                    onclick="tryItOut('GETapi-admin-products');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-admin-products"
                    onclick="cancelTryOut('GETapi-admin-products');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-admin-products"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/admin/products</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-admin-products"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-admin-products"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-DELETEapi-admin-products--product_id-">DELETE api/admin/products/{product_id}</h2>

<p>
</p>



<span id="example-requests-DELETEapi-admin-products--product_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost:8000/api/admin/products/39" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/products/39"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-admin-products--product_id-">
</span>
<span id="execution-results-DELETEapi-admin-products--product_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-admin-products--product_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-admin-products--product_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-admin-products--product_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-admin-products--product_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-admin-products--product_id-" data-method="DELETE"
      data-path="api/admin/products/{product_id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-admin-products--product_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-admin-products--product_id-"
                    onclick="tryItOut('DELETEapi-admin-products--product_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-admin-products--product_id-"
                    onclick="cancelTryOut('DELETEapi-admin-products--product_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-admin-products--product_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/admin/products/{product_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-admin-products--product_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-admin-products--product_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>product_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="product_id"                data-endpoint="DELETEapi-admin-products--product_id-"
               value="39"
               data-component="url">
    <br>
<p>The ID of the product. Example: <code>39</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-admin-users--user_id--products">GET api/admin/users/{user_id}/products</h2>

<p>
</p>



<span id="example-requests-GETapi-admin-users--user_id--products">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/admin/users/2/products" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/users/2/products"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-admin-users--user_id--products">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-admin-users--user_id--products" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-admin-users--user_id--products"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-admin-users--user_id--products"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-admin-users--user_id--products" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-admin-users--user_id--products">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-admin-users--user_id--products" data-method="GET"
      data-path="api/admin/users/{user_id}/products"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-admin-users--user_id--products', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-admin-users--user_id--products"
                    onclick="tryItOut('GETapi-admin-users--user_id--products');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-admin-users--user_id--products"
                    onclick="cancelTryOut('GETapi-admin-users--user_id--products');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-admin-users--user_id--products"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/admin/users/{user_id}/products</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-admin-users--user_id--products"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-admin-users--user_id--products"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>user_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="user_id"                data-endpoint="GETapi-admin-users--user_id--products"
               value="2"
               data-component="url">
    <br>
<p>The ID of the user. Example: <code>2</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-admin-users--user_id--collections">GET api/admin/users/{user_id}/collections</h2>

<p>
</p>



<span id="example-requests-GETapi-admin-users--user_id--collections">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/admin/users/2/collections" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/users/2/collections"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-admin-users--user_id--collections">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-admin-users--user_id--collections" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-admin-users--user_id--collections"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-admin-users--user_id--collections"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-admin-users--user_id--collections" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-admin-users--user_id--collections">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-admin-users--user_id--collections" data-method="GET"
      data-path="api/admin/users/{user_id}/collections"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-admin-users--user_id--collections', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-admin-users--user_id--collections"
                    onclick="tryItOut('GETapi-admin-users--user_id--collections');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-admin-users--user_id--collections"
                    onclick="cancelTryOut('GETapi-admin-users--user_id--collections');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-admin-users--user_id--collections"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/admin/users/{user_id}/collections</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-admin-users--user_id--collections"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-admin-users--user_id--collections"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>user_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="user_id"                data-endpoint="GETapi-admin-users--user_id--collections"
               value="2"
               data-component="url">
    <br>
<p>The ID of the user. Example: <code>2</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-POSTapi-admin-users--user_id--products">POST api/admin/users/{user_id}/products</h2>

<p>
</p>



<span id="example-requests-POSTapi-admin-users--user_id--products">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/admin/users/2/products" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"title\": \"b\",
    \"short_description\": \"n\",
    \"full_description\": \"architecto\",
    \"review\": \"architecto\",
    \"images\": [
        \"n\"
    ],
    \"price\": 84,
    \"discount_price\": 12,
    \"coupon_code\": \"m\",
    \"is_featured\": true,
    \"is_trending\": true,
    \"is_active\": true
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/users/2/products"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "title": "b",
    "short_description": "n",
    "full_description": "architecto",
    "review": "architecto",
    "images": [
        "n"
    ],
    "price": 84,
    "discount_price": 12,
    "coupon_code": "m",
    "is_featured": true,
    "is_trending": true,
    "is_active": true
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-admin-users--user_id--products">
</span>
<span id="execution-results-POSTapi-admin-users--user_id--products" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-admin-users--user_id--products"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-admin-users--user_id--products"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-admin-users--user_id--products" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-admin-users--user_id--products">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-admin-users--user_id--products" data-method="POST"
      data-path="api/admin/users/{user_id}/products"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-admin-users--user_id--products', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-admin-users--user_id--products"
                    onclick="tryItOut('POSTapi-admin-users--user_id--products');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-admin-users--user_id--products"
                    onclick="cancelTryOut('POSTapi-admin-users--user_id--products');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-admin-users--user_id--products"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/admin/users/{user_id}/products</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-admin-users--user_id--products"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-admin-users--user_id--products"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>user_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="user_id"                data-endpoint="POSTapi-admin-users--user_id--products"
               value="2"
               data-component="url">
    <br>
<p>The ID of the user. Example: <code>2</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="title"                data-endpoint="POSTapi-admin-users--user_id--products"
               value="b"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>b</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>category_id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="category_id"                data-endpoint="POSTapi-admin-users--user_id--products"
               value=""
               data-component="body">
    <br>
<p>Must match an existing stored value.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>short_description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="short_description"                data-endpoint="POSTapi-admin-users--user_id--products"
               value="n"
               data-component="body">
    <br>
<p>Must not be greater than 500 characters. Example: <code>n</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>full_description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="full_description"                data-endpoint="POSTapi-admin-users--user_id--products"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>review</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="review"                data-endpoint="POSTapi-admin-users--user_id--products"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>images</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="images[0]"                data-endpoint="POSTapi-admin-users--user_id--products"
               data-component="body">
        <input type="text" style="display: none"
               name="images[1]"                data-endpoint="POSTapi-admin-users--user_id--products"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>price</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="price"                data-endpoint="POSTapi-admin-users--user_id--products"
               value="84"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>84</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>discount_price</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="discount_price"                data-endpoint="POSTapi-admin-users--user_id--products"
               value="12"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>12</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>coupon_code</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="coupon_code"                data-endpoint="POSTapi-admin-users--user_id--products"
               value="m"
               data-component="body">
    <br>
<p>Must not be greater than 50 characters. Example: <code>m</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_featured</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-admin-users--user_id--products" style="display: none">
            <input type="radio" name="is_featured"
                   value="true"
                   data-endpoint="POSTapi-admin-users--user_id--products"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-admin-users--user_id--products" style="display: none">
            <input type="radio" name="is_featured"
                   value="false"
                   data-endpoint="POSTapi-admin-users--user_id--products"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_trending</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-admin-users--user_id--products" style="display: none">
            <input type="radio" name="is_trending"
                   value="true"
                   data-endpoint="POSTapi-admin-users--user_id--products"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-admin-users--user_id--products" style="display: none">
            <input type="radio" name="is_trending"
                   value="false"
                   data-endpoint="POSTapi-admin-users--user_id--products"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_active</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-admin-users--user_id--products" style="display: none">
            <input type="radio" name="is_active"
                   value="true"
                   data-endpoint="POSTapi-admin-users--user_id--products"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-admin-users--user_id--products" style="display: none">
            <input type="radio" name="is_active"
                   value="false"
                   data-endpoint="POSTapi-admin-users--user_id--products"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>true</code></p>
        </div>
        </form>

                    <h2 id="endpoints-PUTapi-admin-products--product_id-">PUT api/admin/products/{product_id}</h2>

<p>
</p>



<span id="example-requests-PUTapi-admin-products--product_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost:8000/api/admin/products/39" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"title\": \"b\",
    \"short_description\": \"n\",
    \"full_description\": \"architecto\",
    \"review\": \"architecto\",
    \"images\": [
        \"n\"
    ],
    \"price\": 84,
    \"discount_price\": 12,
    \"coupon_code\": \"m\",
    \"display_order\": 8,
    \"is_featured\": false,
    \"is_trending\": false,
    \"is_active\": true
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/products/39"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "title": "b",
    "short_description": "n",
    "full_description": "architecto",
    "review": "architecto",
    "images": [
        "n"
    ],
    "price": 84,
    "discount_price": 12,
    "coupon_code": "m",
    "display_order": 8,
    "is_featured": false,
    "is_trending": false,
    "is_active": true
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-admin-products--product_id-">
</span>
<span id="execution-results-PUTapi-admin-products--product_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-admin-products--product_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-admin-products--product_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-admin-products--product_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-admin-products--product_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-admin-products--product_id-" data-method="PUT"
      data-path="api/admin/products/{product_id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-admin-products--product_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-admin-products--product_id-"
                    onclick="tryItOut('PUTapi-admin-products--product_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-admin-products--product_id-"
                    onclick="cancelTryOut('PUTapi-admin-products--product_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-admin-products--product_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/admin/products/{product_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-admin-products--product_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-admin-products--product_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>product_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="product_id"                data-endpoint="PUTapi-admin-products--product_id-"
               value="39"
               data-component="url">
    <br>
<p>The ID of the product. Example: <code>39</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="title"                data-endpoint="PUTapi-admin-products--product_id-"
               value="b"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>b</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>category_id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="category_id"                data-endpoint="PUTapi-admin-products--product_id-"
               value=""
               data-component="body">
    <br>
<p>Must match an existing stored value.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>short_description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="short_description"                data-endpoint="PUTapi-admin-products--product_id-"
               value="n"
               data-component="body">
    <br>
<p>Must not be greater than 500 characters. Example: <code>n</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>full_description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="full_description"                data-endpoint="PUTapi-admin-products--product_id-"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>review</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="review"                data-endpoint="PUTapi-admin-products--product_id-"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>images</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="images[0]"                data-endpoint="PUTapi-admin-products--product_id-"
               data-component="body">
        <input type="text" style="display: none"
               name="images[1]"                data-endpoint="PUTapi-admin-products--product_id-"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>price</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="price"                data-endpoint="PUTapi-admin-products--product_id-"
               value="84"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>84</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>discount_price</code></b>&nbsp;&nbsp;
<small>number</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="discount_price"                data-endpoint="PUTapi-admin-products--product_id-"
               value="12"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>12</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>coupon_code</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="coupon_code"                data-endpoint="PUTapi-admin-products--product_id-"
               value="m"
               data-component="body">
    <br>
<p>Must not be greater than 50 characters. Example: <code>m</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>display_order</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="display_order"                data-endpoint="PUTapi-admin-products--product_id-"
               value="8"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>8</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_featured</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-admin-products--product_id-" style="display: none">
            <input type="radio" name="is_featured"
                   value="true"
                   data-endpoint="PUTapi-admin-products--product_id-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-admin-products--product_id-" style="display: none">
            <input type="radio" name="is_featured"
                   value="false"
                   data-endpoint="PUTapi-admin-products--product_id-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_trending</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-admin-products--product_id-" style="display: none">
            <input type="radio" name="is_trending"
                   value="true"
                   data-endpoint="PUTapi-admin-products--product_id-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-admin-products--product_id-" style="display: none">
            <input type="radio" name="is_trending"
                   value="false"
                   data-endpoint="PUTapi-admin-products--product_id-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_active</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-admin-products--product_id-" style="display: none">
            <input type="radio" name="is_active"
                   value="true"
                   data-endpoint="PUTapi-admin-products--product_id-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-admin-products--product_id-" style="display: none">
            <input type="radio" name="is_active"
                   value="false"
                   data-endpoint="PUTapi-admin-products--product_id-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>true</code></p>
        </div>
        </form>

                    <h2 id="endpoints-POSTapi-admin-products--product_id--toggle-featured">POST api/admin/products/{product_id}/toggle-featured</h2>

<p>
</p>



<span id="example-requests-POSTapi-admin-products--product_id--toggle-featured">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/admin/products/39/toggle-featured" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/products/39/toggle-featured"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-admin-products--product_id--toggle-featured">
</span>
<span id="execution-results-POSTapi-admin-products--product_id--toggle-featured" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-admin-products--product_id--toggle-featured"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-admin-products--product_id--toggle-featured"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-admin-products--product_id--toggle-featured" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-admin-products--product_id--toggle-featured">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-admin-products--product_id--toggle-featured" data-method="POST"
      data-path="api/admin/products/{product_id}/toggle-featured"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-admin-products--product_id--toggle-featured', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-admin-products--product_id--toggle-featured"
                    onclick="tryItOut('POSTapi-admin-products--product_id--toggle-featured');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-admin-products--product_id--toggle-featured"
                    onclick="cancelTryOut('POSTapi-admin-products--product_id--toggle-featured');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-admin-products--product_id--toggle-featured"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/admin/products/{product_id}/toggle-featured</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-admin-products--product_id--toggle-featured"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-admin-products--product_id--toggle-featured"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>product_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="product_id"                data-endpoint="POSTapi-admin-products--product_id--toggle-featured"
               value="39"
               data-component="url">
    <br>
<p>The ID of the product. Example: <code>39</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-POSTapi-admin-products--product_id--toggle-trending">POST api/admin/products/{product_id}/toggle-trending</h2>

<p>
</p>



<span id="example-requests-POSTapi-admin-products--product_id--toggle-trending">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/admin/products/39/toggle-trending" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/products/39/toggle-trending"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-admin-products--product_id--toggle-trending">
</span>
<span id="execution-results-POSTapi-admin-products--product_id--toggle-trending" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-admin-products--product_id--toggle-trending"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-admin-products--product_id--toggle-trending"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-admin-products--product_id--toggle-trending" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-admin-products--product_id--toggle-trending">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-admin-products--product_id--toggle-trending" data-method="POST"
      data-path="api/admin/products/{product_id}/toggle-trending"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-admin-products--product_id--toggle-trending', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-admin-products--product_id--toggle-trending"
                    onclick="tryItOut('POSTapi-admin-products--product_id--toggle-trending');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-admin-products--product_id--toggle-trending"
                    onclick="cancelTryOut('POSTapi-admin-products--product_id--toggle-trending');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-admin-products--product_id--toggle-trending"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/admin/products/{product_id}/toggle-trending</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-admin-products--product_id--toggle-trending"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-admin-products--product_id--toggle-trending"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>product_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="product_id"                data-endpoint="POSTapi-admin-products--product_id--toggle-trending"
               value="39"
               data-component="url">
    <br>
<p>The ID of the product. Example: <code>39</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-POSTapi-admin-products--product_id--toggle-active">POST api/admin/products/{product_id}/toggle-active</h2>

<p>
</p>



<span id="example-requests-POSTapi-admin-products--product_id--toggle-active">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/admin/products/39/toggle-active" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/products/39/toggle-active"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-admin-products--product_id--toggle-active">
</span>
<span id="execution-results-POSTapi-admin-products--product_id--toggle-active" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-admin-products--product_id--toggle-active"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-admin-products--product_id--toggle-active"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-admin-products--product_id--toggle-active" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-admin-products--product_id--toggle-active">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-admin-products--product_id--toggle-active" data-method="POST"
      data-path="api/admin/products/{product_id}/toggle-active"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-admin-products--product_id--toggle-active', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-admin-products--product_id--toggle-active"
                    onclick="tryItOut('POSTapi-admin-products--product_id--toggle-active');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-admin-products--product_id--toggle-active"
                    onclick="cancelTryOut('POSTapi-admin-products--product_id--toggle-active');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-admin-products--product_id--toggle-active"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/admin/products/{product_id}/toggle-active</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-admin-products--product_id--toggle-active"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-admin-products--product_id--toggle-active"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>product_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="product_id"                data-endpoint="POSTapi-admin-products--product_id--toggle-active"
               value="39"
               data-component="url">
    <br>
<p>The ID of the product. Example: <code>39</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-admin-products--product_id--affiliate-links">GET api/admin/products/{product_id}/affiliate-links</h2>

<p>
</p>



<span id="example-requests-GETapi-admin-products--product_id--affiliate-links">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/admin/products/39/affiliate-links" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/products/39/affiliate-links"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-admin-products--product_id--affiliate-links">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-admin-products--product_id--affiliate-links" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-admin-products--product_id--affiliate-links"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-admin-products--product_id--affiliate-links"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-admin-products--product_id--affiliate-links" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-admin-products--product_id--affiliate-links">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-admin-products--product_id--affiliate-links" data-method="GET"
      data-path="api/admin/products/{product_id}/affiliate-links"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-admin-products--product_id--affiliate-links', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-admin-products--product_id--affiliate-links"
                    onclick="tryItOut('GETapi-admin-products--product_id--affiliate-links');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-admin-products--product_id--affiliate-links"
                    onclick="cancelTryOut('GETapi-admin-products--product_id--affiliate-links');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-admin-products--product_id--affiliate-links"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/admin/products/{product_id}/affiliate-links</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-admin-products--product_id--affiliate-links"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-admin-products--product_id--affiliate-links"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>product_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="product_id"                data-endpoint="GETapi-admin-products--product_id--affiliate-links"
               value="39"
               data-component="url">
    <br>
<p>The ID of the product. Example: <code>39</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-POSTapi-admin-products--product_id--affiliate-links">POST api/admin/products/{product_id}/affiliate-links</h2>

<p>
</p>



<span id="example-requests-POSTapi-admin-products--product_id--affiliate-links">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/admin/products/39/affiliate-links" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"store_name\": \"b\",
    \"store_logo\": \"n\",
    \"affiliate_url\": \"http:\\/\\/crooks.biz\\/et-fugiat-sunt-nihil-accusantium\",
    \"is_primary\": true
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/products/39/affiliate-links"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "store_name": "b",
    "store_logo": "n",
    "affiliate_url": "http:\/\/crooks.biz\/et-fugiat-sunt-nihil-accusantium",
    "is_primary": true
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-admin-products--product_id--affiliate-links">
</span>
<span id="execution-results-POSTapi-admin-products--product_id--affiliate-links" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-admin-products--product_id--affiliate-links"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-admin-products--product_id--affiliate-links"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-admin-products--product_id--affiliate-links" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-admin-products--product_id--affiliate-links">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-admin-products--product_id--affiliate-links" data-method="POST"
      data-path="api/admin/products/{product_id}/affiliate-links"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-admin-products--product_id--affiliate-links', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-admin-products--product_id--affiliate-links"
                    onclick="tryItOut('POSTapi-admin-products--product_id--affiliate-links');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-admin-products--product_id--affiliate-links"
                    onclick="cancelTryOut('POSTapi-admin-products--product_id--affiliate-links');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-admin-products--product_id--affiliate-links"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/admin/products/{product_id}/affiliate-links</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-admin-products--product_id--affiliate-links"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-admin-products--product_id--affiliate-links"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>product_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="product_id"                data-endpoint="POSTapi-admin-products--product_id--affiliate-links"
               value="39"
               data-component="url">
    <br>
<p>The ID of the product. Example: <code>39</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>store_name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="store_name"                data-endpoint="POSTapi-admin-products--product_id--affiliate-links"
               value="b"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>b</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>store_logo</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="store_logo"                data-endpoint="POSTapi-admin-products--product_id--affiliate-links"
               value="n"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>n</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>affiliate_url</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="affiliate_url"                data-endpoint="POSTapi-admin-products--product_id--affiliate-links"
               value="http://crooks.biz/et-fugiat-sunt-nihil-accusantium"
               data-component="body">
    <br>
<p>Must be a valid URL. Example: <code>http://crooks.biz/et-fugiat-sunt-nihil-accusantium</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_primary</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-admin-products--product_id--affiliate-links" style="display: none">
            <input type="radio" name="is_primary"
                   value="true"
                   data-endpoint="POSTapi-admin-products--product_id--affiliate-links"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-admin-products--product_id--affiliate-links" style="display: none">
            <input type="radio" name="is_primary"
                   value="false"
                   data-endpoint="POSTapi-admin-products--product_id--affiliate-links"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>true</code></p>
        </div>
        </form>

                    <h2 id="endpoints-PUTapi-admin-affiliate-links--affiliateLink_id-">PUT api/admin/affiliate-links/{affiliateLink_id}</h2>

<p>
</p>



<span id="example-requests-PUTapi-admin-affiliate-links--affiliateLink_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost:8000/api/admin/affiliate-links/4" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"store_name\": \"b\",
    \"store_logo\": \"n\",
    \"affiliate_url\": \"http:\\/\\/crooks.biz\\/et-fugiat-sunt-nihil-accusantium\",
    \"is_primary\": true
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/affiliate-links/4"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "store_name": "b",
    "store_logo": "n",
    "affiliate_url": "http:\/\/crooks.biz\/et-fugiat-sunt-nihil-accusantium",
    "is_primary": true
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-admin-affiliate-links--affiliateLink_id-">
</span>
<span id="execution-results-PUTapi-admin-affiliate-links--affiliateLink_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-admin-affiliate-links--affiliateLink_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-admin-affiliate-links--affiliateLink_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-admin-affiliate-links--affiliateLink_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-admin-affiliate-links--affiliateLink_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-admin-affiliate-links--affiliateLink_id-" data-method="PUT"
      data-path="api/admin/affiliate-links/{affiliateLink_id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-admin-affiliate-links--affiliateLink_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-admin-affiliate-links--affiliateLink_id-"
                    onclick="tryItOut('PUTapi-admin-affiliate-links--affiliateLink_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-admin-affiliate-links--affiliateLink_id-"
                    onclick="cancelTryOut('PUTapi-admin-affiliate-links--affiliateLink_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-admin-affiliate-links--affiliateLink_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/admin/affiliate-links/{affiliateLink_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-admin-affiliate-links--affiliateLink_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-admin-affiliate-links--affiliateLink_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>affiliateLink_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="affiliateLink_id"                data-endpoint="PUTapi-admin-affiliate-links--affiliateLink_id-"
               value="4"
               data-component="url">
    <br>
<p>The ID of the affiliateLink. Example: <code>4</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>store_name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="store_name"                data-endpoint="PUTapi-admin-affiliate-links--affiliateLink_id-"
               value="b"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>b</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>store_logo</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="store_logo"                data-endpoint="PUTapi-admin-affiliate-links--affiliateLink_id-"
               value="n"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>n</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>affiliate_url</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="affiliate_url"                data-endpoint="PUTapi-admin-affiliate-links--affiliateLink_id-"
               value="http://crooks.biz/et-fugiat-sunt-nihil-accusantium"
               data-component="body">
    <br>
<p>Must be a valid URL. Example: <code>http://crooks.biz/et-fugiat-sunt-nihil-accusantium</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_primary</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-admin-affiliate-links--affiliateLink_id-" style="display: none">
            <input type="radio" name="is_primary"
                   value="true"
                   data-endpoint="PUTapi-admin-affiliate-links--affiliateLink_id-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-admin-affiliate-links--affiliateLink_id-" style="display: none">
            <input type="radio" name="is_primary"
                   value="false"
                   data-endpoint="PUTapi-admin-affiliate-links--affiliateLink_id-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>true</code></p>
        </div>
        </form>

                    <h2 id="endpoints-DELETEapi-admin-affiliate-links--affiliateLink_id-">DELETE api/admin/affiliate-links/{affiliateLink_id}</h2>

<p>
</p>



<span id="example-requests-DELETEapi-admin-affiliate-links--affiliateLink_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost:8000/api/admin/affiliate-links/4" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/affiliate-links/4"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-admin-affiliate-links--affiliateLink_id-">
</span>
<span id="execution-results-DELETEapi-admin-affiliate-links--affiliateLink_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-admin-affiliate-links--affiliateLink_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-admin-affiliate-links--affiliateLink_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-admin-affiliate-links--affiliateLink_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-admin-affiliate-links--affiliateLink_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-admin-affiliate-links--affiliateLink_id-" data-method="DELETE"
      data-path="api/admin/affiliate-links/{affiliateLink_id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-admin-affiliate-links--affiliateLink_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-admin-affiliate-links--affiliateLink_id-"
                    onclick="tryItOut('DELETEapi-admin-affiliate-links--affiliateLink_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-admin-affiliate-links--affiliateLink_id-"
                    onclick="cancelTryOut('DELETEapi-admin-affiliate-links--affiliateLink_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-admin-affiliate-links--affiliateLink_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/admin/affiliate-links/{affiliateLink_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-admin-affiliate-links--affiliateLink_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-admin-affiliate-links--affiliateLink_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>affiliateLink_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="affiliateLink_id"                data-endpoint="DELETEapi-admin-affiliate-links--affiliateLink_id-"
               value="4"
               data-component="url">
    <br>
<p>The ID of the affiliateLink. Example: <code>4</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-POSTapi-admin-users--user_id--collections">POST api/admin/users/{user_id}/collections</h2>

<p>
</p>



<span id="example-requests-POSTapi-admin-users--user_id--collections">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/admin/users/2/collections" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": \"b\",
    \"description\": \"Eius et animi quos velit et.\",
    \"is_active\": true
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/users/2/collections"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": "b",
    "description": "Eius et animi quos velit et.",
    "is_active": true
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-admin-users--user_id--collections">
</span>
<span id="execution-results-POSTapi-admin-users--user_id--collections" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-admin-users--user_id--collections"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-admin-users--user_id--collections"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-admin-users--user_id--collections" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-admin-users--user_id--collections">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-admin-users--user_id--collections" data-method="POST"
      data-path="api/admin/users/{user_id}/collections"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-admin-users--user_id--collections', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-admin-users--user_id--collections"
                    onclick="tryItOut('POSTapi-admin-users--user_id--collections');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-admin-users--user_id--collections"
                    onclick="cancelTryOut('POSTapi-admin-users--user_id--collections');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-admin-users--user_id--collections"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/admin/users/{user_id}/collections</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-admin-users--user_id--collections"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-admin-users--user_id--collections"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>user_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="user_id"                data-endpoint="POSTapi-admin-users--user_id--collections"
               value="2"
               data-component="url">
    <br>
<p>The ID of the user. Example: <code>2</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="name"                data-endpoint="POSTapi-admin-users--user_id--collections"
               value="b"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>b</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="description"                data-endpoint="POSTapi-admin-users--user_id--collections"
               value="Eius et animi quos velit et."
               data-component="body">
    <br>
<p>Example: <code>Eius et animi quos velit et.</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_active</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-admin-users--user_id--collections" style="display: none">
            <input type="radio" name="is_active"
                   value="true"
                   data-endpoint="POSTapi-admin-users--user_id--collections"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-admin-users--user_id--collections" style="display: none">
            <input type="radio" name="is_active"
                   value="false"
                   data-endpoint="POSTapi-admin-users--user_id--collections"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>true</code></p>
        </div>
        </form>

                    <h2 id="endpoints-PUTapi-admin-collections--collection_id-">PUT api/admin/collections/{collection_id}</h2>

<p>
</p>



<span id="example-requests-PUTapi-admin-collections--collection_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost:8000/api/admin/collections/8" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": \"b\",
    \"description\": \"Eius et animi quos velit et.\",
    \"is_active\": true,
    \"display_order\": 60
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/collections/8"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": "b",
    "description": "Eius et animi quos velit et.",
    "is_active": true,
    "display_order": 60
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-admin-collections--collection_id-">
</span>
<span id="execution-results-PUTapi-admin-collections--collection_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-admin-collections--collection_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-admin-collections--collection_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-admin-collections--collection_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-admin-collections--collection_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-admin-collections--collection_id-" data-method="PUT"
      data-path="api/admin/collections/{collection_id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-admin-collections--collection_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-admin-collections--collection_id-"
                    onclick="tryItOut('PUTapi-admin-collections--collection_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-admin-collections--collection_id-"
                    onclick="cancelTryOut('PUTapi-admin-collections--collection_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-admin-collections--collection_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/admin/collections/{collection_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-admin-collections--collection_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-admin-collections--collection_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>collection_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="collection_id"                data-endpoint="PUTapi-admin-collections--collection_id-"
               value="8"
               data-component="url">
    <br>
<p>The ID of the collection. Example: <code>8</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="name"                data-endpoint="PUTapi-admin-collections--collection_id-"
               value="b"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>b</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="description"                data-endpoint="PUTapi-admin-collections--collection_id-"
               value="Eius et animi quos velit et."
               data-component="body">
    <br>
<p>Example: <code>Eius et animi quos velit et.</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_active</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-admin-collections--collection_id-" style="display: none">
            <input type="radio" name="is_active"
                   value="true"
                   data-endpoint="PUTapi-admin-collections--collection_id-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-admin-collections--collection_id-" style="display: none">
            <input type="radio" name="is_active"
                   value="false"
                   data-endpoint="PUTapi-admin-collections--collection_id-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>display_order</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="display_order"                data-endpoint="PUTapi-admin-collections--collection_id-"
               value="60"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>60</code></p>
        </div>
        </form>

                    <h2 id="endpoints-DELETEapi-admin-collections--collection_id-">DELETE api/admin/collections/{collection_id}</h2>

<p>
</p>



<span id="example-requests-DELETEapi-admin-collections--collection_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost:8000/api/admin/collections/8" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/collections/8"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-admin-collections--collection_id-">
</span>
<span id="execution-results-DELETEapi-admin-collections--collection_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-admin-collections--collection_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-admin-collections--collection_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-admin-collections--collection_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-admin-collections--collection_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-admin-collections--collection_id-" data-method="DELETE"
      data-path="api/admin/collections/{collection_id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-admin-collections--collection_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-admin-collections--collection_id-"
                    onclick="tryItOut('DELETEapi-admin-collections--collection_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-admin-collections--collection_id-"
                    onclick="cancelTryOut('DELETEapi-admin-collections--collection_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-admin-collections--collection_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/admin/collections/{collection_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-admin-collections--collection_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-admin-collections--collection_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>collection_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="collection_id"                data-endpoint="DELETEapi-admin-collections--collection_id-"
               value="8"
               data-component="url">
    <br>
<p>The ID of the collection. Example: <code>8</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-POSTapi-admin-collections--collection_id--products">POST api/admin/collections/{collection_id}/products</h2>

<p>
</p>



<span id="example-requests-POSTapi-admin-collections--collection_id--products">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/admin/collections/8/products" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/collections/8/products"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-admin-collections--collection_id--products">
</span>
<span id="execution-results-POSTapi-admin-collections--collection_id--products" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-admin-collections--collection_id--products"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-admin-collections--collection_id--products"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-admin-collections--collection_id--products" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-admin-collections--collection_id--products">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-admin-collections--collection_id--products" data-method="POST"
      data-path="api/admin/collections/{collection_id}/products"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-admin-collections--collection_id--products', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-admin-collections--collection_id--products"
                    onclick="tryItOut('POSTapi-admin-collections--collection_id--products');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-admin-collections--collection_id--products"
                    onclick="cancelTryOut('POSTapi-admin-collections--collection_id--products');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-admin-collections--collection_id--products"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/admin/collections/{collection_id}/products</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-admin-collections--collection_id--products"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-admin-collections--collection_id--products"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>collection_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="collection_id"                data-endpoint="POSTapi-admin-collections--collection_id--products"
               value="8"
               data-component="url">
    <br>
<p>The ID of the collection. Example: <code>8</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>product_ids</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="product_ids[0]"                data-endpoint="POSTapi-admin-collections--collection_id--products"
               data-component="body">
        <input type="text" style="display: none"
               name="product_ids[1]"                data-endpoint="POSTapi-admin-collections--collection_id--products"
               data-component="body">
    <br>
<p>Must match an existing stored value.</p>
        </div>
        </form>

                    <h2 id="endpoints-DELETEapi-admin-collections--collection_id--products--productId-">DELETE api/admin/collections/{collection_id}/products/{productId}</h2>

<p>
</p>



<span id="example-requests-DELETEapi-admin-collections--collection_id--products--productId-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost:8000/api/admin/collections/8/products/39" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/collections/8/products/39"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-admin-collections--collection_id--products--productId-">
</span>
<span id="execution-results-DELETEapi-admin-collections--collection_id--products--productId-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-admin-collections--collection_id--products--productId-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-admin-collections--collection_id--products--productId-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-admin-collections--collection_id--products--productId-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-admin-collections--collection_id--products--productId-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-admin-collections--collection_id--products--productId-" data-method="DELETE"
      data-path="api/admin/collections/{collection_id}/products/{productId}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-admin-collections--collection_id--products--productId-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-admin-collections--collection_id--products--productId-"
                    onclick="tryItOut('DELETEapi-admin-collections--collection_id--products--productId-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-admin-collections--collection_id--products--productId-"
                    onclick="cancelTryOut('DELETEapi-admin-collections--collection_id--products--productId-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-admin-collections--collection_id--products--productId-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/admin/collections/{collection_id}/products/{productId}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-admin-collections--collection_id--products--productId-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-admin-collections--collection_id--products--productId-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>collection_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="collection_id"                data-endpoint="DELETEapi-admin-collections--collection_id--products--productId-"
               value="8"
               data-component="url">
    <br>
<p>The ID of the collection. Example: <code>8</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>productId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="productId"                data-endpoint="DELETEapi-admin-collections--collection_id--products--productId-"
               value="39"
               data-component="url">
    <br>
<p>Example: <code>39</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-POSTapi-admin-collections--collection_id--reorder">POST api/admin/collections/{collection_id}/reorder</h2>

<p>
</p>



<span id="example-requests-POSTapi-admin-collections--collection_id--reorder">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/admin/collections/8/reorder" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"orders\": [
        {
            \"product_id\": \"architecto\",
            \"display_order\": 39
        }
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/collections/8/reorder"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "orders": [
        {
            "product_id": "architecto",
            "display_order": 39
        }
    ]
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-admin-collections--collection_id--reorder">
</span>
<span id="execution-results-POSTapi-admin-collections--collection_id--reorder" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-admin-collections--collection_id--reorder"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-admin-collections--collection_id--reorder"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-admin-collections--collection_id--reorder" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-admin-collections--collection_id--reorder">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-admin-collections--collection_id--reorder" data-method="POST"
      data-path="api/admin/collections/{collection_id}/reorder"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-admin-collections--collection_id--reorder', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-admin-collections--collection_id--reorder"
                    onclick="tryItOut('POSTapi-admin-collections--collection_id--reorder');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-admin-collections--collection_id--reorder"
                    onclick="cancelTryOut('POSTapi-admin-collections--collection_id--reorder');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-admin-collections--collection_id--reorder"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/admin/collections/{collection_id}/reorder</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-admin-collections--collection_id--reorder"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-admin-collections--collection_id--reorder"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>collection_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="collection_id"                data-endpoint="POSTapi-admin-collections--collection_id--reorder"
               value="8"
               data-component="url">
    <br>
<p>The ID of the collection. Example: <code>8</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
        <details>
            <summary style="padding-bottom: 10px;">
                <b style="line-height: 2;"><code>orders</code></b>&nbsp;&nbsp;
<small>object[]</small>&nbsp;
 &nbsp;
 &nbsp;
<br>

            </summary>
                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>product_id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="orders.0.product_id"                data-endpoint="POSTapi-admin-collections--collection_id--reorder"
               value="architecto"
               data-component="body">
    <br>
<p>Must match an existing stored value. Example: <code>architecto</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>display_order</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="orders.0.display_order"                data-endpoint="POSTapi-admin-collections--collection_id--reorder"
               value="39"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>39</code></p>
                    </div>
                                    </details>
        </div>
        </form>

                    <h2 id="endpoints-POSTapi-admin-categories">Create a new category (Admin only).</h2>

<p>
</p>



<span id="example-requests-POSTapi-admin-categories">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/admin/categories" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": \"b\",
    \"description\": \"Eius et animi quos velit et.\",
    \"icon\": \"v\",
    \"is_active\": false
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/categories"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": "b",
    "description": "Eius et animi quos velit et.",
    "icon": "v",
    "is_active": false
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-admin-categories">
</span>
<span id="execution-results-POSTapi-admin-categories" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-admin-categories"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-admin-categories"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-admin-categories" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-admin-categories">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-admin-categories" data-method="POST"
      data-path="api/admin/categories"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-admin-categories', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-admin-categories"
                    onclick="tryItOut('POSTapi-admin-categories');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-admin-categories"
                    onclick="cancelTryOut('POSTapi-admin-categories');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-admin-categories"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/admin/categories</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-admin-categories"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-admin-categories"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="name"                data-endpoint="POSTapi-admin-categories"
               value="b"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>b</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="description"                data-endpoint="POSTapi-admin-categories"
               value="Eius et animi quos velit et."
               data-component="body">
    <br>
<p>Example: <code>Eius et animi quos velit et.</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>icon</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="icon"                data-endpoint="POSTapi-admin-categories"
               value="v"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>v</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_active</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-admin-categories" style="display: none">
            <input type="radio" name="is_active"
                   value="true"
                   data-endpoint="POSTapi-admin-categories"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-admin-categories" style="display: none">
            <input type="radio" name="is_active"
                   value="false"
                   data-endpoint="POSTapi-admin-categories"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>false</code></p>
        </div>
        </form>

                    <h2 id="endpoints-PUTapi-admin-categories--category_id-">Update a category (Admin only).</h2>

<p>
</p>



<span id="example-requests-PUTapi-admin-categories--category_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost:8000/api/admin/categories/2" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"description\": \"Eius et animi quos velit et.\",
    \"icon\": \"v\",
    \"is_active\": true
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/categories/2"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "description": "Eius et animi quos velit et.",
    "icon": "v",
    "is_active": true
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-admin-categories--category_id-">
</span>
<span id="execution-results-PUTapi-admin-categories--category_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-admin-categories--category_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-admin-categories--category_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-admin-categories--category_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-admin-categories--category_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-admin-categories--category_id-" data-method="PUT"
      data-path="api/admin/categories/{category_id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-admin-categories--category_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-admin-categories--category_id-"
                    onclick="tryItOut('PUTapi-admin-categories--category_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-admin-categories--category_id-"
                    onclick="cancelTryOut('PUTapi-admin-categories--category_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-admin-categories--category_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/admin/categories/{category_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-admin-categories--category_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-admin-categories--category_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>category_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="category_id"                data-endpoint="PUTapi-admin-categories--category_id-"
               value="2"
               data-component="url">
    <br>
<p>The ID of the category. Example: <code>2</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="name"                data-endpoint="PUTapi-admin-categories--category_id-"
               value=""
               data-component="body">
    <br>

        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="description"                data-endpoint="PUTapi-admin-categories--category_id-"
               value="Eius et animi quos velit et."
               data-component="body">
    <br>
<p>Example: <code>Eius et animi quos velit et.</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>icon</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="icon"                data-endpoint="PUTapi-admin-categories--category_id-"
               value="v"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>v</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_active</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-admin-categories--category_id-" style="display: none">
            <input type="radio" name="is_active"
                   value="true"
                   data-endpoint="PUTapi-admin-categories--category_id-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-admin-categories--category_id-" style="display: none">
            <input type="radio" name="is_active"
                   value="false"
                   data-endpoint="PUTapi-admin-categories--category_id-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>true</code></p>
        </div>
        </form>

                    <h2 id="endpoints-DELETEapi-admin-categories--category_id-">Delete a category (Admin only).</h2>

<p>
</p>



<span id="example-requests-DELETEapi-admin-categories--category_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost:8000/api/admin/categories/2" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/categories/2"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-admin-categories--category_id-">
</span>
<span id="execution-results-DELETEapi-admin-categories--category_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-admin-categories--category_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-admin-categories--category_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-admin-categories--category_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-admin-categories--category_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-admin-categories--category_id-" data-method="DELETE"
      data-path="api/admin/categories/{category_id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-admin-categories--category_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-admin-categories--category_id-"
                    onclick="tryItOut('DELETEapi-admin-categories--category_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-admin-categories--category_id-"
                    onclick="cancelTryOut('DELETEapi-admin-categories--category_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-admin-categories--category_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/admin/categories/{category_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-admin-categories--category_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-admin-categories--category_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>category_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="category_id"                data-endpoint="DELETEapi-admin-categories--category_id-"
               value="2"
               data-component="url">
    <br>
<p>The ID of the category. Example: <code>2</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-POSTapi-admin-banners">Create a new banner (Admin only).</h2>

<p>
</p>



<span id="example-requests-POSTapi-admin-banners">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/admin/banners" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"title\": \"b\",
    \"image_url\": \"http:\\/\\/bailey.com\\/\",
    \"link_url\": \"http:\\/\\/rempel.com\\/sunt-nihil-accusantium-harum-mollitia\",
    \"position\": \"k\",
    \"display_order\": 7,
    \"is_active\": false,
    \"starts_at\": \"2026-09-02T08:00:58\",
    \"ends_at\": \"2052-09-25\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/banners"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "title": "b",
    "image_url": "http:\/\/bailey.com\/",
    "link_url": "http:\/\/rempel.com\/sunt-nihil-accusantium-harum-mollitia",
    "position": "k",
    "display_order": 7,
    "is_active": false,
    "starts_at": "2026-09-02T08:00:58",
    "ends_at": "2052-09-25"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-admin-banners">
</span>
<span id="execution-results-POSTapi-admin-banners" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-admin-banners"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-admin-banners"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-admin-banners" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-admin-banners">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-admin-banners" data-method="POST"
      data-path="api/admin/banners"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-admin-banners', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-admin-banners"
                    onclick="tryItOut('POSTapi-admin-banners');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-admin-banners"
                    onclick="cancelTryOut('POSTapi-admin-banners');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-admin-banners"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/admin/banners</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-admin-banners"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-admin-banners"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="title"                data-endpoint="POSTapi-admin-banners"
               value="b"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>b</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>image_url</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="image_url"                data-endpoint="POSTapi-admin-banners"
               value="http://bailey.com/"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>http://bailey.com/</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>link_url</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="link_url"                data-endpoint="POSTapi-admin-banners"
               value="http://rempel.com/sunt-nihil-accusantium-harum-mollitia"
               data-component="body">
    <br>
<p>Must be a valid URL. Example: <code>http://rempel.com/sunt-nihil-accusantium-harum-mollitia</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>position</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="position"                data-endpoint="POSTapi-admin-banners"
               value="k"
               data-component="body">
    <br>
<p>Must not be greater than 50 characters. Example: <code>k</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>display_order</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="display_order"                data-endpoint="POSTapi-admin-banners"
               value="7"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>7</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_active</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-admin-banners" style="display: none">
            <input type="radio" name="is_active"
                   value="true"
                   data-endpoint="POSTapi-admin-banners"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-admin-banners" style="display: none">
            <input type="radio" name="is_active"
                   value="false"
                   data-endpoint="POSTapi-admin-banners"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>false</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>starts_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="starts_at"                data-endpoint="POSTapi-admin-banners"
               value="2026-09-02T08:00:58"
               data-component="body">
    <br>
<p>Must be a valid date. Example: <code>2026-09-02T08:00:58</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>ends_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="ends_at"                data-endpoint="POSTapi-admin-banners"
               value="2052-09-25"
               data-component="body">
    <br>
<p>Must be a valid date. Must be a date after <code>starts_at</code>. Example: <code>2052-09-25</code></p>
        </div>
        </form>

                    <h2 id="endpoints-PUTapi-admin-banners--banner_id-">Update a banner (Admin only).</h2>

<p>
</p>



<span id="example-requests-PUTapi-admin-banners--banner_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost:8000/api/admin/banners/11" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"title\": \"b\",
    \"image_url\": \"http:\\/\\/bailey.com\\/\",
    \"link_url\": \"http:\\/\\/rempel.com\\/sunt-nihil-accusantium-harum-mollitia\",
    \"position\": \"k\",
    \"display_order\": 7,
    \"is_active\": true,
    \"starts_at\": \"2026-09-02T08:00:58\",
    \"ends_at\": \"2052-09-25\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/banners/11"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "title": "b",
    "image_url": "http:\/\/bailey.com\/",
    "link_url": "http:\/\/rempel.com\/sunt-nihil-accusantium-harum-mollitia",
    "position": "k",
    "display_order": 7,
    "is_active": true,
    "starts_at": "2026-09-02T08:00:58",
    "ends_at": "2052-09-25"
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-admin-banners--banner_id-">
</span>
<span id="execution-results-PUTapi-admin-banners--banner_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-admin-banners--banner_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-admin-banners--banner_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-admin-banners--banner_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-admin-banners--banner_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-admin-banners--banner_id-" data-method="PUT"
      data-path="api/admin/banners/{banner_id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-admin-banners--banner_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-admin-banners--banner_id-"
                    onclick="tryItOut('PUTapi-admin-banners--banner_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-admin-banners--banner_id-"
                    onclick="cancelTryOut('PUTapi-admin-banners--banner_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-admin-banners--banner_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/admin/banners/{banner_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-admin-banners--banner_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-admin-banners--banner_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>banner_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="banner_id"                data-endpoint="PUTapi-admin-banners--banner_id-"
               value="11"
               data-component="url">
    <br>
<p>The ID of the banner. Example: <code>11</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="title"                data-endpoint="PUTapi-admin-banners--banner_id-"
               value="b"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>b</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>image_url</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="image_url"                data-endpoint="PUTapi-admin-banners--banner_id-"
               value="http://bailey.com/"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters. Example: <code>http://bailey.com/</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>link_url</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="link_url"                data-endpoint="PUTapi-admin-banners--banner_id-"
               value="http://rempel.com/sunt-nihil-accusantium-harum-mollitia"
               data-component="body">
    <br>
<p>Must be a valid URL. Example: <code>http://rempel.com/sunt-nihil-accusantium-harum-mollitia</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>position</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="position"                data-endpoint="PUTapi-admin-banners--banner_id-"
               value="k"
               data-component="body">
    <br>
<p>Must not be greater than 50 characters. Example: <code>k</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>display_order</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="display_order"                data-endpoint="PUTapi-admin-banners--banner_id-"
               value="7"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>7</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_active</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PUTapi-admin-banners--banner_id-" style="display: none">
            <input type="radio" name="is_active"
                   value="true"
                   data-endpoint="PUTapi-admin-banners--banner_id-"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PUTapi-admin-banners--banner_id-" style="display: none">
            <input type="radio" name="is_active"
                   value="false"
                   data-endpoint="PUTapi-admin-banners--banner_id-"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Example: <code>true</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>starts_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="starts_at"                data-endpoint="PUTapi-admin-banners--banner_id-"
               value="2026-09-02T08:00:58"
               data-component="body">
    <br>
<p>Must be a valid date. Example: <code>2026-09-02T08:00:58</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>ends_at</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="ends_at"                data-endpoint="PUTapi-admin-banners--banner_id-"
               value="2052-09-25"
               data-component="body">
    <br>
<p>Must be a valid date. Must be a date after <code>starts_at</code>. Example: <code>2052-09-25</code></p>
        </div>
        </form>

                    <h2 id="endpoints-DELETEapi-admin-banners--banner_id-">Delete a banner (Admin only).</h2>

<p>
</p>



<span id="example-requests-DELETEapi-admin-banners--banner_id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost:8000/api/admin/banners/11" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/banners/11"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-admin-banners--banner_id-">
</span>
<span id="execution-results-DELETEapi-admin-banners--banner_id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-admin-banners--banner_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-admin-banners--banner_id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-admin-banners--banner_id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-admin-banners--banner_id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-admin-banners--banner_id-" data-method="DELETE"
      data-path="api/admin/banners/{banner_id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-admin-banners--banner_id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-admin-banners--banner_id-"
                    onclick="tryItOut('DELETEapi-admin-banners--banner_id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-admin-banners--banner_id-"
                    onclick="cancelTryOut('DELETEapi-admin-banners--banner_id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-admin-banners--banner_id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/admin/banners/{banner_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-admin-banners--banner_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-admin-banners--banner_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>banner_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="banner_id"                data-endpoint="DELETEapi-admin-banners--banner_id-"
               value="11"
               data-component="url">
    <br>
<p>The ID of the banner. Example: <code>11</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-admin-analytics">GET api/admin/analytics</h2>

<p>
</p>



<span id="example-requests-GETapi-admin-analytics">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/admin/analytics" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/analytics"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-admin-analytics">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-admin-analytics" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-admin-analytics"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-admin-analytics"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-admin-analytics" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-admin-analytics">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-admin-analytics" data-method="GET"
      data-path="api/admin/analytics"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-admin-analytics', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-admin-analytics"
                    onclick="tryItOut('GETapi-admin-analytics');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-admin-analytics"
                    onclick="cancelTryOut('GETapi-admin-analytics');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-admin-analytics"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/admin/analytics</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-admin-analytics"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-admin-analytics"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-admin-activity-logs">GET api/admin/activity-logs</h2>

<p>
</p>



<span id="example-requests-GETapi-admin-activity-logs">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost:8000/api/admin/activity-logs" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/activity-logs"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-admin-activity-logs">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-admin-activity-logs" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-admin-activity-logs"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-admin-activity-logs"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-admin-activity-logs" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-admin-activity-logs">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-admin-activity-logs" data-method="GET"
      data-path="api/admin/activity-logs"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-admin-activity-logs', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-admin-activity-logs"
                    onclick="tryItOut('GETapi-admin-activity-logs');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-admin-activity-logs"
                    onclick="cancelTryOut('GETapi-admin-activity-logs');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-admin-activity-logs"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/admin/activity-logs</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-admin-activity-logs"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-admin-activity-logs"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-POSTapi-admin-users--user_id--products-reorder">POST api/admin/users/{user_id}/products/reorder</h2>

<p>
</p>



<span id="example-requests-POSTapi-admin-users--user_id--products-reorder">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost:8000/api/admin/users/2/products/reorder" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"orders\": [
        {
            \"id\": \"architecto\",
            \"display_order\": 39
        }
    ]
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost:8000/api/admin/users/2/products/reorder"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "orders": [
        {
            "id": "architecto",
            "display_order": 39
        }
    ]
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-admin-users--user_id--products-reorder">
</span>
<span id="execution-results-POSTapi-admin-users--user_id--products-reorder" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-admin-users--user_id--products-reorder"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-admin-users--user_id--products-reorder"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-admin-users--user_id--products-reorder" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-admin-users--user_id--products-reorder">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-admin-users--user_id--products-reorder" data-method="POST"
      data-path="api/admin/users/{user_id}/products/reorder"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-admin-users--user_id--products-reorder', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-admin-users--user_id--products-reorder"
                    onclick="tryItOut('POSTapi-admin-users--user_id--products-reorder');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-admin-users--user_id--products-reorder"
                    onclick="cancelTryOut('POSTapi-admin-users--user_id--products-reorder');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-admin-users--user_id--products-reorder"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/admin/users/{user_id}/products/reorder</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-admin-users--user_id--products-reorder"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-admin-users--user_id--products-reorder"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>user_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="user_id"                data-endpoint="POSTapi-admin-users--user_id--products-reorder"
               value="2"
               data-component="url">
    <br>
<p>The ID of the user. Example: <code>2</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
        <details>
            <summary style="padding-bottom: 10px;">
                <b style="line-height: 2;"><code>orders</code></b>&nbsp;&nbsp;
<small>object[]</small>&nbsp;
 &nbsp;
 &nbsp;
<br>

            </summary>
                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="orders.0.id"                data-endpoint="POSTapi-admin-users--user_id--products-reorder"
               value="architecto"
               data-component="body">
    <br>
<p>Must match an existing stored value. Example: <code>architecto</code></p>
                    </div>
                                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>display_order</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="orders.0.display_order"                data-endpoint="POSTapi-admin-users--user_id--products-reorder"
               value="39"
               data-component="body">
    <br>
<p>Must be at least 0. Example: <code>39</code></p>
                    </div>
                                    </details>
        </div>
        </form>

            

        
    </div>
    <div class="dark-box">
                    <div class="lang-selector">
                                                        <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                                        <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                            </div>
            </div>
</div>
</body>
</html>
