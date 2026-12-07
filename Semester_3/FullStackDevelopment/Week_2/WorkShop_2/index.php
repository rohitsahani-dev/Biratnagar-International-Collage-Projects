<?php
require_once __DIR__ . '/functions.php';

// All study resources are stored here. Add or edit items in this array.
$featuredCourses = [
    [
        'id' => 'math-formula-guide',
        'title' => 'Mathematics Formula Guide',
        'description' => 'A complete reference of single-variable and multivariable calculus identities, Taylor series expansions, trigonometric limits, and integration rules.',
        'image' => 'resource_mathematics_guide',
        'alt' => 'Open calculus notebook displaying integration curves and geometric area diagrams beside a fountain pen and brass compass',
        'category' => [
            'Name' => 'Mathematics',
            'Level' => 'Beginner',
            'Length' => 3
        ],
        'format' => 'PDF',
        'readTime' => '18 min read',
        'saved' => true
    ],
    [
        'id' => 'intro-to-programming',
        'title' => 'Introduction to Programming',
        'description' => 'Learn core computational thinking, control flow, recursion, modular abstraction, and step-by-step debugging strategies with interactive examples.',
        'image' => 'resource_programming_intro',
        'alt' => 'Laptop displaying structured programming code and flowcharts on a wooden study desk beside handwritten logic notes',
        'category' => [
            'Name' => 'Computer Science',
            'Level' => 'Beginner',
            'Length' => 4
        ],
        'format' => 'Tutorial',
        'readTime' => '25 min read',
        'saved' => false
    ],
    [
        'id' => 'fundamentals-of-physics',
        'title' => 'Fundamentals of Physics',
        'description' => 'Annotated lecture notes covering Newtonian kinematics, conservation of energy and momentum, harmonic oscillators, and Snell’s law of wave refraction.',
        'image' => 'resource_physics_fundamentals',
        'alt' => 'Optical glass prism refracting sunlight over a physics notebook with orbital mechanics and wave refraction diagrams',
        'category' => [
            'Name' => 'Science',
            'Level' => 'Beginner',
            'Length' => 4
        ],
        'format' => 'Notes',
        'readTime' => '22 min read',
        'saved' => false
    ],
    [
        'id' => 'english-writing-essentials',
        'title' => 'English Writing Essentials',
        'description' => 'A practical handbook on crafting clear thesis statements, structuring evidence-backed paragraphs, integrating primary sources, and revising prose.',
        'image' => 'resource_english_writing',
        'alt' => 'Classic clothbound literature volumes stacked beside an open manuscript journal and fountain pen on linen paper',
        'category' => [
            'Name' => 'Literature & Language',
            'Level' => 'Beginner',
            'Length' => 2
        ],
        'format' => 'Guide',
        'readTime' => '15 min read',
        'saved' => false
    ],
    [
        'id' => 'linear-algebra-notes',
        'title' => 'Linear Algebra & Matrix Transformations',
        'description' => 'Visual intuition for basis transformations, determinants, null spaces, eigenvalues, and eigenvectors with worked 2D and 3D geometric projections.',
        'image' => 'svg-linear-algebra',
        'alt' => 'A simple vector diagram showing two directions and an eigenvector formula',
        'category' => [
            'Name' => 'Mathematics',
            'Level' => 'Intermediate',
            'Length' => 5
        ],
        'format' => 'Notes',
        'readTime' => '20 min read',
        'saved' => false
    ],
    [
        'id' => 'data-structures-guide',
        'title' => 'Data Structures & Asymptotic Analysis',
        'description' => 'Compare time and space trade-offs across dynamic arrays, linked lists, balanced binary search trees, priority heaps, and graph traversal algorithms.',
        'image' => 'svg-data-structures',
        'alt' => 'A simple tree diagram representing data structures and graph connections',
        'category' => [
            'Name' => 'Computer Science',
            'Level' => 'Intermediate',
            'Length' => 6
        ],
        'format' => 'Guide',
        'readTime' => '24 min read',
        'saved' => false
    ]
];

