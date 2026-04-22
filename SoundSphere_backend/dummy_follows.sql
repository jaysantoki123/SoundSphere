-- dummy_follows.sql
-- Script to insert 10 dummy follows into the musicstream_db.user_follows table

USE musicstream_db;

-- Assuming user_ids 3 to 12 exist from the previous seeding
INSERT INTO user_follows (follower_id, following_id, following_type) VALUES
(3, 4, 'user'),
(4, 5, 'user'),
(5, 6, 'user'),
(6, 7, 'user'),
(7, 8, 'user'),
(8, 9, 'user'),
(9, 10, 'user'),
(10, 11, 'user'),
(11, 12, 'user'),
(12, 3, 'user');
