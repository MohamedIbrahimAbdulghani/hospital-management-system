<?php

return [
    // Page titles
    'title_doctors'    => 'Doctors',
    'view_all_doctors' => 'All Doctors',
    'add_doctor'       => 'Add Doctor',
    'edit_data'        => 'Edit Data',
    'delete_data'      => 'Delete Data',

    // Table columns and form fields
    'doctor_name'      => 'Doctor Name',
    'email'            => 'Email',
    'password'         => 'Password',
    'phone'            => 'Phone',
    'section'          => 'Section',
    'appointments'     => 'Appointments',
    'image'            => 'Image',
    'status'           => 'Status',
    'created_at'       => 'Created At',
    'Processes'        => 'Actions',
    'available'        => 'Available',
    'not_available'    => 'Not Available',

    // Form section titles
    'base_data'              => 'Basic Information',
    'work_data'              => 'Work Information',
    'profile_picture'        => 'Profile Picture',
    'choose_profile_picture' => 'Choose Picture',

    // Texts that were hardcoded in the pages
    'select_appointments' => '-- Select appointments --',
    'photo_hint'          => '* JPG or PNG - a square picture is preferred',
    'photo_hint_edit'     => '* If you do not choose a new picture, the current one stays',
    'password_hint_edit'  => 'Leave empty if you do not want to change the password',

    // Buttons and modals
    'Close'               => 'Close',
    'submit'              => 'Confirm',
    'Warning'             => 'Are you sure you want to delete?',
    'delete_doctors'      => 'Delete Doctor',
    'delete_all_selected' => 'Delete Selected',
    'change_password'     => 'Change Password',
    'change_status'       => 'Change Status',
    'update_password'     => 'Change password for',
    'new_password'        => 'New Password',
    'confirm_password'    => 'Confirm Password',

    // Success messages (shown in the toast)
    'add_success'             => 'Doctor added successfully',
    'update_success'          => 'Doctor updated successfully',
    'delete_doctor_message'   => 'Doctor deleted successfully',
    'delete_selected_message' => 'Selected doctors deleted successfully',
    'password_updated'        => 'Password changed successfully',
    'change_status_success'   => 'Doctor status changed successfully',

    // Validation messages
    'phone_unique'          => 'This phone number is already in use',
    'appointments_required' => 'Select at least one day for the doctor',
    'password_required'     => 'Enter the new password',
    'password_min'          => 'The password must be at least 8 characters',
    'password_confirmed'    => 'The password and its confirmation do not match',

    'validation' => [
        'name_required'         => 'The doctor name is required',
        'name_max'              => 'The doctor name is too long (255 characters max)',
        'email_required'        => 'The email is required',
        'email_email'           => 'Enter a valid email address',
        'email_unique'          => 'This email is already in use',
        'password_required'     => 'The password is required',
        'password_min'          => 'The password must be at least 8 characters',
        'password_confirmed'    => 'The password and its confirmation do not match',
        'phone_max'             => 'The phone number is too long (20 characters max)',
        'phone_unique'          => 'This phone number is already in use',
        'section_required'      => 'Select a section',
        'section_exists'        => 'The selected section does not exist',
        'appointments_required' => 'Select at least one day for the doctor',
        'appointments_exists'   => 'One of the selected days is invalid',
        'photo_image'           => 'The uploaded file must be an image',
        'photo_max'             => 'The image size must not exceed 2 MB',
        'doctor_not_found'      => 'The doctor was not found',
        'invalid_request'       => 'Invalid request',
        'select_at_least_one'   => 'Select at least one doctor',
    ],

    // Doctor Dashboard
    'dashboard' => [
        'page_title'       => 'Doctor Portal - Hospital',
        'portal_title'     => 'Doctor Portal',
        'welcome'          => 'Welcome',
        'working_days'     => 'Working Days',
        'no_section'       => 'Not Assigned',
        'no_working_days'  => 'No working days assigned yet',
        'profile_card'     => 'Doctor Profile & Work Schedule',
        'profile_subtitle' => 'View your registered details, medical section, and weekly working days',
        'days_count'       => 'Working Days Count',
        'no_profile_title' => 'No Doctor Profile Found',
        'no_profile_body'  => 'Your account is not linked to a doctor record yet. Please contact the hospital administration to complete your profile.',
    ],
];
