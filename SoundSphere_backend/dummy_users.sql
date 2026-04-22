-- dummy_users.sql
-- Script to insert 10 dummy users into the musicstream_db.users table

USE musicstream_db;

INSERT INTO users (name, email, password_hash, full_name, phone, role, subscription_plan, is_verified, is_active) VALUES
('dummy_user1', 'user1@example.com', '$2b$10$eImiTXuWVxfM37uY4JANjOL.oMzFFgzL9sH/8u8.0u4Z5V.L3t8mK', 'Alice Johnson', '123-456-7890', 'listener', 'free', 1, 1),
('dummy_user2', 'user2@example.com', '$2b$10$eImiTXuWVxfM37uY4JANjOL.oMzFFgzL9sH/8u8.0u4Z5V.L3t8mK', 'Bob Smith', '234-567-8901', 'listener', 'premium', 1, 1),
('dummy_user3', 'user3@example.com', '$2b$10$eImiTXuWVxfM37uY4JANjOL.oMzFFgzL9sH/8u8.0u4Z5V.L3t8mK', 'Charlie Brown', '345-678-9012', 'artist', 'pro', 1, 1),
('dummy_user4', 'user4@example.com', '$2b$10$eImiTXuWVxfM37uY4JANjOL.oMzFFgzL9sH/8u8.0u4Z5V.L3t8mK', 'Diana Prince', '456-789-0123', 'listener', 'free', 0, 1),
('dummy_user5', 'user5@example.com', '$2b$10$eImiTXuWVxfM37uY4JANjOL.oMzFFgzL9sH/8u8.0u4Z5V.L3t8mK', 'Evan Wright', '567-890-1234', 'listener', 'premium', 1, 1),
('dummy_user6', 'user6@example.com', '$2b$10$eImiTXuWVxfM37uY4JANjOL.oMzFFgzL9sH/8u8.0u4Z5V.L3t8mK', 'Fiona Glenanne', '678-901-2345', 'artist', 'free', 1, 1),
('dummy_user7', 'user7@example.com', '$2b$10$eImiTXuWVxfM37uY4JANjOL.oMzFFgzL9sH/8u8.0u4Z5V.L3t8mK', 'George Costanza', '789-012-3456', 'listener', 'pro', 0, 1),
('dummy_user8', 'user8@example.com', '$2b$10$eImiTXuWVxfM37uY4JANjOL.oMzFFgzL9sH/8u8.0u4Z5V.L3t8mK', 'Hannah Montana', '890-123-4567', 'artist', 'premium', 1, 1),
('dummy_user9', 'user9@example.com', '$2b$10$eImiTXuWVxfM37uY4JANjOL.oMzFFgzL9sH/8u8.0u4Z5V.L3t8mK', 'Ian Malcolm', '901-234-5678', 'listener', 'free', 1, 0),
('dummy_user10', 'user10@example.com', '$2b$10$eImiTXuWVxfM37uY4JANjOL.oMzFFgzL9sH/8u8.0u4Z5V.L3t8mK', 'Jane Doe', '012-345-6789', 'admin', 'pro', 1, 1);
