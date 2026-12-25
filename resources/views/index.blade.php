<?php

/*

type: layout
content_type: static
name: Home
position: 1
description: Home

*/

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NETWORKING SPACE</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('packages/microweber-css-framework-bootstrap/css/mw-framework.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}">
    <link rel="stylesheet" href="{{ template_asset('css/networkingspace.css') }}?v=1">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mw-icons-mind/line/style.css">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mdi/css/materialdesignicons.min.css">
</head>
<body class="NetworkingSpace">

    <header class="ns-header">
        <div class="container-fluid">
            <div class="row align-items-center py-2">
                <div class="col-6 col-xl-3 d-flex align-items-center">
                    <span class="ns-brand"><module type="logo"/></span>
                </div>
                <div class="col-xl-6 d-none d-xl-flex justify-content-center menu">
                    <module type="menu" name="header_menu" template="navbar"/>
                </div>
                <div class="col-6 col-xl-3 d-flex align-items-center justify-content-end">
                    <div class="edit ns-socials d-none d-sm-flex align-items-center" field="header_socials" rel="global">
                        <module type="social_links" template="skin-1"/>
                    </div>
                    <div class="edit ms-3" field="header_contact_us" rel="global">
                        <a class="ns-btn" href="{{ site_url() }}contact">CONTACT US</a>
                    </div>
                    <button class="ns-nav-toggle btn d-xl-none ms-2 text-white" type="button" aria-label="Menu" aria-expanded="false" aria-controls="ns-mobile-nav"><i class="mdi mdi-menu mdi-24px"></i></button>
                </div>
            </div>
            <div class="row d-xl-none" id="ns-mobile-nav" style="display:none;">
                <div class="col-12 menu pb-3">
                    <module type="menu" name="header_menu" template="simple"/>
                </div>
            </div>
        </div>
    </header>

    <main>
        <div class="edit main-content" data-layout-container rel="content" field="content">

            {{-- Hero (legacy layouts header/skin-2) --}}
            <section class="ns-hero" style="background-image:url('{{ template_asset('img/hero.jpg') }}')">
                <div class="ns-hero-inner">
                    <h1>CO-WORKING SPACE IN SOFIA</h1>
                    <div class="ns-hero-sub">NETWORKING SPACE</div>
                    <p class="ns-hero-tag">A PLACE FOR BUSINESS AND JOY</p>
                </div>
            </section>

            {{-- What we offer (legacy layouts features/skin-7) --}}
            <section class="ns-section">
                <div class="container">
                    <div class="ns-section-title">
                        <h3>WHAT WE OFFER</h3>
                        <p>In addition to the 2.0.3 install, you should be aware that some bugs have already been found,<br>and that a plugin will need to be installed to repair those bugs. If you modify any of the files</p>
                    </div>
                    <div class="row d-flex justify-content-center">
                        <div class="col-sm-10 col-md-6 col-lg-4 mb-4">
                            <div class="ns-offer-card">
                                <i class="ns-icon mw-micon-Monitor-Laptop"></i>
                                <h4><b>A space for work</b></h4>
                                <p>Welcome to our coworking space! We offer a bright and energizing atmosphere where professionals from all walks of life can come together to work, collaborate, and be productive.</p>
                            </div>
                        </div>
                        <div class="col-sm-10 col-md-6 col-lg-4 mb-4">
                            <div class="ns-offer-card">
                                <i class="ns-icon mw-micon-Coffee"></i>
                                <h4><b>Coffee &amp; Kitchen</b></h4>
                                <p>Welcome to our coworking space! We offer a bright and energizing atmosphere where professionals from all walks of life can come together to work, collaborate, and be productive.</p>
                            </div>
                        </div>
                        <div class="col-sm-10 col-md-6 col-lg-4 mb-4">
                            <div class="ns-offer-card">
                                <i class="ns-icon mw-micon-Business-ManWoman"></i>
                                <h4><b>Meeting rooms</b></h4>
                                <p>Welcome to our coworking space! We offer a bright and energizing atmosphere where professionals from all walks of life can come together to work, collaborate, and be productive.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- The networking space (legacy layouts content/skin-28) --}}
            <section class="ns-section">
                <div class="container">
                    <div class="row">
                        <div class="col-12 col-sm-10 col-lg-8 mx-auto ns-feature-image">
                            <h3 class="mb-4">THE NETWORKING SPACE</h3>
                            <img src="{{ template_asset('img/network-space.jpg') }}" alt="The Networking Space interior">
                            <p class="mt-4">Remember, your story is a dynamic tool that can evolve and adapt as your venture progresses. The way you tell your story online can indeed make a significant difference in building connections, generating interest, and achieving your goals.</p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Gallery (legacy layouts gallery/skin-15 -> pictures module) --}}
            <section class="ns-section ns-gallery">
                <div class="container">
                    <div class="ns-section-title">
                        <h1>FROM OUR GALLERY</h1>
                        <p class="lead">Welcome you to enjoy the atmosphere. We promise you will feel good!</p>
                    </div>
                    <module type="pictures" template="skin-7"/>
                    <div class="text-center mt-5">
                        <a class="ns-btn" href="{{ site_url() }}gallery">MORE IMAGES</a>
                    </div>
                </div>
            </section>

            {{-- Our prices (legacy layouts price_lists/skin-8) --}}
            <section class="ns-section ns-pricing">
                <div class="container">
                    <div class="ns-pricing-title">
                        <h2>OUR PRICES</h2>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-xl-3 col-lg-6 col-md-8 col-12 mb-4">
                            <div class="ns-price-card basic">
                                <div class="ns-price-head">BASIC</div>
                                <div class="ns-price-body">
                                    <div class="ns-price-amount">USD 112</div>
                                    <div class="ns-price-per">&euro; EUR per month</div>
                                    <p>A hot station in a shared space</p>
                                    <p>Complimentary Barista level coffee appliances</p>
                                    <p>Complimentary Beers and Wine</p>
                                    <p>Use of the open Kitchen</p>
                                    <p>Access to events and members portal</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-6 col-md-8 col-12 mb-4">
                            <div class="ns-price-card standart">
                                <div class="ns-price-head">STANDART</div>
                                <div class="ns-price-body">
                                    <div class="ns-price-amount">USD 139</div>
                                    <div class="ns-price-per">&euro; EUR per month</div>
                                    <p>Use all locations in Bulgaria and roaming access to worldwide partners*</p>
                                    <p>Get a physical address (company registration)</p>
                                    <p>Professional printing appliances</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-6 col-md-8 col-12 mb-4">
                            <div class="ns-price-card premium">
                                <div class="ns-price-head">PREMIUM</div>
                                <div class="ns-price-body">
                                    <div class="ns-price-amount">USD 255</div>
                                    <div class="ns-price-per">&euro; EUR per month</div>
                                    <p>Personal Private Office</p>
                                    <p>Team Office for 5</p>
                                    <p>Working documentation Work</p>
                                    <p>Private meeting rooms option</p>
                                    <p>Our largest member has 160 seat office, we are always ready to scale with you.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- What more you get (legacy layouts features/skin-9) --}}
            <section class="ns-section">
                <div class="container">
                    <div class="ns-section-title">
                        <h2>WHAT MORE YOU GET</h2>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="ns-perk">
                                <span class="ns-perk-icon mw-micon-Clock-4"></span>
                                <div>
                                    <h4>Perks 24hr Access</h4>
                                    <p>Members have exclusive 24/7 access to all locations</p>
                                </div>
                            </div>
                            <div class="ns-perk">
                                <span class="ns-perk-icon mw-micon-People-onCloud"></span>
                                <div>
                                    <h4>Strong Community</h4>
                                    <p>We invest in our coworkers to build a strong community, partnerships and friendships</p>
                                </div>
                            </div>
                            <div class="ns-perk">
                                <span class="ns-perk-icon mw-micon-Car-3"></span>
                                <div>
                                    <h4>Parking Lots</h4>
                                    <p>Parking Available at Networking Rakovska for Members and their Guests. Other locations, have different parking solutions</p>
                                </div>
                            </div>
                            <div class="ns-perk">
                                <span class="ns-perk-icon mw-micon-Cinema"></span>
                                <div>
                                    <h4><b>Event Hall</b></h4>
                                    <p>High-tech conference and event halls</p>
                                </div>
                            </div>
                            <div class="ns-perk">
                                <span class="ns-perk-icon mw-micon-Dj"></span>
                                <div>
                                    <h4><b>Community Events</b></h4>
                                    <p>Frequent Happy Hours, wine tasting and cocktails and open/closed community events</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Work / Enjoy / Repeat (legacy layouts content/skin-41) --}}
            <section class="ns-wer">
                <div class="container-fluid px-0">
                    <div class="row g-0">
                        <div class="col-lg-7 ns-wer-media" style="background-image:url('{{ template_asset('img/work-enjoy-repeat.jpg') }}')"></div>
                        <div class="col-lg-5 ns-wer-copy">
                            <div>
                                <h2><b>WORK<br>ENJOY<br>REPEAT</b></h2>
                                <p>In the co-working space<br>know we how to do it. Join us!</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Contact (legacy layouts contacts/skin-15) --}}
            <section class="ns-contact">
                <div class="container-fluid px-0">
                    <div class="row g-0 text-center text-lg-start">
                        <div class="col-lg-5">
                            <div class="ns-contact-info">
                                <h2 class="my-4">Contact us:</h2>
                                <p>+12 345 6789</p>
                                <p><a href="mailto:email@yourwebsite.com">email@yourwebsite.com</a></p>
                                <p>www.yourwebsite.com</p>
                                <p class="mt-4">Sofia, Bulgaria</p>
                                <p>We love to place promotions on our social networks.</p>
                                <p>To follow them and know about them follow us.</p>
                                <div class="mt-4">
                                    <module type="social_links" template="skin-1"/>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7 overflow-hidden">
                            <module type="google_maps" class="w-100"/>
                        </div>
                    </div>
                </div>
            </section>

        </div>
    </main>

    <footer class="ns-footer">
        <div class="container-fluid">
            <div class="row text-md-start text-center">
                <div class="col-lg-5 col-12 mb-4">
                    <div class="edit" field="footer_about" rel="global">
                        <p class="fw-bold">Website Builder and CMS</p>
                        <small>This is a website builder and content management system of new generation.</small>
                    </div>
                    <div class="ns-footer-menu">
                        <module type="menu" name="footer_menu" template="simple"/>
                    </div>
                </div>
                <div class="col-lg-4 col-12 mb-4">
                    <div class="edit" field="footer_contact" rel="global">
                        <small>Phone</small>
                        <p class="mt-2">123-456-7890</p>
                        <small>Email</small>
                        <p class="mt-2"><a href="mailto:mail@yourcompany.com">mail@yourcompany.com</a></p>
                        <p class="mb-1 mt-2">Social</p>
                        <module type="social_links" template="skin-4"/>
                    </div>
                </div>
                <div class="col-lg-3 col-12 mb-4">
                    <div class="edit" field="footer_address" rel="global">
                        <small>California</small>
                        <p class="mt-2">21 Lebsack Harbor Apt. 276 Palo Alto, CA</p>
                        <small>New York</small>
                        <p class="mt-2">74 Howell Islands Suite 834 Rochester, NY</p>
                    </div>
                </div>
            </div>
            <div class="row ns-footer-bottom">
                <div class="col-sm-6 text-md-start text-center">
                    <small>&copy; All Rights Reserved.</small>
                </div>
                <div class="col-sm-6 text-md-end text-center">
                    <small>{!! powered_by_link() !!}</small>
                </div>
            </div>
        </div>
    </footer>

    <button id="to-top" type="button" aria-label="Back to top"><i class="mdi mdi-arrow-up mdi-18px"></i></button>

    <script>
        (function () {
            var toggle = document.querySelector('.ns-nav-toggle');
            var nav = document.getElementById('ns-mobile-nav');
            if (toggle && nav) {
                toggle.addEventListener('click', function () {
                    var open = nav.style.display === 'none' || nav.style.display === '';
                    nav.style.display = open ? 'flex' : 'none';
                    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                });
            }
            var top = document.getElementById('to-top');
            if (top) {
                top.addEventListener('click', function () {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
            }
        })();
    </script>

</body>
</html>
