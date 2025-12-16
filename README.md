# Simple Uploader - A Teaching Module for Trongate v2

## Overview

This module is a **minimal file upload example** designed specifically as a teaching resource for developers learning Trongate v2.

**Purpose:** Demonstrate basic file uploading concepts in the clearest possible way using simple text file uploads.

**File types:** TXT, MD, CSV, LOG (text-based files only)

**Note:** For image uploads with resizing and thumbnails, use the `image` module instead.

**NOT for production use.** For production, use the `file_uploader` module instead.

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
```

---

## Installation

1. **Create the module directory:**
   ```
   modules/simple_uploader/
   ```

2. **Place files:**
   - `Simple_uploader.php` in `modules/simple_uploader/`
   - Create `views/` subdirectory
   - Place view files in `modules/simple_uploader/views/`

3. **Create upload directory:**
   ```
   modules/simple_uploader/uploads/
   ```
   Make sure it's writable (permissions 755 or 775).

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
    ├─ Validates file (required, type, size, dimensions)
    ├─ If invalid → Show form again with errors
    └─ If valid:
        ├─ Upload file via file module
        ├─ Set flashdata success message
        └─ Redirect to /simple_uploader/success/filename.jpg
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
    // 1. Validate (including 'required' check)
    $this->validation->set_rules(
        'userfile',
        'File',
        'required|allowed_types[txt,md,csv,log]|max_size[500]'
    );

    $result = $this->validation->run();

    // 2. If valid: upload and redirect
    if ($result === true) {
        try {
            $config['destination'] = 'uploads';
            $config['upload_to_module'] = true;
            
            $file_info = $this->file->upload($config);
            
            // Set success message
            set_flashdata('File uploaded successfully!');
            
            // Redirect with filename in URL
            redirect('simple_uploader/success/' . urlencode($file_info['file_name']));
            
        } catch (Exception $e) {
            $_SESSION['form_submission_errors']['userfile'][] = $e->getMessage();
            $this->index();
        }
    } else {
        // 3. If invalid: show form with errors
        $this->index();
    }
}
```

**Key points:**
- `required` validation ensures file was selected
- Validation happens BEFORE upload
- Filename passed via URL (not session)
- Redirects on success (prevents duplicate uploads)
- Shows form again on error

---

### Method 3: success()

**Purpose:** Display the success page

```php
function success($filename = '') {
    // Decode the filename from URL
    $filename = urldecode($filename);
    
    // Pass filename to view
    $data['filename'] = $filename;
    $this->view('upload_success', $data);
}
```

**That's it!** Just retrieve filename from URL segment and display.

**No session manipulation needed!**

---

## Validation Rules Explained

```php
'required|allowed_types[txt,md,csv,log]|max_size[500]'
```

Breaking it down:

| Rule | Value | Meaning |
|------|-------|---------|
| `required` | - | File must be selected |
| `allowed_types` | txt,md,csv,log | Only these file extensions allowed |
| `max_size` | 500 | Maximum 500 KB |

**How validation works:**

1. Checks if file was selected (required)
2. Checks file extension is one of: txt, md, csv, log
3. Checks file size is under 500 KB
4. Returns `true` if all pass, `false` if any fail

**Note:** This example uses text files to keep things simple. For images with dimension validation, use the `image` module instead.

---

## Upload Configuration

```php
$config['destination'] = 'uploads';
$config['upload_to_module'] = true;
$config['make_rand_name'] = false;
```

| Setting | Value | Effect |
|---------|-------|--------|
| `destination` | 'uploads' | Files go to `simple_uploader/uploads/` |
| `upload_to_module` | true | Upload within module directory |
| `make_rand_name` | false | Keep original filename |

**Try changing:**
- `make_rand_name` to `true` → Random filenames (prevents collisions)

---

## The POST-Redirect-GET Pattern

**What is PRG?**

```
POST (upload) → Redirect → GET (success page)
```

**Why use it?**

❌ **Without PRG:**
```
User uploads → Success page rendered directly
User refreshes → Browser: "Resubmit form?" → Duplicate upload!
```

✅ **With PRG:**
```
User uploads → Redirect to /success/filename.jpg → Success page
User refreshes → Just reloads success page → No duplicate!
```

**How to implement:**

1. Upload file successfully
2. Set flashdata message
3. Redirect to success page with filename in URL
4. Success page reads filename from URL segment

---

## Common Mistakes to Avoid

### Mistake 1: Rendering Views in submit_upload()

