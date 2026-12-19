<?php

return [

'name' => 'Name',
'price' => 'Price',
'status' => 'Status',
'notes' => 'Notes',
'created_at'       => 'Created At',
'Processes'        => 'Processes',


'services' => 'Services',
'service' => 'Single Service',
'group_services' => 'Service Groups',
'insurance_company' => 'Insurance Company',
'ambulance' => 'Ambulance',
'ambulance_calls' => 'Ambulance Calls',
'add_service' => 'Add Service',
'edit_service' => 'Edit Service',
'delete_service' => 'Delete Service',
'description' => 'Description',
'active' => 'Active',
'inactive' => 'Inactive',
'submit' => 'Submit',
'close' => 'Close',
'warning' => 'Are you sure you want to delete the service: ',

    // Success messages (shown in the toast)
    'add_success'             => 'Service added successfully',
    'update_success'          => 'The service has been updated successfully.',
    'delete_service_message'   => 'Service deleted successfully',
    'delete_selected_message' => 'Selected services deleted successfully',
    'password_updated'        => 'Password changed successfully',
    'change_status_success'   => 'Service status changed successfully',

    // Validation messages
    'validation' => [
        'id_required'          => 'The service ID is required.',
        'id_exists'            => 'The service does not exist.',
        'name_required'        => 'The service name is required.',
        'name_max'             => 'The service name must not exceed 255 characters.',
        'name_unique'          => 'The service name already exists.',
        'description_required' => 'The service description is required.',
        'price_required'       => 'The price is required.',
        'price_numeric'        => 'The price must be a number.',
        'price_min'            => 'The price cannot be less than zero.',
        'price_max'            => 'The price is too large.',
        'status_required'      => 'The service status is required.',
        'status_boolean'       => 'The status value is invalid.',
    ],


];
