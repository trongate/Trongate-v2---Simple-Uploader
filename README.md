# Simple Uploader - A Teaching Module for Trongate v2

## Overview

This module is a **minimal file upload example** designed specifically as a teaching resource for developers learning Trongate v2.

**Purpose:** Demonstrate basic file uploading concepts in the clearest possible way using simple text file uploads.

**File types:** TXT, MD, CSV, LOG (text-based files only)

**Note:** For image uploads with resizing and thumbnails, use the `image` module instead.

**NOT for production use.** This is strictly a teaching example.

---

## What Makes This "Simple"?

This module intentionally omits features to focus on core concepts:

- ❌ No admin templates  
- ❌ No security checks  
- ❌ No database storage  
- ❌ No pagination  
- ❌ No file management (view/edit/delete)

**It does ONE thing:** Upload a file and show success.

---

## The Three-Method Pattern

### Why Three Methods?

This module uses a clean three-method approach for handling file uploads:

```

index()          → Show form
submit_upload()  → Process upload + redirect
success()        → Show success page

```

**Benefit:** Each method has ONE clear responsibility, making the code easy to understand and maintain.

---

## Module Structure

```

modules/
simple_uploader/
Simple_uploader.php       ← Controller (3 methods)
uploads/                  ← Where files are uploaded
views/
upload_form.php         ← Upload form
upload_success.php      ← Success page

````

**Important:** The `uploads` folder is where files are stored. You must create this folder manually and ensure PHP has permission to write to it.

**Example permissions (Linux/Unix):**

```bash
cd modules/simple_uploader
mkdir uploads
chmod 775 uploads
````

> `chmod 775 uploads` allows the web server to write files while keeping the folder secure.

---

## Installation

1. **Create the module directory:**

   ```
   modules/simple_uploader/
   ```

2. **Place files:**

   * `Simple_uploader.php` in `modules/simple_uploader/`
   * Create `views/` subdirectory
   * Place view files in `modules/simple_uploader/views/`

3. **Create upload directory:**

   ```
   modules/simple_uploader/uploads/
   ```

   Ensure the folder is writable by PHP (see instructions above).

4. **Navigate to:**

   ```
   yoursite.com/simple_uploader
   ```

---

## How It Works

### Flow Diagram

```
User visits /simple_uploader
    ↓
index() method displays upload form
    ↓
User selects file and clicks "Upload"
    ↓
Browser POSTs to /simple_uploader/submit_upload
    ↓
submit_upload() method:
    ├─ Validates file (required, type, size)
    ├─ If invalid → Show form again with errors
    └─ If valid:
        ├─ Upload file to uploads/ folder
        ├─ Set flashdata success message
        └─ Redirect to /simple_uploader/success/filename.txt
    ↓
success(filename) method:
    ├─ Retrieve filename from URL segment
    └─ Display success page with filename and "View File" button
```

---

## Code Walkthrough

### Method 1: index()

**Purpose:** Display the upload form

```php
function index() {
    $data['view_module'] = 'simple_uploader';
    $data['view_file'] = 'upload_form';
    $this->view('upload_form', $data);
}
```

**That's it!** No upload logic, just display.

---

### Method 2: submit_upload()

**Purpose:** Handle the upload attempt

```php
function submit_upload() {
    $this->validation->set_rules(
        'userfile',
        'File',
        'required|allowed_types[txt,md,csv,log]|max_size[500]'
    );

    $result = $this->validation->run();

    if ($result === true) {
        try {
            $config['destination'] = 'uploads';
            $config['upload_to_module'] = true;
            $config['make_rand_name'] = false;

            $file_info = $this->file->upload($config);
            
            set_flashdata('File uploaded successfully!');
            
            redirect('simple_uploader/success/' . $file_info['file_name']);
            
        } catch (Exception $e) {
            $_SESSION['form_submission_errors']['userfile'][] = $e->getMessage();
            $this->index();
        }
    } else {
        $this->index();
    }
}
```

---

### Method 3: success()

**Purpose:** Display the success page

```php
function success($filename = '') {
    $data['filename'] = $filename;
    $data['view_module'] = 'simple_uploader';
    $data['view_file'] = 'upload_success';
    $this->view('upload_success', $data);
}
```

---

## Validation Rules Explained

```php
'required|allowed_types[txt,md,csv,log]|max_size[500]'
```

| Rule            | Value          | Meaning                            |
| --------------- | -------------- | ---------------------------------- |
| `required`      | -              | File must be selected              |
| `allowed_types` | txt,md,csv,log | Only these file extensions allowed |
| `max_size`      | 500            | Maximum 500 KB                     |

---

## Upload Configuration

```php
$config['destination'] = 'uploads';
$config['upload_to_module'] = true;
$config['make_rand_name'] = false;
```

| Setting            | Value     | Effect                                 |
| ------------------ | --------- | -------------------------------------- |
| `destination`      | 'uploads' | Files go to `simple_uploader/uploads/` |
| `upload_to_module` | true      | Upload within module directory         |
| `make_rand_name`   | false     | Keep original filename                 |

---

## Common Mistakes to Avoid

* **Do not render success view directly in submit_upload()** – always redirect to success page to prevent duplicate uploads.
* **Ensure the uploads folder exists and is writable** – module-relative paths are cleaner and portable.

---

## Summary

This module teaches file uploading fundamentals:

✅ Three-method controller pattern
✅ Validation before upload
✅ Using Trongate's file module
✅ POST-Redirect-GET pattern
✅ Clean error handling

**Next steps:**

1. Study this code
2. Run it and test it
3. Modify it to learn

---

## Files Included

1. `Simple_uploader.php` - Controller (place in `modules/simple_uploader/`)
2. `upload_form.php` - Upload form view (place in `modules/simple_uploader/views/`)
3. `upload_success.php` - Success page view (place in `modules/simple_uploader/views/`)
4. This README

**Ready to learn!** 🚀