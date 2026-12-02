USE physicgo;
INSERT INTO topic_reviews (user_id, topic_id, due_on)
SELECT DISTINCT p.user_id, l.topic_id, CURDATE()
FROM lesson_progress p JOIN lessons l ON l.id = p.lesson_no
ON DUPLICATE KEY UPDATE interval_days = topic_reviews.interval_days;
INSERT INTO completed_stages (user_id,stage_id)
SELECT p.user_id,l.stage_id FROM lesson_progress p JOIN lessons l ON l.id=p.lesson_no
GROUP BY p.user_id,l.stage_id
HAVING COUNT(*)=(SELECT COUNT(*) FROM lessons other WHERE other.stage_id=l.stage_id)
ON DUPLICATE KEY UPDATE stage_id=completed_stages.stage_id;
