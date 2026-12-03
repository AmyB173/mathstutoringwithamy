<?php require_once 'prices.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-3F23DT2TY7"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag("js", new Date());
        gtag("config", "G-3F23DT2TY7");
    </script>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online GCSE Maths Tutor | AQA, Edexcel, OCR &amp; WJEC | Maths Tutoring with Amy</title>
    <meta name="description" content="Expert GCSE Maths tutoring for Foundation and Higher tiers. Supporting AQA, Edexcel, OCR, and WJEC boards. Build confidence and improve grades with 12 years of teaching experience.">
    <link rel="canonical" href="https://www.mathstutoringwithamy.co.uk/gcse" />
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://www.mathstutoringwithamy.co.uk/gcse">
    <meta property="og:title" content="Online GCSE Maths Tutor | AQA, Edexcel, OCR &amp; WJEC | Maths Tutoring with Amy">
    <meta property="og:description" content="Expert GCSE Maths tutoring for Foundation and Higher tiers. Supporting AQA, Edexcel, OCR, and WJEC boards. Build confidence and improve grades with 12 years of teaching experience.">
    <meta property="og:image" content="https://www.mathstutoringwithamy.co.uk/assets/images/amy-crossed-arms.jpg">

    <link rel="icon" type="image/png" href="/assets/images/favicon-accent-48.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style-new.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/css/style-new.css'); ?>">
    <script src="https://kit.fontawesome.com/9f7f10393d.js" crossorigin="anonymous"></script>

    <?php require_once __DIR__ . '/site-schema.php'; ?>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Course",
      "name": "Online GCSE Maths Tutoring",
      "description": "Expert GCSE Maths tutoring for Foundation and Higher tiers. Supporting AQA, Edexcel, OCR, and WJEC boards.",
      "provider": <?php echo schema_json($schemaOrgRef); ?>,
      "educationalLevel": "GCSE",
      "hasCourseInstance": {
        "@type": "CourseInstance",
        "courseMode": "online",
        "instructor": <?php echo schema_json($schemaAmyRef); ?>
      }
    }
    </script>
</head>

