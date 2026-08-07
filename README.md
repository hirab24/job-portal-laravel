# Job Portal — Laravel

A full-stack job portal web application built with Laravel. Candidates can build resumes and apply for jobs, while employers can post jobs and manage applicants — all with role-based access control.

## Features

### For Candidates
- Register/login as a candidate
- Browse and search available jobs (by title, category, job type)
- View detailed job listings
- Apply to jobs with one click
- Track application status (Pending / Accepted / Rejected) on the "My Applications" page
- Build a resume online (summary, education, experience, skills) or upload a ready-made PDF resume
- Manage multiple saved resumes

### For Employers
- Register/login as an employer
- Set up a company profile (name, description, address, website)
- Post new job listings (title, description, category, location, salary, job type, deadline)
- Edit or delete their own job postings
- View applicants for each job posting
- Accept or reject applications
- Dashboard with quick stats (jobs posted, total applicants, pending reviews, accepted candidates)

### Security
- Role-based access control (candidate vs employer) enforced via custom middleware
- Employers can only manage their own jobs and view applicants for their own listings
- Only candidates can apply to jobs
- Form validation on all inputs

## Tech Stack

- **Backend:** Laravel 12, PHP 8.2
- **Frontend:** Blade Templates with custom CSS
- **Authentication:** Laravel Breeze
- **Database:** MySQL
- **File Storage:** Laravel's local filesystem (for resume PDF uploads)

## Database Structure

| Table | Description |
|---|---|
| `users` | Stores all users with a `role` column (`candidate` or `employer`) |
| `companies` | Employer company profiles |
| `candidate_profiles` | Extended candidate profile info |
| `jobs` | Job listings posted by employers |
| `resumes` | Candidate resumes (builder fields or uploaded PDF) |
| `applications` | Job applications linking candidates to jobs, with status tracking |

## Installation

1. Clone the repository
   ```bash
   git clone https://github.com/hirab24/job-portal-laravel.git
   cd job-portal-laravel
   ```

2. Install PHP dependencies
   ```bash
   composer install
   ```

3. Install JS dependencies
   ```bash
   npm install
   npm run build
   ```

4. Copy the environment file and generate an app key
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. Configure your database in `.env`
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=job_portal
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. Run migrations
   ```bash
   php artisan migrate
   ```

7. Create the storage symlink (needed for resume PDF uploads)
   ```bash
   php artisan storage:link
   ```

8. Serve the application
   ```bash
   php artisan serve
   ```

9. Visit `http://127.0.0.1:8000`

## Usage

1. Register as either a **Candidate** or an **Employer**
2. **Employers:** complete your company profile, then post jobs from the dashboard
3. **Candidates:** browse jobs, build or upload a resume, and apply
4. Employers can review applicants and update their status from the job's "Applicants" page

## Roadmap / Possible Improvements

- Email notifications when application status changes
- Job categories as a dedicated filterable table
- Admin panel for managing all users and jobs
- Advanced resume PDF generation from builder fields

## License

This project is open-sourced software for learning/portfolio purposes.
