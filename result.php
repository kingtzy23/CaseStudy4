<?php
// Sanitize function
function sanitize($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

// Handle picture upload
$picturePath = "";
if (isset($_FILES['picture']) && $_FILES['picture']['error'] === UPLOAD_ERR_OK) {
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    $fileName = time() . "_" . basename($_FILES["picture"]["name"]);
    $picturePath = $targetDir . $fileName;
    move_uploaded_file($_FILES["picture"]["tmp_name"], $picturePath);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>BIO-DATA Result</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f4f4f9; padding: 20px; }
    .container { max-width: 900px; margin: auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0px 0px 10px rgba(0,0,0,0.1); }
    h2 { font-size: 24px; font-weight: bold; margin-bottom: 10px; }
    .header { display: flex; justify-content: space-between; align-items: flex-start; }
    .photo { text-align: right; }
    .photo img { width: 120px; height: 150px; object-fit: cover; border: 1px solid #000; }
    hr { margin: 15px 0; }
    .section-title { background: #000; color: #fff; padding: 6px 10px; font-weight: bold; margin: 20px 0 10px 0; }
    .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px 20px; }
    .info-item { display: flex; }
    .info-item label { font-weight: bold; width: 150px; }
    .signature { margin-top: 40px; text-align: right; font-weight: bold; }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h2>BIO-DATA</h2>
      <div class="photo">
        <?php if ($picturePath): ?>
          <img src="<?= $picturePath ?>" alt="Uploaded Picture">
        <?php endif; ?>
      </div>
    </div>

    <hr>

    <!-- Personal Data -->
    <div class="section-title">PERSONAL DATA</div>
    <div class="info-grid">
      <div class="info-item"><label>Position Desired:</label> <?= sanitize($_POST['position'] ?? '') ?></div>
      <div class="info-item"><label>Date:</label> <?= sanitize($_POST['date'] ?? '') ?></div>
      <div class="info-item"><label>Name:</label> <?= sanitize($_POST['name'] ?? '') ?></div>
      <div class="info-item"><label>Gender:</label> <?= sanitize($_POST['gender'] ?? '') ?></div>
      <div class="info-item"><label>Civil Status:</label> <?= sanitize($_POST['civil_status'] ?? '') ?></div>
      <div class="info-item"><label>City Address:</label> <?= sanitize($_POST['city_address'] ?? '') ?></div>
      <div class="info-item"><label>Provincial Address:</label> <?= sanitize($_POST['prov_address'] ?? '') ?></div>
      <div class="info-item"><label>Telephone:</label> <?= sanitize($_POST['telephone'] ?? '') ?></div>
      <div class="info-item"><label>Email:</label> <?= sanitize($_POST['email'] ?? '') ?></div>
      <div class="info-item"><label>Date of Birth:</label> <?= sanitize($_POST['dob'] ?? '') ?></div>
      <div class="info-item"><label>Height:</label> <?= sanitize($_POST['height'] ?? '') ?></div>
      <div class="info-item"><label>Weight:</label> <?= sanitize($_POST['weight'] ?? '') ?></div>
      <div class="info-item"><label>Religion:</label> <?= sanitize($_POST['religion'] ?? '') ?></div>
      <div class="info-item"><label>Citizenship:</label> <?= sanitize($_POST['citizenship'] ?? '') ?></div>
      <div class="info-item"><label>Spouse:</label> <?= sanitize($_POST['spouse'] ?? '') ?></div>
      <div class="info-item"><label>Father’s Name:</label> <?= sanitize($_POST['fatherName'] ?? '') ?></div>
      <div class="info-item"><label>Father’s Occupation:</label> <?= sanitize($_POST['father_Occup'] ?? '') ?></div>
      <div class="info-item"><label>Mother’s Name:</label> <?= sanitize($_POST['motherName'] ?? '') ?></div>
      <div class="info-item"><label>Mother’s Occupation:</label> <?= sanitize($_POST['mother_Occup'] ?? '') ?></div>
    </div>

    <!-- Educational Background -->
    <div class="section-title">EDUCATIONAL BACKGROUND</div>
    <div class="info-grid">
      <div class="info-item"><label>Elementary:</label> <?= sanitize($_POST['elementary'] ?? '') ?></div>
      <div class="info-item"><label>Year Graduated:</label> <?= sanitize($_POST['elem_year'] ?? '') ?></div>
      <div class="info-item"><label>High School:</label> <?= sanitize($_POST['highschool'] ?? '') ?></div>
      <div class="info-item"><label>Year Graduated:</label> <?= sanitize($_POST['hs_year'] ?? '') ?></div>
      <div class="info-item"><label>College:</label> <?= sanitize($_POST['college'] ?? '') ?></div>
      <div class="info-item"><label>Year Graduated:</label> <?= sanitize($_POST['college_year'] ?? '') ?></div>
      <div class="info-item"><label>Degree Received:</label> <?= sanitize($_POST['degree'] ?? '') ?></div>
      <div class="info-item"><label>Special Skills:</label> <?= sanitize($_POST['skills'] ?? '') ?></div>
    </div>

    <div class="signature">
      Applicant’s Signature: __________________
    </div>
  </div>
</body>
</html>
