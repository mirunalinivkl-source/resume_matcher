# 📄 Resume Matcher System

An AI-powered resume matching system designed for HR teams to streamline the hiring process with intelligent resume analysis and candidate matching.

## 🚀 Features

- **Smart Matching**: AI-powered algorithm matches candidates with job requirements
- **Visual Analytics**: Interactive dashboards and charts powered by Chart.js
- **Fast Processing**: Bulk upload and analyze multiple resumes simultaneously
- **Detailed Reports**: Comprehensive reports with match scores and recommendations
- **User Authentication**: Secure login and registration system
- **Job Management**: Create and manage job postings with required skills
- **Resume Analysis**: Python-based intelligent resume parsing and scoring
- **Export Reports**: Export analysis results to CSV format

## 🛠️ Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript (Chart.js)
- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **AI Engine**: Python 3.x
- **Server**: Apache (XAMPP)

## 📋 Prerequisites

Before you begin, ensure you have the following installed:

1. **XAMPP** (includes Apache, MySQL, PHP)
   - Download from: https://www.apachefriends.org/
   
2. **Python 3.x**
   - Download from: https://www.python.org/downloads/
   - Make sure to add Python to PATH during installation

## 📦 Installation Steps

### Step 1: Setup Project Files

1. Copy the `resume_matcher` folder to your XAMPP directory:
   ```
   C:\xampp\htdocs\resume_matcher\
   ```

2. Ensure the folder structure looks like this:
   ```
   resume_matcher/
   ├── assets/
   │   ├── css/
   │   ├── js/
   │   ├── img/
   │   └── uploads/
   ├── dashboard/
   ├── includes/
   ├── python/
   ├── config.php
   ├── database.sql
   ├── index.php
   ├── login.php
   └── register.php
   ```

### Step 2: Start XAMPP Services

1. Open **XAMPP Control Panel**
2. Start **Apache** server
3. Start **MySQL** database
4. Ensure both services show "Running" status

### Step 3: Create Database

1. Open your web browser and go to:
   ```
   http://localhost/phpmyadmin
   ```

2. Click on **"SQL"** tab

3. Copy the entire contents of `database.sql` file and paste it in the SQL query box

4. Click **"Go"** to execute the SQL script

5. You should now see a database named `resume_matcher` with 4 tables:
   - users
   - jobs
   - resumes
   - analysis_results

### Step 4: Configure Python

1. Open Command Prompt (cmd) and verify Python is installed:
   ```cmd
   python --version
   ```

2. If Python is not found, make sure it's added to your system PATH

3. Test the Python script:
   ```cmd
   cd C:\xampp\htdocs\resume_matcher\python
   python resume_analyzer.py
   ```

### Step 5: Set Permissions (Important!)

1. Right-click on the `assets/uploads/` folder
2. Go to **Properties > Security**
3. Give **Full Control** permissions to allow file uploads

## 🎯 Usage Guide

### Accessing the Application

1. Open your web browser
2. Navigate to: `http://localhost/resume_matcher`
3. You'll see the landing page

### Demo Login Credentials

```
Email: admin@resumematcher.com
Password: admin123
```

### Step-by-Step Workflow

#### 1. Register/Login
- Create a new account or use the demo credentials
- After login, you'll be redirected to the dashboard

#### 2. Add a Job Posting
- Click on **"Jobs"** in the sidebar
- Fill in the job details:
  - Job Title (e.g., "Senior Python Developer")
  - Department (e.g., "Engineering")
  - Required Skills (comma-separated: python, sql, html, css, javascript)
  - Experience Required
  - Education
  - Job Description
- Click **"Post Job"**

#### 3. Upload Resumes for Analysis
- Click on **"Analysis"** in the sidebar
- Select the job you want to analyze candidates for
- Click **"Choose Files"** and select one or multiple resume files
  - Supported formats: PDF, DOC, DOCX, TXT
- Click **"Analyze Resumes"**
- Wait for the analysis to complete (Python script will process each resume)

#### 4. View Results
- Results will display immediately after analysis
- Each candidate shows:
  - Match Score (%)
  - Matched Skills
  - Remarks (Excellent/Good/Average)

#### 5. Generate Reports
- Click on **"Reports"** in the sidebar
- View comprehensive analytics with charts
- Filter by job or score range
- Export results to CSV for further analysis

## 🐍 Python Script Details

The `resume_analyzer.py` script performs the following:

1. **Text Extraction**: Reads content from resume files
2. **Skill Matching**: Matches resume content against job requirements
3. **Score Calculation**: Calculates percentage match based on found skills
4. **JSON Output**: Returns structured data for PHP to store in database

### Supported Skills Database

The Python script recognizes skills in these categories:
- Programming Languages (Python, Java, JavaScript, etc.)
- Databases (SQL, MongoDB, Redis, etc.)
- Web Technologies (HTML, CSS, Bootstrap, etc.)
- Cloud & DevOps (AWS, Azure, Docker, Kubernetes, etc.)
- Data Science & ML (Machine Learning, TensorFlow, Pandas, etc.)

