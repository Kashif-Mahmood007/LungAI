<?php
$prediction_result = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['image'])) {
    $file = $_FILES['image']['tmp_name'];

    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, "http://127.0.0.1:5000/predict/classification");
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_POSTFIELDS, [
        'image' => new CURLFile($file)
    ]);

    $response = curl_exec($curl);
    curl_close($curl);

    $result = json_decode($response, true);
    $prediction_result = $result['prediction'] ?? "Please upload a clearer, well-lit image.";
    $prediction_result_description = $result['description'] ?? "";
    $confidence_score = $result['confidence'] ?? 0.0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>LungAI – Lung Disease Classification</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet" />
  <!-- Custom CSS -->
  <link rel="stylesheet" href="css/index.css" />
</head>
<body>

<!-- ════════════════════════════════════════════
     NAVBAR
════════════════════════════════════════════ -->
<nav id="topnav">
  <div class="nav-wrap">
    <a href="#home" class="brand-link">
      <div class="brand-mark"><i class="fas fa-lungs"></i></div>
      <div class="brand-name">Lung<span>AI</span></div>
    </a>
    <button class="hamburger" id="hmbg" aria-label="Menu"><i class="fas fa-bars" id="hmbgIco"></i></button>
    <ul class="nav-menu" id="navMenu">
      <li><a href="#home" class="active">Home</a></li>
      <li><a href="#about">About</a></li>
      <li><a href="#research">Research</a></li>
      <li><a href="#classify">Classify</a></li>
      <li><a href="#classify" class="nav-cta"><i class="fas fa-microscope"></i>&nbsp; Classify Now</a></li>
    </ul>
  </div>
</nav>

<!-- ════════════════════════════════════════════
     HERO
