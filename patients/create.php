<?php
include "../config/db.php";
include "../includes/header.php";
include "../includes/helper.php";
 $isEdit = false;
$patient = null;
$id = 0;

if (isset($_GET['id'])) {
    $isEdit = true;
    $id = (int)$_GET['id'];

    if ($id <= 0) {
        die("Invalid patient ID");
    }

    $stmt = $pdo->prepare("SELECT * FROM patients WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $patient = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$patient) {
        die("Patient not found");
    }
}

$errors = [];

if (isset($_POST['submit'])) {

    $name      = trim($_POST['patient_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $age       = (int) ($_POST['age'] ?? 0);
    $gender    = $_POST['gender'] ?? '';
    $diagnosis = trim($_POST['diagnosis'] ?? '');
    $doctor_id = (int) ($_POST['doctor_id'] ?? 0);

    $validators = [
        validatePatientName($name),
        validateEmail($email),
        validatePhone($phone),
        validateAge($age),
        validateGender($gender),
        validateDiagnosis($diagnosis),
        validateDoctorId($doctor_id)
    ];

    foreach ($validators as $error) {
        if ($error !== null) {
            $errors[] = $error;
        }
    }

    /* UNIQUE EMAIL CHECK */
    if (empty($errors)) {

    if ($isEdit) {
        $checkStmt = $pdo->prepare(
            "SELECT id FROM patients WHERE email = :email AND id != :id"
        );
        $checkStmt->execute([
            ':email' => $email,
            ':id' => $id
        ]);
    } else {
        $checkStmt = $pdo->prepare(
            "SELECT id FROM patients WHERE email = :email"
        );
        $checkStmt->execute([
            ':email' => $email
        ]);
    }

    if ($checkStmt->fetch()) {
        $errors[] = "Email already exists";
    }
}


    // insert when there is no errors in the form
    if (empty($errors)) {

    if ($isEdit) {

        $stmt = $pdo->prepare(
            "UPDATE patients SET
                patient_name = :name,
                email = :email,
                phone = :phone,
                age = :age,
                gender = :gender,
                diagnosis = :diagnosis,
                doctor_id = :doctor_id
             WHERE id = :id"
        );

        $stmt->execute([
            ':name'      => $name,
            ':email'     => $email,
            ':phone'     => $phone,
            ':age'       => $age,
            ':gender'    => $gender,
            ':diagnosis' => $diagnosis,
            ':doctor_id' => $doctor_id,
            ':id'        => $id
        ]);

        $success = "Patient updated successfully";

    } else {

        $stmt = $pdo->prepare(
            "INSERT INTO patients
            (patient_name, email, phone, age, gender, diagnosis, doctor_id)
            VALUES
            (:name, :email, :phone, :age, :gender, :diagnosis, :doctor_id)"
        );

        $stmt->execute([
            ':name'      => $name,
            ':email'     => $email,
            ':phone'     => $phone,
            ':age'       => $age,
            ':gender'    => $gender,
            ':diagnosis' => $diagnosis,
            ':doctor_id' => $doctor_id
        ]);

        $success = "Patient added successfully";
    }
}

}



$doctorStmt = $pdo->query("SELECT id, doctor_name FROM doctors");
    $doctors = $doctorStmt->fetchAll(PDO::FETCH_ASSOC);

   


?>

<?php if (!empty($errors)): ?>
    <?php foreach ($errors as $error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endforeach; ?>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>


<form method="POST" >
    <div class="form-group">
        <div class="sub-container">
              <label for="patient_name">Patient Name</label>
              <input name="patient_name"
       value="<?= htmlspecialchars($patient['patient_name'] ?? $name ?? '') ?>">

        </div>

        <div class="sub-container">
             <label for="email">Email</label>
   <input name="email"
       value="<?= htmlspecialchars($patient['email'] ?? $email ?? '') ?>">

        </div>
      
    
    </div>
    
   <div class="form-group">
        <div class="sub-container">
              <label for="phone">Phone Number</label>
              <input name="phone"
       value="<?= htmlspecialchars($patient['phone'] ?? $phone ?? '') ?>">

        </div>

        <div class="sub-container">
             <label for="age">Age</label>
    <input type="number" name="age"
       value="<?= htmlspecialchars($patient['age'] ?? $age ?? '') ?>">

        </div>
      
    
    </div>

     <div class="form-group-below">
        <div class="sub-container">
            <label for="gender">Gender</label>
<select name="gender" id="gender">
    <option value="">Select</option>
  <option value="">Select</option>
  <option value="male">Male</option>
  <option value="female">Female</option>
  <option value="other">Other</option>
</select>

                
        </div>

    <div class="sub-container">
    <label for="gender">Doctor</label>
    <select name="doctor_id" required>
    <option value="">Select</option>

    <?php if (!empty($doctors)): ?>
        <?php foreach ($doctors as $doc): ?>
            <option value="<?= $doc['id'] ?>">
                <?= htmlspecialchars($doc['doctor_name']) ?>
            </option>
        <?php endforeach; ?>
    <?php endif; ?>
</select>
    </div>
      
    
    </div>
    
        <div class="sub-container">
                          <label for="age">Diagnosis</label>
            <textarea name="diagnosis"><?= htmlspecialchars($patient['diagnosis'] ?? $diagnosis ?? '') ?></textarea>

        </div>

       
      
    
    

 
<button class="btn btn-success mt-2" name="submit">
    <?= $isEdit ? 'Update Patient' : 'Add Patient' ?>
</button>



</form>

<?php include "../includes/footer.php"; ?>