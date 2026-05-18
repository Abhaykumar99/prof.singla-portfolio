-- Database Schema for Dr. M.L. Singla Portfolio

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+05:30";

-- 1. admins
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Admin seed: admin / admin123
INSERT INTO `admins` (`username`, `password_hash`) VALUES
('admin', '$2y$10$mx49C22nG9K/p53rcmMYZe/T9LIfqZTLUJSO7GI74OZJFsfolCnu6');

-- 2. hero
CREATE TABLE IF NOT EXISTS `hero` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `tagline` varchar(255) NOT NULL,
  `designation` varchar(255) NOT NULL,
  `profile_image` varchar(255) NOT NULL,
  `institution` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `hero` (`name`, `tagline`, `designation`, `profile_image`, `institution`) VALUES
('Prof. M.L. Singla', 'Senior Professor of Information Technology Management (Retd.)', 'Senior Professor', 'https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80', 'Faculty of Management Studies, DU');

-- 3. stats
CREATE TABLE IF NOT EXISTS `stats` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `label` varchar(100) NOT NULL,
  `value` int(11) NOT NULL,
  `suffix` varchar(10) DEFAULT '',
  `display_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `stats` (`label`, `value`, `suffix`, `display_order`) VALUES
('Years Experience', 40, '+', 1),
('Research Papers', 39, '', 2),
('Research Projects', 3, '', 3),
('IBM Award', 1, '', 4),
('Dean Roles', 3, '', 5),
('Global Conferences', 10, '+', 6),
('Years at FMS', 32, '+', 7);

-- 4. bio
CREATE TABLE IF NOT EXISTS `bio` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `content_html` text NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `bio` (`content_html`) VALUES
('<p>Superannuated as Senior Professor of Information Technology Management, Prof. M.L. Singla has been a member of faculty at Faculty of Management Studies (FMS), University of Delhi since 1985. Previously, he has worked at Management Development Institute, Gurgaon, and Tata Consultancy Services, New Delhi.</p><p>He has more than 40 years of professional experience in both academia and industry within specific areas of information systems, business process re-engineering, e-governance, SCM/CRM, strategic IT management and decision support systems.</p>');

-- 5. education
CREATE TABLE IF NOT EXISTS `education` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `degree` varchar(255) NOT NULL,
  `institution` varchar(255) NOT NULL,
  `year` varchar(50) NOT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `education` (`degree`, `institution`, `year`, `display_order`) VALUES
('Mechanical Engineering', 'Punjab University (Chandigarh)', '1981', 1),
('MBA (Full-Time)', 'University of Delhi (Delhi)', '1983', 2),
('Ph.D. (Management)', 'University of Delhi (Delhi)', '1992', 3);

-- 6. career
CREATE TABLE IF NOT EXISTS `career` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `organisation` varchar(255) NOT NULL,
  `designation` varchar(255) NOT NULL,
  `duration` varchar(100) NOT NULL,
  `role` varchar(255) NOT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `career` (`organisation`, `designation`, `duration`, `role`, `display_order`) VALUES
('Faculty of Management Studies, University of Delhi (Delhi)', 'Professor', '1-2-1985 onwards', 'Teaching Faculty', 1),
('Management Development Institute (Gurgaon)', 'Associate Professor', '19-7-1994 to 30-9-1996', 'Teaching Faculty', 2),
('Tata Consultancy Services (New Delhi)', 'Systems Consultant', 'July-1983 to Jan-1985', 'Software and Management Consultancy', 3);

-- 7. skills
CREATE TABLE IF NOT EXISTS `skills` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category` ENUM('Teaching','Research','Consulting') NOT NULL,
  `skill_name` varchar(255) NOT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `skills` (`category`, `skill_name`, `display_order`) VALUES
('Teaching', 'Computer Applications in Management', 1),
('Teaching', 'Management of Information Systems', 2),
('Teaching', 'Business Process Re-engineering', 3),
('Teaching', 'Strategic Management of Information Technology', 4),
('Research', 'Management Information Systems', 1),
('Research', 'Business Process Re-engineering', 2),
('Research', 'Strategic Management of IT', 3),
('Research', 'Customer Relationship Management', 4),
('Consulting', 'Process Improvement', 1),
('Consulting', 'Education Administration', 2),
('Consulting', 'IT Strategy', 3);

-- 8. specializations
CREATE TABLE IF NOT EXISTS `specializations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `icon_class` varchar(100) NOT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `specializations` (`title`, `description`, `icon_class`, `display_order`) VALUES
('Process Re-engineering', 'Redesigning core business processes to achieve dramatic improvements in productivity, cycle times and quality.', 'fas fa-project-diagram', 1),
('Strategic IT Management', 'Planning and implementing robust IT strategies that align with organizational goals and drive digital transformation.', 'fas fa-laptop-code', 2),
('Career Mentoring', 'Providing guidance and career monitoring services for students seeking to navigate educational and professional opportunities.', 'fas fa-graduation-cap', 3);

-- 9. services
CREATE TABLE IF NOT EXISTS `services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category` varchar(100) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `anchor_slug` varchar(100) NOT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `services` (`category`, `title`, `description`, `anchor_slug`, `display_order`) VALUES
('Academic', 'FMS EDGE', 'Modular inputs for FMS students going beyond standard MBA curriculum to meet industry requirements.', 'fms-edge', 1),
('Corporate', 'FMS LIVE', 'Short-term live projects connecting MBA students with the corporate sector for real-life problem-solving.', 'fms-live', 2),
('Training', 'Management Development Programmes (MDP)', 'Need Assessment, Design, Development, and Conduct for Government, Public Sector, and Corporate sectors.', 'mdp', 3),
('Mentoring', 'Career Monitoring for School Kids', 'Based on Guru-Kul philosophy to provide hand-holding and guidance for students and parents.', 'career-monitoring', 4),
('Consulting', 'Consulting Services for SME', 'Focusing on the unique challenges of first-generation SME initiatives in India.', 'sme-consulting', 5),
('Social', 'India Reuse', 'Bridging the gap by procuring surplus serviceable items and passing them to needy families.', 'india-reuse', 6);

-- 10. research_papers
CREATE TABLE IF NOT EXISTS `research_papers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `publisher` varchar(255) NOT NULL,
  `year` varchar(50) NOT NULL,
  `description` text,
  `award_label` varchar(100) DEFAULT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `research_papers` (`title`, `publisher`, `year`, `display_order`) VALUES