════════════════════════════════════════════ -->
<section class="hero" id="home">
  <div class="container">
    <div class="row align-items-center g-5">

      <!-- text -->
      <div class="col-lg-6">
        <div class="hero-pill"><div class="pulse-dot"></div> Masters Dissertation · AI Medical Imaging · 2025</div>
        <h1 class="hero-h1">
          Intelligent<br>
          <span class="tint">Lung Disease</span><br>
          Classification
        </h1>
        <p class="hero-sub">
          LungAI applies a fine-tuned deep convolutional neural network to chest X-ray images, instantly classifying them into one of six clinically significant pulmonary categories.
        </p>
        <div class="hero-actions">
          <a href="#classify" class="btn-primary-hero"><i class="fas fa-upload"></i> Upload Chest Scan</a>
          <a href="#about" class="btn-outline-hero"><i class="fas fa-book-open"></i> About the Research</a>
        </div>
        <div class="hero-kpi-row">
          <div class="kpi"><div class="kpi-val">97.4<sup>%</sup></div><div class="kpi-lbl">Test Accuracy</div></div>
          <div class="kpi-sep"></div>
          <div class="kpi"><div class="kpi-val">6</div><div class="kpi-lbl">Disease Classes</div></div>
          <div class="kpi-sep"></div>
          <div class="kpi"><div class="kpi-val">&lt;2<sup>s</sup></div><div class="kpi-lbl">Inference Time</div></div>
        </div>
      </div>

      <!-- visual card -->
      <div class="col-lg-6 hero-visual">
        <div class="vis-card">
          <div class="vc-badge"><i class="fas fa-robot me-1"></i> AI LIVE</div>
          <div class="scan-stage">
            <div class="scan-beam"></div>
            <svg class="lung-svg" viewBox="0 0 200 220" fill="none" xmlns="http://www.w3.org/2000/svg">

              <!-- Trachea -->
              <rect x="97" y="18" width="6" height="30" rx="3" fill="rgba(26,111,191,.55)"/>

              <!-- Left Bronchus -->
              <path d="M100 47 Q80 52 68 62" stroke="rgba(26,111,191,.5)" stroke-width="3" fill="none" stroke-linecap="round"/>

              <!-- Right Bronchus -->
              <path d="M100 47 Q120 52 132 62" stroke="rgba(14,165,181,.5)" stroke-width="3" fill="none" stroke-linecap="round"/>

              <!-- LEFT LUNG -->
              <path d="M68 62 C48 62, 28 75, 24 100 C18 130, 22 158, 35 175 C44 188, 58 192, 68 190 C78 188, 88 180, 92 168 C96 155, 96 140, 94 120 C92 100, 88 75, 68 62 Z"
                fill="rgba(26,111,191,.13)" stroke="rgba(26,111,191,.45)" stroke-width="2.2" stroke-linejoin="round"/>

              <!-- Left lung inner shading -->
              <path d="M68 72 C54 74, 40 85, 37 105 C33 128, 37 155, 48 170 C55 180, 66 184, 74 180 C82 175, 86 162, 87 148 C88 132, 85 105, 68 72 Z"
                fill="rgba(26,111,191,.06)"/>

              <!-- Left bronchial branches -->
              <path d="M68 62 Q65 85 62 105" stroke="rgba(26,111,191,.3)" stroke-width="1.5" fill="none" stroke-linecap="round"/>
              <path d="M65 88 Q54 98 46 108" stroke="rgba(26,111,191,.25)" stroke-width="1.2" fill="none" stroke-linecap="round"/>
              <path d="M63 110 Q52 120 44 132" stroke="rgba(26,111,191,.2)" stroke-width="1" fill="none" stroke-linecap="round"/>
              <path d="M64 128 Q58 140 55 152" stroke="rgba(26,111,191,.18)" stroke-width="1" fill="none" stroke-linecap="round"/>

              <!-- RIGHT LUNG -->
              <path d="M132 62 C152 62, 172 75, 176 100 C182 130, 178 158, 165 175 C156 188, 142 192, 132 190 C122 188, 112 180, 108 168 C104 155, 104 140, 106 120 C108 100, 112 75, 132 62 Z"
                fill="rgba(14,165,181,.13)" stroke="rgba(14,165,181,.45)" stroke-width="2.2" stroke-linejoin="round"/>

              <!-- Right lung inner shading -->
              <path d="M132 72 C146 74, 160 85, 163 105 C167 128, 163 155, 152 170 C145 180, 134 184, 126 180 C118 175, 114 162, 113 148 C112 132, 115 105, 132 72 Z"
                fill="rgba(14,165,181,.06)"/>

              <!-- Right bronchial branches -->
              <path d="M132 62 Q135 85 138 105" stroke="rgba(14,165,181,.3)" stroke-width="1.5" fill="none" stroke-linecap="round"/>
              <path d="M135 88 Q146 98 154 108" stroke="rgba(14,165,181,.25)" stroke-width="1.2" fill="none" stroke-linecap="round"/>
              <path d="M137 110 Q148 120 156 132" stroke="rgba(14,165,181,.2)" stroke-width="1" fill="none" stroke-linecap="round"/>
              <path d="M136 128 Q142 140 145 152" stroke="rgba(14,165,181,.18)" stroke-width="1" fill="none" stroke-linecap="round"/>

              <!-- Animated pulse dots (hilum) -->
              <circle cx="82" cy="90" r="4.5" fill="rgba(26,111,191,.55)">
                <animate attributeName="opacity" values=".5;1;.5" dur="2s" repeatCount="indefinite"/>
                <animate attributeName="r" values="4;5.5;4" dur="2s" repeatCount="indefinite"/>
              </circle>
              <circle cx="118" cy="90" r="4.5" fill="rgba(14,165,181,.55)">
                <animate attributeName="opacity" values="1;.5;1" dur="2s" repeatCount="indefinite"/>
                <animate attributeName="r" values="4;5.5;4" dur="2s" repeatCount="indefinite"/>
              </circle>

            </svg>
          </div>
          <div class="vc-tags">
            <div class="tag tag-mint"><i class="fas fa-check-circle"></i> Normal</div>
            <div class="tag tag-sky"><i class="fas fa-lungs"></i> Pneumonia</div>
            <div class="tag tag-amber"><i class="fas fa-biohazard"></i> Tuberculosis</div>
            <div class="tag tag-teal"><i class="fas fa-virus"></i> COVID-19</div>
            <div class="tag tag-sky"><i class="fas fa-disease"></i> Fibrosis</div>
            <div class="tag tag-teal"><i class="fas fa-droplet"></i> Pleural Effusion</div>
          </div>
          <div class="vc-timing"><i class="fas fa-clock"></i> Single prediction per scan &nbsp;·&nbsp; &lt;2 seconds</div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     FEATURES
