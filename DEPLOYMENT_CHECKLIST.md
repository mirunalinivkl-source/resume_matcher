# 📋 DEPLOYMENT CHECKLIST

## Pre-Deployment

### System Requirements
- [ ] XAMPP installed (Apache + MySQL + PHP 7.4+)
- [ ] Python 3.x installed and added to PATH
- [ ] Web browser (Chrome, Firefox, Edge)
- [ ] At least 100MB free disk space

### File Structure Verification
- [ ] All files copied to `C:\xampp\htdocs\resume_matcher\`
- [ ] Folder permissions set for `assets\uploads\`
- [ ] Python script is executable

## Database Setup

- [ ] XAMPP MySQL is running
- [ ] Accessed phpMyAdmin at `http://localhost/phpmyadmin`
- [ ] Created database using `database.sql`
- [ ] Verified 4 tables created: users, jobs, resumes, analysis_results
- [ ] Sample admin user exists (email: admin@resumematcher.com)

## Configuration

- [ ] `config.php` has correct database credentials
  - Host: localhost
  - User: root
  - Password: (empty)
  - Database: resume_matcher

- [ ] Python path configured in `dashboard/analysis.php` (line 24)
  - Default: `python`
  - Or: `C:\Python39\python.exe` (adjust to your version)

- [ ] File upload permissions set
  - Directory: `assets\uploads\`
  - Permissions: Full Control

## Testing Checklist

### 1. Basic Functionality
- [ ] Can access landing page: `http://localhost/resume_matcher`
- [ ] Can access login page: `http://localhost/resume_matcher/login.php`
- [ ] Can login with demo credentials
- [ ] Dashboard loads successfully
- [ ] All sidebar links work (Dashboard, Jobs, Analysis, Reports)

### 2. User Management
- [ ] Can register new user
- [ ] Can login with new user
- [ ] Can logout successfully
- [ ] Session persists across pages
- [ ] Cannot access dashboard without login

### 3. Job Management
- [ ] Can create new job posting
- [ ] Can view job details
- [ ] Can delete job
- [ ] Jobs display in list
- [ ] Job data saves correctly in database

### 4. Resume Analysis
- [ ] Can select job from dropdown
- [ ] Can upload single resume
- [ ] Can upload multiple resumes
- [ ] Python script executes successfully
- [ ] Analysis results display correctly
- [ ] Match scores are calculated
- [ ] Matched skills are shown
- [ ] Results saved to database

### 5. Reports & Analytics
- [ ] Can view reports page
- [ ] Chart displays correctly (Chart.js loaded)
- [ ] Can filter by job
- [ ] Can filter by score range
- [ ] Statistics cards show correct data
- [ ] Can export to CSV

### 6. Python Integration
- [ ] Python script runs from PHP
- [ ] Resume text extraction works
- [ ] Skills matching algorithm functions
- [ ] JSON output is valid
- [ ] No Python errors in console

## Performance Tests

- [ ] Page load times < 3 seconds
- [ ] File upload handles multiple files
- [ ] Database queries are efficient
- [ ] Charts render smoothly
- [ ] No JavaScript console errors

## Security Checks

- [ ] Passwords are hashed (never plain text)
- [ ] SQL inputs are escaped
- [ ] File upload types are validated
- [ ] Session management is secure
- [ ] XSS prevention with htmlspecialchars()
- [ ] Only logged-in users access dashboard

## Browser Compatibility

Test in multiple browsers:
- [ ] Google Chrome
- [ ] Mozilla Firefox
- [ ] Microsoft Edge
- [ ] Safari (if available)

## Mobile Responsiveness

- [ ] Dashboard is mobile-friendly
- [ ] Forms work on mobile
- [ ] Tables are scrollable
- [ ] Charts display correctly
- [ ] Navigation is accessible

## Common Issues Resolved

### Issue 1: Database Connection
- [x] MySQL service is running
- [x] Database name is correct
- [x] Credentials match config.php

### Issue 2: Python Script
- [x] Python is in system PATH
- [x] Script path is correct in analysis.php
- [x] Script has proper permissions
- [x] JSON output is properly formatted

### Issue 3: File Uploads
- [x] Upload directory exists
- [x] Directory has write permissions
- [x] PHP upload limits are adequate
- [x] File extensions are allowed

### Issue 4: Charts
- [x] Internet connection available (CDN)
- [x] Chart.js library loads
- [x] get_report_data.php returns valid JSON
- [x] No JavaScript errors

## Production Readiness (Optional)

For deploying to a live server:

- [ ] Update database credentials in config.php
- [ ] Use HTTPS (SSL certificate)
- [ ] Implement prepared statements for SQL
- [ ] Add CSRF protection
- [ ] Enable error logging (disable display_errors)
- [ ] Add input validation and sanitization
- [ ] Implement rate limiting
- [ ] Set up regular database backups
- [ ] Use environment variables for sensitive data
- [ ] Add file virus scanning for uploads
- [ ] Implement proper session security
- [ ] Set up monitoring and alerts

## Documentation

- [ ] README.md is complete
- [ ] SETUP_GUIDE.txt is clear
- [ ] Code is commented
- [ ] Database schema is documented
- [ ] API endpoints are documented

## Final Verification

- [ ] Test complete workflow: Login → Add Job → Upload Resumes → View Report
- [ ] All features work as expected
- [ ] No critical errors in logs
- [ ] Performance is acceptable
- [ ] User experience is smooth

## Post-Deployment

- [ ] Monitor error logs: `C:\xampp\apache\logs\error.log`
- [ ] Check MySQL logs if issues arise
- [ ] Keep Python script updated
- [ ] Regular database backups
- [ ] Update demo credentials if needed

---

## Sign-Off

**Deployed by:** ___________________

**Date:** ___________________

**Tested by:** ___________________

**Date:** ___________________

**Status:** [ ] Development  [ ] Staging  [ ] Production

**Notes:**
_____________________________________________________________
_____________________________________________________________
_____________________________________________________________

---

## Support Information

**Technical Issues:**
1. Check troubleshooting section in README.md
2. Review Apache/MySQL logs
3. Verify Python script execution

**Contact:**
- Email: support@resumematcher.com (update with actual contact)
- Documentation: README.md

---

✅ **Deployment Complete!**

System is ready for use. Happy recruiting! 🎉