('"Project Management in Software development: A study of Indian Industry"', 'Management & System', '1994', 1),
('"Corporate Information Policy - A Study of Indian Public Sector"', 'Journal of Institute of Public Enterprise', '1995', 2),
('"Productivity Research in Indian Apparel Industry"', 'Productivity', '2001', 3),
('"E-governance: Transforming the Government"', 'Journal of Management Research', '2002', 4),
('"Who needs E-Commerce? Case of India"', 'Business Review', '2004', 5),
('"Social Media gives you competitive advantage"', 'Indian Journal of Science and Technology', '2015', 6),
('"The interplay of core competencies driving E-Governance success"', 'International Journal of Electronic Government Research', '2020', 7),
('"Digital Transformation in the post-pandemic world"', 'Management Research', '2022', 8);

-- 11. research_projects
CREATE TABLE IF NOT EXISTS `research_projects` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `organisation` varchar(100) NOT NULL,
  `status` ENUM('Completed','Ongoing') NOT NULL DEFAULT 'Completed',
  `description` text,
  `display_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `research_projects` (`title`, `organisation`, `status`, `display_order`) VALUES
('"Use of Executive Information System as a Management Tool"', 'UGC', 'Completed', 1),
('"Developing Information Technology (IT) Leadership"', 'ONGC', 'Completed', 2),
('"Dimensioning IT Potential"', 'DDA', 'Completed', 3),
('"Adult and Continuing Education: An e-Learning Approach"', 'MHRD', 'Completed', 4),
('"BPR or BPM: Way ahead for India!"', 'IBM', 'Completed', 5);

-- 12. testimonials
CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quote` text NOT NULL,
  `name` varchar(255) NOT NULL,
  `initials` varchar(10) NOT NULL,
  `designation` varchar(255) NOT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `testimonials` (`quote`, `name`, `initials`, `designation`, `display_order`) VALUES
('Prof. Singla has an unparalleled grasp on business process re-engineering. His advice transformed our organization.', 'Sandeep G.', 'SG', 'CEO, TechCorp', 1),
('An amazing mentor who guides students with the wisdom of decades of experience.', 'Apeksha H.', 'AH', 'PhD Scholar', 2);

-- 13. gallery
CREATE TABLE IF NOT EXISTS `gallery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `image_path` varchar(255) NOT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `gallery` (`image_path`, `caption`, `display_order`) VALUES
('https://images.unsplash.com/photo-1542744173-8e7e53415bb0?ixlib=rb-4.0.3', 'Seminar Address', 1),
('https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3', 'Consulting Workshop', 2),
('https://images.unsplash.com/photo-1524178232363-1fb2b075b655?ixlib=rb-4.0.3', 'Academic Session', 3);

-- 14. faq
CREATE TABLE IF NOT EXISTS `faq` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `question` text NOT NULL,
  `answer` text NOT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 15. contact_info
CREATE TABLE IF NOT EXISTS `contact_info` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `field_label` varchar(100) NOT NULL,
  `field_value` varchar(255) NOT NULL,
  `icon_class` varchar(100) NOT NULL,
  `link_prefix` varchar(50) DEFAULT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `contact_info` (`field_label`, `field_value`, `icon_class`, `link_prefix`, `display_order`) VALUES
('Workplace', 'Faculty of Management Studies, University of Delhi, Delhi (110007)', 'fas fa-building', NULL, 1),
('Residence', '23/4, Cavalry Lines, Delhi University Campus, Delhi – 110007', 'fas fa-home', NULL, 2),
('Telephone', '011-27667555', 'fas fa-phone-alt', 'tel:', 3),
('Mobile', '9811278555', 'fas fa-mobile-alt', 'tel:+91', 4),
('Primary Email', 'mlsingla58@gmail.com', 'fas fa-envelope', 'mailto:', 5),
('Secondary Email', 'mlsingla@fms.edu', 'fas fa-envelope', 'mailto:', 6);

-- 16. contact_submissions
CREATE TABLE IF NOT EXISTS `contact_submissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 17. social_links
CREATE TABLE IF NOT EXISTS `social_links` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `platform` varchar(100) NOT NULL,
  `url` varchar(255) NOT NULL,
  `icon_class` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `social_links` (`platform`, `url`, `icon_class`) VALUES
('LinkedIn', 'https://www.linkedin.com/in/mlsingla58/', 'fab fa-linkedin-in'),
('Twitter', 'https://twitter.com/drmlsingla', 'fab fa-twitter');

-- 18. site_settings
CREATE TABLE IF NOT EXISTS `site_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL UNIQUE,
  `setting_value` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `site_settings` (`setting_key`, `setting_value`) VALUES
('site_title', 'Prof. M.L. Singla - Professional Consulting & Academic Excellence'),
('footer_copyright', 'Prof. M.L. Singla. All Rights Reserved.');

COMMIT;