════════════════════════════════════════════ -->
<section class="sec bg-white" id="features">
  <div class="container">
    <div class="text-center mb-5 sr">
      <div class="eyebrow"><i class="fas fa-sparkles"></i> Platform Capabilities</div>
      <h2 class="sec-title">Why <em>LungAI</em>?</h2>
      <span class="gradient-rule center"></span>
      <p class="lead-txt mx-auto">Built on deep convolutional neural networks, the platform delivers fast, accurate, single-class pulmonary classification from raw chest X-ray images.</p>
    </div>
    <div class="row g-4">
      <div class="col-sm-6 col-lg-3 sr d1">
        <div class="feat-card">
          <div class="fi fi-sky"><i class="fas fa-brain"></i></div>
          <div class="feat-title">Deep CNN Model</div>
          <p class="feat-desc">Fine-tuned ResNet backbone trained on thousands of chest X-rays, achieving 97.4% classification accuracy on the held-out test set.</p>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3 sr d2">
        <div class="feat-card">
          <div class="fi fi-teal"><i class="fas fa-bolt"></i></div>
          <div class="feat-title">Instant Prediction</div>
          <p class="feat-desc">Results arrive in under 2 seconds via a lightweight Flask REST API — no queuing, no waiting.</p>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3 sr d3">
        <div class="feat-card">
          <div class="fi fi-amber"><i class="fas fa-percent"></i></div>
          <div class="feat-title">Confidence Score</div>
          <p class="feat-desc">A calibrated softmax probability accompanies each prediction so you can immediately gauge model certainty.</p>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3 sr d4">
        <div class="feat-card">
          <div class="fi fi-navy"><i class="fas fa-layer-group"></i></div>
          <div class="feat-title">6-Class Taxonomy</div>
          <p class="feat-desc">Normal, Pneumonia, Tuberculosis, COVID-19, Pulmonary Fibrosis, and Pleural Effusion — one label per scan.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     ABOUT / RESEARCH DISSERTATION
════════════════════════════════════════════ -->
<section class="sec bg-mesh" id="about">
  <div class="container sr">
    <div class="diss-card">
      <div class="row align-items-center g-4">
        <div class="col-lg-8" id="research">
          <div class="diss-chip"><i class="fas fa-graduation-cap me-1"></i> Masters Dissertation · 2025</div>
          <h2>Lung Disease Classification Using Deep Learning on Chest X-Ray Imagery</h2>
          <p>
            LungAI is the practical output of a Masters-level dissertation investigating the application of transfer-learned convolutional neural networks to automated pulmonary pathology classification. The research examines data augmentation strategies, class-imbalance handling, and model interpretability — culminating in a production-ready web platform backed by a Flask inference API.
          </p>
          <div class="diss-metas">
            <div class="diss-meta">
              <i class="fas fa-user-graduate"></i>
              <div class="dm-text"><strong>Noman Rauf</strong><span>Researcher &amp; Developer</span></div>
            </div>
            <div class="diss-meta">
              <i class="fas fa-university"></i>
              <div class="dm-text"><strong>Masters Programme</strong><span>AI &amp; Medical Imaging</span></div>
            </div>
            <div class="diss-meta">
              <i class="fas fa-chart-bar"></i>
              <div class="dm-text"><strong>97.4% Accuracy</strong><span>ResNet-based CNN</span></div>
            </div>
            <div class="diss-meta">
              <i class="fas fa-layer-group"></i>
              <div class="dm-text"><strong>6 Output Classes</strong><span>Single-label classification</span></div>
            </div>
          </div>
        </div>
        <div class="col-lg-4 diss-avatar-wrap">
          <div class="diss-avatar"><i class="fas fa-user-tie"></i></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     MODEL PIPELINE
