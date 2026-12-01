<?php
$pageTitle = 'AI Security Conference | Home';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

$confInfo = [
    'title' => 'AI Security Conference',
    'theme' => 'AI x CYBERSECURITY',
    'dates' => '17–21 January 2027',
    'event_start' => '2027-01-17T09:00:00',
    'venue_name' => 'University Conference Center',
    'location' => 'Constantine, Algeria',
    'description' => 'Securing intelligent systems for a safer digital future. Five days of keynotes, technical tracks, hands-on workshops, and security exchange connecting students, researchers, and practitioners.',
    'context_text' => 'Artificial intelligence, large language models, and autonomous agents are rapidly integrating into healthcare, finance, cloud platforms, and critical national infrastructure. While these systems unlock major capabilities, they also expand the cyber attack surface across training pipelines, model weights, APIs, and decision workflows. AI Security Conference 2027 addresses the urgent need to understand, test, and harden intelligent systems against emerging adversarial threats.',
    'objectives_text' => 'Bridge academic cybersecurity research with hands-on defensive engineering over five intensive days. Participants will learn systematic threat modeling for AI systems, evaluate model robustness against evasion and poisoning attacks, design reliable guardrails for generative models, and exchange reproducible security methodologies across universities and industry teams.',
    'audience_text' => 'Designed for computer science and cybersecurity engineering students, academic researchers, faculty members, SOC and application security analysts, machine learning engineers, and technology leaders seeking actionable practices in AI defense and trustworthy deployment.',
    'topics_text' => 'Adversarial machine learning and robustness verification; LLM security, prompt injection, and autonomous agent guardrails; training data poisoning and backdoor detection; privacy-preserving AI (federated learning and differential privacy); red-teaming frameworks, model auditing, and secure MLOps pipelines.'
];

$organizers = [
    [
        'name' => 'Ayoub Barour',
        'role' => 'Organizing Committee · Ing 3 Security',
        'institution' => 'University of Constantine 2',
        'photo' => ''
    ],
    [
        'name' => 'Anis Mouhamed Djaiz',
        'role' => 'Organizing Committee · Ing 3 Security',
        'institution' => 'University of Constantine 2',
        'photo' => ''
    ],
    [
        'name' => 'Ayoub Khellaf',
        'role' => 'Organizing Committee · Ing 3 Security',
        'institution' => 'University of Constantine 2',
        'photo' => ''
    ],
    [
        'name' => 'Amir Amireche',
        'role' => 'Organizing Committee · Ing 3 Security',
        'institution' => 'University of Constantine 2',
        'photo' => ''
    ],
    [
        'name' => 'Mouatez Kouider Imad Eddine',
        'role' => 'Organizing Committee · Ing 3 Security',
        'institution' => 'University of Constantine 2',
        'photo' => ''
    ]
];

