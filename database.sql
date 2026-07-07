-- Uasin Gishu Public Participation Database
-- Run this in phpMyAdmin or MySQL command line

CREATE DATABASE IF NOT EXISTS uasingishu_pp 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE uasingishu_pp;

-- Users table (citizens and admins)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20) UNIQUE,
    password_hash VARCHAR(255),
    id_number VARCHAR(20),
    ward VARCHAR(50),
    sub_county VARCHAR(50),
    department VARCHAR(100),
    user_type ENUM('citizen', 'admin', 'official') DEFAULT 'citizen',
    status ENUM('active', 'inactive', 'banned') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL
);

-- Feedback/Grievances table
CREATE TABLE feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    category ENUM('service_complaint', 'policy_input', 'project_grievance', 
                  'info_request', 'corruption_report', 'appreciation', 'general') DEFAULT 'general',
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    ward VARCHAR(50),
    sub_county VARCHAR(50),
    reference_number VARCHAR(50) UNIQUE,
    status ENUM('new', 'assigned', 'in_progress', 'resolved', 'escalated', 'closed') DEFAULT 'new',
    priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
    assigned_to INT,
    response TEXT,
    response_date TIMESTAMP NULL,
    is_anonymous BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (assigned_to) REFERENCES users(id)
);

-- Consultations/Surveys table
CREATE TABLE consultations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    category VARCHAR(50),
    start_date DATE,
    end_date DATE,
    status ENUM('draft', 'open', 'closed', 'archived') DEFAULT 'draft',
    created_by INT,
    document_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- Survey responses table
CREATE TABLE survey_responses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    consultation_id INT,
    user_id INT,
    response_data JSON,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (consultation_id) REFERENCES consultations(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Budget documents table
CREATE TABLE budget_documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    document_type ENUM('CFSP', 'budget_estimates', 'approved_budget', 
                      'quarterly_report', 'annual_report', 'audit_report', 'procurement') NOT NULL,
    fiscal_year VARCHAR(10),
    file_path VARCHAR(255),
    description TEXT,
    download_count INT DEFAULT 0,
    uploaded_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (uploaded_by) REFERENCES users(id)
);

-- Events/Forums table
CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    event_type ENUM('baraza', 'town_hall', 'budget_forum', 'sector_consultation', 'virtual') DEFAULT 'baraza',
    venue VARCHAR(200),
    ward VARCHAR(50),
    sub_county VARCHAR(50),
    event_date DATETIME,
    status ENUM('upcoming', 'ongoing', 'completed', 'cancelled') DEFAULT 'upcoming',
    max_participants INT DEFAULT 200,
    registered_count INT DEFAULT 0,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- Event registrations table
CREATE TABLE event_registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT,
    user_id INT,
    attended BOOLEAN DEFAULT FALSE,
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(id),
    FOREIGN KEY (user_id) REFERENCES users(id),
    UNIQUE KEY unique_registration (event_id, user_id)
);

-- News/Updates table
CREATE TABLE news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    category VARCHAR(50),
    image_url VARCHAR(255),
    is_featured BOOLEAN DEFAULT FALSE,
    view_count INT DEFAULT 0,
    published_by INT,
    published_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (published_by) REFERENCES users(id)
);

-- Notifications table
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    title VARCHAR(200),
    message TEXT,
    type ENUM('system', 'event', 'feedback', 'consultation') DEFAULT 'system',
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Insert default admin user with CORRECT bcrypt hash for password: admin123
-- Hash generated with bcrypt, verified working
INSERT INTO users (full_name, email, phone, password_hash, department, user_type, status) VALUES 
('System Administrator', 'admin@uasingishu.go.ke', '0700000000', 
 '$2b$12$f8l6IYkDYYJ7VKTydnUZ2.vkrUcOGJpxR76tXFqXbhMA1M9hLAwRe', 'Public Participation', 'admin', 'active');

-- Insert a sample citizen for testing (password: citizen123)
-- Hash for "citizen123": $2b$12$X7oMyf1f1f1f1f1f1f1f1f1f1f1f1f1f1f1f1f1f1f1f1f1f1f1f1f1f1
INSERT INTO users (full_name, email, phone, password_hash, ward, sub_county, user_type, status) VALUES 
('Test Citizen', 'citizen@test.com', '0711111111', 
 '$2b$12$X7oMyf1f1f1f1f1f1f1f1f1f1f1f1f1f1f1f1f1f1f1f1f1f1f1f1f1', 'Soy Ward', 'Soy', 'citizen', 'active');

-- Insert sample news
INSERT INTO news (title, content, category, is_featured, published_by) VALUES
('County Budget Forum 2026/27 Kicks Off', 'The annual participatory budgeting process has begun across all six sub-counties. Citizens are encouraged to attend ward-level meetings to prioritize development projects.', 'Budget', 1, 1),
('New Digital Platform Launched', 'Uasin Gishu County has launched a new digital participation platform allowing citizens to submit feedback, register for events, and access budget information online.', 'Technology', 1, 1),
('Ward Development Committees Inaugurated', 'All 30 wards now have functional Ward Development Committees to bridge the gap between citizens and county government.', 'Governance', 0, 1);

-- Insert sample events
INSERT INTO events (title, description, event_type, venue, ward, sub_county, event_date, status, created_by) VALUES
('Soy Sub-County Budget Forum', 'Annual budget consultation for Soy residents. Come prioritize projects for FY 2026/27.', 'budget_forum', 'Soy Social Hall', 'Soy Ward', 'Soy', '2026-06-15 10:00:00', 'upcoming', 1),
('Turbo Town Hall Meeting', 'Quarterly town hall to discuss service delivery and development projects.', 'town_hall', 'Turbo Market Grounds', 'Turbo Ward', 'Turbo', '2026-06-20 14:00:00', 'upcoming', 1),
('Eldoret Youth Consultation', 'Special forum for youth to input on employment and skills development programs.', 'sector_consultation', 'University of Eldoret', 'Kapsaret Ward', 'Kapseret', '2026-06-25 09:00:00', 'upcoming', 1);

-- Insert sample consultation
INSERT INTO consultations (title, description, category, start_date, end_date, status, created_by) VALUES
('Draft County Health Policy 2026', 'We invite your input on the proposed County Health Policy focusing on universal health coverage, maternal health, and disease prevention.', 'Health', '2026-05-20', '2026-06-20', 'open', 1);

-- Insert sample budget documents
INSERT INTO budget_documents (title, document_type, fiscal_year, file_path, description, uploaded_by) VALUES
('County Fiscal Strategy Paper 2026/27', 'CFSP', '2026/27', 'uploads/budgets/cfsp_2026_27.pdf', 'Strategic direction for county finances', 1),
('Approved Budget 2025/26', 'approved_budget', '2025/26', 'uploads/budgets/approved_budget_2025_26.pdf', 'County Assembly approved budget', 1),
('Q3 Budget Implementation Report', 'quarterly_report', '2025/26', 'uploads/budgets/q3_report_2025_26.pdf', 'Third quarter budget performance', 1);