════════════════════════════════════════════ -->
<section class="sec bg-white">
  <div class="container">
    <div class="text-center mb-5 sr">
      <div class="eyebrow"><i class="fas fa-cogs"></i> Under the Hood</div>
      <h2 class="sec-title">Model <em>Pipeline</em></h2>
      <span class="gradient-rule center"></span>
    </div>
    <div class="pipe-row mb-5 sr">
      <div class="pipe-step"><i class="fas fa-image" style="color:var(--sky)"></i><div class="ps-lbl">Input X-Ray</div><div class="ps-sub">PNG / JPG</div></div>
      <div class="pipe-arrow"><i class="fas fa-chevron-right"></i></div>
      <div class="pipe-step"><i class="fas fa-crop-alt" style="color:var(--teal)"></i><div class="ps-lbl">Preprocess</div><div class="ps-sub">Resize · Normalise</div></div>
      <div class="pipe-arrow"><i class="fas fa-chevron-right"></i></div>
      <div class="pipe-step"><i class="fas fa-brain" style="color:var(--sky)"></i><div class="ps-lbl">ResNet CNN</div><div class="ps-sub">Feature Extraction</div></div>
      <div class="pipe-arrow"><i class="fas fa-chevron-right"></i></div>
      <div class="pipe-step"><i class="fas fa-sitemap" style="color:var(--amber)"></i><div class="ps-lbl">FC Classifier</div><div class="ps-sub">Softmax · 6 classes</div></div>
      <div class="pipe-arrow"><i class="fas fa-chevron-right"></i></div>
      <div class="pipe-step"><i class="fas fa-poll-h" style="color:var(--teal)"></i><div class="ps-lbl">Prediction + %</div><div class="ps-sub">JSON via Flask API</div></div>
    </div>
    <div class="row g-3 sr">
      <div class="col-6 col-md-3">
        <div class="feat-card text-center" style="padding:1.5rem 1rem;">
          <div style="font-family:'DM Serif Display',serif;font-size:2.2rem;color:var(--sky);line-height:1;">97.4<sup style="font-size:.9rem;">%</sup></div>
          <div style="font-size:.72rem;color:var(--text-soft);margin-top:.3rem;">Test Accuracy</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="feat-card text-center" style="padding:1.5rem 1rem;">
          <div style="font-family:'DM Serif Display',serif;font-size:2.2rem;color:var(--sky);line-height:1;">6</div>
          <div style="font-size:.72rem;color:var(--text-soft);margin-top:.3rem;">Output Classes</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="feat-card text-center" style="padding:1.5rem 1rem;">
          <div style="font-family:'DM Serif Display',serif;font-size:2.2rem;color:var(--sky);line-height:1;">&lt;2<sup style="font-size:.9rem;">s</sup></div>
          <div style="font-size:.72rem;color:var(--text-soft);margin-top:.3rem;">Inference Time</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="feat-card text-center" style="padding:1.5rem 1rem;">
          <div style="font-family:'DM Serif Display',serif;font-size:2.2rem;color:var(--sky);line-height:1;">224<sup style="font-size:.9rem;">px</sup></div>
          <div style="font-size:.72rem;color:var(--text-soft);margin-top:.3rem;">Input Resolution</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     DETECTABLE CLASSES