<body>
    <?php include 'navbar.php'; ?>

    <!-- ================================================ 1. HERO -->
    <section class="hero-section" style="padding: 8rem 0 5rem;">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <h1 class="mb-4">Online GCSE Maths Tutoring</h1>
                    <p>Whether your child is chasing top grades or just needs to pass to get to the course they want, I use 12 years of teaching experience to build their skills, grow their confidence, and help them see what they're actually capable of.</p>
                    <p>GCSE maths is stressful, whatever grade your child is aiming for, so I put as much energy into building confidence as I do into building maths skills. Not with empty reassurance, but by showing them the skills they already have and probably aren't giving themselves credit for.</p>
                    <p class="mb-4"><a href="#one-to-one">One to one</a> and <a href="#groups">small group</a> tutoring available.</p>
                    <a href="/contact" class="btn-cta-pro">Enquire now</a>
                </div>

                <div class="col-lg-6">
                    <img src="./assets/images/amy-crossed-arms.jpg" class="img-fluid photo-frame"
                         alt="Amy, online GCSE Maths tutor with 12 years of teaching experience" width="1400" height="1474">
                    <p class="photo-caption">Amy, qualified maths teacher, 12 years of experience.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ================================================ 2. REVIEW HIGHLIGHT
         Tinted like the hero on purpose, so the two read as one region. -->
    <section class="section section-alt" style="padding-top: 0;">
        <div class="container">
            <figure class="quote-band">
                <blockquote>"Amy has developed a real friendship with our daughter, allowing her to be open about her difficulties and progress quicker than we thought possible."</blockquote>
                <figcaption class="testimonial-attribution">Nancy, GCSE Parent, Grade 4 to Grade 6</figcaption>
            </figure>
        </div>
    </section>

    <!-- ================================================ 3. ONE TO ONE -->
    <section id="one-to-one" class="section" style="background: white;">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 order-lg-2">
                    <img src="./assets/images/amy-red-jumper-writing-at-desk.png" class="img-fluid photo-frame"
                         alt="Amy at her desk, writing out a maths lesson plan"
                         width="867" height="747" loading="lazy">
                </div>

                <div class="col-lg-6 order-lg-1">
                    <h2 class="mb-4">One to one GCSE tutoring</h2>
                    <p>One to one lessons are taught by me or by one of the GCSE tutors on my team, who are all experienced teachers.</p>
                    <p>Each lesson is planned around what your child needs that week, and there is homework with feedback, so no learning is lost between sessions.</p>

                    <p class="price-line">&pound;<?php echo $prices['gcse_solo']; ?> <span>per lesson</span></p>

                    <ul class="plain-list mt-4 mb-0">
                        <li>Foundation and Higher tiers</li>
                        <li>AQA, Edexcel, OCR and WJEC</li>
                        <li>Weekly homework with personalised feedback</li>
                        <li>55-minute lessons, live online</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- ================================================ 4. SMALL GROUPS -->
    <section id="groups" class="section section-alt">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <img src="./assets/images/pencil-workings.png" class="img-fluid photo-frame"
                         alt="GCSE Maths session on the shared interactive whiteboard"
                         width="1018" height="910" loading="lazy">
                    <p class="photo-caption">Sessions take place on Pencil Spaces, a shared interactive digital classroom.</p>
                </div>

                <div class="col-lg-6">
                    <h2 class="mb-4">Small group GCSE tutoring</h2>
                    <p>Foundation groups are for students who need to pass and deserve to. We work through core topics systematically, and every small win gets noticed and built upon.</p>
                    <p>Higher groups are for students aiming for a 7 and above, with a focus on problem-solving and the trickier algebra topics.</p>

                    <p class="price-line">&pound;<?php echo $prices['gcse_group']; ?> <span>per session</span></p>

                    <ul class="plain-list mt-4 mb-4">
                        <li>Foundation (Grades 1 to 5) or Higher (Grades 6 to 9)</li>
                        <li>Maximum 5 students</li>
                        <li>55-minute lessons, live online</li>
                    </ul>

                    <a href="/gcse-foundation-group" class="btn-cta-pro">Find out more about the Foundation group</a>
                </div>
            </div>
        </div>
    </section>

    <!-- ================================================ 5. REVIEWS
         Two square screenshots side by side, the short Google strip under
         them, so the shapes sit together instead of stacking at full width. -->
    <section class="section" style="background: white;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <h2 class="mb-5">What GCSE families say</h2>
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <img src="./assets/images/testimonials/fb-review-sq.png" alt="5-star Facebook review from a GCSE Foundation Maths parent praising Amy's ability to build her child's confidence and understanding" class="img-fluid photo-frame" width="842" height="764" loading="lazy" />
                        </div>
                        <div class="col-md-6">
                            <img src="./assets/images/testimonials/fb-review-jm.png" alt="5-star Facebook review from a GCSE Higher Maths parent praising Amy's online tutoring and the progress their child made" class="img-fluid photo-frame" width="827" height="708" loading="lazy" />
                        </div>
                    </div>
                    <img src="./assets/images/testimonials/google-review-sp.png" alt="5-star Google review from Shayne Parker recommending Amy for GCSE and home-schooled tutoring" class="img-fluid photo-frame mb-3" width="805" height="198" loading="lazy" />
                    <p class="google-reviews-line"><a href="https://share.google/PiqQQ8HetL8ChASgP" target="_blank" rel="noopener">More five-star reviews on Google</a></p>
                </div>
            </div>
        </div>
    </section>

    <!-- ================================================ 6. CONTACT -->
    <section id="contact-gcse" class="section section-alt">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7 text-center">
                    <h2 class="mb-3">Not sure which option is right?</h2>
                    <p class="mb-4">Drop me a message with a bit about where your child is at: their exam board, their current grade and what is feeling hard. I'll come back to you with honest advice on the best support for them.</p>
                    <a href="/contact" class="btn-cta-pro">Get in touch</a>
                    <p class="mt-4 mb-1">
                        <a href="https://wa.me/447470932888?text=Hi%20Amy%2C%20I'm%20interested%20in%20GCSE%20tutoring" class="quiet-link" target="_blank" rel="noopener">Or send me a WhatsApp message</a>
                    </p>
                    <p class="mb-0"><a href="mailto:contact@mathstutoringwithamy.co.uk" class="quiet-link">Or email contact@mathstutoringwithamy.co.uk</a></p>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