❌ **Wrong:**
```php
function submit_upload() {
    if ($result === true) {
        $this->view('upload_success', $data); // Don't do this!
    }
}
```

✅ **Right:**
```php
function submit_upload() {
    if ($result === true) {
        $_SESSION['upload_data'] = $file_info;
        redirect('simple_uploader/success'); // Redirect instead
    }
}
```

**Why:** Prevents duplicate submissions on page refresh.

---

### Mistake 2: Not Using upload_to_module

❌ **Wrong:**
```php
$config['destination'] = '/full/path/to/uploads';
```

✅ **Right:**
```php
$config['destination'] = 'uploads';
$config['upload_to_module'] = true;
```

**Why:** Module-relative paths are cleaner and portable.

---

## Extending This Module

Once you understand this simple example, try adding:

### 1. Different File Types
```php
'required|allowed_types[pdf,doc,docx]|max_size[2000]'
```

### 2. Image Uploads with Validation
For images, consider using the `image` module instead, which handles:
- Automatic resizing
- Thumbnail generation
- Dimension validation

### 3. Database Storage
```php
$data = [
    'file_name' => $file_info['file_name'],
    'file_size' => $file_info['file_size'],
    'uploaded_at' => time()
];
$this->model->insert($data, 'uploads');
```

### 4. File Listing
```php
function manage() {
    $upload_dir = APPPATH . 'modules/simple_uploader/uploads';
    $files = scandir($upload_dir);
    // Display files...
}
```

---

## Learning Path

### Stage 1: Understand This Module
- Run it, see how it works
- Read the three methods
- Understand the flow: form → upload → success

### Stage 2: Modify It
- Change allowed file types
- Change max size
- Add random filenames

### Stage 3: Extend It
- Add database storage (see file_uploader module)
- Add file listing
- Add delete functionality

### Stage 4: Production Ready
- Use the `file_uploader` module for real projects
- Add templates, security, pagination

---

## Frequently Asked Questions

### Q: Why not use this in production?

**A:** This module is intentionally minimal for teaching. Production needs:
- User authentication
- Admin templates
- Database storage
- File management (view/edit/delete)
- Pagination
- Better error handling

Use the `file_uploader` module for production.

---

### Q: Why three methods instead of two?

**A:** Clear separation of concerns:
- `index()` = display
- `submit_upload()` = process
- `success()` = show result

Each method does ONE thing, making code easier to understand and maintain.

---

### Q: When should I use `simple_uploader` vs `image` vs `file_uploader`?

**A:** 
- **`simple_uploader`** - Learning/tutorial only (text files like TXT, CSV, MD, LOG)
- **`image`** - Production image uploads with resizing, thumbnails, dimension validation
- **`file_uploader`** - Production general file uploads with database, management interface

---

### Q: Why text files instead of images?

**A:** 
- Simpler validation (no dimensions to check)
- Clearer separation from `image` module
- Better teaching example (fewer concepts to learn)
- Text files are common in real apps (logs, CSVs, configs)

---

### Q: Why use URL segment for filename instead of session?

**A:** Cleaner and simpler:
- No session manipulation needed
- URL is the source of truth
- Success page is bookmarkable
- Follows Trongate's clean patterns

---

### Q: Can I upload multiple files?

**A:** Not with this simple example. For multiple files, see the `file_uploader` module or modify this to handle `$_FILES` arrays.

---

### Q: Can I change the allowed file types?

**A:** Yes! Simply modify the validation rules:

```php
// For documents
'required|allowed_types[pdf,doc,docx]|max_size[2000]'

// For data files
'required|allowed_types[csv,json,xml]|max_size[1000]'

// For images (but consider using image module instead)
'required|allowed_types[jpg,png,gif]|max_size[500]'
```

**Remember:** For images with processing, use the `image` module.

---

## Summary

This module teaches file uploading fundamentals:

✅ Three-method controller pattern  
✅ Validation before upload  
✅ Using Trongate's file module  
✅ POST-Redirect-GET pattern  
✅ Session for data passing  
✅ Clean error handling  

**Next steps:**
1. Study this code
2. Run it and test it
3. Modify it to learn
4. Move to `file_uploader` for production

---

**Remember:** This is a teaching tool. For real projects, use `file_uploader`!

---

## Files Included

1. `Simple_uploader.php` - Controller (place in `modules/simple_uploader/`)
2. `upload_form.php` - Upload form view (place in `modules/simple_uploader/views/`)
3. `upload_success.php` - Success page view (place in `modules/simple_uploader/views/`)
4. This README

**Ready to learn!** 🚀