════════════════════════════════════════════ -->
<section class="sec bg-mesh">
  <div class="container">
    <div class="text-center mb-5 sr">
      <div class="eyebrow"><i class="fas fa-list-ul"></i> Classification Taxonomy</div>
      <h2 class="sec-title">Six <em>Detectable</em> Conditions</h2>
      <span class="gradient-rule center"></span>
      <p class="lead-txt mx-auto mt-1">Every scan is assigned exactly one label from the following six clinically defined categories.</p>
    </div>
    <div class="row g-4">
      <div class="col-sm-6 col-lg-4 sr d1">
        <div class="class-card">
          <div class="cc-top"><div class="cc-emoji">✅</div><div><div class="cc-name">Normal / Healthy</div><span class="cc-badge cb-green">Healthy</span></div></div>
          <p class="cc-desc">No significant pulmonary pathology detected. Lung fields appear clear with no consolidation, infiltration, or effusion on the chest X-ray.</p>
        </div>
      </div>
      <div class="col-sm-6 col-lg-4 sr d2">
        <div class="class-card">
          <div class="cc-top"><div class="cc-emoji">🫁</div><div><div class="cc-name">Pneumonia</div><span class="cc-badge cb-orange">High Risk</span></div></div>
          <p class="cc-desc">Bacterial or viral lung infection producing alveolar consolidation, lobar opacification, or diffuse infiltrates visible on imaging.</p>
        </div>
      </div>
      <div class="col-sm-6 col-lg-4 sr d3">
        <div class="class-card">
          <div class="cc-top"><div class="cc-emoji">🔬</div><div><div class="cc-name">Tuberculosis</div><span class="cc-badge cb-red">Critical</span></div></div>
          <p class="cc-desc">Mycobacterial infection presenting with upper-lobe infiltrates, cavitations, and hilar lymphadenopathy on chest X-ray.</p>
        </div>
      </div>
      <div class="col-sm-6 col-lg-4 sr d1">
        <div class="class-card">
          <div class="cc-top"><div class="cc-emoji">🦠</div><div><div class="cc-name">COVID-19 Pneumonia</div><span class="cc-badge cb-orange">Moderate–High</span></div></div>
          <p class="cc-desc">Bilateral peripheral ground-glass opacities and consolidation characteristic of SARS-CoV-2 related pneumonitis.</p>
        </div>
      </div>
      <div class="col-sm-6 col-lg-4 sr d2">
        <div class="class-card">
          <div class="cc-top"><div class="cc-emoji">🫧</div><div><div class="cc-name">Pulmonary Fibrosis</div><span class="cc-badge cb-teal">Chronic</span></div></div>
          <p class="cc-desc">Progressive scarring of the lung parenchyma shown as bilateral reticular opacities and honeycombing patterns.</p>
        </div>
      </div>
      <div class="col-sm-6 col-lg-4 sr d3">
        <div class="class-card">
          <div class="cc-top"><div class="cc-emoji">💧</div><div><div class="cc-name">Pleural Effusion</div><span class="cc-badge cb-blue">Monitoring Required</span></div></div>
          <p class="cc-desc">Fluid in the pleural space producing blunting of costophrenic angles and a meniscal-shaped opacity on upright X-rays.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     STATS BAND
════════════════════════════════════════════ -->
<div class="stats-band">
  <div class="container">
    <div class="row">
      <div class="col-6 col-md-3 sr d1"><div class="stat-blk"><div class="sb-num">97.4<em>%</em></div><div class="sb-lbl"><i class="fas fa-check-circle me-1" style="color:var(--teal);"></i> Classification Accuracy</div></div></div>
      <div class="col-6 col-md-3 sr d2"><div class="stat-blk"><div class="sb-num">6<em>+</em></div><div class="sb-lbl"><i class="fas fa-list me-1" style="color:var(--teal);"></i> Pathology Classes</div></div></div>
      <div class="col-6 col-md-3 sr d3"><div class="stat-blk"><div class="sb-num">&lt;2<em>s</em></div><div class="sb-lbl"><i class="fas fa-bolt me-1" style="color:var(--teal);"></i> Inference Latency</div></div></div>
      <div class="col-6 col-md-3 sr d4"><div class="stat-blk"><div class="sb-num">1<em>×</em></div><div class="sb-lbl"><i class="fas fa-crosshairs me-1" style="color:var(--teal);"></i> Prediction Per Scan</div></div></div>
    </div>
  </div>
