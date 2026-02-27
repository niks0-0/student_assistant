# Student Decision & Project Assistant

A PHP web application that helps students decide what technology to learn and find suitable academic project ideas.

## Features

- **Decision Helper**: Rule-based recommendation system that suggests technologies based on student preferences
- **Project Idea Generator**: Filter and browse project ideas by language, level, and type
- **User Registration & Login**: Students can create accounts and track their progress
- **Personal Dashboard**: View recommendation history and saved projects
- **Save Projects**: Bookmark favorite projects for later reference
- **Admin Panel**: Manage decision rules and project ideas with full CRUD operations

## Tech Stack

- Frontend: HTML5, CSS3
- Backend: PHP (Core)
- Database: MySQL
- Server: XAMPP (Apache + MySQL)

## Installation

1. Install XAMPP from https://www.apachefriends.org/

2. Copy the project folder to `C:\xampp\htdocs\student_assistant`

3. Start Apache and MySQL from XAMPP Control Panel

4. Create database:
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Click "Import" tab
   - Select `database.sql` file
   - Click "Go"

5. Access the application:
   - User Site: http://localhost/student_assistant/
   - Admin Panel: http://localhost/student_assistant/admin/login.php

## User Features

### For Students:
1. **Register/Login**: Create an account to track your progress
2. **Get Recommendations**: Take the quiz to find what technology to learn
3. **Browse Projects**: Filter projects by language, level, and type
4. **Save Projects**: Bookmark projects you're interested in
5. **View Dashboard**: See your recommendation history and saved projects

### For Admins:
1. Login to admin panel
2. Manage decision rules (add/edit/delete)
3. Manage project ideas (add/edit/delete)

## Default Admin Credentials

- Username: `admin`
- Password: `admin`

## Project Structure

```
student_assistant/
├── admin/
│   ├── dashboard.php
│   ├── login.php
│   ├── logout.php
│   ├── manage_rules.php
│   └── manage_projects.php
├── css/
│   └── style.css
├── includes/
│   ├── header.php
│   └── footer.php
├── index.php
├── register.php
├── login.php
├── logout.php
├── dashboard.php
├── decision.php
├── decision_result.php
├── projects.php
├── project_results.php
├── project_detail.php
├── save_project.php
├── unsave_project.php
├── about.php
├── config.php
└── database.sql
```

## Database Tables

- `admin`: Admin authentication
- `users`: Student user accounts
- `decision_rules`: Rule-based recommendations
- `project_ideas`: Project database
- `user_recommendations`: User recommendation history
- `saved_projects`: User's saved/bookmarked projects

## Usage

### For Students:
1. Visit homepage
2. Register for an account or login
3. Choose "Find What To Learn" to get personalized recommendations
4. Browse "Find Project Ideas" and save your favorites
5. View your dashboard to see history and saved projects

### For Admins:
1. Login to admin panel (admin/admin)
2. Manage decision rules and project ideas
3. Add, edit, or delete entries

## License

Educational project for academic purposes.
