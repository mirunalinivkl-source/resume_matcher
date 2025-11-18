#!/usr/bin/env python3
"""
Resume Analyzer Script
Analyzes resume files and matches them against job requirements
"""

import sys
import json
import re
import os
from pathlib import Path

def extract_text_from_file(file_path):
    """Extract text from various file formats"""
    try:
        # Try to read as text file
        with open(file_path, 'rb') as f:
            content = f.read()
            
        # Try different encodings
        for encoding in ['utf-8', 'latin-1', 'cp1252']:
            try:
                text = content.decode(encoding, errors='ignore')
                return text.lower()
            except:
                continue
                
        return content.decode('utf-8', errors='ignore').lower()
    except Exception as e:
        return ""

def analyze_resume(file_path, job_id):
    """
    Analyze resume against job requirements
    
    Args:
        file_path: Path to the resume file
        job_id: ID of the job to match against
    
    Returns:
        Dictionary with analysis results
    """
    
    # Extract text from resume
    resume_text = extract_text_from_file(file_path)
    
    # Get candidate name from filename
    filename = os.path.basename(file_path)
    candidate_name = os.path.splitext(filename)[0]
    # Remove timestamp prefix if exists
    candidate_name = re.sub(r'^\d+_', '', candidate_name)
    
    # Define skill categories and keywords
    skills_database = {
        # Programming Languages
        'python': ['python', 'django', 'flask', 'fastapi', 'pytest'],
        'java': ['java', 'spring', 'hibernate', 'maven', 'gradle'],
        'javascript': ['javascript', 'js', 'node', 'nodejs', 'react', 'angular', 'vue'],
        'typescript': ['typescript', 'ts'],
        'c++': ['c++', 'cpp'],
        'c#': ['c#', 'csharp', '.net', 'dotnet'],
        'php': ['php', 'laravel', 'symfony', 'wordpress'],
        'ruby': ['ruby', 'rails'],
        'go': ['golang', 'go'],
        'rust': ['rust'],
        'swift': ['swift', 'ios'],
        'kotlin': ['kotlin', 'android'],
        
        # Databases
        'sql': ['sql', 'mysql', 'postgresql', 'mssql', 'sqlite'],
        'mongodb': ['mongodb', 'nosql'],
        'redis': ['redis', 'cache'],
        'oracle': ['oracle', 'plsql'],
        
        # Web Technologies
        'html': ['html', 'html5'],
        'css': ['css', 'css3', 'sass', 'scss', 'less'],
        'bootstrap': ['bootstrap'],
        'tailwind': ['tailwind'],
        
        # Cloud & DevOps
        'aws': ['aws', 'amazon web services', 'ec2', 's3', 'lambda'],
        'azure': ['azure', 'microsoft azure'],
        'gcp': ['gcp', 'google cloud'],
        'docker': ['docker', 'container'],
        'kubernetes': ['kubernetes', 'k8s'],
        'jenkins': ['jenkins', 'ci/cd'],
        'git': ['git', 'github', 'gitlab', 'bitbucket'],
        
        # Data Science & ML
        'machine learning': ['machine learning', 'ml', 'scikit-learn'],
        'deep learning': ['deep learning', 'tensorflow', 'pytorch', 'keras'],
        'data analysis': ['data analysis', 'pandas', 'numpy'],
        'ai': ['artificial intelligence', 'ai'],
        
        # Others
        'agile': ['agile', 'scrum', 'kanban'],
        'rest api': ['rest', 'api', 'restful'],
        'microservices': ['microservices', 'microservice'],
        'testing': ['testing', 'unit test', 'integration test', 'test automation']
    }
    
    # Common required skills (you can customize this based on job requirements)
    # In a real implementation, fetch these from the database using job_id
    common_required_skills = [
        'python', 'sql', 'html', 'css', 'javascript', 
        'git', 'rest api', 'testing', 'agile'
    ]
    
    # Match skills
    matched_skills = []
    skill_details = []
    
    for skill in common_required_skills:
        if skill in skills_database:
            keywords = skills_database[skill]
            for keyword in keywords:
                if keyword in resume_text:
                    if skill not in matched_skills:
                        matched_skills.append(skill)
                        skill_details.append(f"{skill} ({keyword})")
                    break
    
    # Calculate match score
    if len(common_required_skills) > 0:
        match_score = (len(matched_skills) / len(common_required_skills)) * 100
    else:
        match_score = 0
    
    # Determine remarks
    if match_score >= 80:
        remarks = "Excellent"
    elif match_score >= 60:
        remarks = "Good"
    elif match_score >= 40:
        remarks = "Average"
    else:
        remarks = "Below Average"
    
    # Additional analysis
    experience_keywords = ['years', 'experience', 'worked', 'developed']
    has_experience = any(keyword in resume_text for keyword in experience_keywords)
    
    education_keywords = ['bachelor', 'master', 'phd', 'degree', 'university', 'college']
    has_education = any(keyword in resume_text for keyword in education_keywords)
    
    # Bonus points for experience and education
    if has_experience:
        match_score = min(100, match_score + 5)
    if has_education:
        match_score = min(100, match_score + 5)
    
    # Prepare result
    result = {
        "candidate_name": candidate_name,
        "match_score": round(match_score, 2),
        "matched_skills": ", ".join(matched_skills) if matched_skills else "None",
        "remarks": remarks,
        "skill_details": skill_details,
        "has_experience": has_experience,
        "has_education": has_education
    }
    
    return result

def main():
    """Main function"""
    if len(sys.argv) < 3:
        print(json.dumps({
            "error": "Usage: python resume_analyzer.py <file_path> <job_id>"
        }))
        sys.exit(1)
    
    file_path = sys.argv[1]
    job_id = sys.argv[2]
    
    # Check if file exists
    if not os.path.exists(file_path):
        print(json.dumps({
            "error": f"File not found: {file_path}"
        }))
        sys.exit(1)
    
    # Analyze resume
    result = analyze_resume(file_path, job_id)
    
    # Output JSON result
    print(json.dumps(result))

if __name__ == "__main__":
    main()
