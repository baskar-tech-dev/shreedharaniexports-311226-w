<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/inc/data.php';

$page_title = 'Contact & Request a Quotation (RFQ) | Sree Dharani Exports Tiruppur';
$page_desc = 'Start a B2B garment manufacturing inquiry, upload your tech pack, or schedule a factory visit at Sree Dharani Exports in Tiruppur, Tamil Nadu, India.';
$active_nav = 'contact';
$canonical_path = 'contact.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$preset_category = $_GET['category'] ?? '';
$preset_dept = $_GET['dept'] ?? '';
$preset_type = ($_GET['type'] ?? '') === 'visit' ? 'Factory Visit Inquiry' : 'Manufacturing RFQ';

$errors = [];
$success_ref = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    $honeypot = trim((string)($_POST['website_url'] ?? ''));

    if (!hash_equals($_SESSION['csrf_token'], (string)$token)) {
        $errors[] = 'Security validation failed. Please refresh and try again.';
    } elseif ($honeypot !== '') {
        $errors[] = 'Submission blocked as automated spam.';
    } else {
        $company = trim((string)($_POST['company'] ?? ''));
        $contact_name = trim((string)($_POST['contact_name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $country = trim((string)($_POST['country'] ?? ''));
        $phone = trim((string)($_POST['phone'] ?? ''));
        $buyer_type = trim((string)($_POST['buyer_type'] ?? ''));

        $category = trim((string)($_POST['category'] ?? ''));
        $garment_type = trim((string)($_POST['garment_type'] ?? ''));
        $fabric = trim((string)($_POST['fabric'] ?? ''));
        $description = trim((string)($_POST['description'] ?? ''));
        $customization = trim((string)($_POST['customization'] ?? ''));

        $quantity = trim((string)($_POST['quantity'] ?? ''));
        $moq_note = trim((string)($_POST['moq_note'] ?? ''));
        $timeline = trim((string)($_POST['timeline'] ?? ''));
        $sampling = trim((string)($_POST['sampling'] ?? ''));
        $frequency = trim((string)($_POST['frequency'] ?? ''));

        $comm_method = trim((string)($_POST['comm_method'] ?? 'Email'));
        $comments = trim((string)($_POST['comments'] ?? ''));
        $consent = isset($_POST['privacy_consent']);

        if ($company === '') $errors[] = 'Company name is required.';
        if ($contact_name === '') $errors[] = 'Contact person name is required.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid business email address is required.';
        if ($country === '') $errors[] = 'Country is required.';
        if ($category === '') $errors[] = 'Please select a product or inquiry category.';
        if (!$consent) $errors[] = 'Please accept the privacy consent checkbox to submit.';

        $saved_files = [];
        $allowed_ext = ['jpg', 'jpeg', 'png', 'webp', 'pdf', 'doc', 'docx', 'xls', 'xlsx'];
        $max_bytes = 5 * 1024 * 1024;
        $upload_dir = __DIR__ . '/data/rfq_uploads';
        if (!is_dir($upload_dir)) {
            @mkdir($upload_dir, 0755, true);
        }

        if (empty($errors) && !empty($_FILES['attachments']['name'][0])) {
            $count = min(count($_FILES['attachments']['name']), 5);
            for ($i = 0; $i < $count; $i++) {
                $err = $_FILES['attachments']['error'][$i];
                if ($err === UPLOAD_ERR_NO_FILE) continue;
                if ($err !== UPLOAD_ERR_OK) {
                    $errors[] = 'One of the uploaded files failed to upload.';
                    continue;
                }
                $orig = (string)$_FILES['attachments']['name'][$i];
                $size = (int)$_FILES['attachments']['size'][$i];
                $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
                if (!in_array($ext, $allowed_ext, true)) {
                    $errors[] = "Unsupported file type: .{$ext}";
                    continue;
                }
                if ($size > $max_bytes) {
                    $errors[] = "File exceeds 5 MB limit: {$orig}";
                    continue;
                }
                $safe_name = date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                if (move_uploaded_file($_FILES['attachments']['tmp_name'][$i], $upload_dir . '/' . $safe_name)) {
                    $saved_files[] = $safe_name;
                }
            }
        }

        if (empty($errors)) {
            $ref = 'MDE-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
            $record = [
                'reference' => $ref,
                'submitted_at' => date('c'),
                'buyer' => compact('company', 'contact_name', 'email', 'country', 'phone', 'buyer_type'),
                'product' => compact('category', 'garment_type', 'fabric', 'description', 'customization'),
                'order' => compact('quantity', 'moq_note', 'timeline', 'sampling', 'frequency'),
                'attachments' => $saved_files,
                'preferences' => compact('comm_method', 'comments'),
            ];

            $storage_file = __DIR__ . '/data/rfq_inquiries.json';
            $existing = [];
            if (is_file($storage_file)) {
                $decoded = json_decode((string)file_get_contents($storage_file), true);
                if (is_array($decoded)) $existing = $decoded;
            }
            $existing[] = $record;
            file_put_contents($storage_file, json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX);

            // Best-effort mail notification on configured production hosts
            $mail_subject = "[Sree Dharani Exports RFQ] {$ref} — {$company}";
            $mail_body = "Reference: {$ref}\nCompany: {$company}\nContact: {$contact_name}\nEmail: {$email}\nCountry: {$country}\nCategory: {$category}\nQuantity: {$quantity}\n\nDescription:\n{$description}\n";
            @mail(SITE_EMAIL, $mail_subject, $mail_body, "From: noreply@shreedharaniexports.com\r\nReply-To: {$email}");

            $success_ref = $ref;
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    }
}

include __DIR__ . '/inc/header.php';
?>

<section class="page-hero bg-orange">
  <div class="container page-hero-grid">
    <div class="reveal">
      <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> <span>Contact &amp; RFQ</span></div>
      <span class="eyebrow eyebrow-dark">International Buyer Desk</span>
      <h1 class="display-xl" style="margin-bottom:1rem;">Start a Manufacturing Partnership.</h1>
      <p class="lead" style="color:rgba(255,255,255,0.95);">Submit a structured Request for Quotation, upload tech packs or reference images, or schedule a factory visit in Tiruppur.</p>
    </div>
    <div class="page-hero-media reveal">
      <img src="assets/images/banner/home-ban1.jpg" alt="Sree Dharani Exports factory in Tiruppur">
    </div>
  </div>
</section>

<section class="section-pad bg-cool" id="rfq">
  <div class="container">
    <div class="rfq-shell">
          <?php if ($success_ref): ?>
            <div class="alert-success">
              <h2 class="display-md" style="margin-bottom:0.4rem;">Inquiry Received — <?= e($success_ref) ?></h2>
              <p style="margin:0;">Thank you for contacting Sree Dharani Exports. Your structured requirement has been recorded with reference <strong><?= e($success_ref) ?></strong>. Our team will review it and follow up via your preferred communication method.</p>
              <p style="margin:0.5rem 0 0; font-size:0.86rem;">Please note: submitting an RFQ does not constitute an instant quotation or confirmed delivery date.</p>
            </div>
          <?php endif; ?>

          <?php if (!empty($errors)): ?>
            <div class="alert-error">
              <strong>Please review the following:</strong>
              <ul style="margin:0.4rem 0 0; padding-left:1.2rem;">
                <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <form id="rfqForm" method="POST" action="contact.php#rfq" enctype="multipart/form-data" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
            <div style="display:none;" aria-hidden="true">
              <label>Website <input type="text" name="website_url" tabindex="-1" autocomplete="off"></label>
            </div>

            <div class="rfq-progress" aria-label="RFQ Progress">
              <div class="rfq-step-dot is-active"><div class="rfq-step-bar"></div><span>1. Buyer</span></div>
              <div class="rfq-step-dot"><div class="rfq-step-bar"></div><span>2. Product</span></div>
              <div class="rfq-step-dot"><div class="rfq-step-bar"></div><span>3. Order</span></div>
              <div class="rfq-step-dot"><div class="rfq-step-bar"></div><span>4. Files</span></div>
              <div class="rfq-step-dot"><div class="rfq-step-bar"></div><span>5. Submit</span></div>
            </div>

            <!-- STEP 1 -->
            <div class="rfq-step-panel is-active">
              <h2 class="display-md" style="margin-bottom:1.1rem;">Step 1: Buyer Profile</h2>
              <div class="form-grid-2">
                <div class="field"><label for="company">Company Name *</label><input id="company" name="company" required placeholder="e.g. Nordic Apparel GmbH"></div>
                <div class="field"><label for="contact_name">Contact Person *</label><input id="contact_name" name="contact_name" required placeholder="Full Name"></div>
                <div class="field"><label for="email">Business Email *</label><input id="email" type="email" name="email" required placeholder="buyer@company.com"></div>
                <div class="field"><label for="country">Country *</label><input id="country" name="country" required placeholder="e.g. Germany, UK, France"></div>
                <div class="field"><label for="phone">Phone / WhatsApp</label><input id="phone" name="phone" placeholder="+44 ..."></div>
                <div class="field">
                  <label for="buyer_type">Buyer Type</label>
                  <select id="buyer_type" name="buyer_type">
                    <option>Fashion Brand</option>
                    <option>Sourcing Company</option>
                    <option>Importer / Wholesaler</option>
                    <option>Retailer</option>
                    <option>Other</option>
                  </select>
                </div>
              </div>
              <div class="rfq-nav"><span></span><button type="button" class="btn btn-blue" data-rfq-next>Next: Product →</button></div>
            </div>

            <!-- STEP 2 -->
            <div class="rfq-step-panel">
              <h2 class="display-md" style="margin-bottom:1.1rem;">Step 2: Product Requirement</h2>
              <div class="form-grid-2">
                <div class="field">
                  <label for="category">Product / Inquiry Category *</label>
                  <select id="category" name="category" required>
                    <option value="">Select category...</option>
                    <option value="Men's Wear" <?= $preset_category === 'mens' ? 'selected' : '' ?>>Men's Wear</option>
                    <option value="Women's Wear" <?= $preset_category === 'womens' ? 'selected' : '' ?>>Women's Wear</option>
                    <option value="Kids Wear" <?= $preset_category === 'kids' ? 'selected' : '' ?>>Kids Wear</option>
                    <option value="Children's Wear" <?= $preset_category === 'children' ? 'selected' : '' ?>>Children's Wear</option>
                    <option value="Factory Visit Inquiry" <?= $preset_type === 'Factory Visit Inquiry' ? 'selected' : '' ?>>Factory Visit Inquiry</option>
                    <option value="Multiple Collections">Multiple Collections</option>
                  </select>
                </div>
                <div class="field"><label for="garment_type">Garment Type</label><input id="garment_type" name="garment_type" placeholder="e.g. Polo T-Shirt, Hoodie, Romper"></div>
                <div class="field"><label for="fabric">Fabric &amp; GSM Requirements</label><input id="fabric" name="fabric" placeholder="e.g. 100% Cotton Single Jersey, 180 GSM"></div>
                <div class="field"><label for="customization">Customization (Print / Embroidery / Labels)</label><input id="customization" name="customization" value="<?= e($preset_dept ? "Department inquiry: {$preset_dept}" : '') ?>" placeholder="e.g. Discharge print, Barudan embroidery"></div>
              </div>
              <div class="field"><label for="description">Product Description</label><textarea id="description" name="description" rows="4" placeholder="Share style count, sizing range, target colors, or compliance needs."></textarea></div>
              <div class="rfq-nav"><button type="button" class="btn btn-outline-ink" data-rfq-prev>← Back</button><button type="button" class="btn btn-blue" data-rfq-next>Next: Order Details →</button></div>
            </div>

            <!-- STEP 3 -->
            <div class="rfq-step-panel">
              <h2 class="display-md" style="margin-bottom:1.1rem;">Step 3: Order Details</h2>
              <div class="form-grid-2">
                <div class="field"><label for="quantity">Estimated Quantity</label><input id="quantity" name="quantity" placeholder="e.g. 2,000 pcs per style"></div>
                <div class="field"><label for="moq_note">Expected MOQ Discussion</label><input id="moq_note" name="moq_note" placeholder="Optional note on target MOQ"></div>
                <div class="field"><label for="timeline">Target Delivery Timeline</label><input id="timeline" name="timeline" placeholder="e.g. Q3 / Ex-factory preference"></div>
                <div class="field">
                  <label for="sampling">Sampling Requirement</label>
                  <select id="sampling" name="sampling">
                    <option>Need development samples</option>
                    <option>Need proto &amp; fit samples</option>
                    <option>Ready for bulk discussion</option>
                    <option>Not sure yet</option>
                  </select>
                </div>
                <div class="field">
                  <label for="frequency">Order Frequency</label>
                  <select id="frequency" name="frequency">
                    <option>One-time trial order</option>
                    <option>Seasonal collections</option>
                    <option>Ongoing replenishment</option>
                  </select>
                </div>
              </div>
              <div class="rfq-nav"><button type="button" class="btn btn-outline-ink" data-rfq-prev>← Back</button><button type="button" class="btn btn-blue" data-rfq-next>Next: Reference Files →</button></div>
            </div>

            <!-- STEP 4 -->
            <div class="rfq-step-panel">
              <h2 class="display-md" style="margin-bottom:1.1rem;">Step 4: Reference Files</h2>
              <div class="field">
                <label for="rfqFiles">Upload Tech Pack, Design Docs, or Reference Images (max 5 files, 5 MB each)</label>
                <input id="rfqFiles" type="file" name="attachments[]" multiple accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx,.xls,.xlsx" style="padding:1rem; background:var(--white);">
                <small class="muted" id="rfqFileList">No files selected.</small>
              </div>
              <div class="rfq-nav"><button type="button" class="btn btn-outline-ink" data-rfq-prev>← Back</button><button type="button" class="btn btn-blue" data-rfq-next>Next: Preferences →</button></div>
            </div>

            <!-- STEP 5 -->
            <div class="rfq-step-panel">
              <h2 class="display-md" style="margin-bottom:1.1rem;">Step 5: Contact Preferences</h2>
              <div class="field">
                <label for="comm_method">Preferred Communication Method</label>
                <select id="comm_method" name="comm_method">
                  <option>Email</option>
                  <option>Phone Call</option>
                  <option>WhatsApp</option>
                  <option>Video Meeting</option>
                </select>
              </div>
              <div class="field"><label for="comments">Additional Comments</label><textarea id="comments" name="comments" rows="4" placeholder="Any extra details or preferred factory visit dates..."></textarea></div>
              <label style="display:flex; align-items:flex-start; gap:0.65rem; font-size:0.9rem; margin-bottom:1rem; cursor:pointer;">
                <input type="checkbox" name="privacy_consent" required style="margin-top:0.2rem; width:18px; height:18px;">
                <span>I consent to Sree Dharani Exports storing and reviewing this inquiry strictly to respond to my manufacturing request.</span>
              </label>
              <div class="rfq-nav"><button type="button" class="btn btn-outline-ink" data-rfq-prev>← Back</button><button type="submit" class="btn btn-orange">Submit RFQ Inquiry →</button></div>
            </div>
          </form>
        </div>

      <div class="people-grid" style="margin-top:1.75rem;">
        <div class="people-card accent-blue">
          <span class="people-tag">Factory Address</span>
          <h3>Tiruppur Manufacturing Unit</h3>
          <p><?= e(SITE_ADDRESS) ?></p>
        </div>
        <div class="people-card accent-orange">
          <span class="people-tag">Direct Phone</span>
          <h3>Speak With Us</h3>
          <p><a href="tel:<?= e(SITE_PHONE_PRIMARY_TEL) ?>" style="font-weight:700;"><?= e(SITE_PHONE_PRIMARY) ?></a><br><a href="tel:<?= e(SITE_PHONE_SECONDARY_TEL) ?>" style="font-weight:700;"><?= e(SITE_PHONE_SECONDARY) ?></a></p>
        </div>
        <div class="people-card accent-lime">
          <span class="people-tag">Email</span>
          <h3>Export Desk</h3>
          <p><a href="mailto:<?= e(SITE_EMAIL) ?>" style="font-weight:700;"><?= e(SITE_EMAIL) ?></a></p>
        </div>
      </div>
  </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
