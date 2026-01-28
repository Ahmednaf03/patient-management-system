<?php

function validatePatientName(string $name): ?string
{
    if (strlen($name) < 3 || strlen($name) > 50) {
        return "Patient name must be between 3 and 50 characters.";
    }

    if (!preg_match("/^[a-zA-Z\s]+$/", $name)) {
        return "Patient name can contain only letters and spaces.";
    }

    return null;
}

function validateEmail(string $email): ?string
{
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Invalid email format.";
    }

    return null;
}

function validatePhone(string $phone): ?string{
    $phone = preg_replace('/\D+/', '', $phone);

    if (!preg_match("/^[0-9]{10,15}$/", $phone)) {
        return "Phone number must be 10–15 digits.";
    }

    return null;
}

function validateAge(int $age): ?string
{
    if ($age < 0 || $age > 120) {
        return "Age must be between 0 and 120.";
    }

    return null;
}

function validateGender(string $gender): ?string
{
    $allowed = ['male', 'female', 'other'];

    if (!in_array($gender, $allowed)) {
        return "Please select a valid gender.";
    }

    return null;
}

function validateDiagnosis(string $diagnosis): ?string
{
    if (strlen($diagnosis) > 255) {
        return "Diagnosis must not exceed 255 characters.";
    }

    return null;
}

function validateDoctorId(int $doctorId): ?string
{
    if ($doctorId <= 0) {
        return "Please select a doctor.";
    }

    return null;
}