if (isset($pdo) && $pdo instanceof PDO) {
    try {
        $stmtInfo = $pdo->query("SELECT * FROM conference_info LIMIT 1");
        $rowInfo = $stmtInfo ? $stmtInfo->fetch(PDO::FETCH_ASSOC) : false;
        if ($rowInfo) {
            $confInfo = array_merge($confInfo, array_filter($rowInfo, static fn($v) => $v !== null && $v !== ''));
        }

        $rawDateSource = $rowInfo['event_start']
            ?? $rowInfo['start_datetime']
            ?? $rowInfo['start_date']
            ?? $rowInfo['date_debut']
            ?? $rowInfo['dates']
            ?? '';

        if ($rawDateSource !== '') {
            $normalizedDate = preg_replace('/\s*[–-]\s*\d{1,2}(?:\s+[A-Za-z]+)?(?:\s+\d{4})?.*$/', '', trim((string) $rawDateSource));
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $normalizedDate)) {
                $normalizedDate .= 'T09:00:00';
            }
            $parsedTs = strtotime($normalizedDate);
            if ($parsedTs !== false) {
                $confInfo['event_start'] = date('Y-m-d\TH:i:s', $parsedTs);
            }
        }

        $stmtOrg = $pdo->query("SELECT * FROM organisateurs ORDER BY id ASC");
        $rowsOrg = $stmtOrg ? $stmtOrg->fetchAll(PDO::FETCH_ASSOC) : [];
        if (!empty($rowsOrg)) {
            $organizers = $rowsOrg;
        }
    } catch (Throwable $e) {
        // Fallback defaults remain active if tables are empty or not yet initialized
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<main>
  <section class="hero-section">
    <div class="page-wrap hero-grid">
      <div>
        <span class="hero-badge"><?php echo htmlspecialchars($confInfo['theme'], ENT_QUOTES, 'UTF-8'); ?></span>
        <h1 class="hero-heading"><?php echo htmlspecialchars($confInfo['title'], ENT_QUOTES, 'UTF-8'); ?></h1>
        <p class="hero-text"><?php echo htmlspecialchars($confInfo['description'], ENT_QUOTES, 'UTF-8'); ?></p>
        <div class="hero-buttons">
          <a href="register.php" class="btn-primary">Register Now</a>
          <a href="program.php" class="btn-secondary">Explore Program</a>
        </div>
      </div>

      <aside class="hero-panel">
        <div class="meta-list">
          <div class="meta-item">
            <span class="meta-label">Dates</span>
            <span class="meta-value"><?php echo htmlspecialchars($confInfo['dates'], ENT_QUOTES, 'UTF-8'); ?></span>
          </div>
          <div class="meta-item">
            <span class="meta-label">Venue</span>
            <span class="meta-value"><?php echo htmlspecialchars($confInfo['venue_name'], ENT_QUOTES, 'UTF-8'); ?></span>
          </div>
          <div class="meta-item">
            <span class="meta-label">Location</span>
            <span class="meta-value"><?php echo htmlspecialchars($confInfo['location'], ENT_QUOTES, 'UTF-8'); ?></span>
          </div>
        </div>

        <div id="eventTimer" class="countdown-box" data-target="<?php echo htmlspecialchars($confInfo['event_start'], ENT_QUOTES, 'UTF-8'); ?>">
          <div class="countdown-title">Starts In</div>
          <div class="countdown-grid">
            <div class="time-cell">
              <span id="daysCount" class="time-num">00</span>
              <span class="time-unit">Days</span>
            </div>
            <div class="time-cell">
              <span id="hoursCount" class="time-num">00</span>
              <span class="time-unit">Hours</span>
            </div>
            <div class="time-cell">
              <span id="minsCount" class="time-num">00</span>
              <span class="time-unit">Min</span>
            </div>
            <div class="time-cell">
              <span id="secsCount" class="time-num">00</span>
              <span class="time-unit">Sec</span>
            </div>
          </div>
        </div>
      </aside>
    </div>
  </section>

  <section class="content-section">
    <div class="page-wrap">
      <div class="section-header">
        <span class="section-tag">Detailed Presentation</span>
        <h2 class="section-heading">Conference Overview</h2>
        <p class="section-lead">
          Context, scientific and educational objectives, target audience, and key technical topics covered during the five-day event.
        </p>
      </div>

      <div class="overview-grid">
        <article class="info-card">
          <h3 class="card-title">Context</h3>
          <p class="card-text"><?php echo htmlspecialchars($confInfo['context_text'], ENT_QUOTES, 'UTF-8'); ?></p>
        </article>

        <article class="info-card">
          <h3 class="card-title">Scientific &amp; Educational Objectives</h3>
          <p class="card-text"><?php echo htmlspecialchars($confInfo['objectives_text'], ENT_QUOTES, 'UTF-8'); ?></p>
        </article>

        <article class="info-card">
          <h3 class="card-title">Target Audience</h3>
          <p class="card-text"><?php echo htmlspecialchars($confInfo['audience_text'], ENT_QUOTES, 'UTF-8'); ?></p>
        </article>

        <article class="info-card">
          <h3 class="card-title">Topics Covered</h3>
          <p class="card-text"><?php echo htmlspecialchars($confInfo['topics_text'], ENT_QUOTES, 'UTF-8'); ?></p>
        </article>
      </div>
    </div>
  </section>

  <section class="content-section section-alt">
    <div class="page-wrap">
      <div class="section-header">
        <span class="section-tag">Organizing Committee</span>
        <h2 class="section-heading">Organizing Team</h2>
        <p class="section-lead">
          Computer security engineering students from University of Constantine 2 coordinating the conference.
        </p>
      </div>

      <div class="team-grid">
        <?php foreach ($organizers as $member): ?>
          <?php
            $fullName = $member['name'] ?? ($member['full_name'] ?? 'Organizer');
            $role = $member['role'] ?? 'Organizing Committee · Ing 3 Security';
            $org = $member['institution'] ?? ($member['organization'] ?? 'University of Constantine 2');
            $photo = $member['photo'] ?? '';
            $parts = preg_split('/\s+/', trim($fullName));
            $initials = strtoupper(substr($parts[0] ?? 'A', 0, 1) . substr($parts[1] ?? ($parts[0] ?? 'C'), 0, 1));
          ?>
          <article class="member-card">
            <?php if (!empty($photo)): ?>
              <img src="<?php echo htmlspecialchars($photo, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8'); ?>" class="member-avatar">
            <?php else: ?>
              <div class="member-avatar"><?php echo htmlspecialchars($initials, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <div>
              <h3 class="member-name"><?php echo htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8'); ?></h3>
              <p class="member-role"><?php echo htmlspecialchars($role, ENT_QUOTES, 'UTF-8'); ?></p>
              <p class="member-org"><?php echo htmlspecialchars($org, ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