</div>

<!-- ════════════════════════════════════════════
     CLASSIFICATION TOOL
════════════════════════════════════════════ -->
<section class="classify-section" id="classify">
  <div class="container">
    <div class="text-center mb-5 sr">
      <div class="eyebrow"><i class="fas fa-microscope"></i> AI Diagnostic Tool</div>
      <h2 class="sec-title">Upload &amp; <em>Classify</em></h2>
      <span class="gradient-rule center"></span>
      <p class="lead-txt mx-auto mt-1">
        Upload a chest X-ray. The deep learning model will classify it into one of six pulmonary conditions and return a confidence score.
      </p>
    </div>

    <div class="row g-4 align-items-start">

      <!-- ── UPLOAD COLUMN ── -->
      <div class="col-lg-6 sr">
        <form action="index.php" method="post" enctype="multipart/form-data" id="classifyForm" onsubmit="return false;">
          <div class="upload-zone" id="uploadZone" onclick="document.getElementById('fileInput').click()">

            <!-- Default UI -->
            <div class="upload-zone-inner" id="defaultUI">
              <div class="upl-icon"><i class="fas fa-cloud-upload-alt"></i></div>
              <div class="upl-title">Drop your chest X-ray here</div>
              <p class="upl-hint">Supports PNG, JPG, JPEG &nbsp;·&nbsp; Max 20 MB</p>
              <button type="button" class="btn-browse" onclick="event.stopPropagation();document.getElementById('fileInput').click()">
                <i class="fas fa-folder-open"></i> Browse Files
              </button>
            </div>

            <!-- Preview after file chosen -->
            <div id="previewWrap">
              <img id="previewImg" src="" alt="Scan preview" />
              <div class="preview-overlay">
                <span class="preview-name" id="previewName"></span>
                <span class="preview-change" onclick="event.stopPropagation();document.getElementById('fileInput').click()">Change</span>
              </div>
            </div>

            <input type="file" name="image" id="fileInput" accept="image/*" required />
          </div>

          <button type="submit" class="btn-analyse" id="analyseBtn" style="display:none;">
            <i class="fas fa-microscope"></i> Analyse Lung Scan
          </button>
        </form>

        <div style="background:var(--sky-pale);border-radius:var(--r-sm);padding:.85rem 1rem;margin-top:.9rem;font-size:.75rem;color:var(--text-mid);">
          <i class="fas fa-info-circle me-1" style="color:var(--sky);"></i>
          <strong style="color:var(--navy);">How it works:</strong>
          Your image is sent to a Flask API at
          <code style="background:#fff;padding:1px 5px;border-radius:4px;color:var(--sky);font-size:.72rem;">127.0.0.1:5000/predict/classification</code>
          which returns <code style="background:#fff;padding:1px 4px;border-radius:4px;color:var(--sky);font-size:.72rem;">prediction</code>,
          <code style="background:#fff;padding:1px 4px;border-radius:4px;color:var(--sky);font-size:.72rem;">description</code>, and
          <code style="background:#fff;padding:1px 4px;border-radius:4px;color:var(--sky);font-size:.72rem;">confidence</code>.
        </div>
      </div>

      <!-- ── RESULT COLUMN ── -->
      <div class="col-lg-6 sr d2">

        <!-- RESULT PANEL — display toggled by PHP -->
        <div class="result-panel" id="resultPanel" style="<?php echo !empty($prediction_result) ? 'display:block;' : 'display:none;' ?>">
          <div class="rp-header">
            <div class="rph-icon"><i class="fas fa-lungs"></i></div>
            <div>
              <div class="rph-title">Classification Result</div>
              <div class="rph-sub">Deep learning analysis complete &nbsp;·&nbsp; Not a clinical diagnosis</div>
            </div>
            <div class="rph-done"><i class="fas fa-check me-1"></i>DONE</div>
          </div>

          <div class="rp-body">

            <?php if (!empty($prediction_result) && isset($result['prediction'])): ?>
              <!-- SUCCESSFUL PREDICTION -->
              <div class="pred-card">
                <div class="pc-icon"><i class="fas fa-diagnoses"></i></div>
                <div>
                  <div class="pc-name"><?php echo htmlspecialchars($prediction_result); ?></div>
                  <p class="pc-desc"><?php echo htmlspecialchars($prediction_result_description); ?></p>
                </div>
              </div>

              <!-- Confidence bar -->
              <div class="conf-wrap">
                <div class="conf-row">
                  <span class="conf-lbl">Model Confidence</span>
                  <strong class="conf-pct"><?php echo round($confidence_score * 100); ?>%</strong>
                </div>
                <div class="conf-track">
                  <div class="conf-fill"
                       style="width:<?php echo ($confidence_score * 100); ?>%"
                       data-width="<?php echo round($confidence_score * 100); ?>%">
                  </div>
                </div>
              </div>

            <?php elseif (!empty($prediction_result)): ?>
              <!-- UNRECOGNISED / ERROR STATE -->
              <div class="pred-error-card">
                <div class="pec-icon"><i class="fas fa-exclamation-triangle"></i></div>
                <div>
                  <div class="pec-title">Unable to Classify</div>
                  <p class="pec-desc"><?php echo htmlspecialchars($prediction_result); ?></p>
                </div>
              </div>
            <?php endif; ?>

            <div class="result-disclaimer">
              <strong>Important:</strong> This AI output is for academic research and informational purposes only.
              It does not constitute a clinical diagnosis. Always consult a qualified radiologist or physician.
            </div>

            <button type="button" class="btn-retry" onclick="resetTool()"><i class="fas fa-redo"></i> Try Another Image</button>
          </div>
        </div>

        <!-- PLACEHOLDER — shown before any POST -->
        <div class="result-placeholder" id="resultPlaceholder" style="<?php echo empty($prediction_result) ? 'display:block;' : 'display:none;' ?>">
          <div style="display:flex;align-items:center;gap:.8rem;margin-bottom:1.2rem;">
            <div style="width:44px;height:44px;background:var(--sky-pale);border-radius:12px;display:flex;align-items:center;justify-content:center;color:var(--sky);font-size:1.1rem;"><i class="fas fa-poll-h"></i></div>
            <div>
              <div style="font-weight:700;color:var(--navy);">Awaiting Scan Upload</div>
              <div style="font-size:.73rem;color:var(--text-soft);">Results will appear here after classification</div>
            </div>
          </div>
          <div class="rph-item"><i class="fas fa-chevron-right"></i> Upload a chest X-ray to begin</div>
          <div class="rph-item"><i class="fas fa-chevron-right"></i> The AI identifies the most likely condition</div>
          <div class="rph-item"><i class="fas fa-chevron-right"></i> A confidence score and description are returned</div>
          <div class="rph-item"><i class="fas fa-chevron-right"></i> Exactly one class is predicted per scan</div>
        </div>

      </div>
    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     FOOTER
