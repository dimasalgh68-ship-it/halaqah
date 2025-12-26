# TODO: Fix Responsive Design and Layout Issues

## Current Issues Identified:
- [ ] Table action buttons (btn-group) are too cramped on mobile devices
- [ ] Dashboard quick actions use col-md-4 which doesn't stack well on mobile
- [ ] Page headings use d-flex justify-content-between which doesn't work well on small screens
- [ ] Need better mobile-specific layouts for various components

## Tasks to Complete:

### 1. Fix Table Action Buttons (Mobile Responsive)
- [ ] Update admin/students/index.blade.php - Replace btn-group with responsive dropdown
- [ ] Update ustadz/memorizations/index.blade.php - Replace btn-group with responsive dropdown
- [ ] Update ustadz/attendances/index.blade.php - Replace btn-group with responsive dropdown

### 2. Improve Dashboard Layout
- [ ] Update dashboard.blade.php - Fix quick actions layout for mobile (col-md-4 to better responsive classes)
- [ ] Update dashboard.blade.php - Make page heading responsive

### 3. Enhance Mobile CSS
- [ ] Update layouts/sbadmin.blade.php - Add better mobile-specific styles
- [ ] Test all changes across different screen sizes

### 4. Verify All Pages
- [ ] Check all admin pages for responsive issues
- [ ] Check all ustadz pages for responsive issues
- [ ] Test auth pages (app.blade.php layout)
