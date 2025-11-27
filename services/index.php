<?php
// /services/index.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Services – Machinery ReHub SG</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="/css/timeline.css">

</head>
<body class="subpage-body">

<!-- NAVBAR -->
<?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/navbar.php'; ?>


<main class="subpage-main">

    <!-- HERO -->
    <section class="section">
        <div class="container">
            <div class="row gy-4 align-items-center">

                <div class="col-lg-7 fade-in-up">
                    <p class="section-label mb-2">Services</p>
                    <h1 class="section-title mb-3">What we do at Machinery ReHub SG</h1>

                    <p class="small text-muted mb-3">
                        Machinery ReHub SG connects industrial plants, asset owners and finance teams with the right used
                        equipment across food, beverage, packaging, plastics and CNC markets. We combine acquisition,
                        remarketing and relocation into one structured workflow.
                    </p>

                    <p class="small text-muted mb-3">
                        You get one point of contact, transparent communication and a predictable process — without the
                        typical friction of the used machinery market.
                    </p>
                </div>

                <div class="col-lg-5 fade-in-up">
                    <div class="mh-card h-100">
                        <?php include __DIR__ . '/../includes/section-placeholder.php'; ?>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- CORE SERVICE BLOCKS -->
    <section class="section">
        <div class="container">
            <div class="row gy-4">

                <div class="col-lg-4 fade-in-up">
                    <div class="mh-card h-100">
                        <div class="mh-chip-soft mb-2">
                            <i class="bi bi-search"></i> Acquisition of used machines
                        </div>
                        <h2 class="h6 mb-2">Buy-side sourcing</h2>
                        <p class="small text-muted mb-3">
                            We map your process requirements, footprint, capacity and technical constraints. Then we
                            match your requirements with machines available in our network or coming soon.
                        </p>
                        <ul class="small text-muted ps-3 mb-0">
                            <li>Technical requirement analysis</li>
                            <li>Global machinery search</li>
                            <li>Short-list of compatible machines</li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-4 fade-in-up">
                    <div class="mh-card h-100">
                        <div class="mh-chip-soft mb-2">
                            <i class="bi bi-arrow-left-right"></i> Remarketing & disposal
                        </div>
                        <h2 class="h6 mb-2">Sell-side projects</h2>
                        <p class="small text-muted mb-3">
                            We handle surplus, idle or decommissioned assets through structured remarketing or direct
                            acquisition — depending on your project timeline.
                        </p>
                        <ul class="small text-muted ps-3 mb-0">
                            <li>Valuation and pricing strategy</li>
                            <li>Targeted promotion to serious buyers</li>
                            <li>Negotiation and documentation</li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-4 fade-in-up">
                    <div class="mh-card h-100">
                        <div class="mh-chip-soft mb-2">
                            <i class="bi bi-boxes"></i> Line relocations
                        </div>
                        <h2 class="h6 mb-2">Technical & logistics coordination</h2>
                        <p class="small text-muted mb-3">
                            We coordinate dismantling, packing, transport and reinstallation with specialized partners.
                        </p>
                        <ul class="small text-muted ps-3 mb-0">
                            <li>Scope definition</li>
                            <li>Partner selection</li>
                            <li>Timeline and execution supervision</li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- HOW TO SELL -->
    <section class="section">
        <div class="container">

            <p class="section-label mb-2 fade-in-up">Sell-side workflow</p>
            <h2 class="section-title mb-4 fade-in-up">How to sell your used machine with Machinery ReHub</h2>

            <div class="mh-steps-timeline mh-steps-timeline-sell">
                <div class="row gy-4">

                    <!-- STEP 1 -->
                    <div class="col-lg-3 col-md-6 fade-in-up">
                        <div class="mh-card mh-step-card h-100">
                            <div class="mh-step-header">
                                <div class="mh-step-icon mh-step-icon-sell">
                                    <i class="bi bi-clipboard-check"></i>
                                </div>
                                <span class="badge rounded-pill bg-primary-subtle text-primary">Step 01</span>
                            </div>
                            <h3 class="h6 mt-2 mb-2">Contact & evaluation</h3>
                            <p class="small text-muted mb-0">
                                You send details, photos and basic technical info. We assess condition and market value,
                                then provide a realistic selling strategy.
                            </p>
                        </div>
                    </div>

                    <!-- STEP 2 -->
                    <div class="col-lg-3 col-md-6 fade-in-up">
                        <div class="mh-card mh-step-card h-100">
                            <div class="mh-step-header">
                                <div class="mh-step-icon mh-step-icon-sell">
                                    <i class="bi bi-megaphone"></i>
                                </div>
                                <span class="badge rounded-pill bg-primary-subtle text-primary">Step 02</span>
                            </div>
                            <h3 class="h6 mt-2 mb-2">Targeted promotion</h3>
                            <p class="small text-muted mb-0">
                                We contact qualified buyers, promote the machine through our channels and conduct direct
                                outreach to match your asset with active demand.
                            </p>
                        </div>
                    </div>

                    <!-- STEP 3 -->
                    <div class="col-lg-3 col-md-6 fade-in-up">
                        <div class="mh-card mh-step-card h-100">
                            <div class="mh-step-header">
                                <div class="mh-step-icon mh-step-icon-sell">
                                    <i class="bi bi-person-check"></i>
                                </div>
                                <span class="badge rounded-pill bg-primary-subtle text-primary">Step 03</span>
                            </div>
                            <h3 class="h6 mt-2 mb-2">Buyer filtering & inspections</h3>
                            <p class="small text-muted mb-0">
                                Only serious buyers are introduced. We coordinate on-site visits or tele-inspections with
                                proper pre-visit agreements.
                            </p>
                        </div>
                    </div>

                    <!-- STEP 4 -->
                    <div class="col-lg-3 col-md-6 fade-in-up">
                        <div class="mh-card mh-step-card h-100">
                            <div class="mh-step-header">
                                <div class="mh-step-icon mh-step-icon-sell">
                                    <i class="bi bi-shield-lock"></i>
                                </div>
                                <span class="badge rounded-pill bg-primary-subtle text-primary">Step 04</span>
                            </div>
                            <h3 class="h6 mt-2 mb-2">Negotiation & secure transaction</h3>
                            <p class="small text-muted mb-0">
                                We handle negotiations, draft contracts and ensure funds are secured before dismantling and
                                loading.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- HOW TO BUY -->
    <section class="section">
        <div class="container">

            <p class="section-label mb-2 fade-in-up">Buy-side workflow</p>
            <h2 class="section-title mb-4 fade-in-up">How to buy our used machines with Machinery ReHub</h2>

            <div class="mh-steps-timeline mh-steps-timeline-buy">
                <div class="row gy-4">

                    <!-- STEP 1 -->
                    <div class="col-lg-3 col-md-6 fade-in-up">
                        <div class="mh-card mh-step-card h-100">
                            <div class="mh-step-header">
                                <div class="mh-step-icon mh-step-icon-buy">
                                    <i class="bi bi-chat-dots"></i>
                                </div>
                                <span class="badge rounded-pill bg-info-subtle text-info">Step 01</span>
                            </div>
                            <h3 class="h6 mt-2 mb-2">Tell us what you need</h3>
                            <p class="small text-muted mb-0">
                                You describe your production requirements. We prepare a tailored set of machine options
                                matching process, layout and budget.
                            </p>
                        </div>
                    </div>

                    <!-- STEP 2 -->
                    <div class="col-lg-3 col-md-6 fade-in-up">
                        <div class="mh-card mh-step-card h-100">
                            <div class="mh-step-header">
                                <div class="mh-step-icon mh-step-icon-buy">
                                    <i class="bi bi-eye"></i>
                                </div>
                                <span class="badge rounded-pill bg-info-subtle text-info">Step 02</span>
                            </div>
                            <h3 class="h6 mt-2 mb-2">Inspection visit</h3>
                            <p class="small text-muted mb-0">
                                We arrange a factory inspection or live video review. A team member accompanies you and
                                handles logistics.
                            </p>
                        </div>
                    </div>

                    <!-- STEP 3 -->
                    <div class="col-lg-3 col-md-6 fade-in-up">
                        <div class="mh-card mh-step-card h-100">
                            <div class="mh-step-header">
                                <div class="mh-step-icon mh-step-icon-buy">
                                    <i class="bi bi-file-earmark-check"></i>
                                </div>
                                <span class="badge rounded-pill bg-info-subtle text-info">Step 03</span>
                            </div>
                            <h3 class="h6 mt-2 mb-2">Negotiation & contract</h3>
                            <p class="small text-muted mb-0">
                                Once you’re ready, we prepare a purchase agreement. You reserve the machine with a deposit.
                            </p>
                        </div>
                    </div>

                    <!-- STEP 4 -->
                    <div class="col-lg-3 col-md-6 fade-in-up">
                        <div class="mh-card mh-step-card h-100">
                            <div class="mh-step-header">
                                <div class="mh-step-icon mh-step-icon-buy">
                                    <i class="bi bi-truck"></i>
                                </div>
                                <span class="badge rounded-pill bg-info-subtle text-info">Step 04</span>
                            </div>
                            <h3 class="h6 mt-2 mb-2">We handle logistics</h3>
                            <p class="small text-muted mb-0">
                                We coordinate dismantling, packing, export procedures and supervise loading on site.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>

    <!-- CTA -->
    <section class="section section-last">
        <div class="container">
            <div class="mh-card fade-in-up">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-8">
                        <p class="section-label mb-2">Next step</p>
                        <h2 class="h5 mb-2">Tell us about your project</h2>
                        <p class="small text-muted mb-0">
                            Whether you're buying or selling, send a short brief and we’ll provide realistic options and timelines.
                        </p>
                    </div>
                    <div class="col-lg-4 d-flex justify-content-lg-end">
                        <a href="/contact/" class="btn mh-btn-primary">
                            Contact our team <i class="bi bi-arrow-right-short"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

<!-- FOOTER -->
<footer class="mh-footer">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small text-muted">
        <div>© <span id="year"></span> Machinery ReHub SG. All rights reserved.</div>
        <div class="text-end">
            <div>Industrial equipment trading & remarketing</div>
            <div>Machinery ReHub by I T I C</div>
        </div>
    </div>
</footer>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/js/main.js"></script>

</body>
</html>