════════════════════════════════════════════ -->
<footer>
  <div class="container">
    <div class="row g-5">

      <div class="col-lg-4 col-md-6">
        <div class="ft-brand">
          <div class="ft-brand-ico"><i class="fas fa-lungs"></i></div>
          LungAI
        </div>
        <p class="ft-desc">
          LungAI is a Masters dissertation project applying deep convolutional neural networks to chest X-ray classification, supporting rapid identification of six pulmonary conditions via a real-time AI inference API.
        </p>
        <div class="soc-row">
          <a href="#" class="soc-btn" title="Twitter"><i class="fab fa-twitter"></i></a>
          <a href="#" class="soc-btn" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
          <a href="#" class="soc-btn" title="GitHub"><i class="fab fa-github"></i></a>
          <a href="#" class="soc-btn" title="ResearchGate"><i class="fas fa-flask"></i></a>
          <a href="#" class="soc-btn" title="Email"><i class="fas fa-envelope"></i></a>
        </div>
      </div>

      <div class="col-lg-2 col-md-6 col-6">
        <div class="ft-h">Quick Links</div>
        <ul class="ft-ul">
          <li><a href="#home"><i class="fas fa-chevron-right"></i> Home</a></li>
          <li><a href="#about"><i class="fas fa-chevron-right"></i> About</a></li>
          <li><a href="#research"><i class="fas fa-chevron-right"></i> Research</a></li>
          <li><a href="#features"><i class="fas fa-chevron-right"></i> Features</a></li>
          <li><a href="#classify"><i class="fas fa-chevron-right"></i> Classify</a></li>
        </ul>
      </div>

      <div class="col-lg-2 col-md-6 col-6">
        <div class="ft-h">Conditions</div>
        <ul class="ft-ul">
          <li><a href="#classify"><i class="fas fa-chevron-right"></i> Normal</a></li>
          <li><a href="#classify"><i class="fas fa-chevron-right"></i> Pneumonia</a></li>
          <li><a href="#classify"><i class="fas fa-chevron-right"></i> Tuberculosis</a></li>
          <li><a href="#classify"><i class="fas fa-chevron-right"></i> COVID-19</a></li>
          <li><a href="#classify"><i class="fas fa-chevron-right"></i> Fibrosis</a></li>
          <li><a href="#classify"><i class="fas fa-chevron-right"></i> Pleural Effusion</a></li>
        </ul>
      </div>

      <div class="col-lg-4 col-md-6">
        <div class="ft-h">Get in Touch</div>
        <div class="ft-contact-item">
          <div class="fti-ico"><i class="fas fa-user"></i></div>
          <div class="fti-txt"><strong>Researcher</strong>Noman Rauf · Masters Student</div>
        </div>
        <div class="ft-contact-item">
          <div class="fti-ico"><i class="fas fa-envelope"></i></div>
          <div class="fti-txt"><strong>Email</strong>noman.rauf@university.edu</div>
        </div>
        <div class="ft-contact-item">
          <div class="fti-ico"><i class="fas fa-university"></i></div>
          <div class="fti-txt"><strong>Institution</strong>Department of AI &amp; Computer Science</div>
        </div>
        <div class="ft-contact-item">
          <div class="fti-ico"><i class="fas fa-graduation-cap"></i></div>
          <div class="fti-txt"><strong>Dissertation</strong>Lung Disease Classification · 2025</div>
        </div>
      </div>

    </div>
  </div>

  <div class="ft-bar">
    <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
      <div class="ft-copy">&copy; 2026 <a href="#home">LungAI</a>. All rights reserved. &nbsp;|&nbsp; <a href="#">Disclaimer</a></div>
      <div class="ft-dev">Developed with <span style="color:#E53935;">♥</span> by <span>Noman Rauf</span></div>
    </div>
  </div>
</footer>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- PHP injects scroll-to-result trigger before external JS loads -->
<?php if (!empty($prediction_result)): ?>
<script>
  window.addEventListener('load', () => {
    const panel = document.getElementById('resultPanel');
    if (panel) panel.scrollIntoView({ behavior: 'smooth', block: 'center' });
    const fill = document.querySelector('.conf-fill');
    if (fill) {
      const target = fill.getAttribute('data-width') || fill.style.width;
      fill.style.width = '0%';
      requestAnimationFrame(() => { setTimeout(() => { fill.style.width = target; }, 120); });
    }
  });
</script>
<?php endif; ?>

<!-- Custom JS -->
<script src="js/index.js"></script>

</body>
</html>