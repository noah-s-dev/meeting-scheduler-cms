-- Demo Meeting Data for Meeting Scheduler CMS
-- This file contains sample meeting data for demonstration purposes

USE meeting_scheduler_cms;

-- Insert demo users (additional to admin)
-- Note: All demo users have password: 'password123' for easy testing
INSERT INTO users (username, email, password_hash, first_name, last_name) VALUES 
('john.doe', 'john.doe@company.com', '$2y$10$d4vBxspXlxKj7ZFXuKCFc.qlEpUg11PaGdBT7yBGkidgFGQO2gDv2', 'John', 'Doe'), -- password: password123
('jane.smith', 'jane.smith@company.com', '$2y$10$HjK425GInGCZYw6PFQmMbO50o8mzx7pBHZdjBtQI3ep41MQ44rMXS', 'Jane', 'Smith'), -- password: password123
('mike.wilson', 'mike.wilson@company.com', '$2y$10$32zV3HhbTa10BbLJ46v2JuGoNLZhVlB/DIdrii/KJUyComsYgktpS', 'Mike', 'Wilson'), -- password: password123
('sarah.johnson', 'sarah.johnson@company.com', '$2y$10$PKx2/Cd2V0qc4kOWKmbR..EqsFfNIU5FOdYoCS5IknpHFGfDOutFK', 'Sarah', 'Johnson'), -- password: password123
('david.brown', 'david.brown@company.com', '$2y$10$/BJf9.v.z7LuVLQCzIJF2.ydUNSwqqKqaR9wIJWLkXMmhe5RForPe', 'David', 'Brown'); -- password: password123

-- Insert demo meetings for admin user (user_id = 1)
INSERT INTO meetings (user_id, title, description, meeting_date, meeting_time, duration, participant_emails, status, location, meeting_link, created_at) VALUES 
-- Upcoming meetings
(1, 'Q1 Strategy Planning', 'Quarterly strategy planning session to discuss Q1 goals, budget allocation, and key initiatives for the upcoming quarter.', '2025-01-20', '09:00:00', 120, '["john.doe@company.com", "jane.smith@company.com", "mike.wilson@company.com"]', 'confirmed', 'Conference Room A', '', NOW()),
(1, 'Client Presentation - TechCorp', 'Present quarterly results and upcoming roadmap to TechCorp executives. Prepare demo of new features.', '2025-01-22', '14:00:00', 90, '["client@techcorp.com", "manager@techcorp.com", "john.doe@company.com"]', 'scheduled', 'TechCorp HQ', '', NOW()),
(1, 'Team Building Workshop', 'Monthly team building session focusing on communication skills and collaboration exercises.', '2025-01-25', '13:00:00', 180, '["john.doe@company.com", "jane.smith@company.com", "mike.wilson@company.com", "sarah.johnson@company.com"]', 'scheduled', 'Training Room B', '', NOW()),
(1, 'Product Development Review', 'Review progress on current sprint, discuss blockers, and plan next sprint priorities.', '2025-01-27', '10:00:00', 60, '["john.doe@company.com", "jane.smith@company.com"]', 'scheduled', 'Virtual - Zoom', 'https://zoom.us/j/123456789', NOW()),
(1, 'Budget Review Meeting', 'Annual budget review with finance team to discuss department spending and next year projections.', '2025-01-30', '15:00:00', 90, '["finance@company.com", "hr@company.com", "john.doe@company.com"]', 'scheduled', 'Board Room', '', NOW()),

-- Recent/Completed meetings
(1, 'Year-End Review', 'Annual performance review and goal setting for the team. Discuss achievements and areas for improvement.', '2024-12-28', '10:00:00', 120, '["john.doe@company.com", "jane.smith@company.com", "mike.wilson@company.com"]', 'completed', 'Conference Room A', '', NOW()),
(1, 'Holiday Party Planning', 'Plan company holiday party logistics, budget, and activities for the end of year celebration.', '2024-12-20', '14:00:00', 60, '["hr@company.com", "john.doe@company.com", "sarah.johnson@company.com"]', 'completed', 'Virtual - Teams', 'https://teams.microsoft.com/l/meetup-join/123', NOW()),
(1, 'Project Kickoff - Mobile App', 'Initial meeting to discuss requirements, timeline, and team composition for the new mobile application project.', '2024-12-15', '09:00:00', 90, '["john.doe@company.com", "jane.smith@company.com", "mike.wilson@company.com", "david.brown@company.com"]', 'completed', 'Conference Room B', '', NOW()),
(1, 'Vendor Evaluation', 'Evaluate potential vendors for the new CRM system. Review proposals and discuss selection criteria.', '2024-12-10', '11:00:00', 75, '["john.doe@company.com", "it@company.com", "procurement@company.com"]', 'completed', 'Virtual - Zoom', 'https://zoom.us/j/987654321', NOW()),
(1, 'Monthly All-Hands', 'Company-wide monthly update meeting covering company news, achievements, and upcoming initiatives.', '2024-12-05', '16:00:00', 45, '["all@company.com"]', 'completed', 'Main Auditorium', '', NOW());

