<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>BIO-DATA Form</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 20px; background: #f4f4f9; }
    h2 { text-align: center; margin-bottom: 20px; }
    .container { max-width: 900px; margin: auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0px 0px 10px rgba(0,0,0,0.1); }
    fieldset { border: 1px solid #333; margin-bottom: 15px; padding: 15px; border-radius: 8px; }
    legend { font-weight: bold; padding: 0 10px; }
    .row { display: flex; flex-wrap: wrap; margin-bottom: 10px; }
    .row label { flex: 1; min-width: 200px; font-weight: bold; }
    .row input, .row select { flex: 2; padding: 5px; border: 1px solid #ccc; border-radius: 5px; }
    .row .options { flex: 2; display: flex; gap: 15px; align-items: center; }
    .submit-btn { display: block; width: 100%; padding: 10px; font-size: 16px; background: #333; color: #fff; border: none; border-radius: 5px; cursor: pointer; }
    .submit-btn:hover { background: #555; }
  </style>
</head>
<body>
  <div class="container">
    <h2>BIO-DATA FORM</h2>
    <form action="result.php" method="post" enctype="multipart/form-data">

      <!-- Personal Data -->
      <fieldset>
        <legend>Personal Data</legend>
        <div class="row"><label>Position Desired:</label><input type="text" name="position" required></div>
        <div class="row"><label>Date:</label><input type="date" name="date" required></div>
        <div class="row"><label>Full Name:</label><input type="text" name="name" required></div>
        <div class="row"><label>Gender:</label>
          <div class="options">
            <input type="radio" name="gender" value="Male" required> Male
            <input type="radio" name="gender" value="Female"> Female
          </div>
        </div>
        <div class="row"><label>Civil Status:</label>
          <select name="civil_status" required>
            <option value="">-- Select --</option>
            <option>Single</option>
            <option>Married</option>
            <option>Widowed</option>
            <option>Separated</option>
          </select>
        </div>
        <div class="row"><label>City Address:</label><input type="text" name="city_address" required></div>
        <div class="row"><label>Provincial Address:</label><input type="text" name="prov_address"></div>
        <div class="row"><label>Telephone:</label><input type="tel" name="telephone"></div>
        <div class="row"><label>Email:</label><input type="email" name="email" required></div>
        <div class="row"><label>Date of Birth:</label><input type="date" name="dob"></div>
        <div class="row"><label>Height:</label><input type="text" name="height"></div>
        <div class="row"><label>Weight:</label><input type="text" name="weight"></div>
        <div class="row"><label>Religion:</label><input type="text" name="religion"></div>
        <div class="row"><label>Citizenship:</label><input type="text" name="citizenship"></div>
        <div class="row"><label>Spouse:</label><input type="text" name="spouse"></div>
        <div class="row"><label>Father’s Name:</label><input type="text" name="fatherName"></div>
        <div class="row"><label>Father’s Occupation:</label><input type="text" name="father_Occup"></div>
        <div class="row"><label>Mother’s Name:</label><input type="text" name="motherName"></div>
        <div class="row"><label>Mother’s Occupation:</label><input type="text" name="mother_Occup"></div>
        <div class="row"><label>Upload Picture:</label><input type="file" name="picture" accept="image/*" required></div>
      </fieldset>

      <!-- Educational Background -->
      <fieldset>
        <legend>Educational Background</legend>
        <div class="row"><label>Elementary:</label><input type="text" name="elementary"></div>
        <div class="row"><label>Year Graduated:</label><input type="text" name="elem_year"></div>
        <div class="row"><label>High School:</label><input type="text" name="highschool"></div>
        <div class="row"><label>Year Graduated:</label><input type="text" name="hs_year"></div>
        <div class="row"><label>College:</label><input type="text" name="college"></div>
        <div class="row"><label>Year Graduated:</label><input type="text" name="college_year"></div>
        <div class="row"><label>Degree Received:</label><input type="text" name="degree"></div>
        <div class="row"><label>Special Skills:</label><input type="text" name="skills"></div>
      </fieldset>

      <button type="submit" class="submit-btn">Submit</button>
    </form>
  </div>
</body>
</html>
