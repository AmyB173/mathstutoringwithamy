<?php
/* Year 7 Accelerator: blue hero styled to match the social posts, then pared
   back to the homepage's simple rhythm: quiet trust line, the problem, one
   parent quote, what we do each week, how to join, and a blue closing CTA
   with the price.
   Page-only styles live in assets/css/year-7-accelerator.css.
   AMY: $startLine shows in the hero. Change it when the next block date is
   confirmed, e.g. 'Next block starts 8 January'. */
$startLine = 'Starting in January';

$sessionPrice = 35;
$blockMin     = 5;
$blockMax     = 8;
$waLink = 'https://wa.me/447470932888?text=Hi%20Amy%2C%20I%27d%20like%20to%20find%20out%20more%20about%20the%20Year%207%20Accelerator%20group';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-3F23DT2TY7"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag("js", new Date());
        gtag("config", "G-3F23DT2TY7");
    </script>

    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description"
        content="Year 7 Accelerator: a weekly online maths group for able Year 7s who are bored of repeating Year 6. Algebra early, real problem solving, maximum 5 students." />
    <title>Year 7 Accelerator | Maths for Able Year 7s | Maths Tutoring With Amy</title>

    <link rel="icon" type="image/png" href="/assets/images/favicon-accent-48.png">
    <link rel="canonical" href="https://www.mathstutoringwithamy.co.uk/year-7-accelerator" />
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://www.mathstutoringwithamy.co.uk/year-7-accelerator">
    <meta property="og:title" content="Year 7 Accelerator | Maths for Able Year 7s | Maths Tutoring With Amy">
    <meta property="og:description" content="A weekly online maths group for able Year 7s who are bored of repeating Year 6. Algebra early, real problem solving, maximum 5 students.">
    <meta property="og:image" content="https://www.mathstutoringwithamy.co.uk/assets/images/amy-office-professional-warm-1400.webp">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="./assets/css/style-new.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/css/style-new.css'); ?>" rel="stylesheet" />
    <link href="./assets/css/year-7-accelerator.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/css/year-7-accelerator.css'); ?>" rel="stylesheet" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />

    <!-- FontAwesome in the head so the icons do not flash in -->
    <script src="https://kit.fontawesome.com/9f7f10393d.js" crossorigin="anonymous"></script>

    <?php require_once __DIR__ . '/site-schema.php'; ?>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Course",
      "name": "Year 7 Accelerator: Algebra and Problem Solving",
      "description": "A weekly online small group for able Year 7 students, building algebraic fluency early and applying it to geometric and numerical problem solving.",
      "url": "https://www.mathstutoringwithamy.co.uk/year-7-accelerator",
      "educationalLevel": "Key Stage 3",
      "provider": <?php echo schema_json($schemaOrgRef); ?>,
      "offers": {
        "@type": "Offer",
        "price": "<?php echo $sessionPrice; ?>",
        "priceCurrency": "GBP",
        "availability": "https://schema.org/LimitedAvailability"
      },
      "hasCourseInstance": {
        "@type": "CourseInstance",
        "courseMode": "online",
        "courseWorkload": "PT55M",
        "maximumAttendeeCapacity": 5
      }
    }
    </script>
</head>

