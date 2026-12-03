<?php
/* Year 7 Accelerator, REDESIGN DRAFT (v2). Not linked from anywhere and set to
   noindex, so it can be compared side by side with year-7-accelerator.php.
   To keep it: copy this file over year-7-accelerator.php, switch the stylesheet
   link to year-7-accelerator-v2.css, remove the noindex line, and delete v1's CSS.
   To revert: delete this file and assets/css/year-7-accelerator-v2.css.

   Built from Amy's wireframe (December 2026). The idea is that the eye always
   knows where to go next:
   1. One narrow column, top to bottom. Nothing sits beside anything else, except
      the before/after pair, so there is only ever one thing to look at.
   2. Every section opens with a small numbered label, then a heading, then one
      large photograph or one short block of text. Photos do the work, not prose.
   3. Deep blue only at the top and bottom. One quote on squared paper between.

   AMY: $startLine shows under the hero button. Change it when the next block
   date is confirmed, e.g. 'Next block starts 8 January'. */
$startLine = 'Starting in January';

$sessionPrice = 35;
$blockMin     = 5;
$blockMax     = 8;
$waLink = 'https://wa.me/447470932888?text=Hi%20Amy%2C%20I%27d%20like%20to%20find%20out%20more%20about%20the%20Year%207%20Accelerator%20group';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />
    <title>Year 7 Accelerator (redesign draft) | Maths Tutoring With Amy</title>

    <link rel="icon" type="image/png" href="/assets/images/favicon-accent-48.png">
    <link rel="canonical" href="https://www.mathstutoringwithamy.co.uk/year-7-accelerator" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="./assets/css/style-new.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/css/style-new.css'); ?>" rel="stylesheet" />
    <link href="./assets/css/year-7-accelerator-v2.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/css/year-7-accelerator-v2.css'); ?>" rel="stylesheet" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />

    <script src="https://kit.fontawesome.com/9f7f10393d.js" crossorigin="anonymous"></script>
</head>

