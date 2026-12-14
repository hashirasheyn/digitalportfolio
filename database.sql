CREATE DATABASE IF NOT EXISTS portfolio_db;
USE portfolio_db;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','user') NOT NULL DEFAULT 'user'
);

CREATE TABLE IF NOT EXISTS personal_info (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  title VARCHAR(100),
  email VARCHAR(100),
  phone VARCHAR(30),
  location VARCHAR(100),
  bio TEXT
);

CREATE TABLE IF NOT EXISTS skills (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  category VARCHAR(50),
  proficiency INT NOT NULL CHECK (proficiency BETWEEN 1 AND 100)
);

CREATE TABLE IF NOT EXISTS experience (
  id INT AUTO_INCREMENT PRIMARY KEY,
  type ENUM('work','education') NOT NULL DEFAULT 'work',
  title VARCHAR(100) NOT NULL,
  organization VARCHAR(100) NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NULL,
  description TEXT
);

CREATE TABLE IF NOT EXISTS projects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  type ENUM('project','activity') NOT NULL DEFAULT 'project',
  label VARCHAR(100) NOT NULL,
  title VARCHAR(150) NOT NULL,
  description TEXT NOT NULL,
  image VARCHAR(500) NOT NULL DEFAULT '',
  image_alt VARCHAR(255) NOT NULL DEFAULT '',
  link VARCHAR(500) NOT NULL DEFAULT '',
  button_text VARCHAR(100) NOT NULL DEFAULT '',
  sort_order INT NOT NULL DEFAULT 0
);

INSERT INTO personal_info (full_name, title, email, phone, location, bio)
VALUES ('Shey-Ann Priela', 'Web Developer', 'juan@example.com', '09123456789',
        'Puerto Princesa, Palawan', 'I build simple, reliable websites.');

INSERT INTO skills (name, category, proficiency) VALUES
('HTML', 'Frontend', 80),
('CSS', 'Frontend', 80),
('JavaScript', 'Frontend', 80),
('React', 'Frontend', 80),
('PHP', 'Backend', 90),
('Node.js', 'Backend', 80),
('MySQL', 'Database', 70),
('Git & GitHub', 'Version Control', 80);

INSERT INTO experience (type, title, organization, start_date, end_date, description) VALUES
('education', 'Elementary', 'Dolorosa Elementary School', '2018-01-01', '2018-12-31', ''),
('education', 'Junior High School', 'Tandaay High School', '2018-01-01', '2022-12-31', ''),
('education', 'Senior High School', 'Nabua National High School', '2022-01-01', '2024-12-31', 'Strand: STEM'),
('education', 'College', 'Camarines Sur Polytechnic Colleges', '2024-01-01', NULL, 'Program: BSIT. Currently studying.');

INSERT INTO projects (type, label, title, description, image, image_alt, link, button_text, sort_order) VALUES
('project', 'School Project', 'Campus Compass', 'A student-focused platform for finding and listing boarding houses near campus.', 'projects/Campus%20Compass/assets/toplogo.png', '', 'projects/Campus%20Compass/html/index.html', 'Open Project', 1),
('project', 'School Project', 'CSPC S.A.F.E.', 'A campus feedback and issue-management portal for sharing suggestions, reporting issues, tracking resolutions, and engaging with campus units.', 'projects/Safe/images/safe-logo.png', '', 'projects/Safe/index.html', 'Open Project', 2),
('project', 'School Project', 'NETRAD', 'A Nabua earthquake and typhoon risk analysis database for checking barangay hazard levels and identifying areas affected by disasters.', 'projects/netrad/pictures/frontPageBackground.png', 'NETRAD project preview', 'projects/netrad/html/index.html', 'Open Project', 3),
('activity', 'Midterm Activity 1', 'Personal Webpage', 'Built a multi-page personal site with Home, About, and Contact sections, plus interests and personal information.', '', '', 'projects/mid-act1/index.html', 'Open Learning Task', 1),
('activity', 'Midterm Activity 3', 'PHP Operators', 'Practiced arithmetic, assignment, comparison, logical, string, array, and conditional operators.', '', '', 'projects/mid-act3/Operator1.php', 'Open Learning Task', 2),
('activity', 'Midterm Activity 4', 'String and Math Functions', 'Worked with text formatting and search, data-type checks, numeric calculations, and random values.', '', '', 'projects/mid-act4/Exercise1.php', 'Open Learning Task', 3),
('activity', 'Midterm Activity 4.2', 'Functions and Loops', 'Created reusable PHP functions and practiced loop-based exercises.', '', '', 'projects/mid-act4.2/Priela_websys/Function1.php', 'Open Learning Task', 4),
('activity', 'Midterm Activity 5', 'Conditions and Switch Statements', 'Used if/else conditions and switch statements to handle different cases.', '', '', 'projects/mid-act5/Condition1.php', 'Open Learning Task', 5),
('activity', 'Midterm Activity 6', 'PHP Arrays', 'Stored and worked with student names, grades, hobbies, and product prices using arrays.', '', '', 'projects/mid-act6/Array1.php', 'Open Learning Task', 6),
('activity', 'Finals Activity 1', 'PHP Forms', 'Practiced GET and POST forms, student registration, feedback, checkbox selections, and form validation.', '', '', 'projects/finals-act1/Form1.php', 'Open Learning Task', 7),
('activity', 'Finals Activity 2', 'Dates, Files, and Includes', 'Worked with date and time functions, reading and writing files, and including or requiring files.', '', '', 'projects/finals-act2/Date1.php', 'Open Learning Task', 8),
('activity', 'Finals Activity 3', 'Cookies, Sessions, JavaScript, and Uploads', 'Practiced browser pop-ups, cookies, session variables, and file-upload handling.', '', '', 'projects/finals-act3/Cookie1.php', 'Open Learning Task', 9);