## 🔧 Troubleshooting

### Issue: "Connection failed" error

**Solution**: 
- Make sure MySQL is running in XAMPP
- Check that database name is `resume_matcher` in config.php
- Verify credentials: user='root', password='' (empty)

### Issue: Python script not working

**Solution**:
- Verify Python is installed: `python --version`
- Check the Python path in `analysis.php` (line 24)
- On some systems, use `python3` instead of `python`
- Update the path to: `$python_path = "C:\\Python39\\python.exe";` (adjust version)

### Issue: File upload fails

**Solution**:
- Check that `assets/uploads/` folder has write permissions
- Increase PHP upload limits in `php.ini`:
  ```
  upload_max_filesize = 10M
  post_max_size = 10M
  ```
- Restart Apache after changing php.ini

### Issue: Charts not displaying

**Solution**:
- Open browser console (F12) to check for JavaScript errors
- Ensure internet connection (Chart.js loads from CDN)
- Verify `get_report_data.php` returns valid JSON

### Issue: Login redirects to login page

**Solution**:
- Check that sessions are enabled in PHP
- Clear browser cookies and cache
- Verify `includes/auth_check.php` is included correctly

## 📊 Database Schema

### users
- id (Primary Key)
- name
- email (Unique)
- password (Hashed)
- created_at

### jobs
- id (Primary Key)
- title
- department
- required_skills
- experience
- education
- description
- created_at

### resumes
- id (Primary Key)
- job_id (Foreign Key)
- file_path
- uploaded_at

### analysis_results
- id (Primary Key)
- job_id (Foreign Key)
- resume_id (Foreign Key)
- candidate_name
- match_score
- matched_skills
- remarks
- report_date

## 🔒 Security Notes

**Important for Production Deployment:**

1. **SQL Injection Prevention**: 
   - Current code uses basic escaping
   - For production, use prepared statements:
   ```php
   $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
   $stmt->bind_param("s", $email);
   ```

2. **Password Security**:
   - Already using password_hash() ✓
   - Passwords are never stored in plain text ✓

3. **File Upload Security**:
   - Add file type validation
   - Scan uploaded files for malware
   - Limit file sizes

4. **XSS Prevention**:
   - Already using htmlspecialchars() ✓
   - Validates all user inputs

5. **Session Security**:
   - Use HTTPS in production
   - Implement session timeouts
   - Regenerate session IDs

## 🎨 Customization

### Change Color Scheme

Edit `assets/css/style.css` and modify CSS variables:
```css
:root {
    --primary-color: #4f46e5;    /* Main brand color */
    --success-color: #10b981;    /* Success/high score */
    --warning-color: #f59e0b;    /* Warning/medium score */
    --danger-color: #ef4444;     /* Danger/low score */
}
```

### Modify Skill Categories

Edit `python/resume_analyzer.py` and update the `skills_database` dictionary:
```python
skills_database = {
    'your_skill': ['keyword1', 'keyword2', 'keyword3'],
    # Add more skills...
}
```

### Adjust Score Thresholds

In `python/resume_analyzer.py`, modify the scoring logic:
```python
if match_score >= 80:
    remarks = "Excellent"
elif match_score >= 60:
    remarks = "Good"
# Adjust thresholds as needed
```

## 📈 Future Enhancements

Potential features to add:
- [ ] Email notifications for high-match candidates
- [ ] Advanced NLP for better resume parsing
- [ ] Integration with LinkedIn API
- [ ] Interview scheduling system
- [ ] Candidate ranking algorithm
- [ ] Multi-language support
- [ ] Dark mode theme
- [ ] Mobile app version

## 📝 File Descriptions

| File | Purpose |
|------|---------|
| `config.php` | Database configuration |
| `database.sql` | SQL schema and sample data |
| `index.php` | Landing page |
| `login.php` | User login page |
| `register.php` | User registration page |
| `logout.php` | Session destruction |
| `dashboard/index.php` | Main dashboard |
| `dashboard/job.php` | Job management |
| `dashboard/analysis.php` | Resume upload & analysis |
| `dashboard/report.php` | Analytics and reports |
| `python/resume_analyzer.py` | AI resume analyzer |
| `assets/css/style.css` | Main stylesheet |
| `assets/js/main.js` | General JavaScript |
| `assets/js/dashboard.js` | Chart.js integration |

## 🤝 Support

For issues or questions:
1. Check the troubleshooting section above
2. Verify all installation steps were followed
3. Check Apache/MySQL error logs in XAMPP

## 📄 License

This project is created for educational purposes.

## 👏 Credits

- **Chart.js** for beautiful charts
- **XAMPP** for local server environment
- **Python** for AI analysis engine

---

**Built with ❤️ for HR Teams**

*Last Updated: October 4, 2025*