<body class="has-sticky-cta">
    <?php include 'navbar.php'; ?>

    <!-- Hero: deep blue, headline, large photo, one button -->
    <section class="v2-hero">
        <div class="v2-col">
            <p class="v2-kicker">Year 7 Maths Accelerator Group</p>
            <h1 class="v2-title">Year 7 maths should not be boring</h1>
            <p class="v2-lead">A small online group for curious Year 7s who are ready for a bigger challenge.</p>
            <img src="./assets/images/amy-office-professional-warm-1400.webp" class="v2-photo v2-hero-photo" alt="Amy, a qualified maths teacher and tutor" width="1400" height="1859">
            <a href="#signup" class="v2-btn-white">Find out about the group</a>
            <p class="v2-facts">5 children &middot; 55 minutes &middot; Thursdays 6pm, online &middot; <?php echo htmlspecialchars($startLine); ?></p>
        </div>
    </section>

    <!-- 01 The problem -->
    <section class="v2-section">
        <div class="v2-col">
            <p class="v2-label"><span>01</span> The problem</p>
            <h2 class="v2-h2">Does Year 7 feel like Year 6 on repeat?</h2>
            <p>I hear it a lot from children who are great at maths. They are relearning how to add and subtract, practising methods they already know, and they are a little fed up. Some start to wonder whether they like maths after all.</p>
            <p class="v2-pull">For some, this is where the enthusiasm dies.</p>
            <img src="./assets/images/pencil-workings.png" class="v2-photo" alt="A student's maths working on the shared online whiteboard used in lessons" width="1018" height="910" loading="lazy">
        </div>
    </section>

    <!-- 02 The change -->
    <section class="v2-section v2-section-rule">
        <div class="v2-col">
            <p class="v2-label"><span>02</span> The change</p>
            <h2 class="v2-h2">From bored to challenged</h2>
            <p class="v2-intro">We start algebra and problem solving early. Not to race ahead of school, but to give them something to get their teeth into.</p>
            <div class="v2-change">
                <div class="v2-before">
                    <p class="v2-change-label">Now</p>
                    <ul>
                        <li>Repeating familiar work</li>
                        <li>Starting to say maths is boring</li>
                        <li>Finishing first and waiting</li>
                    </ul>
                </div>
                <div class="v2-after">
                    <p class="v2-change-label">After a term</p>
                    <ul>
                        <li>Tackling problems they have to think hard about</li>
                        <li>Confident with algebra before school starts it</li>
                        <li>Looking forward to Thursday evenings</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- 03 The lessons -->
    <section class="v2-section v2-section-rule">
        <div class="v2-col">
            <p class="v2-label"><span>03</span> The lessons</p>
            <h2 class="v2-h2">What your child will actually do</h2>
            <img src="./assets/images/amy-working.jpg" class="v2-photo" alt="Amy teaching an online lesson at her laptop" width="3380" height="2653" loading="lazy">
            <dl class="v2-list">
                <dt>Algebra, early</dt>
                <dd>Equations, expanding, factorising and rearranging, so GCSE feels familiar when it arrives.</dd>
                <dt>Problems worth thinking about</dt>
                <dd>Multi-step problems they have to work at, not more of the same methods.</dd>
                <dt>Five children who like maths</dt>
                <dd>Enough to bounce ideas around, few enough that I see everyone&rsquo;s working.</dd>
                <dt>Live, on a shared whiteboard</dt>
                <dd>I watch their working as they write it, so I can see exactly how they think.</dd>
            </dl>
        </div>
    </section>

    <!-- 04 Parents: one quote, on squared paper -->
    <section class="v2-paper">
        <div class="v2-col">
            <p class="v2-label"><span>04</span> What parents say</p>
            <figure class="v2-quote">
                <blockquote>&ldquo;My son was not happy about having a tutor at first, but he now looks forward to his lessons. He always comes away from the lesson on a high.&rdquo;</blockquote>
                <figcaption>Emma, Year 8 Parent</figcaption>
            </figure>
            <figure class="v2-quote v2-quote-small">
                <blockquote>&ldquo;Amy has even helped ignite a love for maths, something our daughter never had before.&rdquo;</blockquote>
                <figcaption>Sian, Parent</figcaption>
            </figure>
        </div>
    </section>

    <!-- 05 How it works -->
    <section class="v2-section">
        <div class="v2-col">
            <p class="v2-label"><span>05</span> How it works</p>
            <h2 class="v2-h2">From first message to first lesson</h2>
            <ol class="v2-steps">
                <li><strong>Message me.</strong> Tell me a little about your child on WhatsApp, or book a video call if you prefer.</li>
                <li><strong>We have a quick chat.</strong> I ask where they are with maths and tell you honestly whether the group suits them.</li>
                <li><strong>They join on Thursday.</strong> 55 minutes at 6pm, online. Join part way through a half term and pay pro-rata.</li>
            </ol>
            <p class="v2-price-line">&pound;<?php echo $sessionPrice; ?> per 55-minute lesson, billed per half term (&pound;<?php echo $sessionPrice * $blockMin; ?> to &pound;<?php echo $sessionPrice * $blockMax; ?>). If your child misses a lesson, they get the recording.</p>
        </div>
    </section>

    <!-- Close: deep blue, one action -->
    <section id="signup" class="v2-close">
        <div class="v2-col text-center">
            <h2 class="v2-close-title">Give your child something to get excited about in maths</h2>
            <p class="v2-reassure">Only 5 places, so the group stays small.</p>
            <a href="<?php echo $waLink; ?>" target="_blank" rel="noopener" class="v2-btn-white">
                <i class="fab fa-whatsapp" style="font-size: 1.25rem;" aria-hidden="true"></i>
                Ask about a place on WhatsApp
            </a>
            <p class="mt-3 mb-0"><a href="/contact" class="v2-link-on-blue">Or book a free video call instead</a></p>
        </div>
    </section>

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
    </script>
</body>

</html>
