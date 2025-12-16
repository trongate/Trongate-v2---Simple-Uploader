<?php
/**
 * Simple_uploader - A minimal file upload example for learning Trongate
 * 
 * This module demonstrates the basics of file uploading in Trongate v2
 * using a clean, three-method approach that emphasizes clear separation
 * of concerns.
 * 
 * Key concepts demonstrated:
 * - Three-method pattern (display form, process upload, show success)
 * - File validation using Trongate's validation module
 * - File uploading using Trongate's file module
 * - POST-Redirect-GET pattern (prevents duplicate submissions)
 * - Session data for passing information between requests
 * 
 * This is intentionally kept simple for teaching purposes:
 * - No admin templates
 * - No security checks
 * - No database storage
 * - No pagination
 * 
 * For production use, see the 'file_uploader' module instead.
 */
class Simple_uploader extends Trongate {

    /**
     * Display the upload form
     * 
     * Responsibility: Show the file upload interface to the user
     * 
     * This method does ONE thing: render the upload form.
     * It doesn't handle uploads or validation - that's submit_upload()'s job.
     * 
     * @return void
     */
    function index() {
        $data['view_module'] = 'simple_uploader';
        $data['view_file'] = 'upload_form';
        $this->view('upload_form', $data);
    }

    /**
     * Process the file upload and handle validation
     * 
     * Responsibility: Handle the uploaded file and decide what to do next
     * 
     * This method does ONE thing: process the upload attempt.
     * It validates, uploads if valid, and redirects appropriately.
     * It does NOT render views directly - it delegates to other methods.
     * 
     * Flow:
     * 1. Validate file (required, type, size, dimensions for images)
     * 2. If valid: upload file, redirect to success with filename in URL
     * 3. If invalid: show form again with validation errors
     * 
     * @return void
     */
    function submit_upload() {
        // Set validation rules
        $this->validation->set_rules(
            'userfile',
            'File',
            'required|allowed_types[txt,md,csv,log]|max_size[500]'
        );

        $result = $this->validation->run();

        if ($result === true) {
            try {
                // Configure upload
                $config['destination'] = 'uploads';
                $config['upload_to_module'] = true;
                $config['make_rand_name'] = false; // Keep original filename for this simple example
                
                // Upload the file using Trongate's file module
                $file_info = $this->file->upload($config);
                
                // Set success message
                set_flashdata('File uploaded successfully!');
                
                // Redirect to success page with filename in URL
                // No need for urlencode() - sanitize_filename() makes filenames URL-safe
                redirect('simple_uploader/success/' . $file_info['file_name']);
                
            } catch (Exception $e) {
                // Upload failed - show error via validation errors
                $_SESSION['form_submission_errors']['userfile'][] = $e->getMessage();
                $this->index();
            }
        } else {
            // Validation failed - show form again with errors
            $this->index();
        }
    }

    /**
     * Display the upload success page
     * 
     * Responsibility: Show the user what was uploaded successfully
     * 
     * This method does ONE thing: render the success page.
     * It retrieves the filename from the URL segment.
     * 
     * Note: No need for urldecode() since sanitize_filename() creates URL-safe names
     * 
     * @param string $filename The name of the uploaded file (from URL segment)
     * @return void
     */
    function success($filename = '') {
        // Pass filename to view (already URL-safe from sanitize_filename)
        $data['filename'] = $filename;
        $data['view_module'] = 'simple_uploader';
        $data['view_file'] = 'upload_success';
        $this->view('upload_success', $data);
    }

}