<body class="has-sticky-cta">
    <?php include 'navbar.php'; ?>

    <!-- 1. Hero: the deep blue of the social posts -->
    <section class="hero-section hero-blue y7-grid-on-blue" style="padding: 8rem 0 5rem;">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <p class="hero-kicker">Year 7 Maths Accelerator Group</p>
                    <h1 class="hero-title">Year 7 maths should not be boring</h1>
                    <hr class="title-rule">
                    <p class="hero-lead">A small online group for Year 7s who are ready for a bigger challenge. Algebra and fun problem solving to re-ignite their interest and develop strong mathematical skills.</p>
                    <p class="hero-facts mb-4"><strong>5 students</strong> &middot; online &middot; <strong>Thursdays 6pm</strong> &middot; <?php echo htmlspecialchars($startLine); ?></p>
                    <a href="#signup" class="btn-cta-white">Ask about a place</a>
                </div>
                <div class="col-lg-5 text-center">
                    <img src="./assets/images/amy-office-professional-warm-1400.webp" class="img-fluid photo-frame" alt="Amy, a qualified maths teacher and tutor" width="1400" height="1859" style="max-width: 400px;">
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Quiet trust line, as on the homepage -->
    <section class="trust-bar-quiet">
        <div class="container">
            <ul class="trust-bar-list">
                <li>Qualified teacher, QTS certified</li>
                <li>12 years teaching secondary maths</li>
                <li>Enhanced DBS</li>
                <li>5 students at most</li>
            </ul>
        </div>
    </section>

    <!-- 3. The problem -->
    <section class="section section-alt">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-7">
                    <h2 class="mb-4">Does Year 7 feel like Year 6 on repeat?</h2>
                    <p>I hear it a lot from children who are good at maths. They are relearning methods they already know, and <span class="highlight">they start to get bored and fed up in maths lessons</span>.</p>
                    <p class="mb-0">This is what inspired me to create this group. I want to offer students a place to come and get that enjoyment back again through interactive lessons that challenge them mathematically, in a fun and enjoyable way.</p>
                </div>
                <div class="col-lg-5">
                    <img src="./assets/images/pencil-workings.png" alt="A student's maths working on the shared online whiteboard used in lessons" class="img-fluid photo-frame" width="1018" height="910" loading="lazy">
                </div>
            </div>
        </div>
    </section>

    <!-- 4. One parent's words -->
    <section class="section section-white">
        <div class="container">
            <figure class="quote-band mb-0">
                <blockquote>&ldquo;My son was not happy about having a tutor at first, but <span class="highlight">he now looks forward to his lessons</span>. He always comes away from the lesson on a high.&rdquo;</blockquote>
                <figcaption class="testimonial-attribution">Emma, Year 8 Parent</figcaption>
            </figure>
        </div>
    </section>

    <!-- 5. What the lessons cover -->
    <section class="section section-alt">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-5 order-2 order-lg-1">
                    <img src="./assets/images/amy-red-jumper-writing-at-desk.png" alt="Amy working through a maths problem at her desk" class="img-fluid photo-frame" width="867" height="747" loading="lazy">
                </div>
                <div class="col-lg-7 order-1 order-lg-2 ps-lg-5">
                    <h2 class="mb-4">What we do each week</h2>
                    <p>We work on algebra (equations, expanding, factorising and rearranging) and multi-step problems they have to think hard about.</p>
                    <p>With five children at most, the group feels collaborative, and I can still see everyone's working live on the shared whiteboard.</p>
                    <p>After a term, they should be <span class="highlight">enjoying maths a little more</span> and feel excited by the extra challenge.</p>
                    <p class="mb-0">The skills they learn here will really put them in a good position to excel at GCSE when they get there.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Who it is for -->
    <section class="section section-white">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <h2 class="mb-4">Who is this for?</h2>
                    <p>The group is for Year 7s who <span class="highlight">did well at maths in primary</span>, are confident with it and are finding school a little easy.</p>
                    <p class="mb-0">They are often the one who finishes first, enjoys a puzzle and wants something harder.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. How to join -->
    <section class="section section-alt">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <h2 class="mb-4">How to join</h2>
                    <p><span class="highlight">Message me using the button below and tell me a little about your child.</span> We will have a quick chat, and I will tell you honestly whether the group suits them.</p>
                    <p><strong>The cost is &pound;<?php echo $sessionPrice; ?> per 55-minute lesson, billed per half term.</strong></p>
                    <p class="mb-0">Lessons are at 6pm on Thursdays. Your child can join part way through a half term and pay pro-rata, and if they miss a lesson, they get the recording.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. Sign-up: blue closing band, mirrors the hero -->
    <section id="signup" class="section hero-blue">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7 text-center">
                    <h2 class="y7-h2 mb-4">Ask about a place</h2>

                    <a href="<?php echo $waLink; ?>" target="_blank" rel="noopener" class="btn-cta-white btn-whatsapp-green">
                        <i class="fab fa-whatsapp" style="font-size: 1.25rem;"></i>
                        Message me on WhatsApp
                    </a>
                    <p class="mt-3 mb-0">Or email me on <a href="mailto:amy@mathstutoringwithamy.co.uk" class="link-on-blue">amy@mathstutoringwithamy.co.uk</a> or <a href="/contact" class="link-on-blue">book a free video call</a></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Mobile Sticky CTA -->
    <div class="mobile-sticky-cta">
        <a href="#signup" class="btn btn-cta-pro w-100 btn-lg">Ask about a place</a>
    </div>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });

        // Record WhatsApp clicks in GA4
        document.querySelectorAll('a[href*="wa.me"]').forEach(function(link) {
            link.addEventListener('click', function() {
                if (typeof gtag === 'function') {
                    gtag('event', 'whatsapp_click', {
                        link_location: link.closest('section') ? link.closest('section').className : 'unknown'
                    });
                }
            });
        });
    </script>

</body>

</html>