// These function calls create the extra Week 2 workshop sections.
$beginnerCourses = getCoursesByLevel($featuredCourses, 'Beginner');
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>LearnSpace — Student Learning Resource Platform</title>
    <meta
      name="description"
      content="Learn smarter. Grow further. Explore curated study materials, lecture notes, interactive tutorials, video and audio lessons, and academic study strategies on LearnSpace."
    />
    <meta property="og:title" content="LearnSpace — Student Learning Resource Platform" />
    <meta
      property="og:description"
      content="Learn smarter. Grow further. A modern editorial educational platform for students to explore study materials, curated notes, video and audio lessons, and academic study tips."
    />
    <meta property="og:type" content="website" />
    <meta name="twitter:card" content="summary_large_image" />

    <!-- Google Fonts: Plus Jakarta Sans, DM Sans, Fraunces, and IBM Plex Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;0,9..144,700;1,9..144,400;1,9..144,600&family=IBM+Plex+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap"
      rel="stylesheet"
    />

    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <a href="#main-content" class="skip-link">Skip to main content</a>

    <!-- Reading Depth Progress Bar -->
    <div class="scroll-progress-track" aria-hidden="true">
      <div class="scroll-progress-bar" id="scroll-progress-bar"></div>
    </div>

    <!-- =====================================================================
         3. HEADER & NAVIGATION (Strict 3-Zone Top Bar Contract + CSS Mobile Nav)
         ===================================================================== -->
    <header class="site-header" id="top">
      <div class="container header-inner">
        <!-- Zone 1: Single-line Brand Wordmark -->
        <a href="#home" class="brand-wordmark" aria-label="LearnSpace Home">
          LearnSpace
        </a>

        <!-- CSS-only responsive mobile toggle checkbox -->
        <input
          type="checkbox"
          id="nav-toggle"
          class="nav-toggle-input"
          aria-label="Toggle navigation menu"
        />
        <label for="nav-toggle" class="nav-toggle-label" aria-hidden="true">
          <span class="hamburger-line"></span>
          <span class="hamburger-line"></span>
          <span class="hamburger-line"></span>
        </label>

        <!-- Zone 2: 5 concise single-line navigation links -->
        <nav class="primary-nav" aria-label="Primary Navigation">
          <ul class="nav-list">
            <li><a href="#home" class="nav-link active">Home</a></li>
            <li><a href="#categories" class="nav-link">Categories</a></li>
            <li><a href="#resources" class="nav-link">Study Resources</a></li>
            <li><a href="#media-library" class="nav-link">Media Library</a></li>
            <li><a href="#study-tips" class="nav-link">Study Tips</a></li>
            <li class="nav-mobile-cta">
              <a href="#resources" class="btn btn-primary btn-sm">Explore Resources</a>
            </li>
          </ul>
        </nav>

        <!-- Zone 3: 1 Primary Action -->
        <div class="header-action">
          <a href="#resources" class="btn btn-primary btn-header">
            Explore Resources
          </a>
        </div>
      </div>
    </header>

    <!-- =====================================================================
         MAIN CONTENT WRAPPER
         ===================================================================== -->
    <main id="main-content">
      <!-- ===================================================================
           4. HERO SECTION — Architectural Editorial Monograph Split
           =================================================================== -->
      <section class="hero-section" id="home" aria-labelledby="hero-heading">
        <div class="container">
          <!-- Editorial Folio Strip -->
          <div class="editorial-folio-bar" aria-label="Issue edition metadata">
            <span>EDITION 01 · OPEN ACADEMIC ATELIER</span>
            <span class="folio-divider" aria-hidden="true">/</span>
            <span>CURATED STUDY COMPENDIUM &amp; SEMINAR ARCHIVE</span>
            <span class="folio-right">
              <span class="live-status-dot" aria-hidden="true"></span>
              READING ROOM · LIVE TELEMETRY
            </span>
          </div>

          <div class="hero-grid">
            <div class="hero-copy">
              <p class="eyebrow-kicker">YOUR KNOWLEDGE JOURNEY STARTS HERE</p>
              <h1 id="hero-heading" class="hero-title">
                Learn smarter.
                <span class="hero-title-accent">
                  Grow further.
                  <svg class="accent-underline-svg" viewBox="0 0 280 14" fill="none" aria-hidden="true">
                    <path
                      d="M3 10.5C72 3.5 184 2.5 277 9.5"
                      stroke="#F2A65A"
                      stroke-width="4"
                      stroke-linecap="round"
                    />
                  </svg>
                </span>
              </h1>
              <p class="hero-lead">
                An open academic library and structured study companion built for curious students. Explore peer-reviewed formula compendiums, foundational programming guides, seminar audio revisions, and disciplined learning methods in one calm architectural workspace.
              </p>

              <div class="hero-actions">
                <a href="#resources" class="btn btn-primary btn-lg">
                  <span>Start Learning</span>
                  <span aria-hidden="true">→</span>
                </a>
                <a href="#categories" class="btn btn-secondary btn-lg">
                  Explore Subjects
                </a>
              </div>

              <!-- Editorial Index Ledger inside Hero -->
              <div class="hero-index-strip" aria-label="Curated academic disciplines">
                <div class="hero-index-cell">
                  <span class="index-num">04</span>
                  <span class="index-label">Core Academic Disciplines</span>
                </div>
                <div class="hero-index-cell">
                  <span class="index-num">06</span>
                  <span class="index-label">Interactive Study Compendiums</span>
                </div>
                <div class="hero-index-cell">
                  <span class="index-num">AV</span>
                  <span class="index-label">Native HTML5 Video &amp; Audio Seminars</span>
                </div>
              </div>
            </div>

            <div class="hero-visual-wrapper">
              <!-- Architectural Offset Frame -->
              <div class="hero-architectural-frame" id="hero-tilt-frame">
                <div class="frame-coord-bar" aria-hidden="true">
                  <span class="coord-bar-status">
                    <span class="broadcast-live-dot"></span>
                    ARCHIVE PLATE 01 · CENTRAL READING HALL
                  </span>
                  <span>SYS.GRID // 35MM</span>
                </div>
                <figure class="hero-figure">
                  <div class="image-fallback-shell hero-image-container">
                    <img
                      data-img="hero_academic_library"
                      alt="University students studying together with open textbooks and notebooks at a warm oak table in a sunlit modern architectural library"
                      class="hero-image"
                      referrerpolicy="no-referrer"
                    />
                    <!-- Futuristic Glass Telemetry HUD Overlay -->
                    <div class="hero-hud-telemetry" aria-hidden="true">
                      <div class="hud-telemetry-meta">
                        <span>HARMONIC SYNTHESIS // f(t) = Σ cₙ·e^(i·n·ω·t)</span>
                        <span>SYNC 99.8%</span>
                      </div>
                      <svg class="hud-wave-svg" viewBox="0 0 320 28" fill="none">
                        <path
                          class="hud-wave-grid"
                          d="M0 14 H320"
                          stroke="rgba(228, 237, 229, 0.22)"
                          stroke-dasharray="3 3"
                        />
                        <path
                          class="hud-wave-path"
                          d="M 0 14 Q 20 2, 40 14 T 80 14 T 120 14 T 160 14 T 200 14 T 240 14 T 280 14 T 320 14"
                          stroke="#F2A65A"
                          stroke-width="2"
                          fill="none"
                        />
                        <path
                          class="hud-wave-path-secondary"
                          d="M 0 14 Q 20 24, 40 14 T 80 14 T 120 14 T 160 14 T 200 14 T 240 14 T 280 14 T 320 14"
                          stroke="#E4EDE5"
                          stroke-width="1.25"
                          stroke-opacity="0.65"
                          fill="none"
                        />
                      </svg>
                    </div>
                  </div>
                  <figcaption class="sr-only">
                    Students collaborating in the LearnSpace reading room with natural daylight.
                  </figcaption>
                </figure>
              </div>

              <!-- Floating Mini Editorial Note Preview -->
              <aside class="hero-floating-card" aria-label="Featured study note preview">
                <div class="floating-card-top">
                  <p class="floating-card-kicker">STUDY NOTE PREVIEW · CHAPTER 01</p>
                  <span class="floating-formula-symbol" aria-hidden="true">∫ f(x)dx</span>
                </div>
                <svg class="floating-harmonic-svg" viewBox="0 0 260 24" fill="none" aria-hidden="true">
                  <path
                    d="M0 12 H260"
                    stroke="rgba(23, 63, 53, 0.14)"
                    stroke-dasharray="2 2"
                  />
                  <path
                    class="floating-wave-path"
                    d="M 2 12 C 28 2, 52 22, 78 12 C 104 2, 130 22, 156 12 C 182 2, 208 22, 234 12 C 246 7, 254 10, 258 12"
                    stroke="#173F35"
                    stroke-width="1.75"
                    stroke-linecap="round"
                  />
                  <circle class="floating-wave-node" cx="78" cy="12" r="3" fill="#F2A65A" />
                  <circle class="floating-wave-node" cx="156" cy="12" r="3" fill="#173F35" />
                </svg>
                <p class="floating-card-title">Your next chapter starts today</p>
                <p class="floating-card-excerpt">
                  “Understanding emerges when we connect foundational principles with deliberate practice and active recall.”
                </p>
                <div class="floating-card-footer">
                  <span>Calculus &amp; Analytical Methods</span>
                  <span aria-hidden="true">·</span>
                  <a
                    href="#resources"
                    class="floating-card-link"
                    data-open-resource="math-formula-guide"
                    aria-label="Open Note: Mathematics Formula Guide"
                  >
                    Open Note →
                  </a>
                </div>
              </aside>
            </div>
          </div>
        </div>
      </section>

      <!-- ===================================================================
           5. LEARNING CATEGORIES ("Explore your interests.") — Architectural Matrix
           =================================================================== -->
      <section class="categories-section section-padding" id="categories" aria-labelledby="categories-heading">
        <div class="container">
          <div class="section-header-split">
            <div>
              <p class="section-kicker">01 / ACADEMIC DISCIPLINES</p>
              <h2 id="categories-heading" class="section-title">Explore your interests.</h2>
            </div>
            <p class="section-subtitle">
              Select a foundational discipline to filter study guides, annotated lecture notes, and reference sheets tailored to your coursework.
            </p>
          </div>

          <div class="categories-grid">
            <!-- Category 1: Mathematics -->
            <article class="category-card" data-category="Mathematics">
              <div class="category-card-top">
                <span class="category-index-num" aria-hidden="true">01</span>
                <div class="category-illustration" aria-hidden="true">
                  <svg viewBox="0 0 48 48" fill="none" class="category-svg">
                    <circle cx="24" cy="24" r="18" stroke="currentColor" stroke-width="1.75" stroke-dasharray="3 3" />
                    <path d="M12 32C18 32 20 16 26 16C32 16 34 28 38 28" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                    <path d="M14 14L34 34M34 14H24" stroke="#F2A65A" stroke-width="2" stroke-linecap="round" />
                  </svg>
                </div>
              </div>
              <div class="category-meta">
                <span>Quantitative Reasoning</span>
                <span aria-hidden="true">·</span>
                <span>Calculus &amp; Linear Algebra</span>
              </div>
              <h3 class="category-title">Mathematics</h3>
              <p class="category-description">
                Master differential and integral calculus, vector spaces, probability distributions, and rigorous mathematical proof construction.
              </p>
              <a
                href="#resources"
                class="category-explore-link"
                data-filter-trigger="Mathematics"
                aria-label="Explore Mathematics resources"
              >
                <span>Explore Mathematics</span>
                <span class="link-arrow" aria-hidden="true">→</span>
              </a>
            </article>

            <!-- Category 2: Computer Science (Featured Spotlight Contrast Card) -->
            <article class="category-card category-card-spotlight" data-category="Computer Science">
              <div class="category-card-top">
                <span class="category-index-num" aria-hidden="true">02</span>
                <div class="category-illustration" aria-hidden="true">
                  <svg viewBox="0 0 48 48" fill="none" class="category-svg">
                    <rect x="8" y="10" width="32" height="24" rx="3" stroke="currentColor" stroke-width="1.75" />
                    <path d="M18 19L14 22L18 25M30 19L34 22L30 25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M26 17L22 27" stroke="#F2A65A" stroke-width="2" stroke-linecap="round" />
                    <path d="M16 38H32" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" />
                  </svg>
                </div>
              </div>
              <div class="category-meta">
                <span>Computation &amp; Logic</span>
                <span aria-hidden="true">·</span>
                <span>Algorithms &amp; Systems</span>
              </div>
              <h3 class="category-title">Computer Science</h3>
              <p class="category-description">
                Build fluency in algorithmic problem solving, data structures, memory models, clean software design, and computational complexity.
              </p>
              <a
                href="#resources"
                class="category-explore-link"
                data-filter-trigger="Computer Science"
                aria-label="Explore Computer Science resources"
              >
                <span>Explore Computer Science</span>
                <span class="link-arrow" aria-hidden="true">→</span>
              </a>
            </article>

            <!-- Category 3: Science -->
            <article class="category-card" data-category="Science">
              <div class="category-card-top">
                <span class="category-index-num" aria-hidden="true">03</span>
                <div class="category-illustration" aria-hidden="true">
                  <svg viewBox="0 0 48 48" fill="none" class="category-svg">
                    <ellipse cx="24" cy="24" rx="18" ry="8" transform="rotate(30 24 24)" stroke="currentColor" stroke-width="1.75" />
                    <ellipse cx="24" cy="24" rx="18" ry="8" transform="rotate(-30 24 24)" stroke="currentColor" stroke-width="1.75" />
                    <circle cx="24" cy="24" r="3.5" fill="#F2A65A" />
                  </svg>
                </div>
              </div>
              <div class="category-meta">
                <span>Natural Philosophy</span>
                <span aria-hidden="true">·</span>
                <span>Mechanics, Optics &amp; Matter</span>
              </div>
              <h3 class="category-title">Science</h3>
              <p class="category-description">
                Investigate Newtonian mechanics, wave optics, thermodynamics, molecular equilibrium, and experimental analysis techniques.
              </p>
              <a
                href="#resources"
                class="category-explore-link"
                data-filter-trigger="Science"
                aria-label="Explore Science resources"
              >
                <span>Explore Science</span>
                <span class="link-arrow" aria-hidden="true">→</span>
              </a>
            </article>

            <!-- Category 4: Literature & Language -->
            <article class="category-card" data-category="Literature & Language">
              <div class="category-card-top">
                <span class="category-index-num" aria-hidden="true">04</span>
                <div class="category-illustration" aria-hidden="true">
                  <svg viewBox="0 0 48 48" fill="none" class="category-svg">
                    <path d="M10 13C15 13 21 14.5 24 17C27 14.5 33 13 38 13V34C33 34 27 35.5 24 38C21 35.5 15 34 10 34V13Z" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round" />
                    <path d="M24 17V38" stroke="#F2A65A" stroke-width="2" stroke-linecap="round" />
                    <path d="M14 20H20M14 25H19M28 20H34M29 25H34" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                  </svg>
                </div>
              </div>
              <div class="category-meta">
                <span>Humanities &amp; Letters</span>
                <span aria-hidden="true">·</span>
                <span>Rhetoric &amp; Critical Essays</span>
              </div>
              <h3 class="category-title">Literature &amp; Language</h3>
              <p class="category-description">
                Sharpen academic argumentation, textual synthesis, rhetorical analysis, citation mechanics, and persuasive essay structure.
              </p>
              <a
                href="#resources"
                class="category-explore-link"
                data-filter-trigger="Literature & Language"
                aria-label="Explore Literature and Language resources"
              >
                <span>Explore Literature &amp; Language</span>
                <span class="link-arrow" aria-hidden="true">→</span>
              </a>
            </article>
          </div>
        </div>
      </section>

      <!-- ===================================================================
           6, 7 & 10. TWO-COLUMN MAIN CONTENT + SIDEBAR LAYOUT
           =================================================================== -->
      <div class="workspace-section section-padding" id="study-workspace">
        <div class="container workspace-grid">
          <!-- ===============================================================
               MAIN COLUMN (Featured Resources, Latest Materials, Announcements)
               =============================================================== -->
          <div class="main-column">
            <!-- 6. FEATURED STUDY RESOURCES -->
            <section class="resources-block" id="resources" aria-labelledby="resources-heading">
              <div class="section-header-stack">
                <p class="section-kicker">02 / CURATED ACADEMIC LIBRARY</p>
                <div class="resources-title-row">
                  <h2 id="resources-heading" class="section-title">
                    Resources for your next breakthrough.
                  </h2>
                  <p class="resources-count-status" id="resources-count" aria-live="polite">
                    Showing all 6 resources
                  </p>
                </div>
              </div>

              <!-- Interactive Filter & Search Controls -->
              <div class="resources-toolbar" role="region" aria-label="Filter and search study resources">
                <div class="filter-tabs" role="tablist" aria-label="Filter resources by subject">
                  <button
                    type="button"
                    class="filter-tab active"
                    data-filter="all"
                    role="tab"
                    aria-selected="true"
                  >
                    All Subjects
                  </button>
                  <button
                    type="button"
                    class="filter-tab"
                    data-filter="Mathematics"
                    role="tab"
                    aria-selected="false"
                  >
                    Mathematics
                  </button>
                  <button
                    type="button"
                    class="filter-tab"
                    data-filter="Computer Science"
                    role="tab"
                    aria-selected="false"
                  >
                    Computer Science
                  </button>
                  <button
                    type="button"
                    class="filter-tab"
                    data-filter="Science"
                    role="tab"
                    aria-selected="false"
                  >
                    Science
                  </button>
                  <button
                    type="button"
                    class="filter-tab"
                    data-filter="Literature & Language"
                    role="tab"
                    aria-selected="false"
                  >
                    Literature &amp; Language
                  </button>
                </div>

                <div class="search-and-format-row">
                  <div class="search-field-wrapper">
                    <label for="resource-search" class="sr-only">Search study resources</label>
                    <input
                      type="search"
                      id="resource-search"
                      class="resource-search-input"
                      placeholder="Search study guides, formulas, or topics..."
                      autocomplete="off"
                    />
                  </div>
                  <div class="format-select-wrapper">
                    <label for="resource-format-filter" class="sr-only">Filter by resource format</label>
                    <select id="resource-format-filter" class="resource-format-select">
                      <option value="all">All Formats</option>
                      <option value="PDF">PDF</option>
                      <option value="Tutorial">Tutorial</option>
                      <option value="Notes">Notes</option>
                      <option value="Guide">Guide</option>
                    </select>
                  </div>
                </div>
              </div>

              <!-- Resource cards are printed from the PHP array. -->
              <div class="resources-grid" id="resources-grid">
                <?php foreach ($featuredCourses as $index => $course): ?>
                  <article
                    class="resource-card"
                    data-id="<?= htmlspecialchars($course['id'], ENT_QUOTES, 'UTF-8') ?>"
                    data-category="<?= htmlspecialchars($course['category']['Name'], ENT_QUOTES, 'UTF-8') ?>"
                    data-format="<?= htmlspecialchars($course['format'], ENT_QUOTES, 'UTF-8') ?>"
                    data-title="<?= htmlspecialchars($course['title'], ENT_QUOTES, 'UTF-8') ?>"
                  >
                    <?php if (strpos($course['image'], 'svg-') === 0): ?>
                      <div class="resource-thumb-wrapper resource-svg-banner">
                        <span class="resource-ref-stamp" aria-hidden="true">REF. <?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                        <div class="svg-card-art" role="img" aria-label="<?= htmlspecialchars($course['alt'], ENT_QUOTES, 'UTF-8') ?>">
                          <?php if ($course['image'] === 'svg-linear-algebra'): ?>
                            <svg class="blueprint-diagram-svg" viewBox="0 0 180 70" fill="none">
                              <line x1="10" y1="60" x2="170" y2="60" stroke="rgba(228,237,229,0.25)" stroke-width="1" />
                              <line x1="30" y1="8" x2="30" y2="65" stroke="rgba(228,237,229,0.25)" stroke-width="1" />
                              <path d="M30 60 L115 20" stroke="#F2A65A" stroke-width="2.2" stroke-linecap="round" />
                              <path d="M30 60 L145 42" stroke="#E4EDE5" stroke-width="1.5" stroke-dasharray="3 3" />
                              <circle cx="115" cy="20" r="4" fill="#F2A65A" />
                              <circle cx="145" cy="42" r="3" fill="#E4EDE5" />
                            </svg>
                            <span class="svg-formula-tag">A·v = λ·v</span>
                            <p class="svg-card-caption">Vector Spaces &amp; Spectral Decomposition</p>
                          <?php else: ?>
                            <svg class="blueprint-diagram-svg" viewBox="0 0 180 70" fill="none">
                              <line x1="90" y1="16" x2="55" y2="46" stroke="rgba(228,237,229,0.4)" stroke-width="1.5" />
                              <line x1="90" y1="16" x2="125" y2="46" stroke="#F2A65A" stroke-width="1.75" />
                              <circle cx="90" cy="16" r="7" fill="#173F35" stroke="#F2A65A" stroke-width="2" />
                              <circle cx="55" cy="46" r="6" fill="#173F35" stroke="#E4EDE5" stroke-width="1.5" />
                              <circle cx="125" cy="46" r="6" fill="#F2A65A" />
                            </svg>
                            <span class="svg-formula-tag">O(n log n)</span>
                            <p class="svg-card-caption">Trees, Graphs &amp; Hash Tables</p>
                          <?php endif; ?>
                        </div>
                      </div>
                    <?php else: ?>
                      <div class="resource-thumb-wrapper image-fallback-shell">
                        <span class="resource-ref-stamp" aria-hidden="true">REF. <?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                        <img
                          data-img="<?= htmlspecialchars($course['image'], ENT_QUOTES, 'UTF-8') ?>"
                          alt="<?= htmlspecialchars($course['alt'], ENT_QUOTES, 'UTF-8') ?>"
                          class="resource-thumb"
                          referrerpolicy="no-referrer"
                        />
                      </div>
                    <?php endif; ?>

                    <div class="resource-body">
                      <div class="resource-meta">
                        <span><?= htmlspecialchars($course['category']['Name'], ENT_QUOTES, 'UTF-8') ?></span>
                        <span aria-hidden="true">·</span>
                        <span><?= htmlspecialchars($course['format'], ENT_QUOTES, 'UTF-8') ?></span>
                        <span aria-hidden="true">·</span>
                        <span><?= htmlspecialchars($course['readTime'], ENT_QUOTES, 'UTF-8') ?></span>
                      </div>
                      <h3 class="resource-title"><?= htmlspecialchars($course['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                      <p class="resource-description"><?= htmlspecialchars($course['description'], ENT_QUOTES, 'UTF-8') ?></p>
                      <div class="resource-footer">
                        <a
                          href="#resources"
                          class="resource-read-link"
                          data-open-resource="<?= htmlspecialchars($course['id'], ENT_QUOTES, 'UTF-8') ?>"
                          aria-label="Read Resource: <?= htmlspecialchars($course['title'], ENT_QUOTES, 'UTF-8') ?>"
                        >
                          <span>Read Resource</span>
                          <span aria-hidden="true">→</span>
                        </a>
                        <button
                          type="button"
                          class="bookmark-btn"
                          data-bookmark-id="<?= htmlspecialchars($course['id'], ENT_QUOTES, 'UTF-8') ?>"
                          aria-pressed="<?= $course['saved'] ? 'true' : 'false' ?>"
                          aria-label="Save <?= htmlspecialchars($course['title'], ENT_QUOTES, 'UTF-8') ?> to Study List"
                        >
                          <?= $course['saved'] ? 'Saved ✓' : 'Save' ?>
                        </button>
                      </div>
                    </div>
                  </article>
                <?php endforeach; ?>
              </div>

              <!-- Empty Filter State -->
              <div class="empty-filter-state" id="empty-filter-state" hidden>
                <p class="empty-state-title">No matching study resources found.</p>
                <p class="empty-state-desc">
                  Try clearing your search query or switching back to all academic subjects.
                </p>
                <button type="button" class="btn btn-secondary btn-sm" id="reset-filters-btn">
                  Reset All Filters
                </button>
              </div>
            </section>

            <!-- Week 2: Beginner courses, summaries, and total study time. -->
            <section class="workshop-extras" id="beginner-courses" aria-labelledby="beginner-courses-heading">
              <div class="section-header-stack">
                <p class="section-kicker">03 / STUDY PLANNING</p>
                <h2 id="beginner-courses-heading" class="section-title-sm">Beginner courses</h2>
              </div>

              <div class="beginner-course-grid">
                <?php foreach ($beginnerCourses as $course): ?>
                  <article class="beginner-course-card">
                    <p class="beginner-course-meta">
                      <?= htmlspecialchars($course['category']['Name'], ENT_QUOTES, 'UTF-8') ?>
                      <span aria-hidden="true">·</span>
                      <?= htmlspecialchars($course['category']['Level'], ENT_QUOTES, 'UTF-8') ?>
                    </p>
                    <h3><?= htmlspecialchars($course['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <p><?= htmlspecialchars($course['description'], ENT_QUOTES, 'UTF-8') ?></p>
                    <span class="beginner-course-length">Length: <?= htmlspecialchars(formatDuration($course['category']['Length']), ENT_QUOTES, 'UTF-8') ?></span>
                  </article>
                <?php endforeach; ?>
              </div>

              <div class="course-summary-panel">
                <div>
                  <p class="section-kicker">COURSE OVERVIEW</p>
                  <h3>Course at a glance</h3>
                </div>
                <ul class="course-summary-list">
                  <?php foreach ($courseSummaries as $summary): ?>
                    <li><?= htmlspecialchars($summary, ENT_QUOTES, 'UTF-8') ?></li>
                  <?php endforeach; ?>
                </ul>
                <p class="course-total">Total study time: <strong><?= (int) $totalWeeks ?> weeks</strong></p>
              </div>
            </section>

            <!-- 7A. LATEST STUDY MATERIALS & LEARNING RECOMMENDATIONS -->
            <section class="latest-materials-block" id="latest-materials" aria-labelledby="latest-materials-heading">
              <div class="section-header-stack">
                <p class="section-kicker">03 / SYLLABUS ADDITIONS &amp; READING TRACKS</p>
                <h2 id="latest-materials-heading" class="section-title-sm">
                  Latest Study Materials &amp; Learning Recommendations
                </h2>
              </div>

              <div class="materials-ledger">
                <article class="ledger-item">
                  <div class="ledger-index" aria-hidden="true">01</div>
                  <div class="ledger-content">
                    <div class="resource-meta">
                      <span>Recommended Sequence</span>
                      <span aria-hidden="true">·</span>
                      <span>Mathematics &amp; Physics</span>
                      <span aria-hidden="true">·</span>
                      <span>Updated Week 1</span>
                    </div>
                    <h3 class="ledger-title">Differential Equations in Classical Mechanics</h3>
                    <p class="ledger-desc">
                      Bridges second-order ordinary differential equations with damped harmonic motion and pendulum phase portraits. Recommended after reviewing the Mathematics Formula Guide.
                    </p>
                  </div>
                  <div class="ledger-action">
                    <a
                      href="#resources"
                      class="text-action-link"
                      data-open-resource="fundamentals-of-physics"
                      aria-label="Open Module: Differential Equations in Classical Mechanics"
                    >
                      Open Module →
                    </a>
                  </div>
                </article>

                <article class="ledger-item">
                  <div class="ledger-index" aria-hidden="true">02</div>
                  <div class="ledger-content">
                    <div class="resource-meta">
                      <span>Latest Worksheet</span>
                      <span aria-hidden="true">·</span>
                      <span>Computer Science</span>
                      <span aria-hidden="true">·</span>
                      <span>Practice Set</span>
                    </div>
                    <h3 class="ledger-title">Recursion Trace Tables &amp; Call Stack Visualization</h3>
                    <p class="ledger-desc">
                      Step-by-step dry-run worksheets for tracing base cases, stack frames, and divide-and-conquer recurrence relations before writing code.
                    </p>
                  </div>
                  <div class="ledger-action">
                    <a
                      href="#resources"
                      class="text-action-link"
                      data-open-resource="intro-to-programming"
                      aria-label="Open Module: Recursion Trace Tables and Call Stack Visualization"
                    >
                      Open Module →
                    </a>
                  </div>
                </article>

                <article class="ledger-item">
                  <div class="ledger-index" aria-hidden="true">03</div>
                  <div class="ledger-content">
                    <div class="resource-meta">
                      <span>Academic Seminar Guide</span>
                      <span aria-hidden="true">·</span>
                      <span>Literature &amp; Language</span>
                      <span aria-hidden="true">·</span>
                      <span>Reference Sheet</span>
                    </div>
                    <h3 class="ledger-title">Synthesizing Counterarguments in Research Essays</h3>
                    <p class="ledger-desc">
                      Templates and structural transitions for acknowledging scholarly objections while reinforcing your central analytical thesis.
                    </p>
                  </div>
                  <div class="ledger-action">
                    <a
                      href="#resources"
                      class="text-action-link"
                      data-open-resource="english-writing-essentials"
                      aria-label="Open Module: Synthesizing Counterarguments in Research Essays"
                    >
                      Open Module →
                    </a>
                  </div>
                </article>
              </div>
            </section>

            <!-- 10. ANNOUNCEMENTS AND ACADEMIC UPDATES ("Campus & Learning Updates.") -->
            <section class="announcements-block" id="updates" aria-labelledby="updates-heading">
              <div class="section-header-stack">
                <p class="section-kicker">04 / BULLETIN &amp; DISPATCHES</p>
                <h2 id="updates-heading" class="section-title-sm">Campus &amp; Learning Updates</h2>
              </div>

              <div class="announcements-list">
                <!-- Announcement 1 -->
                <article class="announcement-card">
                  <div class="announcement-meta">
                    <time datetime="2026-11-30">November 30, 2026</time>
                    <span aria-hidden="true">·</span>
                    <span>Curriculum Release</span>
                  </div>
                  <h3 class="announcement-title">New learning materials available</h3>
                  <p class="announcement-desc">
                    Expanded Week 1 study packets for Multivariable Calculus, Introductory Python &amp; C Algorithms, Classical Optics, and Critical Essay Composition have been added to the open repository.
                  </p>
                  <a
                    href="#resources"
                    class="announcement-link"
                    data-open-announcement="new-materials"
                    aria-label="Read more about New learning materials available"
                  >
                    <span>Read more</span>
                    <span aria-hidden="true">→</span>
                  </a>
                </article>

                <!-- Announcement 2 -->
                <article class="announcement-card">
                  <div class="announcement-meta">
                    <time datetime="2026-12-07">December 7, 2026</time>
                    <span aria-hidden="true">·</span>
                    <span>Academic Schedule</span>
                  </div>
                  <h3 class="announcement-title">Upcoming study preparation week</h3>
                  <p class="announcement-desc">
                    Structured revision blocks and quiet peer-study reading room sessions begin next Monday. Review the recommended active recall checklists and organize your summary sheets early.
                  </p>
                  <a
                    href="#study-tips"
                    class="announcement-link"
                    data-open-announcement="prep-week"
                    aria-label="Read more about Upcoming study preparation week"
                  >
                    <span>Read more</span>
                    <span aria-hidden="true">→</span>
                  </a>
                </article>

                <!-- Announcement 3 -->
                <article class="announcement-card">
                  <div class="announcement-meta">
                    <time datetime="2026-11-28">November 28, 2026</time>
                    <span aria-hidden="true">·</span>
                    <span>Learning Methodology</span>
                  </div>
                  <h3 class="announcement-title">Tips for productive learning</h3>
                  <p class="announcement-desc">
                    Research consistently demonstrates that spaced repetition and self-testing outperform passive re-reading. Explore our four-step study methodology and interactive session timer below.
                  </p>
                  <a
                    href="#study-tips"
                    class="announcement-link"
                    data-open-announcement="productive-learning"
                    aria-label="Read more about Tips for productive learning"
                  >
                    <span>Read more</span>
                    <span aria-hidden="true">→</span>
                  </a>
                </article>
              </div>
            </section>
          </div>

          <!-- ===============================================================
               7B. SEMANTIC SIDEBAR (<aside>)
               =============================================================== -->
          <aside class="learning-sidebar" aria-label="Student Study Companion Sidebar">
            <!-- Sidebar Module 1: Study Tip of the Week -->
            <div class="sidebar-panel sidebar-panel-highlight">
              <div class="sidebar-panel-header">
                <p class="sidebar-kicker">STUDY TIP OF THE WEEK</p>
                <button
                  type="button"
                  class="sidebar-cycle-btn"
                  id="cycle-tip-btn"
                  aria-label="Show next study tip of the week"
                >
                  Next Tip ↻
                </button>
              </div>
              <h3 class="sidebar-title" id="weekly-tip-title">The Feynman Explanation Method</h3>
              <p class="sidebar-text" id="weekly-tip-body">
                After finishing a chapter, close the book and write a plain-language explanation of the core concept on a blank page as if teaching a first-year peer. Any step where you rely on jargon reveals a gap to review.
              </p>
            </div>

            <!-- Sidebar Module 2: Interactive Saved Study List -->
            <div class="sidebar-panel" aria-live="polite">
              <p class="sidebar-kicker">YOUR READING TRAY</p>
              <div class="sidebar-title-row">
                <h3 class="sidebar-title">Saved Study List</h3>
                <span class="saved-count-text" id="saved-count-indicator">1 saved</span>
              </div>
              <ul class="saved-resources-list" id="saved-resources-list">
                <li class="saved-item">
                  <a
                    href="#resources"
                    class="saved-item-link"
                    data-open-resource="math-formula-guide"
                  >
                    Mathematics Formula Guide
                  </a>
                  <span class="saved-item-meta">Mathematics · PDF</span>
                </li>
              </ul>
            </div>

            <!-- Sidebar Module 3: Upcoming Academic Reminders -->
            <div class="sidebar-panel">
              <p class="sidebar-kicker">WEEK 1 CHECKLIST</p>
              <h3 class="sidebar-title">Upcoming Academic Reminders</h3>
              <ul class="reminders-list">
                <li class="reminder-item">
                  <label class="reminder-label">
                    <input type="checkbox" class="reminder-checkbox" checked />
                    <span class="reminder-text">Download &amp; review Calculus Integration Formula Guide</span>
                  </label>
                  <span class="reminder-date">Completed</span>
                </li>
                <li class="reminder-item">
                  <label class="reminder-label">
                    <input type="checkbox" class="reminder-checkbox" />
                    <span class="reminder-text">Complete Programming Control Flow trace exercises</span>
                  </label>
                  <span class="reminder-date">Wed · 17:00</span>
                </li>
                <li class="reminder-item">
                  <label class="reminder-label">
                    <input type="checkbox" class="reminder-checkbox" />
                    <span class="reminder-text">Listen to Academic Revision Audio Lesson before seminar</span>
                  </label>
                  <span class="reminder-date">Fri · 14:00</span>
                </li>
              </ul>
            </div>

            <!-- Sidebar Module 4: Quick Links -->
            <div class="sidebar-panel">
              <p class="sidebar-kicker">NAVIGATION &amp; ARCHIVES</p>
              <h3 class="sidebar-title">Quick Links</h3>
              <ul class="sidebar-links-list">
                <li>
                  <a href="#media-library">Video &amp; Audio Media Library</a>
                </li>
                <li>
                  <a href="#gallery">Visual Study Spaces Gallery</a>
                </li>
                <li>
                  <a href="#study-tips">Active Recall &amp; Session Planner</a>
                </li>
                <li>
                  <a
                    href="https://ocw.mit.edu"
                    target="_blank"
                    rel="noopener noreferrer"
                  >
                    MIT OpenCourseWare Archive ↗
                  </a>
                </li>
                <li>
                  <a
                    href="https://openstax.org"
                    target="_blank"
                    rel="noopener noreferrer"
                  >
                    OpenStax Peer-Reviewed Textbooks ↗
                  </a>
                </li>
              </ul>
            </div>

            <!-- Sidebar Module 5: Motivational Quote -->
            <div class="sidebar-panel sidebar-quote-panel">
              <p class="sidebar-kicker">ACADEMIC REFLECTION</p>
              <blockquote class="sidebar-blockquote">
                <p>
                  “Education is not the filling of a pail, but the lighting of a fire — sustained by quiet curiosity and daily discipline.”
                </p>
                <cite class="sidebar-cite">— Editorial Epigraph, LearnSpace Notebook</cite>
              </blockquote>
            </div>

            <!-- Sidebar Module 6: Recommended for Students -->
            <div class="sidebar-panel">
              <p class="sidebar-kicker">CURATED PICKS</p>
              <h3 class="sidebar-title">Recommended for Students</h3>
              <div class="recommended-stack">
                <div class="recommended-entry">
                  <p class="recommended-entry-meta">Study Methodology · 10 min</p>
                  <a
                    href="#study-tips"
                    class="recommended-entry-title"
                  >
                    Spaced Repetition Interval Schedule for Exam Preparation
                  </a>
                </div>
                <div class="recommended-entry">
                  <p class="recommended-entry-meta">Computer Science · 15 min</p>
                  <a
                    href="#resources"
                    class="recommended-entry-title"
                    data-open-resource="data-structures-guide"
                  >
                    Visualizing Big-O Growth Rates &amp; Recursion Trees
                  </a>
                </div>
                <div class="recommended-entry">
                  <p class="recommended-entry-meta">Literature &amp; Language · 12 min</p>
                  <a
                    href="#resources"
                    class="recommended-entry-title"
                    data-open-resource="english-writing-essentials"
                  >
                    Structuring Comparative Literary Analysis Essays
                  </a>
                </div>
              </div>
            </div>
          </aside>
        </div>
      </div>

      <!-- ===================================================================
           8. MULTIMEDIA LEARNING SECTION ("Learn beyond the pages.")
           =================================================================== -->
      <section class="multimedia-section section-padding" id="media-library" aria-labelledby="multimedia-heading">
        <div class="container">
          <div class="section-header-split">
            <div>
              <p class="section-kicker">05 / MULTIMEDIA SEMINAR ARCHIVE</p>
              <h2 id="multimedia-heading" class="section-title">Learn beyond the pages.</h2>
            </div>
            <p class="section-subtitle">
              Reinforce written coursework with visual lecture walkthroughs and guided audio revision episodes built with native HTML5 media controls.
            </p>
          </div>

          <div class="multimedia-grid">
            <!-- HTML5 VIDEO LESSON CARD -->
            <article class="media-card media-card-video">
              <div class="media-broadcast-bar" aria-hidden="true">
                <span class="coord-bar-status">
                  <span class="broadcast-live-dot"></span>
                  CHANNEL 01 · ANIMATED CONCEPT VISUALIZATION
                </span>
                <span>HTML5 KINETIC STREAM</span>
              </div>
              <div class="media-video-container">
                <video
                  id="lecture-video"
                  class="html5-video-player"
                  controls
                  preload="auto"
                  playsinline
                >
                  <source
                    src="https://upload.wikimedia.org/wikipedia/commons/0/0f/Fourier_epicycles_drawing_the_letter_pi_animation.webm"
                    type="video/webm"
                  />
                  <source
                    src="https://upload.wikimedia.org/wikipedia/commons/7/7a/Video_Gradient.webm"
                    type="video/webm"
                  />
                  <source
                    src="https://upload.wikimedia.org/wikipedia/commons/f/fc/Shallow_water_waves.webm"
                    type="video/webm"
                  />
                  <source
                    src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4"
                    type="video/mp4"
                  />
                  Your browser does not support HTML5 video playback.
                </video>
              </div>

              <div class="media-card-body">
                <div class="resource-meta" id="video-lesson-meta">
                  <span>Video Lesson</span>
                  <span aria-hidden="true">·</span>
                  <span>Mathematics &amp; Harmonic Analysis</span>
                  <span aria-hidden="true">·</span>
                  <span>Fourier Epicycles</span>
                </div>
                <h3 class="media-title" id="video-lesson-title">
                  Visualizing Fourier Series &amp; Rotating Epicycle Vectors Tracing π
                </h3>
                <p class="media-description" id="video-lesson-desc">
                  Watch how a sum of rotating complex exponential vectors (cₙ·e^(i·n·ω·t)) at harmonic frequencies combines geometrically in the complex plane to trace a continuous closed curve.
                </p>

                <!-- Interactive Animated Video Lesson Selector -->
                <div class="media-chapters" aria-label="Select animated educational video lesson">
                  <span class="chapters-label">Learning Topic:</span>
                  <button
                    type="button"
                    class="chapter-btn active"
                    data-video-src="https://upload.wikimedia.org/wikipedia/commons/0/0f/Fourier_epicycles_drawing_the_letter_pi_animation.webm"
                    data-video-meta="Mathematics &amp; Harmonic Analysis · Fourier Epicycles"
                    data-video-title="Visualizing Fourier Series &amp; Rotating Epicycle Vectors Tracing π"
                    data-video-desc="Watch how a sum of rotating complex exponential vectors (cₙ·e^(i·n·ω·t)) at harmonic frequencies combines geometrically in the complex plane to trace a continuous closed curve."
                  >
                    01 · Calculus: Fourier Epicycles
                  </button>
                  <button
                    type="button"
                    class="chapter-btn"
                    data-video-src="https://upload.wikimedia.org/wikipedia/commons/7/7a/Video_Gradient.webm"
                    data-video-meta="Multivariable Calculus · Vector Fields (∇f)"
                    data-video-title="Geometric Intuition for the Gradient Vector Field (∇f) &amp; Steepest Ascent"
                    data-video-desc="Step-by-step animated lecture showing how partial derivatives ∂f/∂x and ∂f/∂y form the 2D gradient vector pointing orthogonally to level curves toward maximum rate of change."
                  >
                    02 · Calculus: Gradient Vector Field
                  </button>
                  <button
                    type="button"
                    class="chapter-btn"
                    data-video-src="https://upload.wikimedia.org/wikipedia/commons/f/fc/Shallow_water_waves.webm"
                    data-video-meta="Classical Physics · Wave &amp; Fluid Mechanics"
                    data-video-title="Phase Velocity, Orbital Particle Motion &amp; Wave Dispersion in Fluids"
                    data-video-desc="Observe how surface gravity waves propagate energy horizontally while individual fluid parcels execute elliptical trajectories that decay exponentially with depth."
                  >
                    03 · Physics: Wave Mechanics
                  </button>
                  <button
                    type="button"
                    class="chapter-btn"
                    data-video-src="https://upload.wikimedia.org/wikipedia/commons/9/94/Gravitational_wave_interferometer_animation_French.webm"
                    data-video-meta="Modern Physics &amp; Optics · Laser Interferometry"
                    data-video-title="Michelson Laser Interferometry &amp; Spacetime Strain Detection"
                    data-video-desc="Animated physics schematic illustrating coherent beam splitting, perpendicular Fabry–Pérot optical cavities, and constructive/destructive phase interference."
                  >
                    04 · Physics: Laser Interferometer
                  </button>
                </div>

                <!-- Interactive Video Chapter Markers & Playback Speed -->
                <div class="media-chapters" aria-label="Video lesson timestamps and speed">
                  <span class="chapters-label">Concept Checkpoints:</span>
                  <button type="button" class="chapter-btn" data-video-seek="1">
                    00:01 · Vector Setup
                  </button>
                  <button type="button" class="chapter-btn" data-video-seek="4">
                    00:04 · Harmonic Superposition
                  </button>
                  <button type="button" class="chapter-btn" data-video-seek="8">
                    00:08 · Complete Trajectory
                  </button>
                  <span class="chapters-label speed-label">Pace:</span>
                  <button type="button" class="chapter-btn speed-btn active" data-video-rate="1">
                    1.0×
                  </button>
                  <button type="button" class="chapter-btn speed-btn" data-video-rate="1.25">
                    1.25×
                  </button>
                  <button type="button" class="chapter-btn speed-btn" data-video-rate="1.5">
                    1.5×
                  </button>
                </div>
              </div>
            </article>

            <!-- HTML5 AUDIO LESSON & TRANSCRIPT CARD -->
            <article class="media-card media-card-audio">
              <div class="media-broadcast-bar" aria-hidden="true">
                <span>CHANNEL 02 · ACOUSTIC SEMINAR PODCAST</span>
                <span>HTML5 NATIVE AUDIO</span>
              </div>
              <div class="audio-stage-banner" id="audio-stage-banner">
                <div class="audio-waveform-visual" aria-hidden="true">
                  <span class="wave-bar"></span>
                  <span class="wave-bar"></span>
                  <span class="wave-bar"></span>
                  <span class="wave-bar"></span>
                  <span class="wave-bar"></span>
                  <span class="wave-bar"></span>
                  <span class="wave-bar"></span>
                  <span class="wave-bar"></span>
                  <span class="wave-bar"></span>
                  <span class="wave-bar"></span>
                  <span class="wave-bar"></span>
                  <span class="wave-bar"></span>
                </div>
                <div class="audio-episode-tag">
                  <span>Audio Revision Lesson · Episode 04 · Studio Master</span>
                </div>
              </div>

              <div class="media-card-body">
                <div class="resource-meta">
                  <span>Audio Lesson</span>
                  <span aria-hidden="true">·</span>
                  <span>Literature &amp; Academic Skills</span>
                  <span aria-hidden="true">·</span>
                  <span>Guided Revision</span>
                </div>
                <h3 class="media-title">
                  Rhetorical Precision, Critical Listening &amp; Memory Consolidation
                </h3>
                <p class="media-description">
                  A structured audio revision session covering how to synthesize primary sources, structure clear academic arguments, and use acoustic pacing during focused study intervals.
                </p>

                <!-- Actual HTML5 Audio Player -->
                <div class="audio-player-wrapper">
                  <label for="lecture-audio" class="audio-player-label">
                    Listen to Audio Lesson (HTML5 Audio Player)
                  </label>
                  <audio
                    id="lecture-audio"
                    class="html5-audio-player"
                    controls
                    preload="metadata"
                  >
                    <source
                      src="https://actions.google.com/sounds/v1/ambiences/coffee_shop.ogg"
                      type="audio/ogg"
                    />
                    Your browser does not support the HTML5 audio element.
                  </audio>
                </div>

                <!-- Collapsible Audio Transcript -->
                <div class="transcript-box">
                  <button
                    type="button"
                    class="transcript-toggle-btn"
                    id="transcript-toggle-btn"
                    aria-expanded="false"
                    aria-controls="audio-transcript-content"
                  >
                    <span>View Lesson Transcript &amp; Key Notes</span>
                    <span aria-hidden="true">+</span>
                  </button>
                  <div id="audio-transcript-content" class="transcript-content" hidden>
                    <p>
                      <strong>[00:00] Segment 1 — Framing the Central Question:</strong> Every persuasive academic paper begins not with a broad topic, but with a specific, contestable claim that invites rigorous evidence.
                    </p>
                    <p>
                      <strong>[00:05] Segment 2 — Active Synthesis:</strong> Avoid listing summaries of individual authors in isolation. Instead, place scholars in direct conversation by comparing their methodological assumptions.
                    </p>
                    <p>
                      <strong>[00:10] Segment 3 — Revision Cadence:</strong> Read your concluding draft aloud. Sentence rhythm and logical transitions become immediately clear when heard rather than skimmed.
                    </p>
                  </div>
                </div>
              </div>
            </article>
          </div>
        </div>
      </section>

      <!-- ===================================================================
           9. IMAGE GALLERY / FEATURED LEARNING INSPIRATION
           =================================================================== -->
      <section class="gallery-section section-padding" id="gallery" aria-labelledby="gallery-heading">
        <div class="container">
          <div class="section-header-split">
            <div>
              <p class="section-kicker">06 / VISUAL LEARNING ENVIRONMENTS</p>
              <h2 id="gallery-heading" class="section-title">Spaces built for deep focus.</h2>
            </div>
            <p class="section-subtitle">
              From collaborative seminar tables to quiet nocturnal desk lamps, explore the study habits and physical artifacts that anchor serious academic inquiry.
            </p>
          </div>

          <div class="gallery-bento-grid">
            <!-- Figure 1: Students studying together (Spans 2 columns on desktop) -->
            <figure class="gallery-figure gallery-figure-featured">
              <div class="gallery-img-shell image-fallback-shell">
                <span class="gallery-plate-tag" aria-hidden="true">PLATE I · SEMINAR HALL</span>
                <img
                  data-img="gallery_collaborative_study"
                  alt="Diverse university students studying together around a long wooden library table with laptops, open books, and warm arched windows"
                  class="gallery-img"
                  referrerpolicy="no-referrer"
                />
              </div>
              <figcaption class="gallery-caption">
                <span class="caption-index">Fig. 01 · Collaborative Seminar</span>
                <span class="caption-text">
                  Peer study groups discussing primary texts and algorithm flowcharts in the main reading hall.
                </span>
              </figcaption>
            </figure>

            <!-- Figure 2: Books and notebooks -->
            <figure class="gallery-figure">
              <div class="gallery-img-shell image-fallback-shell">
                <span class="gallery-plate-tag" aria-hidden="true">PLATE II · ANALOG NOTES</span>
                <img
                  data-img="resource_mathematics_guide"
                  alt="Handwritten calculus notebook showing sine wave integration graphs beside a fountain pen and brass compass"
                  class="gallery-img"
                  referrerpolicy="no-referrer"
                />
              </div>
              <figcaption class="gallery-caption">
                <span class="caption-index">Fig. 02 · Handwritten Notebooks</span>
                <span class="caption-text">
                  Graphing definite integrals by hand strengthens spatial memory and mathematical intuition.
                </span>
              </figcaption>
            </figure>

            <!-- Figure 3: Library environment -->
            <figure class="gallery-figure">
              <div class="gallery-img-shell image-fallback-shell">
                <span class="gallery-plate-tag" aria-hidden="true">PLATE III · ARCHITECTURE</span>
                <img
                  data-img="hero_academic_library"
                  alt="Architectural university library featuring floor-to-ceiling timber bookshelves, glass courtyard views, and focused students"
                  class="gallery-img"
                  referrerpolicy="no-referrer"
                />
              </div>
              <figcaption class="gallery-caption">
                <span class="caption-index">Fig. 03 · Architectural Library</span>
                <span class="caption-text">
                  Natural daylight and acoustic timber shelving create a calm environment for extended reading.
                </span>
              </figcaption>
            </figure>

            <!-- Figure 4: Laptop-based learning -->
            <figure class="gallery-figure">
              <div class="gallery-img-shell image-fallback-shell">
                <span class="gallery-plate-tag" aria-hidden="true">PLATE IV · WORKSTATION</span>
                <img
                  data-img="resource_programming_intro"
                  alt="Modern laptop screen showing clean code and neural network flowcharts beside a ceramic mug and logic notebook"
                  class="gallery-img"
                  referrerpolicy="no-referrer"
                />
              </div>
              <figcaption class="gallery-caption">
                <span class="caption-index">Fig. 04 · Digital &amp; Analog Synthesis</span>
                <span class="caption-text">
                  Pairing code implementation on a laptop with paper trace diagrams prevents logic errors.
                </span>
              </figcaption>
            </figure>

            <!-- Figure 5: Classroom & Laboratory environment -->
            <figure class="gallery-figure">
              <div class="gallery-img-shell image-fallback-shell">
                <span class="gallery-plate-tag" aria-hidden="true">PLATE V · OPTICS LAB</span>
                <img
                  data-img="resource_physics_fundamentals"
                  alt="Optical prism casting a light spectrum across handwritten physics diagrams of orbital mechanics and Snell's law"
                  class="gallery-img"
                  referrerpolicy="no-referrer"
                />
              </div>
              <figcaption class="gallery-caption">
                <span class="caption-index">Fig. 05 · Experimental Observation</span>
                <span class="caption-text">
                  Connecting theoretical equations with tangible optical and physical demonstrations.
                </span>
              </figcaption>
            </figure>
          </div>
        </div>
      </section>

      <!-- ===================================================================
           11. STUDY TIPS SECTION (Asymmetric Editorial Layout + Focus Timer)
           =================================================================== -->
      <section class="study-tips-section section-padding" id="study-tips" aria-labelledby="study-tips-heading">
        <div class="container study-tips-asymmetric-grid">
          <!-- Left Column: Editorial Manifesto, Pull Quote & Interactive Study Session Timer -->
          <div class="tips-manifesto-column">
            <p class="section-kicker">07 / EVIDENCE-BASED METHODOLOGY</p>
            <h2 id="study-tips-heading" class="section-title">
              Habits that compound over a semester.
            </h2>
            <p class="tips-lead">
              Effective scholarship is rarely the result of marathon last-minute cramming. It relies on structured intervals, deliberate retrieval practice, and systematic review.
            </p>

            <!-- Mandatory Motivational Quote -->
            <blockquote class="editorial-pullquote">
              <p class="pullquote-text">
                “Small progress every day leads to big results.”
              </p>
              <footer class="pullquote-footer">
                — Core Principle of Incremental Mastery
              </footer>
            </blockquote>

            <!-- Interactive Study Focus Timer Widget -->
            <div class="focus-timer-panel" aria-label="Interactive Study Session Timer">
              <div class="timer-header">
                <span class="timer-kicker">
                  <span class="broadcast-live-dot" aria-hidden="true"></span>
                  INTERACTIVE STUDY SESSION TIMER
                </span>
                <span class="timer-mode-label" id="timer-mode-status">25-Min Focus Block</span>
              </div>
              <div class="timer-display-row">
                <div class="timer-radial-readout">
                  <svg class="timer-ring-svg" viewBox="0 0 64 64" aria-hidden="true">
                    <circle
                      class="timer-ring-track"
                      cx="32"
                      cy="32"
                      r="26"
                      fill="none"
                      stroke="rgba(228, 237, 229, 0.16)"
                      stroke-width="4"
                    />
                    <circle
                      class="timer-ring-progress"
                      id="timer-ring-circle"
                      cx="32"
                      cy="32"
                      r="26"
                      fill="none"
                      stroke="#F2A65A"
                      stroke-width="4"
                      stroke-linecap="round"
                      stroke-dasharray="163.36"
                      stroke-dashoffset="0"
                    />
                  </svg>
                  <div class="timer-digits" id="timer-display" aria-live="off">25:00</div>
                </div>
                <div class="timer-controls">
                  <button type="button" class="btn btn-primary btn-sm" id="timer-start-btn">
                    Start Session
                  </button>
                  <button type="button" class="btn btn-secondary btn-sm" id="timer-reset-btn">
                    Reset
                  </button>
                </div>
              </div>
              <div class="timer-preset-row" role="group" aria-label="Select study timer duration">
                <button type="button" class="timer-preset-btn active" data-minutes="25">
                  25m Focus
                </button>
                <button type="button" class="timer-preset-btn" data-minutes="5">
                  5m Short Break
                </button>
                <button type="button" class="timer-preset-btn" data-minutes="50">
                  50m Deep Seminar
                </button>
              </div>
            </div>
          </div>

          <!-- Right Column: Staggered Editorial Numbered Steps (Non-generic layout) -->
          <div class="tips-steps-column">
            <!-- Tip 1: Plan your study sessions -->
            <article class="tip-editorial-row">
              <div class="tip-number-col">
                <span class="tip-step-num">01</span>
              </div>
              <div class="tip-content-col">
                <div class="resource-meta">
                  <span>Preparation</span>
                  <span aria-hidden="true">·</span>
                  <span>Time Architecture</span>
                </div>
                <h3 class="tip-title">Plan your study sessions</h3>
                <p class="tip-description">
                  Define a concrete, measurable objective before opening a textbook — such as solving five integration-by-parts problems or outlining three body paragraphs — rather than scheduling vague hours of “studying.”
                </p>
                <p class="tip-action-note">
                  <strong>Actionable habit:</strong> Write your top two study deliverables on an index card the evening before.
                </p>
              </div>
            </article>

            <!-- Tip 2: Take short breaks -->
            <article class="tip-editorial-row">
              <div class="tip-number-col">
                <span class="tip-step-num">02</span>
              </div>
              <div class="tip-content-col">
                <div class="resource-meta">
                  <span>Cognitive Recovery</span>
                  <span aria-hidden="true">·</span>
                  <span>25 / 5 Cadence</span>
                </div>
                <h3 class="tip-title">Take short breaks</h3>
                <p class="tip-description">
                  Sustained executive attention fatigues after 25 to 45 minutes. Stepping away from screens for five minutes to stretch, hydrate, or look out a window allows working memory to consolidate new neural pathways.
                </p>
                <p class="tip-action-note">
                  <strong>Actionable habit:</strong> Pair every 25-minute focus sprint with a 5-minute screen-free walk.
                </p>
              </div>
            </article>

            <!-- Tip 3: Practice active recall -->
            <article class="tip-editorial-row">
              <div class="tip-number-col">
                <span class="tip-step-num">03</span>
              </div>
              <div class="tip-content-col">
                <div class="resource-meta">
                  <span>Retrieval Practice</span>
                  <span aria-hidden="true">·</span>
                  <span>High-Retention Method</span>
                </div>
                <h3 class="tip-title">Practice active recall</h3>
                <p class="tip-description">
                  Close your notes and test yourself by reconstructing proofs, sketching system diagrams from memory, or answering practice questions without looking at worked solutions first.
                </p>
                <p class="tip-action-note">
                  <strong>Actionable habit:</strong> Turn every section heading in your notebook into a direct question and quiz yourself aloud.
                </p>
              </div>
            </article>

            <!-- Tip 4: Review your notes regularly -->
            <article class="tip-editorial-row">
              <div class="tip-number-col">
                <span class="tip-step-num">04</span>
              </div>
              <div class="tip-content-col">
                <div class="resource-meta">
                  <span>Spaced Repetition</span>
                  <span aria-hidden="true">·</span>
                  <span>Long-Term Mastery</span>
                </div>
                <h3 class="tip-title">Review your notes regularly</h3>
                <p class="tip-description">
                  Revisit and condense your lecture notes at expanding intervals — 24 hours, 3 days, 7 days, and 21 days after initial exposure — to flatten the Ebbinghaus forgetting curve before exam week arrives.
                </p>
                <p class="tip-action-note">
                  <strong>Actionable habit:</strong> Dedicate 20 minutes every Friday afternoon to distilling the week’s raw notes into a one-page synthesis sheet.
                </p>
              </div>
            </article>
          </div>
        </div>
      </section>
    </main>

    <!-- =====================================================================
         12. FOOTER
         ===================================================================== -->
    <footer class="site-footer">
      <div class="container">
        <div class="footer-grid">
          <!-- Column 1: Brand & Platform Description -->
          <div class="footer-brand-col">
            <a href="#home" class="footer-wordmark">LearnSpace</a>
            <p class="footer-tagline">Learn smarter. Grow further.</p>
            <p class="footer-description">
              An open student learning resource platform curating peer-reviewed study guides, lecture notes, multimedia seminars, and evidence-based academic habits.
            </p>
            <div class="footer-contact-box">
              <p class="footer-contact-label">Academic Desk Contact (Placeholder):</p>
              <p class="footer-contact-value">
                academic-desk@learnspace.example.edu (Placeholder)
              </p>
            </div>
          </div>

          <!-- Column 2: Quick Navigation Links -->
          <div class="footer-links-col">
            <h3 class="footer-col-title">Quick Navigation</h3>
            <ul class="footer-links-list">
              <li><a href="#home">Home</a></li>
              <li><a href="#categories">Subject Categories</a></li>
              <li><a href="#resources">Featured Study Resources</a></li>
              <li><a href="#latest-materials">Latest Study Materials</a></li>
              <li><a href="#media-library">Multimedia Library</a></li>
              <li><a href="#gallery">Study Spaces Gallery</a></li>
              <li><a href="#updates">Campus &amp; Learning Updates</a></li>
              <li><a href="#study-tips">Study Tips &amp; Focus Timer</a></li>
            </ul>
          </div>

          <!-- Column 3: Learning Categories -->
          <div class="footer-links-col">
            <h3 class="footer-col-title">Learning Categories</h3>
            <ul class="footer-links-list">
              <li>
                <a href="#resources" data-filter-trigger="Mathematics">Mathematics</a>
              </li>
              <li>
                <a href="#resources" data-filter-trigger="Computer Science">Computer Science</a>
              </li>
              <li>
                <a href="#resources" data-filter-trigger="Science">Science</a>
              </li>
              <li>
                <a href="#resources" data-filter-trigger="Literature & Language">Literature &amp; Language</a>
              </li>
            </ul>
          </div>

          <!-- Column 4: Useful External Educational Links -->
          <div class="footer-links-col">
            <h3 class="footer-col-title">External Educational Links</h3>
            <ul class="footer-links-list">
              <li>
                <a href="https://ocw.mit.edu" target="_blank" rel="noopener noreferrer">
                  MIT OpenCourseWare ↗
                </a>
              </li>
              <li>
                <a href="https://www.khanacademy.org" target="_blank" rel="noopener noreferrer">
                  Khan Academy ↗
                </a>
              </li>
              <li>
                <a href="https://openstax.org" target="_blank" rel="noopener noreferrer">
                  OpenStax Textbooks ↗
                </a>
              </li>
              <li>
                <a href="https://www.gutenberg.org" target="_blank" rel="noopener noreferrer">
                  Project Gutenberg ↗
                </a>
              </li>
              <li>
                <a href="https://arxiv.org" target="_blank" rel="noopener noreferrer">
                  arXiv Open Research Archive ↗
                </a>
              </li>
            </ul>
          </div>
        </div>

        <div class="footer-bottom">
          <p class="copyright-text">
            &copy; 2026 LearnSpace Student Learning Resource Platform. Crafted with semantic HTML5 and modern CSS3 for Week 1 Workshop.
          </p>
          <a href="#top" class="back-to-top-link">Back to top ↑</a>
        </div>
      </div>
    </footer>

    <!-- =====================================================================
         INTERACTIVE STUDY RESOURCE READER MODAL (<dialog>)
         ===================================================================== -->
    <dialog class="resource-reader-dialog" id="resource-reader-dialog" aria-labelledby="dialog-resource-title">
      <div class="dialog-inner">
        <div class="dialog-header">
          <div class="resource-meta" id="dialog-resource-meta">
            <span>Mathematics</span>
            <span aria-hidden="true">·</span>
            <span>PDF Study Guide</span>
          </div>
          <button
            type="button"
            class="dialog-close-btn"
            id="dialog-close-btn"
            aria-label="Close resource reader"
          >
            Close ✕
          </button>
        </div>

        <div class="dialog-body">
          <h2 id="dialog-resource-title" class="dialog-title">
            Mathematics Formula Guide
          </h2>
          <p id="dialog-resource-summary" class="dialog-summary">
            Complete reference sheet covering differentiation, integration identities, and series expansions.
          </p>
          <div id="dialog-resource-content" class="dialog-rich-content"></div>
        </div>

        <div class="dialog-footer">
          <button
            type="button"
            class="btn btn-secondary btn-sm"
            id="dialog-bookmark-btn"
          >
            Save to Study List
          </button>
          <button
            type="button"
            class="btn btn-primary btn-sm"
            id="dialog-done-btn"
          >
            Done Reading
          </button>
        </div>
      </div>
    </dialog>

    <!-- Main Interactive Script -->
    <script src="script.js" defer></script>
  </body>
</html>