-- Insert demo meetings for John Doe (user_id = 2)
INSERT INTO meetings (user_id, title, description, meeting_date, meeting_time, duration, participant_emails, status, location, meeting_link, created_at) VALUES 
(2, 'Code Review Session', 'Review pull requests for the authentication module and discuss implementation approaches.', '2025-01-21', '11:00:00', 60, '["mike.wilson@company.com", "david.brown@company.com"]', 'confirmed', 'Virtual - Slack Huddle', '', NOW()),
(2, 'API Documentation Review', 'Review and update API documentation for the new user management endpoints.', '2025-01-23', '15:00:00', 45, '["jane.smith@company.com"]', 'scheduled', 'Virtual - Discord', '', NOW()),
(2, 'Sprint Retrospective', 'Team retrospective to discuss what went well, what didn\'t, and action items for improvement.', '2025-01-26', '14:00:00', 90, '["jane.smith@company.com", "mike.wilson@company.com", "sarah.johnson@company.com"]', 'scheduled', 'Conference Room C', '', NOW()),
(2, 'Technical Architecture Discussion', 'Discuss the proposed architecture for the new microservices implementation.', '2024-12-18', '10:00:00', 120, '["mike.wilson@company.com", "david.brown@company.com", "architect@company.com"]', 'completed', 'Virtual - Zoom', 'https://zoom.us/j/456789123', NOW());

-- Insert demo meetings for Jane Smith (user_id = 3)
INSERT INTO meetings (user_id, title, description, meeting_date, meeting_time, duration, participant_emails, status, location, meeting_link, created_at) VALUES 
(3, 'UX Design Workshop', 'Workshop to improve user experience design processes and establish design system guidelines.', '2025-01-24', '13:00:00', 180, '["sarah.johnson@company.com", "design@company.com"]', 'scheduled', 'Design Studio', '', NOW()),
(3, 'User Research Findings', 'Present findings from recent user research and discuss implications for product development.', '2025-01-28', '10:00:00', 75, '["john.doe@company.com", "mike.wilson@company.com", "product@company.com"]', 'scheduled', 'Virtual - Teams', 'https://teams.microsoft.com/l/meetup-join/456', NOW()),
(3, 'Design System Review', 'Review current design system components and plan updates for consistency improvements.', '2024-12-22', '14:00:00', 60, '["sarah.johnson@company.com", "design@company.com"]', 'completed', 'Virtual - Figma', '', NOW());

-- Insert demo meetings for Mike Wilson (user_id = 4)
INSERT INTO meetings (user_id, title, description, meeting_date, meeting_time, duration, participant_emails, status, location, meeting_link, created_at) VALUES 
(4, 'Database Optimization', 'Discuss database performance issues and plan optimization strategies.', '2025-01-29', '09:00:00', 90, '["john.doe@company.com", "david.brown@company.com", "dba@company.com"]', 'scheduled', 'Virtual - Zoom', 'https://zoom.us/j/789123456', NOW()),
(4, 'Security Audit Review', 'Review security audit findings and plan remediation actions.', '2024-12-12', '15:00:00', 120, '["security@company.com", "john.doe@company.com", "compliance@company.com"]', 'completed', 'Security Room', '', NOW());

-- Insert demo meetings for Sarah Johnson (user_id = 5)
INSERT INTO meetings (user_id, title, description, meeting_date, meeting_time, duration, participant_emails, status, location, meeting_link, created_at) VALUES 
(5, 'Content Strategy Meeting', 'Plan content strategy for Q1 including blog posts, social media, and marketing materials.', '2025-01-31', '11:00:00', 60, '["marketing@company.com", "jane.smith@company.com"]', 'scheduled', 'Marketing Office', '', NOW()),
(5, 'Brand Guidelines Update', 'Update brand guidelines and ensure consistency across all marketing materials.', '2024-12-17', '13:00:00', 90, '["marketing@company.com", "design@company.com"]', 'completed', 'Virtual - Miro', '', NOW());

-- Insert demo meetings for David Brown (user_id = 6)
INSERT INTO meetings (user_id, title, description, meeting_date, meeting_time, duration, participant_emails, status, location, meeting_link, created_at) VALUES 
(6, 'Infrastructure Planning', 'Plan infrastructure upgrades for the upcoming quarter including server upgrades and cloud migration.', '2025-02-03', '14:00:00', 120, '["john.doe@company.com", "mike.wilson@company.com", "ops@company.com"]', 'scheduled', 'Virtual - Zoom', 'https://zoom.us/j/321654987', NOW()),
(6, 'Backup System Review', 'Review current backup systems and discuss disaster recovery procedures.', '2024-12-19', '10:00:00', 75, '["mike.wilson@company.com", "ops@company.com"]', 'completed', 'Server Room', '', NOW());

-- Insert some cancelled meetings for realism
INSERT INTO meetings (user_id, title, description, meeting_date, meeting_time, duration, participant_emails, status, location, meeting_link, created_at) VALUES 
(1, 'Client Meeting - Cancelled', 'This meeting was cancelled due to client schedule conflict.', '2025-01-18', '15:00:00', 60, '["client@example.com"]', 'cancelled', 'Virtual - Zoom', '', NOW()),
(2, 'Team Lunch', 'Team lunch meeting cancelled due to weather conditions.', '2025-01-19', '12:00:00', 60, '["mike.wilson@company.com", "david.brown@company.com"]', 'cancelled', 'Local Restaurant', '', NOW());

-- Note: Meeting participants can be added after meetings are created
-- The participant_emails field in the meetings table already contains the participant information

-- Display summary of inserted data
SELECT 'Demo data insertion completed successfully!' as status;
SELECT COUNT(*) as total_users FROM users;
SELECT COUNT(*) as total_meetings FROM meetings;
SELECT status, COUNT(*) as count FROM meetings GROUP BY status ORDER BY count DESC;
